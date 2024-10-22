<?php

namespace App\Http\Controllers;

use App\Models\CenterToBatch;
use App\Models\Squad;
use App\Models\PlCmdrToSquad;
use App\Models\Recruit;
use App\Models\Batch;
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
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::where('batches.training_year_id', $activeTrainingYearInfo->id)
            ->where('batches.status', '1')
            ->orderBy('batches.id', 'desc')
            ->pluck('batches.name', 'batches.id')
            ->toArray();

        $termList = ['0' => __('label.SELECT_TERM_OPT')] + TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $request->batch_id)
            ->where('term_to_batch.center_id', 1)
            ->pluck('term.name', 'term.id')->toArray();

        $squadList = ['0' => __('label.SELECT_SQUAD_OPT')] + SquadToBatch::join('squad', 'squad.id', '=', 'squad_to_batch.squad_id')
            ->where('squad_to_batch.batch_id', $request->batch_id)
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
            ->pluck('term.name', 'term.id')->toArray();
        $html = view('recruitToSquad.showTerm', compact('termList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getSquad(Request $request)
    {
        $squadList = ['0' => __('label.SELECT_SQUAD_OPT')] + SquadToBatch::join('squad', 'squad.id', '=', 'squad_to_batch.squad_id')
            ->where('squad_to_batch.batch_id', $request->batch_id)
            ->pluck('squad.name', 'squad.id')->toArray();

        $html = view('recruitToSquad.showSquad', compact('squadList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getRecruit(Request $request)
    {
        // get recruit data
        $targetArr = Recruit::where('recruit.batch_id', $request->batch_id)
            ->where('recruit.status', '1')
            ->select('recruit.*')
            ->orderBy('recruit.recruit_no', 'asc')
            ->get();

        // list of squad

        $squadList = SquadToBatch::join('squad', 'squad.id', '=', 'squad_to_batch.squad_id')
            ->where('squad_to_batch.batch_id', $request->batch_id)
            // ->where('squad_to_batch.term_id', $request->term_id)
            ->pluck('squad.name', 'squad.id');

        $previousDataArr = RecruitToSquad::where('batch_id', $request->batch_id)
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
            ->where('recruit_to_squad.squad_id', $request->squad_id)
            ->count();



        $msg = '';
        $eventMarkLocked = EventMarkingLock::where('batch_id', $request->batch_id)
            ->where('term_id', $request->term_id)
            // ->where('squad_id', $request->squad_id)
            ->first();

        $partMarkLocked = ParticularMarkingLock::where('batch_id', $request->batch_id)
            ->where('term_id', $request->term_id)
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


        $qpArr = $request->all();
        // dd($qpArr);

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
        $batchInfo = Batch::where('id', $request->batch_id)->first();
        $termInfo = Term::where('id', $request->term_id)->first();
        $squadInfo = Squad::where('id', $request->squad_id)->first();

        $targetArr = RecruitToSquad::join('recruit', 'recruit.id', '=', 'recruit_to_squad.recruit_id')
            // ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->select('recruit.*')
            // ->select('recruit.*', 'arms_service.code as arms_service')
            ->where('recruit_to_squad.batch_id', $request->batch_id)
            ->where('recruit_to_squad.term_id', $request->term_id)
            ->where('recruit_to_squad.squad_id', $request->squad_id)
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


    public function cloneRecruit(Request $request)
    {

        $qpArr = ($request->all());

        $recruitArr = $request->recruit_id;
        $termIdIdentifier = RecruitToSquad::where('batch_id', $request->batch_id)
            ->pluck('term_id')
            ->unique()
            ->toArray();

        $termToBatchArr = TermToBatch::where('batch_id', $request->batch_id)
            ->pluck('id')
            ->toArray();


        // To match the term in recruit to squad table with term to batch table


        $result = $this->arraysMatch($termIdIdentifier, $termToBatchArr);

        // 1 => for Match; 2 => Not Match

        $result = $result ? '1' : '2';

        $itemCheck = RecruitToSquad::pluck('id')->toArray();

        $fromTermList = ['0' => __('label.SELECT_TERM_OPT')] + TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('batch_id', $request->batch_id)
            ->whereIn('term_id', $termIdIdentifier)
            ->pluck('term.name', 'term.id')
            ->toArray();

        $toTermList = ['0' => __('label.SELECT_TERM_OPT')] + TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('batch_id', $request->batch_id)
            ->whereNotIn('term_id', $termIdIdentifier)
            ->pluck('term.name', 'term.id')
            ->toArray();

        $qpArr = $request->all();

        $html = view('recruitToSquad.showClonedRecruit', compact(
            'qpArr',
            'fromTermList',
            'toTermList',
            'result',
            'itemCheck',
        ))->render();
        return response()->json(['html' => $html]);
    }

    function arraysMatch(array $termIdIdentifier, array $termToBatchArr): bool
    {
        // Check if the arrays are of the same size
        if (count($termIdIdentifier) !== count($termToBatchArr)) {
            return false;
        }

        // Check if both arrays contain the same elements
        return empty(array_diff($termIdIdentifier, $termToBatchArr)) && empty(array_diff($termToBatchArr, $termIdIdentifier));
    }



    public function saveCloneRecruitToTerm(Request $request)
    {

        $recruitArr = RecruitToSquad::select('recruit_id', 'center_id', 'batch_id', 'squad_id')
            ->where('term_id', $request->from_term_id)
            ->get()->toArray();

        $qpArr = $request->all();

        $rules = [
            'batch_id' => 'required|not_in:0',
            'to_term_id' => 'required|not_in:0',
            'from_term_id' => 'required|not_in:0',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
        }
        $data = [];
        $i = 0;

        if (!empty($recruitArr)) {
            foreach ($recruitArr as $key => $recruitId) {
                foreach ($recruitId as $key => $val) {
                    $data[$i]['batch_id'] = $recruitId['batch_id'];
                    $data[$i]['center_id'] = $recruitId['center_id'];
                    $data[$i]['term_id'] = $request->to_term_id;
                    $data[$i]['squad_id'] = $recruitId['squad_id'];
                    $data[$i]['recruit_id'] = $recruitId['recruit_id'];
                    $data[$i]['updated_at'] = date('Y-m-d H:i:s');
                    $data[$i]['updated_by'] = Auth::user()->id;
                }
                $i++;
            }
        }

        if (RecruitToSquad::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.RECRUIT_COULD_NOT_BE_CLONED_TO_TERM')), 401);
        }
        return redirect('recruitToSquad');
    }
}
