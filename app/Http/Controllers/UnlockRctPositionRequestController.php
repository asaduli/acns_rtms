<?php

namespace App\Http\Controllers;

use App\Models\ModifyRctPositionLock;
use App\Models\RecruitBatch;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class UnlockRctPositionRequestController extends Controller
{
    public function index(Request $request)
    {

        $activeBatch = RecruitBatch::where('status', '1')->first();
        $activeTerm = TermToBatch::where('batch_id', $activeBatch->id)->where('active', '1')->first();
        // -- Security Check ------ access only Admin
        // if (!in_array(Auth::user()->group_id, [6])) {
        //     return redirect('dashboard');
        // }
        // --End Security Check ------ access only Admin
        // dd($activeTerm);

        $targetArr = ModifyRctPositionLock::leftjoin('users', 'users.id', '=', 'rct_modify_position_lock.locked_by')
            ->join('rank', 'rank.id', '=', 'users.rank_id')
            ->join('term', 'term.id', 'rct_modify_position_lock.term_id')
            ->join('recruit_batch', 'recruit_batch.id', '=', 'rct_modify_position_lock.batch_id')
            ->where('rct_modify_position_lock.term_id',    $activeTerm->term_id)
            ->where('rct_modify_position_lock.status', '2')
            ->where('rct_modify_position_lock.batch_id', $activeBatch->id)
            ->select(
                'rct_modify_position_lock.*',
                'users.full_name',
                'users.official_name',
                'term.name as term_name',
                'rank.code as rank',
                'recruit_batch.name as batch'
            )
            ->orderBy('recruit_batch.id', 'asc')
            ->get()->toArray();

        return view('unlockRctPositionReq.index')->with(compact('targetArr'));
    }

    public function unlock(Request $request)
    {    
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [6])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $target = ModifyRctPositionLock::find($request->id);

        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        } else {
            ModifyRctPositionLock::where('id', $request->id)->delete();

            return Response::json(['success' => true], 200);
        }
    }

    public function deny(Request $request)
    {
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [6])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $target = ModifyRctPositionLock::find($request->id);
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
