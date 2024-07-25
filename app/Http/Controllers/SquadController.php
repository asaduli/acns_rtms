<?php

namespace App\Http\Controllers;

use App\Models\Squad;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class SquadController extends Controller {

    private $controller = 'Squad';

    public function index(Request $request) {

        $nameArr = Squad::select('code')
                            ->where('center_id', Auth::user()->center_id)
                            ->orderBy('order', 'asc')
                            ->get();

        //passing param for custom function
        $qpArr = $request->all();

        $targetArr = Squad::select('squad.id', 'squad.name as squad_name', 'squad.code', 'squad.order', 'squad.status')
                            ->orderBy('squad.order', 'asc');

        //begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('squad.name', 'LIKE', '%' . $searchText . '%')
                        ->orWhere('squad.code', 'LIKE', '%' . $searchText . '%');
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
            return redirect('/squad?page=' . $page);
        }


        return view('squad.index')->with(compact('targetArr', 'qpArr', 'nameArr'));
    }

    public function create(Request $request) {
        //passing param for custom function
        $qpArr = $request->all();
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);

        return view('squad.create')->with(compact('qpArr', 'orderList', 'lastOrderNumber'));
    }

    public function store(Request $request) {
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
        //end back same page after update

        $validator = Validator::make($request->all(), [
                    'name' => 'required',
                    'code' => 'required',
        ]);


        if ($validator->fails()) {
            return redirect('squad/create' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }


        $target = new Squad;
        $target->name = $request->name;
        $target->center_id = Auth::user()->center_id;
        $target->code = $request->code;
        $target->order = 0;
        $target->status = $request->status;

        if ($target->save()) {
            Helper :: insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success', __('label.SQUAD_CREATED_SUCCESSFULLY'));
            return redirect('squad');
        } else {
            Session::flash('error', __('label.SQUAD_COULD_NOT_BE_CREATED'));
            return redirect('squad/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id) {
        $target = Squad::find($id);
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);

        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('squad');
        }

        //passing param for custom function
        $qpArr = $request->all();

        return view('squad.edit')->with(compact('target', 'qpArr', 'orderList'));
    }

    public function update(Request $request, $id) {
        $target = Squad::find($id);
        $presentOrder = $target->order;
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update


        $validator = Validator::make($request->all(), [
                    'name' => 'required',
                    'code' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect('squad/' . $id . '/edit' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }

        $target->center_id = Auth::user()->center_id;
        $target->name = $request->name;
        $target->code = $request->code;
        $target->order = $request->order;
        $target->status = $request->status;

        if ($target->save()) {
            if ($request->order != $presentOrder) {
                Helper :: updateOrder($this->controller, $request->order, $target->id, $presentOrder);
            }
            Session::flash('success', trans('label.SQUAD_UPDATED_SUCCESSFULLY'));
            return redirect('/squad' . $pageNumber);
        } else {
            Session::flash('error', trans('label.SQUAD_COULD_NOT_BE_UPDATED'));
            return redirect('squad/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id) {
        $target = Squad::find($id);

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }

        //Check Dependency before deletion
        $dependencyArr = ['SquadToBatch' => 'squad_id', 'SquadToBatch' => 'squad_id'
            , 'RctState' => 'squad_id','RecruitToSquad' => 'squad_id'];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('squad' . $pageNumber);
            }
        }

        if ($target->delete()) {
            Helper :: deleteOrder($this->controller, $target->order);
            Session::flash('error', __('label.SQUAD_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.SQUAD_COULD_NOT_BE_DELETED'));
        }
        return redirect('squad' . $pageNumber);
    }

    public function filter(Request $request) {
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to('squad?' . $url);
    }

}
