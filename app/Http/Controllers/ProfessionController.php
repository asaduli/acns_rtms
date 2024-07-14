<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\Profession;
use Redirect;
use Session;
use Helper;
use Illuminate\Http\Request;

class ProfessionController extends Controller {

    private $controller = 'Profession';

    public function index(Request $request) {

        $nameArr = Profession::select('name')->orderBy('order', 'asc')->get();

        //passing param for custom function
        $qpArr = $request->all();

        $targetArr = Profession::select('rec_profession.id', 'rec_profession.name', 'rec_profession.order', 'rec_profession.status')->orderBy('order', 'asc');

        //begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('rec_profession.name', 'LIKE', '%' . $searchText . '%');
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
            return redirect('/profession?page=' . $page);
        }


        return view('profession.index')->with(compact('targetArr', 'qpArr', 'nameArr'));
    }

    public function create(Request $request) { //passing param for custom function
        $qpArr = $request->all();
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);
        return view('profession.create')->with(compact('qpArr', 'orderList', 'lastOrderNumber'));
    }

    public function store(Request $request) {
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
        //end back same page after update

        $validator = Validator::make($request->all(), [
                    'name' => 'required|unique:rec_profession',
        ]);

        if ($validator->fails()) {
            return redirect('profession/create' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }

        $target = new Profession;
        $target->name = $request->name;
        $target->order = 0;
        $target->status = $request->status;

        if ($target->save()) {
            Helper :: insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success', __('label.PROFESSION_CREATED_SUCCESSFULLY'));
            return redirect('profession');
        } else {
            Session::flash('error', __('label.PROFESSION_COULD_NOT_BE_CREATED'));
            return redirect('profession/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id) {
        $target = Profession::find($id);
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('profession');
        }

        //passing param for custom function
        $qpArr = $request->all();
        return view('profession.edit')->with(compact('target', 'qpArr', 'orderList'));
    }

    public function update(Request $request, $id) {
        $target = Profession::find($id);
        $presentOrder = $target->order;
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update

        $validator = Validator::make($request->all(), [
                    'name' => 'required|unique:rec_profession,name,' . $id,
        ]);

        if ($validator->fails()) {
            return redirect('profession/' . $id . '/edit' . $pageNumber)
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
            Session::flash('success', __('label.PROFESSION_UPDATED_SUCCESSFULLY'));
            return redirect('profession' . $pageNumber);
        } else {
            Session::flash('error', __('label.PROFESSION_COULD_NOT_BE_UPDATED'));
            return redirect('profession/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id) {
        $target = Profession::find($id);

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }
        $dependencyArr = ['OverseasRelative' => 'profession_id','CloseRelativeInfo'=> 'profession_id'
            ,'Member'=> 'profession_id'];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('term' . $pageNumber);
            }
        }

        if ($target->delete()) {
            Helper :: deleteOrder($this->controller, $target->order);
            Session::flash('error', __('label.PROFESSION_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.PROFESSION_COULD_NOT_BE_DELETED'));
        }
        return redirect('profession' . $pageNumber);
    }

    public function filter(Request $request) {
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to('profession?' . $url);
    }

}
