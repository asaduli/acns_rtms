<?php

namespace App\Http\Controllers;

use App\Models\BnComdObservationMarkingLock;
use App\Models\BonusPenaltyMks;
use App\Models\BonusPenaltyMksLock;
use App\Models\ComdtObservationMarkingLock;
use App\Models\DyComdtObservationMarkingLock;
use App\Models\MutualAssessmentMarkingLock;
use App\Models\ObservationMarking;
use App\Models\RecruitBatch;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class UnlockMutualAssessmentRequestController extends Controller
{
    //
    public function index(Request $request)
    {

        $activeBatch = RecruitBatch::where('status', '1')->first();
        $activeTerm = TermToBatch::where('batch_id', $activeBatch->id)->where('active', '1')->first();
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [6])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $targetArr = MutualAssessmentMarkingLock::leftjoin('users', 'users.id', '=', 'mutual_assessment_marking_lock.locked_by')
            ->join('rank', 'rank.id', '=', 'users.rank_id')
            ->join('term', 'term.id', 'mutual_assessment_marking_lock.term_id')
            ->join('recruit_batch', 'recruit_batch.id', '=', 'mutual_assessment_marking_lock.batch_id')
            ->where('mutual_assessment_marking_lock.term_id',    $activeTerm->term_id)
            ->where('mutual_assessment_marking_lock.status', '2')
            ->where('mutual_assessment_marking_lock.batch_id', $activeBatch->id)
            ->select(
                'mutual_assessment_marking_lock.*',
                'users.full_name',
                'users.official_name',
                'term.name as term_name',
                'rank.code as rank',
                'recruit_batch.name as batch'
            )
            ->orderBy('recruit_batch.id', 'asc')
            ->get()->toArray();


        return view('unlockMuaReq.index')->with(compact('targetArr'));
    }

    public function unlock(Request $request)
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

        $target = MutualAssessmentMarkingLock::find($request->id);

        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        } else {
            MutualAssessmentMarkingLock::where('id', $request->id)->delete();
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

    public function deny(Request $request)
    {
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [6])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $target = MutualAssessmentMarkingLock::find($request->id);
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
