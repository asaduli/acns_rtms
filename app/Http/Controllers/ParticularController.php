<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\Particular;
use App\Models\ParticularWtDistr;
use Redirect;
use Session;
use Helper;
use Auth;
use Illuminate\Http\Request;

class ParticularController extends Controller {

    private $controller = 'Particular';

    public function index(Request $request) {

        $nameArr = Particular::select('name')->orderBy('order', 'asc')->get();

        //passing param for custom function
        $qpArr = $request->all();

        $targetArr = Particular::select('particular.id', 'particular.name', 'particular.order'
                                , 'particular.trade', 'particular.status')
                        // ->where('center_id', Auth::user()->center_id)
                        ->orderBy('order', 'asc');

        //begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('particular.name', 'LIKE', '%' . $searchText . '%');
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
            return redirect('/particular?page=' . $page);
        }


        return view('particular.index')->with(compact('targetArr', 'qpArr', 'nameArr'));
    }

    public function create(Request $request) { //passing param for custom function
        $qpArr = $request->all();
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);
        return view('particular.create')->with(compact('qpArr', 'orderList', 'lastOrderNumber'));
    }

    public function store(Request $request) {
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
        //end back same page after update

        $validator = Validator::make($request->all(), [
                    'name' => 'required',
                    'order' => 'required|not_in:0'
        ]);

        if ($validator->fails()) {
            return redirect('particular/create' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }

        $target = new Particular;
        $target->name = $request->name;
        $target->center_id = Auth::user()->center_id;
        $target->trade = !empty($request->trade) ? $request->trade : '0';
        $target->order = 0;
        $target->status = $request->status;

        if ($target->save()) {
            Helper :: insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success', __('label.PARTICULAR_CREATED_SUCCESSFULLY'));
            return redirect('particular');
        } else {
            Session::flash('error', __('label.PARTICULAR_COULD_NOT_BE_CREATED'));
            return redirect('particular/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id) {
        $target = Particular::find($id);
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('particular');
        }

        //disable particular and trade if assign event to subject
        $disableParticular = ParticularWtDistr::where('particular_id', $id)->first();
        $disabled = '';
        $title = '';
        if (!empty($disableParticular)) {
            $disabled = 'disabled';
            $title = __('label.ASSIGNED_IN_PARTICULAR_TO_EVENT');
        }

        //passing param for custom function
        $qpArr = $request->all();
        return view('particular.edit')->with(compact('target', 'qpArr', 'orderList'
                                , 'disabled', 'title'));
    }

    public function update(Request $request, $id) {
        $target = Particular::find($id);

        $presentOrder = $target->order;
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update

        $validator = Validator::make($request->all(), [
                    'name' => 'required',
                    'order' => 'required|not_in:0'
        ]);

        if ($validator->fails()) {
            return redirect('particular/' . $id . '/edit' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }
        $target->center_id = Auth::user()->center_id;
        $target->name = $request->name;
        $target->trade = !empty($request->trade) ? $request->trade : '0';
        $target->order = $request->order;
        $target->status = $request->status;

        if ($target->save()) {
            if ($request->order != $presentOrder) {
                Helper :: updateOrder($this->controller, $request->order, $target->id, $presentOrder);
            }
            Session::flash('success', __('label.PARTICULAR_UPDATED_SUCCESSFULLY'));
            return redirect('particular' . $pageNumber);
        } else {
            Session::flash('error', __('label.PARTICULAR_COULD_NOT_BE_UPDATED'));
            return redirect('particular/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id) {
        $target = Particular::find($id);

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }


        $dependencyArr=[];
        //Check Dependency before deletion
        // $dependencyArr = ['ParticularWtDistr' => 'particular_id', 'Marking' => 'particular_id'
        //     , 'ParticularMarkingLock' => 'particular_id', 'TermToParticular' => 'particular_id'];


        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('particular' . $pageNumber);
            }
        }


        if ($target->delete()) {
            Helper :: deleteOrder($this->controller, $target->order);
            Session::flash('error', __('label.PARTICULAR_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.PARTICULAR_COULD_NOT_BE_DELETED'));
        }
        return redirect('particular' . $pageNumber);
    }

    public function filter(Request $request) {
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to('particular?' . $url);
    }

}
