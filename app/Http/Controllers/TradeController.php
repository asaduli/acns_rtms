<?php

namespace App\Http\Controllers;

use App\Models\Trade;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class TradeController extends Controller
{
    private $controller = 'Trade';

    public function index(Request $request)
    {

        $nameArr = Trade::select('name')->orderBy('order', 'asc')->get();

        //passing param for custom function
        $qpArr = $request->all();

        $targetArr = Trade::select('id', 'name', 'type', 'order', 'status')->orderBy('order', 'asc');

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
            return redirect('/trades?page=' . $page);
        }

        return view('trade.index')->with(compact('targetArr', 'qpArr', 'nameArr'));
    }

    public function create(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();
        $typeArr = ['0' => __('label.SELECT_TYPE'), '1' => __('label.TRADE_1'), '2' => __('label.TRADE_2')];
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);
        return view('trade.create')->with(compact('qpArr', 'typeArr', 'orderList', 'lastOrderNumber'));
    }

    public function store(Request $request)
    {
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
        //end back same page after update

        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:\App\Models\Trade',
            'name_bn' => 'nullable',
            'type' => 'required|not_in:0',
            'order' => 'required|not_in:0'
        ]);

        if ($validator->fails()) {
            return redirect('trades/create' . $pageNumber)
                ->withInput()
                ->withErrors($validator);
        }

        $target = new Trade;
        $target->name = $request->name;
        $target->name_bn = $request->name_bn;
        $target->type = $request->type;
        $target->order = 0;
        $target->status = $request->status;

        if ($target->save()) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success', __('label.TRADE_CREATED_SUCCESSFULLY'));
            return redirect('trades');
        } else {
            Session::flash('error', __('label.TRADE_COULD_NOT_BE_CREATED'));
            return redirect('trades/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id)
    {
        $target = Trade::find($id);
        $typeArr = ['0' => __('label.SELECT_TYPE'), '1' => __('label.TRADE_1'), '2' => __('label.TRADE_2')];
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('trades');
        }

        //passing param for custom function
        $qpArr = $request->all();
        return view('trade.edit')->with(compact('target', 'typeArr', 'qpArr', 'orderList'));
    }

    public function update(Request $request, $id)
    {
        $target = Trade::find($id);
        $presentOrder = $target->order;
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update

        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:\App\Models\Trade,name,' . $id,
            'name_bn' => 'nullable',
            'type' => 'required|not_in:0',
            'order' => 'required|not_in:0'
        ]);

        if ($validator->fails()) {
            return redirect('trades/' . $id . '/edit' . $pageNumber)
                ->withInput()
                ->withErrors($validator);
        }

        $target->name = $request->name;
        $target->name_bn = $request->name_bn;
        $target->type = $request->type;
        $target->order = $request->order;
        $target->status = $request->status;

        if ($target->save()) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $target->id, $presentOrder);
            }
            Session::flash('success', __('label.TRADE_UPDATED_SUCCESSFULLY'));
            return redirect('trades' . $pageNumber);
        } else {
            Session::flash('error', __('label.TRADE_COULD_NOT_BE_UPDATED'));
            return redirect('trades/' . $id . '/edit' . $pageNumber);
        }
    }

    /* functional but commented as keys are used in elsewhere */
    // public function destroy(Request $request, $id)
    // {
    //     $target = Trade::find($id);

    //     //begin back same page after update
    //     $qpArr = $request->all();
    //     $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
    //     //end back same page after update

    //     if (empty($target)) {
    //         Session::flash('error', __('label.INVALID_DATA_ID'));
    //     }
    //     //Check Dependency before deletion
    //     $dependencyArr = ['RecruitToTrade' => 'trade_id', 'ParticularWtDistr' => 'trade_id'];

    //     foreach ($dependencyArr as $model => $key) {
    //         $namespacedModel = '\\App\\Models\\' . $model;
    //         $dependentData = $namespacedModel::where($key, $id)->first();
    //         if (!empty($dependentData)) {
    //             Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
    //             return redirect('trades' . $pageNumber);
    //         }
    //     }
    //     if ($target->delete()) {
    //         Helper::deleteOrder($this->controller, $target->order);
    //         Session::flash('error', __('label.TRADE_DELETED_SUCCESSFULLY'));
    //     } else {
    //         Session::flash('error', __('label.TRADE_COULD_NOT_BE_DELETED'));
    //     }
    //     return redirect('trades' . $pageNumber);
    // }

    public function filter(Request $request)
    {
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to('trades?' . $url);
    }
}
