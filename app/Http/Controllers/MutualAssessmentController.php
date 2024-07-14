<?php

namespace App\Http\Controllers;

use App\Models\BnComdObservationMarkingLock;
use App\Models\CellToSubject;
use App\Models\CompanyToPlatoon;
use App\Models\Event;
use App\Models\EventMarkingLock;
use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\MutualAssessment;
use App\Models\MutualAssessmentMarkingLock;
use App\Models\MutualAssmtWtDistr;
use App\Models\ObservationWtDistr;
use App\Models\ParticularMarkingLock;
use App\Models\ParticularWtDistr;
use App\Models\Platoon;
use App\Models\PlatoonToBatch;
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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;

class MutualAssessmentController extends Controller
{
    //


    public function index(Request $request)
    {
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
            
            //get companyList
            $companyList=$this->getCompany($batchInfo->id);
            //get fixed batch wise platoon list
            $platoonList = $this->getPlatoon($batchInfo->id);
            $termInfo = TermToBatch::join('term', 'term.id', 'term_to_batch.term_id')
                ->where('term_to_batch.batch_id', $batchInfo->id)
                ->where('term_to_batch.active', '1')
                ->select('term.name', 'term.id')->first();
        } else {
            $msg = __('label.NO_RECRUIT_BATCH_FOUND');
        }
        return view('mutualAssessment.index')->with(compact('activeTrainingYearInfo', 'batchInfo', 'termInfo', 'batchList', 'msg', 'platoonList','companyList'));
    }
    private function getPlatoon($batchId = null)
    {
        $platoonArr = PlatoonToBatch::join('platoon', 'platoon.id', '=', 'platoon_to_batch.platoon_id')
            ->where('platoon_to_batch.center_id', 1)
            ->where('platoon_to_batch.batch_id', $batchId)
            ->where('platoon.status', '1')
            ->get()->toArray();
        if (!empty($platoonArr)) {
            foreach ($platoonArr as $platoon) {
                $platoonList[$platoon['id']] = $platoon['name'];
            }
            $platoonList = ['0' => __('label.ALL_PLATOON')] + $platoonList;
            return $platoonList;
        }
    }

    public function getCompany($batchId = null){
        $companyList = [];

        if ($batchId != null) {
            $companyList = ['0' => __('label.ALL_COMPANY')] + CompanyToPlatoon::join('company', 'company.id', 'company_to_platoon.company_id')
                ->where('company_to_platoon.batch_id', $batchId)
                ->where('company_to_platoon.center_id', 1)
                ->pluck('company.name', 'company.id')->toArray();
        }
        return $companyList;
          
        }

    
    public function getRecruit(Request $request)
    {

        $termId = $request->term_id;

        $html = $errorMsg = '';
        $recruitArr = [];
        $totalMark=[];
        $platoonList = Platoon::pluck('name', 'id')->toArray();
        $eventList = Event::pluck('name', 'id')->toArray();
        $termArr = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.center_id', 1)
            ->where('term_to_batch.batch_id', $request->batch_id)
            ->select('term.name', 'term.id')->get();

        $tradeList = RecruitToTrade::join('trade', 'trade.id', 'recruit_to_trade.trade_id')
            ->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();

        $activeTermermInfo = TermToBatch::where('term_to_batch.center_id', 1)
            ->where('term_to_batch.batch_id', $request->batch_id)
            ->where('term_to_batch.active', '1')
            ->select('term_to_batch.term_id')->first();
        //if no active term, get an message
        if (empty($activeTermermInfo)) {
            $errorMsg = __('label.THERE_IS_NO_ACTIVE_TARM');
        } else {
            //get recruit data
            $recruitArr = RecruitToPlatoon::join('company_to_platoon','company_to_platoon.platoon_id','recruit_to_platoon.platoon_id')
                 ->join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
                ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->where('recruit_to_platoon.batch_id', $request->batch_id)
                ->where('recruit_to_platoon.center_id', 1)
                ->where('recruit.drop_status', '0')
                ->where('recruit_to_platoon.term_id', $activeTermermInfo->term_id)
                ->distinct('recruit_to_platoon.recruit_id')
                ->when($request->company_id,function($collection,$companyId){
                    $collection->where('company_to_platoon.company_id',$companyId);
                })
                ->when($request->platoon_id,function($collection,$platoonId){
                 $collection->where('recruit_to_platoon.platoon_id', $platoonId);
                })
               ->select('recruit.*', 'arms_service.code as arms_service', 'recruit_to_platoon.platoon_id')
                ->orderBy('recruit_to_platoon.platoon_id', 'asc')
                ->orderBy('recruit.army_no', 'asc')
                ->get();
        }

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

        //get mutual observation wt

        $mutualAssessmentInfo = MutualAssmtWtDistr::where('batch_id', $request->batch_id);

        if ($termId == "1") {
            $mutualAssessmentInfo = $mutualAssessmentInfo->select('term1_weight  AS weight')->first();
        } else if ($termId == "2") {
            $mutualAssessmentInfo = $mutualAssessmentInfo->select('term2_weight AS weight')->first();
        }

        //get observation mark and wt
        $observationInfo = ObservationWtDistr::where('batch_id', $request->batch_id)->first();

        $pendingStatusArr = $this->getForwrdedStatus($request->batch_id, $request->term_id, $request->platoon_id);
        //        echo '<pre>';
        //        print_r($pendingStatusArr);exit;
        // get previous data
        $prevDataArr = MutualAssessment::where('batch_id', $request->batch_id)
            ->where('center_id', 1)
            ->where('term_id', $termId)
            ->select('weight', 'total_weight', 'recruit_id')->get();

        $previousDataArr = [];

        if (!empty($prevDataArr)) {
            foreach ($prevDataArr as $item) {
                $previousDataArr['term_weight'][$item->recruit_id] = $item->weight;
                $previousDataArr['total_weight'][$item->recruit_id] = $item->total_weight;
            }
        }
        //get position
        $positionData = [];
        $positionArr = [];
        $i = 0;
        if (!empty($previousDataArr['total_weight'])) {
            foreach ($previousDataArr['total_weight'] as $TotalWt) {
                if (!empty($TotalWt)) {
                    $positionData[] = $TotalWt;
                }
            }
        }

        if (empty($positionData)) {
            if (!empty($totalMark)) {
                foreach ($totalMark as $item) {
                    $positionData[] = !empty($item['event_total_weight']) ? (string)$item['event_total_weight'] : Helper::numberformat(0);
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

        //end position
        //get lock info
        $lockInfo = MutualAssessmentMarkingLock::leftjoin('users', 'users.id', '=', 'mutual_assessment_marking_lock.locked_by')
            ->join('rank', 'rank.id', '=', 'users.rank_id')
            ->where('mutual_assessment_marking_lock.batch_id', $request->batch_id)
            ->where('mutual_assessment_marking_lock.center_id', 1)
            ->where('mutual_assessment_marking_lock.term_id', $termId)
            ->select('mutual_assessment_marking_lock.*', 'users.full_name', 'users.official_name', 'rank.code as rank')
            ->first();

        $lockStatus = BnComdObservationMarkingLock::where('batch_id', $request->batch_id)->where('center_id', 1)->where('term_id', $termId)->first();


        $html = view('mutualAssessment.showRecruit', compact(
            'recruitArr',
            'eventMksWtArr',
            'platoonList',
            'tradeList',
            'eventList',
            'headerMksWtTotalArr',
            'markData',
            'totalMark',
            'request',
            'mutualAssessmentInfo',
            'observationInfo',
            'pendingStatusArr',
            'previousDataArr',
            'lockInfo',
            'positionArr',
            'termArr',
            'lockStatus'

        ))->render();
        return response()->json(['html' => $html, 'errorMsg' => $errorMsg]);
    }
    public function save(Request $request)
    {

        $recruitArr = $request->recruit_id;
        $chestNoArr = $request->chest_number;
        $achievedMarkArr = $request->achieved_mark;
        $achievedWtArr = $request->achieved_wt;
        $mutualAssmtWtArr = $request->mutual_assmt_wt;
        $totalWeightArr = $request->total_weight;
        $termId = $request->term_id;

        // //validation when mark submit and lock
        if (isset($request->submit_to_oic)) {
            $rules = $messages = [];
            $i = 1;
            foreach ($recruitArr as $recruitId) {
                if (!empty($achievedMarkArr[$recruitId])) {
                    $rules['mutual_assmt_wt.' . $recruitId] = 'required|numeric';
                    $messages['mutual_assmt_wt.' . $recruitId . '.required'] = 'Chest No' . ' ' . $chestNoArr[$recruitId] . ' ' . __("label.WT_NOT_PUT");
                }
                $i++;
            }
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
            }
        }

        try {
            // DB::beginTransaction();
            if (!empty($mutualAssmtWtArr)) {
                foreach ($mutualAssmtWtArr as $recruitId => $value) {

                    MutualAssessment::updateOrInsert(
                        ['batch_id' => $request->batch_id, 'center_id' => 1,'term_id'=>$termId, 'recruit_id'=>$recruitId,'weight'=>isset($value) ? $value : null],
                        ['achieved_wt' =>  isset($achievedWtArr[$recruitId]) ? $achievedWtArr[$recruitId] : null,'total_weight'=>isset($totalWeightArr[$recruitId]) ? $totalWeightArr[$recruitId] : null,
                        'updated_at'=>date('Y-m-d H:i:s'),'updated_by'=>Auth::user()->id ]
                    );
                    

                }
            }

            // Insert recruit of that section to give marks later for this batch
              
                if (isset($request->submit_to_oic)) {
                    $muaMarkLock = new MutualAssessmentMarkingLock;
                    $muaMarkLock->batch_id = $request->batch_id;
                    $muaMarkLock->center_id = 1;
                    $muaMarkLock->term_id = $termId;
                    $muaMarkLock->status = '1';
                    $muaMarkLock->locked_at = date('Y-m-d H:i:s');
                    $muaMarkLock->locked_by = Auth::user()->id;
                    $muaMarkLock->save();
                    return Response::json(['success' => true, 'message' => __('label.MUTUAL_ASSMT_WT_HAS_BEEN_LOCKED')], 200);
                } elseif ($request->save_as_draft == 1) {
                    return Response::json(['save_as_draft' => '1', 'success' => true], 200);
                }
             else {
                return Response::json(array('success' => false, 'message' => __('label.WT_NOT_PUT')), 401);
            }
            // DB::commit();
        } catch (\Exception $e) {
            // DB::rollback();
       
            return Response::json(array('success' => false, 'message' => __('label.NO_WT_HAS_BEEN_SAVED')), 401);
        }


    }
    public function forwrdedStatus(Request $request)
    {
        $finalArr = $this->getForwrdedStatus($request->batch_id, $request->term_id, $request->platoon_id);
        $html = view('mutualAssessment.showForwrdedStatus', compact('finalArr'))->render();
        return response()->json(['html' => $html]);
    }
    private function getForwrdedStatus($batchId = null, $termId = null, $platoonId = null)
    {

        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        $batchInfo = RecruitBatch::find($batchId);
        $termInfo = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.center_id', 1)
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
        $totalEvent = $totalEvent->where('term_to_event.center_id', 1)
            ->select('cell_to_subject.cell_id', DB::raw('count(DISTINCT term_to_event.event_id) as total_event'))
            ->groupBy('cell_to_subject.cell_id')->get();

        $totalCellWiseEventArr = [];

        //making cell wise total event array
        foreach ($totalEvent as $value) {
            $totalCellWiseEventArr[$value->cell_id] = $value->total_event;
        }

        //get locked event data (event_marking_lock table)
        $totalLockedEventArr = EventMarkingLock::where('event_marking_lock.batch_id', $batchId)
            ->where('event_marking_lock.center_id', 1);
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
        $totalEventPartArr = $totalEventPartArr->where('term_to_particular.center_id', 1)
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
        $rectList = $rectList->where('recruit_to_platoon.center_id', 1);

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
            ->where('particular_marking_lock.center_id', 1);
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

    public function unlockRequest(Request $request)
    {
        if (!empty($request->lock_id)) {
            $target = MutualAssessmentMarkingLock::find($request->lock_id);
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
}
