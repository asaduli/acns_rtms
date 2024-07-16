<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\CenterToBatch;
use App\Models\TrainingYear;
use App\RecruitBatch;
use App\Models\Battery;
use App\Models\BatteryToSquad;
use App\Squad;
use App\Models\SquadToBatch;
use App\TermToBatch;
use Response;
use Auth;
use DB;
use Illuminate\Http\Request;

class BatteryToSquadController extends Controller {

    public function index(Request $request) {
        $activeTrainingYear = TrainingYear::where('status', '1')->first();
        if (empty($activeTrainingYear)) {
            $void['header'] = __('label.BATTERY_TO_PALTOON');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + CenterToBatch::join('recruit_batch', 'recruit_batch.id', '=', 'center_to_batch.batch_id')
                        ->where('recruit_batch.training_year_id', $activeTrainingYear->id)
                        ->where('center_to_batch.center_id', 1 )
                        ->orderBy('recruit_batch.id', 'desc')->pluck('recruit_batch.name', 'recruit_batch.id')
                        ->toArray();

        $batteryList = ['0' => __('label.SELECT_BATTERY_OPT')] + Battery::where('status', '1')
                        ->where('center_id', 1 )
                        ->orderBy('order', 'asc')
                        ->select(DB::raw('CONCAT(name," (",code,")") as batteryName'), 'id')
                        ->pluck('batteryName', 'id')->toArray();

        return view('batteryToSquad.index')->with(compact('activeTrainingYear', 'batchList'
                                , 'batteryList'));
    }

    public function getSquad(Request $request) {

            $previousDataList = '';

            $targetArr = SquadToBatch::join('squad', 'squad.id', '=', 'squad_to_batch.squad_id')
                            ->where('squad_to_batch.batch_id', $request->batch_id)
                            ->where('squad_to_batch.center_id', 1 )
                            ->select('squad.id', 'squad.name')
                            ->orderBy('squad.order', 'asc')->get();


                            // dd($targetArr->toArray());
            //checked
            $previousDataArr = BatteryToSquad::select('squad_id', 'id')
                            ->where('batch_id', $request->batch_id)
                            ->where('center_id', 1 )
                            ->where('battery_id', $request->battery_id)
                            ->get()->toArray();

            if (!empty($previousDataArr)) {
                $previousDataList = [];
                foreach ($previousDataArr as $previousData) {
                    $previousDataList[$previousData['squad_id']] = $previousData['squad_id'];
                }
            }

            //checked
            //disable squad
            $batteryArr = Battery::orderBy('order', 'asc')
                            ->where('center_id', 1 )
                            ->select(DB::raw('CONCAT(name," (",code,")") as batteryName'), 'id')
                            ->pluck('batteryName', 'id')->toArray();

            $disableSquadArr = BatteryToSquad::where('batch_id', $request->batch_id)
                            ->where('center_id', 1 )
                            ->where('battery_id', '!=', $request->battery_id)
                            ->pluck('battery_id', 'squad_id')->toArray();


        //disable
        $html = view('batteryToSquad.showSquad', compact('request', 'targetArr', 'previousDataList'
                        , 'disableSquadArr', 'batteryArr'))->render();

        return response()->json(['html' => $html]);
    }

    public function saveSquad(Request $request) {
        $squadArr = $request->squad_id;

        $data = [];
        if (!empty($request->batch_id) && !empty($request->battery_id)) {
            if (!empty($squadArr)) {
                foreach ($squadArr as $key => $squadId) {
                    $data[$key]['batch_id'] = $request->batch_id;
                    $data[$key]['center_id'] = 1 ;
                    $data[$key]['battery_id'] = $request->battery_id;
                    $data[$key]['squad_id'] = $squadId;
                    $data[$key]['updated_at'] = date('Y-m-d h:s:i');
                    $data[$key]['updated_by'] = Auth::user()->id;
                }
            }

            $deleteBatteryToPaltoon = BatteryToSquad::where('batch_id', $request->batch_id)
                            ->where('center_id', 1 )
                            ->where('battery_id', $request->battery_id)->delete();
        }

        if (BatteryToSquad::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET_SQUAD')), 401);
        }
    }

}
