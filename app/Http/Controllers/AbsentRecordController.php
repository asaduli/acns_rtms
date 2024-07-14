<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\AbsentRecord;
use App\Models\BonusPenaltyWtDistr;
use App\Models\PenaltyWtDistr;
use App\Models\Platoon;
use App\Models\RctState;
use App\Models\Recruit;
use App\Models\RecruitBatch;
use App\Models\RecruitToPlatoon;
use App\Models\Term;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use Redirect;
use Helper;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;


class AbsentRecordController extends Controller
{

    private $controller = 'AbsentRecord';

    public function __construct()
    {
    }

    private $stateStatusArr = [
        1 => ['state_status' => 'On Parade', 'label' => 'primary', 'primary' => 'text-white'], 2 => ['state_status' => 'HOSP', 'label' => 'info', 'primary' => 'text-white'], 3 => ['state_status' => 'PPGF', 'label' => 'success', 'primary' => 'text-white'], 4 => ['state_status' => 'AWOL', 'label' => 'warning', 'primary' => 'text-white'], 5 => ['state_status' => 'OSL', 'label' => 'danger', 'primary' => 'text-white'], 6 => ['state_status' => 'COMD', 'label' => 'info', 'primary' => 'text-white'], 7 => ['state_status' => 'LEAVE', 'label' => 'success', 'primary' => 'text-white']
    ];

    public function index(Request $request)
    {

      
        $activeTrainingYear = TrainingYear::where('status', '1')->first();

        $activeBatchInfo = RecruitBatch::where('status', '1')
        ->where('training_year_id', $activeTrainingYear->id)->first();

    $activeTermInfo = TermToBatch::join('term', 'term.id', 'term_to_batch.term_id')
    ->where('term_to_batch.batch_id', $activeBatchInfo->id)
    ->where('term_to_batch.active', '1')
    ->select('term.name', 'term.id')->first();

        $platoonListArr = ['0' => __('label.SELECT_PLATOON_OPT')] + Platoon::join('recruit_to_platoon', 'recruit_to_platoon.platoon_id', 'platoon.id')
            ->where('platoon.center_id', '1')
            ->where('recruit_to_platoon.term_id', $activeTermInfo->id)
            ->where('recruit_to_platoon.batch_id', $activeBatchInfo->id)
            ->orderBy('platoon.id','asc')
            ->pluck('platoon.name', 'platoon.id')->toArray();

        if (!empty($activeTermInfo)) {
            return view('absentRecord.index')->with(compact(
                'platoonListArr',
                'activeTrainingYear',
                'activeTermInfo',
                'activeBatchInfo'

            ));
        } else {
            $void['header'] = __('label.ABSENT_RECORD');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TERM');
            return view('layouts.void', compact('void'));
        }
    }


    public function savePenalty(Request $request)
    {

        $qpArr = $request->all();
        $recruitArr = $request->recruit_id;
        $batchId = $request->batch_id;
        $termId = $request->term_id;
        $platoonId = $request->platoon_id;
        $totalAbsentDaysArr =  $request->total_absent_days;
        $totalWeightArr = $request->total_weight;



        $rules = $messages = [];

        $pageNumber = !empty($qpArr['page']) ? $qpArr['page'] : '';

        $rules = [
            'total_weight' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 401);
        }


        try {

            $data = [];
            $i = 0;
            if (!empty($totalWeightArr)) {
                foreach ($totalWeightArr as $recruitId => $value) {
                    $data[$i]['batch_id'] = $batchId;
                    $data[$i]['term_id'] = $termId;
                    $data[$i]['center_id'] = 1;
                    $data[$i]['platoon_id'] = $platoonId;
                    $data[$i]['rect_id'] = isset($recruitArr[$recruitId]) ?  $recruitArr[$recruitId] : null;
                    $data[$i]['total_absent_days'] = isset($totalAbsentDaysArr[$recruitId]) ?  $totalAbsentDaysArr[$recruitId] : null;
                    $data[$i]['total_weight'] = isset($totalWeightArr[$recruitId]) ? $totalWeightArr[$recruitId] : null;
                    $data[$i]['created_at'] = date('Y-m-d H:i:s');
                    $data[$i]['created_by'] = Auth::user()->id;
                    $data[$i]['updated_at'] = date('Y-m-d H:i:s');
                    $data[$i]['updated_by'] = Auth::user()->id;
                    $i++;
                }
            }

             AbsentRecord::where('batch_id', $batchId)->where('term_id',$termId )->where('platoon_id',$platoonId)->delete();

                if(!empty($data)){
                    AbsentRecord::insert($data);
                    return Response::json(['success' => true, 'message' => __('label.ABSENT_PENALTY_HAS_BEEN_SAVED_SUCCESSFULLY')], 200);

                }


            // DB::commit();
        } catch (\Exception $e) {
            // DB::rollback();
            // show internal error for getMessage();
            // print_r($e->getMessage());
            //            echo '<pre>';
            //            print_r($e->getMessage());
            //            exit;
            return Response::json(array('success' => false, 'message' => $e->getMessage()), 401);
        }
        // If we reach here, then
        // data is valid and working.
        // Commit the queries!
        // DB::commit();
        // });
        // redirect the page

    }

    public function getRecruit(Request $request)
    {

        $html = $errorMsg = '';

        $qpArr = $request->all();

        $platoonId = $request->platoon_id;
        $termId = $request->term_id;
        $batchId = $request->batch_id;
        
        $activeTrainingYear = TrainingYear::where('status', '1')->first();

        $rctStateInfo = RctState::leftJoin('recruit_batch', 'recruit_batch.id', '=', 'rct_state.batch_id')
                                // ->leftJoin('term_to_batch', 'term_to_batch.batch_id', '=', 'rct_state.batch_id')
                                ->where('recruit_batch.training_year_id', $activeTrainingYear->id)
                                ->where('rct_state.term_id', $termId)
                                ->where('rct_state.batch_id', $batchId)
                                ->where('rct_state.platoon_id', $platoonId)
                                ->where('rct_state.center_id', 1)
                                ->select('rct_state.*')
                                // ->groupBy('rct_state.state_date')
                                ->get();


        $recruitArr = RecruitToPlatoon::leftJoin('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
            ->leftJoin('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->where('recruit_to_platoon.batch_id', $batchId)
            ->where('recruit_to_platoon.center_id', 1)
            ->where('recruit_to_platoon.term_id', $termId)
            ->where('recruit_to_platoon.platoon_id', $platoonId)
            ->where('recruit.status', '1')
            ->where('recruit.drop_status', '0')
            ->select('recruit.full_name', 'recruit.recruit_no','recruit.army_no', 'recruit.id', 'arms_service.code as arms_service')
            ->orderBy('recruit.army_no','asc')
            ->get()
            ->keyBy('id');



        $prevData = AbsentRecord::where('batch_id', $batchId)->where('term_id',$termId )->where('platoon_id',$platoonId)->get()->KeyBy('rect_id');


        // dd($recruitArr);

        $allotedTermWeight = PenaltyWtDistr::where('batch_id', $batchId)
                              ->where('category_id',1); //for absent penalty
                           
               if($termId ==1){
                $allotedTermWeight = $allotedTermWeight->value('term1_wt');
               } 
               else if($termId ==2){
                $allotedTermWeight = $allotedTermWeight->value('term2_wt');
               }                            
    
        $html = view('absentRecord.showRecruit', compact(
            'qpArr',
            'recruitArr',
            'rctStateInfo',
            'prevData',
            'termId',
            'batchId',
            'allotedTermWeight'
        ))->render();
        return response()->json(['html' => $html, 'errorMsg' => $errorMsg]);
    }

    public function filter(Request $request)
    {
        $url = 'fil_search=' . urlencode($request->fil_search);
        return Redirect::to('extraDrill?' . $url);
    }



}
