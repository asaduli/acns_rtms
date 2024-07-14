<?php

namespace App\Http\Controllers;
use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\PlCmdrToPlatoon;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use App\Models\TermToBatch;
use App\Models\TermToEvent;
use App\Models\Grade;
use App\Models\Division;
use App\Models\Profession;
use App\Models\Skill;
use App\Models\AcademicLevel;
use App\Models\Recruit;
use App\Models\Trade;
use App\Models\ArmsService;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class QueryBuilderReportController extends Controller {

    private $remarksArr = [1 => ['remarks' => 'Pass', 'label' => 'success', 'primary' => 'text-white']
        , 2 => ['remarks' => 'Fail', 'label' => 'danger', 'primary' => 'text-white']
        , 3 => ['remarks' => 'Absent', 'label' => 'primary', 'primary' => 'text-white']
        , 4 => ['remarks' => 'Hospitalized', 'label' => 'warning', 'primary' => 'text-white']];

    public function index(Request $request) {

        $centerList = $subjectList = $subjectMultiId = $eventMultiId = $recruitArr = [];
        $centerId = $chatTile = $trainingYearInfo = $eventSubArr = $groupList = $targetArr = '';

        $termList = array('0' => __('label.SELECT_TERM_OPT')) + TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
                                                                ->where('term_to_batch.batch_id', $request->batch_id)
                                                                ->pluck('term.name', 'term.id')
                                                                ->toArray();

        //SUBJECT LIST
        //get subject List before and after generate trendAnalysis
        $subjectList = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
                                    ->where('event_wt_distr.batch_id', $request->batch_id)
                                    ->orderBy('subject.order', 'asc')
                                    ->pluck('subject.name', 'subject.id')->toArray();
        if (!empty($request->subject_id)) {
            $subjectMultiId = explode(',', $request->subject_id);
        }
        $eventList = TermToEvent::join('event_wt_distr', 'event_wt_distr.event_id', '=', 'term_to_event.event_id')
                                ->join('event', 'event.id', '=', 'term_to_event.event_id')
                                ->where('term_to_event.batch_id', $request->batch_id)
                                ->when(!empty($subjectMultiId), function($query) use($subjectMultiId){
                                    $query->whereIn('event_wt_distr.subject_id', $subjectMultiId);
                                })
                                ->pluck('event.name', 'event.id')
                                ->toArray();

        // if (!empty($subjectMultiId)) {
        //     $eventList = $eventList->whereIn('event_wt_distr.subject_id', $subjectMultiId);
        // }
        // $eventList = $eventList->pluck('event.name', 'event.id')->toArray();

        if (!empty($request->event_id)) {
            $eventMultiId = explode(',', $request->event_id);
        }

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        // if (Auth::user()->group_id == '8') {
        //     $trainingYearInfo = TrainingYear::where('status', '1')->first();
        //     if (empty($trainingYearInfo)) {
        //         $void['header'] = __('label.PLATOON_WISE_RESULT_REPORT');
        //         $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
        //         return view('layouts.void', compact('void'));
        //     }
        //     //get assigned pl Cmdr wise batch
        //     $batchArr = PlCmdrToPlatoon::join('recruit_batch', 'recruit_batch.id', '=', 'pl_cmdr_to_platoon.batch_id')
        //                     ->where('recruit_batch.training_year_id', $trainingYearInfo->id)
        //                     ->where('pl_cmdr_to_platoon.center_id', Auth::user()->center_id)
        //                     ->where('pl_cmdr_to_platoon.pl_cmdr_id', Auth::user()->id)
        //                     ->orderBy('recruit_batch.id', 'desc')
        //                     ->select('recruit_batch.name', 'recruit_batch.id')
        //                     ->distinct()->get();
        //     $batchList = [];
        //     foreach ($batchArr as $batch) {
        //         $batchList[$batch['id']] = $batch['name'];
        //     }
        //     $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
        // } else {
        // }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)->where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();

        // profile array

        $profileArr = ['0' => __('label.SELECT_PROFILE_OPT')
                    , '1' => __('label.RECRUIT_TRADE')
                    , '2' => __('label.ALLOCATE_TRADE')
                    , '3' => __('label.ARMS_SVC')
                    , '4' => __('label.SKILL')
                    , '5' => __('label.DIV')
                    , '6' => __('label.ACADEMIC')
                    , '7' => __('label.GRADE')
                    , '8' => __('label.FAMILY')
                ];

        $allottedTradeList = Trade::pluck('name', 'id')->toArray();
        $armsSvcList = ArmsService::pluck('code', 'id')->toArray();
        $divList = Division::pluck('name', 'id')->toArray();
        $academicLevelList = AcademicLevel::where('status', '1')->pluck('name', 'id')->toArray();
        $gradeList = Grade::pluck('name', 'id')->toArray();
        $professionList = Profession::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();

        $skillList = Skill::where('status', '1')->pluck('name', 'id')->toArray();
        $gradeArr =         ['0' => __('label.SELECT_GRADE_OPT')]               + Grade::pluck('name', 'id')->toArray();
        $divArr =           ['0' => __('label.SELECT_DIV_OPT')]                 + Division::pluck('name', 'id')->toArray();
        $professionArr =    ['0' => __('label.SELECT_FAMILY_PROFESSION_OPT')]   + Profession::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $skillArr =         ['0' => __('label.SELECT_SKILL_OPT')]               + $skillList;
        $academicLevelArr = ['0' => __('label.SELECT_ACADEMIC_LEVEL_OPT')]      + AcademicLevel::where('status', '1')->pluck('name', 'id')->toArray();

        if ($request->generate == 'true') {

            $recruitArr = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                    ->leftJoin('rec_special_skill', 'rec_special_skill.recruit_id', '=', 'recruit.id')
                    ->leftJoin('rec_address', 'rec_address.recruit_id', '=', 'recruit.id')
                    ->leftJoin('rec_edu_level', 'rec_edu_level.recruit_id', '=', 'recruit.id')
                    ->leftJoin('rec_fm_member', 'rec_fm_member.recruit_id', '=', 'recruit.id')
                    ->leftJoin('recruit_to_trade', 'recruit_to_trade.recruit_id', '=', 'recruit.id')
                    ->leftJoin('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id')
                    ->leftJoin('center', 'center.id', '=', 'recruit.center_id')
                    ->when($request->batch_id, function($query) use($request){
                        $query->where('recruit.batch_id', '=', $request->batch_id);
                    })
                    ->when($request->recruit_trade, function($query) use($request){
                        $query->where('recruit.recruit_trade', '=', $request->recruit_trade);
                    })
                    ->when($request->skill_id, function($query) use($request){
                        $query->where('rec_special_skill.rec_skill_id', '=', $request->skill_id);
                    })
                    ->when($request->div_id, function($query) use($request){
                        $query->where('rec_address.permanent_division_id', $request->div_id);
                    })
                    ->when($request->academic_level_id, function($query) use($request){
                        $query->where('rec_edu_level.academic_level_id', $request->academic_level_id);
                    })
                    ->when($request->grade_id, function($query) use($request){
                        $query->where('rec_edu_level.grade_id', '>=', $request->grade_id);
                    })
                    ->when($request->profession_id, function($query) use($request){
                        $query->where('rec_fm_member.profession_id', $request->profession_id);
                    })
                    ->when($request->trade_id, function($query) use($request){
                        $query->where('recruit_to_trade.trade_id', $request->trade_id);
                    })
                    ->orderBy('recruit.recruit_no', 'asc')
                    ->pluck('recruit.full_name', 'recruit.id')
                    ->toArray();


            if (!empty($recruitArr)) {
                $name = 'recruit.recruit_trade';
                $markArr = Marking::join('event', 'event.id', '=', 'marking.event_id')
                        ->join('recruit', 'recruit.id', '=', 'marking.recruit_id')
                        ->where('marking.batch_id', $request->batch_id)
                        ->select('marking.*', 'recruit.recruit_trade', 'event.name as event_name')
                        ->when($request->profile_id == '2', function($query){
                            $query->join('recruit_to_trade', 'recruit_to_trade.recruit_id', 'recruit.id')
                                    ->join('trade', 'trade.id', '=', 'recruit_to_trade.trade_id')
                                    ->addSelect('trade.id as allotted_id');
                        })
                        ->when($request->profile_id == '3', function($query){
                            $query->join('arms_service', 'arms_service.id', 'recruit.arms_svc_id')
                                    ->addSelect('arms_service.id as arms_svc_id');
                        })
                        ->when($request->profile_id == '4', function($query){
                            $query->join('rec_special_skill', 'rec_special_skill.recruit_id', 'recruit.id')
                                    ->join('rec_skill', 'rec_skill.id', 'rec_special_skill.rec_skill_id')
                                    ->addSelect('rec_skill.id as rec_skill_id');
                        })
                        ->when($request->profile_id == '5', function($query){
                            $query->join('rec_address', 'rec_address.recruit_id', 'recruit.id')
                                    ->addSelect('rec_address.permanent_division_id as permanent_division_id');
                        })
                        ->when($request->profile_id == '6', function($query){
                            $query->join('rec_edu_level', 'rec_edu_level.recruit_id', 'recruit.id')
                                    ->selectRaw('rec_edu_level.academic_level_id')
                                    ->distinct();
                        })
                        ->when($request->profile_id == '7', function($query) use($request){
                            $query->join('rec_edu_level', 'rec_edu_level.recruit_id', '=', 'recruit.id')
                                    ->where('rec_edu_level.academic_level_id', $request->academic_level_id)
                                    ->selectRaw('rec_edu_level.grade_id')
                                    ->distinct();

                        })
                        ->when($request->profile_id == '8', function($query) {
                            $query->join('rec_fm_member', 'rec_fm_member.recruit_id', '=', 'recruit.id')
                                    ->selectRaw('rec_fm_member.profession_id')
                                    ->distinct();

                        })
                        ->when(!empty($subjectMultiId) && empty($eventMultiId), function($query) use($subjectMultiId){
                            $query->whereIn('marking.subject_id', $subjectMultiId);
                        })
                        ->when(!empty($eventMultiId), function($query) use($eventMultiId){
                            $query->whereIn('marking.event_id', $eventMultiId);
                        })
                        ->whereIn('marking.recruit_id', array_keys($recruitArr))
                        ->orderBy('event.order', 'asc')
                        ->orderBy('marking.recruit_id', 'asc')
                        ->get();









                if ($request->profile_id == '2') {
                    // $markArr = $markArr->join('recruit_to_trade', 'recruit_to_trade.recruit_id', '=', 'recruit.id')
                    //         ->join('trade', 'trade.id', '=', 'recruit_to_trade.trade_id');
                    // $name = 'trade.id as allotted_id';
                } else if ($request->profile_id == '3') {
                    // $markArr = $markArr->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id');
                    // $name = 'arms_service.id as arms_svc_id';
                } else if ($request->profile_id == '4') {
                    // $markArr = $markArr->join('rec_special_skill', 'rec_special_skill.recruit_id', '=', 'recruit.id')
                    //         ->join('rec_skill', 'rec_skill.id', '=', 'rec_special_skill.rec_skill_id');
                    // $name = 'rec_skill.id as rec_skill_id';
                } else if ($request->profile_id == '5') {
                    // $markArr = $markArr->join('rec_address', 'rec_address.recruit_id', '=', 'recruit.id');
                    // $name = 'rec_address.permanent_division_id as permanent_division_id';
                } else if ($request->profile_id == '6') {
                    // $markArr = $markArr->join('rec_edu_level', 'rec_edu_level.recruit_id', '=', 'recruit.id');
                    // $name = DB::raw('DISTINCT rec_edu_level.academic_level_id');
                } else if ($request->profile_id == '7') {
                    // $markArr = $markArr->join('rec_edu_level', 'rec_edu_level.recruit_id', '=', 'recruit.id')
                    //         ->where('rec_edu_level.academic_level_id', $request->academic_level_id);
                    // $name = DB::raw('DISTINCT rec_edu_level.grade_id');
                } else if ($request->profile_id == '8') {
                    // $markArr = $markArr->join('rec_fm_member', 'rec_fm_member.recruit_id', '=', 'recruit.id');
                    // $name = DB::raw('DISTINCT rec_fm_member.profession_id');
                }
                // if (!empty($request->center_id)) {
                //     $markArr = $markArr->where('marking.center_id', $request->center_id);
                // } else {
                //     $markArr = $markArr->where('marking.center_id', Auth::user()->center_id);
                // }

                if (!empty($subjectMultiId) && empty($eventMultiId)) {
                    // $markArr = $markArr->whereIn('marking.subject_id', $subjectMultiId);
                }
                if (!empty($eventMultiId)) {
                    // $markArr = $markArr->whereIn('marking.event_id', $eventMultiId);
                }
                // $markArr = $markArr->whereIn('marking.recruit_id', array_keys($recruitArr))
                //                 ->select($name, 'marking.*', 'recruit.recruit_trade'
                //                         , 'event.name as event_name')->orderBy('event.order', 'asc')->orderBy('marking.recruit_id', 'asc')->get();
            }

            $markData = $eventArr = $groupList = $eventSubArr = [];
            if (!empty($markArr)) {
                foreach ($markArr as $mark) {
                    $groupId = 0;
                    if ($request->profile_id == '1') {
                        $groupId = $mark->recruit_trade;
                        if ($groupId == 1) {
                            $groupList[$groupId] = 'Trade 1';
                        } else {
                            $groupList[$groupId] = 'Trade 2';
                        }
                    } else if ($request->profile_id == '2') {
                        $groupId = $mark->allotted_id;
                        $groupList[$groupId] = !empty($allottedTradeList[$groupId]) ? $allottedTradeList[$groupId] : '';
                    } else if ($request->profile_id == '3') {
                        $groupId = $mark->arms_svc_id;
                        $groupList[$groupId] = !empty($armsSvcList[$groupId]) ? $armsSvcList[$groupId] : '';
                    } else if ($request->profile_id == '4') {
                        $groupId = $mark->rec_skill_id;
                        $groupList[$groupId] = !empty($skillList[$groupId]) ? $skillList[$groupId] : '';
                    } else if ($request->profile_id == '5') {
                        $groupId = $mark->permanent_division_id;
                        if (!empty($groupId)) {
                            $groupList[$groupId] = !empty($divList[$groupId]) ? $divList[$groupId] : '';
                        }
                    } else if ($request->profile_id == '6') {
                        $groupId = $mark->academic_level_id;
                        if (!empty($groupId)) {
                            $groupList[$groupId] = !empty($academicLevelList[$groupId]) ? $academicLevelList[$groupId] : '';
                        }
                    } else if ($request->profile_id == '7') {
                        $groupId = $mark->grade_id;
                        if (!empty($groupId)) {
                            $groupList[$groupId] = !empty($gradeList[$groupId]) ? $gradeList[$groupId] : '';
                        }
                    } else if ($request->profile_id == '8') {
                        $groupId = $mark->profession_id;
                        if (!empty($groupId)) {
                            $groupList[$groupId] = !empty($professionList[$groupId]) ? $professionList[$groupId] : '';
                        }
                    }

                    if (!empty($subjectMultiId) && empty($eventMultiId)) {
                        $eventSubId = $mark->subject_id;
                        $eventSubArr[$eventSubId] = !empty($subjectList[$mark->subject_id]) ? $subjectList[$mark->subject_id] : '';
                    }
                    if ((!empty($eventMultiId)) || (empty($subjectMultiId) && empty($eventMultiId))) {
                        $eventSubId = $mark->event_id;
                        $eventSubArr[$eventSubId] = $mark->event_name;
                    }
                    $markData[$eventSubId][$groupId][$mark->recruit_id] = !empty($markData[$eventSubId][$groupId][$mark->recruit_id]) ? $markData[$eventSubId][$groupId][$mark->recruit_id] : 0;
                    $markData[$eventSubId][$groupId][$mark->recruit_id] += $mark->weight;
                }
            }

            if (!empty($subjectMultiId) && empty($eventMultiId)) {
                $subjectMultiId = array_keys($eventSubArr);
                $chatTile = __('label.SUBJECT');
            }
            if ((!empty($eventMultiId)) || (empty($subjectMultiId) && empty($eventMultiId))) {
                $eventMultiId = array_keys($eventSubArr);
                $chatTile = __('label.EVENT');
            }

            $targetArr = [];
            foreach ($markData as $eventId => $groupArr) {
                foreach ($groupArr as $groupId => $groupArr) {
                    $targetArr[$eventId][$groupId] = Helper::numberformat(array_sum($groupArr) / count($groupArr));
                }
            }
        } //if debug true

        return view('trendAnalysis.queryBuilderReport.index')->with(compact('request', 'trainingYearList', 'trainingYearInfo', 'batchList'
                                , 'subjectList', 'eventList', 'centerList', 'recruitArr'
                                , 'termList', 'subjectList', 'subjectMultiId', 'eventMultiId', 'profileArr'
                                , 'gradeArr', 'divArr', 'professionArr', 'skillArr'
                                , 'academicLevelArr', 'eventSubArr', 'groupList', 'targetArr', 'chatTile'));
    }

    public function getBatch(Request $request) {
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
                                                                        ->whereNot('status', '0')->orderBy('id', 'desc')
                                                                        ->pluck('name', 'id')->toArray();

        $html = view('trendAnalysis.queryBuilderReport.showBatch', compact('batchList'))->render();

        return response()->json(['html' => $html]);
    }

    public function getTerm(Request $request) {

        //get batch wise module and subject
        $termList = array('0' => __('label.SELECT_TERM_OPT')) + TermToBatch::join('term', 'term.id', 'term_to_batch.term_id')
                                                                ->where('term_to_batch.batch_id', $request->batch_id)
                                                                ->pluck('term.name', 'term.id')->toArray();
        $showTerm = view('trendAnalysis.queryBuilderReport.showTerm', compact('termList'))->render();

        //get subject
        $subjectList = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
                                    ->where('event_wt_distr.batch_id', $request->batch_id)
                                    ->orderBy('subject.order', 'asc')
                                    ->pluck('subject.name', 'subject.id')
                                    ->toArray();
        $subject = view('trendAnalysis.queryBuilderReport.showSubject', compact('subjectList'))->render();

        // get all event
        $eventList = TermToEvent::join('event_wt_distr', 'event_wt_distr.event_id', 'term_to_event.event_id')
                                ->join('event', 'event.id', '=', 'term_to_event.event_id')
                                ->where('term_to_event.batch_id', $request->batch_id)
                                ->pluck('event.name', 'event.id')
                                ->toArray();
        $event = view('trendAnalysis.queryBuilderReport.showEvent', compact('eventList'))->render();

        return response()->json(['term' => $showTerm, 'subject' => $subject, 'event' => $event]);
    }

    public function getEvent(Request $request) {
        $eventList = TermToEvent::join('event_wt_distr', 'event_wt_distr.event_id', 'term_to_event.event_id')
                                ->join('event', 'event.id', '=', 'term_to_event.event_id')
                                ->where('term_to_event.batch_id', $request->batch_id)
                                ->when($request->subject_id, function($query) use($request){
                                    $query->whereIn('event_wt_distr.subject_id', $request->subject_id);
                                })
                                ->when($request->term_id, function($query) use($request){
                                    $query->where('term_to_event.term_id', $request->term_id);
                                })
                                ->pluck('event.name', 'event.id')->toArray();

        $html = view('trendAnalysis.queryBuilderReport.showEvent', compact('eventList'))->render();

        return response()->json(['html' => $html]);
    }

    public function filter(Request $request) {

        $request->whenFilled('event_id', function() use($request){
            $request->merge(['event_id' => implode(',', $request->event_id)]);
        });
        $request->whenFilled('subject_id', function() use($request){
            $request->merge(['subject_id' => implode(',', $request->subject_id)]);
        });

        $rules =[
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
            'profile_id' => 'required|not_in:0',
            'academic_level_id' => [Rule::excludeIf($request->profile_id != '7') , Rule::requiredIf($request->profile_id == '7'), 'not_in:0'],
        ];
        $validator = Validator::make($request->all(), $rules);

        // dd(Arr::query($request->except('_token')));
        if($validator->fails()){
            return redirect('queryBuilder?' . Arr::query($request->except('_token')))
                    ->withErrors($validator);
        }

        return redirect('queryBuilder?generate=true&' . Arr::query($request->except('_token')));
    }
}
