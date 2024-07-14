<?php

namespace App\Http\Controllers;

use App\Models\BnComdObservationMarkingLock;
use App\Models\BonusPenaltyMks;
use App\Models\BonusPenaltyMksLock;
use App\Models\ComdtObservationMarkingLock;
use App\Models\CompanyInstObservationMarkingLock;
use App\Models\DyComdtObservationMarkingLock;
use App\Models\InstObservationMarkingLock;
use App\Models\MutualAssessment;
use App\Models\MutualAssessmentMarkingLock;
use App\Models\ObservationMarking;
use App\Models\PlatoonInstObservationMarkingLock;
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

        $targetArr = CompanyInstObservationMarkingLock::leftjoin('users', 'users.id', '=', 'company_inst_obsn_marking_lock.locked_by')
            ->join('rank', 'rank.id', '=', 'users.rank_id')
            ->join('recruit_batch', 'recruit_batch.id', '=', 'company_inst_obsn_marking_lock.batch_id')
            ->join('term','term.id','company_inst_obsn_marking_lock.term_id')
            ->join('instructor_parameters','instructor_parameters.id','company_inst_obsn_marking_lock.coy_role_id')
            ->join('company','company.id','company_inst_obsn_marking_lock.company_id')
            // ->where('company_inst_obsn_marking_lock.term_id',    $activeTerm->term_id)
            ->where('company_inst_obsn_marking_lock.status', '2')
            ->where('company_inst_obsn_marking_lock.batch_id', $activeBatch->id)
            ->select(
                'company_inst_obsn_marking_lock.*',
                'users.full_name',
                'users.official_name',
                'rank.code as rank',
                'recruit_batch.name as batch',
                'term.name as term',
                'company.name as company',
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

        $target = CompanyInstObservationMarkingLock::find($request->id);

        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        } else {
            CompanyInstObservationMarkingLock::where('id', $request->id)->delete();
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

        $target = CompanyInstObservationMarkingLock::find($request->id);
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

        $targetArr = PlatoonInstObservationMarkingLock::leftjoin('users', 'users.id', '=', 'platoon_inst_obsn_marking_lock.locked_by')
            ->join('rank', 'rank.id', '=', 'users.rank_id')
            ->join('recruit_batch', 'recruit_batch.id', '=', 'platoon_inst_obsn_marking_lock.batch_id')
            ->join('term','term.id','platoon_inst_obsn_marking_lock.term_id')
            ->join('instructor_parameters','instructor_parameters.id','platoon_inst_obsn_marking_lock.pl_role_id')
            ->join('platoon','platoon.id','platoon_inst_obsn_marking_lock.platoon_id')
            // ->where('platoon_inst_obsn_marking_lock.term_id',    $activeTerm->term_id)
            ->where('platoon_inst_obsn_marking_lock.status', '2')
            ->where('platoon_inst_obsn_marking_lock.batch_id', $activeBatch->id)
            ->select(
                'platoon_inst_obsn_marking_lock.*',
                'users.full_name',
                'users.official_name',
                'rank.code as rank',
                'recruit_batch.name as batch',
                'term.name as term',
                'platoon.name as platoon',
                'instructor_parameters.name as instrRole'
            )
            ->orderBy('recruit_batch.id', 'asc')
            ->get()->toArray();
        return view('unlockInstructorReq.platoonLabelReq.index')->with(compact('targetArr'));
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

        $target = PlatoonInstObservationMarkingLock::find($request->id);

        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        } else {
            PlatoonInstObservationMarkingLock::where('id', $request->id)->delete();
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

        $target = PlatoonInstObservationMarkingLock::find($request->id);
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
