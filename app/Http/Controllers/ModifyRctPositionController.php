<?php

namespace App\Http\Controllers;

use App\Models\AbsentRecord;
use App\Models\BestInCulturalOrReligiousCompetition;
use App\Models\BestPlayerInCompetitionBonus;
use App\Models\BonusPenaltyConfiguration;
use App\Models\BonusPenaltyMks;
use App\Models\BonusPenaltyMksLock;
use App\Models\BranchToSubject;
use App\Models\CharacterWarning;
use App\Models\BatteryToSquad;
use App\Models\Event;
use App\Models\EventMarkingLock;
use App\Models\EventWtDistr;
use App\Models\ExtraDrill;
use App\Models\FirstInAnyTest;
use App\Models\Imprisonment;
use App\Models\InstructorParameterConfiguration;
use App\Models\InstructorParameters;
use App\Models\InstructorWtDistr;
use App\Models\Marking;
use App\Models\ModifyRctPosition;
use App\Models\ModifyRctPositionLock;
use App\Models\MutualAssessment;
use App\Models\MutualAssmtWtDistr;
use App\Models\ObservationMarking;
use App\Models\ObservationWtDistr;
use App\Models\OutdoorExerciseAndOthersBonus;
use App\Models\ParticipationInCompetition;
use App\Models\ParticularMarkingLock;
use App\Models\ParticularWtDistr;
use App\Models\Squad;
use App\Models\SquadToBatch;
use App\Models\Recruit;
use App\Models\Batch;
use App\Models\CharacterAssessment;
use App\Models\CharacterAssessmentMarking;
use App\Models\CharacterAssessmentMarkingLock;
use App\Models\ObservationMarkingLock;
use App\Models\RecruitToSquad;
use App\Models\RecruitToTrade;
use App\Models\Term;
use App\Models\TermToBatch;
use App\Models\TermToEvent;
use App\Models\TermToParticular;
use App\Models\TrainingYear;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ModifyRctPositionController extends Controller
{
    public function index(Request $request)
    {
        //get only active training year
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        $msg = '';
        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.OIC_DONATION_MKS');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }

        $batchInfo = Batch::where('training_year_id', $activeTrainingYearInfo->id)
            ->where('status', '1')->first();

        return view('modifyRctPosition.index')->with(compact('activeTrainingYearInfo', 'batchInfo'));
    }

    private function getSquad($batchId = null)
    {
        $squadList = SquadToBatch::join('squad', 'squad.id', '=', 'squad_to_batch.squad_id')
            ->where('squad_to_batch.batch_id', $batchId)
            ->where('squad.status', '1')
            ->pluck('squad.name', 'squad.id')->prepend(__('label.ALL_SQUAD'), '0')->toArray();
        return $squadList;
    }
    public function getBattery($batchId = null)
    {
        $batteryList = [];
        if ($batchId != null) {
            $batteryList = BatteryToSquad::join('battery', 'battery.id', 'battery_to_squad.battery_id')
                ->where('battery_to_squad.batch_id', $batchId)
                ->pluck('battery.name', 'battery.id')->prepend(__('label.ALL_BATTERY'), '0')->toArray();
        }
        return $batteryList;
    }
    public function getRecruit(Request $request)
    {
        // $termId = $request->term_id;

        $batchId = $request->batch_id;

        $termId = TermToBatch::join('term', 'term.id', 'term_to_batch.term_id')
                                        ->where('term_to_batch.batch_id', $batchId)
                                        ->pluck('term.id')->last();

        $html = $errorMsg = '';
        $recruitArr =  $totalMark = $squadList = [];

        $batteryList = $this->getBattery($request->batch_id);
        $squadLArr = $this->getSquad($request->batch_id);

        $squadList = Squad::pluck('name', 'id')->toArray();

        $eventList = Event::pluck('name', 'id')->toArray();

        $termArr = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
                                ->where('term_to_batch.batch_id', $request->batch_id)
                                ->select('term.name', 'term.id')->get();
        //get recruit data
        $recruitArr = RecruitToSquad::join('battery_to_squad', 'battery_to_squad.squad_id', 'recruit_to_squad.squad_id')
                                    ->join('recruit', 'recruit.id', '=', 'recruit_to_squad.recruit_id')
                                    // ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                                    ->where('recruit_to_squad.batch_id', $batchId)
                                    ->where('recruit_to_squad.term_id', $termId)

                                    ->when($request->battery_id, function ($collection, $batteryId) {
                                        $collection->where('battery_to_squad.battery_id', $batteryId);
                                    })
                                    ->when($request->squad_id, function ($collection, $squadId) {
                                        $collection->where('recruit_to_squad.squad_id', $squadId);
                                    })
                                    ->select('recruit.*', 'recruit_to_squad.squad_id')
                                    ->orderBy('recruit_to_squad.squad_id', 'asc')
                                    ->orderBy('recruit.army_no', 'asc')
                                    ->get();

   
                $particularData = ParticularWtDistr::where('particular_wt_distr.batch_id', $request->batch_id)
                                                    ->select(DB::raw('sum(particular_wt_distr.mark) as mark'), DB::raw('sum(particular_wt_distr.weight) as weight'), 'particular_wt_distr.event_id')
                                                    ->groupBy('particular_wt_distr.event_id')
                                                    ->get()->keyBy('event_id')->map(function ($item) {
                                                        return ['mark' => $item->mark, 'weight' => $item->weight];
                                                    });

                //get event and particular mark / wt
                $eventWtDistrData = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                                                ->where('event_wt_distr.batch_id', $request->batch_id)
                                                ->select('event.id', 'event_wt_distr.mark', 'event_wt_distr.weight')
                                                ->orderBy('order', 'asc')
                                                ->get()->keyBy('id')->map(function ($item, $eventId) use ($particularData) {
                                                    return ['mark' => $item->mark ?? $particularData[$eventId]['mark'], 'weight' => $item->weight];
                                                });



                $markArr = Marking::where('batch_id', $request->batch_id)
                                ->select('marking.recruit_id', 'marking.mark', 'marking.weight', 'marking.event_id')->get()->groupBy(['recruit_id', 'event_id'])
                                ->map(function ($item, $recruitId) {
                                    return $item->map(function ($eventInfo, $eventId) {
                                        return ['mark' => $eventInfo->sum('mark'), 'weight' => $eventInfo->sum('weight')];
                                    });
                                });


                $eventTotal = $markArr->map(function ($item, $recruitId) {
                    return ['total_mark' => $item->sum('mark'), 'total_weight' => $item->sum('weight')];
                });
                                        

    

        /*Start:Character Assessment Mark & weight Distr Data */
    
        $characterAssessmentWtDistrInfo = CharacterAssessment::join('character_assmt_wt_distr', 'character_assessment.id', 'character_assmt_wt_distr.character_assessment_id')
                                                            ->where('character_assmt_wt_distr.batch_id', $request->batch_id)
                                                            ->orderBy('character_assessment.order', 'asc')
                                                            ->select('character_assessment.id as id', 'character_assessment.name as name', 'character_assmt_wt_distr.mark as mark', 'character_assmt_wt_distr.weight as weight')
                                                            ->get()->keyBy('id');


        //Getting Character Assessment Marking Data
        $characterAssessmentData = CharacterAssessmentMarking::where('batch_id', $request->batch_id)
                                                                ->select('role_id', 'recruit_id', 'weight', 'mark')->get()->groupBy(['recruit_id', 'role_id'])->map(function ($item) {
                                                                    return $item->map(function ($value) {
                                                                        return $value->first();
                                                                    });
                                                                });

        $characterAssessmentTotal =     $characterAssessmentData->map(function ($item) {
                                        return ['total_mark' => $item->sum('mark'), 'total_weight' => $item->sum('weight')];
                                    });

  
        $characterAssessmentLockCount = CharacterAssessmentMarkingLock::where('batch_id', $request->batch_id)->count();

        /*End:Character Assessment  */

        //get observation mark and wt
        $observationWtDisArr = ObservationWtDistr::where('batch_id', $request->batch_id)
                                                    ->whereIn('observer_id', [1, 2, 3])
                                                    ->select('observer_id', 'weight', 'mark')
                                                    ->get()->keyBy('observer_id');
                                            
          

        // Fetch observation data for both observer 1 (RectOic), observer 2 (Si), observer 3 (Ci)
        $observationData = ObservationMarking::where('batch_id', $request->batch_id)
                                            ->whereIn('observer_id', [1, 2, 3])
                                            ->select('recruit_id', 'observer_id', 'weight', 'mark')
                                            ->get()->groupBy(['recruit_id','observer_id'])->map(function ($item) {
                                                return $item->map(function ($value) {
                                                    return $value->first();
                                                });
                                            });
                         
          
        $observationTotalDataArr =   $observationData->map(function ($item) {
                                                        return ['total_mark' => $item->sum('mark'), 'total_weight' => $item->sum('weight')];
                                                    });                                
                                         
    
        //total weight calculate for position
        $totalWeightArrForPosition = [];
        $totalWeightArrForPosition['total_weight'] = [];
        if (!empty($recruitArr)) {
            foreach ($recruitArr as $data) {
                $totalWeightArrForPosition['total_weight'][$data->id] = (isset($eventTotal[$data->id]['total_weight']) ? $eventTotal[$data->id]['total_weight'] : 0)
                    + (isset($characterAssessmentTotal[$data->id]['total_weight']) ? $characterAssessmentTotal[$data->id]['total_weight'] : 0)
                    + (isset($observationTotalDataArr[$data->id]['total_weight']) ? $observationTotalDataArr[$data->id]['total_weight'] : 0);
                  
            }
        }


        //get ci marking lock info for activation modifying recruit position

        $lockInfoCi = ObservationMarkingLock::where('batch_id',$request->batch_id)->where('observer_id',3)->first();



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



        $modifyPositionArr = ModifyRctPosition::where('batch_id', $request->batch_id)->pluck('actual_position', 'rect_id')->toArray();

        $modifyLockInfo = ModifyRctPositionLock::leftJoin('users', 'users.id', '=', 'rct_modify_position_lock.locked_by')
                                                ->join('rank', 'rank.id', '=', 'users.rank_id')
                                                ->where('rct_modify_position_lock.batch_id', $request->batch_id)->select('rct_modify_position_lock.*', 'users.full_name', 'users.official_name', 'rank.code as rank')
                                                ->first();

        if (!empty($batteryList)) {
            $viewBattery = view('modifyRctPosition.showBattery', compact('batteryList'))->render();
        }

        if (!empty($squadLArr)) {
            $viewSquad = view('modifyRctPosition.showSquad', compact('squadLArr'))->render();
        }


        $html = view('modifyRctPosition.showRecruit', compact(
            'recruitArr',
            'batteryList',
            'squadList',
            'eventList',
            'eventWtDistrData',
            'markArr',
            'eventTotal',
            'characterAssessmentWtDistrInfo',
            'characterAssessmentData',
            'characterAssessmentTotal',
            'observationWtDisArr',
            'observationData',
            'observationTotalDataArr',
            'request',
            'lockInfoCi',
            'positionArr',
            'modifyPositionArr',
            'modifyLockInfo',


        ))->render();
        return response()->json(['html' => $html, 'viewBattery' => $viewBattery, 'viewSquad' => $viewSquad, 'errorMsg' => $errorMsg]);
    }

    public function forwrdedStatus(Request $request)
    {
        $finalArr = $this->getForwrdedStatus($request->batch_id, $request->term_id, $request->squad_id);
        $html = view('comdtObservationMks.showForwrdStatus', compact('finalArr'))->render();
        return response()->json(['html' => $html]);
    }


    private function getForwrdedStatus($batchId = null, $termId = null, $squadId = null)
    {

        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        $batchInfo = Batch::find($batchId);
        $termInfo = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where([
                ['term_to_batch.term_id', $termId],
                ['term_to_batch.batch_id', $batchId],
                ['term_to_batch.center_id', 1]
            ])->first();

        // start get all assigned branch

        $branchArr = BranchToSubject::join('branch', 'branch.id', 'branch_to_subject.branch_id')
            ->where('branch_to_subject.batch_id', $batchId)
            ->select('branch.name', 'branch.id')
            ->orderBy('branch.id')->get();

        //start get total branch wise event (term_to_event table,branch_to_subject table)
        $totalEvent = TermToEvent::join('event', 'event.id', 'term_to_event.event_id')
            ->join('event_wt_distr', 'event_wt_distr.event_id', 'event.id')
            ->join('branch_to_subject', 'branch_to_subject.subject_id', 'event_wt_distr.subject_id')
            ->where('term_to_event.batch_id', $batchId);

        if (!empty($termId)) {
            $totalEvent = $totalEvent->where('term_to_event.term_id', $termId);
        }

        //Grouping by branch id and count event id
        $totalEvent = $totalEvent->where('term_to_event.center_id', 1)
            ->select('branch_to_subject.branch_id', DB::raw('count(DISTINCT term_to_event.event_id) as total_event'))
            ->groupBy('branch_to_subject.branch_id')->get();

        $totalCellWiseEventArr = [];

        //making branch wise total event array
        foreach ($totalEvent as $value) {
            $totalCellWiseEventArr[$value->branch_id] = $value->total_event;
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
                'event_marking_lock.branch_id'
            )
            ->groupBy('event_marking_lock.branch_id')
            ->get();
        $lockedEventArr = [];
        if (!empty($totalLockedEventArr)) {
            foreach ($totalLockedEventArr as $item) {
                $lockedEventArr[$item->branch_id] = $item->total_locked_event;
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

        $rectList = RecruitToSquad::where('recruit_to_squad.batch_id', $batchId)
            ->join("recruit_to_trade", function ($join) {
                $join->on("recruit_to_trade.batch_id", "=", "recruit_to_squad.batch_id")
                    ->on("recruit_to_trade.center_id", "=", "recruit_to_squad.center_id")
                    ->on("recruit_to_trade.recruit_id", "=", "recruit_to_squad.recruit_id");
            })
            ->join("particular_wt_distr", function ($join) {
                $join->on("particular_wt_distr.batch_id", "=", "recruit_to_trade.batch_id")
                    ->on("particular_wt_distr.center_id", "=", "recruit_to_trade.center_id")
                    ->on("particular_wt_distr.trade_id", "=", "recruit_to_trade.trade_id");
            });
        if (!empty($termId)) {
            $rectList = $rectList->where('recruit_to_squad.term_id', $termId);
        }
        // if (!empty($squadId)) {
        //     $rectList = $rectList->where('recruit_to_squad.squad_id', $squadId);
        // }
        $rectList = $rectList->where('recruit_to_squad.center_id', 1);

        $rectList = $rectList->get(['particular_wt_distr.particular_id', 'recruit_to_squad.squad_id']);

        $recData = [];
        foreach ($rectList as $rect) {
            $recData[$rect->squad_id][$rect->particular_id] = $rect->particular_id;
        }

        $totalTradeParticularArr = [];
        if (!empty($eventInfo)) {
            foreach ($recData as $pId => $rec) {
                $totalTradeParticularArr[$pId][$eventInfo->id] = count($rec);
            }
        }

        //get number of locked particular
        $totalLockedParticular = ParticularMarkingLock::where('particular_marking_lock.batch_id', $batchId)
            ->where('particular_marking_lock.center_id', 1);
        if (!empty($termId)) {
            $totalLockedParticular = $totalLockedParticular->where('particular_marking_lock.term_id', $termId);
        }
        // if (!empty($squadId)) {
        //     $totalLockedParticular = $totalLockedParticular->where('particular_marking_lock.squad_id', $squadId);
        // }
        $totalLockedParticular = $totalLockedParticular->where('particular_marking_lock.status', '1')
            ->select(
                DB::raw('count(particular_marking_lock.id) as total_locked_particular'),
                'particular_marking_lock.branch_id',
                'particular_marking_lock.event_id'
            )
            ->groupBy('particular_marking_lock.branch_id')
            ->groupBy('particular_marking_lock.event_id')
            ->get();

        $lockedPartList = $branchWiseArr = $lockPartEventArr = [];
        foreach ($totalLockedParticular as $item) {
            $branchWiseArr[$item->branch_id][$item->event_id] = $item->total_locked_particular;
        }

        foreach ($branchWiseArr as $branchId => $data) {
            $i = 1;
            foreach ($data as $eventId => $item) {
                if (!empty($totalEventPartArr[$eventId])) {
                    if ($totalEventPartArr[$eventId] == $item) {
                        $lockPartEventArr[$branchId] = $i++;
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
        if (!empty($branchArr)) {
            foreach ($branchArr as $branch) {
                $targetArr[$branch->id]['branch'] = $branch->name;
                $targetArr[$branch->id]['total_event'] = !empty($totalCellWiseEventArr[$branch->id]) ? $totalCellWiseEventArr[$branch->id] : 0;
                $targetArr[$branch->id]['forwarded_event'] = isset($totalLockedEventList[$branch->id]) ? $totalLockedEventList[$branch->id] : 0;
                $targetArr[$branch->id]['pending_event'] = $targetArr[$branch->id]['total_event'] - $targetArr[$branch->id]['forwarded_event'];

                //get total squad pending status
                $pending = !empty($pending) ? $pending : 0;
                $pending += $targetArr[$branch->id]['pending_event'];
            }
        }

        $finalArr = [];
        return $finalArr = [
            'targetArr' => $targetArr,
            'pending' => $pending,
            'activeTrainingYearInfo' => $activeTrainingYearInfo,
            'batchInfo' => $batchInfo,
            'termInfo' => $termInfo
        ];
    }

    public function save(Request $request)
    {
        $recruitArr = $request->recruit_number;
        $systemPositionArr = $request->rct_system_position ?? [];
        $ActualPositionArr = $request->rct_position ?? [];
       

        if (isset($request->submit_to_ci)) {
            $rules = $messages = [];
            foreach ($recruitArr as $recruitId=>$recruitNumber) {
                if (empty($ActualPositionArr[$recruitId])) {
                    $rules['rct_position.' . $recruitId] = 'required|numeric|not_in:0';
                    $messages['rct_position.' . $recruitId . '.required'] = 'Recruit No ' . $recruitArr[$recruitId] . ' ' . __("label.RCT_POSITION_NOT_PUT");
                    $messages['rct_position.' . $recruitId . '.numeric'] = 'Recruit No ' . $recruitArr[$recruitId] . ' must be numeric.';
                    $messages['rct_position.' . $recruitId . '.not_in'] = 'Recruit No ' . $recruitArr[$recruitId] . ' can not be zero.';
                }
            }
            $validator = Validator::make($request->all(), $rules, $messages);

            // Check for duplicate positions manually and add a custom validation failure
            $validator->after(function ($validator) use ($ActualPositionArr, $recruitArr) {
                $positionCounts = array_count_values(array_filter($ActualPositionArr));
                $duplicates = array_filter($positionCounts, function ($count) {
                    return $count > 1;
                });


                if (!empty($duplicates)) {
                    $duplicateDetails = [];
                    foreach ($duplicates as $position => $count) {
                        $recruitsWithDuplicate = array_keys($ActualPositionArr, $position);
                        $recruitNumbers = array_map(function ($recruitId) use ($recruitArr) {
                            return $recruitArr[$recruitId];
                        }, $recruitsWithDuplicate);

                        $duplicateDetails[] = "Position $position is duplicated for Recruit Numbers: " . implode(' , ', $recruitNumbers);
                    }
                    $validator->errors()->add('rct_position', implode('<br> * ', $duplicateDetails));
                }
            });

            if ($validator->fails()) {
                return response()->json(['success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()], 400);
            }
        }


        // DB::beginTransaction();
        try {
            if (!empty($recruitArr)) {
                foreach ($recruitArr as $recruitId=>$recruitNumber) {

                    ModifyRctPosition::updateOrInsert(
                        ['batch_id' => $request->batch_id, 'rect_id' => $recruitId],
                        ['actual_position' => $ActualPositionArr[$recruitId], 'system_position' => $systemPositionArr[$recruitId], 'updated_at' => now(), 'updated_by' => Auth::user()->id]
                    );
                }
            }

            if (isset($request->submit_to_ci)) {
                $RctPositionLock = new ModifyRctPositionLock;
                $RctPositionLock->batch_id = $request->batch_id;
                $RctPositionLock->status = '1';
                $RctPositionLock->locked_at = now();
                $RctPositionLock->locked_by = Auth::user()->id;
                $RctPositionLock->save();
                return Response::json(['success' => true, 'message' => __('label.RCT_POSITION_HAS_BEEN_LOCKED')], 200);
            } elseif ($request->save_as_draft == 1) {
                return Response::json(['success' => true, 'message' => __('label.RCT_POSITION_DRAFT_SUCCESSFULLY')], 200);
            } else {
                return Response::json(array('success' => false, 'message' => __('label.RCT_POSITION_NOT_PUT')), 401);
            }
            // DB::commit();
        } catch (\Exception $e) {
            // DB::rollback();
            // show internal error for getMessage();
            print_r($e->getMessage());
            echo '<pre>';
            exit;

            return Response::json(array('success' => false, 'message' => __('label_.SOMETHING_WENT_WRONG')), 401);
        }
        // If we reach here, then
        // data is valid and working.
        // Commit the queries!
        // DB::commit();
        // });
    }


    public function unlockRequest(Request $request)
    {
        if (!empty($request->lock_id)) {
            $target = ModifyRctPositionLock::find($request->lock_id);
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
            return Response::json(['success' => true, 'message' => __('label.UNLOCK_REQUEST_HAS_BEEN_SENT_TO_ACTING_AUTHORITY')], 200);
        }
    }

  
}
