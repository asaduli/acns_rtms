<?php

namespace App\Http\Controllers;

use App\Models\BnComdObservationMarkingLock;
use App\Models\BonusPenaltyMks;
use App\Models\BonusPenaltyMksLock;
use App\Models\ComdtObservationMarkingLock;
use App\Models\BatteryInstObservationMarkingLock;
use App\Models\DyComdtObservationMarkingLock;
use App\Models\InstObservationMarkingLock;
use App\Models\MutualAssessment;
use App\Models\MutualAssessmentMarkingLock;
use App\Models\ObservationMarking;
use App\Models\SquadInstObservationMarkingLock;
use App\Models\RecruitBatch;

use App\Models\TermToBatch;
use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class UnlockInstructorRequestController extends Controller
{
    //
    public function getCoyInstrReq(Request $request)
    {


        $activeBatch = RecruitBatch::where('status', '1')->first();
        $activeTerm = TermToBatch::where('batch_id', $activeBatch->id)->first();
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [6])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $targetArr = BatteryInstObservationMarkingLock::leftjoin('users', 'users.id', '=', 'battery_inst_obsn_marking_lock.locked_by')
            ->join('rank', 'rank.id', '=', 'users.rank_id')
            ->join('recruit_batch', 'recruit_batch.id', '=', 'battery_inst_obsn_marking_lock.batch_id')
            ->join('term','term.id','battery_inst_obsn_marking_lock.term_id')
            ->join('instructor_parameters','instructor_parameters.id','battery_inst_obsn_marking_lock.coy_role_id')
            ->join('battery','battery.id','battery_inst_obsn_marking_lock.battery_id')
            // ->where('battery_inst_obsn_marking_lock.term_id',    $activeTerm->term_id)
            ->where('battery_inst_obsn_marking_lock.status', '2')
            ->where('battery_inst_obsn_marking_lock.batch_id', $activeBatch->id)
            ->select(
                'battery_inst_obsn_marking_lock.*',
                'users.full_name',
                'users.official_name',
                'rank.code as rank',
                'recruit_batch.name as batch',
                'term.name as term',
                'battery.name as battery',
                'instructor_parameters.name as instrRole'
            )
            ->orderBy('recruit_batch.id', 'asc')
            ->get()->toArray();


        return view('unlockInstructorReq.coyLabelReq.index')->with(compact('targetArr'));
    }

    public function unlockCoyInstrReq(Request $request)
    {


        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();

        $batchInfo = RecruitBatch::where('training_year_id', $activeTrainingYearInfo->id)
            ->where('status', '1')->first();

        $termInfo = TermToBatch::join('term', 'term.id', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $batchInfo->id)
            ->where('term_to_batch.active', '1')
            ->select('term.name', 'term.id')->first();

        // dd($activeTrainingYearInfo->id, $batchInfo->id, $termInfo->id);

     // -- Security Check ------ access only Bn Comd
        if (!in_array(Auth::user()->group_id, [6])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Bn Comd

        $target = BatteryInstObservationMarkingLock::find($request->id);

        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        } else {
            BatteryInstObservationMarkingLock::where('id', $request->id)->delete();
            BnComdObservationMarkingLock::where('batch_id', $batchInfo->id)
            ->where('center_id', 1)
            ->where('term_id', $termInfo->id)
            ->delete();

            ObservationMarking::where('batch_id', $batchInfo->id)
            ->where('center_id', 1)
            ->where('term_id', $termInfo->id)
            ->delete();

            return Response::json(['success' => true], 200);
        }
    }

    public function denyCoyInstrReq(Request $request)
    {
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [6])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $target = BatteryInstObservationMarkingLock::find($request->id);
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
    public function getPlInstrReq(Request $request)
    {


        $activeBatch = RecruitBatch::where('status', '1')->first();
        $activeTerm = TermToBatch::where('batch_id', $activeBatch->id)->first();
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [6])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $targetArr = SquadInstObservationMarkingLock::leftjoin('users', 'users.id', '=', 'squad_inst_obsn_marking_lock.locked_by')
            ->join('rank', 'rank.id', '=', 'users.rank_id')
            ->join('recruit_batch', 'recruit_batch.id', '=', 'squad_inst_obsn_marking_lock.batch_id')
            ->join('term','term.id','squad_inst_obsn_marking_lock.term_id')
            ->join('instructor_parameters','instructor_parameters.id','squad_inst_obsn_marking_lock.pl_role_id')
            ->join('squad','squad.id','squad_inst_obsn_marking_lock.squad_id')
            // ->where('squad_inst_obsn_marking_lock.term_id',    $activeTerm->term_id)
            ->where('squad_inst_obsn_marking_lock.status', '2')
            ->where('squad_inst_obsn_marking_lock.batch_id', $activeBatch->id)
            ->select(
                'squad_inst_obsn_marking_lock.*',
                'users.full_name',
                'users.official_name',
                'rank.code as rank',
                'recruit_batch.name as batch',
                'term.name as term',
                'squad.name as squad',
                'instructor_parameters.name as instrRole'
            )
            ->orderBy('recruit_batch.id', 'asc')
            ->get()->toArray();
        return view('unlockInstructorReq.squadLabelReq.index')->with(compact('targetArr'));
    }

    public function unlockPlInstrReq(Request $request)
    {

        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();

        $batchInfo = RecruitBatch::where('training_year_id', $activeTrainingYearInfo->id)
            ->where('status', '1')->first();

        $termInfo = TermToBatch::join('term', 'term.id', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $batchInfo->id)
            ->where('term_to_batch.active', '1')
            ->select('term.name', 'term.id')->first();

        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [6])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $target = SquadInstObservationMarkingLock::find($request->id);

        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        } else {
            SquadInstObservationMarkingLock::where('id', $request->id)->delete();
            BnComdObservationMarkingLock::where('batch_id', $batchInfo->id)
            ->where('center_id', 1)
            ->where('term_id', $termInfo->id)
            ->delete();

            ObservationMarking::where('batch_id', $batchInfo->id)
            ->where('center_id', 1)
            ->where('term_id', $termInfo->id)
            ->delete();

            // ObservationMarking::query()->where('batch_id', $batchInfo->id)
            //     ->where('center_id', 1)
            //     ->where('term_id', $termInfo->id)->update(['bn_comd_weight' => null, 'bn_comd_total_weight' => null]);

            return Response::json(['success' => true], 200);
        }
    }

    public function denyPlInstrReq(Request $request)
    {
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [6])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $target = SquadInstObservationMarkingLock::find($request->id);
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
