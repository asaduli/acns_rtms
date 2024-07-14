<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\CenterToBatch;
use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use App\Models\Recruit;
use App\Models\ObservationWtDistr;
use App\Models\ObservationMarking;
use App\Models\TermToEvent;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use DB;
use Helper;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Validator;



class ReportAnalysisController extends Controller {

    public function index(Request $request) {
        $centerList = $centerArr = $recruitArr = $achievedWtArr = $recruitPercentWt =
        $grandTotalWt = [];

        //get center List before and after generate trendAnalysis
        if (in_array(Auth::user()->group_id, ['1', '2'])) {
            $centerArr = CenterToBatch::where('batch_id', $request->batch_id)
                            ->join('center', 'center.id', '=', 'center_to_batch.center_id')
                            ->pluck('center.name', 'center.id')->toArray();
            $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerArr;
        }

        //get platoon List before and after generate trendAnalysis
        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();


        $batchArr = RecruitBatch::where('training_year_id', $request->training_year_id)->where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchArr;

        //strin to array
        $subjectIdArr = Helper::stringToArray($request->subject_id);
        $event_id = Helper::stringToArray($request->event_id);

        //SUBJECT LIST
        $subjectList = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
                        ->where('event_wt_distr.batch_id', $request->batch_id)
                        ->orderBy('subject.order', 'asc')
                        ->pluck('subject.name', 'subject.id')->toArray();

        $eventList = TermToEvent::join('event_wt_distr', 'event_wt_distr.event_id', '=', 'term_to_event.event_id')
                ->join('event', 'event.id', '=', 'term_to_event.event_id')
                ->where('term_to_event.batch_id', $request->batch_id);
        if (!empty($request->center_id)) {
            $eventList = $eventList->where('term_to_event.center_id', $request->center_id);
        } elseif (Auth::user()->center_id) {
            $eventList = $eventList->where('term_to_event.center_id', Auth::user()->center_id);
        }
        if (!empty($request->subject_id)) {
            $eventList = $eventList->whereIn('event_wt_distr.subject_id', $subjectIdArr);
        }
        $eventList = $eventList->pluck('event.name', 'event.id')->toArray();

        if ($request->generate == 'true') {

            $batchIdArr = RecruitBatch::where('training_year_id', $request->training_year_id);
            if (!empty($request->batch_id)) {
                $batchIdArr = $batchIdArr->where('id', $request->batch_id);
            }
            $batchIdArr = $batchIdArr->pluck('id')->toArray();

            //get event list and mks/wt
            $eventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                    ->join('subject', 'subject.id', 'event_wt_distr.subject_id')
                    ->distinct('event_wt_distr.subject_id')
                    ->whereIn('event_wt_distr.batch_id', $batchIdArr);
            if (!empty($request->event_id)) {
                $eventArr = $eventArr->whereIn('event_wt_distr.event_id', $event_id);
            }
            if (empty($request->event_id)) {
                if (!empty($request->subject_id)) {
                    $eventArr = $eventArr->whereIn('event_wt_distr.subject_id', $subjectIdArr);
                }
            }
            $eventArr = $eventArr->select('event_wt_distr.batch_id', 'event_wt_distr.event_id', 'event_wt_distr.weight')
                    ->get();



            //start get observation mark / wt
            $observationMksWt = ObservationWtDistr::whereIn('batch_id', $batchIdArr)->get();
            $observationWtArr = [];
            if (!$observationMksWt->IsEmpty()) {
                foreach ($observationMksWt as $item) {
                    $observationWtArr[$item->batch_id]['wt'] = (isset($item->oic_weight) ? $item->oic_weight : 0) + (isset($item->ci_weight) ? $item->ci_weight : 0);
                }
            }



            //total event wt grandTotalWt
            $EventDataArr = $totalEventArr = $grandTotalWt = [];
            if (!empty($eventArr)) {
                foreach ($eventArr as $item) {
                    $EventDataArr[$item->batch_id]['total_event_weight'][$item->event_id] = $item->weight;
                    $totalEventArr[$item->batch_id]['total_event_weight'] = array_sum($EventDataArr[$item->batch_id]['total_event_weight']);
                    if (!empty($request->event_id) || !empty($request->subject_id)) {
                        $grandTotalWt[$item->batch_id] = (isset($totalEventArr[$item->batch_id]['total_event_weight']) ? $totalEventArr[$item->batch_id]['total_event_weight'] : 0);
                    } else {
                        $grandTotalWt[$item->batch_id] = (isset($totalEventArr[$item->batch_id]['total_event_weight']) ? $totalEventArr[$item->batch_id]['total_event_weight'] : 0) + (isset($observationWtArr[$item->batch_id]['wt']) ? $observationWtArr[$item->batch_id]['wt'] : 0);
                    }
                }
            }




            // Final Exam Result
            $markingArr = Marking::whereIn('marking.batch_id', $batchIdArr);
            if (!empty($request->center_id)) {
                $markingArr = $markingArr->where('marking.center_id', $request->center_id);
            } else if (Auth::user()->center_id) {
                $markingArr = $markingArr->where('marking.center_id', Auth::user()->center_id);
            }
            if (!empty($request->event_id)) {
                $markingArr = $markingArr->whereIn('marking.event_id', $event_id);
            }
            if (empty($request->event_id)) {
                if (!empty($request->subject_id)) {
                    $markingArr = $markingArr->whereIn('marking.subject_id', $subjectIdArr);
                }
            }
            $markingArr = $markingArr->groupBy('marking.recruit_id', 'marking.batch_id')
                    ->select(DB::raw('sum(marking.weight) as total_weight'), 'marking.recruit_id', 'marking.batch_id')
                    ->get();


            // CI & OIC Observation Wt
            $observationWtInfo = ObservationMarking::whereIn('batch_id', $batchIdArr);
            if (!empty($request->center_id)) {
                $observationWtInfo = $observationWtInfo->where('center_id', $request->center_id);
            } else if (Auth::user()->center_id) {
                $observationWtInfo = $observationWtInfo->where('center_id', Auth::user()->center_id);
            }
            $observationWtInfo = $observationWtInfo->select('oic_weight', 'ci_weight', 'recruit_id', 'batch_id')
                    ->get();


            $observationDataArr = [];
            if (!$observationWtInfo->isEmpty()) {
                foreach ($observationWtInfo as $item) {
                    // CI & OIC Weight
                    $observationDataArr['weight'][$item->batch_id][$item->recruit_id] = (!empty($item->oic_weight) ? $item->oic_weight : 0) + (!empty($item->ci_weight) ? $item->ci_weight : 0);
                }
            }



            $markDataArr = $achievedWtArr = $percentArr = [];
            if (!$markingArr->isEmpty()) {
                foreach ($markingArr as $item) {
                    // pl cmdr wt
                    $markDataArr['weight'][$item->batch_id][$item->recruit_id] = $item->total_weight;

                    // pl Cmdr /CI/OIC total weight
                    $markDataArr['total_weight'][$item->batch_id][$item->recruit_id] = (!empty($observationDataArr['weight'][$item->batch_id][$item->recruit_id]) ? $observationDataArr['weight'][$item->batch_id][$item->recruit_id] : 0) + (!empty($markDataArr['weight'][$item->batch_id][$item->recruit_id]) ? $markDataArr['weight'][$item->batch_id][$item->recruit_id] : 0);
                    //final recruit wt
                    if (!empty($request->event_id) || !empty($request->subject_id)) {
                        $achievedWtArr[$item->recruit_id] = Helper::numberformat($markDataArr['weight'][$item->batch_id][$item->recruit_id]);
                        if (!empty($grandTotalWt[$item->batch_id])) {
                            $percentArr[$item->recruit_id] = Helper::numberformat(($markDataArr['weight'][$item->batch_id][$item->recruit_id] * 100) / ($grandTotalWt[$item->batch_id]));
                        } else {
                            $percentArr[$item->recruit_id] = 0;
                        }
                    } else {
                        $achievedWtArr[$item->recruit_id] = Helper::numberformat($markDataArr['total_weight'][$item->batch_id][$item->recruit_id]);
                        if (!empty($grandTotalWt[$item->batch_id])) {
                            $percentArr[$item->recruit_id] = Helper::numberformat(($markDataArr['total_weight'][$item->batch_id][$item->recruit_id] * 100) / ($grandTotalWt[$item->batch_id]));
                        } else {
                            $percentArr[$item->recruit_id] = 0;
                        }
                    }
                }
            }


            //search wise identify recruit id
            $recruitIdArr = $recruitPercentWt = [];
            if (!empty($percentArr)) {
                foreach ($percentArr as $recruitId => $recruitWt) {
                    if (isset($request->wt_above) && ($request->wt_above <= $recruitWt)) {
                        $recruitIdArr[$recruitId] = $recruitId;
                        $recruitPercentWt[$recruitId] = $recruitWt;
                    }
                    if (isset($request->wt_below) && ($request->wt_below >= $recruitWt)) {
                        $recruitIdArr[$recruitId] = $recruitId;
                        $recruitPercentWt[$recruitId] = $recruitWt;
                    }

                    if (isset($request->wt_from) && isset($request->wt_to)) {
                        if (($request->wt_from <= $recruitWt) && ($request->wt_to >= $recruitWt)) {
                            $recruitIdArr[$recruitId] = $recruitId;
                            $recruitPercentWt[$recruitId] = $recruitWt;
                        }
                    } else {
                        if (isset($request->wt_from) && ($request->wt_from <= $recruitWt)) {
                            $recruitIdArr[$recruitId] = $recruitId;
                            $recruitPercentWt[$recruitId] = $recruitWt;
                        }
                        if (isset($request->wt_to) && ($request->wt_to >= $recruitWt)) {
                            $recruitIdArr[$recruitId] = $recruitId;
                            $recruitPercentWt[$recruitId] = $recruitWt;
                        }
                    }
                }
            }


            //recruit total acchieved wt
            $achievedWtArr = array_intersect_key($achievedWtArr, $recruitPercentWt);

            //endof recruit total acchieved wt
            //finaly find recruit data
            $recruitArr = Recruit::join('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id')
                            ->join('center', 'center.id', '=', 'recruit.center_id')
                            ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                            ->whereIn('recruit.id', $recruitIdArr)
                            ->orderBy('recruit.recruit_no', 'asc')
                            ->select('recruit.*', 'arms_service.code as arms_service', 'recruit_batch.name as batch_name'
                                    , 'center.name as center_name')->get()->toArray();

        } //if debug true


        if ($request->view == 'print') {
            return view('trendAnalysis.reportAnalysis.print.index')->with(compact('request', 'trainingYearList', 'batchList'
                                    , 'batchArr', 'centerArr', 'centerList', 'recruitArr', 'eventList', 'event_id'
                                    , 'achievedWtArr', 'recruitPercentWt', 'grandTotalWt'));
        } elseif ($request->view == 'pdf') {
            $pdf = Pdf::loadView('trendAnalysis.reportAnalysis.print.index', compact('request', 'trainingYearList', 'batchList'
                                    , 'batchArr', 'centerArr', 'centerList', 'recruitArr', 'eventList', 'event_id'
                                    , 'achievedWtArr', 'recruitPercentWt', 'grandTotalWt'))
                    ->setPaper('a4', 'landscape')
                    ->setOption(['defaultFont' => 'sans-serif']);
            return $pdf->download('mks_analysis.pdf');
        } elseif ($request->view == 'excel') {

            $viewFile='trendAnalysis.reportAnalysis.print.index';
            $downloadFileName='mks_analysis.xlsx';
            $data['request']=$request;
            $data['trainingYearList']=$trainingYearList;
            $data['batchArr']=$batchArr;
            $data['centerArr']=$centerArr;
            $data['recruitArr']=$recruitArr;
            $data['recruitPercentWt']=$recruitPercentWt;
            $data['achievedWtArr']=$achievedWtArr;
            $data['grandTotalWt']=$grandTotalWt;
            return Excel::download(new ExcelExport($viewFile,$data),$downloadFileName);

        } else {
            return view('trendAnalysis.reportAnalysis.index')->with(compact('request', 'trainingYearList', 'batchList'
                                    , 'batchArr', 'centerArr', 'centerList', 'recruitArr', 'eventList', 'event_id'
                                    , 'achievedWtArr', 'recruitPercentWt', 'grandTotalWt'
                                    , 'subjectList', 'subjectIdArr'));
        }
    }

    public function getBatch(Request $request) {
        $html = '';
        $batchList = RecruitBatch::where('training_year_id', $request->training_year_id)
                        ->where('status', '!=', '0')->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();

        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $html = view('trendAnalysis.reportAnalysis.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getCenter(Request $request) {
        $center = $subject = '';

        //get center list
        if (empty($request->center_id)) {
            if (in_array(Auth::user()->group_id, ['1', '2'])) {
                $centerList = ['0' => __('label.SELECT_CENTER_OPT')] + CenterToBatch::where('batch_id', $request->batch_id)
                                ->join('center', 'center.id', '=', 'center_to_batch.center_id')
                                ->pluck('center.name', 'center.id')->toArray();
                if (!empty($centerList)) {
                    $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
                    $center = view('trendAnalysis.reportAnalysis.showCenter', compact('centerList'))->render();
                }
            }
        }

        //SUBJECT LIST
        $subjectList = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
                        ->where('event_wt_distr.batch_id', $request->batch_id)
                        ->orderBy('subject.order', 'asc')
                        ->pluck('subject.name', 'subject.id')->toArray();

        $subject = view('trendAnalysis.reportAnalysis.showSubject', compact('subjectList'))->render();

        return response()->json(['center' => $center, 'subject' => $subject]);
    }

    public function getEvent(Request $request) {
        $html = '';

        $eventList = TermToEvent::join('event_wt_distr', 'event_wt_distr.event_id', '=', 'term_to_event.event_id')
                ->join('event', 'event.id', '=', 'term_to_event.event_id')
                ->where('term_to_event.batch_id', $request->batch_id);
        if (!empty($request->center_id)) {
            $eventList = $eventList->where('term_to_event.center_id', $request->center_id);
        } else if (Auth::user()->center_id) {
            $eventList = $eventList->where('term_to_event.center_id', Auth::user()->center_id);
        }
        if (!empty($request->subject_id)) {
            $eventList = $eventList->whereIn('event_wt_distr.subject_id', $request->subject_id);
        }
        $eventList = $eventList->pluck('event.name', 'event.id')->toArray();

        $html = view('trendAnalysis.reportAnalysis.showEvent', compact('eventList'))->render();


        return response()->json(['html' => $html]);
    }

    public function filter(Request $request) {

        $messages = [];
        $rules = [
            'training_year_id' => 'required|not_in:0',
        ];

        if ($request->check_id == 1) {
            if (!isset($request->wt_above)) {
                $rules = [
                    'wt_above' => 'required',
                ];
            }
        } else if ($request->check_id == 2) {
            if (!isset($request->wt_from) && !isset($request->wt_to)) {
                $rules = [
                    'wt_from' => 'required',
                ];
            }
        } else if ($request->check_id == 3) {
            if (!isset($request->wt_below)) {
                $rules = [
                    'wt_below' => 'required',
                ];
            }
        }

        $eventId = $subjectId = '';
        if (!empty($request->event_id)) {
            $eventId = Helper::arrayToString($request->event_id);
        }
        if (!empty($request->subject_id)) {
            $subjectId = Helper::arrayToString($request->subject_id);
        }

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('reportAnalysis?training_year_id='
                                    . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id . '&event_id=' . $eventId
                                    . '&subject_id=' . $subjectId . '&wt_above=' . $request->wt_above . '&wt_from=' . $request->wt_from . '&wt_to=' . $request->wt_to
                                    . '&wt_below=' . $request->wt_below . '&check_id=' . $request->check_id)
                            ->withInput()
                            ->withErrors($validator);
        }

        return redirect('reportAnalysis?generate=true&training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id . '&event_id=' . $eventId
                . '&subject_id=' . $subjectId . '&wt_above=' . $request->wt_above . '&wt_from=' . $request->wt_from . '&wt_to=' . $request->wt_to
                . '&wt_below=' . $request->wt_below . '&check_id=' . $request->check_id);
    }
}
