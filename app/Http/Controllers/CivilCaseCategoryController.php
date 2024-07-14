<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\CivilCaseCategory;
use Redirect;
use Session;
use Helper;
use Illuminate\Http\Request;

class CivilCaseCategoryController extends Controller {

    private $controller = 'CivilCaseCategory';

    public function index(Request $request) {

        $nameArr = CivilCaseCategory::select('name')->orderBy('order', 'asc')->get();

        //passing param for custom function
        $qpArr = $request->all();

        $targetArr = CivilCaseCategory::select('rec_civil_case_category.id', 'rec_civil_case_category.name', 'rec_civil_case_category.order', 'rec_civil_case_category.status')->orderBy('order', 'asc');

        //begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('rec_civil_case_category.name', 'LIKE', '%' . $searchText . '%');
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
            return redirect('/civilCaseCategory?page=' . $page);
        }


        return view('civilCaseCategory.index')->with(compact('targetArr', 'qpArr', 'nameArr'));
    }

    public function create(Request $request) { //passing param for custom function
        $qpArr = $request->all();
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);
        return view('civilCaseCategory.create')->with(compact('qpArr', 'orderList', 'lastOrderNumber'));
    }

    public function store(Request $request) {
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
        //end back same page after update

        $validator = Validator::make($request->all(), [
                    'name' => 'required|unique:rec_civil_case_category',
        ]);

        if ($validator->fails()) {
            return redirect('civilCaseCategory/create' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }

        $target = new CivilCaseCategory;
        $target->name = $request->name;
        $target->order = 0;
        $target->status = $request->status;

        if ($target->save()) {
            Helper :: insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success', __('label.CIVIL_CASE_CATEGORY_CREATED_SUCCESSFULLY'));
            return redirect('civilCaseCategory');
        } else {
            Session::flash('error', __('label.CIVIL_CASE_CATEGORY_COULD_NOT_BE_CREATED'));
            return redirect('civilCaseCategory/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id) {
        $target = CivilCaseCategory::find($id);
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('civilCaseCategory');
        }

        //passing param for custom function
        $qpArr = $request->all();
        return view('civilCaseCategory.edit')->with(compact('target', 'qpArr', 'orderList'));
    }

    public function update(Request $request, $id) {
        $target = CivilCaseCategory::find($id);
        $presentOrder = $target->order;
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update

        $validator = Validator::make($request->all(), [
                    'name' => 'required|unique:rec_civil_case_category,name,' . $id,
        ]);

        if ($validator->fails()) {
            return redirect('civilCaseCategory/' . $id . '/edit' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }

        $target->name = $request->name;
        $target->order = $request->order;
        $target->status = $request->status;

        if ($target->save()) {
            if ($request->order != $presentOrder) {
                Helper :: updateOrder($this->controller, $request->order, $target->id, $presentOrder);
            }
            Session::flash('success', __('label.CIVIL_CASE_CATEGORY_UPDATED_SUCCESSFULLY'));
            return redirect('civilCaseCategory' . $pageNumber);
        } else {
            Session::flash('error', __('label.CIVIL_CASE_CATEGORY_COULD_NOT_BE_UPDATED'));
            return redirect('civilCaseCategory/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id) {
        $target = CivilCaseCategory::find($id);

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }
        // $dependencyArr = ['SpecialCivilCaseCategory' => 'civilCaseCategory_id'];
        $dependencyArr=[];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('civilCaseCategory' . $pageNumber);
            }
        }

        if ($target->delete()) {
            Helper :: deleteOrder($this->controller, $target->order);
            Session::flash('error', __('label.CIVIL_CASE_CATEGORY_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.CIVIL_CASE_CATEGORY_COULD_NOT_BE_DELETED'));
        }
        return redirect('civilCaseCategory' . $pageNumber);
    }

    public function filter(Request $request) {
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to('civilCaseCategory?' . $url);
    }

}
