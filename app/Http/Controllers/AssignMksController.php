<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventMarkingLock;
use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\ParticularMarkingLock;
use App\Models\ParticularWtDistr;
use App\Models\Platoon;
use App\Models\PlCmdrToPlatoon;
use App\Models\RecruitBatch;
use App\Models\RecruitToPlatoon;
use App\Models\SubjectWtDistr;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use App\Models\User;
use App\Models\TermToEvent;
use App\Models\TermToParticular;
use App\Models\RecruitToTrade;
use App\Models\Module;
use App\Models\Subject;
use App\Models\Trade;
use App\Models\Recruit;
use Auth;
use Helper;
use Illuminate\Http\Request;
use Response;
use Validator;

class AssignMksController extends Controller {

    private $remarksArr = [1 => ['remarks' => 'Pass', 'label' => 'success', 'primary' => 'text-white']
        , 2 => ['remarks' => 'Fail', 'label' => 'danger', 'primary' => 'text-white']
        , 3 => ['remarks' => 'Absent', 'label' => 'primary', 'primary' => 'text-white']
        , 4 => ['remarks' => 'Hospitalized', 'label' => 'warning', 'primary' => 'text-white']
        , 5 => ['remarks' => 'Not Attend', 'label' => 'warning', 'primary' => 'text-white']];
    private $valuesArr = [1 => ['values' => 'Good', 'label' => 'success', 'primary' => 'text-white']
        , 2 => ['values' => 'Satisfactory', 'label' => 'primary', 'primary' => 'text-white']
        , 3 => ['values' => 'need development', 'label' => 'danger', 'primary' => 'text-white']];
    private $resultArr = [1 => ['state' => 'Winner', 'label' => 'success', 'primary' => 'text-white']
        , 2 => ['state' => 'Vanquished', 'label' => 'danger', 'primary' => 'text-white']];

    public function index(Request $request) {
        // empty variable and empty array
        $batchList = [];
        $msg = '';
        $eventInfo=null;
        //get only active training year
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        //if no active training year, get an message
        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.ASSIGN_MKS');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }
        //get assigned pl Cmdr wise batch
        $batchArr = PlCmdrToPlatoon::join('recruit_batch', 'recruit_batch.id', '=', 'pl_cmdr_to_platoon.batch_id')
                        ->where('recruit_batch.training_year_id', $activeTrainingYearInfo->id)
                        ->where('pl_cmdr_to_platoon.center_id', 1 )
                        ->where('pl_cmdr_to_platoon.pl_cmdr_id', Auth::user()->id)
                        ->where('recruit_batch.status', '1')
                        ->orderBy('recruit_batch.id', 'desc')
                        ->select('recruit_batch.name', 'recruit_batch.id')
                        ->distinct()->get();

        if (!$batchArr->isEmpty()) {
            if (count($batchArr) == 1) {
                //if batch fixed than execute this operation
                $batchId = $batchArr[0]->id;
                $batchInfo = RecruitBatch::find($batchId);

                // get batch and center wise termInfo. if no term, get an error message
                $termInfo = $this->getTerm($batchInfo->id);
            } else {
                //if multiple batch than execute this operation
                foreach ($batchArr as $batch) {
                    $batchList[$batch['id']] = $batch['name'];
                }
                $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            }
        } else {
            $msg = __('label.NO_RECRUIT_BATCH_FOUND');
        }
        return view('assignMks.index')->with(compact('activeTrainingYearInfo', 'batchInfo', 'termInfo', 'batchList', 'msg'
                                , 'eventInfo'));
    }

    public function getTermEvent(Request $request) {
        // declare empty variable and empty array
        $html = '';
        // get batch and center wise active termInfo
        $termInfo = $this->getTerm($request->batch_id);
        if (!empty($termInfo) && !is_string($termInfo)) {
            $html = view('assignMks.showTerm', compact('termInfo'))->render();
        }

        return response()->json(['html' => $html]);
    }

    public function getEventReq(Request $request) {
        $eventInfo = ['0' => __('label.SELECT_EVENT_OPT')] + $this->getEvent($request->batch_id, $request->term_id);
        $eventView = view('assignMks.showEvent', compact('eventInfo'))->render();
        return response()->json(['eventView' => $eventView]);
    }

    public function getData(Request $request) {
        // empty variable
        $viewParticular = $viewPlatoon = $viewRecruit = $viewTrade = '';
        $platoonList = [];
        // get event info
        //$eventInfo = Event::find($request->event_id);
        $eventInfo = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                        ->where('event_wt_distr.batch_id', $request->batch_id)
                        ->where('event_wt_distr.event_id', $request->event_id)
                        ->select('event.*', 'event_wt_distr.particular')->first();

        $tradeId = $request->trade_id;

        if ($eventInfo->trade == '1') {
            $tradeList = ['0' => __('label.SELECT_TRADE_OPT')] + Trade::where('status', '1')->orderBy('order', 'asc')
                            ->pluck('name', 'id')->toArray();
            $viewTrade = view('assignMks.showTrade', compact('tradeList', 'tradeId'))->render();
        } else if ($eventInfo->trade != '1') {
            $particularList = TermToParticular::join('particular', 'particular.id', '=', 'term_to_particular.particular_id')
                            ->where('term_to_particular.batch_id', $request->batch_id)
                            ->where('term_to_particular.center_id', 1 )
                            ->where('term_to_particular.term_id', $request->term_id)
                            ->where('term_to_particular.event_id', $request->event_id)
                            ->pluck('particular.name', 'particular.id')->toArray();
            if (!empty($particularList)) {
                $particularList = ['0' => __('label.SELECT_PARTICULAR_OPT')] + $particularList;
                $viewParticular = view('assignMks.showParticular', compact('particularList'))->render();
            }
        }

        //get assigned event wise module and subject
        $moduleSubjectInfo = EventWtDistr::where('batch_id', $request->batch_id)->where('event_id', $request->event_id)
                ->first();
        $moduleId = $subjectId = '';
        if (!empty($moduleSubjectInfo)) {
            $moduleId = $moduleSubjectInfo->module_id;
            $subjectId = $moduleSubjectInfo->subject_id;
        }

        // get platoon list, thats Pl Cmdr allready assigned
        $platoonArr = PlCmdrToPlatoon::join('platoon', 'platoon.id', '=', 'pl_cmdr_to_platoon.platoon_id')
                ->where('pl_cmdr_to_platoon.batch_id', $request->batch_id)
                ->where('pl_cmdr_to_platoon.center_id', 1 )
                ->where('pl_cmdr_to_platoon.term_id', $request->term_id)
                ->where('pl_cmdr_to_platoon.pl_cmdr_id', Auth::user()->id)
                ->select('platoon.id', 'platoon.name')
                ->get();

        if (!$platoonArr->isEmpty()) {
            if (count($platoonArr) == 1) {
                //if platoon fixed than execute this operation
                $platoonId = $platoonArr[0]->id;
                $platoonInfo = Platoon::find($platoonId);
                // if platoon fixed and event has no particular, get platoon wise recruit data
                if (!empty($eventInfo) && $eventInfo->particular != '1') {
                    $recruitArr = $this->getRecruit($request->batch_id, $request->term_id, $moduleSubjectInfo->module_id, $moduleSubjectInfo->subject_id, $request->event_id, $request->particular_id
                            , $platoonInfo->id);

//                    echo '<pre>';
//                    print_r($recruitArr->toArray());exit;
//
                    if (!empty($recruitArr)) {

                        // 6 = Bayonet Fighting Event
                        $bayonetFightingEvent = Event::where('id', $request->event_id)
                                        ->where('course_parameter_id', 6)->first();
                        // '8' => 'Boxing/Taekwondo/Karate',
                        $boxingCourseEvent = Event::where('id', $request->event_id)
                                        ->where('course_parameter_id', 8)->first();

                        // End Course parameter check
                        $viewRecruit = view('assignMks.showRecruit', compact('recruitArr', 'bayonetFightingEvent', 'boxingCourseEvent', 'eventWtInfo'))->render();
                    }
                }
            } else {
                //if multiple platoon than execute this operation
                foreach ($platoonArr as $platoon) {
                    $platoonList[$platoon['id']] = $platoon['name'];
                }
                $platoonList = ['0' => __('label.SELECT_PLATOON_OPT')] + $platoonList;
            }
            $viewPlatoon = view('assignMks.showPlatoon', compact('platoonInfo', 'platoonList'))->render();
        }
        return response()->json(['viewParticular' => $viewParticular, 'viewPlatoon' => $viewPlatoon, 'viewRecruit' => $viewRecruit
                    , 'moduleId' => $moduleId, 'subjectId' => $subjectId, 'viewTrade' => $viewTrade]);
    }

    public function convertWeightforUI(Request $request) {
        $recruitMks = $request->achievedMarks;
        $eventPartWt = $request->eventPartWt;
        $eventPartMark = $request->eventPartMark;

        $error = [];
        try {
            $weight = (($eventPartWt * $recruitMks) / $eventPartMark);
            $realWeight4 = Helper::numberformatSpecial($weight, 4);
            $realWeight3 = Helper::numberformatSpecial($weight, 3);
            $realWeight2 = Helper::numberformatSpecial($weight, 2);
        } catch (\Exception $e) {
            $error['exception'] = $e->getMessage();
            return Response::json(array('success' => false, 'message' => $e->getMessage()), 401);
        }

        return response()->json(['realWeight4' => $realWeight4, 'realWeight3' => $realWeight3, 'realWeight2' => $realWeight2]);
    }




    public function getTredeData(Request $request) {
        // empty variable
        $viewParticular = $viewPlatoon = $viewRecruit = $viewTrade = '';
        $platoonList = [];
        // get event info
        $eventInfo = Event::find($request->event_id);
        $tradeId = $request->trade_id;

        $tradeList = ['0' => __('label.SELECT_TRADE_OPT')] + Trade::where('status', '1')->orderBy('order', 'asc')
                        ->pluck('name', 'id')->toArray();
        $viewTrade = view('assignMks.showTrade', compact('tradeList', 'tradeId'))->render();

        $particularIdArr = ParticularWtDistr::where('batch_id', $request->batch_id)
                        ->where('center_id', 1 )
                        ->where('trade_id', $request->trade_id)
                        ->pluck('particular_id')->toArray();

        $particularList = TermToParticular::join('particular', 'particular.id', '=', 'term_to_particular.particular_id')
                ->where('term_to_particular.batch_id', $request->batch_id)
                ->where('term_to_particular.center_id', 1 )
                ->where('term_to_particular.term_id', $request->term_id)
                ->where('term_to_particular.event_id', $request->event_id)
                ->whereIn('term_to_particular.particular_id', $particularIdArr);
        $particularList = $particularList->pluck('particular.name', 'particular.id')->toArray();
        if (!empty($particularList)) {
            $particularList = ['0' => __('label.SELECT_PARTICULAR_OPT')] + $particularList;
            $viewParticular = view('assignMks.showParticular', compact('particularList'))->render();
        }

        //get assigned event wise module and subject
        $moduleSubjectInfo = EventWtDistr::where('batch_id', $request->batch_id)->where('event_id', $request->event_id)
                ->first();
        $moduleId = $subjectId = '';
        if (!empty($moduleSubjectInfo)) {
            $moduleId = $moduleSubjectInfo->module_id;
            $subjectId = $moduleSubjectInfo->subject_id;
        }

        // get platoon list, thats Pl Cmdr allready assigned
        $platoonArr = PlCmdrToPlatoon::join('platoon', 'platoon.id', '=', 'pl_cmdr_to_platoon.platoon_id')
                ->where('pl_cmdr_to_platoon.batch_id', $request->batch_id)
                ->where('pl_cmdr_to_platoon.center_id', 1 )
                ->where('pl_cmdr_to_platoon.term_id', $request->term_id)
                ->where('pl_cmdr_to_platoon.pl_cmdr_id', Auth::user()->id)
                ->select('platoon.id', 'platoon.name')
                ->get();

        if (!$platoonArr->isEmpty()) {
            if (count($platoonArr) == 1) {

            } else {
                //if multiple platoon than execute this operation
                foreach ($platoonArr as $platoon) {
                    $platoonList[$platoon['id']] = $platoon['name'];
                }
                $platoonList = ['0' => __('label.SELECT_PLATOON_OPT')] + $platoonList;
            }
            if (!empty($platoonList)) {
                $viewPlatoon = view('assignMks.showPlatoon', compact('platoonInfo', 'platoonList'))->render();
            }
        }
        return response()->json(['viewParticular' => $viewParticular, 'viewPlatoon' => $viewPlatoon
                    , 'moduleId' => $moduleId, 'subjectId' => $subjectId, 'viewTrade' => $viewTrade]);
    }

    public function getRecruitInfo(Request $request) {
        $recruitArr = $this->getRecruit($request->batch_id, $request->term_id, $request->module_id, $request->subject_id, $request->event_id
                , $request->particular_id, $request->platoon_id, $request->trade_id);



        // 6 = Bayonet Fighting Event
        $bayonetFightingEvent = Event::where('id', $request->event_id)
                        ->where('course_parameter_id', 6)->first();
        // '8' => 'Boxing/Taekwondo/Karate',
        $boxingCourseEvent = Event::where('id', $request->event_id)
                        ->where('course_parameter_id', 8)->first();

        // End Course parameter check

        $viewRecruit = view('assignMks.showRecruit', compact('request', 'recruitArr', 'bayonetFightingEvent', 'boxingCourseEvent'))->render();
        return response()->json(['viewRecruit' => $viewRecruit]);
    }

    //remove all marks
    public function removeAllMarks(Request $request) {
//        echo '<pre>';
//        print_r($request->all());
//        exit;
        $particularId = (!empty($request->particular_id) && $request->particular_id != 0) ? $request->particular_id : null;
        $deleteMarking = Marking::where('batch_id', $request->batch_id)->where('term_id', $request->term_id)
                        ->where('module_id', $request->module_id)->where('subject_id', $request->subject_id)
                        ->where('event_id', $request->event_id)->where('particular_id', $particularId)
                        ->where('platoon_id', $request->platoon_id)->delete();

        if ($deleteMarking) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.MARK_NOT_PUT')), 401);
        }
    }

    public function markSave(Request $request) {



        $platoonInfo = Platoon::find($request->platoon_id);

        $recruitArr = $request->recruit_id;
        $recruitNoArr = $request->recruit_number;
        $markArr = $request->mark;
        $weightArr = $request->weight;
        $weightTwoArr = $request->weight_2;
        $remarksArr = $request->remarks_id;
        $completedMinuteArr = $request->completed_in_minute;
        $physicalArr = $request->physical_id;
        $mentalArr = $request->mental_id;
        $statelArr = $request->state_id;
        $overallStdArr = $request->overall_std_id;
        $module = $request->module_id;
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
            $i = 1;
            foreach ($recruitArr as $recruitId) {
                $rules['mark.' . $recruitId] = 'required|numeric';
                $rules['remarks_id.' . $recruitId] = 'required|not_in:0';
                if (!empty($completedMinuteArr)) {
                    $rules['completed_in_minute.' . $recruitId] = 'required|numeric';
                }

                if (!empty($physicalArr)) {
                    $rules['physical_id.' . $recruitId] = 'required|not_in:0';
                    $rules['mental_id.' . $recruitId] = 'required|not_in:0';
                    $rules['state_id.' . $recruitId] = 'required|not_in:0';
                    $rules['overall_std_id.' . $recruitId] = 'required|not_in:0';
                }


                $messages['mark.' . $recruitId . '.required'] = 'Recruit No ' . $recruitNoArr[$recruitId] . ' ' . __("label.MARK_NOT_PUT");
                $messages['remarks_id.' . $recruitId . '.not_in'] = 'Recruit No ' . $recruitNoArr[$recruitId] . ' ' . __("label.REMARKS_NOT_SET");
                if (!empty($completedMinuteArr)) {
                    $messages['completed_in_minute.' . $recruitId . '.required'] = 'Recruit No ' . $recruitNoArr[$recruitId] . ' ' . __("label.MINUTE_NOT_SET");
                }

                if (!empty($physicalArr)) {
                    $messages['physical_id.' . $recruitId . '.not_in'] = 'Recruit No ' . $recruitNoArr[$recruitId] . ' ' . __("label.PHYSICAL_FITNESS_NOT_SET");
                    $messages['mental_id.' . $recruitId . '.not_in'] = 'Recruit No ' . $recruitNoArr[$recruitId] . ' ' . __("label.MENTAL_COURAGE_NOT_SET");
                    $messages['state_id.' . $recruitId . '.not_in'] = 'Recruit No ' . $recruitNoArr[$recruitId] . ' ' . __("label.STATE_NOT_SET");
                    $messages['overall_std_id.' . $recruitId . '.not_in'] = 'Recruit No ' . $recruitNoArr[$recruitId] . ' ' . __("label.OVERALL_STANDARD_NOT_SET");
                }
                $i++;
            }
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
            }
        }
        //start transation
        // DB::beginTransaction();
        // $result = DB::transaction(function () use ($request, $module, $subject, $recruitArr, $markArr,$weightArr,$remarksArr  ) {
        try {
            // DB::beginTransaction();
            $data = [];
            $i = 0;
            if (!empty($recruitArr)) {
                foreach ($recruitArr as $recruitId) {
                    $data[$i]['batch_id'] = $request->batch_id;
                    $data[$i]['center_id'] = 1 ;
                    $data[$i]['term_id'] = $request->term_id;
                    $data[$i]['module_id'] = $module;
                    $data[$i]['subject_id'] = $subject;
                    $data[$i]['event_id'] = $request->event_id;
                    $data[$i]['particular_id'] = $request->particular_id;
                    $data[$i]['platoon_id'] = $request->platoon_id;
                    $data[$i]['recruit_id'] = $recruitId;
                    $data[$i]['mark'] = $markArr[$recruitId] ?? null;

                    //if($recruitId == '175'){
                    //	echo Helper::numberformatSpecial($weightArr[$recruitId]);
                    //	exit;
                    //}

                    $data[$i]['weight'] = $weightArr[$recruitId] ?? null;
                    $data[$i]['remarks_id'] = $remarksArr[$recruitId] ?? null;
                    $data[$i]['completed_in_minute'] = $completedMinuteArr[$recruitId] ?? null;
                    //for needed boxing events and corese report
                    $data[$i]['physical_id'] = !empty($physicalArr[$recruitId]) ? $physicalArr[$recruitId] : null;
                    $data[$i]['mental_id'] = !empty($mentalArr[$recruitId]) ? $mentalArr[$recruitId] : null;
                    $data[$i]['state_id'] = !empty($statelArr[$recruitId]) ? $statelArr[$recruitId] : null;
                    $data[$i]['overall_std_id'] = !empty($overallStdArr[$recruitId]) ? $overallStdArr[$recruitId] : null;
                    //for needed boxing events and corese report
                    $data[$i]['updated_at'] = date('Y-m-d H:i:s');
                    $data[$i]['updated_by'] = Auth::user()->id;
                    $i++;
                }
            }
            Marking::where(['batch_id' => $request->batch_id, 'center_id' => 1 ,
                        'term_id' => $request->term_id, 'module_id' => $module, 'subject_id' => $subject,
                        'event_id' => $request->event_id, 'particular_id' => $request->particular_id, 'platoon_id' => $request->platoon_id])
                    ->delete();
            // Insert recruit of that section to give marks later for this batch
            if (count($data) > 0) {
                Marking::insert($data);
                if (isset($request->submit_to_oic)) {
                    if (!empty($request->particular_id)) {
                        $particularData = new ParticularMarkingLock;
                        $particularData->batch_id = $request->batch_id;
                        $particularData->center_id = 1 ;
                        $particularData->term_id = $request->term_id;
                        $particularData->module_id = $module;
                        $particularData->subject_id = $subject;
                        $particularData->event_id = $request->event_id;
                        $particularData->particular_id = $request->particular_id;
                        $particularData->platoon_id = $request->platoon_id;
                        $particularData->status = '1';
                        $particularData->locked_at = date('Y-m-d H:i:s');
                        $particularData->locked_by = Auth::user()->id;
                        $particularData->save();
                    } else {
                        $eventData = new EventMarkingLock;
                        $eventData->batch_id = $request->batch_id;
                        $eventData->center_id = 1 ;
                        $eventData->term_id = $request->term_id;
                        $eventData->module_id = $module;
                        $eventData->subject_id = $subject;
                        $eventData->event_id = $request->event_id;
                        $eventData->platoon_id = $request->platoon_id;
                        $eventData->status = '1';
                        $eventData->locked_at = date('Y-m-d H:i:s');
                        $eventData->locked_by = Auth::user()->id;
                        $eventData->save();
                    }
                    return Response::json(['success' => true, 'message' => $platoonInfo->name . " " . __('label.SUBMITTED_TO_OIC')], 200);
                } elseif ($request->save_as_draft == 1) {
                    return Response::json(['save_as_draft' => '1', 'success' => true], 200);
                }
            } else {
                return Response::json(array('success' => false, 'message' => __('label.MARK_NOT_PUT')), 401);
            }
            // DB::commit();
        } catch (\Exception $e) {
            // DB::rollback();
            // show internal error for getMessage();
            // print_r($e->getMessage());
            // echo '<pre>';
            // print_r($e->getMessage());
            // exit;
            return Response::json(array('success' => false, 'message' => __('label.NO_MARK_HAS_BEEN_SAVED')), 401);
        }
        // If we reach here, then
        // data is valid and working.
        // Commit the queries!
        // DB::commit();
        // });
        // redirect the page
        // return $result;
    }

    public function unlockRequest(Request $request) {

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
            return Response::json(['success' => true, 'message' => __('label.UNLOCK_REQUEST_HAS_BEEN_SENT_TO_OIC')], 200);
        }
    }

    // this function reuse with this controller
    private function getTerm($batchId = null) {
        //get batch wise term
//        $termInformation = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
//                        ->where('term_to_batch.center_id', Auth::user()->center_id)
//                        ->where('term_to_batch.batch_id', $batchId)
//                        ->where('term_to_batch.status', '1')
//                        ->select('term.name', 'term.id')->first();

        $termArr = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
                        ->join('pl_cmdr_to_platoon', function($join) use($batchId) {
                            $join->on('pl_cmdr_to_platoon.batch_id', '=', 'term_to_batch.batch_id')
                            ->on('pl_cmdr_to_platoon.center_id', '=', 'term_to_batch.center_id')
                            ->on('pl_cmdr_to_platoon.term_id', '=', 'term_to_batch.term_id')
                            ->where('pl_cmdr_to_platoon.center_id', 1 )
                            ->where('pl_cmdr_to_platoon.pl_cmdr_id', Auth::user()->id)
                            ->where('pl_cmdr_to_platoon.batch_id', $batchId);
                        })
                        ->orderBy('term.order', 'asc')
                        ->pluck('term.name', 'term.id')->toArray();


        $termList = ['0' => __('label.SELECT_TERM_OPT')] + $termArr;
        return $termInfo = !empty($termArr) ? $termList : __('label.NO_TERM_FOUND');
    }

    // this function reuse with this controller
    private function getEvent($batchId = null, $termId = null) {
        $eventList = [];
        //get batch wise module and subject
        $eventList = TermToEvent::join('event', 'event.id', '=', 'term_to_event.event_id')
                        ->where('term_to_event.batch_id', $batchId)
                        ->where('term_to_event.center_id', 1 )
                        ->where('term_to_event.term_id', $termId)
                        ->pluck('event.name', 'event.id')->toArray();
        return $eventInfo = !empty($eventList) ? $eventList : []; //__('label.TERM_TO_EVENT_NOT_ASSIGNED');
    }

    // this function reuse with this controller
    private function getRecruit($batchId = null, $termId = null, $moduleId = null, $subjectId = null, $eventId = null, $particularId = null, $platoonId = null, $tradeId = null) {

        $eventInfo = Event::find($eventId);
        $platoonInfo = Platoon::find($platoonId);
        $moduleInfo = Module::find($moduleId);
        $subjectInfo = Subject::find($subjectId);

        if (empty($particularId)) {
            $eventPartWtInfo = EventWtDistr::where('batch_id', $batchId)
                    ->where('module_id', $moduleId)
                    ->where('subject_id', $subjectId)
                    ->where('event_id', $eventId)
                    ->first();
        } else {
            $eventPartWtInfo = ParticularWtDistr::where('batch_id', $batchId)
                    ->where('center_id', 1 )
                    ->where('module_id', $moduleId)
                    ->where('subject_id', $subjectId)
                    ->where('event_id', $eventId)
                    ->where('particular_id', $particularId)
                    ->first();
        }

        $recruitIdArr = RecruitToTrade::where('batch_id', $batchId)
                        ->where('center_id', 1 )
                        ->where('trade_id', $tradeId)
                        ->pluck('recruit_id')->toArray();

        $recruitArr = RecruitToPlatoon::join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
                ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->where('recruit_to_platoon.batch_id', $batchId)
                ->where('recruit_to_platoon.center_id', 1 )
                ->where('recruit_to_platoon.term_id', $termId)
                ->where('recruit_to_platoon.platoon_id', $platoonId);

        if (!empty($tradeId)) {
            $recruitArr = $recruitArr->whereIn('recruit_to_platoon.recruit_id', $recruitIdArr);
        }
        $recruitArr = $recruitArr->where('recruit.status', '1')
                ->where('recruit.drop_status', '0')
                ->select('recruit.*', 'arms_service.code as arms_service')
                ->orderBy('recruit.recruit_no')
                ->get();



        $remarksList = ['1' => __('label.PASS'), '2' => __('label.FAIL'), '3' => __('label.ABSENT'), '4' => __('label.HOSPITALIZED'),'5'=>__('label.NOT_ATTEND')];

        // needed for boxing Compatation event
        $valueArr = ['1' => __('label.GOOD'), '2' => __('label.SATISFACTORY'), '3' => __('label.NEED_DEVELOPMENT')];

        $physialFitnessList = ['0' => __('label.SELECT_PHYSICAL_FITNESS_OPT')] + $valueArr;
        $mentalCourageList = ['0' => __('label.SELECT_MENTAL_COURAGE_OPT')] + $valueArr;
        $stateList = ['0' => __('label.SELECT_STATE_OPT'), '1' => __('label.WINNER'), '2' => __('label.VANQUISHED')];
        $overallStandardList = ['0' => __('label.SELECT_OVERALL_STANDARD_OPT')] + $valueArr;
        // needed for boxing Compatation event
        // get previous data
        $prevDataArr = Marking::where('batch_id', $batchId)
                ->where('center_id', 1 )
                ->where('term_id', $termId)
                ->where('module_id', $moduleId)
                ->where('subject_id', $subjectId)
                ->where('event_id', $eventId)
                ->where('particular_id', $particularId)
                ->where('platoon_id', $platoonId)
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
                $previousDataArr['completed_in_minute'][$item->recruit_id] = $item->completed_in_minute;
                //needed course report & Boxing Event
                $previousDataArr['physical_id'][$item->recruit_id] = $item->physical_id;
                $previousDataArr['mental_id'][$item->recruit_id] = $item->mental_id;
                $previousDataArr['state_id'][$item->recruit_id] = $item->state_id;
                $previousDataArr['overall_std_id'][$item->recruit_id] = $item->overall_std_id;
                //needed course report & Boxing Event
                $positionArr[$item->mark] = $i;
            }//EOF-foreach
        }//EOF - if prevDataArr is set
        //exit;




        if (empty($particularId)) {
            $lockInfo = EventMarkingLock::leftjoin('users', 'users.id', '=', 'event_marking_lock.locked_by')
                    ->join('rank', 'rank.id', '=', 'users.rank_id')
                    ->where('event_marking_lock.batch_id', $batchId)
                    ->where('event_marking_lock.center_id', 1 )
                    ->where('event_marking_lock.term_id', $termId)
                    ->where('event_marking_lock.module_id', $moduleId)
                    ->where('event_marking_lock.subject_id', $subjectId)
                    ->where('event_marking_lock.event_id', $eventId)
                    ->where('event_marking_lock.platoon_id', $platoonId)
                    ->select('event_marking_lock.*', 'users.full_name', 'users.official_name', 'rank.code as rank')
                    ->first();
        } else {
            $lockInfo = ParticularMarkingLock::leftjoin('users', 'users.id', '=', 'particular_marking_lock.locked_by')
                    ->join('rank', 'rank.id', '=', 'users.rank_id')
                    ->where('particular_marking_lock.batch_id', $batchId)
                    ->where('particular_marking_lock.center_id', 1 )
                    ->where('particular_marking_lock.term_id', $termId)
                    ->where('particular_marking_lock.module_id', $moduleId)
                    ->where('particular_marking_lock.subject_id', $subjectId)
                    ->where('particular_marking_lock.event_id', $eventId)
                    ->where('particular_marking_lock.particular_id', $particularId)
                    ->where('particular_marking_lock.platoon_id', $platoonId)
                    ->select('particular_marking_lock.*', 'users.full_name', 'users.official_name', 'rank.code as rank')
                    ->first();
        }//EOF-If Particular is set

        $remarksArr = $this->remarksArr;
        $valuesArr = $this->valuesArr;
        $resultArr = $this->resultArr;
        return $targetArr = ['recruit' => $recruitArr, 'remarks' => $remarksList, 'eventPartWt' => $eventPartWtInfo, 'prevDataArr' => $previousDataArr,
            'lockInfo' => $lockInfo, 'remarksArr' => $remarksArr, 'eventInfo' => $eventInfo, 'platoonInfo' => $platoonInfo, 'positionArr' => $positionArr
            , 'moduleInfo' => $moduleInfo, 'subjectInfo' => $subjectInfo, 'ovearllStArr' => $overallStandardList
            , 'physicalArr' => $physialFitnessList, 'mentalArr' => $mentalCourageList, 'stateArr' => $stateList
            , 'valuesArr' => $valuesArr, 'resultArr' => $resultArr];
    }

}
