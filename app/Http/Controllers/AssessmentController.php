<?php

namespace App\Http\Controllers;

use App\Models\CellToSubject;
use App\Models\Company;
use App\Models\CompanyInstObservationMarkingLock;
use App\Models\CompanyToPlatoon;
use App\Models\Event;
use App\Models\EventMarkingLock;
use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\Module;
use App\Models\MutualAssessmentMarkingLock;
use App\Models\ParticularMarkingLock;
use App\Models\ParticularWtDistr;
use App\Models\Platoon;
use App\Models\PlatoonInstObservationMarkingLock;
use App\Models\PlatoonToBatch;
use App\Models\Recruit;
use App\Models\RecruitBatch;
use App\Models\RecruitToPlatoon;
use App\Models\RecruitToTrade;
use App\Models\Subject;
use App\Models\SubjectWtDistr;
use App\Models\Term;
use App\Models\TermToBatch;
use App\Models\TermToEvent;
use App\Models\TermToParticular;
use App\Models\Trade;
use App\Models\TrainingCell;
use App\Models\TrainingYear;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;

class AssessmentController extends Controller
{
    private $remarksArr = [
        1 => ['remarks' => 'Pass', 'label' => 'success', 'primary' => 'text-white'], 2 => ['remarks' => 'Fail', 'label' => 'danger', 'primary' => 'text-white'], 3 => ['remarks' => 'Absent', 'label' => 'primary', 'primary' => 'text-white'], 4 => ['remarks' => 'CMH', 'label' => 'warning', 'primary' => 'text-white'], 5 => ['remarks' => 'Not Attend', 'label' => 'warning', 'primary' => 'text-white'],
        6=>['remarks'=>'TMC','label'=>'warning','primary'=>'text-white'],7=>['remarks'=>'Attn C','label'=>'default','primary'=>'text-white'],8=>['remarks'=>'Attn B','label'=>'default','primary'=>'text-white'],9=>['remarks'=>'PPGF','label'=>'info','primary'=>'text-white'],10=>['remarks'=>'OSL/AWOL','label'=>'warning','primary'=>'text-white'],11=>['remarks'=>'COMD','label'=>'info','primary'=>'text-white'],
        12=>['remarks'=>'Leave','label'=>'danger','primary'=>'text-white']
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
        //get only active training year
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();

        $subjectList =  $termList = [];
        $moduleInfo = $subjectInfo = $moduleId =  '';
        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.EVENT_ASSESSMENT');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }
        $activeBatchInfo = RecruitBatch::where('status', '1')
            ->where('training_year_id', $activeTrainingYearInfo->id)->first();

        $activeTermInfo = TermToBatch::join('term', 'term.id', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $activeBatchInfo->id)
            ->where('term_to_batch.active', '1')
            ->select('term.name', 'term.id')->first();
        $userGroupId = Auth::user()->group_id;


        // get subject list for Trg Cell Oic/ Trg Cell Clerk
        if ($userGroupId == '4' || $userGroupId == '10') {
            $subjectList = ['0' => __('label.SELECT_SUBJECT_OPT')] + Subject::join('cell_to_subject', 'cell_to_subject.subject_id', 'subject.id')
                ->where('cell_to_subject.batch_id', $activeBatchInfo->id)
                ->orderBy('subject.order', 'ASC')
                ->pluck('subject.name', 'subject.id')->toArray();
        } else if ($userGroupId == '8' || $userGroupId == '11') {

            $query = TrainingCell::join('executor_to_cell', 'executor_to_cell.cell_id', 'training_cell.id');
            if ($userGroupId == '8') {
                $query =  $query->where('executor_to_cell.cell_oic_id', Auth::user()->id);
            } else if ($userGroupId == '11') {
                $query =  $query->where('executor_to_cell.cell_clk_id', Auth::user()->id);
            }
            $cellInfo = $query->select('training_cell.name', 'training_cell.id')->first();

            $subjectInfo = Subject::join('cell_to_subject', 'cell_to_subject.subject_id', 'subject.id')
                ->where('cell_to_subject.batch_id', $activeBatchInfo->id)
                ->where('cell_to_subject.cell_id', $cellInfo->id)
                ->select('subject.name', 'subject.id')->first();

            $moduleInfo = SubjectWtDistr::join('module', 'module.id', 'subject_wt_distr.module_id')
                ->where('subject_wt_distr.subject_id', $subjectInfo->id)
                ->select('module.name', 'module.id')
                ->first();

            //for return only module id
            if (!empty($moduleInfo)) {
                $moduleId = $moduleInfo->id;
            }
            $termList = ['0' => __('label.SELECT_TERM_OPT')] + Term::join('term_to_batch', 'term_to_batch.term_id', 'term.id')->where('term_to_batch.batch_id',  $activeBatchInfo->id)
                ->pluck('term.name', 'term.id')->toArray();
        }

        return view('assessment.index', compact('activeTrainingYearInfo', 'activeBatchInfo', 'termList', 'subjectInfo', 'subjectList', 'moduleId', 'activeTermInfo'));
    }

    public function  getTerm(Request $request)
    {
        // declare empty variable and empty array
        $termView = $moduleInfo = $moduleId = '';


        //get Module Info for selected subject
        if (empty($request->moduleId)) {
            $moduleInfo = SubjectWtDistr::join('module', 'module.id', 'subject_wt_distr.module_id')
                ->where('subject_wt_distr.subject_id', $request->subject_id)
                ->select('module.name', 'module.id')
                ->first();
        }

        //for return only module id
        if (!empty($moduleInfo)) {
            $moduleId = $moduleInfo->id;
        }
        $termList = ['0' => __('label.SELECT_TERM_OPT')] + Term::join('term_to_batch', 'term_to_batch.term_id', 'term.id')->where('term_to_batch.batch_id',  $request->batch_id)
            ->pluck('term.name', 'term.id')->toArray();

        // get batch and center wise active termInfo
        if (!empty($termList)) {
            $termView = view('assessment.showTerm', compact('termList'))->render();
        }

        return response()->json(['termView' => $termView, 'moduleId' => $moduleId]);
    }
    public function getEvent(Request $request)
    {
        $moduleInfo = $moduleId = '';
        if (empty($request->moduleId)) {
            $moduleInfo = SubjectWtDistr::join('module', 'module.id', 'subject_wt_distr.module_id')
                ->where('subject_wt_distr.subject_id', $request->subject_id)
                ->select('module.name', 'module.id')
                ->first();
        }

        if (!empty($moduleInfo)) {
            $moduleId = $moduleInfo->id;
        }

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

        $eventView = view('assessment.showEvent', compact('eventListArr'))->render();
        return response()->json(['eventView' => $eventView, 'moduleId' => $moduleId]);
    }


    public function getRectId(Request $request)
    {
        $batchId = $request->batch_id;
        $chestNoArr = $request->chest_arr;

        $rectIdArr = Recruit::where('batch_id', $batchId)->whereIn('recruit.army_no', $chestNoArr)
            ->pluck('id', 'army_no')->toArray();

        return response($rectIdArr);
    }

    public function getData(Request $request)
    {
      // empty variable
        $viewParticular = $eventWtInfo = $viewPlatoon = $viewRecruit = $viewTrade = $viewCompany = '';
        $platoonList = [];
        $companyList = [];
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
                ->where('term_to_particular.center_id', 1)
                ->where('term_to_particular.term_id', $request->term_id)
                ->where('term_to_particular.event_id', $request->event_id)
                ->pluck('particular.name', 'particular.id')->toArray();
            if (!empty($particularList)) {
                $particularList = ['0' => __('label.SELECT_PARTICULAR_OPT')] + $particularList;
                $viewParticular = view('assessment.showParticular', compact('particularList'))->render();
            }
        }
        if (!empty($eventInfo) && $eventInfo->particular != '1') {
            $recruitArr = $this->getRecruit($request->batch_id, $request->term_id, $request->module_id, $request->subject_id, $request->event_id, $request->particular_id);

            //                    echo '<pre>';
            //                    print_r($recruitArr->toArray());exit;
            //

            if (!empty($recruitArr)) {

                // 6 = Bayonet Fighting Event
                // $bayonetFightingEvent = Event::where('id', $request->event_id)
                //     ->where('course_parameter_id', 6)->first();
                // // '8' => 'Boxing/Taekwondo/Karate',
                // $boxingCourseEvent = Event::where('id', $request->event_id)
                //     ->where('course_parameter_id', 8)->first();

                // End Course parameter check
                $viewRecruit = view('assessment.showRecruit', compact('recruitArr', 'eventWtInfo', 'request'))->render();
            }
            //get platoon list
       
             $viewPlatoon =$this->getPlatoon($request->batch_id);


            $companyList = $this->getCompany($request->batch_id);
            if (!empty($companyList)) {
                $viewCompany = view('assessment.showCompany', compact('companyList'))->render();
            }
        }
        return response()->json([
            'viewParticular' => $viewParticular, 'viewPlatoon' => $viewPlatoon, 'viewCompany' => $viewCompany, 'viewRecruit' => $viewRecruit, 'moduleId' => $request->module_id, 'subjectId' => $request->subject_id, 'viewTrade' => $viewTrade
        ]);
    }
    // this function reuse with this controller
    private function getRecruit($batchId = null, $termId = null, $moduleId = null, $subjectId = null, $eventId = null, $particularId = null, $platoonId = null, $companyId = null)
    {

        $eventInfo = Event::find($eventId);
        $platoonInfo = Platoon::find($platoonId);
        $companyInfo = Company::find($companyId);
        $moduleInfo = Module::find($moduleId);
        $subjectInfo = Subject::find($subjectId);
        $eventPartWtInfo = '';
        if (empty($particularId)) {
            $eventPartWtInfo = EventWtDistr::where('batch_id', $batchId)
                ->where('module_id', $moduleId)
                ->where('subject_id', $subjectId)
                ->where('event_id', $eventId)
                ->first();
        } else {
            $eventPartWtInfo = ParticularWtDistr::where('batch_id', $batchId)
                ->where('center_id', 1)
                ->where('module_id', $moduleId)
                ->where('subject_id', $subjectId)
                ->where('event_id', $eventId)
                ->where('particular_id', $particularId)
                ->first();
        }

        $recruitIdArr = RecruitToTrade::where('batch_id', $batchId)
            ->where('center_id', 1)
            ->pluck('recruit_id')->toArray();

        $recruitArr = RecruitToPlatoon::join('company_to_platoon', 'company_to_platoon.platoon_id', 'recruit_to_platoon.platoon_id')
            ->join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
            ->join('arms_service', 'arms_service.id', 'recruit.arms_svc_id')
            ->where('recruit_to_platoon.batch_id', $batchId)
            ->where('recruit_to_platoon.center_id', 1)
            ->where('recruit_to_platoon.term_id', $termId)
            ->when($companyId, function ($collection, $companyId) {
                $collection->where('company_to_platoon.company_id', $companyId);
            })
            ->when($platoonId, function ($collection, $platoonId) {
                $collection->where('recruit_to_platoon.platoon_id', $platoonId);
            })->where('recruit.status', '1')
            ->where('recruit.drop_status', '0')
            ->select('recruit.*', 'arms_service.code as arms_service')
            ->orderBy('recruit.army_no')
            ->get();

        $remarksList = ['1' => __('label.PASS'), '2' => __('label.FAIL'), '3' => __('label.ABSENT'), '4' => __('label.HOSPITALIZED'), '5' => __('label.NOT_ATTEND'),'6'=>__('label.TMC'),'7'=>__('label.ATTN_C'),'8'=>__('label.ATTN_B'),'9'=>__('label.PPGF'),'10'=>__('label.OSL_AWOL'),'11'=>__('label.COMD'),'12'=>__('label.LEAVE')];

        // needed for boxing Compatation event
        $valueArr = ['1' => __('label.GOOD'), '2' => __('label.SATISFACTORY'), '3' => __('label.NEED_DEVELOPMENT')];

        $physialFitnessList = ['0' => __('label.SELECT_PHYSICAL_FITNESS_OPT')] + $valueArr;
        $mentalCourageList = ['0' => __('label.SELECT_MENTAL_COURAGE_OPT')] + $valueArr;
        $stateList = ['0' => __('label.SELECT_STATE_OPT'), '1' => __('label.WINNER'), '2' => __('label.VANQUISHED')];
        $overallStandardList = ['0' => __('label.SELECT_OVERALL_STANDARD_OPT')] + $valueArr;
        // needed for boxing Compatation event
        // get previous data
        $prevDataArr = Marking::where('batch_id', $batchId)
            ->where('center_id', 1)
            ->where('term_id', $termId)
            ->where('module_id', $moduleId)
            ->where('subject_id', $subjectId)
            ->where('event_id', $eventId)
            ->where('particular_id', $particularId)
            // ->where('platoon_id', $platoonId)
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
            } //EOF-foreach
        } //EOF - if prevDataArr is set
        //exit;
        if (empty($particularId)) {
            $lockInfo = EventMarkingLock::leftjoin('users', 'users.id', '=', 'event_marking_lock.locked_by')
                ->join('rank', 'rank.id', '=', 'users.rank_id')
                ->where('event_marking_lock.batch_id', $batchId)
                ->where('event_marking_lock.center_id', 1)
                ->where('event_marking_lock.term_id', $termId)
                ->where('event_marking_lock.module_id', $moduleId)
                ->where('event_marking_lock.subject_id', $subjectId)
                ->where('event_marking_lock.event_id', $eventId)
                // ->where('event_marking_lock.platoon_id', $platoonId)
                ->select('event_marking_lock.*', 'users.full_name', 'users.official_name', 'rank.code as rank')
                ->first();
        } else {
            $lockInfo = ParticularMarkingLock::leftjoin('users', 'users.id', '=', 'particular_marking_lock.locked_by')
                ->join('rank', 'rank.id', '=', 'users.rank_id')
                ->where('particular_marking_lock.batch_id', $batchId)
                ->where('particular_marking_lock.center_id', 1)
                ->where('particular_marking_lock.term_id', $termId)
                ->where('particular_marking_lock.module_id', $moduleId)
                ->where('particular_marking_lock.subject_id', $subjectId)
                ->where('particular_marking_lock.event_id', $eventId)
                ->where('particular_marking_lock.particular_id', $particularId)
                // ->where('particular_marking_lock.platoon_id', $platoonId)
                ->select('particular_marking_lock.*', 'users.full_name', 'users.official_name', 'rank.code as rank')
                ->first();

            // dd($lockInfo);
        } //EOF-If Particular is set




        $lockStatus1 = CompanyInstObservationMarkingLock::where('batch_id', $batchId)->where('center_id', 1)->where('term_id', $termId)->first();
        $lockStatus2 = PlatoonInstObservationMarkingLock::where('batch_id', $batchId)->where('center_id', 1)->where('term_id', $termId)->first();
        $lockStatus3 = MutualAssessmentMarkingLock::where('batch_id', $batchId)->where('center_id', 1)->where('term_id', $termId)->first();


        // $aa = (($lockStatus1) && ($lockStatus2))


        // dd($lockStatus1, $lockStatus2);
        // dd($aa);

        $remarksArr = $this->remarksArr;
        $valuesArr = $this->valuesArr;
        $resultArr = $this->resultArr;


        return $targetArr = [
            'recruit' => $recruitArr, 'remarks' => $remarksList, 'eventPartWt' => $eventPartWtInfo, 'prevDataArr' => $previousDataArr,
            'lockInfo' => $lockInfo, 'remarksArr' => $remarksArr, 'eventInfo' => $eventInfo, 'companyInfo' => $companyInfo, 'platoonInfo' => $platoonInfo,
            'positionArr' => $positionArr, 'moduleInfo' => $moduleInfo, 'subjectInfo' => $subjectInfo,
            'ovearllStArr' => $overallStandardList, 'physicalArr' => $physialFitnessList,
            'mentalArr' => $mentalCourageList, 'stateArr' => $stateList,
            'valuesArr' => $valuesArr, 'resultArr' => $resultArr,
            'lockStatus1' => $lockStatus1, 'lockStatus2' => $lockStatus2, 'lockStatus3' => $lockStatus3
        ];
    }
    public function getRecruitInfo(Request $request)
    {

        $platoonList = [];
        $viewPlatoon = '';
        $viewCompany = '';
        $recruitArr = $this->getRecruit(
            $request->batch_id,
            $request->term_id,
            $request->module_id,
            $request->subject_id,
            $request->event_id,
            $request->particular_id,
            $request->platoon_id,
            $request->company_id,
        );


        if (!empty($recruitArr)) {
            // 6 = Bayonet Fighting Event
            $bayonetFightingEvent = Event::where('id', $request->event_id)
                ->where('course_parameter_id', 6)->first();
            // '8' => 'Boxing/Taekwondo/Karate',
            $boxingCourseEvent = Event::where('id', $request->event_id)
                ->where('course_parameter_id', 8)->first();

            // End Course parameter check

            // dd($recruitArr['remarks']);
            $viewRecruit = view('assessment.showRecruit', compact('recruitArr', 'request'))->render();
        }


        if ($request->platoon_id) {
        } else {
            //get platoon list
            $viewPlatoon = $this->getPlatoon($request->batch_id, $request->company_id);
          
        }
        if (!$request->company_id) {
            //get platoon list
            $companyList = $this->getCompany($request->batch_id);
            if (!empty($companyList)) {
                $viewCompany = view('assessment.showCompany', compact('companyList'))->render();
            }
        }


        return response()->json(['viewRecruit' => $viewRecruit, 'viewPlatoon' => $viewPlatoon, 'viewCompany' => $viewCompany]);
    }
    public function getPlatoon($batchId = null,$companyId=null)
    {

        $platoonList = [];
        $viewPlatoon = [];

        if ($batchId != null) {
            $platoonList = ['0' => __('label.ALL_PLATOON')] + 
                PlatoonToBatch::join('platoon', 'platoon.id', 'platoon_to_batch.platoon_id')
                ->join('company_to_platoon','company_to_platoon.platoon_id','platoon.id')
                ->where('platoon_to_batch.batch_id', $batchId)
                ->when($companyId,function($query, $companyId){
                    return $query->where('company_to_platoon.company_id',$companyId) ;
                })
                ->where('platoon_to_batch.center_id', 1)
                ->pluck('platoon.name', 'platoon.id')->toArray();
        }

        if (!empty($platoonList)) {
            $viewPlatoon = view('assessment.showPlatoon', compact('platoonList'))->render();
        }

      return $viewPlatoon; 
             
    }
    public function getCompany($batchId = null)
    {
        $companyList = [];

        if ($batchId != null) {
            $companyList = ['0' => __('label.ALL_COMPANY')] + CompanyToPlatoon::join('company', 'company.id', 'company_to_platoon.company_id')
                ->where('company_to_platoon.batch_id', $batchId)
                ->where('company_to_platoon.center_id', 1)
                ->pluck('company.name', 'company.id')->toArray();
        }
        return $companyList;
    }
    public function markSave(Request $request)
    {
      
        $cellInfo = CellToSubject::where('subject_id', $request->subject_id)->first();
        $recruitArr = $request->recruit_id;
        $ChestNoArr = $request->chest_number;
        $markArr = $request->mark;
        $weightArr = $request->weight;
        $weightTwoArr = $request->weight_2;
        $remarksArr = $request->remarks_id;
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

                $messages['mark.' . $recruitId . '.required'] = 'Chest No ' . $ChestNoArr[$recruitId] . ' ' . __("label.MARK_NOT_PUT");
                $messages['remarks_id.' . $recruitId . '.not_in'] = 'Chest No ' . $ChestNoArr[$recruitId] . ' ' . __("label.REMARKS_NOT_SET");
                if (!empty($completedMinuteArr)) {
                    $messages['completed_in_minute.' . $recruitId . '.required'] = 'Chest No ' . $ChestNoArr[$recruitId] . ' ' . __("label.MINUTE_NOT_SET");
                }

                if (!empty($physicalArr)) {
                    $messages['physical_id.' . $recruitId . '.not_in'] = 'Chest No' . $ChestNoArr[$recruitId] . ' ' . __("label.PHYSICAL_FITNESS_NOT_SET");
                    $messages['mental_id.' . $recruitId . '.not_in'] = 'Chest No ' . $ChestNoArr[$recruitId] . ' ' . __("label.MENTAL_COURAGE_NOT_SET");
                    $messages['state_id.' . $recruitId . '.not_in'] = 'Chest No' . $ChestNoArr[$recruitId] . ' ' . __("label.STATE_NOT_SET");
                    $messages['overall_std_id.' . $recruitId . '.not_in'] = 'Chest No ' . $ChestNoArr[$recruitId] . ' ' . __("label.OVERALL_STANDARD_NOT_SET");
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

             //for enum type data

              $cellMark ='0';
              $trgCellMark ='0';

            if (Auth::user()->group_id == 8 || Auth::user()->group_id == 11) {
              $cellMark = '1';
            } else if (Auth::user()->group_id == 4 || Auth::user()->group_id == 10) {
             $trgCellMark = '1';
            }
            if (!empty($recruitArr)) {
                foreach ($recruitArr as $recruitId) {

                 
               // update recruit event/detail event mark if already exit or create if not exits. 

               //first argument check if the data exits 
               //if data exit then second argument update the data
               //if data not exit then new record insert with marge two argument
              $updateOrInsert=  Marking::updateOrInsert(['batch_id'=>$request->batch_id,'center_id'=>1,'term_id'=>$request->term_id,'module_id'=>$module,'subject_id'=>$subject,'event_id'=> $request->event_id,'particular_id'=>$request->particular_id,'recruit_id'=>$recruitId],
                  ['cell_id'=>$cellInfo->cell_id ?? null,'mark'=>$markArr[$recruitId] ?? null,'weight'=>$weightArr[$recruitId] ?? null,'remarks_id'=>$remarksArr[$recruitId] ?? null,'cell_mark'=>$cellMark,'trg_cell_mark'=>$trgCellMark,'updated_at'=>date('Y-m-d H:i:s'),'updated_by'=>Auth::user()->id]);

                }
            }

            // Insert recruit of that section to give marks later for this batch
            if ($updateOrInsert ) {
                if (isset($request->submit_to_oic)) {
                    if (!empty($request->particular_id)) {
                        $particularData = new ParticularMarkingLock;
                        $particularData->batch_id = $request->batch_id;
                        $particularData->center_id = 1;
                        $particularData->term_id = $request->term_id;
                        $particularData->module_id = $module;
                        $particularData->subject_id = $subject;
                        $particularData->event_id = $request->event_id;
                        $particularData->particular_id = $request->particular_id;
                        $particularData->cell_id = $cellInfo->cell_id ?? null;
                        $particularData->status = '1';
                        $particularData->locked_at = date('Y-m-d H:i:s');
                        $particularData->locked_by = Auth::user()->id;
                        $particularData->save();
                    } else {
                        $eventData = new EventMarkingLock;
                        $eventData->batch_id = $request->batch_id;
                        $eventData->center_id = 1;
                        $eventData->term_id = $request->term_id;
                        $eventData->module_id = $module;
                        $eventData->subject_id = $subject;
                        $eventData->event_id = $request->event_id;
                        $eventData->cell_id = $cellInfo->cell_id ?? null;
                        $eventData->status = '1';
                        $eventData->locked_at = date('Y-m-d H:i:s');
                        $eventData->locked_by = Auth::user()->id;
                        $eventData->save();
                    }
                    return Response::json(['success' => true, 'message' =>  __('label.LOCKED_AND_SUBMITTED_TO_OIC')], 200);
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
            return Response::json(array('success' => false, 'message' =>$e->getMessage()), 401);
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
