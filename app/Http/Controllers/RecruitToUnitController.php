<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\TrainingYear;
use App\Models\RecruitBatch;
use App\Models\CenterToBatch;
use App\Models\User;
use App\Models\Recruit;
use App\Models\Unit;
use App\Models\RecruitToUnit;
use App\Models\TermToBatch;
use App\Models\RecruitToPlatoon;
use Response;
use Auth;
use Session;
use DB;
use Helper;
use Illuminate\Http\Request;

class RecruitToUnitController extends Controller
{

    public function index(Request $request)
    {
        //get only active training year
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.RECRUIT_TO_UNIT');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + CenterToBatch::join('recruit_batch', 'recruit_batch.id', '=', 'center_to_batch.batch_id')
            ->where('recruit_batch.training_year_id', $activeTrainingYearInfo->id)
            // ->where('center_to_batch.center_id', Auth::user()->center_id)
            ->orderBy('recruit_batch.id', 'desc')
            ->pluck('recruit_batch.name', 'recruit_batch.id')
            ->toArray();
        $unitList = ['0' => __('label.SELECT_UNIT_OPT')] + Unit::orderBy('order', 'asc')
            ->where('status', '1')
            ->pluck('name', 'id')->toArray();


        return view('recruitToUnit.index')->with(compact('request', 'activeTrainingYearInfo', 'batchList', 'unitList'));
    }

    public function getRecruit(Request $request)
    {

        //recruit platoon
        $activeTerm = TermToBatch::where('batch_id', $request->batch_id)
            ->where('status', '1')
            ->where('active', '1')
            ->select('term_id')->first();


        $lastCloseTerm = RecruitToPlatoon::join('term', 'term.id', '=', 'recruit_to_platoon.term_id')
            ->where('term.status', '1')
            ->where('recruit_to_platoon.batch_id', $request->batch_id)
            ->orderBy('term.order', 'desc')
            ->select('term.id as term_id')->first();

        if (empty($activeTerm) && empty($lastCloseTerm)) {
            $msg = __('label.THERE_IS_NO_ACTIVE_TERM');
            return Response::json(array('success' => false, 'message' => $msg), 401);
        }

        if (!empty($activeTerm)) {
            $termId = $activeTerm->term_id;
        } else {
            $termId = $lastCloseTerm->term_id;
        }

        $platoonArr = RecruitToPlatoon::join('platoon', 'platoon.id', '=', 'recruit_to_platoon.platoon_id')
            ->join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
            ->where('recruit_to_platoon.batch_id', $request->batch_id)
            ->where('recruit_to_platoon.term_id', $termId)
            // ->where('recruit_to_platoon.center_id', Auth::user()->center_id)
            ->where('recruit.status', '1')->where('recruit.drop_status', '0')
            ->orderBy('recruit_to_platoon.platoon_id', 'asc')
            ->pluck('platoon.name', 'recruit.id')->toArray();
        //recruit platoon
        // get recruit data
        $targetArr = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->where('recruit.batch_id', $request->batch_id)
            // ->where('recruit.center_id', Auth::user()->center_id)
            ->where('recruit.status', '1')
            ->where('recruit.drop_status', '0')
            ->select('recruit.*', 'arms_service.code as arms_service')
            ->orderBy('recruit.army_no', 'asc')
            ->get();

        $recruitEduDiv = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->leftJoin('rec_address', 'rec_address.recruit_id', '=', 'recruit.id')
            ->leftJoin('rec_edu_level', 'rec_edu_level.recruit_id', '=', 'recruit.id')
            ->leftJoin('rec_academic_level', 'rec_academic_level.id', '=', 'rec_edu_level.academic_level_id')
            ->where('recruit.batch_id', $request->batch_id)
            // ->where('recruit.center_id', Auth::user()->center_id)
            ->where('recruit.status', '1')
            ->where('recruit.drop_status', '0')
            ->select('rec_edu_level.division', 'recruit.id', 'rec_academic_level.id as academic_level_id')
            ->orderBy('recruit.recruit_no', 'asc')
            ->orderBy('rec_academic_level.id', 'asc')
            ->get();

        $recruitEduDivArr = [];
        if (!$recruitEduDiv->isEmpty()) {
            foreach ($recruitEduDiv as $item) {
                $recruitEduDivArr[$item->id] = !empty($item->division) ? Helper::eduDivision($item->division) : '';
            }
        }

        // list of unit
        $unitArr = Unit::orderBy('order', 'asc')
            ->where('status', '1')
            ->pluck('name', 'id')->toArray();

        // list of recruit assigned in the selected platoon
        $previousDataArr = RecruitToUnit::where('batch_id', $request->batch_id)
            // ->where('center_id', Auth::user()->center_id)
            // ->where('trade_id', $request->trade_id)
            ->get();


        $previousDataList = [];
        if (!empty($previousDataArr)) {
            foreach ($previousDataArr as $item) {
                $previousDataList['recruit_id'][$item->recruit_id] = $item->recruit_id;
                $previousDataList['unit_id'][$item->recruit_id] = $item->unit_id;
            }
        }


        // number of assigned recruit selected platoon
        $numberOfRecruit = RecruitToUnit::where('batch_id', $request->batch_id)
            // ->where('center_id', Auth::user()->center_id)
            ->where('unit_id', $request->unit_id)
            ->count();



        $html = view('recruitToUnit.showRecruit', compact(
            'request',
            'targetArr',
            'previousDataList',
            'unitArr',
            'numberOfRecruit',
            'platoonArr',
            'recruitEduDivArr'
        ))->render();
        return response()->json(['html' => $html]);
    }

    public function saveRecruitToUnit(Request $request)
    {

        $recruitArr = $request->recruit_id;

        $rules = [
            'batch_id' => 'required|not_in:0',
            'unit_id' => 'required|not_in:0',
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
                $data[$i]['unit_id'] = $request->unit_id;
                $data[$i]['recruit_id'] = $recruitId;
                $data[$i]['updated_at'] = date('Y-m-d H:i:s');
                $data[$i]['updated_by'] = Auth::user()->id;
                $i++;
            }
        }
        RecruitToUnit::where('batch_id', $request->batch_id)
            // ->where('center_id', Auth::user()->center_id)
            ->where('unit_id', $request->unit_id)->delete();

        if (RecruitToUnit::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.RECRUIT_COULD_NOT_BE_ASSIGNED')), 401);
        }
        return redirect('recruitToUnit');
    }

    public function assignedRecruitDetails(Request $request)
    {

        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        $batchInfo = RecruitBatch::where('id', $request->batch_id)->first();
        $unitInfo = Unit::where('id', $request->unit_id)->first();

        $targetArr = RecruitToUnit::join('recruit', 'recruit.id', '=', 'recruit_to_unit.recruit_id')
            ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->select('recruit.*', 'arms_service.code as arms_service')
            ->where('recruit_to_unit.batch_id', $request->batch_id)
            ->where('recruit_to_unit.unit_id', $request->unit_id)
            ->where('recruit.drop_status', '0')
            ->get();

        $html = view('recruitToUnit.showAssignedRecruit', compact(
            'targetArr',
            'activeTrainingYearInfo',
            'batchInfo',
            'unitInfo'
        ))->render();
        return response()->json(['html' => $html]);
    }
}
