<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\UnitBranch;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class UnitController extends Controller
{

    private $controller = 'Unit';

    public function index(Request $request)
    {

        $nameArr = Unit::select('name')->orderBy('order', 'asc')->get();

        $qpArr = $request->all();
        $targetArr = Unit::with('unitBranch')->orderBy('units.order', 'asc');

        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('unit.name', 'LIKE', '%' . $searchText . '%');
            });
        }

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));


        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/unit?page=' . $page);
        }
        return view('unit.index')->with(compact('targetArr', 'qpArr', 'nameArr'));
    }

    public function create(Request $request)
    {
        $qpArr = $request->all();
        $branchList = UnitBranch::active()->pluck('name','id')->prepend(__('label.SELECT_BRANCH_OPT'),0);

        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);

        return view('unit.create')->with(compact('qpArr', 'orderList', 'lastOrderNumber','branchList'));
    }

    public function store(Request $request)
    {
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? $qpArr['page'] : '';
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:units',
            'unit_branch_id' => 'required|not_in:0',
            'order' => 'required|not_in:0'
        ]);

        if ($validator->fails()) {
            return redirect('unit/create' . $pageNumber)
                ->withInput()
                ->withErrors($validator);
        }

        $target = new Unit;
        $target->name = $request->name;
        $target->unit_branch_id= $request->unit_branch_id;
        $target->order = 0;
        $target->status = $request->status;

        if ($target->save()) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success', __('label.UNIT_CREATED_SUCCESSFULLY'));
            return redirect('unit');
        } else {
            Session::flash('error', __('label.UNIT_COULD_NOT_BE_CREATED'));
            return redirect('unit/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id)
    {
        $target = Unit::find($id);
        $branchList = UnitBranch::active()->pluck('name','id')->prepend(__('label.SELECT_BRANCH_OPT'),0)->toArray();

        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);

        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('unit');
        }
        $qpArr = $request->all();
        return view('unit.edit')->with(compact('target', 'qpArr', 'orderList','branchList'));
    }

    public function update(Request $request, $id)
    {
        $target = Unit::find($id);
        $presentOrder = $target->order;
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];

        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:units,name,' . $id,
            'unit_branch_id' => 'required|not_in:0',
            'order' => 'required|not_in:0'
        ]);

        if ($validator->fails()) {
            return redirect('unit/' . $id . '/edit' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }

        $target->name = $request->name;
        $target->unit_branch_id = $request->unit_branch_id;
        $target->order = $request->order;
        $target->status = $request->status;

        if ($target->save()) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $target->id, $presentOrder);
            }
            Session::flash('success', trans('label.UNIT_UPDATED_SUCCESSFULLY'));
            return redirect('/unit' . $pageNumber);
        } else {
            Session::flash('error', trans('label.UNIT_COULD_NOT_BE_UPDATED'));
            return redirect('unit/' . $id . '/edit' . $pageNumber);
        }
    }

    /* functional but commented as keys are used in elsewhere */
    // public function destroy(Request $request, $id)
    // {
    //     $target = Unit::find($id);
    //     $qpArr = $request->all();
    //     $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
    //     if (empty($target)) {
    //         Session::flash('error', __('label.INVALID_DATA_ID'));
    //     }
    //     $dependencyArr = ['RecruitToUnit' => 'unit_id'];
    //     foreach ($dependencyArr as $model => $key) {
    //         $namespacedModel = '\\App\\Models\\' . $model;
    //         $dependentData = $namespacedModel::where($key, $id)->first();
    //         if (!empty($dependentData)) {
    //             Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
    //             return redirect('unit' . $pageNumber);
    //         }
    //     }

    //     if ($target->delete()) {
    //         Helper::deleteOrder($this->controller, $target->order);
    //         Session::flash('error', __('label.UNIT_DELETED_SUCCESSFULLY'));
    //     } else {
    //         Session::flash('error', __('label.UNIT_COULD_NOT_BE_DELETED'));
    //     }
    //     return redirect('unit' . $pageNumber);
    // }

    public function filter(Request $request)
    {
        $url = 'fil_search=' . urlencode($request->fil_search);
        return Redirect::to('unit?' . $url);
    }
}
