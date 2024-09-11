<?php

namespace App\Http\Controllers;

use App\Models\DropCategory;
use App\Models\Punishment;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class DropCategoryController extends Controller {

    private $model = 'DropCategory';

    public function index(Request $request){

        $qpArr = $request->all();
        $targetArr = DropCategory::when($request->fil_search, fn($query, $search) => $query->where('name', 'LIKE', '%' . $search . '%'))
                                ->orderBy('order', 'asc')
                                ->paginate(Session::get('paginatorCount'));

        $nameArr = $targetArr->getCollection()->pluck('name');

        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = $qpArr['page'] - 1;
            return redirect("dropCategory?page=$page");
        }

        return view('dropCategory.index')->with(compact('targetArr','qpArr','nameArr'));
    }

    public function create(Request $request){
        $qpArr = $request->all();
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->model, 1);
        $lastOrderNumber = Helper::getLastOrder($this->model, 1);
        return view('dropCategory.create')->with(compact('qpArr', 'orderList', 'lastOrderNumber'));
    }

    public function store(Request $request){

        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'order' => 'required|not_in:0'
        ]);

        if ($validator->fails()) {
            return redirect("dropCategory/create$pageNumber")->withInput()->withErrors($validator);
        }

        $target = new DropCategory;
        $target->name = $request->name;
        $target->order = 0;
        $target->status = $request->status;

        if ($target->save()) {
            Helper::insertOrder($this->model, $request->order, $target->id);
            Session::flash('success', __('label.DROP_CATEGORY_CREATED_SUCCESSFULLY'));
            return redirect('dropCategory');
        } else {
            Session::flash('error', __('label.DROP_CATEGORY_COULD_NOT_BE_CREATED'));
            return redirect("dropCategory/create$pageNumber");
        }
    }

    public function edit(Request $request, $id){

        $qpArr = $request->all();
        $target = DropCategory::find($id);
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->model, 2);

        if (is_null($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('dropCategory');
        }

        return view('dropCategory.edit')->with(compact('target', 'qpArr', 'orderList'));
    }

    public function update(Request $request, $id){

        $qpArr = $request->all();
        $target = DropCategory::find($id);
        $presentOrder = $target->order;
        $pageNumber = $qpArr['filter'];

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'order' => 'required|not_in:0'
        ]);

        if ($validator->fails()) {
            return redirect("dropCategory/$id/edit$pageNumber")
                            ->withInput()
                            ->withErrors($validator);
        }

        $target->name = $request->name;
        $target->order = $request->order;
        $target->status = $request->status;

        if ($target->save()) {
            if ($request->order != $presentOrder) Helper::updateOrder($this->model, $request->order, $target->id, $presentOrder);

            Session::flash('success', __('label.DROP_CATEGORY_UPDATED_SUCCESSFULLY'));
            return redirect("dropCategory$pageNumber");
        } else {
            Session::flash('error', __('label.DROP_CATEGORY_COULD_NOT_BE_UPDATED'));
            return redirect("dropCategory/$id/edit$pageNumber");
        }
    }

    public function destroy( Request $request, $id){

        $target = DropCategory::find($id);

        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? "?page={$qpArr['page']}" : '?page=';

        if (is_null($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }

        //Check Dependency before deletion
        // $dependencyArr = ['User' => 'branch_id'];

        // foreach ($dependencyArr as $model => $key) {
        //     $namespacedModel = '\\App\\Models\\' . $model;
        //     $dependentData = $namespacedModel::where($key, $id)->first();
        //     if (!empty($dependentData)) {
        //         Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
        //         return redirect('branch' . $pageNumber);
        //     }
        // }

        if ($target->delete()) {
            Helper::deleteOrder($this->model, $target->order);
            Session::flash('error', __('label.DROP_CATEGORY_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.DROP_CATEGORY_COULD_NOT_BE_DELETED'));
        }
        return redirect("dropCategory$pageNumber");
    }

    public function filter(Request $request){
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to("dropCategory?$url");
    }

}
