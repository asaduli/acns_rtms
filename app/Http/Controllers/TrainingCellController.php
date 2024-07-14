<?php

namespace App\Http\Controllers;

use App\Models\TrainingCell;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class TrainingCellController extends Controller
{
    //
     private $model='TrainingCell';
    public function index(Request $request){
        $nameArr = TrainingCell::select('name')->orderBy('order', 'asc')->get();

        //passing param for custom function
        $qpArr = $request->all();

        $targetArr = TrainingCell::select('*')->orderBy('order', 'asc');

        //begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('name', 'LIKE', '%' . $searchText . '%');
            });
        }
        //end filtering
            $targetArr = $targetArr->paginate(Session::get('paginatorCount'));


        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/trainingCell?page=' . $page);
        }
        return view('cell.index')->with(compact('targetArr','qpArr','nameArr'));
    }

    public function create(Request $request) { //passing param for custom function
        $qpArr = $request->all();
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->model, 1);
        $lastOrderNumber = Helper::getLastOrder($this->model, 1);
        return view('cell.create')->with(compact('qpArr', 'orderList', 'lastOrderNumber'));
    }

    public function store(Request $request) {

        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
        //end back same page after update

        $validator = Validator::make($request->all(), [
                    'name' => 'required',
                    'code' => 'required',
                    'order' => 'required|not_in:0'
        ]);


        if ($validator->fails()) {
            return redirect('trainingCell/create' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }


        $target = new TrainingCell;
        $target->name = $request->name;
        $target->code = $request->code;
        $target->order = 0;
        $target->status = $request->status;

        if ($target->save()) {
            Helper :: insertOrder($this->model, $request->order, $target->id);
            Session::flash('success', __('label.CELL_CREATED_SUCCESSFULLY'));
            return redirect('trainingCell');
        } else {
            Session::flash('error', __('label.CELL_COULD_NOT_BE_CREATED'));
            return redirect('trainingCell/create' . $pageNumber);
        }
    }
    public function edit(Request $request, $id) {
        $target = TrainingCell::find($id);
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->model, 2);

        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('trainingCell');
        }

        //passing param for custom function
        $qpArr = $request->all();

        return view('cell.edit')->with(compact('target', 'qpArr', 'orderList'));
    }
    public function update(Request $request, $id) {
        $target = TrainingCell::find($id);
        $presentOrder = $target->order;
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update


        $validator = Validator::make($request->all(), [
                    'name' => 'required',
                    'code' => 'required',
                    'order' => 'required|not_in:0'
        ]);

        if ($validator->fails()) {
            return redirect('trainingCell/' . $id . '/edit' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }

        $target->name = $request->name;
        $target->code = $request->code;
        $target->order = $request->order;
        $target->status = $request->status;

        if ($target->save()) {
            if ($request->order != $presentOrder) {
                Helper :: updateOrder($this->model, $request->order, $target->id, $presentOrder);
            }
            Session::flash('success', trans('label.CELL_UPDATED_SUCCESSFULLY'));
            return redirect('/trainingCell' . $pageNumber);
        } else {
            Session::flash('error', trans('label.CELL_CUOLD_NOT_BE_UPDATED'));
            return redirect('trainingCell/' . $id . '/edit' . $pageNumber);
        }
    }
    public function destroy(Request $request, $id) {
        $target = TrainingCell::find($id);

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }
        //Check Dependency before deletion
        // $dependencyArr = ['User' => 'cell_id'];

        // foreach ($dependencyArr as $model => $key) {
        //     $namespacedModel = '\\App\\Models\\' . $model;
        //     $dependentData = $namespacedModel::where($key, $id)->first();
        //     if (!empty($dependentData)) {
        //         Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
        //         return redirect('trainingCell' . $pageNumber);
        //     }
        // }

        if ($target->delete()) {
            Helper :: deleteOrder($this->model, $target->order);
            Session::flash('error', __('label.CELL_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.CELL_COULD_NOT_BE_DELETED'));
        }
        return redirect('trainingCell' . $pageNumber);
    }

    public function filter(Request $request) {
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to('trainingCell?' . $url);
    }



}
