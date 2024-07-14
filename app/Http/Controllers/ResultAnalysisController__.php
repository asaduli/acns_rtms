<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\BonusPenaltyMks;
use App\Models\CenterToBatch;
use App\Models\CompanyToPlatoon;
use App\Models\CoyAdminJcoMarking;
use App\Models\CoyComdMarking;
use App\Models\CoyTrgCoordMarking;
use App\Models\CoyTrgIncrgMarking;
use App\Models\EventWtDistr;
use App\Models\InstructorParameters;
use App\Models\InstructorWtDistr;
use App\Models\Marking;
use App\Models\MutualAssessment;
use App\Models\MutualAssmtWtDistr;
use App\Models\ObservationMarking;
use App\Models\ObservationWtDistr;
use App\Models\ParticularWtDistr;
use App\Models\PlBmrInstrMarking;
use App\Models\PlCmdrToPlatoon;
use App\Models\PlDrillInstrMarking;
use App\Models\PlPtInstrMarking;
use App\Models\PlTacInstrMarking;
use App\Models\PlWpnInstrMarking;
use App\Models\RecruitBatch;
use App\Models\RecruitToPlatoon;
use App\Models\RecruitToTrade;
use App\Models\TermToBatch;
use App\Models\TermToParticular;
use App\Models\TrainingYear;
use Auth;
use DB;
use Helper;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Validator;

class ResultAnalysisController extends Controller
{

    public function index(Request $request)
    {

        $trainingYearInfo = $trainingYearList = $batchList = $centerList = $subjectIdArr = $eventList2 = $eventList = $eventData = $totalEvent = $particularList =
        $particularData = $totalParticular = $observationMksWt = $tradeList = $subjectList = $termList = $targetArr = $positionArr = $countEventList =
        $countParticularList = $totalEventList = $markData = $sortByList = $achieveParticularArr = $totalAchieveParticularArr =
        $totalAchieveEventArr = $obserVationMksCount = $headerMksWtTotalArr = $finalArr = $mutualAssessmentInfo = $bnComdObservationInfo =
        $dyComdtObservationInfo = $comdtObservationInfo = $instructorWt = $instructorList = $instructorAssessmentInfo = $lastTerm
        = $characterAssmtAchievedWtArr = [];
        $totalAllInstrAssessmentWt = $instructorTotalWt = $grandTotalMark = $grandTotalWt = $totalMark =
        $finalArr = $mutualAssessmentInfo = $totalObsnWeight = $totalMutualAssessmentWt = $eventTotalMks = $eventTotalWt = 0;

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')
            ->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        if (Auth::user()->group_id == '8') {
            $trainingYearInfo = TrainingYear::where('status', '1')->first();
            if (empty($trainingYearInfo)) {
                $void['header'] = __('label.COURSE_DETAILS_RESULT');
                $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
                return view('layouts.void', compact('void'));
            }
            //get assigned pl Cmdr wise batch
            $batchArr = PlCmdrToPlatoon::join('recruit_batch', 'recruit_batch.id', '=', 'pl_cmdr_to_platoon.batch_id')
                ->where('recruit_batch.training_year_id', $trainingYearInfo->id)
                ->where('pl_cmdr_to_platoon.center_id', 1)
                ->where('pl_cmdr_to_platoon.pl_cmdr_id', Auth::user()->id)
                ->where('recruit_batch.status', '!=', '0')
                ->select('recruit_batch.name', 'recruit_batch.id')
                ->distinct()->get()->toArray();

            foreach ($batchArr as $batch) {
                $batchList[$batch['id']] = $batch['name'];
            }
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
        } else {

            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
                ->where('status', '!=', '0')
                ->orderBy('id', 'desc')
                ->pluck('name', 'id')->toArray();
        }

        //get center List before and after generate report

        if (in_array(Auth::user()->group_id, ['1', '2'])) {
            $centerList = CenterToBatch::where('batch_id', $request->batch_id)
                ->where('status', '1')
                ->join('center', 'center.id', '=', 'center_to_batch.center_id')
                ->pluck('center.name', 'center.id')->toArray();
            $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
        }

        //strin to array
        $subjectIdArr = Helper::stringToArray($request->subject_id);
        $eventIdArr = Helper::stringToArray($request->event_id);
        $platoonIdArr = Helper::stringToArray($request->platoon_id);

        //TERM LIST
        $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $request->batch_id);
        if (!empty($request->center_id)) {
            $termList = $termList->where('term_to_batch.center_id', $request->center_id);
        } else {
            $termList = $termList->where('term_to_batch.center_id', 1);
        }
        $termList = $termList->orderBy('term.order', 'asc')
            ->pluck('term.name', 'term.id')->toArray();

        $termList = array('0' => __('label.SELECT_TERM_OPT')) + $termList;

        //SUBJECT LIST
        $subjectList = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
            ->where('event_wt_distr.batch_id', $request->batch_id)
            ->orderBy('subject.order', 'asc')
            ->pluck('subject.name', 'subject.id')->toArray();

        //EVENT LIST

        $eventList = $event_id_arr = [];
        if (!empty($request->term_id) || !empty($request->subject_id)) {

            $eventList = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                ->join('term_to_event', 'term_to_event.event_id', '=', 'event_wt_distr.event_id')
                ->where('term_to_event.batch_id', $request->batch_id);

            if (!empty($request->subject_id)) {
                $eventList = $eventList->whereIn('event_wt_distr.subject_id', $subjectIdArr);
            }
            if (!empty($request->center_id)) {
                $eventList = $eventList->where('term_to_event.center_id', $request->center_id);
            } else {
                $eventList = $eventList->where('term_to_event.center_id', 1);
            }
            if (!empty($request->term_id)) {
                $eventList = $eventList->where('term_to_event.term_id', $request->term_id);
            }

            //IF SELECT TERM THIS ID WORK
            $event_id_arr = $eventList->pluck('event.id', 'event.id')->toArray();

            $eventList = $eventList->pluck('event.name', 'event.id')->toArray();
        }

        //COMPANY LIST
        $companyArr = CompanyToPlatoon::join('company', 'company.id', '=', 'company_to_platoon.company_id')
            ->where('company_to_platoon.batch_id', $request->batch_id);
        if (!empty($request->center_id)) {
            $companyArr = $companyArr->where('company_to_platoon.center_id', $request->center_id);
        } else {
            $companyArr = $companyArr->where('company_to_platoon.center_id', 1);
        }
        $companyArr = $companyArr->select(DB::raw('CONCAT(company.name," (",company.code,")") as companyName'), 'company.id')
            ->pluck('companyName', 'id')->toArray();

        $companyList = array('0' => __('label.SELECT_COMPANY_OPT')) + $companyArr;

        //PLATOON LIST
        $activeTerm = TermToBatch::where('batch_id', $request->batch_id)
            ->where('status', '1');
        if (!empty($request->center_id)) {
            $activeTerm = $activeTerm->where('center_id', $request->center_id);
        } else {
            $activeTerm = $activeTerm->where('center_id', 1);
        }
        $activeTerm = $activeTerm->first();

        $activeOrSearchTermId = '';
        if (!empty($activeTerm)) {
            $activeOrSearchTermId = $activeTerm->term_id;
        }
        if (!empty($request->term_id)) {
            $activeOrSearchTermId = $request->term_id;
        }

        $platoonList = [];

        if ($request->generate == 'true') {

            $sortByList = ['recruit_no' => __('label.RECRUIT_NO'), 'arms_svc' => __('label.ARMS_SVC'), 'position_asc' => __('label.POSITION_ASC'), 'position_desc' => __('label.POSITION_DESC')];

            if (!empty($request->company_id)) {
                //COMPANY WISE PLATOON LIST
                $platoonList = CompanyToPlatoon::join('platoon', 'platoon.id', '=', 'company_to_platoon.platoon_id')
                    ->where('company_to_platoon.batch_id', $request->batch_id)
                    ->where('company_to_platoon.company_id', $request->company_id);
                if (!empty($request->center_id)) {
                    $platoonList = $platoonList->where('company_to_platoon.center_id', $request->center_id);
                } else {
                    $platoonList = $platoonList->where('company_to_platoon.center_id', 1);
                }
                $platoonList = $platoonList->pluck('platoon.name', 'platoon.id')->toArray();
            } else {
                $lastTerm = TermToBatch::where('batch_id', $request->batch_id)->orderBy('id', 'desc')->first();
                $platoonList = RecruitToPlatoon::join('platoon', 'platoon.id', '=', 'recruit_to_platoon.platoon_id');
                if (!empty($activeTerm)) {
                    $platoonList = $platoonList->where('recruit_to_platoon.term_id', $activeTerm->term_id);
                } elseif (!empty($request->term_id)) {
                    $platoonList = $platoonList->where('recruit_to_platoon.term_id', $request->term_id);
                } else {
                    if (!empty($lastTerm)) {
                        $platoonList = $platoonList->where('recruit_to_platoon.term_id', $lastTerm->term_id);
                    }
                }
                $platoonList = $platoonList->pluck('platoon.name', 'platoon.id')->toArray();
            }

            //start table header data query
            //TERM TO PARTICULAR DATA WHEN SEARCH TEARM WISE
            $termToParticularIdArr = TermToParticular::where('batch_id', $request->batch_id);
            if (!empty($request->term_id)) {
                $termToParticularIdArr = $termToParticularIdArr->where('term_id', $request->term_id);
            }
            if (!empty($request->event_id)) {
                $termToParticularIdArr = $termToParticularIdArr->whereIn('event_id', $eventIdArr);
            }
            if (!empty($request->center_id)) {
                $termToParticularIdArr = $termToParticularIdArr->where('center_id', $request->center_id);
            } else {
                $termToParticularIdArr = $termToParticularIdArr->where('center_id', 1);
            }
            $checkEventIdArr2 = $termToParticularIdArr->pluck('event_id', 'event_id')->toArray();
            $termToParticularIdArr = $termToParticularIdArr->pluck('particular_id')->toArray();

            $instructorList = InstructorParameters::pluck('name', 'id')->toArray();

            //get event list and mks/wt
            $eventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                ->join('subject', 'subject.id', 'event_wt_distr.subject_id')->distinct('event_wt_distr.subject_id')
                ->join('term_to_event', 'term_to_event.event_id', 'event.id')
                ->where('event_wt_distr.batch_id', $request->batch_id)
                ->where('term_to_event.batch_id', $request->batch_id);
            if (!empty($request->term_id)) {
                $eventArr = $eventArr->where('term_to_event.term_id', $request->term_id);
            }
            if (!empty($request->subject_id)) {
                $eventArr = $eventArr->whereIn('event_wt_distr.subject_id', $subjectIdArr);
            }
            if (!empty($request->event_id)) {
                $eventArr = $eventArr->whereIn('event_wt_distr.event_id', $eventIdArr);
            }

            if (empty($request->event_id) && !empty($request->term_id)) {
                $eventArr = $eventArr->whereIn('event_wt_distr.event_id', $event_id_arr);
            }
            $eventArr = $eventArr->select('subject.id as subject_id', 'event.name as event_name', 'event_wt_distr.particular', 'event.id as event_id', 'event_wt_distr.mark', 'event_wt_distr.weight')
                ->orderBy('subject.order', 'asc')
                ->orderBy('event.order', 'asc')
                ->get();

            $eventList2 = $eventData = $totalEvent = [];
            if (!empty($eventArr)) {
                foreach ($eventArr as $item) {
                    if (!empty($request->term_id)) {
                        //IF TERM WISE SEARCH
                        if ($item->particular != '0') {
                            if (isset($checkEventIdArr2[$item->event_id])) {
                                $eventList2[$item->subject_id][$item->event_id]['particular'] = $item->particular;
                                $eventList2[$item->subject_id][$item->event_id]['event_name'] = $item->event_name;
                            }
                        } else {
                            $eventList2[$item->subject_id][$item->event_id]['particular'] = $item->particular;
                            $eventList2[$item->subject_id][$item->event_id]['event_name'] = $item->event_name;
                        }
                    } else {
                        //WITHOUT TERM SEARCH
                        $eventList2[$item->subject_id][$item->event_id]['particular'] = $item->particular;
                        $eventList2[$item->subject_id][$item->event_id]['event_name'] = $item->event_name;
                    }

                    $eventData[$item->subject_id][$item->event_id]['mark'] = $item->mark;
                    $eventData[$item->subject_id][$item->event_id]['weight'] = $item->weight;

                    $totalEvent['total_event_mark'] = !empty($totalEvent['total_event_mark']) ? $totalEvent['total_event_mark'] : 0;
                    $totalEvent['total_event_mark'] += $item->mark;

                    $totalEvent['total_event_weight'] = !empty($totalEvent['total_event_weight']) ? $totalEvent['total_event_weight'] : 0;
                    $totalEvent['total_event_weight'] += $item->weight;
                }
            }

            //get particular list and particulr mks/wt
            $particularList = ParticularWtDistr::join('particular', 'particular.id', 'particular_wt_distr.particular_id')
                ->join('term_to_particular', 'term_to_particular.particular_id', 'particular_wt_distr.particular_id')
                ->where('term_to_particular.batch_id', $request->batch_id)
                ->where('particular_wt_distr.batch_id', $request->batch_id);

            if (!empty($request->term_id)) {
                $particularList = $particularList->where('term_to_particular.term_id', $request->term_id);
            }
            if (!empty($request->subject_id)) {
                $particularList = $particularList->whereIn('particular_wt_distr.subject_id', $subjectIdArr);
            }
            if (!empty($request->event_id)) {
                $particularList = $particularList->whereIn('particular_wt_distr.event_id', $eventIdArr);
            }
            if (!empty($request->center_id)) {
                $particularList = $particularList->where('particular_wt_distr.center_id', $request->center_id);
            } else {
                $particularList = $particularList->where('particular_wt_distr.center_id', 1);
            }
            if (empty($request->event_id) && !empty($request->term_id)) {
                $particularList = $particularList->whereIn('particular_wt_distr.event_id', $event_id_arr);
            }
            if (!empty($request->term_id)) {
                $particularList = $particularList->whereIn('particular_wt_distr.particular_id', $termToParticularIdArr);
            }
            $particularList = $particularList->select(DB::raw("CONCAT(particular_wt_distr.subject_id,'_',particular_wt_distr.event_id,'_',particular_wt_distr.particular_id) as event_particular_id"), 'particular.name')
                ->orderBy('particular.order', 'asc')
                ->pluck('particular.name', 'event_particular_id')->toArray();

            //get particular mks/wt
            $particularArr = ParticularWtDistr::join('particular', 'particular.id', '=', 'particular_wt_distr.particular_id') //optional join
                ->join('term_to_particular', 'term_to_particular.particular_id', 'particular_wt_distr.particular_id')
                ->where('term_to_particular.batch_id', $request->batch_id)
                ->where('particular_wt_distr.batch_id', $request->batch_id);

            if (!empty($request->term_id)) {
                $particularArr = $particularArr->where('term_to_particular.term_id', $request->term_id);
            }
            if (!empty($request->subject_id)) {
                $particularArr = $particularArr->whereIn('particular_wt_distr.subject_id', $subjectIdArr);
            }
            if (!empty($request->event_id)) {
                $particularArr = $particularArr->whereIn('particular_wt_distr.event_id', $eventIdArr);
            }
            if (!empty($request->center_id)) {
                $particularArr = $particularArr->where('particular_wt_distr.center_id', $request->center_id);
            } else {
                $particularArr = $particularArr->where('particular_wt_distr.center_id', 1);
            }
            if (empty($request->event_id) && !empty($request->term_id)) {
                $particularArr = $particularArr->whereIn('particular_wt_distr.event_id', $event_id_arr);
            }
            if (!empty($request->term_id)) {
                $particularArr = $particularArr->whereIn('particular_wt_distr.particular_id', $termToParticularIdArr);
            }
            $particularArr = $particularArr->select(DB::raw('sum(particular_wt_distr.mark) as mark'), DB::raw('sum(particular_wt_distr.weight) as weight')
                , 'particular_wt_distr.subject_id', 'particular_wt_distr.particular_id', 'particular_wt_distr.event_id', 'particular_wt_distr.trade_id')
                ->groupBy('particular_wt_distr.subject_id')
                ->groupBy('particular_wt_distr.event_id')
                ->groupBy('particular_wt_distr.particular_id')
                ->orderBy('particular.order', 'asc')
                ->get();

            $particularData = $totalParticular = $tradeEventTotalWt = [];
            $rowspan = [];
            if (!$particularArr->isEmpty()) {
                foreach ($particularArr as $particular) {

                    $particularData[$particular->subject_id][$particular->event_id][$particular->particular_id]['mark'] = Helper::numberformat($particular->mark);
                    $particularData[$particular->subject_id][$particular->event_id][$particular->particular_id]['weight'] = Helper::numberformat($particular->weight);

                    $totalParticular[$particular->subject_id][$particular->event_id]['total_particular_mark'] = !empty($totalParticular[$particular->subject_id][$particular->event_id]['total_particular_mark']) ? $totalParticular[$particular->subject_id][$particular->event_id]['total_particular_mark'] : 0;
                    $totalParticular[$particular->subject_id][$particular->event_id]['total_particular_mark'] += $particular->mark;

                    $totalParticular[$particular->subject_id][$particular->event_id]['total_particular_weight'] = !empty($totalParticular[$particular->subject_id][$particular->event_id]['total_particular_weight']) ? $totalParticular[$particular->subject_id][$particular->event_id]['total_particular_weight'] : 0;
                    $totalParticular[$particular->subject_id][$particular->event_id]['total_particular_weight'] += $particular->weight;

                    $totalParticular['total_particular_mark'] = !empty($totalParticular['total_particular_mark']) ? $totalParticular['total_particular_mark'] : 0;
                    $totalParticular['total_particular_mark'] += $particular->mark;
                    $totalParticular['total_particular_wt'] = !empty($totalParticular['total_particular_wt']) ? $totalParticular['total_particular_wt'] : 0;
                    $totalParticular['total_particular_wt'] += $particular->weight;
                }
            }

            if (!empty($eventData)) {
                foreach ($eventData as $subId => $event) {
                    foreach ($event as $eventId => $item) {
                        $eventMksWtArr[$subId][$eventId]['mark'] = !empty($totalParticular[$subId][$eventId]['total_particular_mark']) ? $totalParticular[$subId][$eventId]['total_particular_mark'] : $item['mark'];
                        $eventMksWtArr[$subId][$eventId]['weight'] = !empty($totalParticular[$subId][$eventId]['total_particular_weight']) ? $totalParticular[$subId][$eventId]['total_particular_weight'] : $item['weight'];
                    }
                }
            }

            if (!empty($eventData)) {
                foreach ($eventMksWtArr as $subId => $event) {
                    foreach ($event as $eventId => $item) {
                        $headerMksWtTotalArr['total_mark'] = !empty($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0;
                        $headerMksWtTotalArr['total_mark'] += $item['mark'];

                        $headerMksWtTotalArr['total_weight'] = !empty($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0;
                        $headerMksWtTotalArr['total_weight'] += $item['weight'];
                    }
                }
            }

            //get mutual observation wt

            $mutualAssessmentInfo = MutualAssmtWtDistr::where('batch_id', $request->batch_id);

            if ($request->term_id == "1") {
                $mutualAssessmentInfo = $mutualAssessmentInfo->select('term1_weight  AS weight')->first();
            } else if ($request->term_id == "2") {
                $mutualAssessmentInfo = $mutualAssessmentInfo->select('term2_weight AS weight')->first();
            } else {
                $mutualAssessmentInfo = $mutualAssessmentInfo
                    ->select(DB::raw('sum(term1_weight) as term1_weight'), DB::raw('sum(term2_weight) as term2_weight')
                        , DB::raw("sum(term1_weight + term2_weight) as weight")
                    )
                    ->first();
            }

            //get instructor observation wt

            $instructorAssessmentInfo = InstructorWtDistr::where('batch_id', $request->batch_id);

            if ($request->term_id == "1") {
                $instructorAssessmentInfo = $instructorAssessmentInfo->select('instructor_id', 'term1_weight')->get();
            } else if ($request->term_id == "2") {
                $instructorAssessmentInfo = $instructorAssessmentInfo->select('instructor_id', 'term2_weight')->get();
            } else {
                $instructorAssessmentInfo = $instructorAssessmentInfo
                    ->select('term1_weight', 'term2_weight', 'instructor_id')
                    ->get();
            }
            if (!empty($instructorAssessmentInfo)) {
                foreach ($instructorAssessmentInfo as $item) {
                    $instructorWt[$item->instructor_id] = $item->term1_weight + $item->term2_weight;
                    $instructorTotalWt += $item->weight;
                }
            }

            //get observation mark and wt
            $observationInfo = ObservationWtDistr::where('batch_id', $request->batch_id)->first();

            $bnComdObservationInfo = ObservationWtDistr::where('batch_id', $request->batch_id);

            if ($request->term_id == "1") {
                $bnComdObservationInfo = $bnComdObservationInfo->select('bn_comd_term1_weight As bn_comd_weight')->first();
            } else if ($request->term_id == "2") {
                $bnComdObservationInfo = $bnComdObservationInfo->select('bn_comd_term2_weight As bn_comd_weight')->first();
            } else {
                $bnComdObservationInfo = $bnComdObservationInfo
                    ->select(DB::raw('sum(bn_comd_term1_weight) as bn_comd_term1_weight')
                        , DB::raw('sum(bn_comd_term2_weight) as bn_comd_term2_weight')
                        , DB::raw("sum(bn_comd_term1_weight + bn_comd_term2_weight) as bn_comd_weight")
                    )
                    ->first();
            }

            $dyComdtObservationInfo = ObservationWtDistr::where('batch_id', $request->batch_id);

            if ($request->term_id == "1") {
                $dyComdtObservationInfo = $dyComdtObservationInfo->select('dy_comdt_term1_weight As dy_comdt_weight')->first();
            } else if ($request->term_id == "2") {
                $dyComdtObservationInfo = $dyComdtObservationInfo->select('dy_comdt_term2_weight As dy_comdt_weight')->first();
            } else {
                $dyComdtObservationInfo = $dyComdtObservationInfo
                    ->select(DB::raw('sum(dy_comdt_term1_weight) as dy_comdt_term1_weight')
                        , DB::raw('sum(dy_comdt_term2_weight) as dy_comdt_term2_weight')
                        , DB::raw("sum(dy_comdt_term1_weight + dy_comdt_term2_weight) as dy_comdt_weight")
                    )
                    ->first();
            }

            $comdtObservationInfo = ObservationWtDistr::where('batch_id', $request->batch_id);

            if ($request->term_id == "1") {
                $comdtObservationInfo = $comdtObservationInfo->select('comdt_term1_weight As comdt_weight')->first();
            } else if ($request->term_id == "2") {
                $comdtObservationInfo = $comdtObservationInfo->select('comdt_term2_weight As comdt_weight')->first();
            } else {
                $comdtObservationInfo = $comdtObservationInfo
                    ->select(DB::raw('sum(comdt_term1_weight) as comdt_term1_weight')
                        , DB::raw('sum(comdt_term2_weight) as comdt_term2_weight')
                        , DB::raw("sum(comdt_term1_weight + comdt_term2_weight) as comdt_weight")
                    )
                    ->first();
            }

            //get grand total
            //WHEN TERM WISE SEARCH
            $noParticularEventWt = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                ->join('subject', 'subject.id', 'event_wt_distr.subject_id')->distinct('event_wt_distr.subject_id')
                ->join('term_to_event', 'term_to_event.event_id', 'event.id')
                ->where('event_wt_distr.batch_id', $request->batch_id)
                ->where('event_wt_distr.particular', '0');
            if (!empty($request->term_id)) {
                $noParticularEventWt = $noParticularEventWt->where('term_to_event.term_id', $request->term_id);
            }
            if (!empty($request->subject_id)) {
                $noParticularEventWt = $noParticularEventWt->whereIn('event_wt_distr.subject_id', $subjectIdArr);
            }
            if (!empty($request->event_id)) {
                $noParticularEventWt = $noParticularEventWt->whereIn('event_wt_distr.event_id', $eventIdArr);
            }
            if (empty($request->event_id) && !empty($request->term_id)) {
                $noParticularEventWt = $noParticularEventWt->whereIn('event_wt_distr.event_id', $event_id_arr);
            }

            $noParticularEventWt = $noParticularEventWt->groupBy('event_wt_distr.batch_id')
                ->select(DB::raw('SUM(event_wt_distr.weight) as weight'))
                ->first();

            $grandTotalMark = (isset($totalEvent['total_event_mark']) ? $totalEvent['total_event_mark'] : 0) + (isset($totalParticular['total_particular_mark']) ? $totalParticular['total_particular_mark'] : 0) + (isset($totalObsnMark) ? $totalObsnMark : 0);

            if (!empty($request->term_id)) {
                $grandTotalWt = (isset($totalParticular['total_particular_wt']) ? $totalParticular['total_particular_wt'] : 0) + (!empty($totalObsnWeight) ? $totalObsnWeight : 0) + (!empty($tradeEventTotalWt) ? $tradeEventTotalWt : 0) + (!empty($noParticularEventWt->weight) ? $noParticularEventWt->weight : 0);
            } else {
                $grandTotalWt = (isset($totalEvent['total_event_weight']) ? $totalEvent['total_event_weight'] : 0) + (isset($totalObsnWeight) ? $totalObsnWeight : 0);
            }

            // get event total
            // $eventTotalMks = (isset($grandTotalMark) ? $grandTotalMark : 0);
            $eventTotalMks = (isset($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0);
            // $eventTotalWt = (isset($grandTotalWt) ? $grandTotalWt : 0);
            $eventTotalWt = (isset($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0);
            //   end: get event total

            //get subject header colspan number based on subjectwise event and particular
            //count event
            $countEventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                ->join('term_to_event', 'term_to_event.event_id', 'event.id')
                ->where('event_wt_distr.particular', '0')
                ->where('event_wt_distr.batch_id', $request->batch_id)
                ->where('term_to_event.batch_id', $request->batch_id);

            if (!empty($request->term_id)) {
                $countEventArr = $countEventArr->where('term_to_event.term_id', $request->term_id);
            }
            if (!empty($request->subject_id)) {
                $countEventArr = $countEventArr->whereIn('event_wt_distr.subject_id', $subjectIdArr);
            }
            if (!empty($request->event_id)) {
                $countEventArr = $countEventArr->whereIn('event_wt_distr.event_id', $eventIdArr);
            }
            if (empty($request->event_id) && !empty($request->term_id)) {
                $countEventArr = $countEventArr->whereIn('event_wt_distr.event_id', $event_id_arr);
            }
            $countEventArr = $countEventArr->select(DB::raw('count(event_wt_distr.event_id) as total_event'), 'event_wt_distr.subject_id')
                ->groupBy('event_wt_distr.subject_id')
                ->get();

            $countEventList = [];
            if (!empty($countEventArr)) {
                foreach ($countEventArr as $val) {
                    $countEventList[$val->subject_id] = $val->total_event;
                }
            }

            $totalEventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                ->join('term_to_event', 'term_to_event.event_id', 'event.id')
                ->where('event_wt_distr.particular', '1')
                ->where('event_wt_distr.batch_id', $request->batch_id)
                ->where('term_to_event.batch_id', $request->batch_id);

            if (!empty($request->term_id)) {
                $totalEventArr = $totalEventArr->where('term_to_event.term_id', $request->term_id);
            }
            if (!empty($request->subject_id)) {
                $totalEventArr = $totalEventArr->whereIn('event_wt_distr.subject_id', $subjectIdArr);
            }
            if (!empty($request->event_id)) {
                $totalEventArr = $totalEventArr->whereIn('event_wt_distr.event_id', $eventIdArr);
            }
            if (empty($request->event_id) && !empty($request->term_id)) {
                $totalEventArr = $totalEventArr->whereIn('event_wt_distr.event_id', $event_id_arr);
            }
            $totalEventArr = $totalEventArr->select(DB::raw('count(event_wt_distr.event_id) as total_event'), 'event_wt_distr.subject_id', 'event_wt_distr.event_id')
                ->groupBy('event_wt_distr.subject_id')
                ->groupBy('event_wt_distr.event_id')
                ->get();

            $totalEventList = $totalEventList2 = [];
            if (!$totalEventArr->isEmpty()) {
                foreach ($totalEventArr as $val) {
                    if (!empty($request->term_id)) {
                        //IF TERM WISE SEARCH
                        if (isset($checkEventIdArr2[$val->event_id])) {
                            $totalEventList2[$val->subject_id][$val->event_id] = $val->total_event;
                            // $totalEventList[$val->subject_id] = array_sum($totalEventList2[$val->subject_id]);
                            $totalEventList[$val->subject_id] = count($totalEventList2[$val->subject_id]);
                        }
                    } else {
                        $totalEventList2[$val->subject_id][$val->event_id] = $val->total_event;
                        // $totalEventList[$val->subject_id] = array_sum($totalEventList2[$val->subject_id]);
                        $totalEventList[$val->subject_id] = count($totalEventList2[$val->subject_id]);
                    }
                }
            }

            //count particular
            $countParticulartArr = ParticularWtDistr::join('term_to_particular', 'term_to_particular.particular_id', 'particular_wt_distr.particular_id')
                ->where('particular_wt_distr.batch_id', $request->batch_id)
                ->where('term_to_particular.batch_id', $request->batch_id);

            if (!empty($request->term_id)) {
                $countParticulartArr = $countParticulartArr->where('term_to_particular.term_id', $request->term_id);
            }
            if (!empty($request->subject_id)) {
                $countParticulartArr = $countParticulartArr->whereIn('particular_wt_distr.subject_id', $subjectIdArr);
            }
            if (!empty($request->event_id)) {
                $countParticulartArr = $countParticulartArr->whereIn('particular_wt_distr.event_id', $eventIdArr);
            }
            if (!empty($request->center_id)) {
                $countParticulartArr = $countParticulartArr->where('particular_wt_distr.center_id', $request->center_id);
            } else {
                $countParticulartArr = $countParticulartArr->where('particular_wt_distr.center_id', 1);
            }
            if (empty($request->event_id) && !empty($request->term_id)) {
                $countParticulartArr = $countParticulartArr->whereIn('particular_wt_distr.event_id', $event_id_arr);
            }
            if (!empty($request->term_id)) {
                $countParticulartArr = $countParticulartArr->whereIn('particular_wt_distr.particular_id', $termToParticularIdArr);
            }
            $countParticulartArr = $countParticulartArr->select(DB::raw('count(particular_wt_distr.particular_id) as total_particular')
                , 'particular_wt_distr.subject_id')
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
            $tradeList = RecruitToTrade::join('trade', 'trade.id', 'recruit_to_trade.trade_id')
                ->where('trade.status', '1')
                ->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();
            //GET RECRUIT DATA
            $lastCloseTerm = RecruitToPlatoon::join('term', 'term.id', '=', 'recruit_to_platoon.term_id')
                ->where('term.status', '1')
                ->where('recruit_to_platoon.batch_id', $request->batch_id);

            if (!empty($request->term_id)) {
                $lastCloseTerm = $lastCloseTerm->where('term.id', $request->term_id);
            }

            if (!empty($request->center_id)) {
                $lastCloseTerm = $lastCloseTerm->where('recruit_to_platoon.center_id', $request->center_id);
            } else {
                $lastCloseTerm = $lastCloseTerm->where('recruit_to_platoon.center_id', 1);
            }
            $lastCloseTerm = $lastCloseTerm->orderBy('term.order', 'desc')
                ->select('term.id as term_id')->first();

            $termId = '';
            if (!empty($activeOrSearchTermId)) {
                $termId = $activeOrSearchTermId;
            } else {
                if (!empty($lastCloseTerm)) {
                    $termId = $lastCloseTerm->term_id;
                }
            }

            //$platoonIdArr
            $recruitNo = '';
            if (!empty($request->recruit_no)) {
                $recruitNo = explode(',', $request->recruit_no);
            }

            //company wise recruit
            $companyWisePlatoon = CompanyToPlatoon::where('company_to_platoon.batch_id', $request->batch_id)
                ->where('company_to_platoon.company_id', $request->company_id);
            if (!empty($request->center_id)) {
                $companyWisePlatoon = $companyWisePlatoon->where('company_to_platoon.center_id', $request->center_id);
            }
            $companyWisePlatoon = $companyWisePlatoon->pluck('company_to_platoon.platoon_id')->toArray();

            $recruitToPlatoonArr = [];

            $recruitToPlatoonArr = RecruitToPlatoon::where('batch_id', $request->batch_id)
                ->whereIn('platoon_id', $companyWisePlatoon);

            if (!empty($activeTerm)) {
                $recruitToPlatoonArr = $recruitToPlatoonArr->where('term_id', $activeTerm->term_id);
            } else {
                $recruitToPlatoonArr = $recruitToPlatoonArr->where('term_id', $request->term_id);

            }

            if (!empty($request->center_id)) {
                $recruitToPlatoonArr = $recruitToPlatoonArr->where('center_id', $request->center_id);
            }
            $recruitToPlatoonArr = $recruitToPlatoonArr->pluck('recruit_id')->toArray();

            // endOF Company Wise Recruit Show

            $recruitArr = RecruitToPlatoon::join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
                ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->where('recruit_to_platoon.batch_id', $request->batch_id);
            if (!empty($request->term_id)) {
                $recruitArr = $recruitArr->where('recruit_to_platoon.term_id', $termId);
            }
            if (!empty($request->platoon_id)) {
                $recruitArr = $recruitArr->whereIn('recruit_to_platoon.platoon_id', $platoonIdArr);
            }
            if (!empty($request->company_id)) {
                $recruitArr = $recruitArr->whereIn('recruit.id', $recruitToPlatoonArr);
            }
            if (!empty($request->center_id)) {
                $recruitArr = $recruitArr->where('recruit_to_platoon.center_id', $request->center_id);
            } else {
                $recruitArr = $recruitArr->where('recruit_to_platoon.center_id', 1);
            }
            if (!empty($recruitNo)) {
                $recruitArr = $recruitArr->whereIn('recruit.recruit_no', $recruitNo);
            }
            $recruitArr = $recruitArr->where('recruit.status', '1')
                ->where('recruit.drop_status', '0')
                ->select('recruit.*', 'arms_service.code as arms_service', 'recruit_to_platoon.platoon_id');

            if ($request->sort == 'recruit_no' || empty($request->sort)) {
                $recruitArr = $recruitArr->orderBy('recruit.recruit_no', 'asc');
            } else if ($request->sort == 'arms_svc') {
                $recruitArr = $recruitArr->orderBy('arms_service.order', 'asc');
            }
            $recruitArr = $recruitArr->get();

            //get assigned mark data
            $markArr = Marking::where('batch_id', $request->batch_id);
            if (!empty($request->subject_id)) {
                $markArr = $markArr->whereIn('subject_id', $subjectIdArr);
            }
            if (!empty($request->event_id)) {
                $markArr = $markArr->whereIn('event_id', $eventIdArr);
            }
            if (!empty($request->term_id)) {
                $markArr = $markArr->where('term_id', $request->term_id);
            }
            if (!empty($request->center_id)) {
                $markArr = $markArr->where('center_id', $request->center_id);
            } else {
                $markArr = $markArr->where('center_id', 1);
            }
            $markArr = $markArr->select('marking.*')
                ->get();

            /*
            Get All Instr marking data
             */
            // $coyComdWt = CoyComdMarking::where('batch_id', $request->batch_id)
            //     ->where('center_id', 1)->where('term_id', $request->term_id)->get()->KeyBy('recruit_id');

            $coyComdWt = CoyComdMarking::where('batch_id', $request->batch_id)
                ->where('center_id', 1);
            if (!empty($request->term_id)) {
                $coyComdWt = $coyComdWt->where('term_id', $request->term_id);
            }
            $coyComdWt = $coyComdWt->select(DB::raw('sum(weight) as weight'), 'recruit_id')
                ->groupBy('recruit_id')->pluck('weight', 'recruit_id');

            // $coyAdminJcoWt = CoyAdminJcoMarking::where('batch_id', $request->batch_id)
            //     ->where('center_id', 1)->where('term_id', $request->term_id)->get()->KeyBy('recruit_id');

            $coyAdminJcoWt = CoyAdminJcoMarking::where('batch_id', $request->batch_id)
                ->where('center_id', 1);
            if (!empty($request->term_id)) {
                $coyAdminJcoWt = $coyAdminJcoWt->where('term_id', $request->term_id);
            }
            $coyAdminJcoWt = $coyAdminJcoWt->select(DB::raw('sum(weight) as weight'), 'recruit_id')
                ->groupBy('recruit_id')->pluck('weight', 'recruit_id');

            // $coyTrgIncrgWt = CoyTrgIncrgMarking::where('batch_id', $request->batch_id)
            //     ->where('center_id', 1)->where('term_id', $request->term_id)->get()->KeyBy('recruit_id');

            $coyTrgIncrgWt = CoyTrgIncrgMarking::where('batch_id', $request->batch_id)
                ->where('center_id', 1);
            if (!empty($request->term_id)) {
                $coyTrgIncrgWt = $coyTrgIncrgWt->where('term_id', $request->term_id);
            }
            $coyTrgIncrgWt = $coyTrgIncrgWt->select(DB::raw('sum(weight) as weight'), 'recruit_id')
                ->groupBy('recruit_id')->pluck('weight', 'recruit_id');

            // $coyTrgCoordWt = CoyTrgCoordMarking::where('batch_id', $request->batch_id)
            //     ->where('center_id', 1)->where('term_id', $request->term_id)->get()->KeyBy('recruit_id');

            $coyTrgCoordWt = CoyTrgCoordMarking::where('batch_id', $request->batch_id)
                ->where('center_id', 1);
            if (!empty($request->term_id)) {
                $coyTrgCoordWt = $coyTrgCoordWt->where('term_id', $request->term_id);
            }
            $coyTrgCoordWt = $coyTrgCoordWt->select(DB::raw('sum(weight) as weight'), 'recruit_id')
                ->groupBy('recruit_id')->pluck('weight', 'recruit_id');

            // $plPtInstrWt = PlPtInstrMarking::where('batch_id', $request->batch_id)
            //     ->where('center_id', 1)->where('term_id', $request->term_id)->get()->KeyBy('recruit_id');

            $plPtInstrWt = PlPtInstrMarking::where('batch_id', $request->batch_id)
                ->where('center_id', 1);
            if (!empty($request->term_id)) {
                $plPtInstrWt = $plPtInstrWt->where('term_id', $request->term_id);
            }
            $plPtInstrWt = $plPtInstrWt->select(DB::raw('sum(weight) as weight'), 'recruit_id')
                ->groupBy('recruit_id')->pluck('weight', 'recruit_id');

            // $plDrillInstrWt = PlDrillInstrMarking::where('batch_id', $request->batch_id)
            //     ->where('center_id', 1)->where('term_id', $request->term_id)->get()->KeyBy('recruit_id');

            $plDrillInstrWt = PlDrillInstrMarking::where('batch_id', $request->batch_id)
                ->where('center_id', 1);
            if (!empty($request->term_id)) {
                $plDrillInstrWt = $plDrillInstrWt->where('term_id', $request->term_id);
            }
            $plDrillInstrWt = $plDrillInstrWt->select(DB::raw('sum(weight) as weight'), 'recruit_id')
                ->groupBy('recruit_id')->pluck('weight', 'recruit_id');

            // $plBmrInstrWt = PlBmrInstrMarking::where('batch_id', $request->batch_id)
            //     ->where('center_id', 1)->where('term_id', $request->term_id)->get()->KeyBy('recruit_id');

            $plBmrInstrWt = PlBmrInstrMarking::where('batch_id', $request->batch_id)
                ->where('center_id', 1);
            if (!empty($request->term_id)) {
                $plBmrInstrWt = $plBmrInstrWt->where('term_id', $request->term_id);
            }
            $plBmrInstrWt = $plBmrInstrWt->select(DB::raw('sum(weight) as weight'), 'recruit_id')
                ->groupBy('recruit_id')->pluck('weight', 'recruit_id');

            // $plWpnInstrWt = PlWpnInstrMarking::where('batch_id', $request->batch_id)
            //     ->where('center_id', 1)->where('term_id', $request->term_id)->get()->KeyBy('recruit_id');

            $plWpnInstrWt = PlWpnInstrMarking::where('batch_id', $request->batch_id)
                ->where('center_id', 1);
            if (!empty($request->term_id)) {
                $plWpnInstrWt = $plWpnInstrWt->where('term_id', $request->term_id);
            }
            $plWpnInstrWt = $plWpnInstrWt->select(DB::raw('sum(weight) as weight'), 'recruit_id')
                ->groupBy('recruit_id')->pluck('weight', 'recruit_id');

            // $plTacInstrWt = PlTacInstrMarking::where('batch_id', $request->batch_id)
            //     ->where('center_id', 1)->where('term_id', $request->term_id)->get()->KeyBy('recruit_id');

            $plTacInstrWt = PlTacInstrMarking::where('batch_id', $request->batch_id)
                ->where('center_id', 1);
            if (!empty($request->term_id)) {
                $plTacInstrWt = $plTacInstrWt->where('term_id', $request->term_id);
            }
            $plTacInstrWt = $plTacInstrWt->select(DB::raw('sum(weight) as weight'), 'recruit_id')
                ->groupBy('recruit_id')->pluck('weight', 'recruit_id');

            $intrMarkData = [];
            foreach ($recruitArr as $recruit) {

                $intrMarkData['all_instr_total_wt'][$recruit->id] = 0;
                $intrMarkData['coy_comd_weight'][$recruit->id] = isset($coyComdWt[$recruit->id]) ? $coyComdWt[$recruit->id] : 0;
                $intrMarkData['all_instr_total_wt'][$recruit->id] += $intrMarkData['coy_comd_weight'][$recruit->id];
                $intrMarkData['coy_admin_jco_weight'][$recruit->id] = isset($coyAdminJcoWt[$recruit->id]) ? $coyAdminJcoWt[$recruit->id] : 0;
                $intrMarkData['all_instr_total_wt'][$recruit->id] += $intrMarkData['coy_admin_jco_weight'][$recruit->id];
                $intrMarkData['coy_trg_incg_weight'][$recruit->id] = isset($coyTrgIncrgWt[$recruit->id]) ? $coyTrgIncrgWt[$recruit->id] : 0;
                $intrMarkData['all_instr_total_wt'][$recruit->id] += $intrMarkData['coy_trg_incg_weight'][$recruit->id];
                $intrMarkData['coy_trg_cord_weight'][$recruit->id] = isset($coyTrgCoordWt[$recruit->id]) ? $coyTrgCoordWt[$recruit->id] : 0;
                $intrMarkData['all_instr_total_wt'][$recruit->id] += $intrMarkData['coy_trg_cord_weight'][$recruit->id];
                $intrMarkData['pl_pt_instr_weight'][$recruit->id] = isset($plPtInstrWt[$recruit->id]) ? $plPtInstrWt[$recruit->id] : 0;
                $intrMarkData['all_instr_total_wt'][$recruit->id] += $intrMarkData['pl_pt_instr_weight'][$recruit->id];
                $intrMarkData['pl_drill_instr_weight'][$recruit->id] = isset($plDrillInstrWt[$recruit->id]) ? $plDrillInstrWt[$recruit->id] : 0;
                $intrMarkData['all_instr_total_wt'][$recruit->id] += $intrMarkData['pl_drill_instr_weight'][$recruit->id];
                $intrMarkData['pl_bmr_instr_weight'][$recruit->id] = isset($plBmrInstrWt[$recruit->id]) ? $plBmrInstrWt[$recruit->id] : 0;
                $intrMarkData['all_instr_total_wt'][$recruit->id] += $intrMarkData['pl_bmr_instr_weight'][$recruit->id];
                $intrMarkData['pl_wpn_instr_weight'][$recruit->id] = isset($plWpnInstrWt[$recruit->id]) ? $plWpnInstrWt[$recruit->id] : 0;
                $intrMarkData['all_instr_total_wt'][$recruit->id] += $intrMarkData['pl_wpn_instr_weight'][$recruit->id];
                $intrMarkData['pl_tac_instr_weight'][$recruit->id] = isset($plTacInstrWt[$recruit->id]) ? $plTacInstrWt[$recruit->id] : 0;
                $intrMarkData['all_instr_total_wt'][$recruit->id] += $intrMarkData['pl_tac_instr_weight'][$recruit->id];

            }

            //get assigned All Instr wt data (instr obsn marking table)
            $mutualAssmtMarkArr = MutualAssessment::where('batch_id', $request->batch_id)
                ->where('mutual_assessment_marking.center_id', 1);
            if (!empty($request->term_id)) {
                $mutualAssmtMarkArr = $mutualAssmtMarkArr->where('term_id', $request->term_id);
            }
            $mutualAssmtMarkArr = $mutualAssmtMarkArr->get()->groupBy('recruit_id', 'term_id');

            $mutualAssmtMarkData = [];
            if (!empty($mutualAssmtMarkArr)) {
                foreach ($mutualAssmtMarkArr as $recruitId => $item) {
                    foreach ($item as $weight) {
                        $mutualAssmtMarkData[$recruitId]['achieved_wt'] = (isset($mutualAssmtMarkData[$recruitId]['achieved_wt']) ? $mutualAssmtMarkData[$recruitId]['achieved_wt'] : 0) + (isset($weight->achieved_wt) ? $weight->achieved_wt : 0);
                        $mutualAssmtMarkData[$recruitId]['mutual_assmt_wt'] = (isset($mutualAssmtMarkData[$recruitId]['mutual_assmt_wt']) ? $mutualAssmtMarkData[$recruitId]['mutual_assmt_wt'] : 0) + (isset($weight->weight) ? $weight->weight : 0);
                        $mutualAssmtMarkData[$recruitId]['total_wt'] = (isset($mutualAssmtMarkData[$recruitId]['total_wt']) ? $mutualAssmtMarkData[$recruitId]['total_wt'] : 0) + (isset($weight->total_weight) ? $weight->total_weight : 0);
                    }
                }
            }

            if (!empty($recruitArr)) {

                foreach ($recruitArr as $recruit) {
                    $characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id] = (!empty($mutualAssmtMarkData[$recruit->id]['total_wt']) ? $mutualAssmtMarkData[$recruit->id]['total_wt'] : 0) + (!empty($intrMarkData['all_instr_total_wt'][$recruit->id]) ? $intrMarkData['all_instr_total_wt'][$recruit->id] : 0);
                    //converting number to string for rsort
                    $characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id] = (string) $characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id];
                }
            }
// dd($characterAssmtAchievedWtArr);
            //get assigned final mark data (observation_marking table)
            $ObsnMarkArr = ObservationMarking::where('batch_id', $request->batch_id)
                ->where('observation_marking.center_id', 1);
            if (!empty($request->term_id)) {
                $ObsnMarkArr = $ObsnMarkArr->where('term_id', $request->term_id);
            }
            $ObsnMarkArr = $ObsnMarkArr->select('observation_marking.*')->get()->groupBy('recruit_id', 'term_id');

            $ObsnMarkData = [];
            if (!empty($ObsnMarkArr)) {
                foreach ($ObsnMarkArr as $recruitId => $item) {
                    foreach ($item as $weight) {
                        $ObsnMarkData[$recruitId]['achieved_wt'] = (isset($ObsnMarkData[$recruitId]['achieved_wt']) ? $ObsnMarkData[$recruitId]['achieved_wt'] : 0) + (isset($weight->achieved_weight) ? $weight->achieved_weight : 0);
                        $ObsnMarkData[$recruitId]['bn_comd_weight'] = (isset($ObsnMarkData[$recruitId]['bn_comd_weight']) ? $ObsnMarkData[$recruitId]['bn_comd_weight'] : 0) + (isset($weight->bn_comd_weight) ? $weight->bn_comd_weight : 0);
                        $ObsnMarkData[$recruitId]['dy_comdt_weight'] = (isset($ObsnMarkData[$recruitId]['dy_comdt_weight']) ? $ObsnMarkData[$recruitId]['dy_comdt_weight'] : 0) + (isset($weight->dy_comdt_weight) ? $weight->dy_comdt_weight : 0);
                        $ObsnMarkData[$recruitId]['comdt_weight'] = (isset($ObsnMarkData[$recruitId]['comdt_weight']) ? $ObsnMarkData[$recruitId]['comdt_weight'] : 0) + (isset($weight->comdt_weight) ? $weight->comdt_weight : 0);
                        $ObsnMarkData[$recruitId]['obsn_total_weight'] = (isset($ObsnMarkData[$recruitId]['obsn_total_weight']) ? $ObsnMarkData[$recruitId]['obsn_total_weight'] : 0) + (isset($weight->total_weight) ? $weight->total_weight : 0);

                    }
                }
            }

            $bonusPenaltyAddlWtArr = BonusPenaltyMks::where('batch_id', $request->batch_id)
                ->where('center_id', 1);
            if (!empty($request->term_id)) {
                $bonusPenaltyAddlWtArr = $bonusPenaltyAddlWtArr->where('term_id', $request->term_id);
            }
            $bonusPenaltyAddlWtArr = $bonusPenaltyAddlWtArr->select('*')->get()->groupBy('recruit_id', 'term_id');

            $bonusPenaltyAddlWtData = [];
            if (!empty($bonusPenaltyAddlWtArr)) {
                foreach ($bonusPenaltyAddlWtArr as $recruitId => $item) {
                    foreach ($item as $weight) {
                        $bonusPenaltyAddlWtData[$recruitId]['achieved_wt'] = (isset($bonusPenaltyAddlWtData[$recruitId]['achieved_wt']) ? $bonusPenaltyAddlWtData[$recruitId]['achieved_wt'] : 0) + (isset($weight->achieved_weight) ? $weight->achieved_weight : 0);
                        $bonusPenaltyAddlWtData[$recruitId]['bonus_weight'] = (isset($bonusPenaltyAddlWtData[$recruitId]['bonus_weight']) ? $bonusPenaltyAddlWtData[$recruitId]['bonus_weight'] : 0) + (isset($weight->bonus_weight) ? $weight->bonus_weight : 0);
                        $bonusPenaltyAddlWtData[$recruitId]['penalty_weight'] = (isset($bonusPenaltyAddlWtData[$recruitId]['penalty_weight']) ? $bonusPenaltyAddlWtData[$recruitId]['penalty_weight'] : 0) + (isset($weight->penalty_weight) ? $weight->penalty_weight : 0);
                        $bonusPenaltyAddlWtData[$recruitId]['additional_weight'] = (isset($bonusPenaltyAddlWtData[$recruitId]['additional_weight']) ? $bonusPenaltyAddlWtData[$recruitId]['additional_weight'] : 0) + (isset($weight->additional_weight) ? $weight->additional_weight : 0);
                        $bonusPenaltyAddlWtData[$recruitId]['total_weight'] = (isset($bonusPenaltyAddlWtData[$recruitId]['total_weight']) ? $bonusPenaltyAddlWtData[$recruitId]['total_weight'] : 0) + (isset($weight->total_weight) ? $weight->total_weight : 0);

                    }
                }
            }

            $markData = $totalMark = [];
            $achieveParticularId = $achieveEventId = [];
            if (!$markArr->isEmpty()) {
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
                    } else {
                        $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id][$mark->particular_id]['mark'] = $mark->mark;
                        $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id][$mark->particular_id]['weight'] = $mark->weight;

                        $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id]['event_mark'] = $mark->mark;
                        $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id]['event_weight'] = $mark->weight;

                        $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_mark'] = !empty($totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_mark']) ? $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_mark'] : 0;
                        $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_mark'] += $mark->mark;

                        $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_weight'] = !empty($totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_weight']) ? $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_weight'] : 0;
                        $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_weight'] += $mark->weight;

                        $totalMark[$mark->recruit_id]['total_mark'] = isset($totalMark[$mark->recruit_id]['total_mark']) ? $totalMark[$mark->recruit_id]['total_mark'] : 0;
                        $totalMark[$mark->recruit_id]['total_mark'] += $mark->mark;

                        $totalMark[$mark->recruit_id]['total_weight'] = isset($totalMark[$mark->recruit_id]['total_weight']) ? $totalMark[$mark->recruit_id]['total_weight'] : 0;
                        $totalMark[$mark->recruit_id]['total_weight'] += $mark->weight;
                    }

                    //RECRUIT ACHIEVE PARTICULAR & EVENT (MKS&WT) ARR
                    if (!empty($mark->particular_id)) {
                        $achieveParticularId[$mark->particular_id] = $mark->particular_id;
                    } else {
                        $achieveEventId[$mark->event_id] = $mark->event_id;
                    }
                    //ENDOF RECRUIT ACHIEVE PARTICULAR & EVENT (MKS&WT) ARR
                }
            }

            //RECRUIT ACHIEVE PARTICULAR  (MKS&WT) ARR
            $achieveParticularArr = $totalAchieveParticularArr = [];
            if (!empty($particularData)) {
                foreach ($particularData as $subjectId => $subVal) {
                    foreach ($subVal as $eventId => $eventVal) {
                        foreach ($eventVal as $particularId => $val) {
                            if (array_key_exists($particularId, $achieveParticularId)) {
                                $achieveParticularArr['mks'][$subjectId][$eventId][$particularId] = Helper::numberFormat($val['mark']);
                                $achieveParticularArr['wt'][$subjectId][$eventId][$particularId] = Helper::numberFormat($val['weight']);
                                $totalAchieveParticularArr[$subjectId][$eventId]['total_mks'] = Helper::numberFormat(array_sum($achieveParticularArr['mks'][$subjectId][$eventId]));
                                $totalAchieveParticularArr[$subjectId][$eventId]['total_wt'] = Helper::numberformat(array_sum($achieveParticularArr['wt'][$subjectId][$eventId]));
                            } else {
                                $achieveParticularArr['mks'][$subjectId][$eventId][$particularId] = 0;
                                $achieveParticularArr['wt'][$subjectId][$eventId][$particularId] = 0;
                            }
                        }
                    }
                }
            }

            $totalAchieveEventArr = [];
            if (!empty($eventData)) {
                foreach ($eventData as $subjectId => $subjectVal) {
                    foreach ($subjectVal as $eventId => $val) {
                        if (array_key_exists($eventId, $achieveEventId)) {
                            $totalAchieveEventArr['mks'][$subjectId][$eventId] = Helper::numberFormat($val['mark']);
                            $totalAchieveEventArr['wt'][$subjectId][$eventId] = Helper::numberFormat($val['weight']);
                        } else {
                            $totalAchieveEventArr['mks'][$subjectId][$eventId] = 0;
                            $totalAchieveEventArr['wt'][$subjectId][$eventId] = 0;
                        }
                    }
                }
            }

            $targetArr = [];
            if (!empty($recruitArr)) {
                foreach ($recruitArr as $recruit) {
                    $targetArr[$recruit->id]['recruit_no'] = $recruit->recruit_no;
                    $targetArr[$recruit->id]['arms_service'] = $recruit->arms_service;
                    $targetArr[$recruit->id]['trade'] = isset($tradeList[$recruit->id]) ? $tradeList[$recruit->id] : null;
                    $targetArr[$recruit->id]['photo'] = $recruit->photo;
                    $targetArr[$recruit->id]['name'] = $recruit->full_name . ' (' . $recruit->nick_name . ')';
                    $targetArr[$recruit->id]['platoon'] = isset($platoonList[$recruit->platoon_id]) ? $platoonList[$recruit->platoon_id] : null;

                    if (!empty($eventList2)) {
                        foreach ($eventList2 as $subjectId => $values) {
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

                    }

                    $targetArr[$recruit->id]['total_event_mark'] = isset($totalMark[$recruit->id]['total_mark']) ? $totalMark[$recruit->id]['total_mark'] : null;
                    $targetArr[$recruit->id]['total_event_wt'] = isset($totalMark[$recruit->id]['total_weight']) ? $totalMark[$recruit->id]['total_weight'] : null;
                    $targetArr[$recruit->id]['coy_comd_weight'] = isset($intrMarkData['coy_comd_weight'][$recruit->id]) ? $intrMarkData['coy_comd_weight'][$recruit->id] : null;
                    $targetArr[$recruit->id]['coy_admin_jco_weight'] = isset($intrMarkData['coy_admin_jco_weight'][$recruit->id]) ? $intrMarkData['coy_admin_jco_weight'][$recruit->id] : null;
                    $targetArr[$recruit->id]['coy_trg_incg_weight'] = isset($intrMarkData['coy_trg_incg_weight'][$recruit->id]) ? $intrMarkData['coy_trg_incg_weight'][$recruit->id] : null;
                    $targetArr[$recruit->id]['coy_trg_cord_weight'] = isset($intrMarkData['coy_trg_cord_weight'][$recruit->id]) ? $intrMarkData['coy_trg_cord_weight'][$recruit->id] : null;
                    $targetArr[$recruit->id]['pl_pt_instr_weight'] = isset($intrMarkData['pl_pt_instr_weight'][$recruit->id]) ? $intrMarkData['pl_pt_instr_weight'][$recruit->id] : null;
                    $targetArr[$recruit->id]['pl_drill_instr_weight'] = isset($intrMarkData['pl_drill_instr_weight'][$recruit->id]) ? $intrMarkData['pl_drill_instr_weight'][$recruit->id] : null;
                    $targetArr[$recruit->id]['pl_bmr_instr_weight'] = isset($intrMarkData['pl_bmr_instr_weight'][$recruit->id]) ? $intrMarkData['pl_bmr_instr_weight'][$recruit->id] : null;
                    $targetArr[$recruit->id]['pl_wpn_instr_weight'] = isset($intrMarkData['pl_wpn_instr_weight'][$recruit->id]) ? $intrMarkData['pl_wpn_instr_weight'][$recruit->id] : null;
                    $targetArr[$recruit->id]['pl_tac_instr_weight'] = isset($intrMarkData['pl_tac_instr_weight'][$recruit->id]) ? $intrMarkData['pl_tac_instr_weight'][$recruit->id] : null;
                    $targetArr[$recruit->id]['mutual_assmt_wt'] = isset($mutualAssmtMarkData[$recruit->id]['mutual_assmt_wt']) ? $mutualAssmtMarkData[$recruit->id]['mutual_assmt_wt'] : null;
                    $targetArr[$recruit->id]['total_character_assmt_wt'] = isset($characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id]) ? $characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id] : null;
                    $targetArr[$recruit->id]['after_character_assmt_wt'] = (isset($characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id]) ? $characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id] : null)
                    + (isset($totalMark[$recruit->id]['total_weight']) ? $totalMark[$recruit->id]['total_weight'] : null);
                    $targetArr[$recruit->id]['bn_comd_wt'] = isset($ObsnMarkData[$recruit->id]['bn_comd_weight']) ? $ObsnMarkData[$recruit->id]['bn_comd_weight'] : null;
                    $targetArr[$recruit->id]['dy_comdt_weight'] = isset($ObsnMarkData[$recruit->id]['dy_comdt_weight']) ? $ObsnMarkData[$recruit->id]['dy_comdt_weight'] : null;
                    $targetArr[$recruit->id]['comdt_wt'] = isset($ObsnMarkData[$recruit->id]['comdt_weight']) ? $ObsnMarkData[$recruit->id]['comdt_weight'] : null;
                    $targetArr[$recruit->id]['obsn_total_wt'] = isset($ObsnMarkData[$recruit->id]['obsn_total_weight']) ? $ObsnMarkData[$recruit->id]['obsn_total_weight'] : null;
                    $targetArr[$recruit->id]['after_obsn_total_wt'] = (isset($ObsnMarkData[$recruit->id]['obsn_total_weight']) ? $ObsnMarkData[$recruit->id]['obsn_total_weight'] : null)
                    + ($targetArr[$recruit->id]['after_character_assmt_wt']);
                    $targetArr[$recruit->id]['bonus_weight'] = isset($bonusPenaltyAddlWtData[$recruit->id]['bonus_weight']) ? $bonusPenaltyAddlWtData[$recruit->id]['bonus_weight'] : null;
                    $targetArr[$recruit->id]['penalty_weight'] = isset($bonusPenaltyAddlWtData[$recruit->id]['penalty_weight']) ? $bonusPenaltyAddlWtData[$recruit->id]['penalty_weight'] : null;
                    $targetArr[$recruit->id]['addl_wt'] = isset($bonusPenaltyAddlWtData[$recruit->id]['additional_weight']) ? $bonusPenaltyAddlWtData[$recruit->id]['additional_weight'] : null;

                    //TOTAL MARK&WT
                    if (!$bonusPenaltyAddlWtArr->isEmpty()) {
                       $targetArr[$recruit->id]['total_weight'] = isset($bonusPenaltyAddlWtData[$recruit->id]['total_weight']) ? $bonusPenaltyAddlWtData[$recruit->id]['total_weight'] : null;
                    } else if (!empty($ObsnMarkData)) {
                        $targetArr[$recruit->id]['total_weight'] = isset($ObsnMarkData[$recruit->id]['obsn_total_weight']) ? $ObsnMarkData[$recruit->id]['obsn_total_weight'] : null;
                    } else if (!empty($characterAssmtAchievedWtArr)) {
                        // $targetArr[$recruit->id]['total_weight'] = isset($mutualAssmtMarkData[$recruit->id]['total_wt']) ? $mutualAssmtMarkData[$recruit->id]['total_wt'] : null;
                        $targetArr[$recruit->id]['total_weight'] = isset($targetArr[$recruit->id]['after_character_assmt_wt']) ? $targetArr[$recruit->id]['after_character_assmt_wt'] : null;
                    } else {
                        $targetArr[$recruit->id]['total_weight'] = isset($eventMarkData[$recruit->id]['achieved_wt']) ? $eventMarkData[$recruit->id]['achieved_wt'] : null;
                    }

                    //TOTAL MKS&WT
                    $targetArr[$recruit->id]['total_mark'] = (isset($totalMark[$recruit->id]['total_mark']) ? $totalMark[$recruit->id]['total_mark'] : 0) + (isset($obsnMarkData[$recruit->id]['total_mark']) ? $obsnMarkData[$recruit->id]['total_mark'] : 0);
                    // $targetArr[$recruit->id]['total_weight'] = (isset($totalMark[$recruit->id]['total_weight']) ? $totalMark[$recruit->id]['total_weight'] : 0) + (isset($obsnMarkData[$recruit->id]['total_weight']) ? $obsnMarkData[$recruit->id]['total_weight'] : 0);
                }
            }

            //Percentage Search Wise Data Featch
            $percentageArr = [];
            if (!empty($instructorAssessmentInfo)) {
                foreach ($instructorAssessmentInfo as $instructor) {
                    $instructorTotalWt += $instructorWt[$instructor->instructor_id] ?? 0;
                }
            }

            $afterCharacterAssmtTotal = (isset($eventTotalWt) ? $eventTotalWt : 0) + $instructorTotalWt + (isset($mutualAssessmentInfo->weight) ? $mutualAssessmentInfo->weight : 0);
            $afterBnComdAssmtTotal = $afterCharacterAssmtTotal + (isset($bnComdObservationInfo->bn_comd_weight) ? $bnComdObservationInfo->bn_comd_weight : 0);
            $afterDyComdtAssmtTotal = $afterBnComdAssmtTotal + (isset($dyComdtObservationInfo->dy_comdt_weight) ? $dyComdtObservationInfo->dy_comdt_weight : 0);
            if (empty($request->subject_id) && empty($request->event_id)) {
                $gTotalWt = $afterDyComdtAssmtTotal + (isset($comdtObservationInfo->comdt_weight) ? $comdtObservationInfo->comdt_weight : 0);
            } else {
                $gTotalWt = (isset($eventTotalWt) ? $eventTotalWt : 0);
            }
            if (!empty($targetArr)) {
                foreach ($targetArr as $recruitId => $target) {
                    $total_weight = Helper::numberFormat($target['total_weight']);

                    $gTotalWt = Helper::numberFormat($gTotalWt);
                    if (!empty($gTotalWt) && !empty($target['total_weight'])) {
                        $percentageArr[$recruitId] = Helper::numberFormat(($total_weight * 100) / $gTotalWt);
                    } else {
                        $percentageArr[$recruitId] = Helper::numberFormat(0);
                    }
                }
            }

            //search wise identify recruit id
            $recruitPercentWtIdArr = [];
            if (!empty($percentageArr)) {
                foreach ($percentageArr as $recruitId => $recruitWt) {
                    if (isset($request->wt_above) && ($request->wt_above <= $recruitWt)) {
                        $recruitPercentWtIdArr[$recruitId] = $recruitWt;
                    }
                    if (isset($request->wt_below) && ($request->wt_below >= $recruitWt)) {
                        $recruitPercentWtIdArr[$recruitId] = $recruitWt;
                    }

                    if (isset($request->wt_from) && isset($request->wt_to)) {
                        if (($request->wt_from <= $recruitWt) && ($request->wt_to >= $recruitWt)) {
                            $recruitPercentWtIdArr[$recruitId] = $recruitWt;
                        }
                    } else {
                        if (isset($request->wt_from) && ($request->wt_from <= $recruitWt)) {
                            $recruitPercentWtIdArr[$recruitId] = $recruitWt;
                        }
                        if (isset($request->wt_to) && ($request->wt_to >= $recruitWt)) {
                            $recruitPercentWtIdArr[$recruitId] = $recruitWt;
                        }
                    }
                }
            }

            if (isset($request->wt_above) || isset($request->wt_from) || isset($request->wt_to) || isset($request->wt_below)) {
                $targetArr = array_intersect_key($targetArr, $recruitPercentWtIdArr);
            }

            //End of Percentage Wise Data Search
            //POSITION
            $positionArr = [];
            if (!empty($targetArr)) {
                foreach ($targetArr as $target) {
                    if (!in_array($target['total_weight'], $positionArr)) {
                        $positionArr[] = $target['total_weight'];
                    }
                }
            }

            rsort($positionArr);

            /*$positionArr2 = [];
            foreach ($positionArr as $ptn => $value) {
            $positionArr2["$value"] = ++$ptn;
            }*/

            $ptn2 = 0;
            $positionArr2 = [];
            if (!empty($positionArr)) {
                foreach ($positionArr as $ptn => $value) {
                    if (!empty($value)) {
                        if (!array_key_exists(strval($value), $positionArr2)) {
                            $positionArr2[strval($value)] = ++$ptn2;
                        }
                    }
                }
            }

            $positionArr = $positionArr2;

            if (!empty($targetArr)) {
                foreach ($targetArr as $key => $target) {
                    $targetArr[$key]['position'] = isset($positionArr["$target[total_weight]"]) ? $positionArr["$target[total_weight]"] : null;
                }
            }

            if ($request->sort == 'position_asc') {
                usort($targetArr, function ($item1, $item2) {
                    return $item2['total_weight'] <=> $item1['total_weight'];
                });

                $targetArrTmp = $targetArr;
                $targetArr = [];
                foreach ($targetArrTmp as $key => $item) {
                    $targetArr[$key] = $item;
                }
            } else if ($request->sort == 'position_desc') {
                usort($targetArr, function ($item1, $item2) {
                    return $item1['total_weight'] <=> $item2['total_weight'];
                });

                $targetArrTmp = $targetArr;
                $targetArr = [];
                foreach ($targetArrTmp as $key => $item) {
                    $targetArr[$key] = $item;
                }
            }

            //end position
        } //if debug true

        if ($request->view == 'excel') {

            $viewFile = 'resultAnalysis.print.index';
            $downloadFileName = 'result_analysis.xlsx';
            $data['request'] = $request;
            $data['batchList'] = $batchList;
            $data['trainingYearList'] = $trainingYearList;
            $data['centerList'] = $centerList;
            $data['subjectList'] = $subjectList;
            $data['eventList2'] = $eventList2;
            $data['eventData'] = $eventData;
            $data['totalEvent'] = $totalEvent;
            $data['particularList'] = $particularList;
            $data['particularData'] = $particularData;
            $data['totalParticular'] = $totalParticular;
            $data['observationMksWt'] = $observationMksWt;
            $data['platoonList'] = $platoonList;
            $data['targetArr'] = $targetArr;
            $data['tradeList'] = $tradeList;
            $data['positionArr'] = $positionArr;
            $data['countEventList'] = $countEventList;
            $data['countParticularList'] = $countParticularList;
            $data['totalEventList'] = $totalEventList;
            $data['grandTotalMark'] = $grandTotalMark;
            $data['grandTotalWt'] = $grandTotalWt;
            $data['markData'] = $markData;
            $data['totalMark'] = $totalMark;
            $data['termList'] = $termList;
            $data['companyList'] = $companyList;

            $data['obserVationMksCount'] = $obserVationMksCount;
            $data['instructorList'] = $instructorList;
            $data['instructorAssessmentInfo'] = $instructorAssessmentInfo;
            $data['instructorTotalWt'] = $instructorTotalWt;
            $data['mutualAssessmentInfo'] = $mutualAssessmentInfo;
            $data['bnComdObservationInfo'] = $bnComdObservationInfo;
            $data['dyComdtObservationInfo'] = $dyComdtObservationInfo;
            $data['comdtObservationInfo'] = $comdtObservationInfo;
            $data['instructorWt'] = $instructorWt;
            $data['eventTotalMks'] = $eventTotalMks;
            $data['eventTotalWt'] = $eventTotalWt;

            return Excel::download(new ExcelExport($viewFile, $data), $downloadFileName);
        } else {
            return view('resultAnalysis.index')->with(compact('request', 'trainingYearInfo', 'batchList'
                , 'trainingYearList', 'centerList', 'subjectIdArr', 'eventList2', 'eventData', 'totalEvent', 'particularList', 'particularData'
                , 'totalParticular', 'observationMksWt', 'tradeList', 'targetArr', 'positionArr'
                , 'countEventList', 'countParticularList', 'totalEventList', 'grandTotalMark'
                , 'grandTotalWt', 'markData', 'totalMark', 'sortByList', 'subjectList'
                , 'eventList', 'termList', 'platoonList', 'companyList', 'eventIdArr', 'platoonIdArr'
                , 'obserVationMksCount', 'instructorList', 'instructorAssessmentInfo', 'instructorTotalWt', 'mutualAssessmentInfo'
                , 'bnComdObservationInfo', 'dyComdtObservationInfo', 'comdtObservationInfo', 'instructorWt', 'eventTotalMks', 'eventTotalWt'));
        }
    }

    public function getBatch(Request $request)
    {
        $html = '';
        $batchList = RecruitBatch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();
        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $html = view('resultAnalysis.showBatch', compact('batchList'))->render();
        }

        return response()->json(['html' => $html]);
    }

    public function getCenterSubject(Request $request)
    {
        $center = $subject = '';

        //START CENTER LIST
        if (in_array(Auth::user()->group_id, ['1', '2'])) {
            $centerList = ['0' => __('label.SELECT_CENTER_OPT')] + CenterToBatch::where('center_to_batch.batch_id', $request->batch_id)
                ->join('center', 'center.id', '=', 'center_to_batch.center_id')
                ->where('center.status', '1')
                ->pluck('center.name', 'center.id')->toArray();
            if (!empty($centerList)) {
                $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
                $center = view('resultAnalysis.showCenter', compact('centerList'))->render();
            }
        }

        //START SUBJECT LIST
        $subjectList = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
            ->where('event_wt_distr.batch_id', $request->batch_id)
            ->orderBy('subject.order', 'asc')
            ->pluck('subject.name', 'subject.id')->toArray();

        $subject = view('resultAnalysis.showSubject', compact('subjectList'))->render();

        return response()->json(['center' => $center, 'subject' => $subject]);
    }

    public function getTermCompany(Request $request)
    {
        $term = $company = '';

        //START TERM LIST
        $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $request->batch_id);
        if (!empty($request->center_id)) {
            $termList = $termList->where('term_to_batch.center_id', $request->center_id);
        } else {
            $termList = $termList->where('term_to_batch.center_id', 1);
        }

        $termList = $termList->orderBy('term.order', 'asc')
            ->pluck('term.name', 'term.id')->toArray();

        if (!empty($termList)) {
            $termList = [__('label.SELECT_TERM_OPT')] + $termList;
            $term = view('resultAnalysis.showTerm', compact('termList'))->render();
        }

        //STRAT COMPANY LIST
        $companyArr = CompanyToPlatoon::join('company', 'company.id', '=', 'company_to_platoon.company_id')
            ->where('company_to_platoon.batch_id', $request->batch_id);
        if (!empty($request->center_id)) {
            $companyArr = $companyArr->where('company_to_platoon.center_id', $request->center_id);
        } else {
            $companyArr = $companyArr->where('company_to_platoon.center_id', 1);
        }
        $companyArr = $companyArr->select(DB::raw('CONCAT(company.name, "(", company.code, ")") as companyName'), 'company.id')
            ->pluck('companyName', 'id')->toArray();

        if (!empty($companyArr)) {
            $companyList = array('0' => __('label.SELECT_COMPANY_OPT')) + $companyArr;
            $company = view('resultAnalysis.showCompany', compact('companyList'))->render();
        }

        return response()->json(['term' => $term, 'company' => $company]);
    }

    public function getPlatoon(Request $request)
    {
        $platoon = '';

        //active term
        $termInfo = TermToBatch::where('batch_id', $request->batch_id)
            ->where('status', '1');
        if (!empty($request->center_id)) {
            $termInfo = $termInfo->where('center_id', $request->center_id);
        } else {
            $termInfo = $termInfo->where('center_id', 1);
        }
        $termInfo = $termInfo->first();

        $termId = '';
        if (!empty($termInfo)) {
            $termId = $termInfo->term_id;
        }
        if (!empty($request->term_id)) {
            $termId = $request->term_id;
        }

        //endif active term

        if (!empty($request->company_id)) {
            //COMPANY WISE PLATOON LIST
            $platoonList = CompanyToPlatoon::join('platoon', 'platoon.id', '=', 'company_to_platoon.platoon_id')
                ->where('company_to_platoon.batch_id', $request->batch_id)
                ->where('company_to_platoon.company_id', $request->company_id);
            if (!empty($request->center_id)) {
                $platoonList = $platoonList->where('company_to_platoon.center_id', $request->center_id);
            } else {
                $platoonList = $platoonList->where('company_to_platoon.center_id', 1);
            }
            $platoonList = $platoonList->pluck('platoon.name', 'platoon.id')->toArray();
        } else {
            //TERM WISE PLATOON LIST
            $platoonList = PlCmdrToPlatoon::join('platoon', 'platoon.id', '=', 'pl_cmdr_to_platoon.platoon_id')
                ->where('pl_cmdr_to_platoon.batch_id', $request->batch_id);
            if (!empty($request->center_id)) {
                $platoonList = $platoonList->where('pl_cmdr_to_platoon.center_id', $request->center_id);
            } else {
                $platoonList = $platoonList->where('pl_cmdr_to_platoon.center_id', 1);
            }
            $platoonList = $platoonList->where('pl_cmdr_to_platoon.term_id', $termId)
                ->pluck('platoon.name', 'platoon.id')->toArray();
        }

        $platoon = view('resultAnalysis.showPlatoon', compact('platoonList'))->render();

        return response()->json(['platoon' => $platoon]);
    }

    public function getEvent(Request $request)
    {
        $event = '';

        $eventList = [];
        if (!empty($request->term_id) || !empty($request->subject_id)) {
            $eventList = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                ->join('term_to_event', 'term_to_event.event_id', '=', 'event_wt_distr.event_id')
                ->where('term_to_event.batch_id', $request->batch_id);

            if (!empty($request->subject_id)) {
                $eventList = $eventList->whereIn('event_wt_distr.subject_id', $request->subject_id);
            }
            if (!empty($request->center_id)) {
                $eventList = $eventList->where('term_to_event.center_id', $request->center_id);
            } else {
                $eventList = $eventList->where('term_to_event.center_id', 1);
            }
            if (!empty($request->term_id)) {
                $eventList = $eventList->where('term_to_event.term_id', $request->term_id);
            }
            $eventList = $eventList->pluck('event.name', 'event.id')->toArray();
        }

        $event = view('resultAnalysis.showEvent', compact('eventList'))->render();

        return response()->json(['event' => $event]);
    }

    public function filter(Request $request)
    {

        $messages = [];
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
        ];
        if (in_array(Auth::user()->group_id, ['1', '2'])) {
            $rules['center_id'] = 'required|not_in:0';
        }

        $subjectId = Helper::arrayToString($request->subject_id);
        $eventId = Helper::arrayToString($request->event_id);
        $platoonId = Helper::arrayToString($request->platoon_id);
        $recruitNo = Helper::arrayToStringUseComma($request->recruit_no);
        if (empty($request->subject_id) && empty($request->term_id)) {
            $eventId = '';
        }
        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('resultAnalysis?training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=1' . '&sort=' . $request->sort
                . '&term_id=' . $request->term_id . '&subject_id=' . $subjectId . '&event_id=' . $eventId
                . '&company_id=' . $request->company_id . '&platoon_id=' . $platoonId
                . '&wt_above=' . $request->wt_above . '&wt_from=' . $request->wt_from . '&wt_to=' . $request->wt_to
                . '&wt_below=' . $request->wt_below . '&check_id=' . $request->check_id . '&recruit_no=' . $recruitNo . '&recruit_id=' . $request->recruit_id)
                ->withInput()
                ->withErrors($validator);
        }

        return redirect('resultAnalysis?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=1' . '&sort=' . $request->sort
            . '&term_id=' . $request->term_id . '&subject_id=' . $subjectId . '&event_id=' . $eventId
            . '&company_id=' . $request->company_id . '&platoon_id=' . $platoonId
            . '&wt_above=' . $request->wt_above . '&wt_from=' . $request->wt_from . '&wt_to=' . $request->wt_to
            . '&wt_below=' . $request->wt_below . '&check_id=' . $request->check_id . '&recruit_no=' . $recruitNo . '&recruit_id=' . $request->recruit_id);
    }

}
