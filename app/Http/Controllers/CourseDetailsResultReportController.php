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
use App\Models\Squad;
use App\Models\Subject;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use DB;
use Helper;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Validator;

class CourseDetailsResultReportController extends Controller
{

    public function index(Request $request)
    {

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')];

        $batteryList = array('0' => __('label.ALL_BATTERY'));

        if ($request->generate == 'true') {

            $batchId = $request->batch_id;

            $sortByList = ['army_no' => __('label.ARMY_NO'), 'recruit_no' => __('label.RECRUIT_NO'), 'position_asc' => __('label.POSITION_ASC'), 'position_desc' => __('label.POSITION_DESC')];

            //get batch list
            $batchList = Batch::where('training_year_id', $request->training_year_id)
                ->where('batches.status', '!=', '0')
                ->orderBy('id', 'desc')
                ->pluck('name', 'id')->prepend(__('label.SELECT_BATCH_OPT'), '0')->toArray();

            //get subject list
            $subjectList = Subject::where('subject.status', '1')
                ->pluck('subject.name', 'subject.id')->toArray();

            //get event list and mks/wt
            $eventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                ->join('subject', 'subject.id', 'event_wt_distr.subject_id')
                ->join('term_to_event', 'term_to_event.event_id', 'event.id')
                ->distinct('event_wt_distr.subject_id')
                ->where('term_to_event.batch_id', $request->batch_id)
                ->where('event_wt_distr.batch_id', $request->batch_id)
                ->select('subject.id as subject_id', 'event.name as event_name', 'event_wt_distr.particular', 'event.id as event_id', 'event_wt_distr.mark', 'event_wt_distr.weight')
                ->orderBy('subject.order', 'asc')
                ->orderBy('event.order', 'asc')
                ->get();

            $eventList = $eventData = $totalEvent = [];
            if (!empty($eventArr)) {
                foreach ($eventArr as $item) {
                    $eventList[$item->subject_id][$item->event_id]['particular'] = $item->particular;
                    $eventList[$item->subject_id][$item->event_id]['event_name'] = $item->event_name;

                    $eventData[$item->subject_id][$item->event_id]['mark'] = $item->mark;
                    $eventData[$item->subject_id][$item->event_id]['weight'] = $item->weight;

                    $totalEvent['total_event_mark'] = !empty($totalEvent['total_event_mark']) ? $totalEvent['total_event_mark'] : 0;
                    $totalEvent['total_event_mark'] += $item->mark;

                    $totalEvent['total_event_weight'] = !empty($totalEvent['total_event_weight']) ? $totalEvent['total_event_weight'] : 0;
                    $totalEvent['total_event_weight'] += $item->weight;
                }
            }

            //get particular list and particulr mks/wt
            //get particular list
            $particularList = ParticularWtDistr::join('particular', 'particular.id', 'particular_wt_distr.particular_id')
                ->where('particular_wt_distr.batch_id', $request->batch_id)
                ->select(DB::raw("CONCAT(particular_wt_distr.subject_id,'_',particular_wt_distr.event_id,'_',particular_wt_distr.particular_id) as event_particular_id"), 'particular.name')
                ->orderBy('particular.order', 'asc')
                ->pluck('particular.name', 'event_particular_id')->toArray();

            //get particular mks/wt
            $particularArr = ParticularWtDistr::join('particular', 'particular.id', '=', 'particular_wt_distr.particular_id') //optional join
                ->where('particular_wt_distr.batch_id', $request->batch_id)
                ->select(
                    DB::raw('sum(particular_wt_distr.mark) as mark'),
                    DB::raw('sum(particular_wt_distr.weight) as weight'),
                    'particular_wt_distr.subject_id',
                    'particular_wt_distr.particular_id',
                    'particular_wt_distr.event_id',
                    'particular_wt_distr.trade_id'
                )
                ->groupBy('particular_wt_distr.subject_id')
                ->groupBy('particular_wt_distr.event_id')
                ->groupBy('particular_wt_distr.particular_id')
                ->groupBy('particular_wt_distr.trade_id')
                ->orderBy('particular.order', 'asc')
                ->get();

            //End Trade event Wt & Mks

            $particularData = $totalParticular = [];
            $rowspan = [];
            if (!empty($particularArr)) {
                foreach ($particularArr as $particular) {

                    $particularData[$particular->subject_id][$particular->event_id][$particular->particular_id]['mark'] = $particular->mark;
                    $particularData[$particular->subject_id][$particular->event_id][$particular->particular_id]['weight'] = $particular->weight;

                    $totalParticular[$particular->subject_id][$particular->event_id]['total_particular_mark'] = !empty($totalParticular[$particular->subject_id][$particular->event_id]['total_particular_mark']) ? $totalParticular[$particular->subject_id][$particular->event_id]['total_particular_mark'] : 0;
                    $totalParticular[$particular->subject_id][$particular->event_id]['total_particular_mark'] += $particular->mark;

                    $totalParticular[$particular->subject_id][$particular->event_id]['total_particular_weight'] = !empty($totalParticular[$particular->subject_id][$particular->event_id]['total_particular_weight']) ? $totalParticular[$particular->subject_id][$particular->event_id]['total_particular_weight'] : 0;
                    $totalParticular[$particular->subject_id][$particular->event_id]['total_particular_weight'] += $particular->weight;

                    $totalParticular['total_particular_mark'] = !empty($totalParticular['total_particular_mark']) ? $totalParticular['total_particular_mark'] : 0;
                    $totalParticular['total_particular_mark'] += $particular->mark;

                }
            }

            // get event total
            $eventTotalMks = (isset($totalEvent['total_event_mark']) ? $totalEvent['total_event_mark'] : 0) + (isset($totalParticular['total_particular_mark']) ? $totalParticular['total_particular_mark'] : 0);
            $eventTotalWt = (isset($totalEvent['total_event_weight']) ? $totalEvent['total_event_weight'] : 0);
            //   end: get event total

            //get grand total
            $grandTotalMark = (isset($totalEvent['total_event_mark']) ? $totalEvent['total_event_mark'] : 0) + (isset($totalParticular['total_particular_mark']) ? $totalParticular['total_particular_mark'] : 0);
            $grandTotalWt = (isset($totalEvent['total_event_weight']) ? $totalEvent['total_event_weight'] : 0);

            //get subject header colspan number based on subjectwise event and particular
            //count event
            $countEventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                ->where('event_wt_distr.particular', '0')
                ->where('event_wt_distr.batch_id', $request->batch_id)
                ->select(DB::raw('count(event_wt_distr.event_id) as total_event'), 'event_wt_distr.subject_id')
                ->groupBy('event_wt_distr.subject_id')
                ->get();
            $countEventList = [];
            if (!empty($countEventArr)) {
                foreach ($countEventArr as $val) {
                    $countEventList[$val->subject_id] = $val->total_event;
                }
            }

            $totalEventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                ->where('event_wt_distr.particular', '1')
                ->where('event_wt_distr.batch_id', $request->batch_id)
                ->select(DB::raw('count(event_wt_distr.event_id) as total_event'), 'event_wt_distr.subject_id')
                ->groupBy('event_wt_distr.subject_id')
                ->get();
            $totalEventList = [];
            if (!empty($totalEventArr)) {
                foreach ($totalEventArr as $val) {
                    $totalEventList[$val->subject_id] = $val->total_event;
                }
            }
            //count particular
            $countParticulartArr = ParticularWtDistr::where('particular_wt_distr.batch_id', $request->batch_id)
                ->select(DB::raw('count(particular_wt_distr.particular_id) as total_particular'), 'particular_wt_distr.subject_id')
                ->groupBy('particular_wt_distr.subject_id')
                ->get();
            $countParticularList = [];
            if (!empty($countParticulartArr)) {
                foreach ($countParticulartArr as $value) {
                    $countParticularList[$value->subject_id] = $value->total_particular;
                }
            }

            //end table header data query
            //start table body data
            //get recruit data
            $squadList = Squad::where('status', '1')->pluck('name', 'id')->toArray();

            //get battery list
            $batteryList = BatteryToSquad::join('recruit_to_squad', 'recruit_to_squad.squad_id', 'battery_to_squad.squad_id')
                ->Join('battery', 'battery.id', 'battery_to_squad.battery_id')
                ->distinct('battery_to_squad.battery_id')
                ->pluck('battery.name', 'battery.id')
                ->prepend(__('label.ALL_BATTERY'), '0')->toArray();

            $activeTerm = TermToBatch::where('batch_id', $request->batch_id)
                ->where('active', '1')
                ->select('term_id')->first();

            $lastCloseTerm = RecruitToSquad::join('term', 'term.id', '=', 'recruit_to_squad.term_id')
                ->where('term.status', '1')
                ->where('recruit_to_squad.batch_id', $request->batch_id)
                ->orderBy('term.order', 'desc')
                ->select('term.id as term_id')->first();

            $termId = '';
            if (!empty($activeTerm)) {
                $termId = $activeTerm->term_id;
            } else {
                if (!empty($lastCloseTerm)) {
                    $termId = $lastCloseTerm->term_id;
                }
            }

            // get recruit data
            $recruitArr = RecruitToSquad::join('recruit', 'recruit.id', '=', 'recruit_to_squad.recruit_id')
                                            ->leftJoin('battery_to_squad', function ($join) use ($batchId) {
                                                $join->on('battery_to_squad.squad_id', 'recruit_to_squad.squad_id')->where('battery_to_squad.batch_id', $batchId);
                                            })
                                            // ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                                            ->where('recruit_to_squad.batch_id', $request->batch_id)
                                            ->where('recruit_to_squad.term_id', $termId)
                                            // ->distinct('recruit_to_squad.recruit_id')
                                            ->when($request->battery_id, function ($query, $batteryId) {
                                                return $query->where('battery_to_squad.battery_id', $batteryId);
                                            })->select('recruit.*', 'recruit_to_squad.squad_id', 'battery_to_squad.battery_id')
                                            ->when(($request->sort == 'recruit_no'), function ($query) {
                                                return $query->orderBy('recruit.recruit_no', 'asc');
                                            })->when(($request->sort == 'army_no' || empty($request->sort)), function ($query) {
                                            return $query->orderBy('recruit.army_no', 'asc');
                                        })->get();

            //get assigned mark data
            $markArr = Marking::where('batch_id', $request->batch_id)->select('marking.*')->get();

            $markData = $totalMark = [];
            if (!empty($markArr)) {
                foreach ($markArr as $mark) {
                    if (!empty($mark->mark)) {
                        $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id][$mark->particular_id]['mark'] = isset($markData[$mark->recruit_id][$mark->subject_id][$mark->event_id][$mark->particular_id]['mark']) ? $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id][$mark->particular_id]['mark'] : 0;
                        $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id][$mark->particular_id]['mark'] += $mark->mark;

                        $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id][$mark->particular_id]['weight'] = isset($markData[$mark->recruit_id][$mark->subject_id][$mark->event_id][$mark->particular_id]['weight']) ? $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id][$mark->particular_id]['weight'] : 0;
                        $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id][$mark->particular_id]['weight'] += $mark->weight;

                        $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id]['event_mark'] = isset($markData[$mark->recruit_id][$mark->subject_id][$mark->event_id]['event_mark']) ? $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id]['event_mark'] : 0;
                        $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id]['event_mark'] += $mark->mark;

                        $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id]['event_weight'] = isset($markData[$mark->recruit_id][$mark->subject_id][$mark->event_id]['event_weight']) ? $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id]['event_weight'] : 0;
                        $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id]['event_weight'] += $mark->weight;

                        $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_mark'] = !empty($totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_mark']) ? $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_mark'] : 0;
                        $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_mark'] += $mark->mark;

                        $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_weight'] = !empty($totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_weight']) ? $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_weight'] : 0;
                        $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_weight'] += $mark->weight;

                        $totalMark[$mark->recruit_id]['total_mark'] = isset($totalMark[$mark->recruit_id]['total_mark']) ? $totalMark[$mark->recruit_id]['total_mark'] : 0;
                        $totalMark[$mark->recruit_id]['total_mark'] += $mark->mark;

                        $totalMark[$mark->recruit_id]['total_weight'] = isset($totalMark[$mark->recruit_id]['total_weight']) ? $totalMark[$mark->recruit_id]['total_weight'] : 0;
                        $totalMark[$mark->recruit_id]['total_weight'] += $mark->weight;
                    }
                }
            }

            //for term wise event mark & wt data
            $termMarkArr = Marking::where('batch_id', $request->batch_id)->select('marking.*')->get()->groupBy(['term_id']);

            $totalTermMark = [];

            foreach ($termMarkArr as $termId => $Recruit) {

                foreach ($Recruit as $recruitId => $mark) {

                    if (!empty($mark->mark)) {

                        $totalTermMark[$mark->recruit_id][$termId]['total_weight'] = isset($totalTermMark[$mark->recruit_id][$termId]['total_weight']) ? $totalTermMark[$mark->recruit_id][$termId]['total_weight'] : 0;
                        $totalTermMark[$mark->recruit_id][$termId]['total_weight'] += $mark->weight;
                    }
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
                    $targetArr[$recruit->id]['id'] = $recruit->id;
                    $targetArr[$recruit->id]['recruit_no'] = $recruit->recruit_no;
                    $targetArr[$recruit->id]['army_no'] = $recruit->army_no;
                    $targetArr[$recruit->id]['trade'] = isset($tradeList[$recruit->id]) ? $tradeList[$recruit->id] : null;
                    $targetArr[$recruit->id]['photo'] = $recruit->photo;
                    $targetArr[$recruit->id]['name'] = $recruit->full_name . (!empty($recruit->nick_name) ? ' (' . $recruit->nick_name . ')' : '');
                    $targetArr[$recruit->id]['battery_id'] = $recruit->battery_id;
                    $targetArr[$recruit->id]['squad_id'] = $recruit->squad_id;

                    foreach ($eventList as $subjectId => $values) {
                        foreach ($values as $eventId => $event) {
                            if (isset($particularData[$subjectId][$eventId])) {
                                foreach ($particularData[$subjectId][$eventId] as $particularId => $values) {

                                    if (isset($markData[$recruit->id][$subjectId][$eventId][$particularId]['mark'])) {
                                        $targetArr[$recruit->id]['marking'][$subjectId][$eventId][$particularId]['mark'] = $markData[$recruit->id][$subjectId][$eventId][$particularId]['mark'];
                                    }
                                    if (isset($markData[$recruit->id][$subjectId][$eventId][$particularId]['weight'])) {
                                        $targetArr[$recruit->id]['marking'][$subjectId][$eventId][$particularId]['weight'] = $markData[$recruit->id][$subjectId][$eventId][$particularId]['weight'];
                                    }
                                }
                            } else {

                                if (isset($markData[$recruit->id][$subjectId][$eventId]['event_mark'])) {
                                    $targetArr[$recruit->id]['marking'][$subjectId][$eventId]['mark'] = $markData[$recruit->id][$subjectId][$eventId]['event_mark'];
                                }
                                if (isset($markData[$recruit->id][$subjectId][$eventId]['event_weight'])) {
                                    $targetArr[$recruit->id]['marking'][$subjectId][$eventId]['weight'] = $markData[$recruit->id][$subjectId][$eventId]['event_weight'];
                                }
                            }

                            //show only particular total, event total not showing
                            if ($event['particular'] == '1') {
                                $targetArr[$recruit->id][$subjectId][$eventId]['particular_total_mark'] = isset($totalMark[$recruit->id][$subjectId][$eventId]['particular_total_mark']) ? Helper::numberFormat($totalMark[$recruit->id][$subjectId][$eventId]['particular_total_mark']) : '';
                                $targetArr[$recruit->id][$subjectId][$eventId]['particular_total_weight'] = isset($totalMark[$recruit->id][$subjectId][$eventId]['particular_total_weight']) ? Helper::numberFormat($totalMark[$recruit->id][$subjectId][$eventId]['particular_total_weight']) : '';
                            }
                        }
                    }

                    //event total
                    $targetArr[$recruit->id]['total_event_wt'] = isset($totalMark[$recruit->id]['total_weight']) ? $totalMark[$recruit->id]['total_weight'] : null;
                    $targetArr[$recruit->id]['total_event_mark'] = isset($totalMark[$recruit->id]['total_mark']) ? $totalMark[$recruit->id]['total_mark'] : null;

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

            // Here: Calculate battery and squad positions based on 'total_weight' within each battery and squad group

            // Group recruits by 'battery_id' and 'squad_id'
            $batteryGroups = $squadGroups = [];
            foreach ($targetArr as $recruitId => $data) {
                $batteryGroups[$data['battery_id']][$recruitId] = $data;
                $squadGroups[$data['squad_id']][$recruitId] = $data;
            }

            // Calculate positions within each 'battery_id'
            foreach ($batteryGroups as $batteryId => $group) {
                uasort($group, function ($a, $b) {
                    return $b['total_weight'] <=> $a['total_weight'];
                });

                $currentPosition = 1; // Start from position 1 for each battery
                $previousWeight = null; // To keep track of the previous total_weight within the battery
                $positionCounter = 1; // Counter to track the unique positions within the battery

                foreach ($group as $recruitId => $data) {
                    if ($previousWeight !== null && $data['total_weight'] == $previousWeight) {
                        // If the current total_weight is the same as the previous, assign the same position
                        $data['battery_position'] = $currentPosition;
                    } else {
                        // If different, assign a new position and update the current position
                        $data['battery_position'] = $positionCounter;
                        $currentPosition = $positionCounter;
                    }
                    $batteryGroups[$batteryId][$recruitId]['battery_position'] = $currentPosition; //assign battery position to batteryGroups array
                    $previousWeight = $data['total_weight'];
                    $positionCounter++; // Increment the position counter for the next unique entry
                }
            }

            // Here: Update the original array with battery positions
            foreach ($batteryGroups as $batteryId => $group) {
                foreach ($group as $recruitId => $data) {
                    $targetArr[$recruitId]['battery_position'] = $data['battery_position'];
                }
            }

            // Calculate positions within each 'squad_id'
            foreach ($squadGroups as $squadId => $group) {
                uasort($group, function ($a, $b) {
                    return $b['total_weight'] <=> $a['total_weight'];
                });

                $currentPosition = 1; // Start from position 1 for each squad
                $previousWeight = null; // To keep track of the previous total_weight within the squad
                $positionCounter = 1; // Counter to track the unique positions within the squad

                foreach ($group as $recruitId => $data) {
                    if ($previousWeight !== null && $data['total_weight'] == $previousWeight) {
                        // If the current total_weight is the same as the previous, assign the same position
                        $data['squad_position'] = $currentPosition;
                    } else {
                        // If different, assign a new position and update the current position
                        $data['squad_position'] = $positionCounter;
                        $currentPosition = $positionCounter;
                    }
                    $squadGroups[$squadId][$recruitId]['squad_position'] = $currentPosition; // Assign squad position to squadGroups array
                    $previousWeight = $data['total_weight'];
                    $positionCounter++; // Increment the position counter for the next unique entry
                }
            }

            // Here: Update the original array with squad positions
            foreach ($squadGroups as $squadId => $group) {
                foreach ($group as $recruitId => $data) {
                    $targetArr[$recruitId]['squad_position'] = $data['squad_position'];
                }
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

            // dd($characterAssessmentList);

            //end position
            if ($request->view == 'excel') {

                $viewFile = 'report.courseDetailsResult.print.index';
                $downloadFileName = 'course_details_result.xlsx';
                $data['request'] = $request;
                $data['batchList'] = $batchList;
                $data['trainingYearList'] = $trainingYearList;
                $data['subjectList'] = $subjectList;
                $data['eventList'] = $eventList;
                $data['eventData'] = $eventData;
                $data['totalEvent'] = $totalEvent;
                $data['eventTotalMks'] = $eventTotalMks;
                $data['eventTotalWt'] = $eventTotalWt;
                $data['particularList'] = $particularList;
                $data['particularData'] = $particularData;
                $data['totalParticular'] = $totalParticular;
                $data['targetArr'] = $targetArr;
                $data['countEventList'] = $countEventList;
                $data['countParticularList'] = $countParticularList;
                $data['totalEventList'] = $totalEventList;
                $data['grandTotalMark'] = $grandTotalMark;
                $data['grandTotalWt'] = $grandTotalWt;
                $data['markData'] = $markData;
                $data['totalMark'] = $totalMark;
                $data['batteryList'] = $batteryList;
                $data['squadList'] = $squadList;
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
                return view('report.courseDetailsResult.index')->with(compact(
                    'batchList',
                    'trainingYearList',
                    'subjectList',
                    'eventList',
                    'eventData',
                    'totalEvent',
                    'eventTotalMks',
                    'eventTotalWt',
                    'particularList',
                    'particularData',
                    'totalParticular',
                    'targetArr',
                    'countEventList',
                    'countParticularList',
                    'totalEventList',
                    'grandTotalMark',
                    'grandTotalWt',
                    'markData',
                    'totalMark',
                    'sortByList',
                    'batteryList',
                    'squadList',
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
        } //if debug true

        return view('report.courseDetailsResult.index')->with(compact(
            'batchList',
            'trainingYearList',
            'batteryList'
        ));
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
            $html = view('report.courseDetailsResult.showBatch', compact('batchList'))->render();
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
            $batteryView = view('report.courseDetailsResult.showBattery', compact('batteryList'))->render();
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
            return redirect('courseDetailsResult?training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id . '&battery_id=' . $request->battery_id . '&sort=' . $request->sort)
                ->withInput()
                ->withErrors($validator);
        }

        return redirect('courseDetailsResult?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id . '&battery_id=' . $request->battery_id . '&sort=' . $request->sort);
    }

}
