<?php

namespace App\Http\Controllers;

use App\Models\PlatoonToBatch;
use App\Models\CenterToBatch;
use App\Models\TrainingYear;
use App\Models\Platoon;
use Response;
use Auth;
use Illuminate\Http\Request;

class PlatoonToBatchController extends Controller
{

    public function index(Request $request)
    {
        $activeTrainingYear = TrainingYear::where('status', '1')->first();
        if (empty($activeTrainingYear)) {
            $void['header'] = __('label.RELATE_PLATOON_TO_BATCH');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + CenterToBatch::join('recruit_batch', 'recruit_batch.id', '=', 'center_to_batch.batch_id')
            ->where('recruit_batch.training_year_id', $activeTrainingYear->id)
            ->where('center_to_batch.center_id', 1)
            ->orderBy('recruit_batch.id', 'desc')
            ->pluck('recruit_batch.name', 'recruit_batch.id')->toArray();
        return view('platoonToBatch.index')->with(compact('activeTrainingYear', 'batchList'));
    }

    public function getPlatoon(Request $request)
    {

        $previousDataList = [];
        $targetArr = Platoon::select('id', 'name')
            ->where('status', '1')
            ->where('center_id', 1)
            ->orderBy('order', 'asc')->get();
        //checked
        $previousDataArr = PlatoonToBatch::select('platoon_id', 'id')
            ->where('batch_id', $request->batch_id)
            ->where('center_id', 1)
            ->get()->toArray();

        if (!empty($previousDataArr)) {
            $previousDataList = [];
            foreach ($previousDataArr as $previousData) {
                $previousDataList[$previousData['platoon_id']] = $previousData['platoon_id'];
            }
        }
        //checked
        //Dependency check Disable data

        $disablePlatoon = PlatoonToBatch::join('platoon', 'platoon.id', '=', 'platoon_to_batch.platoon_id')
            ->where('platoon_to_batch.batch_id', $request->batch_id)
            ->where('platoon_to_batch.center_id', 1)
            ->pluck('platoon.name', 'platoon.id')->toArray();

        //end
        $html = view('platoonToBatch.showPlatoon', compact('targetArr', 'previousDataList', 'disablePlatoon'))->render();
        return response()->json(['html' => $html]);
    }

    public function savePlatoon(Request $request)
    {

        $platoonArr = $request->platoon_id;

        $data = [];
        if (!empty($request->training_year_id) && !empty($request->batch_id)) {
            if (!empty($platoonArr)) {
                foreach ($platoonArr as $key => $platoonId) {
                    $data[$key]['batch_id'] = $request->batch_id;
                    $data[$key]['center_id'] = 1;
                    $data[$key]['platoon_id'] = $platoonId;
                    $data[$key]['updated_by'] = Auth::user()->id;
                    $data[$key]['updated_at'] = date('Y-m-d H:i:s');
                }
            }

            PlatoonToBatch::where('batch_id', $request->batch_id)
                ->where('center_id', 1)
                ->delete();
        }

        if (PlatoonToBatch::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET_PLATOON')), 401);
        }
    }
}
