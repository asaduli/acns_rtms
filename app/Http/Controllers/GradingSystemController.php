<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\GradingSystem;
use Session;
use Redirect;
use Helper;
use Illuminate\Http\Request;

class GradingSystemController extends Controller
{

    private $controller = 'GradingSystem';

    public function __construct()
    {
    }

    public function index(Request $request)
    {

        $nameArr = GradingSystem::select('grade_name')->orderBy('order', 'asc')->get();

        //passing param for custom function
        $qpArr = $request->all();

        $targetArr = GradingSystem::select(
            'grading_system.id',
            'grading_system.grade_name',
            'grading_system.marks_percentage',
            'grading_system.order',
            'grading_system.status'
        )
            ->orderBy('grading_system.order', 'asc');

        //begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('grading_system.grade_name', 'LIKE', '%' . $searchText . '%');
            });
        }

        //end filtering

        if ($request->download == 'pdf') {
            $targetArr = $targetArr->get();
        } else {
            $targetArr = $targetArr->paginate(Session::get('paginatorCount'));
        }


        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/batteryWiseTier?page=' . $page);
        } else {
            return view('batteryWiseTier.index')->with(compact('targetArr', 'qpArr', 'nameArr'));
        }
    }

    public function create(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);

        return view('batteryWiseTier.create')->with(compact('qpArr', 'orderList', 'lastOrderNumber'));
    }

    public function store(Request $request)
    {
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? $qpArr['page'] : '';
        //end back same page after update

        $validator = Validator::make($request->all(), [
            'grade_name' => 'required',
            'marks_percentage' => 'required',
            'order' => 'required|not_in:0'
        ]);


        if ($validator->fails()) {
            return redirect('batteryWiseTier/create' . $pageNumber)
                ->withInput()
                ->withErrors($validator);
        }


        $target = new GradingSystem;
        $target->grade_name = $request->grade_name;
        $target->marks_percentage = $request->marks_percentage;
        $target->order = 0;
        $target->status = $request->status;

        if ($target->save()) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success', __('label.TIER_CREATED_SUCCESSFULLY'));
            return redirect('batteryWiseTier');
        } else {
            Session::flash('error', __('label.TIER_COULD_NOT_BE_CREATED'));
            return redirect('batteryWiseTier/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id)
    {
        $target = GradingSystem::find($id);
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);

        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('batteryWiseTier');
        }

        //passing param for custom function
        $qpArr = $request->all();

        return view('batteryWiseTier.edit')->with(compact('target', 'qpArr', 'orderList'));
    }

    public function update(Request $request, $id)
    {
        $target = GradingSystem::find($id);
        $presentOrder = $target->order;
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update


        $validator = Validator::make($request->all(), [
            'grade_name' => 'required',
            'marks_percentage' => 'required',
            'order' => 'required|not_in:0'
        ]);

        if ($validator->fails()) {
            return redirect('batteryWiseTier/' . $id . '/edit' . $pageNumber)
                ->withInput()
                ->withErrors($validator);
        }

        $target->grade_name = $request->grade_name;
        $target->marks_percentage = $request->marks_percentage;
        $target->order = $request->order;
        $target->status = $request->status;

        if ($target->save()) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $target->id, $presentOrder);
            }
            Session::flash('success', trans('label.TIER_UPDATED_SUCCESSFULLY'));
            return redirect('/batteryWiseTier' . $pageNumber);
        } else {
            Session::flash('error', trans('label.TIER_COULD_NOT_BE_UPDATED'));
            return redirect('batteryWiseTier/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id)
    {
        $target = GradingSystem::find($id);

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }

        //Check Dependency before deletion
        $dependencyArr = [

        ];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('batteryWiseTier' . $pageNumber);
            }
        }

        if ($target->delete()) {
            Helper::deleteOrder($this->controller, $target->order);
            Session::flash('error', __('label.TIER_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.TIER_COULD_NOT_BE_DELETED'));
        }
        return redirect('batteryWiseTier' . $pageNumber);
    }

    public function filter(Request $request)
    {
        $url = 'fil_search=' . urlencode($request->fil_search);
        return Redirect::to('batteryWiseTier?' . $url);
    }
}
