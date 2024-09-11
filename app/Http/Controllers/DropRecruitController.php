<?php

namespace App\Http\Controllers;

use App\Models\Recruit;
use App\Models\Batch;
use App\Models\DropCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class DropRecruitController extends Controller {



    public function index(Request $request) {

        //passing param for custom function
        $qpArr = $request->all();

        $activeBatch = Batch::active()->first();

        $targetArr = $activeBatch->recruits()
                                // ->leftJoin('recruit_to_squad',function($join){
                                //     $join->on('recruit_to_squad.recruit_id','recruit.id')
                                //     ->join('squad','squad.id','recruit_to_squad.squad_id');
                                // })
                                // ->leftJoin('battery_to_squad', function ($join) {
                                //     $join->on('battery_to_squad.squad_id', 'recruit_to_squad.squad_id')
                                //     ->join('battery','battery.id','battery_to_squad.battery_id');

                                // })
                                // ->when($request->batch_id, fn($query, $batchId) => $query->where('army_no', $batchId))
                                // ->when($request->battery_id, fn($query, $batteryId) => $query->where('battery.id', $batteryId))
                                ->when($request->name, fn($query, $name) => $query->where('full_name', 'LIKE', "%$name%"))
                                ->when($request->army_no, fn($query, $armyNo) => $query->whereIn('army_no', explode(',', $armyNo)))
                                ->when($request->recruit_no, fn($query, $recruitNo) => $query->whereIn('recruit_no', explode(',', $recruitNo)))

                                // ->distinct('recruit_to_squad.recruit_id')
                                ->select('recruit.*')
                                ->orderBy('recruit.army_no', 'asc')
                                ->paginate(Session::get('paginatorCount'));

        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/dropRecruit?page=' . $page);
        }

        return view('dropRecruit.index')->with(compact('qpArr', 'targetArr', 'activeBatch'));
    }

    public function getDropRecruit(Request $request) {
        $qpArr = $request->all();

        $target = Recruit::where('recruit.id', $request->recruit_id)
                        ->join('batches', 'batches.id', '=', 'recruit.batch_id')
                        ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                        ->join('center', 'center.id', '=', 'recruit.center_id')
                        ->select('arms_service.code as arms_service_code', 'batches.name as batch_name', 'center.name as center_name','recruit.*')->first();

        // $dropStatus = DropStatus::orderBy('id', 'asc')->pluck('name', 'id')->toArray();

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
        $batchList = array('0' => __('label.SELECT_BATCH_OPT')) + Batch::orderBy('id', 'asc')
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
        $url ="name=$request->name&recruit_no=$request->recruit_no&army_no=$request->army_no";
        return Redirect::to('dropRecruit?' . $url);
    }

}
