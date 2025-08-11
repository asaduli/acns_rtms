<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\Batch;
use App\Models\Battery;
use App\Models\BatteryToSquad;
use App\Models\CharacterAssessment;
use App\Models\CharacterAssessmentMarking;
use App\Models\CharacterAssmtWtDistr;
use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\ObservationMarking;
use App\Models\ObservationWtDistr;
use App\Models\Observer;
use App\Models\ParticularWtDistr;
use App\Models\RecruitToSquad;
use App\Models\RecruitToTrade;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use DB;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Validator;

class CourseResultReportController extends Controller
{

    public function index(Request $request)
    {

        //get active training year

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();

        //get active training year info
        $activeTrainingYearInfo = TrainingYear::active()->first();

          //get batchList
         $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::when($request->training_year_id,function($query)use($request){
                                                                    $query->where('training_year_id', $request->training_year_id);
                                                                })
                                                                ->when( $activeTrainingYearInfo,function($query) use($activeTrainingYearInfo){
                                                                            $query->where('training_year_id', $activeTrainingYearInfo->id);
                                                                })
                                                                ->where('status', '!=', '0')
                                                                ->orderBy('id', 'desc')
                                                                ->pluck('name', 'id')
                                                                ->toArray();
        // get activeBatchInfo
      $activeBatch = Batch::when($activeTrainingYearInfo,function($query) use($activeTrainingYearInfo){
                                    $query->where('training_year_id',$activeTrainingYearInfo->id);
                                    })
                                    ->where('status', '1')
                                    ->first();
       //get empty batteryList

        $batteryList =     BatteryToSquad::when($request->batch_id,function($query,$batchId){
                                    return $query->where('battery_to_squad.batch_id',$batchId);
                               })
                                 ->when($activeBatch,function($query) use($activeBatch){
                                $query->where('battery_to_squad.batch_id',$activeBatch->id);
                                    
                                 })
                                ->join('battery','battery.id','battery_to_squad.battery_id')
                                ->pluck('battery.name','battery.id')
                                ->prepend(__('label.SELECT_BATTERY_OPT'),'0')->toArray();                                                                                      

        if ($request->generate == 'true') {
            $batchId = $request->batch_id;
            $sortByList = [ 'recruit_no' => __('label.RECRUIT_NO'),'army_no' => __('label.ARMY_NO'), 'position_asc' => __('label.POSITION_ASC'), 'position_desc' => __('label.POSITION_DESC')];


            //getting term id 
            
            $activeTermId = TermToBatch::active()->where('batch_id', $request->batch_id)->pluck('term_id')->first();

            $lastCloseTermId = RecruitToSquad::join('term', 'term.id', '=', 'recruit_to_squad.term_id')
                                                    ->where('term.status', '1')
                                                    ->where('recruit_to_squad.batch_id', $request->batch_id)
                                                    ->orderBy('term.order', 'desc')
                                                    ->pluck('term_id')
                                                    ->first();                       

            $termId =$activeTermId ?? $lastCloseTermId ;

   
            //get details event mark distr
            $particularData = ParticularWtDistr::where('particular_wt_distr.batch_id', $request->batch_id)
                                                   ->select(DB::raw('sum(particular_wt_distr.mark) as detail_event_mark'))->first();
          
           //get event total mark & wt distr and sum with event details mark
            $eventMarkWtTotal = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                                    ->where('event_wt_distr.batch_id', $request->batch_id)
                                    ->where('event.status', '1')
                                    ->select(DB::raw('sum(event_wt_distr.mark) as event_mark'), DB::raw('sum(event_wt_distr.weight) as event_weight'))
                                    ->get()->transform(function($item) use($particularData){

                                                 $item->event_mark_total = $item->event_mark +$particularData->detail_event_mark;
                                                 $item->event_weight_total = $item->event_weight;
                                                  unset($item->event_mark);
                                                  unset($item->event_weight);
                                                  return $item;
                                    })->first();  
   
            //end get total event & details event mark & wt


            //get characterAssessment total mark & wt distr
            $characterAssessmentMarkWtTotal= CharacterAssmtWtDistr::where('batch_id',$request->batch_id)
                                                                     ->selectRaw('sum(weight) as total_weight,sum(mark) as total_mark')
                                                                     ->first();
             
            //get observer lit                                                         
            $observerList = Observer::pluck('name','id');

            //get observation mark and wt distr 
            $observationWtDisArr = ObservationWtDistr::where('batch_id', $request->batch_id)
                                                        ->select('observer_id', 'weight', 'mark')
                                                        ->get()
                                                        ->keyBy('observer_id');




            //get assigned total mark data from all marking table

              $eventMarkingSubQuery = DB::table('marking')->where('batch_id', $request->batch_id)
                                        ->groupBy('recruit_id')
                                        ->selectRaw('recruit_id,SUM(mark)as total_mark,SUM(weight)AS total_weight');

              $characterAssessmentSubQuery= DB::table('character_assessment_marking')->where('batch_id', $request->batch_id)
                                                                                ->groupBy('recruit_id')
                                                                                ->selectRaw('recruit_id,SUM(mark)as total_mark,SUM(weight)AS total_weight');
                                                                                
             $observationSub=  DB::table('observation_marking')->where('batch_id', $request->batch_id)
                                                                        ->groupBy('recruit_id');
                                                                        // ->select('*');

              $observationSubQuery= $observationSub->selectRaw('recruit_id,SUM(mark)as total_mark,SUM(weight)AS total_weight');

            


            //get recruit list
                $targetArr =RecruitToSquad::leftJoinSub($eventMarkingSubQuery,'total_event_marking',function($join){
                                                $join->on('total_event_marking.recruit_id', 'recruit_to_squad.recruit_id');
                                            })
                                            ->leftJoinSub($characterAssessmentSubQuery,'total_character_assessment_marking',function($join){

                                                  $join->on('total_character_assessment_marking.recruit_id','recruit_to_squad.recruit_id');
                                            })->leftJoinSub($observationSubQuery,'total_observation_marking',function($join){
                                                 $join->on('total_observation_marking.recruit_id','recruit_to_squad.recruit_id');
                                            })
                                            ->join('recruit', 'recruit.id', 'recruit_to_squad.recruit_id')
                                            ->leftJoin('battery_to_squad', 'battery_to_squad.squad_id', 'recruit_to_squad.squad_id')
                                            // ->leftJoin('rec_edu_level', 'rec_edu_level.recruit_id', 'recruit.id')
                                            ->where('recruit_to_squad.batch_id', $request->batch_id)
                                            ->where('recruit_to_squad.term_id', $termId)

                                            // ->select('recruit.*', 'recruit_to_squad.squad_id', 'battery_to_squad.battery_id')
                                            ->selectRaw('recruit.*, recruit_to_squad.squad_id, battery_to_squad.battery_id,
                                            total_event_marking.total_mark as  event_total_mark,total_event_marking.total_weight as event_total_weight,
                                            total_character_assessment_marking.total_mark as  character_assessment_total_mark,total_character_assessment_marking.total_weight as character_assessment_total_weight,
                                            total_observation_marking.total_mark as  observation_total_mark,total_observation_marking.total_weight as observation_total_weight,
                                            COALESCE(total_event_marking.total_weight, 0) + 
                                            COALESCE(total_character_assessment_marking.total_weight, 0) + 
                                            COALESCE(total_observation_marking.total_weight, 0) AS grand_total_weight,
                                            COALESCE(total_event_marking.total_mark,0)+
                                            COALESCE(total_character_assessment_marking.total_mark,0)+
                                            COALESCE(total_observation_marking.total_mark,0) AS grand_total_mark,
                                            dense_rank() over (order by ( COALESCE(total_event_marking.total_weight, 0) 
                                                                        + COALESCE(total_character_assessment_marking.total_weight, 0) 
                                                                        + COALESCE(total_observation_marking.total_weight, 0)) DESC) as position

                                               ')
                                            ->groupBy('recruit.id')
                                            ->get();  
                                            
                                            
            $observationMarkData = $observationSub->select('recruit_id','observer_id','mark','weight')
                                          ->get();

                    $sortBy = $request->sort;
                    
                     switch ($sortBy) {
                        case 'army_no':
                            $targetArr = $targetArr->sortBy('army_no');
                            break;

                        case 'position_asc':
                           $targetArr =  $targetArr->sortBy('position');
                            break;

                        case 'position_desc':
                            $targetArr = $targetArr->sortByDesc('position');
                            break;      
                        
                        default:
                           $targetArr = $targetArr->sortBy('recruit_no');
                            break;
                     }

    
         
       


            // dd($targetArr->toArray());


            if ($request->view == 'print') {
                return view('report.courseResult.print.index')->with(compact(
                    'trainingYearList',
                    'batchList',
                    'targetArr',
                    'sortByList',
                    'batteryList',
                    'eventMarkWtTotal',
                    'characterAssessmentMarkWtTotal',
                    'observerList',
                    'observationWtDisArr',
                    'observationMarkData'
                ));
            } elseif ($request->view == 'pdf') {

                ini_set("pcre.backtrack_limit", "5000000");
                $mpdf = new \Mpdf\Mpdf([

                    'default_font' => 'nikosh',
                    'mode' => 'utf-8',
                ]);

                $html = view('report.courseResult.print.index', compact(
                                'trainingYearList',
                                'batchList',
                                'targetArr',
                                'sortByList',
                                'batteryList',
                                'eventMarkWtTotal',
                                'characterAssessmentMarkWtTotal',
                                'observerList',
                                'observationWtDisArr',
                                'observationMarkData'
                ))->render();

                $mpdf->defaultfooterfontsize = 7;
                $mpdf->defaultfooterfontstyle = 'R';
                $mpdf->defaultfooterline = 0;
                $mpdf->setFooter('Page {PAGENO} of {nbpg}');
                $mpdf->AddPage();

                $mpdf->WriteHTML($html);
                $mpdf->OutputHttpDownload('Course_Result.pdf');
            } elseif ($request->view == 'excel') {

                $viewFile = 'report.courseResult.print.index';
                $downloadFileName = 'Course_Result.xlsx';
                $data['request'] = $request;
                $data['trainingYearList'] = $trainingYearList;
                $data['batchList'] = $batchList;
                $data['targetArr'] = $targetArr;
                $data['sortByList'] = $sortByList;
                $data['batteryList'] = $batteryList;
                $data['eventMarkWtTotal'] = $eventMarkWtTotal;
                $data['characterAssessmentMarkWtTotal'] = $characterAssessmentMarkWtTotal;
                $data['observerList'] = $observerList;
                $data['observationWtDisArr'] = $observationWtDisArr;
                $data['observationMarkData'] = $observationMarkData;

                return Excel::download(new ExcelExport($viewFile, $data), $downloadFileName);
            } else {
                return view('report.courseResult.index')->with(compact(
                    'trainingYearList',
                    'batchList',
                    'targetArr',
                    'sortByList',
                    'batteryList',
                    'eventMarkWtTotal',
                    'characterAssessmentMarkWtTotal',
                    'observerList',
                    'observationWtDisArr',
                    'observationMarkData'
                ));
            }
        } else {
            return view('report.courseResult.index')->with(compact('trainingYearList', 'activeTrainingYearInfo','batchList','activeBatch', 'batteryList'));
        }
    }

    public function getBatch(Request $request)
    {
        $html = '';
        $batchList = Batch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();
        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $html = view('report.courseResult.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getBattery(Request $request)
    {
        $batteryView = '';
        //get battery list

        $batteryList = BatteryToSquad::join('recruit_to_squad', 'recruit_to_squad.squad_id', 'battery_to_squad.squad_id')
            ->join('battery', 'battery.id', 'battery_to_squad.battery_id')
            ->distinct('battery_to_squad.battery_id')
            ->pluck('battery.name', 'battery.id')
            ->prepend(__('label.ALL_BATTERY'), '0')->toArray();
        if (!empty($batteryList)) {
            $batteryView = view('report.courseResult.showBattery', compact('batteryList'))->render();
        }
        return response()->json(['battery' => $batteryView]);
    }

    public function filter(Request $request)
    {
        $messages = [];
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('courseResult?training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id . '&battery_id=' . $request->battery_id . '&sort=' . $request->sort)
                ->withInput()
                ->withErrors($validator);
        }

        return redirect('courseResult?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id . '&battery_id=' . $request->battery_id . '&sort=' . $request->sort);
    }
}
