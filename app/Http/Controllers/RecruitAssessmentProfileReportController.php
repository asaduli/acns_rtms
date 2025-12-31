<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\BatteryToSquad;
use App\Models\CharacterAssmtWtDistr;
use App\Models\EduLevel;
use App\Models\ObservationWtDistr;
use App\Models\Recruit;
use App\Models\RecruitToSquad;
use App\Models\RectPersonalRemark;
use App\Models\SquadToBatch;
use App\Models\SubjectWtDistr;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class RecruitAssessmentProfileReportController extends Controller
{
    public function index (Request $request)
    {

        //get training year list
        $trainingYearList =  TrainingYear::where('status', '!=', '0')
                                          ->orderBy('id', 'desc')
                                          ->pluck('name', 'id');
        //get active training year info
        $activeTrainingYearInfo = TrainingYear::active()->first();   

        //get batchList
        $batchList =Batch::when($request->training_year_id,function($query)use($request){
                                                                    $query->where('training_year_id', $request->training_year_id);
                                                                })
                                                                ->when( $activeTrainingYearInfo,function($query) use($activeTrainingYearInfo){
                                                                            $query->where('training_year_id', $activeTrainingYearInfo->id);
                                                                })
                                                                ->where('status', '!=', '0')
                                                                ->orderBy('id', 'desc')
                                                                ->pluck('name', 'id');
                                                 
        // get activeBatchInfo
        $activeBatch = Batch::when($activeTrainingYearInfo,function($query) use($activeTrainingYearInfo){
                                    $query->where('training_year_id',$activeTrainingYearInfo->id);
                                    })
                                    ->where('status', '1')
                                    ->first();        

        //get batteryList
        $batteryList =     BatteryToSquad::when($request->batch_id,function($query,$batchId){
                                    return $query->where('battery_to_squad.batch_id',$batchId);
                               })
                                 ->when($activeBatch,function($query) use($activeBatch){
                                $query->where('battery_to_squad.batch_id',$activeBatch->id);
                                    
                                 })
                                ->join('battery','battery.id','battery_to_squad.battery_id')
                                ->pluck('battery.name','battery.id');
                            
         //get empty squad list
        $targetArr = collect();
        $squadList = collect();                      
 
        if ($request->generate == 'true') {
          
           //get squadList
            $squadList = SquadToBatch::join('squad', 'squad.id', '=', 'squad_to_batch.squad_id')
                                        ->leftJoin('battery_to_squad', 'squad.id', '=', 'battery_to_squad.squad_id')
                                        ->where('squad_to_batch.batch_id', $request->batch_id)
                                        ->when($request->battery_id, function($query,$batteryId){
                                                 $query->where('battery_to_squad.battery_id',$batteryId);
                                        })->pluck('squad.name', 'squad.id');
            
            //get term Id                            
            $activeTerm = TermToBatch::where('batch_id', $request->batch_id)
                                     ->where('active', '1')
                                     ->select('term_id')
                                     ->first();

            $lastCloseTerm = RecruitToSquad::join('term', 'term.id', '=', 'recruit_to_squad.term_id')
                                                ->where('term.status', '1')
                                                ->where('recruit_to_squad.batch_id', $request->batch_id)
                                                ->orderBy('term.order', 'desc')
                                                ->select('term.id as term_id')
                                                ->first();

            $termIds = $activeTerm->term_id ?? $lastCloseTerm->term_id ?? null;                             


            $recruitNo = [];
            if (!empty($request->recruit_no)) {
                $recruitNo = explode(',', $request->recruit_no);
            }
            $chestNo = [];
            if (!empty($request->chest_no)) {
                $chestNo = explode(',', $request->chest_no);
            }

            $targetArr = RecruitToSquad::join('recruit', 'recruit.id', 'recruit_to_squad.recruit_id')
                                            ->leftJoin('battery_to_squad', 'battery_to_squad.squad_id', 'recruit_to_squad.squad_id')
                                            ->leftJoin('recruit_to_trade', 'recruit_to_trade.recruit_id', 'recruit.id')
                                            ->leftJoin('trades', 'trades.id', 'recruit_to_trade.trade_id')
                                            ->where('recruit_to_squad.batch_id', $request->batch_id)
                                            ->where('recruit_to_squad.term_id', $termIds)
                                            ->when($request->battery_id,fn($query,$batteryId)=>$query->where('battery_to_squad.battery_id',$batteryId))
                                            ->when($request->squad_id, fn( $query, $squadId ) =>$query->where('recruit_to_squad.squad_id',$squadId))
                                            ->when($request->recruit_no, fn($query) =>$query->whereIn('recruit.recruit_no', $recruitNo))
                                            ->when($request->chest_no, fn($query) => $query->whereIn('recruit.army_no',$chestNo))
                                             ->select(
                                                'recruit.id as recruit_id',
                                                'recruit.recruit_no',
                                                'recruit.full_name',
                                                'recruit.army_no',
                                                'recruit.batch_id',
                                                'trades.name as trade_name',
                                            )
                                            ->orderBy('recruit.id', 'asc')
                                            ->paginate(Session::get('paginatorCount'));
        }
        if (count($targetArr) == '1') {

               $recruitInfo = $targetArr->getCollection()->first();


            return redirect()->route('recruitAssessmentProfile.viewProfile',[
                                                                         'recruit_id'=> $recruitInfo->recruit_id,
                                                                         'training_year_id' => request()->training_year_id,
                                                                         'batch_id'=>request()->batch_id,
                                                                      ]
                                                                     );
        } else {
            return view('report.recruitAssessmentProfile.index')->with(compact(
                'request',
                'trainingYearList',
                'activeTrainingYearInfo',
                'batchList',
                'activeBatch',
                'targetArr',
                'batteryList',
                'squadList'
            ));
        }

    }

    public function viewProfile(Request $request, $recruitId)
    {

            // get batch Name 
            $batchName = Batch::find($request->batch_id)->value('name');

            //get personal remarks
            $personalRemarks = RectPersonalRemark::where('recruit_id',$recruitId)->first();

            //get term Id                            
            $activeTerm = TermToBatch::where('batch_id', $request->batch_id)
                                     ->where('active', '1')
                                     ->select('term_id')
                                     ->first();


            $lastCloseTerm = RecruitToSquad::join('term', 'term.id', '=', 'recruit_to_squad.term_id')
                                                ->where('term.status', '1')
                                                ->where('recruit_to_squad.batch_id', $request->batch_id)
                                                ->orderBy('term.order', 'desc')
                                                ->select('term.id as term_id')
                                                ->first();

            $termIds = $activeTerm->term_id ?? $lastCloseTerm->term_id ?? null; 
            
            

             // get recruit info 

            $recruitBasicInfo = RecruitToSquad::join('recruit', 'recruit.id', 'recruit_to_squad.recruit_id')
                                            ->leftJoin('battery_to_squad', 'battery_to_squad.squad_id', 'recruit_to_squad.squad_id')
                                            ->leftJoin('recruit_to_trade', 'recruit_to_trade.recruit_id', 'recruit.id')
                                            ->leftJoin('trades', 'trades.id', 'recruit_to_trade.trade_id')
                                            ->leftJoin('squad','squad.id','recruit_to_squad.squad_id')
                                            ->leftJoin('battery','battery.id','battery_to_squad.battery_id')
                                            ->where('recruit_to_squad.batch_id', $request->batch_id)
                                            ->where('recruit_to_squad.term_id', $termIds)
                                            ->where('recruit.id',$recruitId)
                                             ->select(
                                                'recruit.id as recruit_id',
                                                'recruit.recruit_no',
                                                'recruit.photo',
                                                'recruit.full_name',
                                                'recruit.army_no',
                                                'recruit.batch_id',
                                                'recruit.height_feet',
                                                'recruit.height_inch',
                                                'trades.name as trade_name',
                                                'squad.name as squad_name',
                                                'battery.name as battery_name'
                                            )->first();

            $recruitEducationalInfo =  EduLevel::join('rec_academic_level','rec_edu_level.academic_level_id','rec_academic_level.id')
                                                 ->leftJoin('rec_division','rec_division.id','rec_edu_level.division')
                                                ->where('rec_edu_level.recruit_id',$recruitId)
                                                 ->select('rec_edu_level.recruit_id','rec_edu_level.result','rec_academic_level.name as academic_level_name','rec_division.name as academic_division_name') 
                                                 ->get();                               

        
            $subjectWtDistributionData =  SubjectWtDistr::join('subject','subject.id','subject_wt_distr.subject_id')
                                                         ->select('subject.name','subject_id','weight')
                                                         ->where('subject_wt_distr.batch_id',$request->batch_id)
                                                         ->orderBy('subject.order','asc')
                                                         ->get()
                                                         ->keyBy('subject_id');
            
            $characterAssmtWtDistributionData =   CharacterAssmtWtDistr::where('batch_id',$request->batch_id)
                                                                         ->selectRaw('SUM(weight) as total')
                                                                         ->value('total');
                                                                         
          
             $observationWtDistributionData =  ObservationWtDistr::where('batch_id',$request->batch_id)
                                                                         ->selectRaw('SUM(weight) as total')
                                                                         ->value('total');
                                                                                                                                                               

             $eventMarkingSub =  DB::table('marking')
                              ->where('batch_id', $request->batch_id)
                              ->groupBy('recruit_id');

            $characterAssmtSub =  DB::table('character_assessment_marking')
                                     ->where('batch_id', $request->batch_id)
                                     ->groupBy('recruit_id');
                                 
                                                                    
             $observationSub =   DB::table('observation_marking')->where('batch_id', $request->batch_id)
                                                            ->groupBy('recruit_id');
                                                            
                                                            
            $subjectWiseMarkingWithRank =    (clone $eventMarkingSub)->groupBy('subject_id')
                                                             ->selectRaw('recruit_id,subject_id,SUM(weight)AS total_weight,dense_rank() over ( partition by subject_id order by SUM(coalesce(weight,0)) desc) as position')
                                                             ->get()
                                                             ->groupBy(['recruit_id'])
                                                             ->map(function($item,$recruitId){
                                                                  return  $item->keyBy(function($item1){
                                                                        return $item1->subject_id;
                                                                    });
                                                             });                                            
                                                             
           $characterAssmtMarkingWithRank = (clone $characterAssmtSub )->selectRaw('recruit_id,SUM(weight)AS total_weight,dense_rank() over ( order by SUM(coalesce(weight,0)) desc) as position')->get()->keyBy('recruit_id');

   

           $observationMarkingWithRank =  (clone $observationSub )->selectRaw('recruit_id,SUM(weight)AS total_weight,dense_rank() over ( order by SUM(coalesce(weight,0)) desc) as position')->get()->keyBy('recruit_id');


           $totalMarkSub = (clone $eventMarkingSub)->selectRaw('recruit_id,SUM(weight)AS total_weight')
                                         ->unionAll((clone $characterAssmtSub)->selectRaw('recruit_id,SUM(weight)AS total_weight'))
                                         ->unionAll((clone $observationSub)->selectRaw('recruit_id,SUM(weight)AS total_weight'));
                                         
            $totalMarking = RecruitToSquad::joinSub($totalMarkSub,'total_marking',function($join){
                                             $join->on('recruit_to_squad.recruit_id','total_marking.recruit_id'); 
                                            })
                                            ->leftJoin('battery_to_squad', 'battery_to_squad.squad_id', 'recruit_to_squad.squad_id')
                                            ->where('recruit_to_squad.batch_id', $request->batch_id)
                                            ->where('recruit_to_squad.term_id', $termIds)
                                            ->selectRaw('recruit_to_squad.recruit_id,recruit_to_squad.squad_id, battery_to_squad.battery_id, 
                                                            dense_rank() over (order by SUM(coalesce(total_weight,0)) desc) as position,
                                                            dense_rank() over (partition by battery_id order by SUM(coalesce(total_weight,0)) desc) as battery_position,
                                                            dense_rank() over (partition by squad_id order by SUM(coalesce(total_weight,0)) desc) as squad_position,
                                                            SUM(total_weight) as total_weight')
                                                ->groupBy('recruit_to_squad.recruit_id')
                                                ->get()
                                                ->keyBy('recruit_id');
                                 
                                                         
         
          if($request->view =='print'){
              return view('report.recruitAssessmentProfile.printReport',compact('recruitId',
                                                                                'recruitBasicInfo',
                                                                                'recruitEducationalInfo',
                                                                                'subjectWtDistributionData',
                                                                                'characterAssmtWtDistributionData',
                                                                                'observationWtDistributionData',
                                                                                'subjectWiseMarkingWithRank',
                                                                                'characterAssmtMarkingWithRank',
                                                                                'observationMarkingWithRank',
                                                                                'totalMarking',
                                                                                'batchName',
                                                                                'personalRemarks'
                                                                                )
                                                                                
                                                                        );


          } else {                                      
                return view('report.recruitAssessmentProfile.viewReport',compact('recruitId',
                                                                                'recruitBasicInfo',
                                                                                'recruitEducationalInfo',
                                                                                'subjectWtDistributionData',
                                                                                'characterAssmtWtDistributionData',
                                                                                'observationWtDistributionData',
                                                                                'subjectWiseMarkingWithRank',
                                                                                'characterAssmtMarkingWithRank',
                                                                                'observationMarkingWithRank',
                                                                                'totalMarking',
                                                                                'batchName',
                                                                                'personalRemarks'
                                                                                )
                                                                                
                                                                        );
         }
        
    }

    public function filter(Request $request)
    {
      
       $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
        ];
        $messages = [
            'training_year_id.*'=>'Please Select Training Year',
            'batch_id.*'=>'Please Select Batch',
        ];

       $validator = Validator::make($request->all(), $rules, $messages);
       $recruitNo = Helper::arrayToStringUseComma($request->recruit_no);
       $chestNo = Helper::arrayToStringUseComma($request->chest_no);
        if ($validator->fails()) {
           return redirect('recruit-assessment-profile?training_year_id='. $request->training_year_id 
            . '&batch_id=' . $request->batch_id . '&recruit_id=' . $request->recruit_id . '&recruit_no=' . $recruitNo . '&chest_no=' . $chestNo . '&battery_id=' . $request->battery_id . '&squad_id=' .$request->squad_id)
                ->withInput()
                ->withErrors($validator);
        }



   
        return redirect('recruit-assessment-profile?generate=true&training_year_id='. $request->training_year_id 
        . '&batch_id=' . $request->batch_id . '&recruit_id=' . $request->recruit_id . '&recruit_no=' . $recruitNo . '&chest_no=' . $chestNo . '&battery_id=' . $request->battery_id . '&squad_id=' .$request->squad_id);
    }

 }
