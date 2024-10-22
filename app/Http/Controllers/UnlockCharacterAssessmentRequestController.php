<?php

namespace App\Http\Controllers;

use App\Models\BnComdObservationMarkingLock;
use App\Models\BonusPenaltyMks;
use App\Models\BonusPenaltyMksLock;
use App\Models\ComdtObservationMarkingLock;
use App\Models\CharacterAssessmentMarkingLock;
use App\Models\DyComdtObservationMarkingLock;
use App\Models\InstObservationMarkingLock;
use App\Models\MutualAssessment;
use App\Models\MutualAssessmentMarkingLock;
use App\Models\ObservationMarking;
use App\Models\SquadInstObservationMarkingLock;
use App\Models\Batch;

use App\Models\TermToBatch;
use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class UnlockCharacterAssessmentRequestController extends Controller
{
    //
    public function index(Request $request)
    {
        $activeBatch = Batch::where('status', '1')->first();
        // $activeTerm = TermToBatch::where('batch_id', $activeBatch->id)->first();
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [4])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $targetArr = CharacterAssessmentMarkingLock::leftJoin('users', 'users.id', '=', 'character_assessment_marking_lock.locked_by')
            ->join('rank', 'rank.id', '=', 'users.rank_id')
            ->join('batches', 'batches.id', '=', 'character_assessment_marking_lock.batch_id')
            ->join('character_assessment', 'character_assessment.id', 'character_assessment_marking_lock.role_id')
            ->where('character_assessment_marking_lock.status', '2')
            ->where('character_assessment_marking_lock.batch_id', $activeBatch->id)
            ->select(
                'character_assessment_marking_lock.*',
                'users.full_name',
                'users.official_name',
                'rank.code as rank',
                'batches.name as batch',
                'character_assessment.name as instrRole'
            )
            ->orderBy('batches.id', 'asc')
            ->get()->toArray();


        return view('unlockCharacterAssessmentReq.index')->with(compact('targetArr'));
    }

    public function unlock(Request $request)
    {

        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [4])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin


        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        // $batchInfo = Batch::where('training_year_id', $activeTrainingYearInfo->id)
        //     ->where('status', '1')->first();

        $activeBatch = Batch::where('status', '1')->first();
        $target = CharacterAssessmentMarkingLock::find($request->id);

        // dd($target->role_id);

        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        } else {
            ObservationMarking::where('batch_id', $activeBatch->id)->delete();

            CharacterAssessmentMarkingLock::where('batch_id', $activeBatch->id)
                ->where('role_id', $target->role_id)
                ->delete();
            return Response::json(['success' => true], 200);
        }
    }

    public function deny(Request $request)
    {
        // -- Security Check ------ access only Admin
        if (!in_array(Auth::user()->group_id, [4])) {
            return redirect('dashboard');
        }
        // --End Security Check ------ access only Admin

        $target = CharacterAssessmentMarkingLock::find($request->id);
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
