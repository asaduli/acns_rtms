<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\CenterToBatch;
use App\Models\TrainingYear;
use App\RecruitBatch;
use App\Models\Company;
use App\Models\CompanyToPlatoon;
use App\Platoon;
use App\Models\PlatoonToBatch;
use App\TermToBatch;
use Response;
use Auth;
use DB;
use Illuminate\Http\Request;

class CompanyToPlatoonController extends Controller {

    public function index(Request $request) {
        $activeTrainingYear = TrainingYear::where('status', '1')->first();
        if (empty($activeTrainingYear)) {
            $void['header'] = __('label.COMPANY_TO_PALTOON');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + CenterToBatch::join('recruit_batch', 'recruit_batch.id', '=', 'center_to_batch.batch_id')
                        ->where('recruit_batch.training_year_id', $activeTrainingYear->id)
                        ->where('center_to_batch.center_id', 1 )
                        ->orderBy('recruit_batch.id', 'desc')->pluck('recruit_batch.name', 'recruit_batch.id')
                        ->toArray();

        $companyList = ['0' => __('label.SELECT_COMPANY_OPT')] + Company::where('status', '1')
                        ->where('center_id', 1 )
                        ->orderBy('order', 'asc')
                        ->select(DB::raw('CONCAT(name," (",code,")") as companyName'), 'id')
                        ->pluck('companyName', 'id')->toArray();

        return view('companyToPlatoon.index')->with(compact('activeTrainingYear', 'batchList'
                                , 'companyList'));
    }

    public function getPlatoon(Request $request) {

            $previousDataList = '';

            $targetArr = PlatoonToBatch::join('platoon', 'platoon.id', '=', 'platoon_to_batch.platoon_id')
                            ->where('platoon_to_batch.batch_id', $request->batch_id)
                            ->where('platoon_to_batch.center_id', 1 )
                            ->select('platoon.id', 'platoon.name')
                            ->orderBy('platoon.order', 'asc')->get();


                            // dd($targetArr->toArray());
            //checked
            $previousDataArr = CompanyToPlatoon::select('platoon_id', 'id')
                            ->where('batch_id', $request->batch_id)
                            ->where('center_id', 1 )
                            ->where('company_id', $request->company_id)
                            ->get()->toArray();

            if (!empty($previousDataArr)) {
                $previousDataList = [];
                foreach ($previousDataArr as $previousData) {
                    $previousDataList[$previousData['platoon_id']] = $previousData['platoon_id'];
                }
            }

            //checked
            //disable platoon
            $companyArr = Company::orderBy('order', 'asc')
                            ->where('center_id', 1 )
                            ->select(DB::raw('CONCAT(name," (",code,")") as companyName'), 'id')
                            ->pluck('companyName', 'id')->toArray();

            $disablePlatoonArr = CompanyToPlatoon::where('batch_id', $request->batch_id)
                            ->where('center_id', 1 )
                            ->where('company_id', '!=', $request->company_id)
                            ->pluck('company_id', 'platoon_id')->toArray();


        //disable
        $html = view('companyToPlatoon.showPlatoon', compact('request', 'targetArr', 'previousDataList'
                        , 'disablePlatoonArr', 'companyArr'))->render();

        return response()->json(['html' => $html]);
    }

    public function savePlatoon(Request $request) {
        $platoonArr = $request->platoon_id;

        $data = [];
        if (!empty($request->batch_id) && !empty($request->company_id)) {
            if (!empty($platoonArr)) {
                foreach ($platoonArr as $key => $platoonId) {
                    $data[$key]['batch_id'] = $request->batch_id;
                    $data[$key]['center_id'] = 1 ;
                    $data[$key]['company_id'] = $request->company_id;
                    $data[$key]['platoon_id'] = $platoonId;
                    $data[$key]['updated_at'] = date('Y-m-d h:s:i');
                    $data[$key]['updated_by'] = Auth::user()->id;
                }
            }

            $deleteCompanyToPaltoon = CompanyToPlatoon::where('batch_id', $request->batch_id)
                            ->where('center_id', 1 )
                            ->where('company_id', $request->company_id)->delete();
        }

        if (CompanyToPlatoon::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET_PLATOON')), 401);
        }
    }

}
