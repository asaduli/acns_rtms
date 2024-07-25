<?php

namespace App\Http\Controllers;

use App\Models\SquadToBatch;
use App\Models\CenterToBatch;
use App\Models\TrainingYear;
use App\Models\Squad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class SquadToBatchController extends Controller
{

    public function index(Request $request)
    {
        $activeTrainingYear = TrainingYear::where('status', '1')->first();
        if (empty($activeTrainingYear)) {
            $void['header'] = __('label.RELATE_SQUAD_TO_BATCH');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + CenterToBatch::join('recruit_batch', 'recruit_batch.id', '=', 'center_to_batch.batch_id')
                                                                            ->where('recruit_batch.training_year_id', $activeTrainingYear->id)
                                                                            ->where('center_to_batch.center_id', 1)
                                                                            ->orderBy('recruit_batch.id', 'desc')
                                                                            ->pluck('recruit_batch.name', 'recruit_batch.id')
                                                                            ->toArray();

        return view('squadToBatch.index')->with(compact('activeTrainingYear', 'batchList'));
    }

    public function getSquad(Request $request)
    {

        // $previousDataList = [];
        $targetArr = Squad::where('status', '1')
                            ->where('center_id', 1)
                            ->select('id', 'name')
                            ->orderBy('order', 'asc')
                            ->get();
        //checked
        $previousDataList = SquadToBatch::select('squad_id', 'id')
                                        ->where('batch_id', $request->batch_id)
                                        ->where('center_id', 1)
                                        ->pluck('squad_id', 'squad_id')
                                        ->toArray();

        // if ($previousDataArr->isNotEmpty()) {
        //     foreach ($previousDataArr as $previousData) {
        //         $previousDataList[$previousData->squad_id] = $previousData->squad_id;
        //     }
        // }
        //checked
        //Dependency check Disable data

        $disableSquad = SquadToBatch::join('recruit_to_squad', function($join){
                                        $join->on('recruit_to_squad.squad_id', 'squad_to_batch.squad_id')
                                            ->where('squad_to_batch.batch_id', request('batch_id'));
                                    })
                                    ->where('squad_to_batch.batch_id', $request->batch_id)
                                    ->where('squad_to_batch.center_id', 1)
                                    ->whereExists(function ($query) {
                                        $query->selectRaw(1)
                                            ->from('marking')
                                            ->whereColumn('marking.recruit_id', 'recruit_to_squad.recruit_id');
                                    })
                                    ->pluck('squad_to_batch.squad_id', 'squad_to_batch.squad_id')
                                    ->toArray();

        // dd($disableSquad);
        //end
        $html = view('squadToBatch.showSquad', compact('targetArr', 'previousDataList', 'disableSquad'))->render();
        return response()->json(['html' => $html]);
    }

    public function saveSquad(Request $request)
    {

        $squadArr = $request->squad_id;

        $data = [];
        if (!empty($request->training_year_id) && !empty($request->batch_id)) {
            if (!empty($squadArr)) {
                foreach ($squadArr as $key => $squadId) {
                    $data[$key]['batch_id'] = $request->batch_id;
                    $data[$key]['center_id'] = 1;
                    $data[$key]['squad_id'] = $squadId;
                    $data[$key]['updated_by'] = Auth::user()->id;
                    $data[$key]['updated_at'] = date('Y-m-d H:i:s');
                }
            }

            SquadToBatch::where('batch_id', $request->batch_id)
                ->where('center_id', 1)
                ->delete();
        }

        if (SquadToBatch::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET_SQUAD')), 401);
        }
    }
}
