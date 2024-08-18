<?php

namespace App\Http\Controllers;

use App\Models\Punishment;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class PunishmentController extends Controller
{

    private $model = 'Punishment';

    public function index(Request $request){
        // $nameArr = ParadeStateParameter::select('name')->orderBy('order', 'asc')->get();

        $qpArr = $request->all();
        $targetArr = Punishment::when($request->fil_search, fn($query, $search) => $query->where('name', 'LIKE', '%' . $search . '%'))
                                ->orderBy('order', 'asc')
                                ->paginate(Session::get('paginatorCount'));

        $nameArr = $targetArr->getCollection()->pluck('name');

        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = $qpArr['page'] - 1;
            return redirect("punishments/?page=$page");
        }

        return view('punishment.index')->with(compact('targetArr','qpArr','nameArr'));
    }

    public function create(Request $request){
        $qpArr = $request->all();
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->model, 1);
        $lastOrderNumber = Helper::getLastOrder($this->model, 1);
        return view('punishment.create')->with(compact('qpArr', 'orderList', 'lastOrderNumber'));
    }

    public function store(Request $request){

        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'order' => 'required|not_in:0'
        ]);

        if ($validator->fails()) {
            return redirect("punishments/create$pageNumber")->withInput()->withErrors($validator);
        }

        $target = new Punishment();
        $target->name = $request->name;
        $target->order = 0;
        $target->status = $request->status;

        if ($target->save()) {
            Helper::insertOrder($this->model, $request->order, $target->id);
            Session::flash('success', __('label.PUNISHMENT_ADDED_SUCCESSFULLY'));
            return redirect('punishments');
        } else {
            Session::flash('error', __('label.PUNISHMENT_COULD_NOT_BE_ADDED'));
            return redirect("punishments/create$pageNumber");
        }
    }

    public function edit(Request $request, $id){

        $qpArr = $request->all();
        $target = Punishment::find($id);
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->model, 2);

        if (is_null($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('punishments');
        }

        return view('punishment.edit')->with(compact('target', 'qpArr', 'orderList'));
    }

    public function update(Request $request, $id){

        $qpArr = $request->all();
        $target = Punishment::find($id);
        $presentOrder = $target->order;
        $pageNumber = $qpArr['filter'];

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'order' => 'required|not_in:0'
        ]);

        if ($validator->fails()) {
            return redirect("punishments/$id/edit$pageNumber")
                            ->withInput()
                            ->withErrors($validator);
        }

        $target->name = $request->name;
        $target->order = $request->order;
        $target->status = $request->status;

        if ($target->save()) {
            if ($request->order != $presentOrder) Helper::updateOrder($this->model, $request->order, $target->id, $presentOrder);

            Session::flash('success', trans('label.PUNISHMENT_UPDATED_SUCCESSFULLY'));
            return redirect("punishments$pageNumber");
        } else {
            Session::flash('error', trans('label.PUNISHMENT_COULD_NOT_BE_UPDATED'));
            return redirect("punishments/$id/edit$pageNumber");
        }
    }

    public function destroy( Request $request, $id){

        $target = Punishment::find($id);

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
            Session::flash('error', __('label.PUNISHMENT_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.PUNISHMENT_COULD_NOT_BE_DELETED'));
        }
        return redirect("punishments$pageNumber");
    }

    public function filter(Request $request){
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to("punishments?$url");
    }
}
