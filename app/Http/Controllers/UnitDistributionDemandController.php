<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\RecruitToTrade;
use App\Models\RecruitToUnit;
use App\Models\Trade;
use App\Models\TradeDistribution;
use App\Models\Unit;
use App\Models\UnitDistributionDemand;
use Illuminate\Http\Request;

class UnitDistributionDemandController extends Controller
{
    //


    public function index()
    {

        $batch = Batch::active()->first();

        $units = Unit::with('unitBranch')->get()->groupBy('unit_branch_id');

        $trades = Trade::where('type', '1')->orderBy('order')->get();

        $demandData = json_decode(UnitDistributionDemand::where('batch_id', $batch->id)->pluck('demand')->first());



        return view('unitDistributionDemand.index', compact('units', 'batch', 'trades', 'demandData'));
    }

    public function saveDistribution(Request $request)
    {

        $demandData = $request->demands;
        $unitDistribution = UnitDistributionDemand::updateOrCreate(
            ['batch_id' => Batch::active()->first()->id],
            ['demand' => json_encode($demandData), 'status' => '0']
        );


        if ($unitDistribution->save() && $request->trigger == 'draft') {
            return response(['message' =>  __('label.DEMAND_HAS_BEEN_SAVED')]);
        } else if ($unitDistribution->save() && $request->trigger == 'lock') {
            return response(['message' =>  __('label.DEMAND_HAS_BEEN_LOCKED')]);
        }
    }

    public function distribution()
    {
        $demandData = collect(json_decode(UnitDistributionDemand::where('batch_id', Batch::active()->first()->id)->pluck('demand')->first(), true));


         $allotedTradeData  = unserialize(TradeDistribution::where('batch_id', Batch::active()->first()->id)->pluck('distribution')->first())->transform(function($item,$tradeId){

                                                              return (collect($item['distribution'])->flatten(2)->keyBy('id')->map(function($item,$key) use($tradeId){
                                                                        
                                                                return [
                                                                   'recruit_id'=>$item->id,
                                                                    'trade_id'=>$tradeId,
                                                                    'is_player'=>$item->is_player,
                                                                    'division_category'=>$item->division_category,
                                                                    'position'=>$item->position
                                                                ];

                                                                }));

                                                        });

     
             dd($allotedTradeData);
         
        //  RecruitToTrade::join('recruit','recruit.id','recruit_to_trade.recruit_id')->where('recruit.batch_id',Batch::active()->first()->id)->select('recruit_to_trade.*','recruit.full_name')->get()->groupBy('trade_id');

        //  dd($allotedTradeData->toArray());

        //  $recruitsAlreadyHasUnit = RecruitToUnit::join('recruit','recruit.id','recruit_to_unit.recruit_id')->where('recruit.batch_id',Batch::active()->first()->id)->get();

        $recruitsAlreadyHasUnit = $allotedTradeData->collapse()->random(10)->keyBy('recruit_id')->map(function($item,$recruitId){
                                                      return [
                                                        'recruit_id'=>$recruitId,
                                                        'trade_id'=>$item->trade_id,
                                                        'unit_id'=>Unit::get()->random(1)->value('id')

                                                      ];
        });



        $demandData = $demandData->transform(function($units){

                                       $totalTradeCount =  collect($units['allocation'])->filter(function ($item) {
                                                                            if (intVal($item['number'])) {
                                                                                return $item;;
                                                                            }
                                                                        })->count();
                                      $totalNumberOfRecruitForAllTrade =collect($units['allocation'])->reduce(function ($carry, $item) {
                                                                            return $carry + $item['number'];
                                                                        }, 0);
                                        // return ['unit_id'=>$units->unit_id,'unit_name'=>$units->unit_name,'totalTradeCount'=>$totalTradeCount];
            
                                        // unset($units['allocation']);

                                        return [
                                            'total_trade_count' => $totalTradeCount,
                                            'total_number_of_recruits_for_all_trade' => $totalNumberOfRecruitForAllTrade,
                                            'ratio'=>$totalNumberOfRecruitForAllTrade/$totalTradeCount,
                                            ...$units,
                                        ];                           
                                     
        })
        ->sortBy([['total_number_of_recruits_for_all_trade', 'desc'], ['ratio', 'asc'], ['total_trade_count', 'desc']])->transform(function($item,$key){
                                           
                                            $item= collect($item['allocation'])->reject(function($item,$key){
                                                          if(!$item['number']) return $item;
                                                    
                                            });
                                            return $item;

        })->transform(function ($item, $unitId)  {

                                                $item->each(function($item,$tradeId) use (&$allotedTradeData, &$recruitsAlreadyHasUnit){

                                                    // [$nominatedForThisTradeOfThisUnit,$alreadyHasThisTradeOfThisUnit] = $allotedTradeData->partition(function($value, $index){
                                                    //     return is_null($value['']);
                                                    // });

                                                 
                                                });


        });
     

    }
}
