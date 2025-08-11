<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\BatteryToSquad;
use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\ObservationMarking;
use App\Models\ObservationWtDistr;
use App\Models\ParticularWtDistr;
use App\Models\Squad;
use App\Models\Recruit;
use App\Models\Batch;
use App\Models\CharacterAssessment;
use App\Models\CharacterAssessmentMarking;
use App\Models\RecruitToSquad;
use App\Models\Term;
use App\Models\TermToBatch;
use App\Models\Trade;
use App\Models\TrainingYear;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class RecruitProfileReportController extends Controller
{

    public function index(Request $request)
    {

        $trainingYearList = TrainingYear::where('status', '!=', '0')
                                          ->orderBy('id', 'desc')
                                          ->pluck('name', 'id')
                                          ->prepend(__('label.SELECT_TRAINING_YEAR_OPT'), '0')
                                          ->toArray();

        $batchList = Batch::where('training_year_id', $request->training_year_id)
                            ->where('status', '!=', '0')
                            ->orderBy('id', 'desc')
                            ->pluck('name', 'id')
                            ->prepend(__('label.SELECT_BATCH_OPT'), '0')
                            ->toArray();


         $recruitList = $batchDuration = $trainingYearArr = [];

        $batteryList = BatteryToSquad::join('battery', 'battery.id', '=', 'battery_to_squad.battery_id')
                                        ->where('battery_to_squad.batch_id', $request->batch_id)
                                        ->pluck('battery.name', 'battery.id')
                                        ->prepend(__('label.SELECT_BATTERY_OPT'), '0')
                                        ->toArray();

        //        FILTER END
        $recruitInfoArr = [];

        $targetArr = [];
        if ($request->generate == 'true') {
          
            $trainingYearArr = TrainingYear::orderBy('id', 'desc')->pluck('name', 'id')->toArray();
            //recruit info without drop recruit
            $batchId = Batch::where('training_year_id', $request->training_year_id)->pluck('id')->toArray();

            //battery wise recruit
            $batteryWiseSquad = BatteryToSquad::where('battery_to_squad.batch_id', $request->batch_id)
                ->where('battery_to_squad.battery_id', $request->battery_id)
                ->pluck('battery_to_squad.squad_id')->toArray();

            $activeTerm = TermToBatch::active()->where('batch_id', $request->batch_id)->where('status', '1')->first();

            $recruitToSquadArr = [];
            if (!empty($activeTerm)) {
                $recruitToSquadArr = RecruitToSquad::where('batch_id', $request->batch_id)
                    ->where('term_id', $activeTerm->term_id)
                    ->whereIn('squad_id', $batteryWiseSquad)
                    ->pluck('recruit_id')->toArray();
            }

            // endOF Battery Wise Recruit Show

            $recruitNo = '';
            if (!empty($request->recruit_no)) {
                $recruitNo = explode(',', $request->recruit_no);
            }
            $chestNo = '';
            if (!empty($request->chest_no)) {
                $chestNo = explode(',', $request->chest_no);
            }

            $recruitInfoArr = Recruit::leftJoin('course_report', 'course_report.recruit_id', 'recruit.id')
                                        ->leftJoin('recruit_to_trade', 'recruit_to_trade.recruit_id', 'recruit.id')
                                        ->leftJoin('trades', 'trades.id', 'recruit_to_trade.trade_id')
                                        ->join('batches', 'batches.id', 'recruit.batch_id');

            if (!empty($request->battery_id)) {
                $recruitInfoArr = $recruitInfoArr->whereIn('recruit.id', $recruitToSquadArr);
            }
            if (!empty($recruitNo)) {
              
                $recruitInfoArr = $recruitInfoArr->whereIn('recruit.recruit_no', $recruitNo);
            }
            if (!empty($chestNo)) {
                $recruitInfoArr = $recruitInfoArr->whereIn('recruit.army_no', $chestNo);
            }
            if (!empty($request->recruit_id)) {
                $recruitInfoArr = $recruitInfoArr->where('recruit.id', $request->recruit_id);
            }
            if (!empty($request->training_year_id) && empty($request->batch_id)) {
                $recruitInfoArr = $recruitInfoArr->whereIn('recruit.batch_id', $batchId);
            }
            if (!empty($request->batch_id)) {
                $recruitInfoArr = $recruitInfoArr->where('recruit.batch_id', $request->batch_id);
            }

            $recruitInfoArr = $recruitInfoArr->select(
                'recruit.id as recruit_id',
                'recruit.recruit_no',
                'recruit.full_name',
                'recruit.photo',
                // 'recruit.nick_name',
                'recruit.army_no',
                'course_report.status as course_report_status',
                'trades.name as tradeName',
                'batches.name as batch_name',
                'batches.training_year_id'
            )
                ->orderBy('recruit.id', 'asc')->get();
        }
        if (count($recruitInfoArr) == '1') {
            return redirect('recruitProfile/viewReport?training_year_id=' . $request->training_year_id . '&batch_id=' . $request->batch_id . '&recruit_id=' . $request->recruit_id . '&recruit_no=' . $request->recruit_no );
        } else {
            return view('report.recruitProfile.index')->with(compact(
                'request',
                'trainingYearList',
                'batchList',
                'recruitList',
                'recruitInfoArr',
                'batchDuration',
                'trainingYearArr',
                'batteryList'
            ));
        }
    }

    public function viewReport(Request $request)
    {
        
        // dd($request->all());
      
        $targetArr = $finalArr = $intrMarkData = $characterAssmtAchievedWtArr = $totalParticular = $totalEvent = [];


        $allotedTradeArr = Trade::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();


        //get recruit data for recruit profile option

        $recruitInfo = Recruit::when($request->recruit_id,function($query,$recruitID){
                                $query->where('id',$recruitID);
                              })
                              ->when($request->recruit_no,function($query,$recruitNo){
                                $query->where('recruit_no',$recruitNo);
                              })
                              ->when($request->chest_no,function($query,$chestNO){
                                 $query->where('army_no',$chestNO);
                              })->first();
                              
                         
   

        //get course result data for term wise course result option aggregated profile option
        $termList = Term::pluck('term.name', 'term.id')->toArray();

        $squadList = Squad::join('recruit_to_squad', 'recruit_to_squad.squad_id', '=', 'squad.id')
                          ->pluck('squad.name', 'recruit_to_squad.recruit_id')->toArray();

        //get total event and particular mark / wt
        $eventData = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                                    ->where('event_wt_distr.batch_id', $recruitInfo->batch->id)
                                    ->where('event.status', '1')
                                    ->select(DB::raw('sum(event_wt_distr.mark) as event_mark'), DB::raw('sum(event_wt_distr.weight) as event_weight'))
                                    ->first();

        $particularData = ParticularWtDistr::where('particular_wt_distr.batch_id',  $recruitInfo->batch->id)
                                             ->whereNull('particular_wt_distr.trade_id')
                                            ->select(DB::raw('sum(particular_wt_distr.mark) as mark'), DB::raw('sum(particular_wt_distr.weight) as weight'))
                                            ->first();

        $headerMksWtTotalArr = [];
        if (!empty($eventData)) {
            $headerMksWtTotalArr['total_mark'] = (!empty($eventData->event_mark) ? $eventData->event_mark : 0) + (!empty($particularData->mark) ? $particularData->mark : 0);
            $headerMksWtTotalArr['total_weight'] = !empty($eventData->event_weight) ? $eventData->event_weight : 0;
        }
        //end get event and particular mark / wt

        //get assigned mark data (marking table)

        $markArr = Marking::where('batch_id',  $recruitInfo->batch->id)
                            ->where('marking.recruit_id', $recruitInfo->id)
                            ->groupBy('term_id')
                            ->selectRaw('term_id,SUM(mark) as mark,SUM(weight) AS weight')
                            ->get()
                            ->keyBy('term_id');

        /*Start:Character Assessment  */
        //get CharacterAssessment Info
        $characterAssessmentInfo = CharacterAssessment::join('character_assmt_wt_distr', 'character_assessment.id', 'character_assmt_wt_distr.character_assessment_id')
                                                        ->where('character_assmt_wt_distr.batch_id',  $recruitInfo->batch->id)
                                                        ->orderBy('character_assessment.order', 'asc')
                                                        ->select('character_assessment.id as id', 'character_assessment.name as name', 'character_assmt_wt_distr.mark as mark', 'character_assmt_wt_distr.weight as weight')
                                                        ->get();

        $characterAssessmentList = [];
        $characterAssessmentWeightMarkRange = [];
        $characterAssessmentTotalMarkRange = 0;
        $characterAssessmentTotalWeightRange = 0;

        if (!empty($characterAssessmentInfo)) {
            foreach ($characterAssessmentInfo as $assessment) {
                $characterAssessmentList[$assessment['id']] = $assessment['name'];
                $characterAssessmentWeightMarkRange[] = [
                    'weight' => $assessment['weight'],
                    'mark' => $assessment['mark'],
                ];

                // Calculate CharacterAssessment total mark and total weight range
                $characterAssessmentTotalMarkRange += $assessment['mark'];
                $characterAssessmentTotalWeightRange += $assessment['weight'];
            }
        }

        /*Start:Observation mark  */
        //get observation mark and wt
        $observationWtDisArr = ObservationWtDistr::where('batch_id',  $recruitInfo->batch->id)
            ->whereIn('observer_id', [1, 2, 3])
            ->select('observer_id', 'weight', 'mark')
            ->get();

        // Initialize arrays
        $rectOicObservationWtDisInfo = [];
        $siObservationWtDisInfo = [];
        $ciObservationWtDisInfo = [];

        // Populate arrays based on observer_id
        if (!empty($observationWtDisArr)) {
            foreach ($observationWtDisArr as $item) {
                if ($item->observer_id == 1) {
                    $rectOicObservationWtDisInfo['mark'] = $item->mark ?? null;
                    $rectOicObservationWtDisInfo['weight'] = $item->weight ?? null;
                } elseif ($item->observer_id == 2) {
                    $siObservationWtDisInfo['mark'] = $item->mark ?? null;
                    $siObservationWtDisInfo['weight'] = $item->weight ?? null;
                } elseif ($item->observer_id == 3) {
                    $ciObservationWtDisInfo['mark'] = $item->mark ?? null;
                    $ciObservationWtDisInfo['weight'] = $item->weight ?? null;
                }
            }
        }

        $eventMarkingArr = Marking::where('batch_id',  $recruitInfo->batch->id)
            ->where('marking.recruit_id', $recruitInfo->id)
            ->selectRaw('recruit_id,SUM(mark)as total_mark,SUM(weight)AS total_weight')
            ->first();


        $CharacterObservationMarkingArr = CharacterAssessmentMarking::where('batch_id',  $recruitInfo->batch->id)
            ->where('recruit_id', $recruitInfo->id)
            ->groupBy('recruit_id')
            ->selectRaw('recruit_id,SUM(mark)as total_mark,SUM(weight)AS total_weight')
            ->first();

        // Fetch observation data for both observer 1 (RectOic), observer 2 (Si), observer 3 (Ci)
        $observationData = ObservationMarking::where('batch_id',  $recruitInfo->batch->id)
            ->where('recruit_id', $recruitInfo->id)
            ->whereIn('observer_id', [1, 2, 3])
            ->select('recruit_id', 'observer_id', 'weight', 'mark')
            ->get()->groupBy(['recruit_id', 'observer_id'])->map(function ($item) {
                return $item->map(function ($value) {
                    return $value->first();
                });
            });


        $observationTotalDataArr =   $observationData->map(function ($item) {
            return ['total_mark' => $item->sum('mark'), 'total_weight' => $item->sum('weight')];
        });

        //grand total
        $grandTotal['total_weight'] = (isset($eventMarkingArr['total_weight']) ? $eventMarkingArr['total_weight'] : 0)
            + (isset($CharacterObservationMarkingArr['total_weight']) ? $CharacterObservationMarkingArr['total_weight'] : 0)
            + (isset($observationTotalDataArr[$recruitInfo->id]['total_weight']) ? $observationTotalDataArr[$recruitInfo->id]['total_weight'] : 0);

        $grandTotal['total_mark'] = (isset($eventMarkingArr['total_mark']) ? $eventMarkingArr['total_mark'] : 0)
            + (isset($CharacterObservationMarkingArr['total_mark']) ? $CharacterObservationMarkingArr['total_mark'] : 0)
            + (isset($observationTotalDataArr[$recruitInfo->id]['total_mark']) ? $observationTotalDataArr[$recruitInfo->id]['total_mark'] : 0);
            
        if ($request->view == 'print') {
            return view('report.recruitProfile.print.viewReport')->with(compact(
                'request',
                'recruitInfo',
                'termList',
                'squadList',
                'headerMksWtTotalArr',
                'allotedTradeArr',
                'markArr',
                'characterAssessmentTotalMarkRange',
                'characterAssessmentTotalWeightRange',
                'rectOicObservationWtDisInfo',
                'siObservationWtDisInfo',
                'ciObservationWtDisInfo',
                'eventMarkingArr',
                'CharacterObservationMarkingArr',
                'observationWtDisArr',
                'observationData',
                'observationTotalDataArr',
                'grandTotal'
            ));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.recruitProfile.print.viewReport', compact(
            //     'request',
            //     'recruitInfo',
            //     'markList',
            //     'termList',
            //     'squadList',
            //     'totalMark',
            //     'headerMksWtTotalArr',
            //     'markData',
            //     'observationMksWt',
            //     'totalObsnMark',
            //     'totalObsnWeight',
            //     'allotedTradeArr',
            //     'tradeArr',
            //     'totalAllInstrAssessmentWt',
            //     'totalMutualAssessmentWt',
            //     'totalBnComdWt',
            //     'totalDyComdtWt',
            //     'totalComdtWt'
            // ))
            //     ->setPaper('a4', 'landscape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('Recruit_Profile.pdf');

            $mpdf = new \Mpdf\Mpdf([

                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('report.recruitProfile.print.viewReport',  compact(
                'request',
                'recruitInfo',
                'termList',
                'squadList',
                'headerMksWtTotalArr',
                'allotedTradeArr',
                'markArr',
                'characterAssessmentTotalMarkRange',
                'characterAssessmentTotalWeightRange',
                'rectOicObservationWtDisInfo',
                'siObservationWtDisInfo',
                'ciObservationWtDisInfo',
                'eventMarkingArr',
                'CharacterObservationMarkingArr',
                'observationWtDisArr',
                'observationData',
                'observationTotalDataArr',
                'grandTotal'
            ))->render();

            $mpdf->defaultfooterfontsize = 7;
            $mpdf->defaultfooterfontstyle = 'R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();

            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('Recruit_Profile.pdf');
        } elseif ($request->view == 'excel') {

            $viewFile = 'report.recruitProfile.print.viewReport';
            $downloadFileName = 'Recruit_Profile.xlsx';
            $data['request'] = $request;
            $data['recruitInfo'] = $recruitInfo;
            $data['termList'] = $termList;
            $data['squadList'] = $squadList;
            $data['allotedTradeArr'] = $allotedTradeArr;
            $data['headerMksWtTotalArr'] = $headerMksWtTotalArr;
            $data['markArr'] = $markArr;
            $data['eventMarkingArr'] = $eventMarkingArr;
            $data['characterAssessmentTotalMarkRange'] = $characterAssessmentTotalMarkRange;
            $data['characterAssessmentTotalWeightRange'] = $characterAssessmentTotalWeightRange;
            $data['rectOicObservationWtDisInfo'] = $rectOicObservationWtDisInfo;
            $data['siObservationWtDisInfo'] = $siObservationWtDisInfo;
            $data['ciObservationWtDisInfo'] = $ciObservationWtDisInfo;
            $data['CharacterObservationMarkingArr'] = $CharacterObservationMarkingArr;
            $data['observationWtDisArr'] = $observationWtDisArr;
            $data['observationData'] = $observationData;
            $data['observationTotalDataArr'] = $observationTotalDataArr;
            $data['grandTotal'] = $grandTotal;

            return Excel::download(new ExcelExport($viewFile, $data), $downloadFileName);
        } else {
            return view('report.recruitProfile.viewReport')->with(compact(
                'request',
                'recruitInfo',
                'termList',
                'squadList',
                'headerMksWtTotalArr',
                'allotedTradeArr',
                'markArr',
                'characterAssessmentTotalMarkRange',
                'characterAssessmentTotalWeightRange',
                'rectOicObservationWtDisInfo',
                'siObservationWtDisInfo',
                'ciObservationWtDisInfo',
                'eventMarkingArr',
                'CharacterObservationMarkingArr',
                'observationWtDisArr',
                'observationData',
                'observationTotalDataArr',
                'grandTotal'
            ));
        }
    }

    public function getBatch(Request $request)
    {
        $html = '';
        $batchList = Batch::where('training_year_id', $request->training_year_id)
                            ->where('status', '!=', '0')
                            ->orderBy('id', 'desc')
                            ->pluck('name', 'id')
                            ->prepend(__('label.SELECT_BATCH_OPT'), '0')
                            ->toArray();
                            
        if (!empty($batchList)) {
            $html = view('report.recruitProfile.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getRecruit(Request $request)
    {
        $recruitList = Recruit::where('batch_id', $request->batch_id)
            ->pluck('full_name', 'id')->prepend(__('label.SELECT_RECRUIT_OPT'), '0')->toArray();

        $html = view('report.recruitProfile.getRecruit', compact('recruitList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getBattery(Request $request)
    {
        $battery = '';
        //get center list

        $batteryList = BatteryToSquad::join('battery', 'battery.id', '=', 'battery_to_squad.battery_id')
            ->where('battery_to_squad.batch_id', $request->batch_id)
            ->pluck('battery.name', 'battery.id')->prepend(__('label.SELECT_BATTERY_OPT'), '0')->toArray();

        if (!empty($batteryList)) {
            $battery = view('report.recruitList.showBattery', compact('batteryList'))->render();
        }
        return response()->json(['battery' => $battery]);
    }

    public function filter(Request $request)
    {
        $recruitNo = Helper::arrayToStringUseComma($request->recruit_no);
        $chestNo = Helper::arrayToStringUseComma($request->chest_no);
        return redirect('recruitProfile?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id
            . '&recruit_id=' . $request->recruit_id . '&recruit_no=' . $recruitNo . '&chest_no=' . $chestNo . '&battery_id=' . $request->battery_id);
    }

    public function loadRecruitName(Request $request)
    {
        $query = "%" . $request->search_keyword . "%";
        $nameArr = Recruit::select('full_name', 'id')->where('status', '1')
            ->where('full_name', 'like', $query);
        $nameArr = $nameArr->orderBy('id', 'asc')->get();
        $view = view('report.recruitProfile.showName', compact('nameArr'))->render();
        return response()->json(['html' => $view]);
    }
}
