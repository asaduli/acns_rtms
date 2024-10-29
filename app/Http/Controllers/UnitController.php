<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\Unit;
use App\Models\RecruitToUnit;
use App\Service;
use Session;
use Redirect;
use Helper;
use Response;
use App;
use App\Models\UnitBranch;
use View;
use PDF;
use Auth;
use Input;
use Common;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Lang;

class UnitController extends Controller
{

    private $controller = 'Unit';

    public function __construct()
    {
    }

    public function index(Request $request)
    {

        $nameArr = Unit::select('name')->orderBy('order', 'asc')->get();

        //passing param for custom function
        $qpArr = $request->all();

        $targetArr = Unit::with('unitBranch')->orderBy('unit.order', 'asc');

        //begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('unit.name', 'LIKE', '%' . $searchText . '%');
            });
        }

        //end filtering
        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));




        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/unit?page=' . $page);
        }
        return view('unit.index')->with(compact('targetArr', 'qpArr', 'nameArr'));
    }

    public function create(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();
        $branchList = UnitBranch::active()->pluck('name','id')->prepend(__('label.SELECT_BRANCH_OPT'),0);

        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);

        return view('unit.create')->with(compact('qpArr', 'orderList', 'lastOrderNumber','branchList'));
    }

    public function store(Request $request)
    {
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? $qpArr['page'] : '';
        //end back same page after update
        $messages = [];
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:unit',
            'unit_branch_id' => 'required|not_in:0',
            'order' => 'required|not_in:0'
        ], $messages);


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
        ;
        $branchList = UnitBranch::active()->pluck('name','id')->prepend(__('label.SELECT_BRANCH_OPT'),0)->toArray();

        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);

        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('unit');
        }

        //passing param for custom function
        $qpArr = $request->all();

        return view('unit.edit')->with(compact('target', 'qpArr', 'orderList','branchList'));
    }

    public function update(Request $request, $id)
    {
        $target = Unit::find($id);
        $presentOrder = $target->order;
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update

        $messages = [];
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:unit,name,' . $id,
            'unit_branch_id' => 'required|not_in:0',
            'order' => 'required|not_in:0'
        ], $messages);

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

    public function destroy(Request $request, $id)
    {
        $target = Unit::find($id);

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }
        //Check Dependency before deletion
        $dependencyArr = ['RecruitToUnit' => 'unit_id'];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('unit' . $pageNumber);
            }
        }

        if ($target->delete()) {
            Helper::deleteOrder($this->controller, $target->order);
            Session::flash('error', __('label.UNIT_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.UNIT_COULD_NOT_BE_DELETED'));
        }
        return redirect('unit' . $pageNumber);
    }

    public function filter(Request $request)
    {
        $url = 'fil_search=' . urlencode($request->fil_search);
        return Redirect::to('unit?' . $url);
    }
}
