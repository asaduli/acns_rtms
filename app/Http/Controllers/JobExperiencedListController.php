<?php

namespace App\Http\Controllers;

use App\Models\CenterToBatch;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use App\Models\Recruit;
use Auth;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExcelExport;

use DB;

class JobExperiencedListController extends Controller
{

    public function index(Request $request)
    {

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();

        //get center List before and after generate report
        $centerList = [];



        $jobExpSummary = Recruit::join('rec_govt_job_experience', 'rec_govt_job_experience.recruit_id', '=', 'recruit.id')
            ->join('center', 'center.id', '=', 'recruit.center_id')
            ->join('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id')
            ->where('recruit.center_id', 1);
        if (!empty($request->batch_id)) {
            $jobExpSummary = $jobExpSummary->where('recruit.batch_id', $request->batch_id);
        }
        $jobExpSummary = $jobExpSummary->where('rec_govt_job_experience.applicable_status', '1');
        if (!empty(1)) {


            $jobExpSummary = $jobExpSummary->groupBy('recruit.id')->groupBy('recruit.batch_id', 'recruit_batch.name')
                ->orderBy('recruit.batch_id', 'asc')
                ->select('recruit_batch.name as batch_name', 'recruit.batch_id', 'recruit.id', DB::raw('COUNT(recruit.id) as total_rect'))->get();
        } else {
            $jobExpSummary = $jobExpSummary->groupBy('recruit.id')->groupBy('recruit.center_id')
                ->orderBy('recruit.center_id', 'asc')
                ->select('center.name as center_name', 'recruit.center_id', 'recruit.id', DB::raw('COUNT(recruit.id) as total_rect'))->get();
        }




        $jobExpSummaryArr = [];
        if (!$jobExpSummary->isEmpty()) {
            foreach ($jobExpSummary as $item) {
                if (!empty(1)) {
                    $jobExpSummaryArr[$item->batch_id]['total'][$item->id] = $item->id;
                    $jobExpSummaryArr[$item->batch_id]['batch_name'] = $item->batch_name;
                    $jobExpSummaryArr[$item->batch_id]['total_rect'] = count($jobExpSummaryArr[$item->batch_id]['total']);
                } else {
                    $jobExpSummaryArr[$item->center_id]['total'][$item->id] = $item->id;
                    $jobExpSummaryArr[$item->center_id]['center_name'] = $item->center_name;
                    $jobExpSummaryArr[$item->center_id]['total_rect'] = count($jobExpSummaryArr[$item->center_id]['total']);
                }
            }
        }

        //rect details religion wise

            $centerId = 1;

        $jobExpRectInfo = '';
        if (!empty($request->batch_id) && !empty($centerId)) {
            $jobExpRectInfo = Recruit::with('govtJobExperience')->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->join('rec_govt_job_experience', 'rec_govt_job_experience.recruit_id', '=', 'recruit.id')
                ->where('recruit.batch_id', $request->batch_id)
                ->where('recruit.center_id', $centerId)
                ->where('rec_govt_job_experience.applicable_status', '1')
                ->groupBy('recruit.id', 'recruit.recruit_no', 'recruit.full_name', 'recruit.photo',
                          'recruit.ht_ft', 'recruit.ht_inch', 'recruit.date_of_birth',
                          'arms_service.code', 'rec_govt_job_experience.institute_name',
                          'rec_govt_job_experience.appointment', 'rec_govt_job_experience.from_date',
                          'rec_govt_job_experience.to_date' )
                ->orderBy('recruit.recruit_no', 'asc')
                ->select(
                    'recruit.id',
                    'recruit.recruit_no',
                    'recruit.full_name',
                    'recruit.photo',
                    'recruit.ht_ft',
                    'recruit.ht_inch',
                    DB::raw("((ht_ft * 12) + ht_inch) as height_in_inch"),
                    'recruit.date_of_birth',
                    'arms_service.code',
                    'rec_govt_job_experience.institute_name',
                    'rec_govt_job_experience.appointment',
                    'rec_govt_job_experience.from_date',
                    'rec_govt_job_experience.to_date'
                )->get();
        }


        if ($request->view == 'print') {
            return view('report.jobExperiencedList.print.index')->with(compact(
                'request',
                'trainingYearList',
                'batchList',
                'centerList',
                'jobExpSummaryArr',
                'jobExpRectInfo',
                'centerId'
            ));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.jobExperiencedList.print.index', compact(
            //     'request',
            //     'trainingYearList',
            //     'batchList',
            //     'centerList',
            //     'jobExpSummaryArr',
            //     'jobExpRectInfo',
            //     'centerId'
            // ))
            //     ->setPaper('a4', 'landscape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('job_experienced_list.pdf');
            $mpdf = new \Mpdf\Mpdf([

                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('report.jobExperiencedList.print.index',  compact(
                'request',
                'trainingYearList',
                'batchList',
                'centerList',
                'jobExpSummaryArr',
                'jobExpRectInfo',
                'centerId'
            ))->render();

            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();
            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('job_experienced_list.pdf');
        } elseif ($request->view == 'excel') {

            $viewFile = 'report.jobExperiencedList.print.index';
            $downLoadFileName = 'job_experienced_list.xlsx';

            $data['request'] = $request;
            $data['trainingYearList'] = $trainingYearList;
            $data['batchList'] = $batchList;
            $data['centerList'] = $centerList;
            $data['jobExpSummaryArr'] = $jobExpSummaryArr;
            $data['jobExpRectInfo'] = $jobExpRectInfo;
            $data['centerId'] = $centerId;

            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);


        } else {
            return view('report.jobExperiencedList.index')->with(compact(
                'request',
                'trainingYearList',
                'batchList',
                'centerList',
                'jobExpSummaryArr',
                'jobExpRectInfo',
                'centerId'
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
            $html = view('report.jobExperiencedList.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getCenter(Request $request)
    {
        $center = '';
        //get center list
        $centerList = ['0' => __('label.SELECT_CENTER_OPT')] + CenterToBatch::where('center_to_batch.batch_id', $request->batch_id)
            ->join('center', 'center.id', '=', 'center_to_batch.center_id')
            ->where('center.status', '1')
            ->pluck('center.name', 'center.id')->toArray();
        if (!empty($centerList)) {
            $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
            $center = view('report.jobExperiencedList.showCenter', compact('centerList'))->render();
        }
        return response()->json(['center' => $center]);
    }

    public function filter(Request $request)
    {
        return redirect('jobExperiencedList?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id);
    }

    public function getRect(Request $request)
    {

        $recruitTradeArr = ['1' => __('label.TRADE_1'), '2' => __('label.TRADE_2')];
        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();

        //get center List before and after generate report
        $centerList = [];


        $jobExpRectInfo = Recruit::with('govtJobExperience')->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->join('rec_govt_job_experience', 'rec_govt_job_experience.recruit_id', '=', 'recruit.id')
            ->where('recruit.center_id', $request->center_id);
        if (!empty($request->batch_id)) {
            $jobExpRectInfo = $jobExpRectInfo->where('recruit.batch_id', $request->batch_id);
        }
        $jobExpRectInfo = $jobExpRectInfo->where('rec_govt_job_experience.applicable_status', '1')
            ->groupBy('recruit.id')
            ->orderBy('recruit.recruit_no', 'asc')
            ->select(
                'recruit.id',
                'recruit.recruit_no',
                'recruit.full_name',
                'recruit.photo',
                'recruit.ht_ft',
                'recruit.ht_inch',
                DB::raw("((ht_ft * 12) + ht_inch) as height_in_inch"),
                'recruit.date_of_birth',
                'arms_service.code',
                'rec_govt_job_experience.institute_name',
                'rec_govt_job_experience.appointment',
                'rec_govt_job_experience.from_date',
                'rec_govt_job_experience.to_date'
            )
            ->get();


        $view = view('report.jobExperiencedList.showRect', compact(
            'request',
            'jobExpRectInfo',
            'recruitTradeArr',
            'trainingYearList',
            'batchList',
            'centerList'
        ))->render();

        return response()->json(['html' => $view]);
    }

    public function getRectPrint(Request $request)
    {

        $recruitTradeArr = ['1' => __('label.TRADE_1'), '2' => __('label.TRADE_2')];

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();

        //get center List before and after generate report
        $centerList = [];


        $jobExpRectInfo = Recruit::with('govtJobExperience')->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->join('rec_govt_job_experience', 'rec_govt_job_experience.recruit_id', '=', 'recruit.id')
            ->where('recruit.center_id', $request->center_id);
        if (!empty($request->batch_id)) {
            $jobExpRectInfo = $jobExpRectInfo->where('recruit.batch_id', $request->batch_id);
        }

        $jobExpRectInfo = $jobExpRectInfo->where('rec_govt_job_experience.applicable_status', '1')
            ->groupBy('recruit.id')
            ->orderBy('recruit.recruit_no', 'asc')
            ->select(
                'recruit.id',
                'recruit.recruit_no',
                'recruit.full_name',
                'recruit.photo',
                'recruit.ht_ft',
                'recruit.ht_inch',
                DB::raw("((ht_ft * 12) + ht_inch) as height_in_inch"),
                'recruit.date_of_birth',
                'arms_service.code',
                'rec_govt_job_experience.institute_name',
                'rec_govt_job_experience.appointment',
                'rec_govt_job_experience.from_date',
                'rec_govt_job_experience.to_date'
            )
            ->get();


        if ($request->view == 'print') {
            return view('report.jobExperiencedList.print.rectPrint')->with(compact(
                'request',
                'jobExpRectInfo',
                'recruitTradeArr',
                'trainingYearList',
                'batchList',
                'centerList'
            ));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.jobExperiencedList.print.rectPrint', compact(
            //     'request',
            //     'jobExpRectInfo',
            //     'recruitTradeArr',
            //     'trainingYearList',
            //     'batchList',
            //     'centerList'
            // ))
            //     ->setPaper('a4', 'landscape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('recruit_list.pdf');

            $mpdf = new \Mpdf\Mpdf([

                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('report.jobExperiencedList.print.rectPrint',  compact(
                'request',
                'jobExpRectInfo',
                'recruitTradeArr',
                'trainingYearList',
                'batchList',
                'centerList'
            ))->render();

            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();
            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('recruit_list.pdf');
        } elseif ($request->view == 'excel') {


            $viewFile = 'report.jobExperiencedList.print.rectPrint';
            $downLoadFileName = 'recruit_list.xlsx';

            $data['request'] = $request;
            $data['jobExpRectInfo'] = $jobExpRectInfo;
            $data['recruitTradeArr'] = $recruitTradeArr;
            $data['trainingYearList'] = $trainingYearList;
            $data['batchList'] = $batchList;
            $data['centerId'] = $centerList;

            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);

            // $this->downloadExcelRect(
            //     $request,
            //     $jobExpRectInfo,
            //     $recruitTradeArr,
            //     $trainingYearList,
            //     $batchList,
            //     $centerList
            // );
        }
    }

}
