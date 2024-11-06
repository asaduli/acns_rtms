<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Battery;
use App\Models\BatteryToSquad;
use App\Models\BranchToSubject;
use App\Models\CharacterAssessment;
use App\Models\CharacterAssessmentMarking;
use App\Models\CharacterAssessmentMarkingLock;
use App\Models\Event;
use App\Models\EventMarkingLock;
use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\ObservationMarking;
use App\Models\ObservationMarkingLock;
use App\Models\ObservationWtDistr;
use App\Models\ParticularMarkingLock;
use App\Models\ParticularWtDistr;
use App\Models\Recruit;
use App\Models\RecruitToSquad;
use App\Models\RecruitToTrade;
use App\Models\Squad;
use App\Models\SquadToBatch;
use App\Models\TermToBatch;
use App\Models\TermToEvent;
use App\Models\TermToParticular;
use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;

class ObservationMksRectOicController extends Controller
{

    public function index(Request $request)
    {
        //get only active training year
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        $batchList = $squadList = [];
        $msg = '';
        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.OBSERVATION_MARKS');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }

        $batchInfo = Batch::where('training_year_id', $activeTrainingYearInfo->id)
            ->where('status', '1')->first();
        if (!empty($batchInfo)) {
            //get batteryList
            $batteryList = $this->getBattery($batchInfo->id);
            //get fixed batch wise squad list
            $squadList = $this->getSquad($batchInfo->id);
            $termInfo = TermToBatch::join('term', 'term.id', 'term_to_batch.term_id')
                ->where('term_to_batch.batch_id', $batchInfo->id)
                ->where('term_to_batch.active', '1')
                ->select('term.name', 'term.id')->first();
        } else {
            $msg = __('label.NO_RECRUIT_BATCH_FOUND');
        }
        return view('observationMksRectOic.index')->with(compact('activeTrainingYearInfo', 'batchInfo', 'termInfo', 'batchList', 'msg', 'squadList', 'batteryList'));
    }
    public function getBattery($batchId = null)
    {
        $batteryList = [];

        if ($batchId != null) {
            $batteryList = ['0' => __('label.ALL_BATTERY')] + BatteryToSquad::join('battery', 'battery.id', 'battery_to_squad.battery_id')
                ->where('battery_to_squad.batch_id', $batchId)
                ->pluck('battery.name', 'battery.id')->toArray();
        }
        return $batteryList;
    }

    private function getSquad($batchId = null, $batteryId = null)
    {
        $squadList = [];
        if ($batchId != null) {
            $squadList = ['0' => __('label.ALL_SQUAD')] +
                SquadToBatch::join('squad', 'squad.id', 'squad_to_batch.squad_id')
                ->join('battery_to_squad', function ($join) use ($batchId) {
                    $join->on('battery_to_squad.squad_id', 'squad.id')->where('battery_to_squad.batch_id', $batchId);
                })
                ->where('squad_to_batch.batch_id', $batchId)
                ->when($batteryId, function ($query, $batteryId) {
                    return $query->where('battery_to_squad.battery_id', $batteryId);
                })
                ->pluck('squad.name', 'squad.id')->toArray();
        }

        return $squadList;
    }

    public function getRecruit(Request $request)
    {
        $batchId = $request->batch_id;

        //last term
        $termId = TermToBatch::join('term', 'term.id', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $batchId)
            ->pluck('term.id')->last();

        $html = $errorMsg = $viewSquad = '';
        $recruitArr = $termArr = $totalMark = $squadList = [];

        //get Squad View
        $squadList = $this->getSquad($request->batch_id, $request->battery_id ?? null);
        $viewSquad = view('observationMksRectOic.showSquad', compact('squadList'))->render();

        $squadCountList = RecruitToSquad::join('squad', 'recruit_to_squad.squad_id', 'squad.id')
            ->where('recruit_to_squad.batch_id', $batchId)
            ->where('squad.status', '1')
            ->distinct()->get('squad.id')->toArray();

        $squadList = Squad::pluck('name', 'id')->toArray();

        $batteryList = Battery::pluck('name', 'id')->toArray();

        $eventList = Event::pluck('name', 'id')->toArray();

        // $tradeList = RecruitToTrade::join('trade', 'trade.id', 'recruit_to_trade.trade_id')
        //     ->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();
        
        $dropRct = Recruit::join('drop_logs', function ($join) {
            $join->on('drop_logs.recruit_id', 'recruit.id');
        })
        ->where('recruit.batch_id', $request->batch_id)
        ->where('drop_logs.status', 1)
        ->pluck('recruit.id')
        ->toArray();


        //get recruit data
        $recruitArr = RecruitToSquad::join('battery_to_squad', 'battery_to_squad.squad_id', 'recruit_to_squad.squad_id')
                                    ->join('recruit', 'recruit.id','recruit_to_squad.recruit_id')
                                    // ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                                    ->leftJoin('drop_logs', function($join) {
                                        $join->on('drop_logs.recruit_id', 'recruit.id');
                                    })
                                    ->where('recruit_to_squad.batch_id', $batchId)
                                    ->where('recruit_to_squad.term_id', $termId)
                                    ->distinct('recruit_to_squad.recruit_id')
                                    ->when($request->battery_id, function ($collection, $batteryId) {
                                        $collection->where('battery_to_squad.battery_id', $batteryId);
                                    })
                                    ->when($request->squad_id, function ($collection, $squadId) {
                                        $collection->where('recruit_to_squad.squad_id', $squadId);
                                    })
                                    ->where(function($query) {
                                        $query->whereNull('drop_logs.status') // Include only those without drop_logs
                                              ->orWhere('drop_logs.status', '!=', 2); // Exclude drop_logs with status = 2
                                    })
                                    // ->select('recruit.*', 'arms_service.code as arms_service', 'recruit_to_squad.squad_id')
                                    ->select('recruit.*','recruit_to_squad.squad_id')
                                    ->orderBy('recruit_to_squad.squad_id', 'asc')
                                    ->orderBy('recruit.recruit_no', 'asc')
                                    ->get();

        //get event and particular mark / wt
        $eventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
            ->join('term_to_event', 'term_to_event.event_id', 'event.id')
            ->where('term_to_event.batch_id', $batchId)
            ->where('event_wt_distr.batch_id', $batchId)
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

        //details event
        $particularArr = ParticularWtDistr::join('term_to_particular', 'term_to_particular.particular_id', 'particular_wt_distr.particular_id')
            ->where('term_to_particular.batch_id', $batchId)
            ->where('particular_wt_distr.batch_id', $batchId)
            // ->where('term_to_particular.term_id',$termId)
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
        $markArr = Marking::where('batch_id', $batchId)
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
        $pendingStatusArr = [];
        // $pendingStatusArr = $this->getForwrdedStatus($batchId, $request->term_id, $request->squad_id);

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
        $characMarkWtRangeRowCount = 0;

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
                $characMarkWtRangeRowCount++;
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

        $characterAssessmentLockCount = CharacterAssessmentMarkingLock::where('batch_id', $request->batch_id)->count();

        // dd($characterAssessmentList, $characterAssessmentWeightMarkRange, $characterAssessmentTotalMarkRange, $characterAssessmentTotalWeightRange, $characMarkWtRangeRowCount, $characterAssessmentLockCount);
        // dd($characterAssessmentDataArr, $recruitTotalCharacMark, $recruitTotalCharacWeight);

        /*End:Character Assessment  */

        //get observation mark and wt
        $observationWtDisInfo = ObservationWtDistr::where('batch_id', $batchId)->where('observer_id', 1)->first();

        $observationData = ObservationMarking::where('batch_id', $request->batch_id)
            ->where('observer_id', 1)
            ->select('recruit_id', 'weight', 'mark')->get();

        $obsnDataArr = [];

        if (!empty($observationData)) {
            foreach ($observationData as $item) {
                $obsnDataArr['mark'][$item->recruit_id] = isset($item->mark) ? $item->mark : null;
                $obsnDataArr['weight'][$item->recruit_id] = isset($item->weight) ? $item->weight : null;
            }
        }

        //total weight calculate for position
        $totalWeightArrForPosition = [];
        $totalWeightArrForPosition['total_weight'] = [];
        if (!empty($recruitArr)) {
            foreach ($recruitArr as $data) {
                $totalWeightArrForPosition['total_weight'][$data->id] = (isset($totalMark[$data->id]['event_total_weight']) ? $totalMark[$data->id]['event_total_weight'] : 0)
                    + (isset($recruitTotalCharacWeight[$data->id]) ? $recruitTotalCharacWeight[$data->id] : 0)
                    + (isset($obsnDataArr['weight'][$data->id]) ? $obsnDataArr['weight'][$data->id] : 0);
            }
        }

        //position calculation
        // Step 1: Sort the array by marks in descending order
        arsort($totalWeightArrForPosition['total_weight']);

        // Step 2: Assign positions
        $positionArr = [];
        $current_position = 1;
        $previous_mark = null;

        foreach ($totalWeightArrForPosition['total_weight'] as $id => $mark) {
            if ($mark !== $previous_mark) {
                $positionArr[$id] = $current_position;
            } else {
                // Same mark as the previous one, so same position
                $positionArr[$id] = $positionArr[$previous_id];
            }
            $previous_mark = $mark;
            $previous_id = $id;
            $current_position++;
        }

        //get lock info
        $lockInfo = ObservationMarkingLock::join('users', 'observation_marking_lock.locked_by', 'users.id')
            ->join('rank', 'users.rank_id', 'rank.id')
            ->where('observation_marking_lock.batch_id', $batchId)->where('observation_marking_lock.observer_id', 1)
            ->select(
                'users.full_name as full_name',
                'users.official_name as official_name',
                'rank.name as rank',
                'observation_marking_lock.id as id',
                'observation_marking_lock.status as status',
                'observation_marking_lock.locked_at as locked_at'
            )->first();

        //check next stage obsn marking lock info ('observer_id' = 2 SI)
        $lockInfoForNext = ObservationMarkingLock::where('batch_id', $batchId)->where('observer_id', 2)->first();

        $html = view('observationMksRectOic.showRecruit', compact(
            'recruitArr',
            'eventMksWtArr',
            'squadList',
            // 'tradeList',
            'eventList',
            'headerMksWtTotalArr',
            'markData',
            'totalMark',
            'request',
            'observationWtDisInfo',
            'pendingStatusArr',
            'lockInfo',
            'lockInfoForNext',
            'characterAssessmentList',
            'characterAssessmentWeightMarkRange',
            'characterAssessmentTotalMarkRange',
            'characterAssessmentTotalWeightRange',
            'characterAssessmentDataArr',
            'recruitTotalCharacMark',
            'recruitTotalCharacWeight',
            'characMarkWtRangeRowCount',
            'characterAssessmentLockCount',
            'positionArr',
            'termArr',
            'obsnDataArr',
            'dropRct',
        ))->render();
        return response()->json(['html' => $html, 'squad_view' => $viewSquad, 'errorMsg' => $errorMsg]);
    }

    public function save(Request $request)
    {
        // dd($request->all());
        $recruitNoArr = $request->recruit_number;
        $obsnMksArr = $request->obs_mks;
        $obsnWtArr = $request->obs_wt;

        //get observation mark and wt dist data
        $observationWtDisInfo = ObservationWtDistr::where('batch_id', $request->batch_id)->where('observer_id', 1)->first();

        if (empty($observationWtDisInfo)) {
            return Response::json(['success' => false, 'heading' => 'Validation Error', 'message' => __("label.MARK_AND_WEIGHT_DIST_NOT_SET")], 401);
        }

        // Validation when Observation Mark is submitted and locked
        $rules = $messages = [];
        foreach ($recruitNoArr as $recruitId => $recruitNumber) {

            //weight validation
            if (isset($request->lock_and_forward)) {
                $rules['obs_wt.' . $recruitId] = 'required|numeric|lt:' . $observationWtDisInfo->weight;
                $messages['obs_wt.' . $recruitId . '.required'] = 'Recruit No ' . $recruitNoArr[$recruitId] . ' ' . __("label.WT_NOT_PUT");
                $messages['obs_wt.' . $recruitId . '.lt'] = 'Recruit No ' . $recruitNoArr[$recruitId] . ' ' . __("label.WT_MUST_BE_LESS_THAN") . $observationWtDisInfo->weight;
            }
            if ($request->save_as_draft == 1) {
                if (!empty($obsnWtArr[$recruitId])) {
                    $rules['obs_wt.' . $recruitId] = 'lt:' . $observationWtDisInfo->weight;
                    $messages['obs_wt.' . $recruitId . '.lt'] = 'Recruit No ' . $recruitNoArr[$recruitId] . ' ' . __("label.WT_MUST_BE_LESS_THAN") . $observationWtDisInfo->weight;
                }
            }

            //marks validation
            if (isset($request->lock_and_forward)) {
                $rules['obs_mks.' . $recruitId] = 'required|numeric|lt:' . $observationWtDisInfo->mark;
                $messages['obs_mks.' . $recruitId . '.required'] = 'Recruit No ' . $recruitNoArr[$recruitId] . ' ' . __("label.MKS_NOT_PUT");
                $messages['obs_mks.' . $recruitId . '.lt'] = 'Recruit No ' . $recruitNoArr[$recruitId] . ' ' . __("label.MKS_MUST_BE_LESS_THAN") . $observationWtDisInfo->mark;
            }
            if ($request->save_as_draft == 1) {
                if (!empty($obsnMksArr[$recruitId])) {
                    $rules['obs_mks.' . $recruitId] = 'lt:' . $observationWtDisInfo->mark;
                    $messages['obs_mks.' . $recruitId . '.lt'] = 'Recruit No ' . $recruitNoArr[$recruitId] . ' ' . __("label.MKS_MUST_BE_LESS_THAN") . $observationWtDisInfo->mark;
                }
            }
        }

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return Response::json(['success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()], 400);
        }

        try {
            DB::beginTransaction();
            $insertedOrUpdated = false;

            // Observation mark and weight save here
            if (!empty($obsnWtArr)) {
                foreach ($obsnWtArr as $recruitId => $value) {
                    $data = [
                        'batch_id' => $request->batch_id,
                        'recruit_id' => $recruitId,
                        'observer_id' => 1, // for RectOIC
                        'mark' => isset($obsnMksArr[$recruitId]) ? $obsnMksArr[$recruitId] : null,
                        'weight' => isset($obsnWtArr[$recruitId]) ? $obsnWtArr[$recruitId] : null,
                        'updated_at' => now(),
                        'updated_by' => Auth::user()->id,
                    ];

                    // Use updateOrCreate to either update or insert the data
                    $observationMarking = ObservationMarking::updateOrCreate(
                        [
                            'batch_id' => $request->batch_id,
                            'recruit_id' => $recruitId,
                            'observer_id' => 1, // for RectOIC
                        ],
                        $data
                    );

                    // If an insertion or update occurred, mark the flag
                    $insertedOrUpdated = $insertedOrUpdated || $observationMarking->wasRecentlyCreated || $observationMarking->wasChanged();
                }
            }

            // Observation marking lock data save here
            if ($insertedOrUpdated) {
                if (isset($request->lock_and_forward)) {
                    $attributes = [
                        'batch_id' => $request->batch_id,
                        'observer_id' => 1,
                    ];

                    $values = [
                        'status' => '1',
                        'locked_at' => now(),
                        'locked_by' => Auth::user()->id,
                    ];

                    ObservationMarkingLock::updateOrCreate($attributes, $values);

                    DB::commit();
                    return Response::json(['success' => true, 'message' => __('label.OBSERVATION_MARK_HAS_BEEN_LOCKED')], 200);
                } elseif ($request->save_as_draft == 1) {
                    DB::commit();
                    return Response::json(['save_as_draft' => '1', 'success' => true], 200);
                }
            } else {
                DB::rollBack();
                return Response::json(['success' => false, 'message' => __('label.MKS_NOT_PUT')], 401);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return Response::json(['success' => false, 'message' => $e->getMessage()], 401);
        }
    }

    public function unlockRequest(Request $request)
    {
        if (!empty($request->lock_id)) {
            $target = ObservationMarkingLock::find($request->lock_id);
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
            return Response::json(['success' => true, 'message' => __('label.UNLOCK_REQUEST_HAS_BEEN_SENT_TO_SI_OR_CI')], 200);
        }
    }

    public function forwardedStatus(Request $request)
    {
        $qpArr = $request->all();
        $batchName = Batch::where('id', $request->batch_id)->pluck('name', 'id')->first();
        $batteryName = Battery::where('id', $request->battery_id)->pluck('name', 'id')->first();
        $squadName = Squad::where('id', $request->squad_id)->pluck('name', 'id')->first();

        $targetArr = CharacterAssessment::where('status', 1)
            ->select('character_assessment.*')
            ->get()
            ->toArray();

        $charAssessmentMksArr = CharacterAssessmentMarkingLock::pluck('role_id');
        $forwardedCharAssessment = CharacterAssessment::pluck('id')->intersect($charAssessmentMksArr);

        $html = view('observationMksRectOic.showForwardedStatus', compact('forwardedCharAssessment', 'batchName', 'batteryName', 'squadName', 'qpArr', 'targetArr'))->render();
        return response()->json(['html' => $html]);
    }
    // private function getForwrdedStatus($batchId = null, $termId = null, $squadId = null)
    // {

    //     $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
    //     $batchInfo = Batch::find($batchId);
    //     $termInfo = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
    //         ->where('term_to_batch.term_id', $termId)
    //         ->where('term_to_batch.batch_id', $batchId)->first();

    //     // start get all assigned branch

    //     $branchArr = BranchToSubject::join('branch', 'branch.id', 'branch_to_subject.branch_id')
    //         ->where('branch_to_subject.batch_id', $batchId)
    //         ->select('branch.name', 'branch.id')
    //         ->orderBy('branch.id')->get();

    //     //start get total branch wise event (term_to_event table,branch_to_subject table)
    //     $totalEvent = TermToEvent::join('event', 'event.id', 'term_to_event.event_id')
    //         ->join('event_wt_distr', 'event_wt_distr.event_id', 'event.id')
    //         ->join('branch_to_subject', 'branch_to_subject.subject_id', 'event_wt_distr.subject_id')
    //         ->where('term_to_event.batch_id', $batchId);

    //     if (!empty($termId)) {
    //         $totalEvent = $totalEvent->where('term_to_event.term_id', $termId);
    //     }

    //     //Grouping by branch id and count event id
    //     $totalEvent = $totalEvent->select('branch_to_subject.branch_id', DB::raw('count(DISTINCT term_to_event.event_id) as total_event'))
    //         ->groupBy('branch_to_subject.branch_id')->get();

    //     $totalCellWiseEventArr = [];

    //     //making branch wise total event array
    //     foreach ($totalEvent as $value) {
    //         $totalCellWiseEventArr[$value->branch_id] = $value->total_event;
    //     }

    //     //get locked event data (event_marking_lock table)
    //     $totalLockedEventArr = EventMarkingLock::where('event_marking_lock.batch_id', $batchId);
    //     if (!empty($termId)) {
    //         $totalLockedEventArr = $totalLockedEventArr->where('event_marking_lock.term_id', $termId);
    //     }

    //     $totalLockedEventArr = $totalLockedEventArr->where('event_marking_lock.status', '1')
    //         ->select(
    //             DB::raw('count(event_marking_lock.id) as total_locked_event'),
    //             'event_marking_lock.branch_id'
    //         )
    //         ->groupBy('event_marking_lock.branch_id')
    //         ->get();
    //     $lockedEventArr = [];
    //     if (!empty($totalLockedEventArr)) {
    //         foreach ($totalLockedEventArr as $item) {
    //             $lockedEventArr[$item->branch_id] = $item->total_locked_event;
    //         }
    //     }

    //     // number of particular
    //     $totalEventPartArr = TermToParticular::join('event', 'event.id', 'term_to_particular.event_id')
    //         ->where('term_to_particular.batch_id', $batchId)
    //         ->where('event.trade', '0');
    //     if (!empty($termId)) {
    //         $totalEventPartArr = $totalEventPartArr->where('term_to_particular.term_id', $termId);
    //     }
    //     $totalEventPartArr = $totalEventPartArr->select(DB::raw('count(term_to_particular.id) as total_particular'), 'term_to_particular.event_id as event_id')
    //         ->groupBy('term_to_particular.event_id')
    //         ->pluck('total_particular', 'event_id')->toArray();

    //     $eventInfo = Event::where('event.trade', '1')->first();

    //     $rectList = RecruitToSquad::where('recruit_to_squad.batch_id', $batchId)
    //         ->join("recruit_to_trade", function ($join) {
    //             $join->on("recruit_to_trade.batch_id", "=", "recruit_to_squad.batch_id")
    //                 ->on("recruit_to_trade.center_id", "=", "recruit_to_squad.center_id")
    //                 ->on("recruit_to_trade.recruit_id", "=", "recruit_to_squad.recruit_id");
    //         })
    //         ->join("particular_wt_distr", function ($join) {
    //             $join->on("particular_wt_distr.batch_id", "=", "recruit_to_trade.batch_id")
    //                 ->on("particular_wt_distr.center_id", "=", "recruit_to_trade.center_id")
    //                 ->on("particular_wt_distr.trade_id", "=", "recruit_to_trade.trade_id");
    //         });
    //     if (!empty($termId)) {
    //         $rectList = $rectList->where('recruit_to_squad.term_id', $termId);
    //     }
    //     // if (!empty($squadId)) {
    //     //     $rectList = $rectList->where('recruit_to_squad.squad_id', $squadId);
    //     // }

    //     $rectList = $rectList->get(['particular_wt_distr.particular_id', 'recruit_to_squad.squad_id']);

    //     $recData = [];
    //     foreach ($rectList as $rect) {
    //         $recData[$rect->squad_id][$rect->particular_id] = $rect->particular_id;
    //     }

    //     $totalTradeParticularArr = [];
    //     if (!empty($eventInfo)) {
    //         foreach ($recData as $pId => $rec) {
    //             $totalTradeParticularArr[$pId][$eventInfo->id] = count($rec);
    //         }
    //     }
    //     $totalParticularArr = [];

    //     // foreach ($totalTradeParticularArr as $plId => $totalTradeParticular) {
    //     //     $totalParticularArr[$plId] = $totalEventPartArr + $totalTradeParticular;
    //     // }

    //     //get number of locked particular
    //     $totalLockedParticular = ParticularMarkingLock::where('particular_marking_lock.batch_id', $batchId);
    //     if (!empty($termId)) {
    //         $totalLockedParticular = $totalLockedParticular->where('particular_marking_lock.term_id', $termId);
    //     }
    //     // if (!empty($squadId)) {
    //     //     $totalLockedParticular = $totalLockedParticular->where('particular_marking_lock.squad_id', $squadId);
    //     // }
    //     $totalLockedParticular = $totalLockedParticular->where('particular_marking_lock.status', '1')
    //         ->select(
    //             DB::raw('count(particular_marking_lock.id) as total_locked_particular'),
    //             'particular_marking_lock.branch_id',
    //             'particular_marking_lock.event_id'
    //         )
    //         ->groupBy('particular_marking_lock.branch_id')
    //         ->groupBy('particular_marking_lock.event_id')
    //         ->get();

    //     $lockedPartList = $branchWiseArr = $lockPartEventArr = [];
    //     foreach ($totalLockedParticular as $item) {
    //         $branchWiseArr[$item->branch_id][$item->event_id] = $item->total_locked_particular;
    //     }

    //     foreach ($branchWiseArr as $branchId => $data) {
    //         $i = 1;
    //         foreach ($data as $eventId => $item) {
    //             if (!empty($totalEventPartArr[$eventId])) {
    //                 if ($totalEventPartArr[$eventId] == $item) {
    //                     $lockPartEventArr[$branchId] = $i++;
    //                 }
    //             }
    //         }
    //     }

    //     //join two array

    //     $myArray = [$lockedEventArr, $lockPartEventArr];

    //     $totalLockedEventList = [];
    //     foreach ($myArray as $k => $subArray) {
    //         foreach ($subArray as $id => $value) {
    //             $totalLockedEventList[$id] = !empty($totalLockedEventList[$id]) ? $totalLockedEventList[$id] : 0;
    //             $totalLockedEventList[$id] += $value;
    //         }
    //     }

    //     //make final array
    //     $targetArr = [];
    //     $pending = '';
    //     if (!empty($branchArr)) {
    //         foreach ($branchArr as $branch) {
    //             $targetArr[$branch->id]['branch'] = $branch->name;
    //             $targetArr[$branch->id]['total_event'] = !empty($totalCellWiseEventArr[$branch->id]) ? $totalCellWiseEventArr[$branch->id] : 0;
    //             $targetArr[$branch->id]['forwarded_event'] = isset($totalLockedEventList[$branch->id]) ? $totalLockedEventList[$branch->id] : 0;
    //             $targetArr[$branch->id]['pending_event'] = $targetArr[$branch->id]['total_event'] - $targetArr[$branch->id]['forwarded_event'];

    //             //get total squad pending status
    //             $pending = !empty($pending) ? $pending : 0;
    //             $pending += $targetArr[$branch->id]['pending_event'];
    //         }
    //     }

    //     $finalArr = [];
    //     return $finalArr = [
    //         'targetArr' => $targetArr,
    //         'pending' => $pending,
    //         'activeTrainingYearInfo' => $activeTrainingYearInfo,
    //         'batchInfo' => $batchInfo,
    //         'termInfo' => $termInfo,
    //     ];
    // }
}
