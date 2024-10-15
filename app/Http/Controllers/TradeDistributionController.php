<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTradeDistributionDemandRequest;
use App\Models\Batch;
use App\Models\CharacterAssessmentMarking;
use App\Models\EduLevel;
use App\Models\Marking;
use App\Models\ModifyRctPosition;
use App\Models\ObservationMarking;
use App\Models\RecDivision;
use App\Models\Recruit;
use App\Models\Trade;
use App\Models\TradeDistribution;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Fluent;
use PhpOffice\PhpSpreadsheet\Style\ConditionalFormatting\Wizard\Duplicates;

class TradeDistributionController extends Controller
{
    public function index(Request $request){

        $batch = Batch::active()->with(['tradeDistribution', 'recruits.education.division'])->first();

        // dd(
        //     Batch::active()
        //             ->with(['tradeDistribution', 'recruits.education.division'])
        //             ->first()
        //             ->getRelationValue('recruits')
        //             //  ->recruits
        //             ->flatMap
        //             ->education
        //             ->filter(fn($item) => $item->academic_level_id == 1)
        //             ->map(function($item){
        //                 $item->getRelationValue('division')->category == 1 ?
        //                 $item->getRelationValue('division')->category_name = 'science' : $item->getRelationValue('division')->category_name = 'non_science';
        //                 return $item->getRelationValue('division');
        //             })
        //             ->countBy('category_name')
        // );
        // $tradeDistribution = $batch->tradeDistribution;
        // dd($batch->tradeDistribution->demand->{2}->trade_id);

        $trades = Trade::where('type', '1')->orderBy('order')->get();
        return view('tradeDistribution.index', compact('trades', 'batch'));
    }

    public function saveDistribution(StoreTradeDistributionDemandRequest $request){

        // dd($request->safe()->all());
        $validatorData = $request->safe()->collect();

        $tradeDistribution = TradeDistribution::updateOrCreate(
                                ['batch_id' => Batch::active()->first()->id],
                                ['demand' => json_encode($validatorData->get('demands')), 'status' => '0']
                            );

        if($tradeDistribution->save() && $validatorData->get('trigger') == 'draft'){
            return response(['message' =>  __('label.DEMAND_HAS_BEEN_SAVED')]);
        }else if($tradeDistribution->save() && $validatorData->get('trigger') == 'save_and_start_distribution'){
            // return response(['message' =>  __('label.DEMAND_COULD_NOT_BE_SAVED')], 500);
            return $this->distribute($tradeDistribution);
        }
    }

    public function distribute(TradeDistribution $tradeDistribution){


        $recruitData = ModifyRctPosition::join('recruit', 'recruit.id', 'rct_modify_position.rect_id')
                                        ->join('rec_edu_level', function($join){
                                            $join->on('rec_edu_level.recruit_id', 'recruit.id')
                                            ->where('rec_edu_level.academic_level_id', 1); //for SSC
                                        })
                                        ->join('rec_division', 'rec_division.id', 'rec_edu_level.division')
                                        ->leftJoin('trades', 'trades.id', 'recruit.trade_id')
                                        ->selectRaw('recruit.id, is_player, trades.id as alotted_trade_id,
                                                    trades.name as alotted_trade_name,
                                                    CASE
                                                        WHEN rec_division.category = 1 THEN "science"
                                                        WHEN rec_division.category = 2 THEN "non-science"
                                                    END as division,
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
                                                                                    ->leftJoin('trades', 'trades.id', 'recruit.trade_id')
                                                                                    ->leftJoin('drop_logs', 'drop_logs.recruit_id', 'recruit.id')
                                                                                    ->whereNull('drop_logs.recruit_id')
                                                                                    ->selectRaw('recruit.id, is_player, trades.id as alotted_trade_id,
                                                                                                trades.name as alotted_trade_name,
                                                                                                CASE
                                                                                                    WHEN rec_division.category = 1 THEN "science"
                                                                                                    WHEN rec_division.category = 2 THEN "non-science"
                                                                                                END as division,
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

        if($recruitData->duplicates('position')->isNotEmpty()) return response(['message' =>  __('label.DISTRIBUTION_IS_TERMINATED_BECAUSE_DUPLICATE_POSITION_EXISTS')], 500);




        ini_set('max_execution_time', '0');
        // $demand = collect(json_decode($tradeDistribution->demand, true))
        //                 ->transform(function($item, $key){
        //                     $item['allocation'] = collect($item['allocation'])->filter(fn($item, $key) => $item['number'])->toArray();
        //                     return $item;
        //                 });

                // dd($demand, $rctPosition->toArray());


        $demandList = collect(json_decode($tradeDistribution->demand, true))
                            ->transform(function($item, $key){
                                $item['allocation'] = collect($item['allocation'])
                                                        ->filter(fn($item, $key) => $item['number'])
                                                        ->transform(function($individual, $key) use($item){
                                                            $individual['trade'] = $item['trade'];
                                                            $individual['trade_id'] = $item['trade_id'];
                                                            $individual['player_acquisition'] = $item['player_acquisition'];
                                                            return $individual;
                                                        })
                                                        ->toArray();
                                return $item['allocation'];
                            })
                            ->collapse()
                            ->transform(function($item, $key) use($recruitData){
                                return [
                                    'trade_id' => $item['trade_id'],
                                    'trade' => $item['trade'],
                                    'allocation' => [
                                        'division_category_id' => $item['division_category_id'],
                                        'division_category' => $item['division_category'],
                                        'number' => $item['number'],
                                    ],
                                    'player_acquisition' => $item['player_acquisition'],

                                    'target_average' => $recruitData->avg('position'),
                                    'target_total_merit' => round($item['number'] * $recruitData->avg('position')),
                                ];
                            });
                            // ->transform(function($item, $key) use($recruitData){
                            //     // dd($item['demands']['number']);
                            //     $item['target_average'] = $recruitData->avg('position');
                            //     $item['total_target_merit'] = round($item['allocation']['number'] * $recruitData->avg('position'));
                            //     return $item;
                            // });
        dd($demandList, $recruitData->toArray());








































        // dd($demandList);
        // dd($demandList->pluck('demands')->collapse()->sum('number'));

        $demandList = $demandList->pipe(function($demandList){
                                    return $demandList->whereNotIn('trade', $demandList->duplicates('trade'))
                                                    ->shuffle()
                                                    ->keyBy(fn($item) => "{$item['trade']}++{$item['demands']['division']}")
                                                    ->merge($demandList->keyBy(fn($item) => "{$item['trade']}++{$item['demands']['division']}"))
                                                    ->values();
                                })
                                ->transform(function ($item, $index) use (&$recruitData) {


            [$nominatedForThisTrade, $alreadyHasThisTrade] = $recruitData->whereIn('division', $item['demands']['division'])
                                                                        ->reject(fn($recruit, $index) => isset($recruit['alotted_trade']) && $recruit['alotted_trade'] != $item['trade'])
                                                                        ->when($item['player_acquisition'] == false, fn($recruits) => $recruits->reject(fn($recruit, $key) => $recruit['is_player']))
                                                                        ->keyBy('merit')
                                                                        ->partition(function($value, $index){
                                                                            return is_null($value['alotted_trade']);
                                                                        });
            // dd($nominatedForThisTrade, $alreadyHasThisTrade);

            $distributedRecruitDataForPluck = $recruitData->pipe(function($collection) use($item){
                                                            return $collection->splitIn($item['demands']['number'])
                                                                            ->transform(fn($item, $key) => $item->keyBy('merit'))
                                                                            ->keyBy(fn($item, $key) => "{$item->first()['merit']}-{$item->last()['merit']}");
                                                        });

            $distributedRecruitDataAfterSelection = $distributedRecruitDataForPluck->map(fn($item, $value) => []);

            $distributedRecruitDataForPluck = $distributedRecruitDataForPluck->transform(function($item, $key) use($nominatedForThisTrade){
                                                $item = collect($item)->intersectByKeys($nominatedForThisTrade);
                                                return $item;
                                            })
                                            ->filter(fn($item, $key) => $item->isNotEmpty());


            $alreadyHasThisTrade->each(function($val, $ind) use(&$distributedRecruitDataAfterSelection){
                $distributedRecruitDataAfterSelection->transform(function($item, $index) use($val, $ind) {
                    if($ind >= Str::of($index)->explode('-')->first() && $ind <= Str::of($index)->explode('-')->last()){
                        $item[$ind] = $val;
                    }
                    return $item;
                });
            });
            // $item['total_target_merit'] -= $distributedRecruitDataAfterSelection->collapse()->sum('merit');
            // dd($distributedRecruitDataForPluck, $distributedRecruitDataAfterSelection);
            // dd($nominatedForThisTrade, $alreadyHasThisTrade, $distributedRecruitDataAfterSelection->collapse());











            // $merit = false;
            // $meritFromCurrentDistribution = [];
            while($distributedRecruitDataAfterSelection->collapse()->count() < $item['demands']['number']){

                $distributedRecruitDataForPluck->each(function($item1, $key) use(&$distributedRecruitDataAfterSelection,$item){

                    if($item1->isEmpty()){
                        return true;
                    }

                    $step = 0;
                    $index = 0;
                    $merit = false;
                    while(!$merit){
                        $merit = $item1->pull(round($item1->avg('merit')) + $step) ?? $item1->pull(round($item1->avg('merit')) - $step);

                        // $merit = $index%2 ? $item1->get(round($item1->avg('merit')) + $step) : $item1->get(round($item1->avg('merit')) - $step);
                        // $meritFromCurrentDistribution[] = $merit;

                        if($merit){
                            $distributedRecruitDataAfterSelection->transform(function($item, $index) use($merit){
                                if($merit['merit'] >= Str::of($index)->explode('-')->first() && $merit['merit'] <= Str::of($index)->explode('-')->last()){
                                    $item[$merit['merit']] = $merit;
                                }
                                return $item;
                            });
                        }

                        // $index++;
                        $step++;
                        // dump('trying');

                    }

                    if($distributedRecruitDataAfterSelection->collapse()->count() == $item['demands']['number']){
                        return false;
                    }
                });

            }

            $recruitData = $recruitData->keyBy('merit')->diffKeys($distributedRecruitDataAfterSelection->mapWithKeys(fn($item) => $item));
            // dump($meritFromCurrentDistribution);

            $item['distribution'] = $distributedRecruitDataAfterSelection->collapse()->pluck('merit');
            $item['distribution_avg'] = $distributedRecruitDataAfterSelection->collapse()->avg('merit');
            return $item;

        });


        dump(['result' => $demandList, 'recruitData' => $recruitData->groupBy('division')]);
    }
}
