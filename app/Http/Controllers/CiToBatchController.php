<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\TrainingYear;
use App\RecruitBatch;
use App\Models\CenterToBatch;
use App\Models\User;
use App\Models\CiToBatch;
use Response;
use Session;
use Auth;
use DB;
use Illuminate\Http\Request;

class CiToBatchController extends Controller
{

    public function index(Request $request)
    {

        //get only active training year
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();

        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.BN_COMD_TO_BATCH');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        } else {


            //get training year and center wise batch list
            $batchList = CenterToBatch::join('recruit_batch', 'recruit_batch.id', '=', 'center_to_batch.batch_id')
                ->where('recruit_batch.training_year_id', $activeTrainingYearInfo->id)
                ->where('center_to_batch.center_id', 1)
                ->select('recruit_batch.*')
                ->get();

            $msg = !$batchList->isEmpty() ? '' : __('label.NO_RECRUIT_BATCH_FOUND');

            //get center wise CI List
            $ciList = ['0' => __('label.SELECT_BN_COMD_OPT')] + User::select(
                DB::raw("CONCAT(full_name,' (',official_name,')') AS name"),
                'id'
            )
                ->where('group_id', 6)
                ->where('center_id', 1)
                ->pluck('name', 'id')->toArray();

            //get previous data from ci_to_batch
            $prevDataArr = CiToBatch::select('batch_id', 'ci_id')
                ->where('center_id', 1)
                ->get();

            $prevDataList = [];
            if (!empty($prevDataArr)) {
                foreach ($prevDataArr as $item) {
                    $prevDataList[$item->batch_id] = $item->ci_id;
                }
            }

            return view('ciToBatch.index')->with(compact(
                'activeTrainingYearInfo',
                'ciList',
                'batchList',
                'prevDataList',
                'msg'
            ));
        }
    }

    public function saveCiToBatch(Request $request)
    {

        $batchCiArr = $request->batch_ci_id;

        $data = [];
        $i = 0;
        if (!empty($batchCiArr)) {
            foreach ($batchCiArr as $batchId => $ciId) {
                if (!empty($ciId)) {
                    $data[$i]['batch_id'] = $batchId;
                    $data[$i]['center_id'] = 1;
                    $data[$i]['ci_id'] = $ciId;
                    $data[$i]['updated_at'] = date('Y-m-d H:i:s');
                    $data[$i]['updated_by'] = Auth::user()->id;
                }
                $i++;
            }
        }

        // CiToBatch::where('center_id', Auth::user()->center_id)->delete();
        CiToBatch::where('ci_id', $ciId)->delete();

        if (CiToBatch::insert($data)) {
            Session::flash('success', __('label.BN_COMD_HAS_BEEN_ASSIGNED_TO_BATCH'));
        } else {
            Session::flash('error', __('label.BN_COMD_COULD_NOT_BE_ASSIGNED'));
        }
        return redirect('bnComdToBatch');
    }
}
