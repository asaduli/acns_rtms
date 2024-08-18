<?php

namespace App\Http\Controllers;

use App\Models\BatteryToSquad;
use App\Models\CharacterAssessment;
use App\Models\CharacterAssessmentMarking;
use App\Models\CharacterAssmtWtDistr;
use App\Models\Event;
use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\ObservationWtDistr;
use App\Models\ParticularWtDistr;
use App\Models\RecruitBatch;
use App\Models\RecruitToSquad;
use App\Models\SquadToBatch;
use App\Models\TrainingYear;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CharacterAssessmentMarkingController extends Controller
{
    //
    
    public function index()
    {
        //get only active training year
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();

        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.EVENT_ASSESSMENT');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }

        //get active batch
        $activeBatchInfo = RecruitBatch::where('status', '1')->where('training_year_id', $activeTrainingYearInfo->id)->first();

        //get CharacterAssessment List

        $characterAssessmentList = CharacterAssessment::where('status','1')->orderBy('order','asc')->pluck('name','id');
        
        return view('characterAssessmentMarking.index', compact('activeTrainingYearInfo', 'activeBatchInfo','characterAssessmentList'));
    }

    public function getRecruitInfo(Request $request){
           
        $viewSquad = '';
        $viewBattery = '';

        $eventList = Event::pluck('name', 'id')->toArray();

         //get recruit data
         $recruitArr = RecruitToSquad::join('battery_to_squad','battery_to_squad.squad_id','recruit_to_squad.squad_id')
                                        ->join('recruit', 'recruit.id', '=', 'recruit_to_squad.recruit_id')
                                        ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                                        ->where('recruit_to_squad.batch_id', $request->batch_id)
                                        ->where('recruit_to_squad.center_id', 1)
                                        ->where('recruit.drop_status', '0')
                                        
                                        ->distinct('recruit_to_squad.recruit_id')
                                        ->when($request->battery_id,function($collection,$batteryId){
                                            $collection->where('battery_to_squad.battery_id',$batteryId);
                                        })
                                        ->when($request->squad_id,function($collection,$squadId){
                                        $collection->where('recruit_to_squad.squad_id', $squadId);
                                        })
                                    ->select('recruit.*', 'arms_service.code as arms_service', 'recruit_to_squad.squad_id')
                                        ->orderBy('recruit_to_squad.squad_id', 'asc')
                                        ->orderBy('recruit.army_no', 'asc')
                                        ->get();



        $particularData = ParticularWtDistr::where('particular_wt_distr.batch_id', $request->batch_id)
                                            ->where('particular_wt_distr.center_id', 1)
                                            ->select(DB::raw('sum(particular_wt_distr.mark) as mark'), DB::raw('sum(particular_wt_distr.weight) as weight'), 'particular_wt_distr.event_id')
                                            ->groupBy('particular_wt_distr.event_id')
                                            ->get()->keyBy('event_id')->map(function($item){
                                                return ['mark'=>$item->mark,'weight'=>$item->weight];
                                            });                                     

      //get event and particular mark / wt
        $eventWtDistrData = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                                ->where('event_wt_distr.batch_id', $request->batch_id)
                                ->select('event.id', 'event_wt_distr.mark', 'event_wt_distr.weight')
                                ->orderBy('order', 'asc')
                                ->get()->keyBy('id')->map(function($item ,$eventId)use($particularData){
                                    return ['mark'=>$item->mark ?? $particularData[$eventId]['mark'],'weight'=>$item->weight];
                                });


        $markArr = Marking::where('batch_id', $request->batch_id)
                            ->where('center_id', 1)
                            ->select('marking.recruit_id', 'marking.mark', 'marking.weight', 'marking.event_id')->get()->groupBy(['recruit_id','event_id'])
                            ->map(function($item, $recruitId){
                                return $item->map(function($eventInfo ,$eventId){
                                        return ['mark'=>$eventInfo->sum('mark'),'weight'=>$eventInfo->sum('weight')];
                                });
                            });                 

        $eventTotal = $markArr->map(function($item,$recruitId){
                        return ['total_mark'=>$item->sum('mark'),'total_weight'=>$item->sum('weight')];
                        });
                        
       $characterAssessmentInfo = CharacterAssmtWtDistr::where('batch_id', $request->batch_id)->where('character_assessment_id',$request->role_id)->first();
        
       //get observation mark and wt
       $observationInfo = ObservationWtDistr::where('batch_id', $request->batch_id)->first();
       
       $positionArr = [];
       $i = 0;
       if (empty($positionData)) {
        if (!empty($eventTotal)) {
            foreach ($eventTotal as $item) {
                $positionData[] = !empty($item['total_weight']) ? (string)$item['total_weight'] : Helper::numberformat(0);
            }
        }
    }
    if (!empty($positionData)) {
        rsort($positionData);
        foreach ($positionData as $muaTotalWt) {
            if (!array_key_exists($muaTotalWt, $positionArr)) {
                ++$i;
            }
            $positionArr[$muaTotalWt] = $i;
        }
    }

       $pendingStatusArr = [];

          // get previous data
        $previousDataArr = $lockInfo =$lockStatus= [];
       
       $html = view('characterAssessmentMarking.showRecruit', compact(
                                            'recruitArr',
                                            'eventWtDistrData',
                                            'markArr',
                                            'eventList',
                                            'eventTotal',
                                            'request',
                                            'characterAssessmentInfo',
                                            'observationInfo',
                                            'pendingStatusArr',
                                            'previousDataArr',
                                            'lockInfo',
                                            'positionArr',
                                            'lockStatus'
                                
                                        ))->render();
                                        return response()->json(['html' => $html]);                                    

    }

   
    public function getSquad($batchId = null,$batteryId=null)
    {
        $squadList = [];
        $viewSquad = [];
        if ($batchId != null) {
            $squadList = ['0' => __('label.ALL_SQUAD')] +
                                                            SquadToBatch::join('squad', 'squad.id', 'squad_to_batch.squad_id')
                                                            ->join('battery_to_squad','battery_to_squad.squad_id','squad.id')
                                                            ->where('squad_to_batch.batch_id', $batchId)
                                                            ->when($batteryId,function($query, $batteryId){
                                                                return $query->where('battery_to_squad.battery_id',$batteryId) ;
                                                            })
                                                            ->where('squad_to_batch.center_id', 1)
                                                            ->pluck('squad.name', 'squad.id')->toArray();
        }

        if (!empty($squadList)) {
            $viewSquad = view('assessment.showSquad', compact('squadList'))->render();
        }

      return $viewSquad;

    }
    public function getBattery($batchId = null)
    {
        $batteryList = [];
        if ($batchId != null) {
            $batteryList = ['0' => __('label.ALL_BATTERY')] + BatteryToSquad::join('battery', 'battery.id', 'battery_to_squad.battery_id')
                                                                                ->where('battery_to_squad.batch_id', $batchId)
                                                                                ->where('battery_to_squad.center_id', 1)                                                                          ->pluck('battery.name', 'battery.id')->toArray();
        }
        return $batteryList;
    }
}
