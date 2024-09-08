<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\Batch;
use App\Models\Battery;
use App\Models\BatteryToSquad;
use App\Models\CharacterAssessment;
use App\Models\CharacterAssessmentMarking;
use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\ObservationMarking;
use App\Models\ObservationWtDistr;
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

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')];

        $batteryList = array('0' => __('label.ALL_BATTERY'));

        if ($request->generate == 'true') {
            $batchId = $request->batch_id;
            $sortByList = ['army_no' => __('label.ARMY_NO'), 'recruit_no' => __('label.RECRUIT_NO'), 'position_asc' => __('label.POSITION_ASC'), 'position_desc' => __('label.POSITION_DESC')];

            $batchList = Batch::where('training_year_id', $request->training_year_id)
                ->where('batches.status', '!=', '0')
                ->orderBy('id', 'desc')
                ->pluck('name', 'id')->prepend(__('label.SELECT_BATCH_OPT'), '0')->toArray();

            $activeTerm = TermToBatch::where('batch_id', $request->batch_id)
                ->where('active', '1')->select('term_id')->first();

            $lastCloseTerm = RecruitToSquad::join('term', 'term.id', '=', 'recruit_to_squad.term_id')
                ->where('term.status', '1')
                ->where('recruit_to_squad.batch_id', $request->batch_id)->orderBy('term.order', 'desc')
                ->select('term.id as term_id')->first();

            $termId = '';
            if (!empty($activeTerm)) {
                $termId = $activeTerm->term_id;
            } else {
                if (!empty($lastCloseTerm)) {
                    $termId = $lastCloseTerm->term_id;
                }
            }

            $tradeList = RecruitToTrade::join('trade', 'trade.id', 'recruit_to_trade.trade_id')
                ->where('trade.status', '1')
                ->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();

            //get battery list
            $batteryList = BatteryToSquad::join('recruit_to_squad', 'recruit_to_squad.squad_id', 'battery_to_squad.squad_id')
                ->Join('battery', 'battery.id', 'battery_to_squad.battery_id')
                ->distinct('battery_to_squad.battery_id')
                ->pluck('battery.name', 'battery.id')
                ->prepend(__('label.ALL_BATTERY'), '0')->toArray();

            // get recruit data

            $recruitArr = RecruitToSquad::join('recruit', 'recruit.id', '=', 'recruit_to_squad.recruit_id')
                ->leftJoin('battery_to_squad', function ($join) use ($batchId) {
                    $join->on('battery_to_squad.squad_id', 'recruit_to_squad.squad_id')->where('battery_to_squad.batch_id', $batchId);
                })->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->where('recruit_to_squad.batch_id', $request->batch_id)
                ->distinct('recruit_to_squad.recruit_id')
                ->when($request->battery_id, function ($query, $batteryId) {
                    return $query->where('battery_to_squad.battery_id', $batteryId);
                })->select('recruit.*', 'arms_service.code as arms_service', 'recruit_to_squad.squad_id', 'battery_to_squad.battery_id')
                ->when(($request->sort == 'recruit_no'), function ($query) {
                    return $query->orderBy('recruit.recruit_no', 'asc');
                })->when(($request->sort == 'army_no' || empty($request->sort)), function ($query) {
                return $query->orderBy('recruit.army_no', 'asc');
            })->get();

            //get total event and particular mark / wt
            $eventData = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                ->where('event_wt_distr.batch_id', $request->batch_id)
                ->where('event.status', '1')
                ->select(DB::raw('sum(event_wt_distr.mark) as event_mark'), DB::raw('sum(event_wt_distr.weight) as event_weight'))
                ->first();

            $particularData = ParticularWtDistr::where('particular_wt_distr.batch_id', $request->batch_id)->whereNull('particular_wt_distr.trade_id')
                ->select(DB::raw('sum(particular_wt_distr.mark) as mark'), DB::raw('sum(particular_wt_distr.weight) as weight'))->first();

            $headerMksWtTotalArr = [];
            if (!empty($eventData)) {
                // foreach ($eventMksWtArr as $item) {
                $headerMksWtTotalArr['total_mark'] = (!empty($eventData->event_mark) ? $eventData->event_mark : 0) + (!empty($particularData->mark) ? $particularData->mark : 0);
                $headerMksWtTotalArr['total_weight'] = !empty($eventData->event_weight) ? $eventData->event_weight : 0;
                // }
            }
            //end get event and particular mark / wt

            //get assigned mark data (marking table)
            $eventMarkArr = Marking::where('batch_id', $request->batch_id)
                ->select('marking.*')->get();

            $eventMarkData = [];
            if (!$eventMarkArr->isEmpty()) {
                foreach ($eventMarkArr as $mark) {
                    $eventMarkData[$mark->recruit_id]['achieved_mark'] = !empty($eventMarkData[$mark->recruit_id]['achieved_mark']) ? $eventMarkData[$mark->recruit_id]['achieved_mark'] : 0;
                    $eventMarkData[$mark->recruit_id]['achieved_mark'] += $mark->mark;

                    $eventMarkData[$mark->recruit_id]['achieved_wt'] = !empty($eventMarkData[$mark->recruit_id]['achieved_wt']) ? $eventMarkData[$mark->recruit_id]['achieved_wt'] : 0;
                    $eventMarkData[$mark->recruit_id]['achieved_wt'] += $mark->weight;
                }
            }

            /*Start:Character Assessment  */
            //get CharacterAssessment Info
            $characterAssessmentInfo = CharacterAssessment::join('character_assmt_wt_distr', 'character_assessment.id', 'character_assmt_wt_distr.character_assessment_id')
                ->where('character_assmt_wt_distr.batch_id', $request->batch_id)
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

            $characterAssessmentData = CharacterAssessmentMarking::where('batch_id', $request->batch_id)
                ->select('role_id', 'recruit_id', 'weight', 'mark')->get();

            $characterAssessmentDataArr = [];
            $recruitTotalCharacMark = [];
            $recruitTotalCharacWeight = [];

            if (!empty($characterAssessmentData)) {
                foreach ($characterAssessmentData as $item) {
                    $characterAssessmentDataArr['mark'][$item->role_id][$item->recruit_id] = isset($item->mark) ? $item->mark : null;
                    $characterAssessmentDataArr['weight'][$item->role_id][$item->recruit_id] = isset($item->weight) ? $item->weight : null;

                    // Calculate charac total mark and weight for each recruit (recruit_id)
                    if (isset($item->mark)) {
                        if (!isset($recruitTotalCharacMark[$item->recruit_id])) {
                            $recruitTotalCharacMark[$item->recruit_id] = 0;
                        }
                        $recruitTotalCharacMark[$item->recruit_id] += $item->mark;
                    }

                    if (isset($item->weight)) {
                        if (!isset($recruitTotalCharacWeight[$item->recruit_id])) {
                            $recruitTotalCharacWeight[$item->recruit_id] = 0;
                        }
                        $recruitTotalCharacWeight[$item->recruit_id] += $item->weight;
                    }
                }
            }

            /*End:Character Assessment  */

            /*Start:Observation mark  */
            //get observation mark and wt
            $observationWtDisArr = ObservationWtDistr::where('batch_id', $request->batch_id)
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

            // Fetch observation data for both observer 1 (RectOic), observer 2 (Si), observer 3 (Ci)
            $observationData = ObservationMarking::where('batch_id', $request->batch_id)
                ->whereIn('observer_id', [1, 2, 3])
                ->select('recruit_id', 'observer_id', 'weight', 'mark')
                ->get();

            // Initialize arrays
            $rectOicObsnDataArr = [];
            $siObsnDataArr = [];
            $ciObsnDataArr = [];

            // Populate arrays based on observer_id
            if (!empty($observationData)) {
                foreach ($observationData as $item) {
                    if ($item->observer_id == 1) {
                        $rectOicObsnDataArr['mark'][$item->recruit_id] = $item->mark ?? null;
                        $rectOicObsnDataArr['weight'][$item->recruit_id] = $item->weight ?? null;
                    } elseif ($item->observer_id == 2) {
                        $siObsnDataArr['mark'][$item->recruit_id] = $item->mark ?? null;
                        $siObsnDataArr['weight'][$item->recruit_id] = $item->weight ?? null;
                    } elseif ($item->observer_id == 3) {
                        $ciObsnDataArr['mark'][$item->recruit_id] = $item->mark ?? null;
                        $ciObsnDataArr['weight'][$item->recruit_id] = $item->weight ?? null;
                    }
                }
            }
            /*End:Observation mark  */

            $targetArr = [];
            if (!empty($recruitArr)) {
                foreach ($recruitArr as $recruit) {
                    $targetArr[$recruit->id]['recruit_no'] = $recruit->recruit_no;
                    $targetArr[$recruit->id]['army_no'] = $recruit->army_no;
                    $targetArr[$recruit->id]['trade'] = isset($tradeList[$recruit->id]) ? $tradeList[$recruit->id] : null;
                    $targetArr[$recruit->id]['photo'] = $recruit->photo;
                    $targetArr[$recruit->id]['name'] = $recruit->full_name . (!empty($recruit->nick_name) ? ' (' . $recruit->nick_name . ')' : '');
                    $targetArr[$recruit->id]['battery_id'] = $recruit->battery_id;
                    $targetArr[$recruit->id]['achieved_event_mark'] = isset($eventMarkData[$recruit->id]['achieved_mark']) ? $eventMarkData[$recruit->id]['achieved_mark'] : null;
                    $targetArr[$recruit->id]['achieved_event_wt'] = isset($eventMarkData[$recruit->id]['achieved_wt']) ? $eventMarkData[$recruit->id]['achieved_wt'] : null;

                    //event total
                    $targetArr[$recruit->id]['total_event_wt'] = isset($eventMarkData[$recruit->id]['achieved_wt']) ? $eventMarkData[$recruit->id]['achieved_wt'] : null;
                    $targetArr[$recruit->id]['total_event_mark'] = isset($eventMarkData[$recruit->id]['achieved_mark']) ? $eventMarkData[$recruit->id]['achieved_mark'] : null;

                    //character assessment total
                    $targetArr[$recruit->id]['total_character_assess_weight'] = (isset($recruitTotalCharacWeight[$recruit->id]) ? $recruitTotalCharacWeight[$recruit->id] : 0);
                    $targetArr[$recruit->id]['total_character_assess_mark'] = (isset($recruitTotalCharacMark[$recruit->id]) ? $recruitTotalCharacMark[$recruit->id] : 0);

                    //obsn total
                    $targetArr[$recruit->id]['total_obsn_weight'] = (isset($rectOicObsnDataArr['weight'][$recruit->id]) ? $rectOicObsnDataArr['weight'][$recruit->id] : 0)
                         + (isset($siObsnDataArr['weight'][$recruit->id]) ? $siObsnDataArr['weight'][$recruit->id] : 0)
                         + (isset($ciObsnDataArr['weight'][$recruit->id]) ? $ciObsnDataArr['weight'][$recruit->id] : 0);

                    $targetArr[$recruit->id]['total_obsn_mark'] = (isset($rectOicObsnDataArr['mark'][$recruit->id]) ? $rectOicObsnDataArr['mark'][$recruit->id] : 0)
                         + (isset($siObsnDataArr['mark'][$recruit->id]) ? $siObsnDataArr['mark'][$recruit->id] : 0)
                         + (isset($ciObsnDataArr['mark'][$recruit->id]) ? $ciObsnDataArr['mark'][$recruit->id] : 0);

                    //grand total
                    $targetArr[$recruit->id]['total_weight'] = (isset($targetArr[$recruit->id]['total_event_wt']) ? $targetArr[$recruit->id]['total_event_wt'] : 0)
                         + (isset($targetArr[$recruit->id]['total_character_assess_weight']) ? $targetArr[$recruit->id]['total_character_assess_weight'] : 0)
                         + (isset($targetArr[$recruit->id]['total_obsn_weight']) ? $targetArr[$recruit->id]['total_obsn_weight'] : 0);

                    $targetArr[$recruit->id]['total_mark'] = (isset($targetArr[$recruit->id]['total_event_mark']) ? $targetArr[$recruit->id]['total_event_mark'] : 0)
                         + (isset($targetArr[$recruit->id]['total_character_assess_mark']) ? $targetArr[$recruit->id]['total_character_assess_mark'] : 0)
                         + (isset($targetArr[$recruit->id]['total_obsn_mark']) ? $targetArr[$recruit->id]['total_obsn_mark'] : 0);

                }
            }

            // Here: Calculate overall positions based on 'total_weight'

            // Sort the array by 'total_weight' in descending order
            uasort($targetArr, function ($a, $b) {
                return $b['total_weight'] <=> $a['total_weight'];
            });

            $currentPosition = 1; // Start from position 1
            $previousWeight = null; // To keep track of the previous total_weight
            $positionCounter = 1; // Counter to track the unique positions

            foreach ($targetArr as $recruitId => $data) {
                if ($previousWeight !== null && $data['total_weight'] == $previousWeight) {
                    // If the current total_weight is the same as the previous, assign the same position
                    $data['position'] = $currentPosition;
                } else {
                    // If different, assign a new position and update the current position
                    $data['position'] = $positionCounter;
                    $currentPosition = $positionCounter;
                }
                $targetArr[$recruitId]['position'] = $currentPosition; //assign position to main array
                $previousWeight = $data['total_weight'];
                $positionCounter++; // Increment the position counter for the next unique entry
            }

            // Here: Sort the array based on 'position' in ascending or descending order, army and recruit_no ascending order
            $sortOrder = $request->sort;
            uasort($targetArr, function ($a, $b) use ($sortOrder) {
                if ($sortOrder === 'position_asc') {
                    return $a['position'] <=> $b['position'];
                } elseif ($sortOrder === 'position_desc') {
                    return $b['position'] <=> $a['position'];
                } elseif ($sortOrder === 'army_no') {
                    return $a['army_no'] <=> $b['army_no'];
                } elseif ($sortOrder === 'recruit_no') {
                    return $a['recruit_no'] <=> $b['recruit_no'];
                } else {
                    return $a['army_no'] <=> $b['army_no'];
                }
            });

// dd($targetArr);


            if ($request->view == 'print') {
                return view('report.courseResult.print.index')->with(compact(
                    'trainingYearList',
                    'batchList',
                    'headerMksWtTotalArr',
                    'targetArr',
                    'batteryList',
                    'sortByList',

                    'rectOicObservationWtDisInfo',
                    'siObservationWtDisInfo',
                    'ciObservationWtDisInfo',
                    'characterAssessmentList',
                    'characterAssessmentWeightMarkRange',
                    'characterAssessmentTotalMarkRange',
                    'characterAssessmentTotalWeightRange',
                    'characterAssessmentDataArr',
                    'recruitTotalCharacMark',
                    'recruitTotalCharacWeight',
                    'rectOicObsnDataArr',
                    'siObsnDataArr',
                    'ciObsnDataArr',
                ));
            } elseif ($request->view == 'pdf') {

                $mpdf = new \Mpdf\Mpdf([

                    'default_font' => 'nikosh',
                    'mode' => 'utf-8',
                ]);

                $html = view('report.courseResult.print.index', compact('request',
                    'trainingYearList',
                    'batchList',
                    'headerMksWtTotalArr',
                    'targetArr',
                    'batteryList',
                    'sortByList',


                    'rectOicObservationWtDisInfo',
                    'siObservationWtDisInfo',
                    'ciObservationWtDisInfo',
                    'characterAssessmentList',
                    'characterAssessmentWeightMarkRange',
                    'characterAssessmentTotalMarkRange',
                    'characterAssessmentTotalWeightRange',
                    'characterAssessmentDataArr',
                    'recruitTotalCharacMark',
                    'recruitTotalCharacWeight',
                    'rectOicObsnDataArr',
                    'siObsnDataArr',
                    'ciObsnDataArr',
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
                $data['headerMksWtTotalArr'] = $headerMksWtTotalArr;
                $data['targetArr'] = $targetArr;
                $data['sortByList'] = $sortByList;
                $data['batteryList'] = $batteryList;


                $data['rectOicObservationWtDisInfo'] = $rectOicObservationWtDisInfo;
                $data['siObservationWtDisInfo'] = $siObservationWtDisInfo;
                $data['ciObservationWtDisInfo'] = $ciObservationWtDisInfo;
                $data['characterAssessmentList'] = $characterAssessmentList;
                $data['characterAssessmentWeightMarkRange'] = $characterAssessmentWeightMarkRange;
                $data['characterAssessmentTotalMarkRange'] = $characterAssessmentTotalMarkRange;
                $data['characterAssessmentTotalWeightRange'] = $characterAssessmentTotalWeightRange;
                $data['characterAssessmentDataArr'] = $characterAssessmentDataArr;
                $data['recruitTotalCharacMark'] = $recruitTotalCharacMark;
                $data['recruitTotalCharacWeight'] = $recruitTotalCharacWeight;
                $data['rectOicObsnDataArr'] = $rectOicObsnDataArr;
                $data['siObsnDataArr'] = $siObsnDataArr;
                $data['ciObsnDataArr'] = $ciObsnDataArr;

                return Excel::download(new ExcelExport($viewFile, $data), $downloadFileName);
            } else {
                return view('report.courseResult.index')->with(compact(
                    'trainingYearList',
                    'batchList',
                    'headerMksWtTotalArr',
                    'targetArr',
                    'sortByList',
                    'batteryList',


                    'rectOicObservationWtDisInfo',
                    'siObservationWtDisInfo',
                    'ciObservationWtDisInfo',
                    'characterAssessmentList',
                    'characterAssessmentWeightMarkRange',
                    'characterAssessmentTotalMarkRange',
                    'characterAssessmentTotalWeightRange',
                    'characterAssessmentDataArr',
                    'recruitTotalCharacMark',
                    'recruitTotalCharacWeight',
                    'rectOicObsnDataArr',
                    'siObsnDataArr',
                    'ciObsnDataArr',
                ));
            }
        } else {
            return view('report.courseResult.index')->with(compact('trainingYearList', 'batchList', 'batteryList'));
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
        $batteryList = ['0' => __('label.ALL_BATTERY')] + Battery::where('battery.center_id', 1)
            ->pluck('battery.name', 'battery.id')->toArray();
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
