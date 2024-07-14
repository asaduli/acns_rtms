<?php

namespace App\Http\Controllers;

use App\Models\TrainingYear;
use App\Models\TermToBatch;
use App\Models\Platoon;
use App\Models\RecruitBatch;
use App\Models\RctState;
use App\Models\RecruitToPlatoon;
use Auth;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Helper;
use Validator;

class StateWiseDetailsReportController extends Controller
{

    private $stateStatusArr = [
        1 => ['state_status' => 'On Parade', 'label' => 'primary', 'primary' => 'text-white'], 2 => ['state_status' => 'HOSP', 'label' => 'info', 'primary' => 'text-white'], 3 => ['state_status' => 'PPGF', 'label' => 'success', 'primary' => 'text-white'], 4 => ['state_status' => 'AWOL', 'label' => 'warning', 'primary' => 'text-white'], 5 => ['state_status' => 'OSL', 'label' => 'danger', 'primary' => 'text-white'], 6 => ['state_status' => 'COMD', 'label' => 'info', 'primary' => 'text-white'], 7 => ['state_status' => 'LEAVE', 'label' => 'success', 'primary' => 'text-white']
    ];

    public function index(Request $request)
    {

        $trainingYearInfo = $recruitArr = $stateStatusArr = $rctStateArr = $rectStateList = $trainingYearList =
            $rctStateInfo = $totalStateArr = $recruitCountPerParadeAllCategory = [];

        //get only active training year
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        //if no active training year, get an message

        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.STATE_WISE_DETAILS');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }
        $trainingYearList =  TrainingYear::where('status', '!=', '0')
        ->orderBy('id', 'desc')
        ->pluck('name', 'id')
        ->prepend(__('label.SELECT_TRAINING_YEAR_OPT'),'0')->toArray();

       $absentIds = $presentIds = [];



        $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
                        ->where('term_to_batch.batch_id', $request->batch_id)
                        ->where('term_to_batch.center_id',1)
                        ->pluck('term.name', 'term.id')
                        ->prepend(__('label.SELECT_TERM_OPT'),'0')->toArray();

        $platoonList = Platoon::orderBy('platoon.order', 'asc')
                                ->join('platoon_to_batch', 'platoon_to_batch.platoon_id', '=', 'platoon.id')
                                ->where('platoon_to_batch.batch_id', $request->batch_id)
                                ->where('platoon_to_batch.center_id', 1)
                                ->pluck('platoon.name', 'platoon.id')->prepend(__('label.SELECT_PLATOON_OPT'),'0')->toArray();




         $batchList = RecruitBatch::where('status', '1')
                                     ->where('training_year_id', $activeTrainingYearInfo->id)
                                     ->pluck('name', 'id')
                                     ->prepend(__('label.SELECT_BATCH_OPT'),'0')->toArray();



        // $absentList = array(
        //     '2' => __('label.HOSP'),
        //     '3' => __('label.PPGF'),
        //     '4' => __('label.AWOL'),
        //     '5' => __('label.OSL'),
        //     '6' => __('label.COMD'),
        //     '7' => __('label.LEAVE')
        // );

        //get absent list from helper
        $absentList =Helper::paradeStates('absent');

        //get present list from helper
        $presentList =Helper::paradeStates('present');

        if ($request->generate == 'true') {

            //get recruit data
            $absentIds = explode(',', $request->absent_id);
            $presentIds = explode(',', $request->present_id);

            $rctStateInfo = RctState::join('recruit_batch', 'recruit_batch.id', '=', 'rct_state.batch_id')
                                    ->join('term_to_batch', 'term_to_batch.batch_id', '=', 'rct_state.batch_id')
                                    ->where('recruit_batch.training_year_id', $request->training_year_id)
                                    ->where('term_to_batch.term_id', $request->term_id)
                                    ->where('rct_state.batch_id', $request->batch_id)
                                    ->where('rct_state.center_id', 1);

            $rctStateInfo = $rctStateInfo->where('rct_state.platoon_id', $request->platoon_id)
                                        ->where('rct_state.state_date', $request->date_of_state)
                                        ->where('rct_state.status', '1') //1=lock
                                        ->where('rct_state.term_id', $request->term_id)
                                        ->select('rct_state.*')
                                        ->first();


            $rectStateList = $recruitIds = [];
            $recruitArr = [];
            if (!empty($rctStateInfo)) {
                $rctStateArr = json_decode($rctStateInfo->info, true);

                // dd($request->all());

                if (!empty($rctStateArr)) {
                    foreach ($rctStateArr as $recruitId => $info) {
                        //get only on parade recruit
                        if (!empty($presentIds)) {
                            if (in_array($info['parade_state'], $presentIds)) {
                                $recruitIds[] = $recruitId;
                                $rectStateList[$recruitId] = $info['parade_state'];
                            }
                        }

                        //get only absent recruit
                        if (!empty($absentIds)) {
                            if (in_array($info['parade_state'], $absentIds)) {
                                $recruitIds[] = $recruitId;
                                $rectStateList[$recruitId] = $info['parade_state'];
                            }
                        }
                    }

                    // count total state
                    $totalStateArr = [];
                    $totalStateArr = !empty($rctStateArr) ? count($rctStateArr) : '';
                    // count total state

                    $recruitArr = RecruitToPlatoon::join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
                                                    ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                                                    ->where('recruit_to_platoon.batch_id', $request->batch_id)
                                                    ->where('recruit_to_platoon.center_id', 1)
                                                    ->where('recruit_to_platoon.term_id', $request->term_id)
                                                    ->whereIn('recruit_to_platoon.recruit_id', $recruitIds)
                                                    ->where('recruit.status', '1')
                                                    ->where('recruit.drop_status', '0')
                                                    ->select('recruit.*', 'arms_service.code as arms_service')
                                                    ->orderBy('recruit.army_no')
                                                    ->get();


                    $rctStateArr = Helper::paradeStates('flatten');

                    $stateStatusArr = $this->stateStatusArr;
                }
            }

            // dd(collect(Helper::paradeStates('flatten'))->flip(), collect($rectStateList)->countBy());
            $recruitCountPerParadeCategory = collect($rectStateList)->countBy();
            $recruitCountPerParadeAllCategory = collect(Helper::paradeStates('flatten'))
                                ->flip()
                                ->transform(function($item, $index) use($recruitCountPerParadeCategory){
                                    $item = isset($recruitCountPerParadeCategory[$item]) ? $recruitCountPerParadeCategory[$item] : 0;
                                    return $item;
                                });
            // dd($paradeStateCount);

        } //if debug true

        if ($request->view == 'print') {
            return view('report.stateWiseDetails.print.index')->with(compact(
                'request',
                'trainingYearList',
                'trainingYearInfo',
                'batchList',
                'platoonList',
                'recruitArr',
                'termList',
                'absentList',
                'stateStatusArr',
                'rctStateArr',
                'rectStateList',
                'absentIds',
                'rctStateInfo',
                'totalStateArr',
                'recruitCountPerParadeAllCategory'
            ));
        } elseif ($request->view == 'pdf') {

            // $pdf = Pdf::loadView('report.stateWiseDetails.print.index', compact(
            //     'request',
            //     'trainingYearList',
            //     'trainingYearInfo',
            //     'batchList',
            //     'platoonList',
            //     'recruitArr',
            //     'termList',
            //     'absentList',
            //     'presentList',
            //     'stateStatusArr',
            //     'rctStateArr',
            //     'rectStateList',
            //     'absentIds',
            //     'presentIds',
            //     'rctStateInfo',
            //     'totalStateArr'
            // ))
            //     ->setPaper('a4', 'landscape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('state_details.pdf');
        } else {
            return view('report.stateWiseDetails.index')->with(compact(
                'request',
                'trainingYearList',
                'trainingYearInfo',
                'batchList',
                'platoonList',
                'recruitArr',
                'termList',
                'absentList',
                'presentList',
                'stateStatusArr',
                'rctStateArr',
                'rectStateList',
                'absentIds',
                'presentIds',
                'rctStateInfo',
                'totalStateArr',
                'recruitCountPerParadeAllCategory'
            ));
        }
    }

    public function getBatch(Request $request)
    {
        $html = '';
        $batchList = RecruitBatch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();

        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $html = view('report.stateWiseDetails.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getCenterTerm(Request $request)
    {
        $center = $showTerm = '';

        //get term list

            $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
                ->where('term_to_batch.batch_id', $request->batch_id)
                ->where('term_to_batch.center_id', 1);

        $termList = $termList->pluck('term.name', 'term.id')->toArray();

        if (!empty($termList)) {
            $termList = array('0' => __('label.SELECT_TERM_OPT')) + $termList;
            $showTerm = view('report.stateWiseDetails.showTerm', compact('termList'))->render();
        }


        return response()->json(['term' => $showTerm, 'center' => $center]);
    }

    public function getPlatoon(Request $request)
    {
        // empty variable
        $platoon = '';

        //get platoon list
        $platoonList = Platoon::orderBy('platoon.order', 'asc');

            $platoonList = $platoonList->join('platoon_to_batch', 'platoon_to_batch.platoon_id', '=', 'platoon.id')
                ->where('platoon_to_batch.batch_id', $request->batch_id)->where('platoon_to_batch.center_id', 1);
            $platoonList = $platoonList->pluck('platoon.name', 'platoon.id')->toArray();


            if (!empty($platoonList)) {
                $platoonList = ['0' => __('label.SELECT_PLATOON_OPT')] + $platoonList;
                $platoon = view('report.stateWiseDetails.showPlatoon', compact('platoonList'))->render();
            }

        return response()->json(['platoon' => $platoon]);
    }

    public function filter(Request $request)
    {

        $absentIds = '';
        if (!empty($request->absent_id)) {
            $absentIds = implode(',', $request->absent_id);
        }

        $presentIds = '';
        if (!empty($request->present_id)) {
            $presentIds = implode(',', $request->present_id);
        }

        $messages = [];
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
            'term_id' => 'required|not_in:0',
            'platoon_id'=> 'required|not_in:0',
            'date_of_state' => 'required|date',
            //            'on_parade' => 'required',
        ];


        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('stateWiseDetails?training_year_id=' . $request->training_year_id .
                '&batch_id=' . $request->batch_id .
                '&term_id=' . $request->term_id . '&platoon_id=' . $request->platoon_id .
                '&date_of_state=' . $request->date_of_state . '&present_id=' . $presentIds.
                '&absent_id=' . $absentIds)
                ->withInput()
                ->withErrors($validator);
        }

        return redirect('stateWiseDetails?generate=true&training_year_id=' . $request->training_year_id .
            '&batch_id=' . $request->batch_id . '&term_id=' . $request->term_id . '&platoon_id=' . $request->platoon_id .
            '&date_of_state=' . $request->date_of_state . '&present_id=' . $presentIds. '&absent_id=' . $absentIds);
    }
}
