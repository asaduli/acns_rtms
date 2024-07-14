<?php

namespace App\Http\Controllers;

use App\Models\CiObservationMarkingLock;
use App\Models\OicObservationMarkingLock;
use App\Models\RecruitBatch;
use Auth;
use Illuminate\Http\Request;
use Response;

class UnlockDonationMarkController extends Controller {

    public function oicUnlockReq(Request $request) {
        // --Security Check :::::::: access CI = 6
        if (!in_array(Auth::user()->group_id, [6])) {
            return redirect('dashboard');
        }
        // --End Security Check :::::::: access CI

        $targetArr = OicObservationMarkingLock::join('ci_to_batch', 'ci_to_batch.batch_id', '=', 'oic_observation_marking_lock.batch_id')
                        ->leftjoin('users', 'users.id', '=', 'oic_observation_marking_lock.locked_by')
                        ->join('rank', 'rank.id', '=', 'users.rank_id')
                        ->join('recruit_batch', 'recruit_batch.id', '=', 'oic_observation_marking_lock.batch_id')
                        ->where('oic_observation_marking_lock.status', '2')
                        ->where('ci_to_batch.center_id', Auth::user()->center_id)
                        ->where('ci_to_batch.ci_id', Auth::user()->id)
                        ->select('oic_observation_marking_lock.*', 'users.full_name', 'users.official_name', 'rank.code as rank'
                                , 'recruit_batch.name as batch')
                        ->orderBy('recruit_batch.id', 'asc')
                        ->get()->toArray();

        return view('unlockDonationMark.oicUnlockReq')->with(compact('targetArr'));
    }

    public function oicUnlock(Request $request) {
        // --Security Check :::::::: access CI = 6
        if (!in_array(Auth::user()->group_id, [6])) {
            return redirect('dashboard');
        }
        // --End Security Check :::::::: access CI

        $target = OicObservationMarkingLock::find($request->id);
        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        } else {
            OicObservationMarkingLock::where('id', $request->id)->delete();
            return Response::json(['success' => true], 200);
        }
    }

    public function oicDeny(Request $request) {
        // --Security Check :::::::: access CI = 6
        if (!in_array(Auth::user()->group_id, [6])) {
            return redirect('dashboard');
        }
        // --End Security Check :::::::: access CI

        $target = OicObservationMarkingLock::find($request->id);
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

    public function ciUnlockReq(Request $request) {
        // -- Security Check ------ access only Admin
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
        return view('unlockDonationMark.ciUnlockReq')->with(compact('batchList'));
    }

    public function getUnlockReq(Request $request) {
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [3])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $targetArr = CiObservationMarkingLock::leftjoin('users', 'users.id', '=', 'ci_observation_marking_lock.locked_by')
                        ->join('rank', 'rank.id', '=', 'users.rank_id')
                        ->join('recruit_batch', 'recruit_batch.id', '=', 'ci_observation_marking_lock.batch_id')
                        ->where('ci_observation_marking_lock.status', '2')
                        ->where('ci_observation_marking_lock.batch_id', $request->batch_id)
                        ->select('ci_observation_marking_lock.*', 'users.full_name', 'users.official_name', 'rank.code as rank'
                                , 'recruit_batch.name as batch')
                        ->orderBy('recruit_batch.id', 'asc')
                        ->get()->toArray();
        $html = view('unlockDonationMark.showCiUnlockReq', compact('targetArr'))->render();
        return response()->json(['html' => $html]);
    }

    public function ciUnlock(Request $request) {
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [3])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $target = CiObservationMarkingLock::find($request->id);
        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        } else {
            CiObservationMarkingLock::where('id', $request->id)->delete();
            return Response::json(['success' => true], 200);
        }
    }

    public function ciDeny(Request $request) {
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [3])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $target = CiObservationMarkingLock::find($request->id);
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
