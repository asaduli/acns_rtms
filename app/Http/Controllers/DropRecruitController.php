<?php

namespace App\Http\Controllers;

use App\Models\ArmsService;
use App\Models\Company;
use App\Models\DropStatus; //model class
use App\Models\Recruit; //model class
use App\Models\RecruitBatch; //model class
use App\Models\DropCategory; //model class
use Auth; //model class
use Helper;
use Illuminate\Http\Request; //model class
use Redirect;
use Response;
use Session;
use Validator;

class DropRecruitController extends Controller {

    public function __construct() {
//
    }

    public function index(Request $request) {

        $nameArr = Recruit::select('full_name')->where('status', '1')->orderBy('id', 'asc')->get();

        //passing param for custom function

        $qpArr = $request->all();

        $batchList = array('0' => __('label.SELECT_BATCH_OPT')) + RecruitBatch::orderBy('id', 'asc')
                        ->where('status', '1')
                        ->pluck('name', 'id')->toArray();
        $armsServiceList = array('0' => __('label.SELECT_ARMS_AND_SVC')) + ArmsService::orderBy('order', 'asc')
                        ->where('status', '1')
                        ->pluck('code', 'id')->toArray();
      $companyList =  array('0' => __('label.SELECT_COMPANY_OPT')) + Company::where('company.center_id', '1') ->pluck('company.name', 'company.id')->toArray();                           
        $chestNo = '';   
        if (!empty($request->chest_no)) {
            $chestNo = explode(',', $request->chest_no);
        }
        $recruitNo = '';
        if (!empty($request->temp_no)) {
            $recruitNo = explode(',', $request->temp_no);
        }            

        $targetArr = Recruit::join('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id')
                            ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                            ->leftJoin('recruit_to_platoon',function($join){
                                $join->on('recruit_to_platoon.recruit_id','recruit.id')
                                ->join('platoon','platoon.id','recruit_to_platoon.platoon_id');
                            })
                            ->leftJoin('company_to_platoon', function ($join) {
                                $join->on('company_to_platoon.platoon_id', 'recruit_to_platoon.platoon_id')
                                ->join('company','company.id','company_to_platoon.company_id');
                                
                            })
                            ->distinct('recruit_to_platoon.recruit_id')
                            ->select('arms_service.code as arms_service_code', 'recruit_batch.name as batch_name','recruit.*','company.name AS company','platoon.name As platoon')
                            ->orderBy('recruit.army_no', 'asc');

   

   
                            //begin filtering
    $searchText = $request->fil_search;

    if (!empty($searchText)) {
        $targetArr->where(function ($query) use ($searchText) {
            $query->where('recruit.full_name', 'LIKE', '%' . $searchText . '%');
        });
    }

    if (!empty($recruitNo)) {
        $targetArr = $targetArr->whereIn('recruit.recruit_no', $recruitNo);
    }
      if (!empty($chestNo)) {
        $targetArr = $targetArr->whereIn('recruit.army_no', $chestNo);
    }
    if (!empty($request->fil_batch_id)) {
        $targetArr = $targetArr->where('recruit.batch_id', '=', $request->fil_batch_id);
    }

    // if (!empty($request->fil_arms_svc_id)) {
    //     $targetArr = $targetArr->where('recruit.arms_svc_id', '=', $request->fil_arms_svc_id);
    // }
    if (!empty($request->company_id)) {
        $targetArr = $targetArr->where('company.id', $request->company_id);
    }

    // if (!empty($request->fil_recruit_trade)) {
    //     $targetArr = $targetArr->where('recruit.recruit_trade', '=', $request->fil_recruit_trade);
    // }

    //end filtering


       
    $targetArr = $targetArr->paginate(Session::get('paginatorCount'));




        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/dropRecruit?page=' . $page);
        }

        return view('dropRecruit.index')->with(compact('qpArr', 'targetArr', 'batchList'
                                , 'armsServiceList','companyList', 'nameArr'));
    }

    public function getDropRecruit(Request $request) {
        $qpArr = $request->all();

        $target = Recruit::where('recruit.id', $request->recruit_id)
                        ->join('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id')
                        ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                        ->join('center', 'center.id', '=', 'recruit.center_id')
                        ->select('arms_service.code as arms_service_code', 'recruit_batch.name as batch_name', 'center.name as center_name','recruit.*')->first();

        $dropStatus = DropStatus::orderBy('id', 'asc')->pluck('name', 'id')->toArray();

        $dropCategoryArr = DropCategory::with('subCategory')->select('name', 'id')->where('parent_id', '0')->get();

        $groupListArr = array();

        $dropCatListArr = [];
        foreach ($dropCategoryArr as $dropCatArr) {
            foreach ($dropCatArr->subCategory as $dropCat) {
                $dropCatListArr[$dropCatArr->name][$dropCat->id] = $dropCat->name;
            }
        }

        $categoryList = array('0' => __('label.SELECT_CATEGORY_OPT')) + $dropCatListArr;
        $view = view('dropRecruit.dropRecruit', compact('qpArr', 'target', 'dropStatus', 'categoryList'))->render();
        return response()->json(['html' => $view]);
    }

    public function create(Request $request) {
        //passing param for custom function
        $qpArr = $request->all();
        $batchList = array('0' => __('label.SELECT_BATCH_OPT')) + RecruitBatch::orderBy('id', 'asc')
                        ->where('status', '1')
                        ->pluck('name', 'id')->toArray();
        $armsServiceList = array('0' => __('label.SELECT_ARMS_AND_SVC')) + ArmsService::orderBy('order', 'asc')
                        ->where('status', '1')
                        ->pluck('code', 'id')->toArray();

        $religionList = array('0' => __('label.SELECT_RELIGION_OPT')
            , '1' => __('label.ISLAM')
            , '2' => __('label.HINDUISM')
            , '3' => __('label.BUDDHISM')
            , '4' => __('label.CHRISTIANITY')
            , '5' => __('label.OTHERS'));

        return view('dropRecruit.create')->with(compact('qpArr', 'batchList', 'armsServiceList', 'religionList'));
    }

    public function savevDropRecruit(Request $request) {
        // echo '<pre>';
        // print_r($request->all());
        // exit;
        $messages = [
            'drop_sts_id.not_in' => 'Drop Status field is required.',
        ];
        $rules = [
            'drop_date' => 'required',
            'drop_remarks' => 'required',
            'drop_sts_id' => 'required|not_in:0',
            'drop_category_id' => 'required|not_in:0',
        ];
        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
        } else {
            $update = Recruit::where('id', $request->recruit_id)->update(['drop_sts_id' => $request->drop_sts_id, 'drop_date' => $request->drop_date
                , 'drop_status' => '1', 'drop_remarks' => $request->drop_remarks, 'drop_category_id' => $request->drop_category_id]);
            if ($update) {
                return json_encode(['response' => true]);
            }
        }
    }

    public function filter(Request $request) {
        $recruitNo = Helper::arrayToStringUseComma($request->recruit_no);
        $chestNo = Helper::arrayToStringUseComma($request->chest_no);
        $url ='fil_search=' . $request->fil_search . '&fil_batch_id=' . $request->fil_batch_id. '&temp_no=' . $recruitNo.'&chest_no='.$chestNo . '&company_id=' .$request->company_id ;
        return Redirect::to('dropRecruit?' . $url);
    }

}
