<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\TrainingYear;
use App\Models\Batch;
use App\Models\CenterToBatch;
use App\Models\User;
use App\Models\Recruit;
use App\Models\Unit;
use App\Models\RecruitToUnit;
use App\Models\TermToBatch;
use App\Models\RecruitToSquad;
use Response;
use Auth;
use Session;
use DB;
use Helper;
use Illuminate\Http\Request;

class RecruitToUnitController extends Controller
{

    public function index(Request $request)
    {
        //get only active training year
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.RECRUIT_TO_UNIT');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::where('batches.training_year_id', $activeTrainingYearInfo->id)
                                                                    ->orderBy('batches.id', 'desc')
                                                                    ->pluck('batches.name', 'batches.id')
                                                                    ->toArray();
        $activeBatchInfo =   Batch::where('batches.training_year_id', $activeTrainingYearInfo->id)
                                    ->where('status','1')
                                    ->first();
                                                                                                   
        $unitList = ['0' => __('label.SELECT_UNIT_OPT')] + Unit::orderBy('order', 'asc')
                                                            ->where('status', '1')
                                                            ->pluck('name', 'id')->toArray();


        return view('recruitToUnit.index')->with(compact('request', 'activeTrainingYearInfo', 'batchList','activeBatchInfo', 'unitList'));
    }

    public function getRecruit(Request $request)
    {

        //recruit squad
        $activeTerm = TermToBatch::where('batch_id', $request->batch_id)
                                    ->where('status', '1')
                                    ->where('active', '1')
                                    ->select('term_id')
                                    ->first();

        $lastCloseTerm = RecruitToSquad::join('term', 'term.id', '=', 'recruit_to_squad.term_id')
                                        ->where('term.status', '1')
                                        ->where('recruit_to_squad.batch_id', $request->batch_id)
                                        ->orderBy('term.order', 'desc')
                                        ->select('term.id as term_id')->first();

        if (empty($activeTerm) && empty($lastCloseTerm)) {
            $msg = __('label.THERE_IS_NO_ACTIVE_TERM');
            return Response::json(array('success' => false, 'message' => $msg), 401);
        }

        if (!empty($activeTerm)) {
            $termId = $activeTerm->term_id;
        } else {
            $termId = $lastCloseTerm->term_id;
        }

        $squadArr = RecruitToSquad::join('squad', 'squad.id', '=', 'recruit_to_squad.squad_id')
                                    ->join('recruit', 'recruit.id', '=', 'recruit_to_squad.recruit_id')
                                    ->where('recruit_to_squad.batch_id', $request->batch_id)
                                    ->where('recruit_to_squad.term_id', $termId)
                                    ->where('recruit.status', '1')
                                    ->orderBy('recruit_to_squad.squad_id', 'asc')
                                    ->pluck('squad.name', 'recruit.id')
                                    ->toArray();
        
         // get recruit data with educational division From Relationship
         $targetArr = Recruit::with(['educationSsc.division'])
                                        ->where('recruit.batch_id',  $request->batch_id)
                                        ->where('recruit.status', '1')
                                        ->orderBy('recruit.recruit_no', 'asc')
                                        ->get();    

        // list of unit
        $unitArr = Unit::orderBy('order', 'asc')
                        ->where('status', '1')
                        ->pluck('name', 'id')
                        ->toArray();

         // list of recruit assigned in the selected squad
         $previousDataArr = RecruitToUnit::join('recruit','recruit.id','recruit_to_unit.recruit_id')
                                            ->where('recruit.batch_id', $request->batch_id)
                                            ->leftJoin('units','units.id','recruit_to_unit.unit_id')
                                            ->select('recruit_to_unit.*','units.name As unit_name')
                                            ->get()
                                            ->keyBy('recruit_id');
                                

        $checkUnitDistributionData = $previousDataArr->where('unit_allocation_type','2');
        

        $previousDataForThisUnit =  $previousDataArr->where('unit_id',$request->unit_id);


        $html = view('recruitToUnit.showRecruit', compact(
            'request',
            'targetArr',
            'previousDataArr',
            'unitArr',
            'checkUnitDistributionData',
            'squadArr',
            'previousDataForThisUnit'
        ))->render();
        return response()->json(['html' => $html]);
    }

    public function saveRecruitToUnit(Request $request)
    {

        $recruitArr = $request->recruit_id;

        $rules = [
            'batch_id' => 'required|not_in:0',
            'unit_id' => 'required|not_in:0',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
        }
        $data = [];
        $i = 0;
        if (!empty($recruitArr)) {
            foreach ($recruitArr as $key => $recruitId) {
                $data[$i]['unit_id'] = $request->unit_id;
                $data[$i]['recruit_id'] = $recruitId;
                $data[$i]['unit_allocation_type'] = '1';
                $data[$i]['updated_at'] = date('Y-m-d H:i:s');
                $data[$i]['updated_by'] = Auth::user()->id;
                $i++;
            }
        }
        RecruitToUnit::where('unit_id', $request->unit_id)->delete();

        if (RecruitToUnit::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.RECRUIT_COULD_NOT_BE_ASSIGNED')), 401);
        }
        return redirect('recruitToUnit');
    }

    public function assignedRecruitDetails(Request $request)
    {

        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        $batchInfo = Batch::where('id', $request->batch_id)->first();
        $unitInfo = Unit::where('id', $request->unit_id)->first();

    
        // list of recruit assigned in the selected squad
      $targetArr = RecruitToUnit::join('recruit','recruit.id','recruit_to_unit.recruit_id')
                                ->where('recruit.batch_id', $request->batch_id)
                                ->where('recruit_to_unit.unit_id', $request->unit_id)
                                ->leftJoin('units','units.id','recruit_to_unit.unit_id')
                                ->select('recruit_to_unit.*','units.name As unit_name','recruit.*')
                                ->get();          

        $html = view('recruitToUnit.showAssignedRecruit', compact(
            'targetArr',
            'activeTrainingYearInfo',
            'batchInfo',
            'unitInfo'
        ))->render();
        return response()->json(['html' => $html]);
    }
}
