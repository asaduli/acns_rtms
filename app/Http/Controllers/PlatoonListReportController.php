<?php

namespace App\Http\Controllers;

use App\Models\CenterToBatch;
use App\Models\RecruitBatch;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use Auth;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExcelExport;
use DB;
use Validator;
use App\Models\CompanyToPlatoon;
use App\Models\PlatoonToBatch;


class PlatoonListReportController extends Controller
{

    public function index(Request $request)
    {

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();
        $centerList = $targetArr = $termArr = [];
        //get center List before and after generate report

        $companyArr = CompanyToPlatoon::join('company', 'company.id', '=', 'company_to_platoon.company_id')
            ->where('company_to_platoon.batch_id', $request->batch_id)
            ->where('company_to_platoon.center_id', 1)
            ->pluck('company.name', 'company.id')->toArray();

        $companyList = array('0' => __('label.SELECT_COMPANY_OPT')) + $companyArr;



        $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $request->batch_id)
            ->where('term_to_batch.center_id', 1)
            ->pluck('term.name', 'term.id')->toArray();

        $termList = ['0' => __('label.SELECT_TERM_OPT')] + $termList;

        $platoonArr = [];
        if ($request->generate == 'true') {

            if (!empty($request->company_id)) {

                //company wise
                $companyWisePlatoon = CompanyToPlatoon::where('company_to_platoon.batch_id', $request->batch_id)
                    ->where('company_to_platoon.company_id', $request->company_id)
                    ->where('company_to_platoon.center_id', 1)
                    ->pluck('company_to_platoon.platoon_id')->toArray();
            }
            //company wise
            $platoonArr = PlatoonToBatch::join('platoon', 'platoon.id', '=', 'platoon_to_batch.platoon_id')
                ->where('platoon_to_batch.batch_id', $request->batch_id)
                ->where('platoon_to_batch.center_id', 1)->where('platoon_to_batch.center_id', 1);

            if (!empty($request->company_id)) {
                $platoonArr = $platoonArr->whereIn('platoon_to_batch.platoon_id', $companyWisePlatoon);
            }
            $platoonArr = $platoonArr->select(
                'platoon_to_batch.*',
                'platoon.name as platoon_name',
            )->get();
        }
        if ($request->view == 'print') {
            return view('report.platoonList.print.index')->with(compact(
                'request',
                'trainingYearList',
                'batchList',
                'centerList',
                'termList',
                'platoonArr',
                'targetArr',
                'termArr',
                'companyList'
            ));
        } elseif ($request->view == 'pdf') {
            $pdf = Pdf::loadView('report.platoonList.print.index', compact(
                'request',
                'trainingYearList',
                'batchList',
                'centerList',
                'termList',
                'platoonArr',
                'targetArr',
                'termArr',
                'companyList'
            ))
                ->setPaper('a4', 'landscape')
                ->setOption(['defaultFont' => 'sans-serif']);
            return $pdf->download('platoon_list.pdf');
        } elseif ($request->view == 'excel') {

            $viewFile = 'report.platoonList.print.index';
            $downLoadFileName = 'platoon_list.xlsx';

            $data['request'] = $request;
            $data['trainingYearList'] = $trainingYearList;
            $data['batchList'] = $batchList;
            $data['centerList'] = $centerList;
            $data['termList'] = $termList;
            $data['platoonArr'] = $platoonArr;
            $data['companyList'] = $companyList;

            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);
        } else {
            return view('report.platoonList.index')->with(compact(
                'request',
                'trainingYearList',
                'batchList',
                'centerList',
                'termList',
                'platoonArr',
                'targetArr',
                'termArr',
                'companyList'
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
            $html = view('report.platoonList.showBatch', compact('batchList'))->render();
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
            $center = view('report.platoonList.showCenter', compact('centerList'))->render();
        }
        return response()->json(['center' => $center]);
    }

    public function getTerm(Request $request)
    {
        $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $request->batch_id);
        if (!empty($request->center_id)) {
            $termList = $termList->where('term_to_batch.center_id', $request->center_id);
        } else {
            $termList = $termList->where('term_to_batch.center_id', 1);
        }

        $termList = $termList->pluck('term.name', 'term.id')->toArray();
        $termList = ['0' => __('label.SELECT_TERM_OPT')] + $termList;

        $html = view('report.platoonList.getTerm', compact('termList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getCompany(Request $request)
    {
        $company = '';
        //get center list

        $companyArr = CompanyToPlatoon::join('company', 'company.id', '=', 'company_to_platoon.company_id')
            ->where('company_to_platoon.batch_id', $request->batch_id)
            ->where('company_to_platoon.center_id', 1)
            ->pluck('company.name', 'company.id')->toArray();

        $companyList = array('0' => __('label.SELECT_COMPANY_OPT')) + $companyArr;

        if (!empty($companyList)) {
            $company = view('report.recruitList.showCompany', compact('companyList'))->render();
        }
        return response()->json(['company' => $company]);
    }

    public function filter(Request $request)
    {
        $messages = [];
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('platoonList?training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id . '&term_id=' . $request->term_id
                . '&company_id=' . $request->company_id)
                ->withInput()
                ->withErrors($validator);
        }

        return redirect('platoonList?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id . '&term_id=' . $request->term_id
            . '&company_id=' . $request->company_id);
    }

    //excel file download function

}
