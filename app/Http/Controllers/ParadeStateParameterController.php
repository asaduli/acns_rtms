<?php

namespace App\Http\Controllers;

use App\Models\ParadeStateParameter;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class ParadeStateParameterController extends Controller
{

    private $model='ParadeStateParameter';

    public function index(Request $request){
        // $nameArr = ParadeStateParameter::select('name')->orderBy('order', 'asc')->get();

        $qpArr = $request->all();
        $targetArr = ParadeStateParameter::when($request->fil_search, fn($query, $search) => $query->where('name', 'LIKE', '%' . $search . '%'))
                                ->orderBy('order', 'asc')
                                ->paginate(Session::get('paginatorCount'));

        $nameArr = $targetArr->getCollection()->pluck('name');

        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = $qpArr['page'] - 1;
            return redirect("paradeState/?page=$page");
        }

        return view('paradeStateParameter.index')->with(compact('targetArr','qpArr','nameArr'));
    }

    public function create(Request $request){
        $qpArr = $request->all();
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->model, 1);
        $lastOrderNumber = Helper::getLastOrder($this->model, 1);
        return view('paradeStateParameter.create')->with(compact('qpArr', 'orderList', 'lastOrderNumber'));
    }

    public function store(Request $request){

        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'code' => 'required',
            'type' => 'required|in:1,2',
            'order' => 'required|not_in:0'
        ]);

        if ($validator->fails()) {
            return redirect("paradeState/create$pageNumber")->withInput()->withErrors($validator);
        }

        $target = new ParadeStateParameter;
        $target->name = $request->name;
        $target->code = $request->code;
        $target->type = $request->type;
        $target->order = 0;
        $target->status = $request->status;

        if ($target->save()) {
            Helper::insertOrder($this->model, $request->order, $target->id);
            Session::flash('success', __('label.PARAMETER_CREATED_SUCCESSFULLY'));
            return redirect('paradeState');
        } else {
            Session::flash('error', __('label.PARAMETER_COULD_NOT_BE_CREATED'));
            return redirect("paradeState/create$pageNumber");
        }
    }

    public function edit(Request $request, $id){

        $qpArr = $request->all();
        $target = ParadeStateParameter::find($id);
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->model, 2);

        if (is_null($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('paradeState');
        }

        return view('paradeStateParameter.edit')->with(compact('target', 'qpArr', 'orderList'));
    }

    public function update(Request $request, $id){

        $qpArr = $request->all();
        $target = ParadeStateParameter::find($id);
        $presentOrder = $target->order;
        $pageNumber = $qpArr['filter'];

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'code' => 'required',
            'type' => 'required|in:1,2',
            'order' => 'required|not_in:0'
        ]);

        if ($validator->fails()) {
            return redirect("paradeState/$id/edit$pageNumber")
                            ->withInput()
                            ->withErrors($validator);
        }

        $target->name = $request->name;
        $target->code = $request->code;
        $target->type = $request->type;
        $target->order = $request->order;
        $target->status = $request->status;

        if ($target->save()) {
            if ($request->order != $presentOrder) Helper::updateOrder($this->model, $request->order, $target->id, $presentOrder);

            Session::flash('success', trans('label.PARAMETER_UPDATED_SUCCESSFULLY'));
            return redirect("paradeState$pageNumber");
        } else {
            Session::flash('error', trans('label.PARAMETER_COULD_NOT_BE_UPDATED'));
            return redirect("paradeState/$id/edit$pageNumber");
        }
    }

    /* functional but commented as keys are used in elsewhere */
    // public function destroy( Request $request, $id){

    //     $target = ParadeStateParameter::find($id);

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
    //         Session::flash('error', __('label.PARAMETER_DELETED_SUCCESSFULLY'));
    //     } else {
    //         Session::flash('error', __('label.PARAMETER_COULD_NOT_BE_DELETED'));
    //     }
    //     return redirect("paradeState$pageNumber");
    // }

    public function filter(Request $request){
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to("paradeState?$url");
    }
}
