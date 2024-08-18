<?php

namespace App\Http\Controllers;

use App\Models\CenterToBatch;
use App\Models\Squad;
use App\Models\PlCmdrToSquad;
use App\Models\Recruit;
use App\Models\RecruitBatch;
use App\Models\RecruitToSquad;
use App\Models\Term;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use App\Models\EventMarkingLock;
use App\Models\ParticularMarkingLock;
use App\Models\SquadToBatch;
use App\User;
use Auth;
use Illuminate\Http\Request;
use Response;
use Validator;

class RecruitToSquadController extends Controller
{

    public function index(Request $request)
    {
        //get only active training year
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.RECRUIT_TO_SQUAD');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('recruit_batch.training_year_id', $activeTrainingYearInfo->id)
                                                                    ->where('recruit_batch.status', '1')
                                                                    ->orderBy('recruit_batch.id', 'desc')
                                                                    ->pluck('recruit_batch.name', 'recruit_batch.id')
                                                                    ->toArray();

        $termList = ['0' => __('label.SELECT_TERM_OPT')] + TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $request->batch_id)
            ->where('term_to_batch.center_id', 1)
            ->pluck('term.name', 'term.id')->toArray();

        // $squadList = ['0' => __('label.SELECT_SQUAD_OPT')] + PlCmdrToSquad::join('squad', 'squad.id', '=', 'pl_cmdr_to_squad.squad_id')
        //     ->where('pl_cmdr_to_squad.batch_id', $request->batch_id)
        //     ->where('pl_cmdr_to_squad.center_id', 1)
        //     ->where('pl_cmdr_to_squad.term_id', $request->term_id)
        //     ->pluck('squad.name', 'squad.id')->toArray();


        $squadList = ['0' => __('label.SELECT_SQUAD_OPT')] + SquadToBatch::join('squad', 'squad.id', '=', 'squad_to_batch.squad_id')
            ->where('squad_to_batch.batch_id', $request->batch_id)
            ->where('squad_to_batch.center_id', 1)
            ->pluck('squad.name', 'squad.id')->toArray();

        return view('recruitToSquad.index')->with(compact(
            'request',
            'activeTrainingYearInfo',
            'batchList',
            'termList',
            'squadList'
        ));
    }

    public function getTerm(Request $request)
    {
        $termList = ['0' => __('label.SELECT_TERM_OPT')] + TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $request->batch_id)
            ->where('term_to_batch.center_id', 1)
            ->pluck('term.name', 'term.id')->toArray();
        $html = view('recruitToSquad.showTerm', compact('termList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getSquad(Request $request)
    {
        // $squadList = ['0' => __('label.SELECT_SQUAD_OPT')] + PlCmdrToSquad::join('squad', 'squad.id', '=', 'pl_cmdr_to_squad.squad_id')
        //     ->where('pl_cmdr_to_squad.batch_id', $request->batch_id)
        //     ->where('pl_cmdr_to_squad.center_id', 1)
        //     ->where('pl_cmdr_to_squad.term_id', $request->term_id)
        //     ->pluck('squad.name', 'squad.id')->toArray();


        $squadList = ['0' => __('label.SELECT_SQUAD_OPT')] + SquadToBatch::join('squad', 'squad.id', '=', 'squad_to_batch.squad_id')
            ->where('squad_to_batch.batch_id', $request->batch_id)
            ->where('squad_to_batch.center_id', 1)
            ->pluck('squad.name', 'squad.id')->toArray();

        $html = view('recruitToSquad.showSquad', compact('squadList'))->render();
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

        // list of squad

        $squadList = SquadToBatch::join('squad', 'squad.id', '=', 'squad_to_batch.squad_id')
            ->where('squad_to_batch.batch_id', $request->batch_id)
            ->where('squad_to_batch.center_id', 1)
            // ->where('squad_to_batch.term_id', $request->term_id)
            ->pluck('squad.name', 'squad.id');

        // $squadList = PlCmdrToSquad::join('squad', 'squad.id', '=', 'pl_cmdr_to_squad.squad_id')
        //     ->where('pl_cmdr_to_squad.batch_id', $request->batch_id)
        //     ->where('pl_cmdr_to_squad.center_id', 1)
        //     ->where('pl_cmdr_to_squad.term_id', $request->term_id)
        //     ->pluck('squad.name', 'squad.id');
        // list of recruit assigned in the selected squad
        $previousDataArr = RecruitToSquad::where('batch_id', $request->batch_id)
            ->where('center_id', 1)
            ->where('term_id', $request->term_id)
            //                ->where('squad_id', $request->squad_id)
            ->get();
        $previousDataList = [];
        if (!empty($previousDataArr)) {
            foreach ($previousDataArr as $item) {
                $previousDataList['recruit_id'][$item->recruit_id] = $item->recruit_id;
                $previousDataList['squad_id'][$item->recruit_id] = $item->squad_id;
            }
        }
        // number of assigned recruit selected squad
        $numberOfRecruit = RecruitToSquad::join('recruit', 'recruit.id', '=', 'recruit_to_squad.recruit_id')
            ->where('recruit_to_squad.batch_id', $request->batch_id)
            ->where('recruit_to_squad.term_id', $request->term_id)
            ->where('recruit_to_squad.center_id', 1)
            ->where('recruit_to_squad.squad_id', $request->squad_id)
            ->where('recruit.drop_status', '0')
            ->count();



        $msg = '';
        $eventMarkLocked = EventMarkingLock::where('batch_id', $request->batch_id)
            ->where('term_id', $request->term_id)
            ->where('center_id', 1)
            // ->where('squad_id', $request->squad_id)
            ->first();

        $partMarkLocked = ParticularMarkingLock::where('batch_id', $request->batch_id)
            ->where('term_id', $request->term_id)
            ->where('center_id', 1)
            // ->where('squad_id', $request->squad_id)
            ->first();

        if (!empty($eventMarkLocked) || !empty($partMarkLocked)) {
            $msg = __('label.ONE_OR_MORE_PARTICULAR_RESULTS_FOR_SQUAD');
        }

        $html = view('recruitToSquad.showRecruit', compact(
            'targetArr',
            'previousDataList',
            'squadList',
            'numberOfRecruit',
            'msg'
        ))->render();
        return response()->json(['html' => $html]);
    }

    public function saveRecruitToSquad(Request $request)
    {

        $recruitArr = $request->recruit_id;
        $rules = [
            'batch_id' => 'required|not_in:0',
            'term_id' => 'required|not_in:0',
            'squad_id' => 'required|not_in:0',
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
                $data[$i]['squad_id'] = $request->squad_id;
                $data[$i]['recruit_id'] = $recruitId;
                $data[$i]['updated_at'] = date('Y-m-d H:i:s');
                $data[$i]['updated_by'] = Auth::user()->id;
                $i++;
            }
        }
        RecruitToSquad::where('batch_id', $request->batch_id)
            ->where('center_id', 1)
            ->where('term_id', $request->term_id)
            ->where('squad_id', $request->squad_id)->delete();
        if (RecruitToSquad::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.RECRUIT_COULD_NOT_BE_ASSIGNED')), 401);
        }
        return redirect('recruitToSquad');
    }

    public function assignedRecruitDetails(Request $request)
    {

        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        $batchInfo = RecruitBatch::where('id', $request->batch_id)->first();
        $termInfo = Term::where('id', $request->term_id)->first();
        $squadInfo = Squad::where('id', $request->squad_id)->first();

        $targetArr = RecruitToSquad::join('recruit', 'recruit.id', '=', 'recruit_to_squad.recruit_id')
            ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->select('recruit.*', 'arms_service.code as arms_service')
            ->where('recruit_to_squad.batch_id', $request->batch_id)
            ->where('recruit_to_squad.term_id', $request->term_id)
            ->where('recruit_to_squad.squad_id', $request->squad_id)
            ->where('recruit.drop_status', '0')
            ->get();

        $html = view('recruitToSquad.showAssignedRecruit', compact(
            'targetArr',
            'activeTrainingYearInfo',
            'batchInfo',
            'termInfo',
            'squadInfo'
        ))->render();
        return response()->json(['html' => $html]);
    }
}
