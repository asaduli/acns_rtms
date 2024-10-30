<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTradeDistributionDemandRequest;
use App\Models\Batch;
use App\Models\CharacterAssessmentMarking;
use App\Models\Marking;
use App\Models\ModifyRctPosition;
use App\Models\ObservationMarking;
use App\Models\Recruit;
use App\Models\RecruitToTrade;
use App\Models\Trade;
use App\Models\TradeDistribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TradeDistributionController extends Controller
{
    public function index(Request $request){

        $batch = Batch::active()->with(['tradeDistribution', 'recruits.education.division'])->first();
        $trades = Trade::where('type', '1')->orderBy('order')->get();

        if($batch->tradeDistribution?->distribution){
            $batch->tradeDistribution->distribution = unserialize($batch->tradeDistribution->distribution)
                                                                ->transform(function($item) use($trades){
                                                                    $item->put('trade_name', $trades->keyBy('id')->get( $item->get('trade_id') )->name );
                                                                    $item->put('trade_order', $trades->keyBy('id')->get( $item->get('trade_id') )->order );
                                                                    return $item;
                                                                })
                                                                ->sortBy(fn($item) => $item->get('trade_order'));
        }

        return view('tradeDistribution.index', compact('trades', 'batch'));
    }

    public function saveDemand(StoreTradeDistributionDemandRequest $request){

        // dd($request->safe()->all());
        $validatorData = $request->safe()->collect();

        $tradeDistribution = TradeDistribution::updateOrCreate(
                                ['batch_id' => Batch::active()->first()->id],
                                ['demand' => json_encode($validatorData->get('demands')), 'status' => '1']
                            );

        return $tradeDistribution->save() ?
        response(['message' =>  __('label.DEMAND_HAS_BEEN_SAVED')]) : response(['message' =>  __('label.DEMAND_COULD_NOT_BE_SAVED')], 500);
    }

    public function distribute(){
        ini_set('max_execution_time', '0');
        $batch = Batch::with('tradeDistribution')->active()->first();
        $tradeDistribution = $batch->tradeDistribution;

        #region checking duplicate position
        $recruitData = ModifyRctPosition::join('recruit', 'recruit.id', 'rct_modify_position.rect_id')
                                        ->join('rec_edu_level', function($join){
                                            $join->on('rec_edu_level.recruit_id', 'recruit.id')
                                            ->where('rec_edu_level.academic_level_id', 1); //for SSC
                                        })
                                        ->join('rec_division', 'rec_division.id', 'rec_edu_level.division')
                                        ->leftJoin('recruit_to_trade', 'recruit_to_trade.recruit_id', 'recruit.id')
                                        ->leftJoin('trades', 'trades.id', 'recruit_to_trade.trade_id')
                                        ->selectRaw('recruit.id, is_player, trades.id as alotted_trade_id,
                                                    trades.name as alotted_trade_name,
                                                    CASE
                                                        WHEN rec_division.category = 1 THEN "science"
                                                        WHEN rec_division.category = 2 THEN "non-science"
                                                    END as division_category,
                                                    actual_position as position')
                                        ->where('rct_modify_position.batch_id', $tradeDistribution->batch_id)
                                        ->withCasts([
                                            'is_player' => 'boolean'
                                        ])
                                        ->get()
                                        ->whenEmpty(function($collection) use($tradeDistribution){
                                            #region recruits from system/marking table
                                            $recruitsTotalWeight = Marking::where('batch_id', $tradeDistribution->batch_id)
                                                                    ->selectRaw('recruit_id, SUM(weight) AS total_weight')
                                                                    ->groupBy('recruit_id')
                                                                    ->unionAll(
                                                                        CharacterAssessmentMarking::where('batch_id', $tradeDistribution->batch_id)
                                                                                                ->selectRaw('recruit_id, SUM(weight) AS total_weight')
                                                                                                    ->groupBy('recruit_id')
                                                                    )
                                                                    ->unionAll(
                                                                        ObservationMarking::where('batch_id', $tradeDistribution->batch_id)
                                                                                                ->selectRaw('recruit_id, SUM(weight) AS total_weight')
                                                                                                ->groupBy('recruit_id')
                                                                    );

                                            $recruitsTotalWeightWithRank = Recruit::joinSub($recruitsTotalWeight, 'recruitsTotalWeight', function($join){
                                                                                        $join->on('recruitsTotalWeight.recruit_id', 'recruit.id');
                                                                                    })
                                                                                    ->join('rec_edu_level', function($join){
                                                                                        $join->on('rec_edu_level.recruit_id', 'recruit.id')
                                                                                        ->where('rec_edu_level.academic_level_id', 1); //for SSC
                                                                                    })
                                                                                    ->join('rec_division', 'rec_division.id', 'rec_edu_level.division')
                                                                                    ->leftJoin('recruit_to_trade', 'recruit_to_trade.recruit_id', 'recruit.id')
                                                                                    ->leftJoin('trades', 'trades.id', 'recruit_to_trade.trade_id')
                                                                                    ->leftJoin('drop_logs', 'drop_logs.recruit_id', 'recruit.id')
                                                                                    ->whereNull('drop_logs.recruit_id')
                                                                                    ->selectRaw('recruit.id, is_player, trades.id as alotted_trade_id,
                                                                                                trades.name as alotted_trade_name,
                                                                                                CASE
                                                                                                    WHEN rec_division.category = 1 THEN "science"
                                                                                                    WHEN rec_division.category = 2 THEN "non-science"
                                                                                                END as division_category,
                                                                                                dense_rank() over (order by SUM(coalesce(total_weight,0)) desc) as position')
                                                                                    ->withCasts([
                                                                                        'is_player' => 'boolean'
                                                                                    ])
                                                                                    ->orderBy('position')
                                                                                    ->groupBy('recruit.id')
                                                                                    ->get();
                                            #endregion recruits from system/marking table

                                            return $recruitsTotalWeightWithRank;
                                            // return $collection;
                                        })
                                        ->toBase();
        // dd($recruitData->toArray());
        if($recruitData->duplicates('position')->isNotEmpty()) return response(['message' =>  __('label.DISTRIBUTION_IS_TERMINATED_BECAUSE_DUPLICATE_POSITION_EXISTS')], 500);
        #endregion checking duplicate position

        #region decoupling all demand trades by division category
        $demandList = collect(json_decode($tradeDistribution->demand, true))
                            ->transform(function($item, $key){
                                $item['allocations'] = collect($item['allocations'])
                                                        ->filter(fn($item, $key) => $item['number'])
                                                        ->transform(function($individual, $key) use($item){
                                                            $individual['trade_id'] = $item['trade_id'];
                                                            $individual['player_acquisition'] = $item['player_acquisition'];
                                                            return $individual;
                                                        })
                                                        ->toArray();
                                return $item['allocations'];
                            })
                            ->collapse()
                            ->transform(function($item, $key) use($recruitData){
                                return [
                                    'trade_id' => $item['trade_id'],
                                    'allocation' => [
                                        'division_category' => $item['division_category'],
                                        'number' => $item['number'],
                                    ],
                                    'player_acquisition' => $item['player_acquisition'],

                                    'target_average' => $recruitData->avg('position'),
                                    'target_total_merit' => round($item['number'] * $recruitData->avg('position')),
                                ];
                            });
        // dd($demandList, $recruitData->toArray());
        #endregion decoupling all demand trades by division category

        #region actual algorithm starts
        $distributedTemplateforRecruitAfterSelection = $recruitData->splitIn($demandList->pluck('allocation')->min('number'))
                                                            ->map(fn($item, $key) => $item->keyBy('position'))
                                                            ->keyBy(fn($item, $key) => "{$item->first()['position']}-{$item->last()['position']}")
                                                            ->keys()
                                                            ->flip()
                                                            ->map(fn() => []);
        // dd($demandList);
        // dd($demandList->pluck('demands')->collapse()->sum('number'));

        $demandList = $demandList->pipe(function($demandList){
                                    return $demandList->shuffle()
                                                    ->sortBy('player_acquisition')
                                                    ->values();
                                })
                                ->transform(function ($item, $index) use (&$recruitData, &$distributedTemplateforRecruitAfterSelection) {
                                    $distributedTemplateforRecruitAfterSelection->transform(fn() => []);

                                    [$nominatedForThisTrade, $alreadyHasThisTrade] = $recruitData->whereIn('division_category', $item['allocation']['division_category'])
                                                                                                ->reject(fn($recruit, $index) => isset($recruit['alotted_trade_id']) && $recruit['alotted_trade_id'] != $item['trade_id'])
                                                                                                ->when($item['player_acquisition'] == false, fn($recruits) => $recruits->reject(fn($recruit, $key) => $recruit['is_player']))
                                                                                                ->keyBy('position')
                                                                                                ->partition(function($value, $index){
                                                                                                    return is_null($value['alotted_trade_id']);
                                                                                                });
                                    // dd($nominatedForThisTrade->toArray(), $alreadyHasThisTrade->toArray());

                                    $distributedRecruitDataForPluck = $recruitData->pipe(function($collection) use($item){
                                                                                    return $collection->splitIn($item['allocation']['number'])
                                                                                                    ->transform(fn($item, $key) => $item->keyBy('position'))
                                                                                                    ->keyBy(fn($item, $key) => "{$item->first()['position']}-{$item->last()['position']}");
                                                                                });

                                    // $distributedRecruitDataAfterSelection = $distributedRecruitDataForPluck->map(fn($item, $value) => []);

                                    $distributedRecruitDataForPluck = $distributedRecruitDataForPluck->transform(function($item, $key) use($nominatedForThisTrade){
                                                                        $item = collect($item)->intersectByKeys($nominatedForThisTrade);
                                                                        return $item;
                                                                    })
                                                                    ->filter(fn($item, $key) => $item->isNotEmpty());

                                    $alreadyHasThisTrade->each(function($val, $ind) use(&$distributedTemplateforRecruitAfterSelection){
                                        $distributedTemplateforRecruitAfterSelection->transform(function($item, $index) use($val, $ind) {
                                            if($ind >= Str::of($index)->explode('-')->first() && $ind <= Str::of($index)->explode('-')->last()){
                                                $item[$ind] = $val;
                                            }
                                            return $item;
                                        });
                                    });
                                    // $item['total_target_merit'] -= $distributedRecruitDataAfterSelection->collapse()->sum('merit');
                                    // dd($distributedRecruitDataForPluck->toArray(), $distributedRecruitDataAfterSelection->toArray());
                                    // dd($nominatedForThisTrade->toArray(), $alreadyHasThisTrade, $distributedRecruitDataAfterSelection->collapse());

                                    // $merit = false;
                                    // $meritFromCurrentDistribution = [];
                                    while($distributedTemplateforRecruitAfterSelection->collapse()->count() < $item['allocation']['number']){

                                        $distributedRecruitDataForPluck->each(function($item1, $key) use(&$distributedTemplateforRecruitAfterSelection,$item){
                                            if($item1->isEmpty()){
                                                return true;
                                            }
                                            $step = 0;
                                            $index = 0;
                                            $merit = false;
                                            while(!$merit){
                                                $merit = $item1->pull(round($item1->avg('position')) + $step) ?? $item1->pull(round($item1->avg('position')) - $step);
                                                // $merit = $index%2 ? $item1->get(round($item1->avg('merit')) + $step) : $item1->get(round($item1->avg('merit')) - $step);
                                                // $meritFromCurrentDistribution[] = $merit;
                                                if($merit){
                                                    $distributedTemplateforRecruitAfterSelection->transform(function($item, $index) use($merit){
                                                        if($merit['position'] >= Str::of($index)->explode('-')->first() && $merit['position'] <= Str::of($index)->explode('-')->last()){
                                                            $item[$merit['position']] = $merit;
                                                        }
                                                        return $item;
                                                    });
                                                }
                                                // $index++;
                                                $step++;
                                                // dump('trying');
                                            }
                                            if($distributedTemplateforRecruitAfterSelection->collapse()->count() == $item['allocation']['number']){
                                                return false;
                                            }
                                        });
                                    }

                                    $recruitData = $recruitData->keyBy('position')->diffKeys($distributedTemplateforRecruitAfterSelection->mapWithKeys(fn($item) => $item));
                                    // dump($meritFromCurrentDistribution);

                                    $item['distribution'] = $distributedTemplateforRecruitAfterSelection->map(fn($item) => $item)->all();
                                    $item['distribution_avg'] = $distributedTemplateforRecruitAfterSelection->collapse()->avg('position');
                                    return $item;

                                });

        // dd(['result' => $demandList, 'recruitData' => $recruitData->groupBy('division_category')]);

        #endregion actual algorithm starts

        #region merging trades
        $tradeOfMultipleDivision = $demandList->pipe(function($collection){
                                    return $collection->filter(fn($item) => $collection->duplicates('trade_id')->search($item['trade_id']));
                                })
                                ->groupBy('trade_id')
                                ->transform(function($item){

                                    return $item->transform(function($item){
                                                    return [
                                                        'trade_id' => $item['trade_id'],
                                                        'allocations' => [$item['allocation']],
                                                        'player_acquisition' => $item['player_acquisition'],
                                                        'target_average' => $item['target_average'],
                                                        'target_total_merit' => null,
                                                        'distribution' => $item['distribution'],
                                                        'distribution_avg' => null,
                                                    ];
                                                })
                                                ->reduce(fn($carry, $item) => collect($carry)->mergeRecursive( $item ))
                                                ->transform(function($item, $key){
                                                    if(!in_array($key, ['allocations', 'distribution'])){
                                                        $item = head($item);
                                                    }
                                                    return $item;
                                                })
                                                ->all();

                                })
                                ->transform(function($item, $key){
                                    $item['target_total_merit'] = round(collect($item['allocations'])->sum('number') * $item['target_average']);
                                    $item['distribution_avg'] = collect($item['distribution'])->collapse()->avg('position');

                                    return $item;
                                });


        $demandList = $demandList->unique('trade_id')
                    ->keyBy('trade_id')
                    ->transform(function($item){
                        return [
                            'trade_id' => $item['trade_id'],
                            'allocations' => [$item['allocation']],
                            'player_acquisition' => $item['player_acquisition'],
                            'target_average' => $item['target_average'],
                            'target_total_merit' => $item['target_total_merit'],
                            'distribution' => $item['distribution'],
                            'distribution_avg' => $item['distribution_avg'],
                        ];
                    })
                    ->replace($tradeOfMultipleDivision)
                    ->transform(function($item) {
                        $item['allocations'] = collect($item['allocations']);
                        $item['distribution'] = collect($item['distribution'])->transform(fn($item, $key) => collect($item)->sortBy('position')->values());
                        return collect($item);
                    });

        #endregion merging trades

        Cache::put('distribution_results', $demandList, now()->addWeek());
        $trades = Trade::where('type', 1)->get(['id', 'name', 'order'])->keyBy('id');
        $demandList = $demandList->transform(function($item) use($trades){
                                        $item->put('trade_name', $trades->get( $item->get('trade_id') )->name );
                                        $item->put('trade_order', $trades->get( $item->get('trade_id') )->order );
                                        return $item;
                                    })
                                    ->sortBy(fn($item) => $item->get('trade_order'));

        return response(['html' =>  view('tradeDistribution.distribution', ['batch' => $batch, 'distributionResults' => $demandList])->render()]);
    }

    public function saveDistribution(Request $request){

        $request->validate([
            'trigger' => 'required:draft-distribution,lock-distribution',
        ]);

        $tradeDistribution = Batch::active()->first()->tradeDistribution;
        $distribution = Cache::get('distribution_results', unserialize($tradeDistribution->distribution));



        DB::beginTransaction();
        try {

            /* since $distribution is a nested collection, it should be
            serialize/store/transfer prior executing modifiable collection method */
            $tradeDistribution->distribution = serialize($distribution);
            $this->applyDistributedTrade($distribution);

            if($request->trigger == 'draft-distribution') $tradeDistribution->status = '1';
            else if($request->trigger == 'lock-distribution') $tradeDistribution->status = '2';

            $tradeDistribution->save();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
            return response(['message' =>  __('label.SOMETHING_WENT_WRONG')]);
        }

        if($request->trigger == 'draft-distribution')       return response(['message' =>  __('label.DISTRIBUTION_HAS_BEEN_SAVED')]);
        else if ($request->trigger == 'lock-distribution')  return response(['message' =>  __('label.DISTRIBUTION_HAS_BEEN_LOCKED')]);
    }

    public function applyDistributedTrade($distribution){

        $recruitsTrade = $distribution->map(function($item, $key){
                        $item->put('distribution', $item->get('distribution')->flatten(1));
                        return $item;
                    })
                    ->transform(function($item, $key){

                        $distributionWithTradeAppended = $item->get('distribution')->transform(function($recruit, $key) use($item){
                            $recruit->distributedTradeId = $item->get('trade_id');
                            return $recruit;
                        });

                        return $item->put('distribution', $distributionWithTradeAppended);
                    })
                    ->pluck('distribution')
                    ->collapse()
                    ->transform(function($recruit, $key){
                        return [
                            'recruit_id' => $recruit->id,
                            'trade_id' => $recruit->distributedTradeId,
                            'trade_allocation_type' => '3', // system allocation
                            'updated_by' => Auth::id(),
                            'updated_at' => date('Y-m-d H:i:s'),
                        ];
                    });

        RecruitToTrade::upsert($recruitsTrade->toArray(), [], ['trade_id', 'trade_allocation_type']);
    }

    // public function unlockDistribution(Request $request){
    // }

}
