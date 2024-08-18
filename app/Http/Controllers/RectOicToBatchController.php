<?php

namespace App\Http\Controllers;

use App\Models\RecruitBatch;
use Validator;
use App\Models\TrainingYear;
use App\Models\User;
use App\Models\RectOicToBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class RectOicToBatchController extends Controller
{

    public function index(Request $request)
    {

        //get only active training year
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();

        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.RECT_OIC_TO_BATCH');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        } else {


            //get training year wise batch list
            $batchList = RecruitBatch::where('recruit_batch.training_year_id', $activeTrainingYearInfo->id)->select('recruit_batch.*')->get();

            $msg = !$batchList->isEmpty() ? '' : __('label.NO_RECRUIT_BATCH_FOUND');

            //get Rect Oic List
            $rectOicList = ['0' => __('label.SELECT_RECT_OIC_OPT')] + User::select(DB::raw("CONCAT(full_name,' (',official_name,')') AS name"),'id')
                                                                            ->where('group_id', 6)
                                                                            ->pluck('name', 'id')->toArray();

            //get previous data from rect_oic_to_batch
            $prevDataArr = RectOicToBatch::select('batch_id', 'rect_oic_id')->get();

            $prevDataList = [];
                            if (!empty($prevDataArr)) {
                                foreach ($prevDataArr as $item) {
                                    $prevDataList[$item->batch_id] = $item->rect_oic_id;
                                }
                            }

            return view('rectOicToBatch.index')->with(compact(
                'activeTrainingYearInfo',
                'rectOicList',
                'batchList',
                'prevDataList',
                'msg'
            ));
        }
    }

    public function saveRectOicToBatch(Request $request)
    {

        $batchRectOicArr = $request->batch_rect_oic_id;

        if (!empty($batchRectOicArr)) {
            foreach ($batchRectOicArr as $batchId => $rectOicId) {
                if (!empty($rectOicId)) {
                $update = RectOicToBatch::updateOrInsert(['batch_id'=>$batchId,'rect_oic_id'=>$rectOicId],['updated_at'=> date('Y-m-d H:i:s'),'updated_by'=>Auth::user()->id]);
            
                if($update){
                    Session::flash('success', __('label.RECT_OIC_HAS_BEEN_ASSIGNED_TO_BATCH'));
                }else{
                    Session::flash('error', __('label.RECT_OIC_COULD_NOT_BE_ASSIGNED'));
                }
                
                }

        }
    }

        return redirect('rectOicToBatch');
    }
}
