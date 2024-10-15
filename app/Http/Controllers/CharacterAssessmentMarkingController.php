<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\BatteryToSquad;
use App\Models\BranchToBatch;
use App\Models\BranchToSubject;
use App\Models\CharacterAssessment;
use App\Models\CharacterAssessmentMarking;
use App\Models\CharacterAssessmentMarkingLock;
use App\Models\CharacterAssmtWtDistr;
use App\Models\Event;
use App\Models\EventMarkingLock;
use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\ObservationMarkingLock;
use App\Models\ObservationWtDistr;
use App\Models\ParticularMarkingLock;
use App\Models\ParticularWtDistr;
use App\Models\Recruit;
use App\Models\RecruitToSquad;
use App\Models\Squad;
use App\Models\SquadToBatch;
use App\Models\TermToBatch;
use App\Models\TermToEvent;
use App\Models\TermToParticular;
use App\Models\TrainingYear;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToArray;

class CharacterAssessmentMarkingController extends Controller
{
    //

    public function index()
    {
        //get only active training year
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.CHARACTER_ASSESSMENT');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }



        //get active batch
        $activeBatchInfo = Batch::where('status', '1')->where('training_year_id', $activeTrainingYearInfo->id)->latest()->first();

        //get CharacterAssessment List
        $characterAssessmentList = CharacterAssessment::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->prepend(__('label.SELECT_ASSESSMENT_ROLE'), 0);
        
        $characterRoleId = '';
        if ( Gate::allows('br_oic')) {
            $characterRoleId = CharacterAssessment::join('character_assessment_to_br_oic',function($join) use($activeBatchInfo){
                                                         $join->on('character_assessment_to_br_oic.instr_role_id','character_assessment.id')
                                                          ->where('character_assessment_to_br_oic.batch_id',$activeBatchInfo->id)
                                                          ->where('character_assessment_to_br_oic.branch_oic_id',Auth::user()->id);
                                                     })->orderBy('order', 'asc')->select('character_assessment.name', 'character_assessment.id')->first();
           
        }

        // dd($characterRoleId);

        return view('characterAssessmentMarking.index', compact('activeTrainingYearInfo', 'activeBatchInfo', 'characterAssessmentList','characterRoleId'));
    }
    public function getRecruitInfo(Request $request)
    {

        //get event list
        $eventList = Event::pluck('name', 'id')->toArray();

        //get Squad List
        $squadList = Squad::where('status', '1')->pluck('name', 'id')->toArray();

        //get Term List
        $termArr = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $request->batch_id)
            ->select('term.name', 'term.id')->get();

        //get Squad View 
        $viewSquad = $this->getSquad($request->batch_id, $request->battery_id ?? null);

        //get Battery View
        $viewBattery = $this->getBattery($request->batch_id);

        //get last term
                $termId = TermToBatch::join('term', 'term.id', 'term_to_batch.term_id')
                ->where('term_to_batch.batch_id',  $request->batch_id)
                ->pluck('term.id')->last();


        //get recruit data
        $recruitArr = RecruitToSquad::join('battery_to_squad', 'battery_to_squad.squad_id', 'recruit_to_squad.squad_id')
            ->join('recruit', 'recruit.id', '=', 'recruit_to_squad.recruit_id')
            // ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->where('recruit_to_squad.batch_id', $request->batch_id)
            ->where('recruit_to_squad.term_id', $termId)
            ->when($request->battery_id, function ($collection, $batteryId) {
                $collection->where('battery_to_squad.battery_id', $batteryId);
            })
            ->when($request->squad_id, function ($collection, $squadId) {
                $collection->where('recruit_to_squad.squad_id', $squadId);
            })
            // ->select('recruit.*', 'arms_service.code as arms_service', 'recruit_to_squad.squad_id')
            ->select('recruit.*','recruit_to_squad.squad_id')
            ->orderBy('recruit.recruit_no', 'asc')
            ->orderBy('recruit_to_squad.squad_id', 'asc')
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

        $characterAssessmentInfo = CharacterAssmtWtDistr::where('batch_id', $request->batch_id)->where('character_assessment_id', $request->role_id)->first();

        //get observation mark and wt
        $observationInfo = ObservationWtDistr::where('batch_id', $request->batch_id)->first();

        //get pending status

        $pendingStatus = $this->getPendingInfo($request->batch_id);

        // get previous data
        $previousDataArr = $lockInfo = $lockStatus = [];

        $previousDataArr = CharacterAssessmentMarking::where('batch_id', $request->batch_id)->where('role_id', $request->role_id)->get()->keyBy('recruit_id')->map(function ($item) {
            return ['mark' => $item->mark, 'weight' => $item->weight];
        });

        //get lock info
        $lockInfo = CharacterAssessmentMarkingLock::leftJoin('users', 'users.id', '=', 'character_assessment_marking_lock.locked_by')
                                                    ->join('rank', 'rank.id', '=', 'users.rank_id')
                                                    ->where('character_assessment_marking_lock.batch_id', $request->batch_id)
                                                    ->where('character_assessment_marking_lock.role_id', $request->role_id)
                                                    ->select('character_assessment_marking_lock.*', 'users.full_name', 'users.official_name', 'rank.code as rank')
                                                    ->first();                                  
                                      
        $brOicMarkingLockStatus =  ObservationMarkingLock::where('batch_id', $request->batch_id)->where('observer_id', 1)->first();
        
        $totalWeightForPosition = [];

        foreach ($recruitArr as $recruit) {
            $totalWeightForPosition[$recruit->id] = (isset($eventTotal[$recruit->id]['total_weight']) ? $eventTotal[$recruit->id]['total_weight'] : 0) + (isset($previousDataArr[$recruit->id]['weight']) ? $previousDataArr[$recruit->id]['weight'] : 0);
        }

        //sorting associative totalWeightForPosition Array with recruitId as key in descending order
        uasort($totalWeightForPosition, function ($a, $b) {
            return $b <=> $a;
            
        });


        //creating manual position and keep same position if total weight is same; 
        $i = 1;
        $positionArr = [];
        $prev = '';
        foreach ($totalWeightForPosition as $recruitId => $totalWeight) {

            if ($recruitId === array_key_first($totalWeightForPosition)) {
                $prev = $totalWeight;
            }
            if ($totalWeight < $prev) {
                $i++;
            }
            $positionArr[$recruitId] = $i;
            $prev = $totalWeight;
        }


        $html = view('characterAssessmentMarking.showRecruit', compact(
            'recruitArr',
            'eventWtDistrData',
            'markArr',
            'termArr',
            'squadList',
            'eventList',
            'eventTotal',
            'request',
            'characterAssessmentInfo',
            'observationInfo',
            'pendingStatus',
            'previousDataArr',
            'lockInfo',
            'brOicMarkingLockStatus',
            'positionArr',

        ))->render();
        return response()->json(['html' => $html, 'squad_view' => $viewSquad, 'battery_view' => $viewBattery]);
    }
    public function getSquad($batchId = null, $batteryId = null)
    {
        $squadList = [];
        $viewSquad = [];
        if ($batchId != null) {
            $squadList = ['0' => __('label.ALL_SQUAD')] +
                SquadToBatch::join('squad', 'squad.id', 'squad_to_batch.squad_id')
                ->join('battery_to_squad',function($join)use($batchId){
                    $join->on('battery_to_squad.squad_id', 'squad.id')->where('battery_to_squad.batch_id',$batchId);
                })
                ->where('squad_to_batch.batch_id', $batchId)
                ->when($batteryId, function ($query, $batteryId) {
                    return $query->where('battery_to_squad.battery_id', $batteryId);
                })
                ->pluck('squad.name', 'squad.id')->toArray();
        }

        if (!empty($squadList)) {
            $viewSquad = view('characterAssessmentMarking.showSquad', compact('squadList'))->render();
        }

        return $viewSquad;
    }
    public function getBattery($batchId = null)
    {
        $batteryList = $viewBattery = [];
        if ($batchId != null) {
            $batteryList = ['0' => __('label.ALL_BATTERY')] + BatteryToSquad::join('battery', 'battery.id', 'battery_to_squad.battery_id')
                ->where('battery_to_squad.batch_id', $batchId)
                ->where('battery_to_squad.center_id', 1)->pluck('battery.name', 'battery.id')->toArray();
        }
        if (!empty($batteryList)) {
            $viewBattery = view('characterAssessmentMarking.showBattery', compact('batteryList'))->render();
        }

        return $viewBattery;
    }
    public function Save(Request $request)
    {

        $recruitArr = $request->recruit_id;
        $markArr = $request->mark;
        $weightArr = $request->weight;
        $markLimit = $request->mark_limit;
        $weightLimit = $request->weight_limit;



        $recruitInfoArr = Recruit::whereIn('id', $recruitArr)->pluck('recruit_no', 'id')->toArray();

        // validation when mark submit and lock
        if (isset($request->submit_to_si)) {
            $rules = $messages = [];
            foreach ($recruitArr as $recruitId) {
                $rules['mark.' . $recruitId] = 'required|numeric';
                $messages['mark.' . $recruitId . '.required'] = 'Recruit No ' . $recruitInfoArr[$recruitId] . ' ' . __("label.MARK_NOT_PUT");
            }
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
            }
        }
        //end of validation

        //storing data

        $insertionData = [];


 

            //preparing data array for store or update
            if (!empty($recruitArr)) {
                foreach ($recruitArr as $recruitId) {
                    $insertionData[]  = [
                        'batch_id' => $request->batch_id,
                        'recruit_id' => $recruitId,
                        'role_id' => $request->role_id,
                        'mark' => $markArr[$recruitId] ?? null,
                        'weight' => $weightArr[$recruitId] ?? null,
                        'updated_at' => date('Y-m-d H:i:s'),
                        'updated_by' => Auth::user()->id
                    ];
                }
            }

            try {

            //for chunk wise updateOrInsert               
            /* 
                $insertionData = collect($insertionData);
                $data_to_insert = $insertionData->chunk(250);
                foreach ($data_to_insert as $key => $data)
                {
                  $updateOrInsert =  CharacterAssessmentMarking::upsert($data->toArray(),['batch_id','role_id','recruit_id'],['mark','weight','updated_at','updated_by']);
                }
               */
            //end chunk wise updateOrInsert
            $updateOrInsert = CharacterAssessmentMarking::upsert($insertionData, ['batch_id', 'role_id', 'recruit_id'], ['mark', 'weight', 'updated_at', 'updated_by']);

            // Insert recruit of that section to give marks later for this batch
            if ($updateOrInsert) {
                if (isset($request->submit_to_si)) {

                    $lockData = new CharacterAssessmentMarkingLock;
                    $lockData->batch_id = $request->batch_id;;
                    $lockData->role_id = $request->role_id;;
                    $lockData->status = '1';
                    $lockData->locked_at = date('Y-m-d H:i:s');
                    $lockData->locked_by = Auth::user()->id;
                    $lockData->save();
                    return Response::json(['success' => true, 'message' =>  __('label.CHARACTER_ASSESSMENT_MARK_HAS_BEEN_LOCKED')], 200);
                } elseif ($request->save_as_draft == 1) {
                    return Response::json(['save_as_draft' => '1', 'success' => true], 200);
                }
            } else {
                return Response::json(array('success' => false, 'message' => __('label.MARK_CAN_NOT_BE_SAVED')), 401);
            }
        } catch (\Exception $e) {

            return Response::json(array('success' => false, 'message' =>$e->getMessage()), 401);
        }
    }
    public function getPendingInfo($batchId = null)
    {


        $pendingMessage = '';

        $totalEventList  =  EventWtDistr::where('batch_id', $batchId)->where('particular', '0')->count('event_id');



   
        $totalDetailEventList = ParticularWtDistr::where('batch_id', $batchId)->count('particular_id');


        $totalLockedEventList = EventMarkingLock::where('batch_id', $batchId)->count('event_id');
   
        $totalLockedDetailEventList = ParticularMarkingLock::where('batch_id', $batchId)->count('particular_id');

        if ($totalEventList != $totalLockedEventList || $totalDetailEventList != $totalLockedDetailEventList) {
            $pendingMessage = 'pending';
        }

        return $pendingMessage;
    }
    public function forwardedStatus(Request $request)
    {
        $finalArr = $this->getForwardedStatus($request->batch_id, $request->term_id, $request->squad_id);
        $html = view('characterAssessmentMarking.showForwardedStatus', compact('finalArr'))->render();
        return response()->json(['html' => $html]);
    }
    private function getForwardedStatus($batchId = null, $termId = null, $squadId = null)
    {
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        $batchInfo = Batch::find($batchId);
        $termInfo = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
                                ->where('term_to_batch.term_id', $termId)
                                ->where('term_to_batch.batch_id', $batchId)->first();



        // start get all assigned branch

        $branchArr = BranchToBatch::join('branch',function($join)use($batchId){
                                           $join->on('branch.id','branch_to_batch.branch_id')->where('branch_to_batch.batch_id',$batchId);
                                     })->select('branch.name', 'branch.id')
                                    ->orderBy('branch.id')->get();


        //start get total branch wise event (term_to_event table,branch_to_subject table)
        $totalEvent = TermToEvent::join('event', 'event.id', 'term_to_event.event_id')
                                    ->join('event_wt_distr', 'event_wt_distr.event_id', 'event.id')
                                    ->join('branch_to_subject',function($join)use($batchId){
                                        $join->on( 'branch_to_subject.subject_id', 'event_wt_distr.subject_id')->where('branch_to_subject.batch_id',$batchId);
                                    })        
                                    ->where('term_to_event.batch_id', $batchId)
                                    ->where('term_to_event.term_id', $termId)
                                    ->select('branch_to_subject.branch_id', DB::raw('count(DISTINCT term_to_event.event_id) as total_event'))
                                    ->groupBy('branch_to_subject.branch_id')->get();

        //    dd($totalEvent);                  

        $totalBrWiseEventArr = [];
        //making branch wise total event array
        foreach ($totalEvent as $value) {
            $totalBrWiseEventArr[$value->branch_id] = $value->total_event;
        }

        // dd($totalBrWiseEventArr);

        //get locked event data (event_marking_lock table)
        $totalLockedEventArr = EventMarkingLock::where('event_marking_lock.batch_id', $batchId)
            ->when($termId, function ($query, $termId) {
                return $query->where('event_marking_lock.term_id', $termId);
            })->where('event_marking_lock.status', '1')
            ->select(DB::raw('count(event_marking_lock.id) as total_locked_event'),  'event_marking_lock.branch_id')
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
            ->where('event.trade', '0')
            ->when($termId, function ($query, $termId) {
                return $query->where('term_to_particular.term_id', $termId);
            })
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
            })->when($termId, function ($query, $termId) {
                return $query->where('recruit_to_squad.term_id', $termId);
            })->get(['particular_wt_distr.particular_id', 'recruit_to_squad.squad_id']);

        $recData = [];
        foreach ($rectList as $rect) {
            $recData[$rect->squad_id][$rect->particular_id] = $rect->particular_id;
        }

        $totalParticularArr = [];



        // foreach ($totalTradeParticularArr as $plId => $totalTradeParticular) {
        //     $totalParticularArr[$plId] = $totalEventPartArr + $totalTradeParticular;
        // }


        //get number of locked particular
        $totalLockedParticular = ParticularMarkingLock::where('particular_marking_lock.batch_id', $batchId);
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
                $targetArr[$branch->id]['total_event'] = !empty($totalBrWiseEventArr[$branch->id]) ? $totalBrWiseEventArr[$branch->id] : 0;
                $targetArr[$branch->id]['forwarded_event'] = isset($totalLockedEventList[$branch->id]) ? $totalLockedEventList[$branch->id] : 0;
                $targetArr[$branch->id]['pending_event'] = $targetArr[$branch->id]['total_event'] - $targetArr[$branch->id]['forwarded_event'];

                //get total squad pending status
                $pending = !empty($pending) ? $pending : 0;
                $pending += $targetArr[$branch->id]['pending_event'];
            }
        }

        // dd($targetArr);

        $finalArr = [];
        return $finalArr = [
            'targetArr' => $targetArr,
            'pending' => $pending,
            'activeTrainingYearInfo' => $activeTrainingYearInfo,
            'batchInfo' => $batchInfo,
            'termInfo' => $termInfo
        ];
    }

    public function unlockRequest(Request $request)
    {
        if (!empty($request->lock_id)) {
            $target = CharacterAssessmentMarkingLock::find($request->lock_id);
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
