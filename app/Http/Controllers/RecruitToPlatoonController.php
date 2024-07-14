<?php

namespace App\Http\Controllers;

use App\Models\CenterToBatch;
use App\Models\Platoon;
use App\Models\PlCmdrToPlatoon;
use App\Models\Recruit;
use App\Models\RecruitBatch;
use App\Models\RecruitToPlatoon;
use App\Models\Term;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use App\Models\EventMarkingLock;
use App\Models\ParticularMarkingLock;
use App\Models\PlatoonToBatch;
use App\User;
use Auth;
use Illuminate\Http\Request;
use Response;
use Validator;

class RecruitToPlatoonController extends Controller
{

    public function index(Request $request)
    {
        //get only active training year
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.RECRUIT_TO_PLATOON');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + CenterToBatch::join('recruit_batch', 'recruit_batch.id', '=', 'center_to_batch.batch_id')
            ->where('recruit_batch.training_year_id', $activeTrainingYearInfo->id)
            ->where('center_to_batch.center_id', 1)
            ->where('recruit_batch.status', '1')
            ->orderBy('recruit_batch.id', 'desc')
            ->pluck('recruit_batch.name', 'recruit_batch.id')
            ->toArray();

        $termList = ['0' => __('label.SELECT_TERM_OPT')] + TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $request->batch_id)
            ->where('term_to_batch.center_id', 1)
            ->pluck('term.name', 'term.id')->toArray();

        // $platoonList = ['0' => __('label.SELECT_PLATOON_OPT')] + PlCmdrToPlatoon::join('platoon', 'platoon.id', '=', 'pl_cmdr_to_platoon.platoon_id')
        //     ->where('pl_cmdr_to_platoon.batch_id', $request->batch_id)
        //     ->where('pl_cmdr_to_platoon.center_id', 1)
        //     ->where('pl_cmdr_to_platoon.term_id', $request->term_id)
        //     ->pluck('platoon.name', 'platoon.id')->toArray();


        $platoonList = ['0' => __('label.SELECT_PLATOON_OPT')] + PlatoonToBatch::join('platoon', 'platoon.id', '=', 'platoon_to_batch.platoon_id')
            ->where('platoon_to_batch.batch_id', $request->batch_id)
            ->where('platoon_to_batch.center_id', 1)
            ->pluck('platoon.name', 'platoon.id')->toArray();

        return view('recruitToPlatoon.index')->with(compact(
            'request',
            'activeTrainingYearInfo',
            'batchList',
            'termList',
            'platoonList'
        ));
    }

    public function getTerm(Request $request)
    {
        $termList = ['0' => __('label.SELECT_TERM_OPT')] + TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $request->batch_id)
            ->where('term_to_batch.center_id', 1)
            ->pluck('term.name', 'term.id')->toArray();
        $html = view('recruitToPlatoon.showTerm', compact('termList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getPlatoon(Request $request)
    {
        // $platoonList = ['0' => __('label.SELECT_PLATOON_OPT')] + PlCmdrToPlatoon::join('platoon', 'platoon.id', '=', 'pl_cmdr_to_platoon.platoon_id')
        //     ->where('pl_cmdr_to_platoon.batch_id', $request->batch_id)
        //     ->where('pl_cmdr_to_platoon.center_id', 1)
        //     ->where('pl_cmdr_to_platoon.term_id', $request->term_id)
        //     ->pluck('platoon.name', 'platoon.id')->toArray();


        $platoonList = ['0' => __('label.SELECT_PLATOON_OPT')] + PlatoonToBatch::join('platoon', 'platoon.id', '=', 'platoon_to_batch.platoon_id')
            ->where('platoon_to_batch.batch_id', $request->batch_id)
            ->where('platoon_to_batch.center_id', 1)
            ->pluck('platoon.name', 'platoon.id')->toArray();

        $html = view('recruitToPlatoon.showPlatoon', compact('platoonList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getRecruit(Request $request)
    {
        // get recruit data
        $targetArr = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->where('recruit.batch_id', $request->batch_id)
            ->where('recruit.center_id', 1)
            ->where('recruit.status', '1')
            ->where('recruit.drop_status', '0')
            ->select('recruit.*', 'arms_service.code as arms_service')
            ->orderBy('recruit.army_no','asc')
            ->get();

        // list of platoon

        $platoonList = PlatoonToBatch::join('platoon', 'platoon.id', '=', 'platoon_to_batch.platoon_id')
            ->where('platoon_to_batch.batch_id', $request->batch_id)
            ->where('platoon_to_batch.center_id', 1)
            // ->where('platoon_to_batch.term_id', $request->term_id)
            ->pluck('platoon.name', 'platoon.id');

        // $platoonList = PlCmdrToPlatoon::join('platoon', 'platoon.id', '=', 'pl_cmdr_to_platoon.platoon_id')
        //     ->where('pl_cmdr_to_platoon.batch_id', $request->batch_id)
        //     ->where('pl_cmdr_to_platoon.center_id', 1)
        //     ->where('pl_cmdr_to_platoon.term_id', $request->term_id)
        //     ->pluck('platoon.name', 'platoon.id');
        // list of recruit assigned in the selected platoon
        $previousDataArr = RecruitToPlatoon::where('batch_id', $request->batch_id)
            ->where('center_id', 1)
            ->where('term_id', $request->term_id)
            //                ->where('platoon_id', $request->platoon_id)
            ->get();
        $previousDataList = [];
        if (!empty($previousDataArr)) {
            foreach ($previousDataArr as $item) {
                $previousDataList['recruit_id'][$item->recruit_id] = $item->recruit_id;
                $previousDataList['platoon_id'][$item->recruit_id] = $item->platoon_id;
            }
        }
        // number of assigned recruit selected platoon
        $numberOfRecruit = RecruitToPlatoon::join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
            ->where('recruit_to_platoon.batch_id', $request->batch_id)
            ->where('recruit_to_platoon.term_id', $request->term_id)
            ->where('recruit_to_platoon.center_id', 1)
            ->where('recruit_to_platoon.platoon_id', $request->platoon_id)
            ->where('recruit.drop_status', '0')
            ->count();



        $msg = '';
        $eventMarkLocked = EventMarkingLock::where('batch_id', $request->batch_id)
            ->where('term_id', $request->term_id)
            ->where('center_id', 1)
            // ->where('platoon_id', $request->platoon_id)
            ->first();

        $partMarkLocked = ParticularMarkingLock::where('batch_id', $request->batch_id)
            ->where('term_id', $request->term_id)
            ->where('center_id', 1)
            // ->where('platoon_id', $request->platoon_id)
            ->first();

        if (!empty($eventMarkLocked) || !empty($partMarkLocked)) {
            $msg = __('label.ONE_OR_MORE_PARTICULAR_RESULTS_FOR_PLATOON');
        }

        $html = view('recruitToPlatoon.showRecruit', compact(
            'targetArr',
            'previousDataList',
            'platoonList',
            'numberOfRecruit',
            'msg'
        ))->render();
        return response()->json(['html' => $html]);
    }

    public function saveRecruitToPlatoon(Request $request)
    {

        $recruitArr = $request->recruit_id;
        $rules = [
            'batch_id' => 'required|not_in:0',
            'term_id' => 'required|not_in:0',
            'platoon_id' => 'required|not_in:0',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
        }
        $data = [];
        $i = 0;
        if (!empty($recruitArr)) {
            foreach ($recruitArr as $key => $recruitId) {
                $data[$i]['batch_id'] = $request->batch_id;
                $data[$i]['center_id'] = 1;
                $data[$i]['term_id'] = $request->term_id;
                $data[$i]['platoon_id'] = $request->platoon_id;
                $data[$i]['recruit_id'] = $recruitId;
                $data[$i]['updated_at'] = date('Y-m-d H:i:s');
                $data[$i]['updated_by'] = Auth::user()->id;
                $i++;
            }
        }
        RecruitToPlatoon::where('batch_id', $request->batch_id)
            ->where('center_id', 1)
            ->where('term_id', $request->term_id)
            ->where('platoon_id', $request->platoon_id)->delete();
        if (RecruitToPlatoon::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.RECRUIT_COULD_NOT_BE_ASSIGNED')), 401);
        }
        return redirect('recruitToPlatoon');
    }

    public function assignedRecruitDetails(Request $request)
    {

        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        $batchInfo = RecruitBatch::where('id', $request->batch_id)->first();
        $termInfo = Term::where('id', $request->term_id)->first();
        $platoonInfo = Platoon::where('id', $request->platoon_id)->first();

        $targetArr = RecruitToPlatoon::join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
            ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->select('recruit.*', 'arms_service.code as arms_service')
            ->where('recruit_to_platoon.batch_id', $request->batch_id)
            ->where('recruit_to_platoon.term_id', $request->term_id)
            ->where('recruit_to_platoon.platoon_id', $request->platoon_id)
            ->where('recruit.drop_status', '0')
            ->get();

        $html = view('recruitToPlatoon.showAssignedRecruit', compact(
            'targetArr',
            'activeTrainingYearInfo',
            'batchInfo',
            'termInfo',
            'platoonInfo'
        ))->render();
        return response()->json(['html' => $html]);
    }
}
