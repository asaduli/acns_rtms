<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\CenterToBatch;
use App\Models\Configuration;
use App\Models\Event;
use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\RecruitBatch;
use App\Models\RecruitToPlatoon;
use App\Models\Subject;
use App\Models\SubjectWtDistr;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Helper;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Validator;

class SubjectStateController extends Controller
{

    private $remarksArr = [1 => ['remarks' => 'Pass', 'label' => 'success', 'primary' => 'text-white']
        , 2 => ['remarks' => 'Fail', 'label' => 'danger', 'primary' => 'text-white']
        , 3 => ['remarks' => 'Absent', 'label' => 'primary', 'primary' => 'text-white']
        , 4 => ['remarks' => 'Hospitalized', 'label' => 'warning', 'primary' => 'text-white']];

    public function index(Request $request)
    {
        $centerList = $trainingYearInfo = $targetArr = [];
        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $recruitIdList = $subjectNameList = $recruitArr = $event_id = $subjectWeightArr =
        $percentArr = $subPercentArr = $subPercentArr = $eventPercentArr = $subWithEventArr = $countSubWiseEvent = [];
        $countWtCol = $totalParcent = 0;
        $eventWiseCol = 1;
        $statusList = ['0' => __('label.SELECT_STATUS_OPT'), '1' => __('label.PASS'), '2' => __('label.FAILED')];
        $eventList = Event::pluck('name', 'id')->toArray();


    $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
        ->where('recruit_batch.status', '!=', '0')
        ->orderBy('id', 'desc')
        ->pluck('name', 'id')->toArray();


        //get center List before and after generate report


        //get subject

        $subjectIdArr = '';
        if (!empty($request->subject_id)) {
            $subjectIdArr = Helper::stringToArray($request->subject_id);
        }

        $subjectList = Configuration::join('subject', 'subject.id', '=', 'configuration.subject_id')
            ->where('configuration.batch_id', $request->batch_id)
            ->orderBy('subject.order', 'asc')
            ->pluck('subject.name', 'subject.id')->toArray();

        if (!empty($request->subject_id)) {
            $subjectNameList = Subject::whereIn('id', $subjectIdArr)->pluck('.name', 'id')->toArray();
        }

        if ($request->generate == 'true') {
            $sortByList = ['recruit_no' => __('label.RECRUIT_NO'), 'arms_svc' => __('label.ARMS_SVC'), 'position' => __('label.POSITION')];

            $event_id = '';
            $eventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                ->where('event_wt_distr.batch_id', $request->batch_id)
                ->whereIn('event_wt_distr.subject_id', $subjectIdArr)
                ->where('event.status', '1')
                ->pluck('event.name', 'event.id')
                ->toArray();
            $event_id = array_keys($eventArr);

            $subjectWeightArr = SubjectWtDistr::where('batch_id', $request->batch_id)
                ->whereIn('subject_id', $subjectIdArr)
                ->pluck('weight', 'subject_id')
                ->toArray();

            $percentArr = Configuration::where('batch_id', $request->batch_id)
                ->whereIn('subject_id', $subjectIdArr)
                ->select('event_id', 'subject_id')
                ->get();
            // ->pluck('event_id', 'subject_id')
            // ->toArray();
            if (!empty($percentArr)) {
                foreach ($percentArr as $data) {
                    $subWithEventArr[$data->subject_id][] = $data->event_id;
                    $countSubWiseEvent[$data->subject_id] = count($subWithEventArr[$data->subject_id]);
                }
            }
// dd($countSubWiseEvent);
            $subPercentArr = Configuration::where('batch_id', $request->batch_id)
                ->where('event_based_decision', '0')
                ->pluck('pass_mks_percent', 'subject_id')
                ->toArray();

            $eventPercentArr = Configuration::where('batch_id', $request->batch_id)
                ->where('event_based_decision', '1')
                ->pluck('pass_mks_percent', 'event_id')
                ->toArray();

            $eventWeightList = EventWtDistr::where('event_wt_distr.batch_id', $request->batch_id)
                ->whereIn('event_wt_distr.event_id', $event_id)
                ->pluck('event_wt_distr.weight', 'event_wt_distr.event_id')
                ->toArray();

            //new

            $activeTerm = TermToBatch::where('batch_id', $request->batch_id)
                ->where('active', '1')->where('center_id', 1)->select('term_id')->first();

            $lastCloseTerm = RecruitToPlatoon::join('term', 'term.id', '=', 'recruit_to_platoon.term_id')
                ->where('term.status', '1')
                ->where('recruit_to_platoon.batch_id', $request->batch_id)->where('recruit_to_platoon.center_id', 1)->orderBy('term.order', 'desc')
                ->select('term.id as term_id')->first();

            $termId = '';
            if (!empty($activeTerm)) {
                $termId = $activeTerm->term_id;
            } else {
                if (!empty($lastCloseTerm)) {
                    $termId = $lastCloseTerm->term_id;
                }
            }

            $recruitArr = RecruitToPlatoon::join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
                ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->where('recruit_to_platoon.batch_id', $request->batch_id)
                ->where('recruit_to_platoon.term_id', $termId)->where('recruit_to_platoon.center_id', 1);
            $recruitArr = $recruitArr->where('recruit.status', '1')->where('recruit.drop_status', '0')
                ->select('recruit.*', 'arms_service.code as arms_service', 'recruit_to_platoon.platoon_id');

            $recruitArr = $recruitArr->get();

            //new end

            //get assigned mark data
            $markArr = Marking::where('batch_id', $request->batch_id)
            ->where('marking.center_id',1)
            ->whereIn('marking.event_id', $event_id)
            ->orderBy('marking.subject_id')->select('marking.*')->get();

            $totalWtSub = [];
            if (!empty($markArr)) {
                foreach ($markArr as $mark) {
                    $totalWtSub[$mark->recruit_id][$mark->subject_id] = !empty($totalWtSub[$mark->recruit_id][$mark->subject_id]) ? $totalWtSub[$mark->recruit_id][$mark->subject_id] : 0;
                    $totalWtSub[$mark->recruit_id][$mark->subject_id] += $mark->weight;

                    $totalWtEvent[$mark->recruit_id][$mark->event_id] = !empty($totalWtEvent[$mark->recruit_id][$mark->event_id]) ? $totalWtEvent[$mark->recruit_id][$mark->event_id] : 0;
                    $totalWtEvent[$mark->recruit_id][$mark->event_id] += $mark->weight;
                }
            }
// dd($totalWtEvent);
            if (!empty($recruitArr)) {
                foreach ($recruitArr as $recruit) {
                    $targetArr[$recruit->id]['recruit_no'] = $recruit->recruit_no;
                    $targetArr[$recruit->id]['army_no'] = $recruit->army_no;
                    $targetArr[$recruit->id]['arms_service'] = $recruit->arms_service;
                    $targetArr[$recruit->id]['photo'] = $recruit->photo;
                    $targetArr[$recruit->id]['name'] = $recruit->full_name . (!empty($recruit->nick_name) ? ' (' . $recruit->nick_name . ')' : '') ;

                    if (!empty($subWithEventArr)) {
                        foreach ($subWithEventArr as $subjectId => $eventArr) {

                            if (empty($eventArr[0])) {
                                $eventWiseCol = 0;
                                $totalParcent = Helper::numberFormat(((isset($totalWtSub[$recruit->id][$subjectId]) ? $totalWtSub[$recruit->id][$subjectId] : 0) * 100) / $subjectWeightArr[$subjectId]);
                                if (isset($subPercentArr[$subjectId])) {
                                    if ($request->status_id == '2') {
                                        if ($subPercentArr[$subjectId] > $totalParcent) {
                                            $targetArr[$recruit->id]['subject_id'][$subjectId] = $totalParcent;
                                        }
                                    } else {
                                        if ($subPercentArr[$subjectId] <= $totalParcent) {
                                            $targetArr[$recruit->id]['subject_id'][$subjectId] = $totalParcent;
                                        }
                                    }
                                }
                            } else {
                                foreach ($eventArr as $eventId) {
                                    $countWtCol++;
                                    $totalParcent = Helper::numberFormat(((isset($totalWtEvent[$recruit->id][$eventId]) ? $totalWtEvent[$recruit->id][$eventId] : 0) * 100) / $eventWeightList[$eventId]);
                                    if (isset($eventPercentArr[$eventId])) {
                                        if ($request->status_id == '2') {
                                            if ($eventPercentArr[$eventId] > $totalParcent) {
                                                $targetArr[$recruit->id]['subject_id'][$subjectId]['event_id'][$eventId] = $totalParcent;
                                            }
                                        } else {
                                            if ($eventPercentArr[$eventId] <= $totalParcent) {
                                                $targetArr[$recruit->id]['subject_id'][$subjectId]['event_id'][$eventId] = $totalParcent;
                                            }
                                        }
                                    }
                                }
                            }
                        } // end foreach
                    } // end if
                } // recruit foreach
            } // end if
        } //if debug true
        // dd(array_sum($countSubWiseEvent));
        if ($request->view == 'print') {
            return view('report.subjectState.print.index')->with(compact('request', 'trainingYearList', 'trainingYearInfo', 'batchList'
                , 'subjectList', 'eventList', 'centerList', 'recruitArr', 'targetArr', 'event_id'
                , 'statusList', 'subjectWeightArr', 'subjectIdArr', 'subjectNameList'
                , 'percentArr', 'subPercentArr', 'eventPercentArr', 'subWithEventArr', 'eventWiseCol', 'countWtCol', 'countSubWiseEvent'));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.subjectState.print.index', compact('request', 'trainingYearList', 'trainingYearInfo', 'batchList'
            //     , 'subjectList', 'eventList', 'centerList', 'recruitArr', 'targetArr', 'event_id'
            //     , 'statusList', 'subjectWeightArr', 'subjectIdArr', 'subjectNameList'
            //     , 'percentArr', 'subPercentArr', 'eventPercentArr', 'subWithEventArr', 'eventWiseCol', 'countWtCol', 'countSubWiseEvent'))
            //     ->setPaper('a4', 'landscape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('subject_state.pdf');


            $mpdf = new \Mpdf\Mpdf([
                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('report.subjectState.print.index',  compact('request', 'trainingYearList', 'trainingYearInfo', 'batchList'
            , 'subjectList', 'eventList', 'centerList', 'recruitArr', 'targetArr', 'event_id'
            , 'statusList', 'subjectWeightArr', 'subjectIdArr', 'subjectNameList'
            , 'percentArr', 'subPercentArr', 'eventPercentArr', 'subWithEventArr', 'eventWiseCol', 'countWtCol', 'countSubWiseEvent'))->render();

            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();
            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('subject_state.pdf');

        } elseif ($request->view == 'excel') {

            $viewFile = 'report.subjectState.print.index';
            $downloadFileName = 'subject_state.xlsx';
            $data['request'] = $request;
            $data['trainingYearList'] = $trainingYearList;
            $data['trainingYearInfo'] = $trainingYearInfo;
            $data['batchList'] = $batchList;
            $data['subjectList'] = $subjectList;
            $data['eventList'] = $eventList;
            $data['centerList'] = $centerList;
            $data['recruitArr'] = $recruitArr;
            $data['targetArr'] = $targetArr;
            $data['event_id'] = $event_id;
            $data['statusList'] = $statusList;
            $data['subjectWeightArr'] = $subjectWeightArr;
            $data['subjectIdArr'] = $subjectIdArr;
            $data['subjectNameList'] = $subjectNameList;
            $data['percentArr'] = $percentArr;
            $data['subPercentArr'] = $subPercentArr;
            $data['eventPercentArr'] = $eventPercentArr;
            $data['subWithEventArr'] = $subWithEventArr;
            $data['eventWiseCol'] = $eventWiseCol;
            $data['countWtCol'] = $countWtCol;
            $data['countSubWiseEvent'] = $countSubWiseEvent;
            return Excel::download(new ExcelExport($viewFile, $data), $downloadFileName);
        } else {
            return view('report.subjectState.index')->with(compact('request', 'trainingYearList', 'trainingYearInfo', 'batchList'
                , 'subjectList', 'eventList', 'centerList', 'recruitArr', 'targetArr', 'event_id'
                , 'statusList', 'subjectWeightArr', 'subjectIdArr', 'subjectNameList'
                , 'percentArr', 'subPercentArr', 'eventPercentArr', 'subWithEventArr', 'eventWiseCol', 'countWtCol', 'countSubWiseEvent'));
        }
    }

    public function getBatch(Request $request)
    {
        $html = '';
        $batchList = RecruitBatch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();
        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $html = view('report.subjectState.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getCenter(Request $request)
    {
        $center = $subject = '';
        //get center list
        if (in_array(Auth::user()->group_id, ['1', '2'])) {
            $centerList = ['0' => __('label.SELECT_CENTER_OPT')] + CenterToBatch::where('center_to_batch.batch_id', $request->batch_id)
                ->join('center', 'center.id', '=', 'center_to_batch.center_id')
                ->where('center.status', '1')
                ->pluck('center.name', 'center.id')->toArray();
            if (!empty($centerList)) {
                $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
                $center = view('report.subjectState.showCenter', compact('centerList'))->render();
            }
        }

        //get subject
        $subjectList = Configuration::join('subject', 'subject.id', '=', 'configuration.subject_id')
            ->where('configuration.batch_id', $request->batch_id)
            ->orderBy('subject.order', 'asc')
            ->pluck('subject.name', 'subject.id')->toArray();

        if (!empty($subjectList)) {
            $subject = view('report.subjectState.showSubject', compact('subjectList'))->render();
        }

        return response()->json(['center' => $center, 'subject' => $subject]);
    }

    public function getEvent(Request $request)
    {
        $subject = '';
        //get subject
        $subjectList = Configuration::join('subject', 'subject.id', '=', 'configuration.subject_id')
            ->where('configuration.batch_id', $request->batch_id)
            ->orderBy('subject.order', 'asc')
            ->pluck('subject.name', 'subject.id')->toArray();

        if (!empty($subjectList)) {
            $subject = view('report.subjectState.showSubject', compact('subjectList'))->render();
        }



        return response()->json(['subject' => $subject]);
    }

    public function filter(Request $request)
    {
        $messages = [];
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
            'status_id' => 'required|not_in:0',
            'subject_id' => 'required',
        ];


        $subjectId = '';
        if (!empty($request->subject_id)) {
            $subjectId = Helper::arrayToString($request->subject_id);
        }

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('subjectState?training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=1'
                . '&subject_id=' . $subjectId . '&status_id=' . $request->status_id)
                ->withInput()
                ->withErrors($validator);
        }

        $eventId = '';
        if (!empty($request->event_id)) {
            $eventId = implode(',', $request->event_id);
        }

        return redirect('subjectState?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=1'
            . '&subject_id=' . $subjectId . '&status_id=' . $request->status_id);
    }

}
