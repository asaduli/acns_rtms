<?php

namespace App\Http\Controllers;

use App\Models\CenterToBatch;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use App\Models\Recruit;
use App\Models\AcademicLevel;
use App\Models\Board;
use App\Models\Grade;
use App\Models\RecDivision;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExcelExport;

use Validator;
use DB;

class AcademicReportController extends Controller {

    public function index(Request $request) {

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
                        ->where('status', '!=', '0')
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();

        //get center List before and after generate report
        $centerList = [];


        $divisionList = ['0' => __('label.SELECT_DIVISION_OPT')] + RecDivision::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $academicLevelList = ['0' => __('label.SELECT_ACADEMIC_LEVEL_OPT')] + AcademicLevel::where('status', '1')->pluck('name', 'id')->toArray();
        $boardList = ['0' => __('label.SELECT_BOARD_OPT')] + Board::pluck('name', 'id')->toArray();
        $gradeArr = Grade::pluck('name', 'id')->toArray();
        $gradeList = ['0' => __('label.SELECT_GRADE_OPT')] + $gradeArr;

        //academic summary
        $academicSummary = Recruit::join('rec_edu_level', 'rec_edu_level.recruit_id', '=', 'recruit.id')
        ->where('recruit.center_id', 1);
        if (!empty($request->batch_id)) {
            $academicSummary = $academicSummary->where('recruit.batch_id', $request->batch_id);
        }
        if (!empty($request->academic_level_id)) {
            $academicSummary = $academicSummary->where('rec_edu_level.academic_level_id', $request->academic_level_id);
        }
        if (!empty($request->board_id)) {
            $academicSummary = $academicSummary->where('rec_edu_level.board_id', $request->board_id);
        }
        if (!empty($request->division)) {
            $academicSummary = $academicSummary->where('rec_edu_level.division', $request->division);
        }

        if (!empty($request->from_grade_id) && !empty($request->to_grade_id)) {
            $academicSummary = $academicSummary->whereBetween('rec_edu_level.grade_id', [$request->from_grade_id, $request->to_grade_id]);
        }
        $academicSummary = $academicSummary->groupBy('rec_edu_level.academic_level_id','rec_edu_level.grade_id')
                        ->orderBy('rec_edu_level.grade_id', 'asc')
                        ->select('rec_edu_level.academic_level_id', 'rec_edu_level.grade_id', DB::raw('COUNT(recruit.id) as total_rect'))->get();

        $academicSummaryArr = [];
        if (!$academicSummary->isEmpty()) {
            foreach ($academicSummary as $item) {
                $academicSummaryArr[$item->academic_level_id]['academic_level'] = $item->academic_level_id;
                $academicSummaryArr[$item->academic_level_id][$item->grade_id] = $item->total_rect;
            }
        }



//        end summary
        //rect details academic level

            $centerId = 1;

        $academicLevelInfo = '';
        if (!empty($request->batch_id) && !empty($centerId) && !empty($request->academic_level_id) && !empty($request->board_id) && !empty($request->division)) {
            $academicLevelInfo = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                    ->join('rec_edu_level', 'rec_edu_level.recruit_id', '=', 'recruit.id')
                    ->join('rec_grade', 'rec_grade.id', '=', 'rec_edu_level.grade_id')
                    ->where('recruit.batch_id', $request->batch_id)
                    ->where('recruit.center_id', $centerId)
                    ->where('rec_edu_level.academic_level_id', $request->academic_level_id)
                    ->where('rec_edu_level.board_id', $request->board_id)
                    ->where('rec_edu_level.division', $request->division);
            if (!empty($request->from_grade_id) && !empty($request->to_grade_id)) {
                $academicLevelInfo = $academicLevelInfo->whereBetween('rec_edu_level.grade_id', [$request->from_grade_id, $request->to_grade_id]);
            }
            $academicLevelInfo = $academicLevelInfo->orderBy('recruit.recruit_no', 'asc')
                            ->select('recruit.id', 'recruit.recruit_no', 'recruit.full_name', 'recruit.photo'
                                     , 'recruit.ht_ft'
                        , 'recruit.ht_inch', DB::raw("((ht_ft * 12) + ht_inch) as height_in_inch"), 'recruit.date_of_birth', 'rec_grade.name as grade'
                                    , 'arms_service.code', 'rec_edu_level.result', 'rec_edu_level.grade_id')->get();
        }



        if ($request->view == 'print') {
            return view('report.academicReport.print.index')->with(compact('request', 'trainingYearList', 'batchList'
                                    , 'centerList', 'academicSummaryArr', 'academicLevelInfo', 'centerId'
                                    , 'divisionList', 'academicLevelList', 'boardList', 'gradeList', 'gradeArr'));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.academicReport.print.index', compact('request', 'trainingYearList', 'batchList'
            //                         , 'centerList', 'academicSummaryArr', 'academicLevelInfo', 'centerId'
            //                         , 'divisionList', 'academicLevelList', 'boardList', 'gradeList', 'gradeArr'))
            //         ->setPaper('a4', 'landscape')
            //         ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('academic_report.pdf');
            $mpdf = new \Mpdf\Mpdf([
                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('report.academicReport.print.index',  compact('request', 'trainingYearList', 'batchList'
            , 'centerList', 'academicSummaryArr', 'academicLevelInfo', 'centerId'
            , 'divisionList', 'academicLevelList', 'boardList', 'gradeList', 'gradeArr'))->render();
            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();
            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('academic_report.pdf');
        } elseif ($request->view == 'excel') {

            $viewFile = 'report.academicReport.print.index';
            $downLoadFileName = 'academic_report.xlsx';

            $data['request'] = $request;
            $data['trainingYearList'] = $trainingYearList;
            $data['batchList'] = $batchList;
            $data['centerList'] = $centerList;
            $data['academicSummaryArr'] = $academicSummaryArr;
            $data['academicLevelInfo'] = $academicLevelInfo;
            $data['centerId'] = $centerId;
            $data['divisionList'] = $divisionList;
            $data['academicLevelList'] = $academicLevelList;
            $data['boardList'] = $boardList;
            $data['gradeList'] = $gradeList;
            $data['gradeArr'] = $gradeArr;


            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);

            // $this->downloadExcel($request, $trainingYearList, $batchList, $centerList, $academicSummaryArr
            //         , $academicLevelInfo, $centerId, $divisionList, $academicLevelList, $boardList, $gradeList, $gradeArr);


            } else {
            return view('report.academicReport.index')->with(compact('request', 'trainingYearList', 'batchList'
                                    , 'centerList', 'academicSummaryArr', 'academicLevelInfo', 'centerId'
                                    , 'divisionList', 'academicLevelList', 'boardList', 'gradeList', 'gradeArr'));
        }
    }

    public function getBatch(Request $request) {
        $html = '';
        $batchList = RecruitBatch::where('training_year_id', $request->training_year_id)
                        ->where('status', '!=', '0')
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();
        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $html = view('report.academicReport.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getCenter(Request $request) {
        $center = '';
        //get center list
        $centerList = ['0' => __('label.SELECT_CENTER_OPT')] + CenterToBatch::where('center_to_batch.batch_id', $request->batch_id)
                        ->join('center', 'center.id', '=', 'center_to_batch.center_id')
                        ->where('center.status', '1')
                        ->pluck('center.name', 'center.id')->toArray();
        if (!empty($centerList)) {
            $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
            $center = view('report.academicReport.showCenter', compact('centerList'))->render();
        }
        return response()->json(['center' => $center]);
    }

    public function getRect(Request $request) {

        $recruitTradeArr = ['1' => __('label.TRADE_1'), '2' => __('label.TRADE_2')];
        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
                        ->where('status', '!=', '0')
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();

        //get center List before and after generate report
        $centerList = [];


        $divisionList = ['0' => __('label.SELECT_DIVISION_OPT')] + RecDivision::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $academicLevelList = ['0' => __('label.SELECT_ACADEMIC_LEVEL_OPT')] + AcademicLevel::where('status', '1')->pluck('name', 'id')->toArray();
        $boardList = ['0' => __('label.SELECT_BOARD_OPT')] + Board::pluck('name', 'id')->toArray();
        $gradeArr = Grade::pluck('name', 'id')->toArray();
        $gradeList = ['0' => __('label.SELECT_GRADE_OPT')] + $gradeArr;


        $academicLevelInfo = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->join('rec_edu_level', 'rec_edu_level.recruit_id', '=', 'recruit.id')
                ->join('rec_grade', 'rec_grade.id', '=', 'rec_edu_level.grade_id')
                ->where('recruit.center_id',1);
        if (!empty($request->batch_id)) {
            $academicLevelInfo = $academicLevelInfo->where('recruit.batch_id', $request->batch_id);
        }

        if (!empty($request->academic_level_id)) {
            $academicLevelInfo = $academicLevelInfo->where('rec_edu_level.academic_level_id', $request->academic_level_id);
        }
        if (!empty($request->board_id)) {
            $academicLevelInfo = $academicLevelInfo->where('rec_edu_level.board_id', $request->board_id);
        }
        if (!empty($request->division)) {
            $academicLevelInfo = $academicLevelInfo->where('rec_edu_level.division', $request->division);
        }
        if (!empty($request->grade_id)) {
            $academicLevelInfo = $academicLevelInfo->where('rec_edu_level.grade_id', $request->grade_id);
        }
        $academicLevelInfo = $academicLevelInfo->orderBy('recruit.recruit_no', 'asc')
                ->select('recruit.id', 'recruit.recruit_no', 'recruit.army_no', 'recruit.full_name', 'recruit.photo'
                         , 'recruit.ht_ft'
                        , 'recruit.ht_inch', DB::raw("((ht_ft * 12) + ht_inch) as height_in_inch"), 'recruit.date_of_birth', 'rec_grade.name as grade'
                        , 'arms_service.code', 'rec_edu_level.result', 'rec_edu_level.grade_id')
                ->get();

        $view = view('report.academicReport.showRect', compact('request', 'academicLevelInfo'
                        , 'recruitTradeArr', 'trainingYearList', 'batchList', 'centerList'
                        , 'divisionList', 'academicLevelList', 'boardList', 'gradeArr', 'gradeList'))->render();
        return response()->json(['html' => $view]);
    }

    public function getRectPrint(Request $request) {

        $recruitTradeArr = ['1' => __('label.TRADE_1'), '2' => __('label.TRADE_2')];

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
                        ->where('status', '!=', '0')
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();

        //get center List before and after generate report
        $centerList = [];

        $divisionList = ['0' => __('label.SELECT_DIVISION_OPT')] + RecDivision::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $academicLevelList = ['0' => __('label.SELECT_ACADEMIC_LEVEL_OPT')] + AcademicLevel::where('status', '1')->pluck('name', 'id')->toArray();
        $boardList = ['0' => __('label.SELECT_BOARD_OPT')] + Board::pluck('name', 'id')->toArray();
        $gradeArr = Grade::pluck('name', 'id')->toArray();
        $gradeList = ['0' => __('label.SELECT_GRADE_OPT')] + $gradeArr;


        $academicLevelInfo = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->join('rec_edu_level', 'rec_edu_level.recruit_id', '=', 'recruit.id')
                ->join('rec_grade', 'rec_grade.id', '=', 'rec_edu_level.grade_id')
                ->where('recruit.center_id', 1);
        if (!empty($request->batch_id)) {
            $academicLevelInfo = $academicLevelInfo->where('recruit.batch_id', $request->batch_id);
        }

        if (!empty($request->academic_level_id)) {
            $academicLevelInfo = $academicLevelInfo->where('rec_edu_level.academic_level_id', $request->academic_level_id);
        }
        if (!empty($request->board_id)) {
            $academicLevelInfo = $academicLevelInfo->where('rec_edu_level.board_id', $request->board_id);
        }
        if (!empty($request->division)) {
            $academicLevelInfo = $academicLevelInfo->where('rec_edu_level.division', $request->division);
        }
        if (!empty($request->grade_id)) {
            $academicLevelInfo = $academicLevelInfo->where('rec_edu_level.grade_id', $request->grade_id);
        }
        $academicLevelInfo = $academicLevelInfo->orderBy('recruit.recruit_no', 'asc')
                ->select('recruit.id', 'recruit.recruit_no', 'recruit.army_no', 'recruit.full_name', 'recruit.photo'
                         , 'recruit.ht_ft'
                        , 'recruit.ht_inch', DB::raw("((ht_ft * 12) + ht_inch) as height_in_inch"), 'recruit.date_of_birth', 'rec_grade.name as grade'
                        , 'arms_service.code', 'rec_edu_level.result', 'rec_edu_level.grade_id')
                ->get();

        if ($request->view == 'print') {
            return view('report.academicReport.print.rectPrint')->with(compact('request', 'academicLevelInfo'
                                    , 'recruitTradeArr', 'trainingYearList', 'batchList', 'centerList'
                                    , 'divisionList', 'academicLevelList', 'boardList', 'gradeArr', 'gradeList'));
        } elseif ($request->view == 'pdf') {
//             $pdf = Pdf::loadView('report.academicReport.print.rectPrint', compact('request', 'academicLevelInfo'
//                                     , 'recruitTradeArr', 'trainingYearList', 'batchList', 'centerList'
//                                     , 'divisionList', 'academicLevelList', 'boardList', 'gradeArr', 'gradeList'))
//                     ->setPaper('a4', 'landscape')
//                     ->setOption(['defaultFont' => 'sans-serif']);
//             return $pdf->download('recruit_list.pdf');
// //                         return $pdf->stream();
            $mpdf = new \Mpdf\Mpdf([
                'default_font' => 'nikosh',
                'mode' => 'utf-8',
                'format' => 'A4-L',
            ]);
            $html = view('report.academicReport.print.rectPrint',  compact('request', 'academicLevelInfo'
            , 'recruitTradeArr', 'trainingYearList', 'batchList', 'centerList'
            , 'divisionList', 'academicLevelList', 'boardList', 'gradeArr', 'gradeList'))->render();

            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();
            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('recruit_list.pdf');
        } elseif ($request->view == 'excel') {

            $viewFile = 'report.academicReport.print.rectPrint';
            $downLoadFileName = 'academic_report.xlsx';

            $data['request'] = $request;
            $data['academicLevelInfo'] = $academicLevelInfo;
            $data['recruitTradeArr'] = $recruitTradeArr;
            $data['trainingYearList'] = $trainingYearList;
            $data['batchList'] = $batchList;
            $data['centerList'] = $centerList;
            $data['divisionList'] = $divisionList;
            $data['academicLevelList'] = $academicLevelList;
            $data['boardList'] = $boardList;
            $data['gradeArr'] = $gradeArr;
            $data['gradeList'] = $gradeList;
            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);
        }
    }

    public function filter(Request $request) {
        $messages = [];
        $rules = [];
        if (!empty($request->from_grade_id)) {
            $rules['to_grade_id'] = 'required|not_in:0';
        }
        if (!empty($request->to_grade_id)) {
            $rules['from_grade_id'] = 'required|not_in:0';
        }
        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('academicReport?generate=true&training_year_id='
                                    . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id
                                    . '&academic_level_id=' . $request->academic_level_id . '&board_id=' . $request->board_id . '&division=' . $request->division
                                    . '&from_grade_id=' . $request->from_grade_id . '&to_grade_id=' . $request->to_grade_id)
                            ->withInput()
                            ->withErrors($validator);
        }

        return redirect('academicReport?generate=true&training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id
                . '&academic_level_id=' . $request->academic_level_id . '&board_id=' . $request->board_id . '&division=' . $request->division
                . '&from_grade_id=' . $request->from_grade_id . '&to_grade_id=' . $request->to_grade_id);
    }

}
