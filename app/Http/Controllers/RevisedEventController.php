<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\TrainingYear;
use App\Models\RecruitBatch;
use App\Models\Center;
use App\Models\Event;
use App\Models\NoOfParticular;
use App\Models\ParticularMarkingLock;
use App\Models\User;
use Response;
use Auth;
use DB;
use Illuminate\Http\Request;

class RevisedEventController extends Controller {

    public function index(Request $request) {
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        //if no active training year, get an message
        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.ASSIGN_MKS');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('status', '!=', '0')
                        ->where('training_year_id', $activeTrainingYearInfo->id)
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();

        return view('revisedEvent.index')->with(compact('activeTrainingYearInfo', 'batchList'));
    }

    public function getEvent(Request $request) {

        $targetArr = NoOfParticular::join('event', 'event.id', '=', 'no_of_particular.event_id')
                ->join('event_wt_distr', 'event_wt_distr.event_id', '=', 'no_of_particular.event_id')
                ->where('event_wt_distr.particular', '1')->where('event.trade', '0')
                ->where('no_of_particular.batch_id', $request->batch_id)
                ->orderBy('event.order', 'asc')
                ->get(['no_of_particular.id', 'event.name', 'event.code'
            , 'no_of_particular.no_of_particular', 'no_of_particular.revised_by'
            , 'no_of_particular.revised_at']);
        $userList = User::join('rank', 'rank.id', '=', 'users.rank_id')
                    ->select(DB::raw("CONCAT(rank.code,' ',users.full_name) AS name"),'users.id')
                    ->pluck('name','id')->toArray();

        $previousDataArr = NoOfParticular::where('batch_id', $request->batch_id)->where('revised_status', '1')
                        ->pluck('no_of_particular', 'id')->toArray();

        $html = view('revisedEvent.showEvent', compact('targetArr', 'previousDataArr','userList'))->render();
        return response()->json(['html' => $html]);
    }

    public function saveEvent(Request $request) {
        $noOfParticularArr = $request->no_of_particular;
        $data = [];

        if (!empty($request->batch_id)) {
            foreach ($noOfParticularArr as $noOfParticularId => $noOfParticular) {
                if (!empty($noOfParticularId)) {
                    $data['revised_status'] = '1';
                    $data['revised_by'] = Auth::user()->id;
                    $data['revised_at'] = date('Y-m-d h:s:i');
                    $update = NoOfParticular::where('id', $noOfParticularId)->update($data);
                }
            }
        }

        // dd($noOfParticularArr);


        if ($update) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET')), 401);
        }
    }

}
