<?php

namespace App\Http\Controllers;

use App\Models\BnComdObservationMarkingLock;
use App\Models\BonusPenaltyMks;
use App\Models\BonusPenaltyMksLock;
use App\Models\ComdtObservationMarkingLock;
use App\Models\DyComdtObservationMarkingLock;
use App\Models\ObservationMarking;
use App\Models\RecruitBatch;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;


class UnlockObsnMarkController extends Controller
{
    //
    public function bonusPenaltyUnlockReq(Request $request)
    {

        // -- Security Check ------ access only super Admin
        if (!in_array(Auth::user()->group_id, [3])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin



        $batchList = RecruitBatch::where('status', '1')
            ->pluck('name', 'id')
            ->toArray();

        if (empty($batchList)) {
            $void['header'] = __('label.UNLOCK_REQUEST');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_BATCH');
            return view('layouts.void', compact('void'));
        }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
        return view('unlockObsnMark.unlockBonusPenaltyMark.index')->with(compact('batchList'));
    }
    public function getBonusPenaltyUnlockReq(Request $request)
    {
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [3])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $targetArr = BonusPenaltyMksLock::leftjoin('users', 'users.id', '=', 'bonus_penalty_marking_lock.locked_by')
            ->join('rank', 'rank.id', '=', 'users.rank_id')
            ->join('recruit_batch', 'recruit_batch.id', '=', 'bonus_penalty_marking_lock.batch_id')
            ->where('bonus_penalty_marking_lock.status', '2')
            ->where('bonus_penalty_marking_lock.batch_id', $request->batch_id)
            ->select(
                'bonus_penalty_marking_lock.*',
                'users.full_name',
                'users.official_name',
                'rank.code as rank',
                'recruit_batch.name as batch'
            )
            ->orderBy('recruit_batch.id', 'asc')
            ->get()->toArray();
        $html = view('unlockObsnMark.unlockBonusPenaltyMark.showBonusPenaltyUnlockReq', compact('targetArr'))->render();
        return response()->json(['html' => $html]);
    }
    public function bonusPenaltyUnlock(Request $request)
    {
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [3])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $target = BonusPenaltyMksLock::find($request->id);
        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        } else {
            BonusPenaltyMksLock::where('id', $request->id)->delete();
            return Response::json(['success' => true], 200);
        }
    }
    public function bonusPenaltyDeny(Request $request)
    {
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [3])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $target = BonusPenaltyMksLock::find($request->id);
        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        } else {
            $target->status = '1';
            if ($target->save()) {
                return Response::json(['success' => true], 200);
            } else {
                return Response::json(array('success' => false, 'message' => __('label.FAILED_TO_UNLOCK_THIS_REQUEST')), 400);
            }
        }
    }
    public function comdtUnlockReq(Request $request)
    {
        // -- Security Check ------ access only super Admin
        if (!in_array(Auth::user()->group_id, [3])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin


        $batchList = RecruitBatch::where('status', '1')
            ->pluck('name', 'id')
            ->toArray();

        if (empty($batchList)) {
            $void['header'] = __('label.UNLOCK_REQUEST');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_BATCH');
            return view('layouts.void', compact('void'));
        }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
        return view('unlockObsnMark.unlockComdtObsnMark.index')->with(compact('batchList'));
    }
    public function getComdtUnlockReq(Request $request)
    {
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [3])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $targetArr = ComdtObservationMarkingLock::leftjoin('users', 'users.id', '=', 'comdt_observation_marking_lock.locked_by')
            ->join('rank', 'rank.id', '=', 'users.rank_id')
            ->join('recruit_batch', 'recruit_batch.id', '=', 'comdt_observation_marking_lock.batch_id')
            ->where('comdt_observation_marking_lock.status', '2')
            ->where('comdt_observation_marking_lock.batch_id', $request->batch_id)
            ->select(
                'comdt_observation_marking_lock.*',
                'users.full_name',
                'users.official_name',
                'rank.code as rank',
                'recruit_batch.name as batch'
            )
            ->orderBy('recruit_batch.id', 'asc')
            ->get()->toArray();
        $html = view('unlockObsnMark.unlockComdtObsnMark.showComdtUnlockReq', compact('targetArr'))->render();
        return response()->json(['html' => $html]);
    }
    public function comdtUnlock(Request $request)
    {

        // dd($request->all());

        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();

        $batchInfo = RecruitBatch::where('training_year_id', $activeTrainingYearInfo->id)
            ->where('status', '1')->first();

        $termInfo = TermToBatch::join('term', 'term.id', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $batchInfo->id)
            ->where('term_to_batch.active', '1')
            ->select('term.name', 'term.id')->first();

        // dd($termInfo->id);

        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [3])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $target = ComdtObservationMarkingLock::find($request->id);
        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        } else {
            ComdtObservationMarkingLock::where('id', $request->id)->delete();
            BonusPenaltyMks::where('batch_id', $batchInfo->id)
                ->where('center_id', 1)
                ->where('term_id', $termInfo->id)
                ->delete();
            BonusPenaltyMksLock::where('batch_id', $batchInfo->id)
                ->where('center_id', 1)
                ->where('term_id', $termInfo->id)
                ->delete();
            return Response::json(['success' => true], 200);
        }
    }
    public function comdtDeny(Request $request)
    {
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [3])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $target = ComdtObservationMarkingLock::find($request->id);
        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        } else {
            $target->status = '1';
            if ($target->save()) {
                return Response::json(['success' => true], 200);
            } else {
                return Response::json(array('success' => false, 'message' => __('label.FAILED_TO_UNLOCK_THIS_REQUEST')), 400);
            }
        }
    }
    public function dyComdtUnlockReq(Request $request)
    {
        // -- Security Check ------ access only super Admin
        if (!in_array(Auth::user()->group_id, [3])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin


        $batchList = RecruitBatch::where('status', '1')
            ->pluck('name', 'id')
            ->toArray();

        if (empty($batchList)) {
            $void['header'] = __('label.UNLOCK_REQUEST');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_BATCH');
            return view('layouts.void', compact('void'));
        }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
        return view('unlockObsnMark.unlockDyComdtObsnMark.index')->with(compact('batchList'));
    }
    public function getDyComdtUnlockReq(Request $request)
    {
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [3])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $targetArr = DyComdtObservationMarkingLock::leftjoin('users', 'users.id', '=', 'dy_comdt_observation_marking_lock.locked_by')
            ->join('rank', 'rank.id', '=', 'users.rank_id')
            ->join('recruit_batch', 'recruit_batch.id', '=', 'dy_comdt_observation_marking_lock.batch_id')
            ->where('dy_comdt_observation_marking_lock.status', '2')
            ->where('dy_comdt_observation_marking_lock.batch_id', $request->batch_id)
            ->select(
                'dy_comdt_observation_marking_lock.*',
                'users.full_name',
                'users.official_name',
                'rank.code as rank',
                'recruit_batch.name as batch'
            )
            ->orderBy('recruit_batch.id', 'asc')
            ->get()->toArray();
        $html = view('unlockObsnMark.unlockDyComdtObsnMark.showDyComdtUnlockReq', compact('targetArr'))->render();
        return response()->json(['html' => $html]);
    }
    public function dyComdtUnlock(Request $request)
    {

        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();

        $batchInfo = RecruitBatch::where('training_year_id', $activeTrainingYearInfo->id)
            ->where('status', '1')->first();

        $termInfo = TermToBatch::join('term', 'term.id', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $batchInfo->id)
            ->where('term_to_batch.active', '1')
            ->select('term.name', 'term.id')->first();
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [3])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $target = DyComdtObservationMarkingLock::find($request->id);
        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        } else {
            DyComdtObservationMarkingLock::where('id', $request->id)->delete();

            // BonusPenaltyMks::where('batch_id', $batchInfo->id)
            //     ->where('center_id', 1)
            //     ->where('term_id', $termInfo->id)
            //     ->delete();
            // BonusPenaltyMksLock::where('batch_id', $batchInfo->id)
            //     ->where('center_id', 1)
            //     ->where('term_id', $termInfo->id)
            //     ->delete();
            ComdtObservationMarkingLock::where('batch_id', $batchInfo->id)
                ->where('center_id', 1)
                ->where('term_id', $termInfo->id)
                ->delete();
            // ObservationMarking::query()->where('batch_id', $batchInfo->id)
            //     ->where('center_id', 1)
            //     ->where('term_id', $termInfo->id)
            //     ->update(['comdt_weight' => null, 'comdt_total_weight' => null, 'total_weight' => ObservationMarking::where('batch_id',$batchInfo->id)->where('term_id',$termInfo->id)->value('dy_comdt_total_weight')]);
            DB::select("update observation_marking set comdt_weight = null, comdt_total_weight = null, total_weight = dy_comdt_total_weight
            where batch_id = ? and term_id = ?", [$batchInfo->id, $termInfo->id]);

            return Response::json(['success' => true], 200);
        }
    }
    public function dyComdtDeny(Request $request)
    {
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [3])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $target = DyComdtObservationMarkingLock::find($request->id);
        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        } else {
            $target->status = '1';
            if ($target->save()) {
                return Response::json(['success' => true], 200);
            } else {
                return Response::json(array('success' => false, 'message' => __('label.FAILED_TO_UNLOCK_THIS_REQUEST')), 400);
            }
        }
    }

    public function bnComdUnlockReq(Request $request)
    {
        // -- Security Check ------ access only super Admin
        if (!in_array(Auth::user()->group_id, [3])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin


        $batchList = RecruitBatch::where('status', '1')
            ->pluck('name', 'id')
            ->toArray();

        if (empty($batchList)) {
            $void['header'] = __('label.UNLOCK_REQUEST');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_BATCH');
            return view('layouts.void', compact('void'));
        }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
        return view('unlockObsnMark.unlockBnComdObsnMark.index')->with(compact('batchList'));
    }
    public function getBnComdUnlockReq(Request $request)
    {
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [3])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $targetArr = BnComdObservationMarkingLock::leftjoin('users', 'users.id', '=', 'bn_comd_observation_marking_lock.locked_by')
            ->join('rank', 'rank.id', '=', 'users.rank_id')
            ->join('recruit_batch', 'recruit_batch.id', '=', 'bn_comd_observation_marking_lock.batch_id')
            ->where('bn_comd_observation_marking_lock.status', '2')
            ->where('bn_comd_observation_marking_lock.batch_id', $request->batch_id)
            ->select(
                'bn_comd_observation_marking_lock.*',
                'users.full_name',
                'users.official_name',
                'rank.code as rank',
                'recruit_batch.name as batch'
            )
            ->orderBy('recruit_batch.id', 'asc')
            ->get()->toArray();
        $html = view('unlockObsnMark.unlockBnComdObsnMark.showBnComdUnlockReq', compact('targetArr'))->render();
        return response()->json(['html' => $html]);
    }
    public function bnComdUnlock(Request $request)
    {

        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();

        $batchInfo = RecruitBatch::where('training_year_id', $activeTrainingYearInfo->id)
            ->where('status', '1')->first();

        $termInfo = TermToBatch::join('term', 'term.id', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $batchInfo->id)
            ->where('term_to_batch.active', '1')
            ->select('term.name', 'term.id')->first();

        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [3])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $target = BnComdObservationMarkingLock::find($request->id);
        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        } else {
            BnComdObservationMarkingLock::where('id', $request->id)->delete();

            DyComdtObservationMarkingLock::where('batch_id', $batchInfo->id)
                ->where('center_id', 1)
                ->where('term_id', $termInfo->id)
                ->delete();

            // BonusPenaltyMks::where('batch_id', $batchInfo->id)
            //     ->where('center_id', 1)
            //     ->where('term_id', $termInfo->id)
            //     ->delete();
            // BonusPenaltyMksLock::where('batch_id', $batchInfo->id)
            //     ->where('center_id', 1)
            //     ->where('term_id', $termInfo->id)
            //     ->delete();
            // ComdtObservationMarkingLock::where('batch_id', $batchInfo->id)
            //     ->where('center_id', 1)
            //     ->where('term_id', $termInfo->id)
            //     ->delete();
            // ObservationMarking::query()->where('batch_id', $batchInfo->id)
            //     ->where('center_id', 1)
            //     ->where('term_id', $termInfo->id)->update(['dy_comdt_weight'=>null, 'dy_comdt_total_weight' => null]);


            DB::select("update observation_marking set dy_comdt_weight = null, dy_comdt_total_weight = null, total_weight = bn_comd_total_weight
            where batch_id = ? and term_id = ?", [$batchInfo->id, $termInfo->id]);
            // ObservationMarking::query()->update(['comdt_weight'=>null, 'comdt_total_weight' => null, 'dy_comdt_weight'=>null, 'dy_comdt_total_weight' => null]);
            return Response::json(['success' => true], 200);
        }
    }
    public function bnComdDeny(Request $request)
    {
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [3])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $target = BnComdObservationMarkingLock::find($request->id);
        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        } else {
            $target->status = '1';
            if ($target->save()) {
                return Response::json(['success' => true], 200);
            } else {
                return Response::json(array('success' => false, 'message' => __('label.FAILED_TO_UNLOCK_THIS_REQUEST')), 400);
            }
        }
    }
}
