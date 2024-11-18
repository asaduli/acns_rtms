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
                                                                    $item['trade_name'] = $trades->keyBy('id')->get( $item->get('trade_id') )->name ;
                                                                    $item['trade_order'] = $trades->keyBy('id')->get( $item->get('trade_id') )->order ;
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
                                        ->selectRaw('recruit.id, is_player, trades.id as allotted_trade_id,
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
                                                                                    ->selectRaw('recruit.id, is_player, trades.id as allotted_trade_id,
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
                            ->transform(function($item, $key) use($recruitData){
                                return collect([
                                    ...$item,
                                    'allocations' => collect($item['allocations']),
                                    'target_average' => $recruitData->avg('position'),
                                    'target_total_merit' => round( collect($item['allocations'])->sum('number') * $recruitData->avg('position') ),
                                ]);
                            });

        #endregion decoupling all demand trades by division category

        #region actual algorithm starts
        $distributedTemplateforRecruitAfterSelection = $recruitData->splitIn( $demandList->pluck('allocations')->map(fn($item) => $item->sum('number'))->min() )
                                                                ->map(fn($item, $key) => $item->keyBy('position'))
                                                                ->keyBy(fn($item, $key) => "{$item->first()['position']}-{$item->last()['position']}")
                                                                ->keys()
                                                                ->flip()
                                                                ->map(fn() => []);

        $demandListWithDistribution = $demandList
                                ->shuffle()
                                ->sortBy('player_acquisition')
                                ->values()
                                ->transform(function ($item, $index) use (&$recruitData, &$distributedTemplateforRecruitAfterSelection) {
                                    $distributedTemplateforRecruitAfterSelection->transform(fn() => []);

                                    foreach(collect($item['allocations'])->filter(fn($item) => $item['number']) as $allocation){

                                        [$nominatedForThisTrade, $alreadyHasThisTrade] = $recruitData->whereIn('division_category', $allocation['division_category'])
                                                                                                    ->reject(fn($recruit, $index) => isset($recruit['allotted_trade_id']) && $recruit['allotted_trade_id'] != $item['trade_id'])
                                                                                                    ->when($item['player_acquisition'] == false, fn($recruits) => $recruits->reject(fn($recruit, $key) => $recruit['is_player']))
                                                                                                    ->keyBy('position')
                                                                                                    ->partition(function($value, $index){
                                                                                                        return is_null($value['allotted_trade_id']);
                                                                                                    });

                                        $distributedRecruitDataForPluck = $nominatedForThisTrade->splitIn($allocation['number']);

                                        $alreadyHasThisTrade->each(function($val, $ind) use(&$distributedTemplateforRecruitAfterSelection){
                                            $distributedTemplateforRecruitAfterSelection->transform(function($item, $index) use($val, $ind) {
                                                if($ind >= Str::of($index)->explode('-')->first() && $ind <= Str::of($index)->explode('-')->last()){
                                                    $item[$ind] = $val;
                                                }
                                                return $item;
                                            });
                                        });

                                        while($distributedTemplateforRecruitAfterSelection->collapse()->where('division_category', $allocation['division_category'])->count() < $allocation['number']){

                                            $distributedRecruitDataForPluck->each(function($item1, $key) use(&$distributedTemplateforRecruitAfterSelection,$item, $allocation){
                                                if($item1->isEmpty()){
                                                    return true;
                                                }
                                                $step = 0;
                                                $index = 0;
                                                $merit = false;
                                                while(!$merit){
                                                    $merit = $item1->pull(round($item1->avg('position')) + $step) ?? $item1->pull(round($item1->avg('position')) - $step);
                                                    if($merit){
                                                        $merit->distributed_trade_id = $item['trade_id'];
                                                        $distributedTemplateforRecruitAfterSelection->transform(function($item, $index) use($merit){
                                                            if($merit['position'] >= Str::of($index)->explode('-')->first() && $merit['position'] <= Str::of($index)->explode('-')->last()){
                                                                $item[$merit['position']] = $merit;
                                                            }
                                                            return $item;
                                                        });
                                                    }
                                                    $step++;
                                                }
                                                if($distributedTemplateforRecruitAfterSelection->collapse()->where('division_category', $allocation['division_category'])->count() == $allocation['number']){
                                                    return false;
                                                }
                                            });
                                        }

                                        $recruitData = $recruitData->keyBy('position')->diffKeys($distributedTemplateforRecruitAfterSelection->mapWithKeys(fn($item) => $item));
                                    }


                                    $item['distribution'] = $distributedTemplateforRecruitAfterSelection->map(fn($item) => collect($item)->sortBy('position')->values());
                                    $item['distribution_avg'] = $distributedTemplateforRecruitAfterSelection->collapse()->avg('position');
                                    return $item;
                                });

        #endregion actual algorithm starts


        if($tradeDistribution->distribution){
            $tradeDistribution->distribution = serialize($demandListWithDistribution);
            $tradeDistribution->save();
        }else{
            Cache::put('trade_distribution_results', $demandListWithDistribution, now()->addWeek());
        }

        $trades = Trade::where('type', 1)->get(['id', 'name', 'order'])->keyBy('id');
        $demandListWithDistribution = $demandListWithDistribution->transform(function($item) use($trades){
                                                                    $item['trade_name'] = $trades->get( $item['trade_id'] )->name;
                                                                    $item['trade_order'] = $trades->get( $item['trade_id'] )->order;
                                                                    // $item['distribution'] = collect($item['distribution'])->transform(fn($item, $key) => collect($item)->sortBy('position')->values());
                                                                    return $item;
                                                                })
                                                                ->sortBy('trade_order');

        return response(['html' =>  view('tradeDistribution.distribution', ['batch' => $batch, 'distributionResults' => $demandListWithDistribution])->render()]);
    }

    public function saveDistribution(Request $request){

        $request->validate([
            'trigger' => 'required:draft-distribution,lock-distribution',
        ]);

        $tradeDistribution = Batch::active()->first()->tradeDistribution;
        $distribution = Cache::get('trade_distribution_results');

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

        $recruitsTrade = $distribution
                    ->pluck('distribution')
                    ->flatten()
                    ->map(function($recruit, $key){
                        return [
                            'recruit_id' => $recruit->id,
                            'trade_id' => $recruit->distributed_trade_id ?? $recruit->allotted_trade_id,
                            'trade_allocation_type' => '3', // system allocation
                            'updated_by' => Auth::id(),
                            'updated_at' => date('Y-m-d H:i:s'),
                        ];
                    });

        RecruitToTrade::upsert($recruitsTrade->toArray(), [], ['trade_id', 'trade_allocation_type']);
    }

}
