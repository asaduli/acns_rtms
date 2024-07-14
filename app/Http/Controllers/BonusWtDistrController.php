<?php

namespace App\Http\Controllers;

use App\Models\BonusCategory;
use App\Models\BonusPenaltyMksLock;
use App\Models\BonusPenaltyWtDistr;
use App\Models\BonusWtDistr;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class BonusWtDistrController extends Controller
{
    //

    public function index(Request $request){

              //get only active training year
              $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();

              if (empty($activeTrainingYearInfo)) {
                  $void['header'] = __('label.TERM_TO_PARTICULAR');
                  $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
                  return view('layouts.void', compact('void'));
              }
      
              $activeBatchInfo = RecruitBatch::where('status', '1')
                  ->where('training_year_id', $activeTrainingYearInfo->id)->first();
      
      
             $prevDataArr = BonusWtDistr::where('batch_id', $activeBatchInfo->id)->select('category_id','term1_wt','term2_wt')->get()->keyBy('category_id');

            

            $bonusCategoryList = BonusCategory::pluck('name','id')->toArray();
      
           //dependency check Mark input
        $bonusPenaltyMarkingLock = BonusPenaltyMksLock::where('batch_id', $activeBatchInfo->id)->first();
        $msg = '';
        $disabled = '';
        if (!empty($bonusPenaltyMarkingLock)) {
            $msg = __('label.MARK_HAS_BEEN_PUN_CAN_NOT_MODIFY') . ' ' . __('label.BONUS_WT_SETUP') . '.';
            $disabled = 'disabled';
        }
        // //End dependency check Mark input


        return view('bonusWtDistr.index')->with(compact('activeTrainingYearInfo', 'activeBatchInfo','disabled','msg','prevDataArr','bonusCategoryList'));
    }

    public function save(Request $request){
     $bonusCategoryArray = $request->bonus_cat_id;
     $term1WtArray = $request->weight_t1;

     $term2WtArray = $request->weight_t2;

     try {
        if(!empty($bonusCategoryArray)){
            foreach ($bonusCategoryArray as  $catId) {                
                BonusWtDistr::updateOrInsert(['batch_id'=>$request->batch_id,'category_id'=>$catId],
                ['term1_wt'=>(!empty($term1WtArray[$catId]) ? $term1WtArray[$catId]:null),'term2_wt'=>(!empty($term2WtArray[$catId]) ? $term2WtArray[$catId]:null),'updated_at' =>date('Y-m-d H:i:s'),'updated_by' => Auth::user()->id]);  
            }
            return Response::json(['success' => true], 200);
         }
     } catch (Exception $e) {
        return Response::json(array('success' => false, 'message' => __('label.BONUS_WT_DISTR_COULD_NOT_BE_SAVED')), 401);
     }

    }
    public function remove(Request $request) {

        $update = BonusWtDistr::where('batch_id', $request->batch_id)->update(['term1_wt' => null,'term2_wt'=>null]);

        if ($update) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.BONUS_WT_DISTR_COULD_NOT_REMOVED')), 401);
        }

    }
}
