<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\ObservationMarking;
use App\Models\ObservationMarkingLock;
use App\Models\Observer;
use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class UnlockObsnMarkController extends Controller
{
/*Start: Observation (ReactOic, SI, CI) unlock request */
    public function unlockReqObsn(Request $request)
    {
        $batchList = Batch::where('status', '1')
            ->pluck('name', 'id')
            ->toArray();

        $observerList = Observer::where('status', '1');
        if (in_array(Auth::user()->group_id, [4])) {
            $observerList = $observerList->where('id', 1);
        }
        $observerList = $observerList->orderBy('order', 'asc')
            ->pluck('name', 'id')
            ->toArray();

        if (empty($batchList)) {
            $void['header'] = __('label.UNLOCK_REQUEST');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_BATCH');
            return view('layouts.void', compact('void'));
        }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
        $observerList = ['0' => __('label.SELECT_OBSERVER_OPT')] + $observerList;
        return view('unlockObsnMark.index')->with(compact('batchList', 'observerList'));
    }
    public function getUnlockReqObsn(Request $request)
    {
        $targetArr = ObservationMarkingLock::leftJoin('users', 'users.id', '=', 'observation_marking_lock.locked_by')
            ->join('rank', 'rank.id', '=', 'users.rank_id')
            ->join('batches', 'batches.id', '=', 'observation_marking_lock.batch_id')
            ->join('observer', 'observer.id', '=', 'observation_marking_lock.observer_id')
            ->where('observation_marking_lock.status', '2')
            ->where('observation_marking_lock.batch_id', $request->batch_id)
            ->where('observation_marking_lock.observer_id', $request->observer_id)
            ->select(
                'observation_marking_lock.*',
                'users.full_name',
                'users.official_name',
                'rank.code as rank',
                'batches.name as batch',
                'observer.name as observer',
            )
            ->orderBy('batches.id', 'asc')
            ->get()->toArray();

        $html = view('unlockObsnMark.showObsnUnlockReq', compact('targetArr'))->render();
        return response()->json(['html' => $html]);
    }
    public function unlockObsn(Request $request)
    {

        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();

        $target = ObservationMarkingLock::find($request->id);
        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        } else {

            try {
                DB::beginTransaction();
                if ($request->observer_id == 1) {
                    ObservationMarking::where('batch_id', $request->batch_id)->where('observer_id', 2)->delete();
                } else if ($request->observer_id == 2) {
                    ObservationMarking::where('batch_id', $request->batch_id)->where('observer_id', 3)->delete();
                }

                ObservationMarkingLock::where('id', $request->id)->delete();

                DB::commit();
                return Response::json(['success' => true], 200);
            } catch (\Exception $e) {
                DB::rollBack();
                return Response::json(['success' => false, 'message' => $e->getMessage()], 401);
            }

        }
    }
    public function denyObsn(Request $request)
    {
        $target = ObservationMarkingLock::find($request->id);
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

/*End: RectOic unlock request */
}
