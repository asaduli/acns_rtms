<?php

namespace App\Http\Controllers;

use App\Models\CenterToBatch;
use App\Models\EventWtDistr;
use App\Models\ParticularWtDistr;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use App\Models\ObservationWtDistr;
use App\Models\Subject;
use Auth;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExcelExport;
use App\Models\CharacterAssmtWtDistr;
use App\Models\InstructorParameters;
use App\Models\InstructorWtDistr;
use Validator;
use DB;

class MarkWtDistrReportController extends Controller
{

    public function index(Request $request)
    {

        $trainingYearInfo = $targetArr = $markWtList = $eventList = $totalParMksWtArr =
            $subMksWtArr = $subjectList = $totalRowsapnCount = $tradeEvMksTotal = $centerList = [];
        $instructorList = $instructorAssessmentInfo = $instructorNameAndWt =
            $totalMutualAssessmentWt = $observationMksWt = $instructorNameAndWt
            = $totalBnComdWt = $totalDyComdtWt = $totalComdtWt = $totalParticular = [];

        //get center List before and after generate report


        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();


        if (Auth::user()->group_id == '3') {
            $trainingYearInfo = TrainingYear::where('status', '1')->first();
            if (empty($trainingYearInfo)) {
                $void['header'] = __('label.MARKS_WT_DISTRIBUTION');
                $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
                return view('layouts.void', compact('void'));
            }
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $trainingYearInfo->id)
                ->where('status', '!=', '0')
                ->orderBy('id', 'desc')
                ->pluck('name', 'id')->toArray();
        }
        // generate true  start  //

        if ($request->generate == 'true') {
            //get event List before and after generate report
            $markWtList = $targetArr = $totalParMksWtArr = [];
            $eventInfo = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                ->where('event_wt_distr.batch_id', $request->batch_id)
                ->where('event.trade', '1')
                ->where('event.status', '1')
                ->select('event.id', 'event.name', 'event_wt_distr.weight', 'event_wt_distr.subject_id')
                ->first();



            $eventWTDistrData = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                ->where('event_wt_distr.batch_id', $request->batch_id)
                ->where('event_wt_distr.particular', '0')
                ->where('event.status', '1')
                ->select(
                    'event_wt_distr.module_id',
                    'event_wt_distr.subject_id',
                    'event_wt_distr.event_id',
                    'event_wt_distr.mark',
                    'event_wt_distr.weight',
                    'event.name',
                    'event.trade'
                )->get();


            $eventList = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                ->where('event_wt_distr.batch_id', $request->batch_id)
                ->where('event.status', '1')
                // ->select(DB::raw("CONCAT(event.name,' (<b>Wt:',event_wt_distr.weight,'</b>)') AS name"), 'event_wt_distr.event_id as id')
                ->pluck('event.name', 'event_wt_distr.event_id')->toArray();



            $parWTDistrData = ParticularWtDistr::join('particular', 'particular.id', '=', 'particular_wt_distr.particular_id')
                ->where('particular_wt_distr.batch_id', $request->batch_id);
            if (!empty($request->center_id)) {
                $parWTDistrData = $parWTDistrData->where('particular_wt_distr.center_id', 1);
            } else {
                $parWTDistrData = $parWTDistrData->where('particular_wt_distr.center_id', 1);
            }
            $parWTDistrData = $parWTDistrData->where('particular.status', '1')
                ->select(
                    'particular_wt_distr.module_id',
                    'particular_wt_distr.subject_id',
                    'particular_wt_distr.event_id',
                    'particular_wt_distr.particular_id',
                    'particular_wt_distr.mark',
                    'particular_wt_distr.weight',
                    'particular.name',
                    'particular_wt_distr.trade_id'
                )->get();

            //TOTAL MKS & WT SUBJECT WISE
            //total Wt & MKS subject wise .without particular
            $subMksWtNoParticularArr = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                ->where('event_wt_distr.batch_id', $request->batch_id)
                //                            ->where('event_wt_distr.particular', '0')
                ->where('event.status', '1')
                ->groupBy('event_wt_distr.subject_id', 'event_wt_distr.module_id')
                ->select(
                    DB::raw('SUM(event_wt_distr.mark) as mks'),
                    DB::raw('SUM(event_wt_distr.weight) as wt'),
                    'event_wt_distr.module_id',
                    'event_wt_distr.subject_id'
                )->get();

            //total Mks subject wise .with particular
            $parSubMksData = ParticularWtDistr::join('particular', 'particular.id', '=', 'particular_wt_distr.particular_id')
                ->where('particular_wt_distr.batch_id', $request->batch_id);
            if (!empty($request->center_id)) {
                $parSubMksData = $parSubMksData->where('particular_wt_distr.center_id', 1);
            } else {
                $parSubMksData = $parSubMksData->where('particular_wt_distr.center_id', 1);
            }
            $parSubMksData = $parSubMksData->where('particular.status', '1')
                ->groupBy(
                    'particular_wt_distr.subject_id',
                    'particular_wt_distr.module_id',
                    'particular_wt_distr.trade_id',
                    'particular_wt_distr.event_id'
                )
                ->select(
                    DB::raw('SUM(particular_wt_distr.mark) as mks'),
                    'particular_wt_distr.module_id',
                    'particular_wt_distr.subject_id',
                    'particular_wt_distr.trade_id',
                    'particular_wt_distr.event_id'
                )->get();
            $subjectList = Subject::pluck('name', 'id')->toArray();


            $subMksWtArr = [];
            if (!$subMksWtNoParticularArr->isEmpty()) {
                if (!$parSubMksData->isEmpty()) {
                    foreach ($parSubMksData as $item) {
                        $subMksWtArr[$item->module_id][$item->subject_id]['particular_mks'] = isset($subMksWtArr[$item->module_id][$item->subject_id]['particular_mks']) ? $subMksWtArr[$item->module_id][$item->subject_id]['particular_mks'] : 0;
                        $subMksWtArr[$item->module_id][$item->subject_id]['particular_mks'] += $item->mks;
                    }
                }
                foreach ($subMksWtNoParticularArr as $item) {
                    $totalSumParticular = $item->mks + (!empty($subMksWtArr[$item->module_id][$item->subject_id]['particular_mks']) ? $subMksWtArr[$item->module_id][$item->subject_id]['particular_mks'] : 0);
                    $subMksWtArr[$item->module_id][$item->subject_id]['total_sub_mks'] = !empty($totalSumParticular) ? $totalSumParticular : 0;
                    $subMksWtArr[$item->module_id][$item->subject_id]['total_sub_wt'] = $item->wt;
                }
            }
            //ENDOF SUBJECT WISE DATA


            //echo '<pre>';print_r($subMksWtArr);exit;




            if (!$eventWTDistrData->isEmpty()) {
                foreach ($eventWTDistrData as $item) {
                    $targetArr[$item->module_id][$item->subject_id][$item->event_id] = $item->name;
                    $markWtList[$item->module_id][$item->subject_id][$item->event_id]['mark'] = $item->mark;
                    $markWtList[$item->module_id][$item->subject_id][$item->event_id]['weight'] = $item->weight;
                }
            }

            $totalSubMksWtArr = [];
            if (!$parWTDistrData->isEmpty()) {
                foreach ($parWTDistrData as $item) {

                    $targetArr[$item->module_id][$item->subject_id][$item->event_id][$item->particular_id] = $item->name;

                        $markWtList[$item->module_id][$item->subject_id][$item->event_id][$item->particular_id]['mark'] = $item->mark;

                        $markWtList[$item->module_id][$item->subject_id][$item->event_id][$item->particular_id]['weight'] = $item->weight;
                        // total tatal mark particular wise

                        $totalParMksWtArr[$item->module_id][$item->subject_id][$item->event_id]['total_mark'] = !empty($totalParMksWtArr[$item->module_id][$item->subject_id][$item->event_id]['total_mark']) ? $totalParMksWtArr[$item->module_id][$item->subject_id][$item->event_id]['total_mark'] : 0;
                        $totalParMksWtArr[$item->module_id][$item->subject_id][$item->event_id]['total_mark'] += $markWtList[$item->module_id][$item->subject_id][$item->event_id][$item->particular_id]['mark'];

                        // total tatal weight particular wise
                        $totalParMksWtArr[$item->module_id][$item->subject_id][$item->event_id]['total_weight'] = !empty($totalParMksWtArr[$item->module_id][$item->subject_id][$item->event_id]['total_weight']) ? $totalParMksWtArr[$item->module_id][$item->subject_id][$item->event_id]['total_weight'] : 0;
                        $totalParMksWtArr[$item->module_id][$item->subject_id][$item->event_id]['total_weight'] += $markWtList[$item->module_id][$item->subject_id][$item->event_id][$item->particular_id]['weight'];

                        $totalParticular['total_particular_mark'] = !empty($totalParticular['total_particular_mark']) ? $totalParticular['total_particular_mark'] : 0;
                        $totalParticular['total_particular_mark'] += $item->mark;


                    //$totalSubMksWtArr[$item->module_id][$item->subject_id]['total_mark'] = !empty($totalParMksWtArr[$item->module_id][$item->subject_id][$item->event_id]['total_mark']) ? $totalParMksWtArr[$item->module_id][$item->subject_id][$item->event_id]['total_mark'] : 0;
                    $totalSubMksWtArr[$item->module_id][$item->subject_id]['total_weight'] = !empty($totalParMksWtArr[$item->module_id][$item->subject_id][$item->event_id]['total_weight']) ? $totalParMksWtArr[$item->module_id][$item->subject_id][$item->event_id]['total_weight'] : 0;
                }
            }

            // morshed start
            // get instructorList
            $instructorList = InstructorParameters::pluck('name', 'id')->toArray();
            //get instructor observation wt
            $instructorAssessmentInfo = InstructorWtDistr::where('batch_id', $request->batch_id)->get();
            if (!$instructorAssessmentInfo->isEmpty()) {
                foreach ($instructorAssessmentInfo as $instructor) {

                    $instructorNameAndWt[$instructor->instructor_id]['name'] = $instructorList[$instructor->instructor_id] ?? '';
                    $instructorNameAndWt[$instructor->instructor_id]['weight'] = $instructor->term1_weight + $instructor->term2_weight;
                }
            }
            $totalWeight = 0;
            foreach ($instructorNameAndWt as $instructorData) {
                if (isset($instructorData['weight'])) {
                    $totalWeight += $instructorData['weight'];
                }
            }

            //start: get mutual assmt wt
            $totalMutualAssessmentWt = CharacterAssmtWtDistr::where('batch_id', $request->batch_id)->where('character_assessment_id', 4)->pluck('weight')->first();
            //end: get mutual assmt wt

            //  get total obsn wt for Bn Comd, Dy Comdt, Comdt
            $observationMksWt = ObservationWtDistr::where('batch_id', $request->batch_id)->first();

            $totalBnComdWt =  (isset($observationMksWt->bn_comd_term1_weight) ? $observationMksWt->bn_comd_term1_weight : 0) + (isset($observationMksWt->bn_comd_term2_weight) ? $observationMksWt->bn_comd_term2_weight : 0);

            $totalDyComdtWt = (isset($observationMksWt->dy_comdt_term1_weight) ? $observationMksWt->dy_comdt_term1_weight : 0) + (isset($observationMksWt->dy_comdt_term2_weight) ? $observationMksWt->dy_comdt_term2_weight : 0);

            $totalComdtWt = (isset($observationMksWt->comdt_term1_weight) ? $observationMksWt->comdt_term1_weight : 0) + (isset($observationMksWt->comdt_term2_weight) ? $observationMksWt->comdt_term2_weight : 0);
            $totalObsnWeight =    $totalBnComdWt +  $totalDyComdtWt + $totalComdtWt;
            //end:  get total obsn wt for Bn Comd, Dy Comdt, Comdt;
            // Morshed end

            // grandTotal query
            $totalEventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                ->join('subject', 'subject.id', 'event_wt_distr.subject_id')->distinct('event_wt_distr.subject_id')
                ->where('event_wt_distr.batch_id', $request->batch_id)
                ->select('subject.id as subject_id', 'event.name as event_name', 'event_wt_distr.particular', 'event.id as event_id', 'event_wt_distr.mark', 'event_wt_distr.weight')
                ->orderBy('subject.order', 'asc')
                ->orderBy('event.order', 'asc')
                ->get();


            $totalEvent = [];
            if (!empty($totalEventArr)) {
                foreach ($totalEventArr as $item) {
                    $totalEvent['total_event_mark'] = !empty($totalEvent['total_event_mark']) ? $totalEvent['total_event_mark'] : 0;
                    $totalEvent['total_event_mark'] += $item->mark;

                    $totalEvent['total_event_weight'] = !empty($totalEvent['total_event_weight']) ? $totalEvent['total_event_weight'] : 0;
                    $totalEvent['total_event_weight'] += $item->weight;
                }
            }

            $totalParMksWtArr['event_grand_mark'] = $totalEvent['total_event_mark'] + (isset($totalParticular['total_particular_mark']) ? $totalParticular['total_particular_mark'] : 0);
            $totalParMksWtArr['event_grand_wt'] = $totalEvent['total_event_weight'];

            $observationMksWt = ObservationWtDistr::where('batch_id', $request->batch_id)->first();

            $totalParMksWtArr['oic_mark'] = isset($observationMksWt->oic_mark) ? $observationMksWt->oic_mark : 0;
            $totalParMksWtArr['ci_mark'] = isset($observationMksWt->ci_mark) ? $observationMksWt->ci_mark : 0;

            $totalParMksWtArr['oic_wt'] = isset($observationMksWt->oic_weight) ? $observationMksWt->oic_weight : 0;
            $totalParMksWtArr['ci_wt'] = isset($observationMksWt->ci_weight) ? $observationMksWt->ci_weight : 0;

            $totalParMksWtArr['grand_total_mark'] = $totalParMksWtArr['event_grand_mark'] + $totalParMksWtArr['oic_mark'] + $totalParMksWtArr['ci_mark'];
            $totalParMksWtArr['grand_total_wt'] = $totalParMksWtArr['event_grand_wt'] + $totalParMksWtArr['oic_wt'] + $totalParMksWtArr['ci_wt'] + $totalWeight + $totalMutualAssessmentWt +  $totalObsnWeight;


            $rowspanArr = $totalRowsapnCount = [];
            foreach ($targetArr as $moduleId => $moduleArr) {
                foreach ($moduleArr as $subjectId => $subjectArr) {
                    $subjectCounter = 0;
                    foreach ($subjectArr as $eventId => $eventArr) {
                        if (is_array($eventArr)) {
                            $rowspanArr[$subjectId][$eventId] = count($eventArr);
                            $subjectCounter++;
                        } else {
                            $rowspanArr[$subjectId]['no_particular'] = count($subjectArr);
                        }

                        // if ($request->view == 'pdf' || $request->view == 'excel') {
                        //     $rowspanArr[$subjectId]['no_particular'] = count($subjectArr);
                        // }
                    }

                    // if ($request->view == 'pdf' || $request->view == 'excel') {
                    //     $row = 1;
                    // } else {
                    $row = (!empty($subjectCounter)) ? $subjectCounter : 1;
                    // }

                    $totalRowsapnCount[$subjectId] = (!empty($rowspanArr[$subjectId]) ? array_sum($rowspanArr[$subjectId]) : 1) + $row;
                }
            }

            //endif row count
        }


        //echo '<pre>';print_r($totalRowsapnCount);exit;

        // generate true  end
        if ($request->view == 'print') {
            return view('report.markWtDistr.print.index')->with(compact(
                'request',
                'trainingYearList',
                'trainingYearInfo',
                'batchList',
                'centerList',
                'targetArr',
                'markWtList',
                'eventList',
                'totalParMksWtArr',
                'subMksWtArr',
                'subjectList',
                'totalRowsapnCount',
                'tradeEvMksTotal',
                'totalBnComdWt',
                'totalDyComdtWt',
                'totalComdtWt',
                'totalMutualAssessmentWt',
                'instructorNameAndWt'
            ));
        } elseif ($request->view == 'pdf') {

            // $pdf = Pdf::loadView('report.markWtDistr.print.index', compact(
            //     'request',
            //     'trainingYearList',
            //     'trainingYearInfo',
            //     'batchList',
            //     'centerList',
            //     'targetArr',
            //     'markWtList',
            //     'eventList',
            //     'totalParMksWtArr',
            //     'subMksWtArr',
            //     'subMksWtArr',
            //     'subjectList',
            //     'totalRowsapnCount',
            //     'tradeEvMksTotal',
            //     'totalBnComdWt',
            //     'totalDyComdtWt',
            //     'totalComdtWt',
            //     'totalMutualAssessmentWt',
            //     'instructorNameAndWt'
            // ))
            //     ->setPaper('a2', 'landascape')
            //     //                    ->setPaper('a2', 'landascape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('mark_wt_distr_report.pdf');

            $mpdf = new \Mpdf\Mpdf([
                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('report.markWtDistr.print.index',  compact('request',
            'trainingYearList',
            'trainingYearInfo',
            'batchList',
            'centerList',
            'targetArr',
            'markWtList',
            'eventList',
            'totalParMksWtArr',
            'subMksWtArr',
            'subMksWtArr',
            'subjectList',
            'totalRowsapnCount',
            'tradeEvMksTotal',
            'totalBnComdWt',
            'totalDyComdtWt',
            'totalComdtWt',
            'totalMutualAssessmentWt',
            'instructorNameAndWt'))->render();

            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();
            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('mark_wt_distr_report.pdf');

        } elseif ($request->view == 'excel') {

            $viewFile = 'report.markWtDistr.print.index';
            $downLoadFileName = 'mark_wt_distr_report.xlsx';

            $data['request'] = $request;
            $data['trainingYearList'] = $trainingYearList;
            $data['batchList'] = $batchList;
            $data['centerList'] = $centerList;
            $data['targetArr'] = $targetArr;
            $data['markWtList'] = $markWtList;
            $data['eventList'] = $eventList;
            $data['totalParMksWtArr'] = $totalParMksWtArr;
            $data['subMksWtArr'] = $subMksWtArr;
            $data['subjectList'] = $subjectList;
            $data['totalRowsapnCount'] = $totalRowsapnCount;
            $data['tradeEvMksTotal'] = $tradeEvMksTotal;
            $data['instructorNameAndWt'] = $instructorNameAndWt;
            $data['totalMutualAssessmentWt'] = $totalMutualAssessmentWt;
            $data['totalBnComdWt'] = $totalBnComdWt;
            $data['totalDyComdtWt'] = $totalDyComdtWt;
            $data['totalComdtWt'] = $totalComdtWt;


            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);
        } else {
            return view('report.markWtDistr.index')->with(compact(
                'request',
                'trainingYearList',
                'trainingYearInfo',
                'batchList',
                'centerList',
                'targetArr',
                'markWtList',
                'eventList',
                'totalParMksWtArr',
                'subMksWtArr',
                'subjectList',
                'totalRowsapnCount',
                'tradeEvMksTotal',
                'observationMksWt',
                'totalBnComdWt',
                'totalDyComdtWt',
                'totalComdtWt',
                'totalMutualAssessmentWt',
                'instructorNameAndWt'
            ));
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
            $html = view('report.markWtDistr.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getCenter(Request $request)
    {
        $html = '';
        $centerList = CenterToBatch::where('batch_id', $request->batch_id)
            ->join('center', 'center.id', '=', 'center_to_batch.center_id')
            ->pluck('center.name', 'center.id')->toArray();

        if (!empty($centerList)) {
            $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
            $html = view('report.markWtDistr.showCenter', compact('centerList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function filter(Request $request)
    {
        $messages = [];
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
        ];
        // if (in_array(Auth::user()->group_id, ['1', '2'])) {
        //     $rules['center_id'] = 'required|not_in:0';
        // }

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('markWtDistr?training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id )
                ->withInput()
                ->withErrors($validator);
        }

        return redirect('markWtDistr?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id);
    }

}
