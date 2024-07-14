<?php

namespace App\Http\Controllers;

use App\Models\BnComdObservationMarkingLock;
use App\Models\CellToSubject;
use App\Models\Event;
use App\Models\EventMarkingLock;
use App\Models\EventWtDistr;
use App\Models\PlatoonWiseGradingSystem;
use App\Models\InstructorParameters;
use App\Models\InstructorWtDistr;
use App\Models\Marking;
use App\Models\ParticularMarkingLock;
use App\Models\ParticularWtDistr;
use App\Models\Platoon;
use App\Models\PlatoonInstObservationMarkingLock;
use App\Models\PlatoonToBatch;
use App\Models\Recruit;
use App\Models\RecruitBatch;
use App\Models\RecruitToPlatoon;
use App\Models\RecruitToTrade;
use App\Models\TermToBatch;
use App\Models\TermToEvent;
use App\Models\TermToParticular;
use App\Models\TrainingYear;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;

class PlatoonInstAssessmentController extends Controller
{
    private $remarksArr = [
        1 => ['remarks' => 'Pass', 'label' => 'success', 'primary' => 'text-white'], 2 => ['remarks' => 'Fail', 'label' => 'danger', 'primary' => 'text-white'], 3 => ['remarks' => 'Absent', 'label' => 'primary', 'primary' => 'text-white'], 4 => ['remarks' => 'Hospitalized', 'label' => 'warning', 'primary' => 'text-white'], 5 => ['remarks' => 'Not Attend', 'label' => 'warning', 'primary' => 'text-white']
    ];
    private $valuesArr = [
        1 => ['values' => 'Good', 'label' => 'success', 'primary' => 'text-white'], 2 => ['values' => 'Satisfactory', 'label' => 'primary', 'primary' => 'text-white'], 3 => ['values' => 'need development', 'label' => 'danger', 'primary' => 'text-white']
    ];
    private $resultArr = [
        1 => ['state' => 'Winner', 'label' => 'success', 'primary' => 'text-white'], 2 => ['state' => 'Vanquished', 'label' => 'danger', 'primary' => 'text-white']
    ];
    //

    public function index(Request $request)
    {
        $subjectList =  $termList = [];
        $moduleInfo = $subjectInfo = $moduleId =  '';

        //get only active training year
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        $batchList = $platoonList  = [];
        $msg = '';
        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.OIC_DONATION_MKS');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }

        $batchInfo = RecruitBatch::where('training_year_id', $activeTrainingYearInfo->id)
            ->where('status', '1')->first();
        if (!empty($batchInfo)) {
            //get fixed batch wise platoon list
            //    $platoonList = $this->getPlatoonList($batchInfo->id);
            $termInfo = TermToBatch::join('term', 'term.id', 'term_to_batch.term_id')
                ->where('term_to_batch.batch_id', $batchInfo->id)
                ->where('term_to_batch.active', '1')
                ->select('term.name', 'term.id')->first();
        } else {
            $msg = __('label.NO_RECRUIT_BATCH_FOUND');
        }


        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.PL_CMDR_TO_PLATOON');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }

        return view('platoonInstAssessment.index', compact('activeTrainingYearInfo', 'batchInfo', 'termInfo', 'subjectInfo', 'subjectList', 'moduleId'));
    }


    public function getEvent(Request $request)
    {

        $eventIdList = EventWtDistr::select('event_id')
            ->where('batch_id', $request->batch_id)
            ->where('subject_id', $request->subject_id)
            ->get();

        $eventIdArr = [];
        foreach ($eventIdList  as $eventId) {
            array_push($eventIdArr, $eventId->event_id);
        }

        $eventListArr = ['0' => __('label.SELECT_EVENT_OPT')] + TermToEvent::join('event', 'event.id', '=', 'term_to_event.event_id')
            ->where('term_to_event.batch_id', $request->batch_id)
            ->where('term_to_event.center_id', 1)
            ->where('term_to_event.term_id', $request->term_id)
            ->whereIn('event.id', $eventIdArr)
            ->pluck('event.name', 'event.id')->toArray();

        $eventView = view('platoonInstAssessment.showEvent', compact('eventListArr'))->render();
        return response()->json(['eventView' => $eventView]);
    }


    public function getCoyRole(Request $request)
    {



        $platoonRoleListArr =InstructorParameters::join('instructor_parameter_configuration','instructor_parameters.id','instructor_parameter_configuration.instr_parameter_id')
                                                                                                    ->where('instructor_parameters.type', '2')
                                                                                                    ->pluck('instructor_parameters.name', 'instructor_parameters.id')
                                                                                                    ->prepend(__('label.SELECT_PLATOON_ROLE_OPT'),'0')
                                                                                                    ->toArray();

        // dd($coyRoleListArr);

        $platoonRoleView = view('platoonInstAssessment.showPlatoonRole', compact('platoonRoleListArr'))->render();
        return response()->json(['platoonRoleView' => $platoonRoleView]);
    }


    public function getPlatoonList(Request $request)
    {

        $platoonArr = PlatoonToBatch::join('platoon', 'platoon.id', '=', 'platoon_to_batch.platoon_id')
            ->where('platoon_to_batch.center_id', 1)
            ->where('platoon_to_batch.batch_id', $request->batch_id)
            ->where('platoon.status', '1')
            ->get()->toArray();

        if (!empty($platoonArr)) {
            foreach ($platoonArr as $platoon) {
                $platoonListArr[$platoon['id']] = $platoon['name'];
            }
        }
        $platoonListArr = ['0' => __('label.SELECT_PLATOON_OPT')] + $platoonListArr;

        // dd($companyListArr);

        $platoonView = view('platoonInstAssessment.showPlatoon', compact('platoonListArr'))->render();
        return response()->json(['platoonView' => $platoonView]);
    }



    public function getRecruit(Request $request)
    {


        $termId = $request->term_id;
        $batchId = $request->batch_id;
        $html = $errorMsg = '';
        $recruitArr = [];
        $totalMark =[];
        $platoonList = Platoon::pluck('name', 'id')->toArray();
        $eventList = Event::pluck('name', 'id')->toArray();
        $termArr = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.center_id', 1)
            ->where('term_to_batch.batch_id', $request->batch_id)
            ->select('term.name', 'term.id')->get();


        $coyTierList = ['0' => __('label.SELECT_Pl_POSITION_OPT')] +
            PlatoonWiseGradingSystem::pluck('platoon_wise_grading_system.grade_name', 'platoon_wise_grading_system.id')
            ->toArray();


            $tradeList = RecruitToTrade::join('trade', 'trade.id', 'recruit_to_trade.trade_id')
            ->where('trade.status', '1')
            ->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();


            //get recruit data
            $recruitArr = RecruitToPlatoon::join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
                ->leftJoin('platoon', 'platoon.id', 'recruit_to_platoon.platoon_id')
                ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->where('recruit_to_platoon.batch_id', $request->batch_id)
                ->where('recruit_to_platoon.center_id',1)
                ->where('recruit.drop_status', '0')
                ->where('recruit_to_platoon.term_id', $termId)
                ->where('recruit_to_platoon.platoon_id', $request->platoon_id)
                ->distinct('recruit_to_platoon.recruit_id');
            if (!empty($request->platoon_id)) {
                $recruitArr = $recruitArr->where('recruit_to_platoon.platoon_id', $request->platoon_id);
            }
            $recruitArr = $recruitArr->select('recruit.*', 'arms_service.code as arms_service', 'recruit_to_platoon.platoon_id')
                ->orderBy('recruit_to_platoon.platoon_id', 'asc')
                ->orderBy('recruit.army_no', 'asc')
                ->get();

        //get event and particular mark / wt


        $eventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
            ->join('term_to_event', 'term_to_event.event_id', 'event.id')
            ->where('term_to_event.batch_id', $request->batch_id)
            ->where('event_wt_distr.batch_id', $request->batch_id)
            ->where('term_to_event.term_id', $termId)
            ->select('event.id', 'event_wt_distr.mark', 'event_wt_distr.weight')
            ->orderBy('order', 'asc')
            ->get();
        $eventData = [];
        if (!empty($eventArr)) {
            foreach ($eventArr as $event) {
                $eventData[$event->id]['mark'] = $event->mark;
                $eventData[$event->id]['weight'] = $event->weight;
            }
        }

        $particularArr = ParticularWtDistr::join('term_to_particular', 'term_to_particular.particular_id', 'particular_wt_distr.particular_id')
            ->where('term_to_particular.batch_id', $request->batch_id)
            ->where('particular_wt_distr.batch_id', $request->batch_id)
            ->where('term_to_particular.term_id', $termId)
            ->where('particular_wt_distr.center_id', 1)
            ->select(DB::raw('sum(particular_wt_distr.mark) as mark'), DB::raw('sum(particular_wt_distr.weight) as weight'), 'particular_wt_distr.event_id')
            ->groupBy('particular_wt_distr.event_id')
            ->get();
        $particularData = [];
        if (!empty($particularArr)) {
            foreach ($particularArr as $particular) {
                $particularData[$particular->event_id]['mark'] = $particular->mark;
                $particularData[$particular->event_id]['weight'] = $particular->weight;
            }
        }
        $eventMksWtArr = [];
        if (!empty($eventData)) {
            foreach ($eventData as $eventId => $item) {
                $eventMksWtArr[$eventId]['mark'] = !empty($particularData[$eventId]['mark']) ? $particularData[$eventId]['mark'] : $item['mark'];
                $eventMksWtArr[$eventId]['weight'] = !empty($particularData[$eventId]['weight']) ? $particularData[$eventId]['weight'] : $item['weight'];
            }
        }


        $headerMksWtTotalArr = [];
        if (!empty($eventData)) {
            foreach ($eventMksWtArr as $item) {
                $headerMksWtTotalArr['total_mark'] = !empty($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0;
                $headerMksWtTotalArr['total_mark'] += $item['mark'];

                $headerMksWtTotalArr['total_weight'] = !empty($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0;
                $headerMksWtTotalArr['total_weight'] += $item['weight'];
            }
        }
        //end get event and particular mark / wt
        //get assigned mark data
        $markArr = Marking::where('batch_id', $request->batch_id)
            ->where('center_id', 1)
            ->where('term_id', $termId)
            ->select('marking.recruit_id', 'marking.mark', 'marking.weight', 'marking.event_id')->get();

        $markData = [];
        if (!empty($markArr)) {
            foreach ($markArr as $mark) {
                $markData[$mark->recruit_id][$mark->event_id]['mark'] = !empty($markData[$mark->recruit_id][$mark->event_id]['mark']) ? $markData[$mark->recruit_id][$mark->event_id]['mark'] : 0;
                $markData[$mark->recruit_id][$mark->event_id]['mark'] += $mark->mark;

                $markData[$mark->recruit_id][$mark->event_id]['weight'] = !empty($markData[$mark->recruit_id][$mark->event_id]['weight']) ? $markData[$mark->recruit_id][$mark->event_id]['weight'] : 0;
                $markData[$mark->recruit_id][$mark->event_id]['weight'] += $mark->weight;

                $totalMark[$mark->recruit_id]['event_total_mark'] = !empty($totalMark[$mark->recruit_id]['event_total_mark']) ? $totalMark[$mark->recruit_id]['event_total_mark'] : 0;
                $totalMark[$mark->recruit_id]['event_total_mark'] += $mark->mark;

                $totalMark[$mark->recruit_id]['event_total_weight'] = !empty($totalMark[$mark->recruit_id]['event_total_weight']) ? $totalMark[$mark->recruit_id]['event_total_weight'] : 0;
                $totalMark[$mark->recruit_id]['event_total_weight'] += $mark->weight;

                $totalMark['total_mark'] = !empty($totalMark['total_mark']) ? $totalMark['total_mark'] : 0;
                $totalMark['total_mark'] += $mark->mark;

                $totalMark['total_weight'] = !empty($totalMark['total_weight']) ? $totalMark['total_weight'] : 0;
                $totalMark['total_weight'] += $mark->weight;
            }
        }
        //get observation mark and wt
        $instructorAssmtInfo = InstructorWtDistr::where('batch_id', $request->batch_id)
            ->where('instructor_id', $request->pl_role_id);

        if ($termId == "1") {
            $instructorAssmtInfo = $instructorAssmtInfo->select('term1_weight  AS weight')->first();
        } else if ($termId == "2") {
            $instructorAssmtInfo = $instructorAssmtInfo->select('term2_weight AS weight')->first();
        }


        $pendingStatusArr = $this->getForwrdedStatus($request->batch_id, $request->term_id, $request->platoon_id);

        $plInfo =  Helper::getCoyPlInfo($request->pl_role_id);

        $prevDataArr = $plInfo::where('batch_id', $request->batch_id)
            ->where('center_id', 1)
            ->where('term_id', $request->term_id)
            ->get(['recruit_id', 'tier_id', 'weight', 'rct_position', 'total_weight', 'platoon_id']);


        $previousDataArr = [];


        // exit;


        if (!empty($prevDataArr)) {
            foreach ($prevDataArr as $item) {
                foreach ($prevDataArr as $item) {
                    $previousDataArr['rct_position'][$item->recruit_id] = $item->rct_position;
                    $previousDataArr['platoon_tier_id'][$item->recruit_id] = $item->tier_id;
                    $previousDataArr['weight'][$item->recruit_id] = $item->weight;
                    $previousDataArr['inst_total_weight'][$item->recruit_id] = $item->total_weight;
                }
            }
        }


        //get position
        $positionData = [];
        $positionArr = [];
        $i = 0;
        if (!empty($previousDataArr['inst_total_weight'])) {
            foreach ($previousDataArr['inst_total_weight'] as $instTotalWt) {
                $positionData[] = $instTotalWt;
            }
        } else {
            if (!empty($totalMark)) {
                foreach ($totalMark as $item) {
                    $positionData[] = !empty($item['event_total_weight']) ? (string)$item['event_total_weight'] : Helper::numberformat(0);
                }
            }

        }

        if (!empty($positionData)) {
            rsort($positionData);
            foreach ($positionData as $eventTotalWt) {
                if (!array_key_exists($eventTotalWt, $positionArr)) {
                    ++$i;
                }
                $positionArr[$eventTotalWt] = $i;
            }
        }


        //   dd($previousDataArr);

        $instRoleArr = [];

        $lockInfo = PlatoonInstObservationMarkingLock::leftjoin('users', 'users.id', '=', 'platoon_inst_obsn_marking_lock.locked_by')
                                                    ->join('rank', 'rank.id', '=', 'users.rank_id')
                                                    ->where('platoon_inst_obsn_marking_lock.batch_id', $batchId)
                                                    ->where('platoon_inst_obsn_marking_lock.center_id', 1)
                                                    ->where('platoon_inst_obsn_marking_lock.term_id', $termId)
                                                    ->where('platoon_inst_obsn_marking_lock.platoon_id', $request->platoon_id)
                                                    ->where('platoon_inst_obsn_marking_lock.pl_role_id', $request->pl_role_id)
                                                    ->select('platoon_inst_obsn_marking_lock.*', 'users.full_name', 'users.official_name', 'rank.code as rank')
                                                    ->first();

        $lockStatus = BnComdObservationMarkingLock::where('batch_id', $request->batch_id)->where('center_id', 1)->where('term_id', $termId)->first();

        // dd($lockStatus);

        $html = view('platoonInstAssessment.showRecruit', compact(
            'recruitArr',
            'eventMksWtArr',
            'platoonList',
            'eventList',
            'headerMksWtTotalArr',
            'markData',
            'totalMark',
            'request',
            'instructorAssmtInfo',
            'pendingStatusArr',
            'previousDataArr',
            'lockInfo',
            'positionArr',
            'coyTierList',
            'tradeList',
            'termArr',
            'lockStatus'

        ))->render();
        return response()->json(['html' => $html, 'errorMsg' => $errorMsg]);
    }



    public function getForwrdedStatus($batchId = null, $termId = null, $platoonId = null)
    {
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        $batchInfo = RecruitBatch::find($batchId);
        $termInfo = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.center_id',1)
            ->where('term_to_batch.term_id', $termId)
            ->where('term_to_batch.batch_id', $batchId)->first();

        // start get all assigned cell

        $cellArr = CellToSubject::join('training_cell', 'training_cell.id', 'cell_to_subject.cell_id')
            ->where('cell_to_subject.batch_id', $batchId)
            ->select('training_cell.name', 'training_cell.id')
            ->orderBy('training_cell.id')->get();

        //start get total cell wise event (term_to_event table,cell_to_subject table)
        $totalEvent = TermToEvent::join('event', 'event.id', 'term_to_event.event_id')
            ->join('event_wt_distr', 'event_wt_distr.event_id', 'event.id')
            ->join('cell_to_subject', 'cell_to_subject.subject_id', 'event_wt_distr.subject_id')
            ->where('term_to_event.batch_id', $batchId);

        if (!empty($termId)) {
            $totalEvent = $totalEvent->where('term_to_event.term_id', $termId);
        }

        //Grouping by cell id and count event id
        $totalEvent = $totalEvent->where('term_to_event.center_id',1)
            ->select('cell_to_subject.cell_id', DB::raw('count(DISTINCT term_to_event.event_id) as total_event'))
            ->groupBy('cell_to_subject.cell_id')->get();

        $totalCellWiseEventArr = [];

        //making cell wise total event array
        foreach ($totalEvent as $value) {
            $totalCellWiseEventArr[$value->cell_id] = $value->total_event;
        }

        //get locked event data (event_marking_lock table)
        $totalLockedEventArr = EventMarkingLock::where('event_marking_lock.batch_id', $batchId)
            ->where('event_marking_lock.center_id',1);
        if (!empty($termId)) {
            $totalLockedEventArr = $totalLockedEventArr->where('event_marking_lock.term_id', $termId);
        }

        $totalLockedEventArr = $totalLockedEventArr->where('event_marking_lock.status', '1')
            ->select(
                DB::raw('count(event_marking_lock.id) as total_locked_event'),
                'event_marking_lock.cell_id'
            )
            ->groupBy('event_marking_lock.cell_id')
            ->get();
        $lockedEventArr = [];
        if (!empty($totalLockedEventArr)) {
            foreach ($totalLockedEventArr as $item) {
                $lockedEventArr[$item->cell_id] = $item->total_locked_event;
            }
        }

        // number of particular
        $totalEventPartArr = TermToParticular::join('event', 'event.id', 'term_to_particular.event_id')
            ->where('term_to_particular.batch_id', $batchId)
            ->where('event.trade', '0');
        if (!empty($termId)) {
            $totalEventPartArr = $totalEventPartArr->where('term_to_particular.term_id', $termId);
        }
        $totalEventPartArr = $totalEventPartArr->where('term_to_particular.center_id',1)
            ->select(DB::raw('count(term_to_particular.id) as total_particular'), 'term_to_particular.event_id as event_id')
            ->groupBy('term_to_particular.event_id')
            ->pluck('total_particular', 'event_id')->toArray();


        $eventInfo = Event::where('event.trade', '1')->first();

        $rectList = RecruitToPlatoon::where('recruit_to_platoon.batch_id', $batchId)
            ->join("recruit_to_trade", function ($join) {
                $join->on("recruit_to_trade.batch_id", "=", "recruit_to_platoon.batch_id")
                    ->on("recruit_to_trade.center_id", "=", "recruit_to_platoon.center_id")
                    ->on("recruit_to_trade.recruit_id", "=", "recruit_to_platoon.recruit_id");
            })
            ->join("particular_wt_distr", function ($join) {
                $join->on("particular_wt_distr.batch_id", "=", "recruit_to_trade.batch_id")
                    ->on("particular_wt_distr.center_id", "=", "recruit_to_trade.center_id")
                    ->on("particular_wt_distr.trade_id", "=", "recruit_to_trade.trade_id");
            });
        if (!empty($termId)) {
            $rectList = $rectList->where('recruit_to_platoon.term_id', $termId);
        }
        // if (!empty($platoonId)) {
        //     $rectList = $rectList->where('recruit_to_platoon.platoon_id', $platoonId);
        // }
        $rectList = $rectList->where('recruit_to_platoon.center_id',1);

        $rectList = $rectList->get(['particular_wt_distr.particular_id', 'recruit_to_platoon.platoon_id']);

        $recData = [];
        foreach ($rectList as $rect) {
            $recData[$rect->platoon_id][$rect->particular_id] = $rect->particular_id;
        }

        $totalTradeParticularArr = [];
        if (!empty($eventInfo)) {
            foreach ($recData as $pId => $rec) {
                $totalTradeParticularArr[$pId][$eventInfo->id] = count($rec);
            }
        }
        $totalParticularArr = [];



        // foreach ($totalTradeParticularArr as $plId => $totalTradeParticular) {
        //     $totalParticularArr[$plId] = $totalEventPartArr + $totalTradeParticular;
        // }


        //get number of locked particular
        $totalLockedParticular = ParticularMarkingLock::where('particular_marking_lock.batch_id', $batchId)
            ->where('particular_marking_lock.center_id',1);
        if (!empty($termId)) {
            $totalLockedParticular = $totalLockedParticular->where('particular_marking_lock.term_id', $termId);
        }
        // if (!empty($platoonId)) {
        //     $totalLockedParticular = $totalLockedParticular->where('particular_marking_lock.platoon_id', $platoonId);
        // }
        $totalLockedParticular = $totalLockedParticular->where('particular_marking_lock.status', '1')
            ->select(
                DB::raw('count(particular_marking_lock.id) as total_locked_particular'),
                'particular_marking_lock.cell_id',
                'particular_marking_lock.event_id'
            )
            ->groupBy('particular_marking_lock.cell_id')
            ->groupBy('particular_marking_lock.event_id')
            ->get();

        $lockedPartList = $cellWiseArr = $lockPartEventArr = [];
        foreach ($totalLockedParticular as $item) {
            $cellWiseArr[$item->cell_id][$item->event_id] = $item->total_locked_particular;
        }

        foreach ($cellWiseArr as $cellId => $data) {
            $i = 1;
            foreach ($data as $eventId => $item) {
                if (!empty($totalEventPartArr[$eventId])) {
                    if ($totalEventPartArr[$eventId] == $item) {
                        $lockPartEventArr[$cellId] = $i++;
                    }
                }
            }
        }

        //join two array

        $myArray = [$lockedEventArr, $lockPartEventArr];

        $totalLockedEventList = [];
        foreach ($myArray as $k => $subArray) {
            foreach ($subArray as $id => $value) {
                $totalLockedEventList[$id] = !empty($totalLockedEventList[$id]) ? $totalLockedEventList[$id] : 0;
                $totalLockedEventList[$id] += $value;
            }
        }

        //make final array
        $targetArr = [];
        $pending = '';
        if (!empty($cellArr)) {
            foreach ($cellArr as $cell) {
                $targetArr[$cell->id]['cell'] = $cell->name;
                $targetArr[$cell->id]['total_event'] = !empty($totalCellWiseEventArr[$cell->id]) ? $totalCellWiseEventArr[$cell->id] : 0;
                $targetArr[$cell->id]['forwarded_event'] = isset($totalLockedEventList[$cell->id]) ? $totalLockedEventList[$cell->id] : 0;
                $targetArr[$cell->id]['pending_event'] = $targetArr[$cell->id]['total_event'] - $targetArr[$cell->id]['forwarded_event'];

                //get total platoon pending status
                $pending = !empty($pending) ? $pending : 0;
                $pending += $targetArr[$cell->id]['pending_event'];
            }
        }

        $finalArr = [];
        return $finalArr = [
            'targetArr' => $targetArr, 'pending' => $pending, 'activeTrainingYearInfo' => $activeTrainingYearInfo, 'batchInfo' => $batchInfo, 'termInfo' => $termInfo
        ];
    }


    public function forwrdedStatus(Request $request)
    {

        $finalArr = $this->getForwrdedStatus($request->batch_id, $request->term_id, $request->platoon_id);
        $html = view('allInstAssessment.showForwrdedStatus', compact('finalArr'))->render();
        return response()->json(['html' => $html]);
    }


    public function markSave(Request $request)
    {

        $recruitArr = $request->recruit_id;
        $plInstId = $request->pl_role_id;
        $plTierArr =  $request->platoon_tier_id;
        $chestNoArr = $request->chest_number;
        $achievedWtArr = $request->achieved_wt;
        $instWeightArr = $request->instr_weight;
        $totalWeightArr = $request->total_weight;
        $rctPosition = $request->rct_position;

        // //validation when mark submit and lock
        if (isset($request->submit_to_bnCom)) {
            $rules = $messages = [];
            $i = 1;
            foreach ($recruitArr as $recruitId) {
                if (!empty($achievedWtArr[$recruitId])) {
                    $rules['instr_weight.' . $recruitId] = 'required|numeric';
                    $messages['instr_weight.' . $recruitId . '.required'] = 'Chest No ' . $chestNoArr[$recruitId] . ' ' . __("label.WT_NOT_PUT");
                }
                $i++;
            }
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
            }
        }
        //start transation
        DB::beginTransaction();
        // $result = DB::transaction(function () use ($request, $module, $subject, $recruitArr, $markArr,$weightArr,$remarksArr  ) {
        try {

            $plInfo = Helper::getCoyPlInfo($plInstId);
            // DB::beginTransaction();
            $data = [];
            $i = 0;
            if (!empty($instWeightArr)) {
                foreach ($instWeightArr as $recruitId => $value) {
                    $data[$i]['batch_id'] = $request->batch_id;
                    $data[$i]['term_id'] = $request->term_id;
                    $data[$i]['center_id'] = 1;
                    $data[$i]['recruit_id'] = $recruitId;
                    $data[$i]['instr_role_id'] = $plInstId;
                    $data[$i]['platoon_id'] = $request->platoon_id;
                    $data[$i]['rct_position'] = isset($rctPosition[$recruitId]) ? $rctPosition[$recruitId] : null;
                    $data[$i]['tier_id'] = isset($plTierArr[$recruitId]) ? $plTierArr[$recruitId] : null;
                    $data[$i]['achieved_wt'] = isset($achievedWtArr[$recruitId]) ? $achievedWtArr[$recruitId] : null;
                    $data[$i]['weight'] = isset($instWeightArr[$recruitId]) ? $instWeightArr[$recruitId] : null;
                    $data[$i]['total_weight'] = isset($totalWeightArr[$recruitId]) ? $totalWeightArr[$recruitId] : null;
                    $data[$i]['created_at'] = date('Y-m-d H:i:s');
                    $data[$i]['created_by'] = Auth::user()->id;
                    $data[$i]['updated_at'] = date('Y-m-d H:i:s');
                    $data[$i]['updated_by'] = Auth::user()->id;
                    $i++;
                }
            }

            $plInfo::where('batch_id', $request->batch_id)->where('term_id', $request->term_id)
                ->where('platoon_id', $request->platoon_id)->delete();

            if (!empty($data)) {

                if ($plInfo::insert($data)) {
                    DB::commit();
                };
                if (isset($request->submit_to_bnCom)) {
                    $plInstrObsnMarkLock = new PlatoonInstObservationMarkingLock;
                    $plInstrObsnMarkLock->batch_id = $request->batch_id;
                    $plInstrObsnMarkLock->term_id = $request->term_id;
                    $plInstrObsnMarkLock->center_id = 1;
                    $plInstrObsnMarkLock->platoon_id = $request->platoon_id;
                    $plInstrObsnMarkLock->pl_role_id = $plInstId;
                    $plInstrObsnMarkLock->locked_at = date('Y-m-d H:i:s');
                    $plInstrObsnMarkLock->locked_by = Auth::user()->id;
                    $plInstrObsnMarkLock->save();

                    return Response::json(['success' => true, 'message' => __('label.SUBMITTED_TO_BN_COMD')], 200);
                } elseif ($request->save_as_draft == 1) {
                    return Response::json(['save_as_draft' => '1', 'success' => true], 200);
                }
            } else {
                return Response::json(array('success' => false, 'message' => __('label.MARK_NOT_PUT')), 401);
            }
            // DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            // show internal error for getMessage();
            // print_r($e->getMessage());
            //            echo '<pre>';
            //            print_r();
            //            exit;
            return Response::json(array('success' => false, 'message' => __('label.NO_WT_HAS_BEEN_SAVED')), 401);
        }
        // If we reach here, then
        // data is valid and working.
        // Commit the queries!
        // DB::commit();
        // });
        // redirect the page
        // return $result;
    }

    public function removeAllMarks(Request $request)
    {
        $particularId = (!empty($request->particular_id)) ? $request->particular_id : null;
        $deleteMarking = Marking::where('batch_id', $request->batch_id)->where('term_id', $request->term_id)
            ->where('module_id', $request->module_id)->where('subject_id', $request->subject_id)
            ->where('event_id', $request->event_id)->where('particular_id', $particularId)
            ->delete();

        if ($deleteMarking) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.MARK_NOT_PUT')), 401);
        }
    }
    public function unlockRequest(Request $request)
    {
        if (!empty($request->lock_id)) {
            $target = PlatoonInstObservationMarkingLock::find($request->lock_id);
        }

        if (empty($target)) {
            return Response::json(array('success' => false, 'heading' => 'Error', 'message' => __('label.INVALID_DATA_ID')), 401);
        }

        // validation
        if (empty($request->unlock_message)) {
            $rules = [];
            $rules['unlock_message'] = 'required';

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => __('label.UNLOCK_MESSAGE_NOT_PUT')), 400);
            }
        }

        $target->status = '2';
        $target->locked_by = Auth::user()->id;
        $target->locked_at = date('Y-m-d H:i:s');
        $target->unlock_message = $request->unlock_message;

        if ($target->save()) {
            return Response::json(['success' => true, 'message' => __('label.UNLOCK_REQUEST_HAS_BEEN_SENT_TO_BN_COMD')], 200);
        }
    }

    public function calculateWeight(Request $request)
    {

        $batchId = $request->batch_id;
        $termId = $request->term_id;
        $tierId = $request->tier_id;
        $platoonRoleId  = $request->platoon_role_id;
        $totalAchievedWeight = $request->total_achieved_weight;

        //get Percentage from Grading System
        $getMarksPercentage = PlatoonWiseGradingSystem::where('platoon_wise_grading_system.id', $tierId)->value( 'platoon_wise_grading_system.marks_percentage');
         //get term wise Instructor weight
        $getInstructorWeight = InstructorWtDistr::where('batch_id',$batchId )->where('instructor_wt_distr.instructor_id', $platoonRoleId);
        if($termId == 1) {
        $getInstructorWeight = $getInstructorWeight->value('term1_weight');
        }
        elseif($termId ==2){
        $getInstructorWeight =  $getInstructorWeight->value('term2_weight');
        }
         //calculate Instructor weight with percentage
        $calculatedInstructorWeight = Helper::numberformatSpecial( (($getInstructorWeight * $getMarksPercentage) / 100),6);


        $getTotalWeight = Helper::numberformatSpecial (( $totalAchievedWeight + $calculatedInstructorWeight),6);


        return response()->json(['getInstructorWeight' => $calculatedInstructorWeight, 'getTotalWeight' => $getTotalWeight]);

    }
}
