<?php

namespace App\Http\Controllers;

use App\Models\ArmsService;
use App\Models\Batch;
use App\Models\Battery;
use App\Models\DropCategory;
use App\Models\DropStatus;
use App\Models\Recruit;
use App\Models\RecruitToPunishment;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class RecruitPunishmentController extends Controller
{



    // private $model = 'Punishment';

    public function index(Request $request){
        // $nameArr = ParadeStateParameter::select('name')->orderBy('order', 'asc')->get();

        $qpArr = $request->all();

        $activeBatch = Batch::active()->first();
        $targetArr = Recruit::join('recruit_to_punishment', function($join) use($activeBatch){
                            $join->on('recruit_to_punishment.recruit_id', 'recruit.id')
                                ->where('recruit.batch_id', $activeBatch->id);
                        })
                        ->join('punishments', 'punishments.id', 'recruit_to_punishment.punishment_id')
                        ->select('punishments.name as punishment', 'recruit_to_punishment.*',
                                'recruit.photo', 'recruit.army_no', 'recruit.recruit_no', 'recruit.full_name')
                        ->orderByDesc('recruit_to_punishment.date')
                        ->orderBy('recruit.full_name')
                        ->paginate(Session::get('paginatorCount'));

        // return $targetArr;

        $modifiedTargetArr = $targetArr->getCollection()
                        ->groupBy(['date'])
                        ->transform(function($value, $index){
                            $value->transform(function($value1, $index) use($value){
                                if($index == 0){
                                    $value1->dateRowSpan = $value->count();
                                }
                                return $value1;
                            });

                            // return dd($value);
                            return $value->groupBy('punishment_id')
                                        ->transform(function($valueX, $index){
                                            return $valueX->transform(function($valueB, $index) use($valueX){
                                                        if($index == 0){
                                                            $valueB->punishmentRowSpan = $valueX->count();
                                                        }
                                                        return $valueB;
                                                    });
                                            // return $valueX;
                                        });
                        })
                        ->flatten(2);
        // dd($modifiedTargetArr->toArray());

        $targetArr->setCollection($modifiedTargetArr);

        // return $targetArr;

        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = $qpArr['page'] - 1;
            return redirect("punishments/?page=$page");
        }

        return view('recruitPunishment.index')->with(compact('targetArr','qpArr'));
    }

    // public function create(Request $request){
    //     $qpArr = $request->all();
    //     $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->model, 1);
    //     $lastOrderNumber = Helper::getLastOrder($this->model, 1);
    //     return view('punishment.create')->with(compact('qpArr', 'orderList', 'lastOrderNumber'));
    // }

    // public function store(Request $request){

    //     $qpArr = $request->all();
    //     $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';

    //     $validator = Validator::make($request->all(), [
    //         'name' => 'required',
    //         'order' => 'required|not_in:0'
    //     ]);

    //     if ($validator->fails()) {
    //         return redirect("punishments/create$pageNumber")->withInput()->withErrors($validator);
    //     }

    //     $target = new Punishment();
    //     $target->name = $request->name;
    //     $target->order = 0;
    //     $target->status = $request->status;

    //     if ($target->save()) {
    //         Helper::insertOrder($this->model, $request->order, $target->id);
    //         Session::flash('success', __('label.PUNISHMENT_ADDED_SUCCESSFULLY'));
    //         return redirect('punishments');
    //     } else {
    //         Session::flash('error', __('label.PUNISHMENT_COULD_NOT_BE_ADDED'));
    //         return redirect("punishments/create$pageNumber");
    //     }
    // }

    // public function edit(Request $request, $id){

    //     $qpArr = $request->all();
    //     $target = Punishment::find($id);
    //     $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->model, 2);

    //     if (is_null($target)) {
    //         Session::flash('error', trans('label.INVALID_DATA_ID'));
    //         return redirect('punishments');
    //     }

    //     return view('punishment.edit')->with(compact('target', 'qpArr', 'orderList'));
    // }

    // public function update(Request $request, $id){

    //     $qpArr = $request->all();
    //     $target = Punishment::find($id);
    //     $presentOrder = $target->order;
    //     $pageNumber = $qpArr['filter'];

    //     $validator = Validator::make($request->all(), [
    //         'name' => 'required',
    //         'order' => 'required|not_in:0'
    //     ]);

    //     if ($validator->fails()) {
    //         return redirect("punishments/$id/edit$pageNumber")
    //                         ->withInput()
    //                         ->withErrors($validator);
    //     }

    //     $target->name = $request->name;
    //     $target->order = $request->order;
    //     $target->status = $request->status;

    //     if ($target->save()) {
    //         if ($request->order != $presentOrder) Helper::updateOrder($this->model, $request->order, $target->id, $presentOrder);

    //         Session::flash('success', trans('label.PUNISHMENT_UPDATED_SUCCESSFULLY'));
    //         return redirect("punishments$pageNumber");
    //     } else {
    //         Session::flash('error', trans('label.PUNISHMENT_COULD_NOT_BE_UPDATED'));
    //         return redirect("punishments/$id/edit$pageNumber");
    //     }
    // }

    // public function destroy( Request $request, $id){

    //     $target = Punishment::find($id);

    //     $qpArr = $request->all();
    //     $pageNumber = !empty($qpArr['page']) ? "?page={$qpArr['page']}" : '?page=';

    //     if (is_null($target)) {
    //         Session::flash('error', __('label.INVALID_DATA_ID'));
    //     }

    //     //Check Dependency before deletion
    //     // $dependencyArr = ['User' => 'branch_id'];

    //     // foreach ($dependencyArr as $model => $key) {
    //     //     $namespacedModel = '\\App\\Models\\' . $model;
    //     //     $dependentData = $namespacedModel::where($key, $id)->first();
    //     //     if (!empty($dependentData)) {
    //     //         Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
    //     //         return redirect('branch' . $pageNumber);
    //     //     }
    //     // }

    //     if ($target->delete()) {
    //         Helper::deleteOrder($this->model, $target->order);
    //         Session::flash('error', __('label.PUNISHMENT_DELETED_SUCCESSFULLY'));
    //     } else {
    //         Session::flash('error', __('label.PUNISHMENT_COULD_NOT_BE_DELETED'));
    //     }
    //     return redirect("punishments$pageNumber");
    // }

    // public function filter(Request $request){
    //     $url = 'fil_search=' . $request->fil_search;
    //     return Redirect::to("punishments?$url");
    // }






























    // public function index(Request $request) {

    //     // $batch = Batch::active()->with(['recruits' => fn($query) => $query,
    //     //                                 'recruits.punishments'])->first();
    //                                                         // ->recruits()
    //                                                         // ->has('punishments')

    //                                                         // ->get();
    //     $activeBatch = Batch::active()->first();

    //     // $var = RecruitToPunishment::with(['recruit' => function($query) use($batch){
    //     //                                 $query->where('batch_id', $batch->id);
    //     //                             }])->get();
    //     // $var = RecruitToPunishment::with('recruit')->get();
    //     $recruitPunishments = Recruit::join('recruit_to_punishment', function($join) use($activeBatch){
    //                         $join->on('recruit_to_punishment.recruit_id', 'recruit.id')
    //                             ->where('recruit.batch_id', $activeBatch->id);
    //                     })
    //                     ->join('punishments', 'punishments.id', 'recruit_to_punishment.punishment_id')
    //                     ->select('punishments.name as punishment', 'recruit_to_punishment.*',
    //                             'recruit.photo', 'recruit.army_no', 'recruit.recruit_no', 'recruit.full_name')
    //                     ->orderByDesc('recruit_to_punishment.date')
    //                     ->orderBy('recruit.full_name')
    //                     ->paginate(Session::get('paginatorCount'));

    //     dd($recruitPunishments);

    //     //change page number after delete if no data has current page
    //     if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
    //         $page = $qpArr['page'] - 1;
    //         return redirect("punishments/?page=$page");
    //     }

    //     // dd($var->toArray());
    //     // dd($batch);
    //     // if($request->hasAny(['name', 'recruit_no'])){
    //     //     $batch->load(['recruits' => function($query){
    //     //         $query->when(request('name'), fn($query, $name) => $query->where('full_name', 'like', "%$name%"))
    //     //             ->when(request('recruit_no'), fn($query, $recruitNo) => $query->whereIn('recruit_no', str($recruitNo)->explode(',')));
    //     //     }]);
    //     // }
    //     // dd($batch);

    //     // if($batch->relationLoaded('recruits')){
    //         // dd($batch->recruits);
    //     // }
    //     // $batch = Batch::active()->first()->recruits()->join()

    //     return view('recruitPunishment.index')->with(compact('recruitPunishments', 'activeBatch'));
    // }

    // public function getDropRecruit(Request $request) {
    //     $qpArr = $request->all();

    //     $target = Recruit::where('recruit.id', $request->recruit_id)
    //                     ->join('batches', 'batches.id', '=', 'recruit.batch_id')
    //                     ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
    //                     ->join('center', 'center.id', '=', 'recruit.center_id')
    //                     ->select('arms_service.code as arms_service_code', 'batches.name as batch_name', 'center.name as center_name','recruit.*')->first();

    //     $dropStatus = DropStatus::orderBy('id', 'asc')->pluck('name', 'id')->toArray();

    //     $dropCategoryArr = DropCategory::with('subCategory')->select('name', 'id')->where('parent_id', '0')->get();

    //     $groupListArr = array();

    //     $dropCatListArr = [];
    //     foreach ($dropCategoryArr as $dropCatArr) {
    //         foreach ($dropCatArr->subCategory as $dropCat) {
    //             $dropCatListArr[$dropCatArr->name][$dropCat->id] = $dropCat->name;
    //         }
    //     }

    //     $categoryList = array('0' => __('label.SELECT_CATEGORY_OPT')) + $dropCatListArr;
    //     $view = view('dropRecruit.dropRecruit', compact('qpArr', 'target', 'dropStatus', 'categoryList'))->render();
    //     return response()->json(['html' => $view]);
    // }

    // public function getPunishmentModal(Request $request) {

    //     // dd($request->all());
    //     $recruit = Recruit::find($request->recruit_id);
    //     // dd($recruit->toArray(), RecruitToPunishment::all()->toArray());
    //     $view = view('recruitPunishment.recruitPunishment')->render();
    //     return response()->json(['html' => $view]);
    // }

    // public function savevDropRecruit(Request $request) {
    //     // echo '<pre>';
    //     // print_r($request->all());
    //     // exit;
    //     $messages = [
    //         'drop_sts_id.not_in' => 'Drop Status field is required.',
    //     ];
    //     $rules = [
    //         'drop_date' => 'required',
    //         'drop_remarks' => 'required',
    //         'drop_sts_id' => 'required|not_in:0',
    //         'drop_category_id' => 'required|not_in:0',
    //     ];
    //     $validator = Validator::make($request->all(), $rules, $messages);
    //     if ($validator->fails()) {
    //         return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
    //     } else {
    //         $update = Recruit::where('id', $request->recruit_id)->update(['drop_sts_id' => $request->drop_sts_id, 'drop_date' => $request->drop_date
    //             , 'drop_status' => '1', 'drop_remarks' => $request->drop_remarks, 'drop_category_id' => $request->drop_category_id]);
    //         if ($update) {
    //             return json_encode(['response' => true]);
    //         }
    //     }
    // }

    // public function filter(Request $request) {

    //     // dd($request->all());
    //     // $name = Helper::arrayToStringUseComma($request->name);
    //     // $recruitNo = Helper::arrayToStringUseComma($request->recruit_no);
    //     $url ="name=$request->name&recruit_no=$request->recruit_no";
    //     return Redirect::to('recruitPunishment?' . $url);
    // }
}
