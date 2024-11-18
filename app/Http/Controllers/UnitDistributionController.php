<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUnitDistributionDemandRequest;
use App\Models\Batch;
use App\Models\RecruitToUnit;
use App\Models\Trade;
use App\Models\TradeDistribution;
use App\Models\Unit;
use App\Models\UnitBranch;
use App\Models\UnitDistribution;
use App\Models\UnitDistributionDemand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UnitDistributionController extends Controller
{

    public function index(Request $request){

        $batch = Batch::active()->with('unitDistribution')->first();
        $unitBranches = UnitBranch::with('units')->get();
        $units = $unitBranches->flatMap->units->keyBy('id');
        $trades = Trade::where('type', '1')->orderBy('order')->get()->keyBy('id');

        if($batch->unitDistribution?->distribution){
            $batch->unitDistribution->distribution = unserialize($batch->unitDistribution->distribution)
                                                                ->transform(function($item) use($trades,$units){
                                                                    $item['unit_name'] = $units->get( $item['unit_id'] )->name;
                                                                    $item['unit_order'] = $units->get( $item['unit_id'] )->order;

                                                                    $item['distribution'] = $item['distribution']->transform(fn($item) => [...$item,
                                                                                                                                            'trade_name' => $trades->get($item['trade_id'])->name,
                                                                                                                                            'trade_order' => $trades->get($item['trade_id'])->order
                                                                                                                            ])
                                                                                                                ->sortBy('trade_order');
                                                                    return $item;
                                                                })
                                                                ->sortBy(fn($item) => $item->get('unit_order'));
        }

        return view('unitDistribution.index', compact('trades', 'batch', 'unitBranches'));
    }

    public function saveDemand(StoreUnitDistributionDemandRequest $request){
        // dd($request->safe()->all());
        $validatorData = $request->safe()->collect();

        $unitDistribution = UnitDistribution::updateOrCreate(
                                ['batch_id' => Batch::active()->first()->id],
                                ['demand' => json_encode($validatorData->get('demands')), 'status' => '1']
                            );

        return $unitDistribution->save() ?
        response(['message' =>  __('label.DEMAND_HAS_BEEN_SAVED')]) : response(['message' =>  __('label.DEMAND_COULD_NOT_BE_SAVED')], 500);
    }

    public function distribute(){
        ini_set('max_execution_time', '0');
        $batch = Batch::with(['tradeDistribution', 'recruits', 'unitDistribution'])->active()->first();
        $tradeDistribution = $batch->tradeDistribution;
        $recruitToUnit = $batch->recruits->map->recruitToUnit->filter()->keyBy('recruit_id');
        $unitDistribution = $batch->unitDistribution;
        // dd(unserialize($tradeDistribution->distribution), $recruitToUnit, $unitDistribution);

        #region scaffoling recruit data
        $recruits = unserialize($tradeDistribution->distribution)
                            ->pluck('distribution')
                            ->flatten()
                            ->transform(function($item, $key) use($recruitToUnit){
                                // return [
                                //     'id' => $item->id,
                                //     'position' => $item->position,
                                //     'distributed_trade_id' => $item->distributed_trade_id,
                                //     'allotted_unit_id' => $recruitToUnit->get($item->id)?->unit_id
                                // ];
                                $item->allotted_unit_id = $recruitToUnit->get($item->id)?->unit_id;
                                return $item;
                            });
        #endregion scaffoling recruit data

        #region scaffoliding demand data
        $demandList = collect(json_decode($unitDistribution->demand, true))
                            ->transform(function($item, $key) use($recruits){
                                return collect([
                                    ...$item,
                                    'allocations' => collect($item['allocations']),
                                    'target_average' => $recruits->avg('position'),
                                    'target_total_merit' => round( collect($item['allocations'])->sum('number') * $recruits->avg('position') ),
                                ]);
                            });
        #endregion scaffoliding demand data

        #region actual algorithm starts
        // $distributedTemplateforRecruitAfterSelection = $demandList->first()
        //                                                         ->get('allocations')
        //                                                         ->map(fn($item) => ['trade_id' => $item['trade_id'], 'recruits' => collect()])
        //                                                         ->keyBy('trade_id');

        // dd($distributedTemplateforRecruitAfterSelection);

        $demandListWithDistribution = $demandList
                                    ->shuffle()
                                    ->transform(function ($item, $index) use (&$recruits) {
                                        $distributedTemplateforRecruitAfterSelection = collect([...$item['allocations']])
                                                                                        ->transform(fn($item) => [...$item, 'recruits' => collect()])
                                                                                        ->keyBy('trade_id');

                                                                                        // dd($distributedTemplateforRecruitAfterSelection);

                                        foreach(collect($item['allocations'])->filter(fn($item) => $item['number']) as $allocation){
                                            [$nominatedForThisUnit, $alreadyHasThisUnit] = $recruits->whereIn('distributed_trade_id', $allocation['trade_id'])
                                                                                                    ->reject(fn($recruit, $index) => isset($recruit['allotted_unit_id']) && $recruit['allotted_unit_id'] != $item['unit_id'])
                                                                                                    ->keyBy('position')
                                                                                                    ->partition(function($value, $index){
                                                                                                        return is_null($value['allotted_unit_id']);
                                                                                                    });

                                            $alreadyHasThisUnit->each(function($val, $ind) use(&$distributedTemplateforRecruitAfterSelection){
                                                $distributedTemplateforRecruitAfterSelection->transform(function($item, $index) use($val, $ind) {
                                                    if( $val['distributed_trade_id'] == Str::afterLast($index, '_') ){
                                                        $item['recruits'][$ind] = $val;
                                                    }
                                                    return $item;
                                                });
                                            });

                                            $distributedRecruitDataForPluck = $nominatedForThisUnit->splitIn($allocation['number']);

                                            while(count($distributedTemplateforRecruitAfterSelection->get($allocation['trade_id'])['recruits']) < $allocation['number']){

                                                $distributedRecruitDataForPluck->each(function($item1, $key) use(&$distributedTemplateforRecruitAfterSelection,$item,$allocation){
                                                    if($item1->isEmpty()){
                                                        return true;
                                                    }
                                                    $step = 0;
                                                    $index = 0;
                                                    $merit = false;
                                                    while(!$merit){
                                                        $merit = $item1->pull(round($item1->avg('position')) + $step) ?? $item1->pull(round($item1->avg('position')) - $step);
                                                        if($merit){
                                                            $merit->distributed_unit_id = $item['unit_id'];
                                                            $distributedTemplateforRecruitAfterSelection->transform(function($item, $index) use($merit){
                                                                if($merit['distributed_trade_id'] == Str::afterLast($index, '_') ){
                                                                    $item['recruits'][$merit['position']] = $merit;
                                                                }
                                                                return $item;
                                                            });
                                                        }
                                                        $step++;
                                                    }
                                                    if(count($distributedTemplateforRecruitAfterSelection->get($allocation['trade_id'])['recruits']) == $allocation['number']){
                                                        return false;
                                                    }
                                                });
                                            }

                                            $recruits = $recruits->keyBy('position')->diffKeys($distributedTemplateforRecruitAfterSelection->pluck('recruits')->mapWithKeys(fn($item) => $item));
                                        }

                                        $item['distribution'] = $distributedTemplateforRecruitAfterSelection->map(fn($item) => [...$item, 'recruits' => $item['recruits']->sortBy('position')->values()]);
                                        $item['distribution_avg'] = $distributedTemplateforRecruitAfterSelection->pluck('recruits')->flatten()->avg('position');
                                        return $item;
                                    });
        #endregion actual algorithm starts





        // dd($demandListWithDistribution, $recruits);























        if($unitDistribution->distribution){
            $unitDistribution->distribution = serialize($demandListWithDistribution);
            $unitDistribution->save();
        }else{
            Cache::put('unit_distribution_results', $demandListWithDistribution, now()->addWeek());
        }

        $trades = Trade::where('type', 1)->get(['id', 'name', 'order'])->keyBy('id');
        $units = Unit::all()->keyBy('id');
        $demandListWithDistribution = $demandListWithDistribution->transform(function($item) use($units, $trades){
                                                                    $item['unit_name'] = $units->get( $item['unit_id'] )->name;
                                                                    $item['unit_order'] = $units->get( $item['unit_id'] )->order;

                                                                    $item['distribution'] = $item['distribution']->transform(fn($item) => [...$item,
                                                                                                                                            'trade_name' => $trades->get($item['trade_id'])->name,
                                                                                                                                            'trade_order' => $trades->get($item['trade_id'])->order
                                                                                                                            ])
                                                                                                                ->sortBy('trade_order');
                                                                    return $item;
                                                                })
                                                                ->sortBy(fn($item) => $item->get('unit_order'));

        // dd($demandListWithDistribution);
        return response(['html' =>  view('unitDistribution.distribution', ['batch' => $batch, 'distributionResults' => $demandListWithDistribution])->render()]);
    }

    public function saveDistribution(Request $request){

        $request->validate([
            'trigger' => 'required:draft-distribution,lock-distribution',
        ]);

        $unitDistribution = Batch::active()->first()->unitDistribution;
        $distribution = Cache::get('unit_distribution_results');

        DB::beginTransaction();
        try {

            /* since $distribution is a nested collection, it should be
            serialize/store/transfer prior executing modifiable collection method */
            $unitDistribution->distribution = serialize($distribution);
            $this->applyDistributedUnit($distribution);

            if($request->trigger == 'draft-distribution') $unitDistribution->status = '1';
            else if($request->trigger == 'lock-distribution') $unitDistribution->status = '2';

            $unitDistribution->save();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
            return response(['message' =>  __('label.SOMETHING_WENT_WRONG')]);
        }

        if($request->trigger == 'draft-distribution')       return response(['message' =>  __('label.DISTRIBUTION_HAS_BEEN_SAVED')]);
        else if ($request->trigger == 'lock-distribution')  return response(['message' =>  __('label.DISTRIBUTION_HAS_BEEN_LOCKED')]);
    }

    public function applyDistributedUnit($distribution){

        $recruitsUnit = $distribution
                    ->pluck('distribution')
                    ->collapse()
                    ->pluck('recruits')
                    ->flatten()
                    ->map(function($recruit, $key){
                        return [
                            'recruit_id' => $recruit->id,
                            'unit_id' => $recruit->distributed_unit_id ?? $recruit->allotted_unit_id,
                            'unit_allocation_type' => '2', // system allocation
                            'updated_by' => Auth::id(),
                            'updated_at' => date('Y-m-d H:i:s'),
                        ];
                    });

        RecruitToUnit::upsert($recruitsUnit->toArray(), [], ['unit_id', 'unit_allocation_type']);
    }
}
