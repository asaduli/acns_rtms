<?php

namespace App\Http\Controllers;
use App\Models\Batch;
use App\Models\TermToBatch;
use Validator;
use App\Models\EventMarkingLock;
use App\Models\InstructorParameterConfiguration;
use App\Models\MutualAssessment;
use App\Models\MutualAssessmentMarkingLock;
use App\Models\ParticularMarkingLock;
use App\Models\SquadInstObservationMarkingLock;
use Response;
use Auth;
use DB;
use Helper;
use Session;
use Illuminate\Http\Request;

class UnlockRequestController extends Controller
{

    public function index(Request $request)
    {

        $activeBatch = Batch::where('status', '1')->first();

        $activeTerm = TermToBatch::where('batch_id', $activeBatch->id)->where('status', '1')
                                    ->where('active', '1')->first();


        $eventLockArr = EventMarkingLock::leftJoin('users', 'users.id', '=', 'event_marking_lock.locked_by')
                                        ->join('rank', 'rank.id', '=', 'users.rank_id')
                                        ->join('batches', 'batches.id', '=', 'event_marking_lock.batch_id')
                                        ->join('module', 'module.id', '=', 'event_marking_lock.module_id')
                                        ->join('subject', 'subject.id', '=', 'event_marking_lock.subject_id')
                                        ->join('event', 'event.id', '=', 'event_marking_lock.event_id')
                                        // ->join('squad', 'squad.id', '=', 'event_marking_lock.squad_id')
                                        ->where('event_marking_lock.status', '2')
                                        ->where('event_marking_lock.term_id',  $activeTerm->term_id)
                                        ->select(
                                            'event_marking_lock.*',
                                            'users.full_name',
                                            'users.official_name',
                                            'rank.code as rank',
                                            'batches.name as batch',
                                            'module.code as module',
                                            'subject.name as subject',
                                            'event.name as event'
                                        )
                                        ->orderBy('batches.id', 'asc')->orderBy('module.order', 'asc')->orderBy('subject.order', 'asc')
                                        ->orderBy('event.order', 'asc')
                                        ->get()->toArray();



        $particularLockArr = ParticularMarkingLock::leftJoin('users', 'users.id', '=', 'particular_marking_lock.locked_by')
                                                    ->join('rank', 'rank.id', '=', 'users.rank_id')
                                                    ->join('batches', 'batches.id', '=', 'particular_marking_lock.batch_id')
                                                    ->join('module', 'module.id', '=', 'particular_marking_lock.module_id')
                                                    ->join('subject', 'subject.id', '=', 'particular_marking_lock.subject_id')
                                                    ->join('event', 'event.id', '=', 'particular_marking_lock.event_id')
                                                    ->join('particular', 'particular.id', '=', 'particular_marking_lock.particular_id')
                                                    // ->join('squad', 'squad.id', '=', 'particular_marking_lock.squad_id')
                                                    ->where('particular_marking_lock.status', '2')
                                                    ->where('particular_marking_lock.term_id',  $activeTerm->term_id)
                                                    ->select(
                                                        'particular_marking_lock.*',
                                                        'users.full_name',
                                                        'users.official_name',
                                                        'rank.code as rank',
                                                        'batches.name as batch',
                                                        'module.code as module',
                                                        'subject.name as subject',
                                                        'event.name as event',
                                                        'particular.name as particular'
                                                    )
                                                    ->orderBy('batches.id', 'asc')->orderBy('module.order', 'asc')
                                                    ->orderBy('subject.order', 'asc')->orderBy('event.order', 'asc')->orderBy('particular.order', 'asc')
                                                    ->get()->toArray();

        $targetArr = array_merge($particularLockArr, $eventLockArr);

        return view('unlockRequest.index')->with(compact('targetArr'));
    }

    public function unlock(Request $request)
    {

        $activeBatch = Batch::where('status', '1')->first();

        $activeTerm = TermToBatch::where('batch_id', $activeBatch->id)->first();



        $target = !empty($request->particular_id) ? ParticularMarkingLock::where(['batch_id' => $activeBatch->id, 'term_id' => $activeTerm->term_id, 'id' => $request->event_part_id])->get() : EventMarkingLock::where(['batch_id' => $activeBatch->id, 'term_id' => $activeTerm->term_id, 'id' => $request->event_part_id])->get();
        
        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        }

        if (!empty($request->particular_id)) {
            ParticularMarkingLock::where(['batch_id' => $activeBatch->id, 'term_id' => $activeTerm->term_id, 'id' => $request->event_part_id])->delete();

        } else {
            EventMarkingLock::where(['batch_id' => $activeBatch->id, 'term_id' => $activeTerm->term_id, 'id' => $request->event_part_id])->delete();
        }

        // BatteryInstObservationMarkingLock::where('batch_id', $activeBatch->id)
        // ->where('center_id', 1)
        // ->where('term_id', $activeTerm->term_id)
        // ->delete();

        // SquadInstObservationMarkingLock::where('batch_id', $activeBatch->id)
        // ->where('center_id', 1)
        // ->where('term_id', $activeTerm->term_id)
        // ->delete();
        // MutualAssessmentMarkingLock::where('batch_id', $activeBatch->id)
        // ->where('center_id', 1)
        // ->where('term_id', $activeTerm->term_id)
        // ->delete();

        //  //get active instr parameter id list
        //  $activeInstrArr = InstructorParameterConfiguration::where('batch_id', $activeBatch->id)->pluck('instr_parameter_id');

        //  foreach($activeInstrArr As $roleId){
        //            (Helper::getCoyPlInfo($roleId))::where('batch_id', $activeBatch->id)
        //                                                 ->where('center_id', 1)
        //                                                 ->where('term_id', $activeTerm->term_id)
        //                                                 ->delete();

                                    //   }

        // MutualAssessment::where('batch_id', $activeBatch->id)
        // ->where('center_id', 1)
        // ->where('term_id', $activeTerm->term_id)
        // ->delete();
        // return Response::json(['success' => true], 200);
    }

    public function deny(Request $request)
    {
        $target = !empty($request->particular_id) ? ParticularMarkingLock::find($request->event_part_id) : EventMarkingLock::find($request->event_part_id);
        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        }
        $target->status = '1';
        if ($target->save()) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.FAILED_TO_UNLOCK_THIS_REQUEST')), 400);
        }
    }
}
