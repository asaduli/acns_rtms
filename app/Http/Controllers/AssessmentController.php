<?php

namespace App\Http\Controllers;

use App\Models\BranchToSubject;
use App\Models\Battery;
use App\Models\BatteryToSquad;
use App\Models\Event;
use App\Models\EventMarkingLock;
use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\Module;
use App\Models\ParticularMarkingLock;
use App\Models\ParticularWtDistr;
use App\Models\Squad;
use App\Models\SquadToBatch;
use App\Models\Recruit;
use App\Models\Batch;
use App\Models\RecruitToSquad;
use App\Models\RecruitToTrade;
use App\Models\Subject;
use App\Models\SubjectWtDistr;
use App\Models\Term;
use App\Models\TermToBatch;
use App\Models\TermToEvent;
use App\Models\TermToParticular;
use App\Models\Trade;
use App\Models\BranchToBatch;
use App\Models\Remark;
use App\Models\TrainingYear;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AssessmentController extends Controller
{


    public function index(Request $request)
    {
            //get only active training year
            $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();

            $subjectInfo  =  '';

            $activeBatchInfo = Batch::where('status', '1') ->where('training_year_id', $activeTrainingYearInfo->id)->first();
            

            $activeTermInfo = TermToBatch::join('term', 'term.id', 'term_to_batch.term_id')
                                            ->where('term_to_batch.batch_id', $activeBatchInfo->id)
                                            ->where('term_to_batch.active', '1')
                                            ->select('term.name', 'term.id')->first();

            $userGroupId = Auth::user()->group_id;


          // get subject list for Trg Cell Oic/ Trg Cell Clerk
            $subjectList = ['0' => __('label.SELECT_SUBJECT_OPT')] + Subject::join('branch_to_subject', 'branch_to_subject.subject_id', 'subject.id')
                                                                                ->where('branch_to_subject.batch_id', $activeBatchInfo->id)
                                                                                ->orderBy('subject.order', 'ASC')
                                                                                ->pluck('subject.name', 'subject.id')->toArray();

            if ($userGroupId == '7' ) {


            $branchInfo = BranchToBatch::join('branch','branch_to_batch.branch_id','branch.id')
                                         ->where('branch_to_batch.batch_id',$activeBatchInfo->id)
                                         ->where('branch_to_batch.branch_oic_id',Auth::user()->id)
                                         ->select('branch.name', 'branch.id')->first();
              if(!empty($branchInfo)){
                 $subjectInfo = Subject::join('branch_to_subject', 'branch_to_subject.subject_id', 'subject.id')
                                    ->where('branch_to_subject.batch_id', $activeBatchInfo->id)
                                    ->where('branch_to_subject.branch_id', $branchInfo->id)
                                    ->select('subject.name', 'subject.id')
                                    ->first();                              
                                    
              }                
            if(empty($subjectInfo)){
                   $label = Str::of($request->path())->afterLast('/')->snake()->upper()->__toString();
                    $void['header'] = __("label.$label");
                    $void['body'] = __('label.THERE_IS_NO_SUBJECT_FOR_THIS_BRANCH');
                    return view('layouts.void', compact('void'));
            }
           
        }

        return view('assessment.index', compact('activeTrainingYearInfo', 'activeBatchInfo', 'subjectInfo', 'subjectList', 'activeTermInfo'));
    }
    
    public function getEvent(Request $request)
    { 
        $eventListArr = TermToEvent::join('event', 'event.id', 'term_to_event.event_id')
                                     ->join('event_wt_distr',function($join) use($request){
                                           $join->on('event.id','event_wt_distr.event_id')
                                            ->where('event_wt_distr.batch_id',$request->batch_id)
                                            ->where('event_wt_distr.subject_id',$request->subject_id);
                                          }) 
                                        ->where('term_to_event.batch_id', $request->batch_id)
                                        ->where('term_to_event.term_id', $request->term_id)
                                        ->pluck('event.name', 'event.id')->prepend(__('label.SELECT_EVENT_OPT'),0);

        $eventView = view('assessment.showEvent', compact('eventListArr'))->render();
        return response()->json(['eventView' => $eventView]);
    }

    public function getRectId(Request $request)
    {
        $batchId = $request->batch_id;
        $recruitNoArr = $request->recruit_no_array;

        $rectIdArr = Recruit::where('batch_id', $batchId)->whereIn('recruit.recruit_no', $recruitNoArr)
            ->pluck('id', 'recruit_no')->toArray();

        return response($rectIdArr);
    }

    public function getData(Request $request)
    {
      // empty variable
        $viewParticular = $eventWtInfo = $viewSquad = $viewRecruit = $viewTrade = $viewBattery = '';

        // get event info
        //$eventInfo = Event::find($request->event_id);
        $eventWtInfo = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                                    ->where('event_wt_distr.batch_id', $request->batch_id)
                                    ->where('event_wt_distr.event_id', $request->event_id)
                                    ->select('event.*', 'event_wt_distr.*')->first();

    

        $particularList = TermToParticular::join('particular', 'particular.id', '=', 'term_to_particular.particular_id')
                                            ->where('term_to_particular.batch_id', $request->batch_id)
                                            ->where('term_to_particular.term_id', $request->term_id)
                                            ->where('term_to_particular.event_id', $request->event_id)
                                            ->pluck('particular.name', 'particular.id')->toArray();
            if (!empty($particularList)) {
                $particularList = ['0' => __('label.SELECT_PARTICULAR_OPT')] + $particularList;
                $viewParticular = view('assessment.showParticular', compact('particularList'))->render();
            }

          if (!empty($eventWtInfo) && $eventWtInfo->particular != '1') {
            $recruitArr = $this->getRecruit($request->batch_id, $request->term_id, $request->subject_id, $request->event_id, $request->particular_id);

            if (!empty($recruitArr)) {
                $dropDraftedRecruits = Recruit::join('drop_logs', function ($join) {
                                        $join->on('drop_logs.recruit_id', 'recruit.id');
                                    })
                                    ->where('recruit.batch_id', $request->batch_id)
                                    ->where('drop_logs.status', 1)
                                    ->pluck('recruit.id')
                                    ->toArray();

                $viewRecruit = view('assessment.showRecruit', compact('recruitArr', 'request', 'dropDraftedRecruits'))->render();
            }
            //get squad list

             $viewSquad =$this->getSquad($request->batch_id);


            $batteryList = $this->getBattery($request->batch_id);
            if (!empty($batteryList)) {
                $viewBattery = view('assessment.showBattery', compact('batteryList'))->render();
            }
        }
        return response()->json([
            'viewParticular' => $viewParticular, 'viewSquad' => $viewSquad, 'viewBattery' => $viewBattery, 'viewRecruit' => $viewRecruit, 'moduleId' => $request->module_id, 'subjectId' => $request->subject_id, 'viewTrade' => $viewTrade
        ]);
    }
    // this function reuse with this controller
    private function getRecruit($batchId = null, $termId = null, $subjectId = null, $eventId = null, $particularId = null, $squadId = null, $batteryId = null)
    {

        $eventInfo = Event::find($eventId);
        $squadInfo = Squad::find($squadId);
        $batteryInfo = Battery::find($batteryId);
        $subjectInfo = Subject::find($subjectId);
        $eventPartWtInfo = '';
        if (empty($particularId)) {
            $eventPartWtInfo = EventWtDistr::where('batch_id', $batchId)
                ->where('subject_id', $subjectId)
                ->where('event_id', $eventId)
                ->first();
        } else {
            $eventPartWtInfo = ParticularWtDistr::where('batch_id', $batchId)
                ->where('subject_id', $subjectId)
                ->where('event_id', $eventId)
                ->where('particular_id', $particularId)
                ->first();
        }

        $recruitArr = RecruitToSquad::join('battery_to_squad', function($join) use($batchId){
                                     $join->on('battery_to_squad.squad_id', 'recruit_to_squad.squad_id')->where('battery_to_squad.batch_id',$batchId);
                                  })->join('recruit', 'recruit.id', '=', 'recruit_to_squad.recruit_id')
                                    // ->join('arms_service', 'arms_service.id', 'recruit.arms_svc_id')
                                    ->leftJoin('drop_logs', function($join) {
                                        $join->on('drop_logs.recruit_id', 'recruit.id');
                                    })
                                    ->where('recruit_to_squad.batch_id', $batchId)
                                    ->where('recruit_to_squad.term_id', $termId)
                                    ->when($batteryId, function ($collection, $batteryId) {
                                        $collection->where('battery_to_squad.battery_id', $batteryId);
                                 })->when($squadId, function ($collection, $squadId) {
                                        $collection->where('recruit_to_squad.squad_id', $squadId);
                                 })->where('recruit.status', '1')
                                 ->where(function($query) {
                                    $query->whereNull('drop_logs.status') // Include only those without drop_logs
                                          ->orWhere('drop_logs.status', '!=', 2); // Exclude drop_logs with status = 2
                                })
                                    // ->select('recruit.*', 'arms_service.code as arms_service')
                                    ->select('recruit.*')
                                    ->orderBy('recruit.recruit_no')
                                    ->distinct()
                                    ->get();

        // get previous data
        $prevDataArr = Marking::where('batch_id', $batchId)
                                    ->where('term_id', $termId)
                                    ->where('subject_id', $subjectId)
                                    ->where('event_id', $eventId)
                                    ->where('particular_id', $particularId)
                                    // ->where('squad_id', $squadId)
                                    ->orderBy('mark', 'desc')
                                    ->get();
        $previousDataArr = [];
        $positionArr = [];
        $i = 0;
        if (!empty($prevDataArr)) {
            foreach ($prevDataArr as $item) {
                if (!array_key_exists($item->mark, $positionArr)) {
                    ++$i;
                }
                $previousDataArr['mark'][$item->recruit_id] = $item->mark;
                $previousDataArr['weight'][$item->recruit_id] = $item->weight;
                $previousDataArr['remarks_id'][$item->recruit_id] = $item->remarks_id;
                $positionArr[$item->mark] = $i;
            } //EOF-foreach
        } //EOF - if prevDataArr is set
        //exit;
        if (empty($particularId)) {
            $lockInfo = EventMarkingLock::leftJoin('users', 'users.id', '=', 'event_marking_lock.locked_by')
                ->join('rank', 'rank.id', '=', 'users.rank_id')
                ->where('event_marking_lock.batch_id', $batchId)
                ->where('event_marking_lock.term_id', $termId)
                ->where('event_marking_lock.subject_id', $subjectId)
                ->where('event_marking_lock.event_id', $eventId)
                // ->where('event_marking_lock.squad_id', $squadId)
                ->select('event_marking_lock.*', 'users.full_name', 'users.official_name', 'rank.code as rank')
                ->first();
        } else {
            $lockInfo = ParticularMarkingLock::leftJoin('users', 'users.id', '=', 'particular_marking_lock.locked_by')
                ->join('rank', 'rank.id', '=', 'users.rank_id')
                ->where('particular_marking_lock.batch_id', $batchId)
                ->where('particular_marking_lock.term_id', $termId)
                ->where('particular_marking_lock.subject_id', $subjectId)
                ->where('particular_marking_lock.event_id', $eventId)
                ->where('particular_marking_lock.particular_id', $particularId)
                // ->where('particular_marking_lock.squad_id', $squadId)
                ->select('particular_marking_lock.*', 'users.full_name', 'users.official_name', 'rank.code as rank')
                ->first();

        } //EOF-If Particular is set

        $remarksArr = Remark::active()->pluck('name','id');
      

        return $targetArr = [
            'recruit' => $recruitArr, 'eventPartWtInfo' => $eventPartWtInfo, 'prevDataArr' => $previousDataArr,
            'lockInfo' => $lockInfo, 'remarksArr' => $remarksArr, 'eventInfo' => $eventInfo, 'batteryInfo' => $batteryInfo, 'squadInfo' => $squadInfo,
            'positionArr' => $positionArr, 'subjectInfo' => $subjectInfo,
        ];
    }
    public function getRecruitInfo(Request $request)
    {

        $squadList = [];
        $viewSquad = '';
        $viewBattery = '';
        $recruitArr = $this->getRecruit(
            $request->batch_id,
            $request->term_id,
            $request->subject_id,
            $request->event_id,
            $request->particular_id,
            $request->squad_id,
            $request->battery_id,
        );
        $dropDraftedRecruits = Recruit::join('drop_logs', function ($join) {
            $join->on('drop_logs.recruit_id', 'recruit.id');
        })
        ->where('recruit.batch_id', $request->batch_id)
        ->where('drop_logs.status', 1)
        ->pluck('recruit.id')
        ->toArray();

        if (!empty($recruitArr)) {

            $viewRecruit = view('assessment.showRecruit', compact('recruitArr', 'request', 'dropDraftedRecruits'))->render();
        }

        if ($request->squad_id) {
        } else {
            //get squad list
            $viewSquad = $this->getSquad($request->batch_id, $request->battery_id);

        }
        if (!$request->battery_id) {
            //get squad list
            $batteryList = $this->getBattery($request->batch_id);
            if (!empty($batteryList)) {
                $viewBattery = view('assessment.showBattery', compact('batteryList'))->render();
            }
        }


        return response()->json(['viewRecruit' => $viewRecruit, 'viewSquad' => $viewSquad, 'viewBattery' => $viewBattery]);
    }
    public function getSquad($batchId = null,$batteryId=null)
    {

        $squadList = [];
        $viewSquad = [];

        if ($batchId != null) {
            $squadList = ['0' => __('label.ALL_SQUAD')] +
                SquadToBatch::join('squad', 'squad.id', 'squad_to_batch.squad_id')
                ->join('battery_to_squad',function($join)use($batchId){
                    $join->on('battery_to_squad.squad_id','squad.id')
                    ->where('battery_to_squad.batch_id',$batchId);
                })
                ->where('squad_to_batch.batch_id', $batchId)
                ->when($batteryId,function($query, $batteryId){
                    return $query->where('battery_to_squad.battery_id',$batteryId) ;
                })
                ->pluck('squad.name', 'squad.id')->toArray();
        }

        if (!empty($squadList)) {
            $viewSquad = view('assessment.showSquad', compact('squadList'))->render();
        }

      return $viewSquad;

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
    public function markSave(Request $request)
    {
        $branchInfo = BranchToSubject::where('subject_id', $request->subject_id)->first();
        $recruitArr = $request->recruit_id;
        $recruitNumberArray = $request->recruit_number;
        $markArr = $request->mark;
        $weightArr = $request->weight;
        $weightTwoArr = $request->weight_2;
        $remarksArr = $request->remarks_id;
        $module = SubjectWtDistr::where('batch_id',$request->batch_id)->where('subject_id',$request->subject_id)->pluck('module_id')->first();
        $subject = $request->subject_id;
        $eventPartMark = $request->event_part_mark;
        $eventPartWt = $request->event_part_wt;
        $recruitInfoArr = Recruit::whereIn('id', $recruitArr)->pluck('recruit_no', 'id')->toArray();
        $error = [];
        if (!empty($recruitArr)) {
            foreach ($recruitArr as $recruitId) {
                $recruitMks = $markArr[$recruitId];
                $recruitWt = $weightTwoArr[$recruitId];
                //$realWeight = Helper::numberformat(($eventPartWt * $recruitMks) / $eventPartMark);
                $realWeight = Helper::numberformatSpecial(($eventPartWt * $recruitMks) / $eventPartMark);

                if (!empty($recruitMks) && ($recruitMks != '0.00')) {
                    if ($realWeight != $recruitWt) {
                        $recruitNo = !empty($recruitInfoArr[$recruitId]) ? $recruitInfoArr[$recruitId] : '';
                        $error[$recruitId] = 'Recruit No:' . ' ' . $recruitNo . ' ' . 'weight not set';
                    }
                }
            }
            if (!empty($error)) {
                return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $error), 400);
            }
        }

        // validation when mark submit and lock
        if (isset($request->submit_to_oic)) {
            $rules = $messages = [];
            foreach ($recruitArr as $recruitId) {
                $rules['mark.' . $recruitId] = 'required|numeric';
                $rules['remarks_id.' . $recruitId] = 'required|not_in:0';
                $messages['mark.' . $recruitId . '.required'] = 'Recruit No ' . $recruitNumberArray[$recruitId] . ' ' . __("label.MARK_NOT_PUT");
                $messages['remarks_id.' . $recruitId . '.not_in'] = 'Recruit No ' . $recruitNumberArray[$recruitId] . ' ' . __("label.REMARKS_NOT_SET");
            }
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
            }
        }
        //start transation
        // DB::beginTransction();
        // $result = DB::transaction(function () use ($request, $module, $subject, $recruitArr, $markArr,$weightArr,$remarksArr  ) {
        try {

              DB::beginTransaction();


            if(!empty($recruitArr)){
                foreach($recruitArr as $recruitId){
                    $updateOrInsert = Marking::updateOrInsert(
                        [   'batch_id' => $request->batch_id,'term_id'=>$request->term_id, 'module_id'=>$module, 'subject_id'=>$subject, 'event_id'=> $request->event_id,  'particular_id'=>$request->particular_id ??null,'branch_id'=>$branchInfo->branch_id,'recruit_id' => $recruitId,]
                    ,[ 'mark' => $markArr[$recruitId] ?? null, 'weight' => $weightArr[$recruitId] ?? null,'remarks_id'=>$remarksArr[$recruitId] ?? null,  'updated_at' => date('Y-m-d H:i:s'),'updated_by' => Auth::user()->id]);
                }
            }


          DB::commit();

            if (isset($request->submit_to_oic)) {
                if (!empty($request->particular_id)) {
                    $particularData = new ParticularMarkingLock;
                    $particularData->batch_id = $request->batch_id;
                    $particularData->term_id = $request->term_id;
                    $particularData->module_id = $module;
                    $particularData->subject_id = $subject;
                    $particularData->event_id = $request->event_id;
                    $particularData->particular_id = $request->particular_id;
                    $particularData->branch_id = $branchInfo->branch_id ?? null;
                    $particularData->status = '1';
                    $particularData->locked_at = date('Y-m-d H:i:s');
                    $particularData->locked_by = Auth::user()->id;
                    $particularData->save();
                } else {
                    $eventData = new EventMarkingLock;
                    $eventData->batch_id = $request->batch_id;
                    $eventData->term_id = $request->term_id;
                    $eventData->module_id = $module;
                    $eventData->subject_id = $subject;
                    $eventData->event_id = $request->event_id;
                    $eventData->branch_id = $branchInfo->branch_id ?? null;
                    $eventData->status = '1';
                    $eventData->locked_at = date('Y-m-d H:i:s');
                    $eventData->locked_by = Auth::user()->id;
                    $eventData->save();
                }
                return Response::json(['success' => true, 'message' =>  __('label.ASSESSMENT_MARK_HAS_BEEN_LOCKED')], 200);
            } elseif ($updateOrInsert) {
                return Response::json(['save_as_draft' => '1', 'success' => true], 200);
            }
         DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            // show internal error for getMessage();
            // print_r($e->getMessage());
            // echo '<pre>';
            // print_r($e->getMessage());
            // exit;
            return Response::json(array('success' => false, 'message' =>$e->getMessage()), 401);
        }
        // If we reach here, then
        // data is valid and working.
        // Commit the queries!
        // DB::commit();
        // });

    }
    public function removeAllMarks(Request $request)
    {
        $particularId = (!empty($request->particular_id)) ? $request->particular_id : null;
        $deleteMarking = Marking::where('batch_id', $request->batch_id)->where('term_id', $request->term_id)
                                ->where('subject_id', $request->subject_id)
                                ->where('event_id', $request->event_id)->where('particular_id', $particularId)
                                ->delete();

        if ($deleteMarking) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.MARK_CAN_NOT_REMOVED')), 401);
        }
    }
    public function unlockRequest(Request $request)
    {

        if (!empty($request->particular_id)) {
            $target = ParticularMarkingLock::find($request->event_particular_lock_id);
        } else {
            $target = EventMarkingLock::find($request->event_particular_lock_id);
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

        $target->status = $request->status;
        $target->locked_by = Auth::user()->id;
        $target->locked_at = date('Y-m-d H:i:s');
        $target->unlock_message = $request->unlock_message;

        if ($target->save()) {
            return Response::json(['success' => true, 'message' => __('label.UNLOCK_REQUEST_HAS_BEEN_SENT_TO_BN_COMD')], 200);
        }
    }
    public function convertWeightforUI(Request $request)
    {
        $recruitMks = $request->achievedMarks;
        $eventPartWt = $request->eventPartWt;
        $eventPartMark = $request->eventPartMark;

        $error = [];
        try {
            $weight = (($eventPartWt * $recruitMks) / $eventPartMark);
            $realWeight6 = Helper::numberformatSpecial($weight, 6);
            $realWeight2 = Helper::numberformatSpecial($weight, 2);
        } catch (\Exception $e) {
            $error['exception'] = $e->getMessage();
            return Response::json(array('success' => false, 'message' => $e->getMessage()), 401);
        }

        return response()->json(['realWeight2' => $realWeight2, 'realWeight6' => $realWeight6]);
    }
}
