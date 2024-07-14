<?php

namespace App\Http\Controllers;

use App\CenterToBatch;
use App\PlCmdrToPlatoon;
use App\RecruitBatch;
use App\TermToBatch;
use App\TrainingYear;
use Auth;
use Illuminate\Http\Request;
use PDF;
use Validator;

class StudentListReportController extends Controller
{

    public function index(Request $request)
    {

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();

        //get center List before and after generate report
        if (in_array(Auth::user()->group_id, ['1', '2', '3'])) {
            $centerList = CenterToBatch::where('batch_id', $request->batch_id)
                ->where('status', '1')
                ->join('center', 'center.id', '=', 'center_to_batch.center_id')
                ->pluck('center.name', 'center.id')->toArray();
            $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
        }

        $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $request->batch_id);
        if (!empty($request->center_id)) {
            $termList = $termList->where('term_to_batch.center_id', $request->center_id);
        } else {
            $termList = $termList->where('term_to_batch.center_id', Auth::user()->center_id);
        }
        $termList = $termList->pluck('term.name', 'term.id')->toArray();
        $termList = ['0' => __('label.SELECT_TERM_OPT')] + $termList;

        $platoonList = PlCmdrToPlatoon::join('platoon', 'platoon.id', '=', 'pl_cmdr_to_platoon.platoon_id')
            ->where('pl_cmdr_to_platoon.batch_id', $request->batch_id);
        if (!empty($request->center_id)) {
            $platoonList = $platoonList->where('pl_cmdr_to_platoon.center_id', $request->center_id);
        } else {
            $platoonList = $platoonList->where('pl_cmdr_to_platoon.center_id', Auth::user()->center_id);
        }

        $platoonList = $platoonList->where('pl_cmdr_to_platoon.term_id', $request->term_id)
            ->pluck('platoon.name', 'platoon.id')->toArray();

        $platoonList = ['0' => __('label.SELECT_PLATOON_OPT')] + $platoonList;

        if ($request->generate == 'true') {

        $recruitArr = RecruitToPlatoon::join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
            ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->where('recruit_to_platoon.batch_id', $request->batch_id);
            if (!empty($request->center_id)) {    
                $recruitArr =$recruitArr->where('recruit_to_platoon.center_id', $request->center_id);
            }else{
                $recruitArr =$recruitArr->where('recruit_to_platoon.center_id', Auth::user()->center_id);
            }
            $recruitArr = $recruitArr->where('recruit.drop_status', '0');
        if (!empty($request->platoon_id)) {
            $recruitArr = $recruitArr->where('recruit_to_platoon.platoon_id', $request->platoon_id);
        }
        $recruitArr = $recruitArr->select('recruit.*', 'arms_service.code as arms_service', 'recruit_to_platoon.platoon_id')
            ->orderBy('recruit_to_platoon.platoon_id', 'asc')
            ->get();

        

        } //if debug true

        if ($request->view == 'print') {
            return view('report.studentList.print.index')->with(compact('request', 'trainingYearList', 'batchList'
                , 'subjectList', 'eventList', 'centerList', 'recruitArr', 'eventData', 'headerMksWtTotalArr', 'targetArr'
                , 'remarksArr', 'remarksList', 'positionArr', 'eventMksWtArr'));
        } elseif ($request->view == 'pdf') {
            $pdf = PDF::loadView('report.studentList.print.index', compact('request', 'trainingYearList', 'batchList'
                , 'subjectList', 'eventList', 'centerList', 'recruitArr', 'eventData', 'headerMksWtTotalArr', 'targetArr'
                , 'remarksArr', 'remarksList', 'positionArr', 'eventMksWtArr'))
                ->setPaper('a4', 'landscape')
                ->setOptions(['defaultFont' => 'sans-serif']);
            return $pdf->download('Event_Wise_Result.pdf');
        } else {
            return view('report.studentList.index')->with(compact('request', 'trainingYearList', 'batchList'
                , 'centerList', 'termList', 'platoonList'));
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
            $html = view('report.studentList.showBatch', compact('batchList'))->render();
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
            $center = view('report.studentList.showCenter', compact('centerList'))->render();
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
            $termList = $termList->where('term_to_batch.center_id', Auth::user()->center_id);
        }

        $termList = $termList->pluck('term.name', 'term.id')->toArray();
        $termList = ['0' => __('label.SELECT_TERM_OPT')] + $termList;

        $html = view('report.studentList.getTerm', compact('termList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getPlatoon(Request $request)
    {
        $platoonList = PlCmdrToPlatoon::join('platoon', 'platoon.id', '=', 'pl_cmdr_to_platoon.platoon_id')
            ->where('pl_cmdr_to_platoon.batch_id', $request->batch_id);
        if (!empty($request->center_id)) {
            $platoonList = $platoonList->where('pl_cmdr_to_platoon.center_id', $request->center_id);
        } else {
            $platoonList = $platoonList->where('pl_cmdr_to_platoon.center_id', Auth::user()->center_id);
        }
        $platoonList = $platoonList->where('pl_cmdr_to_platoon.term_id', $request->term_id)
            ->pluck('platoon.name', 'platoon.id')->toArray();

        $platoonList = ['0' => __('label.SELECT_PLATOON_OPT')] + $platoonList;
        $html = view('report.studentList.getPlatoon', compact('platoonList'))->render();
        return response()->json(['html' => $html]);
    }
    public function filter(Request $request)
    {
        $messages = [];
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
            'term_id' => 'required|not_in:0',
        ];
        if (in_array(Auth::user()->group_id, ['1', '2', '3'])) {
            $rules['center_id'] = 'required|not_in:0';
        }

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('studentList?training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id . '&term_id=' . $request->term_id . '&platoon_id=' . $request->platoon_id)
                ->withInput()
                ->withErrors($validator);
        }

        return redirect('studentList?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id . '&term_id=' . $request->term_id . '&platoon_id=' . $request->platoon_id);
    }
}
