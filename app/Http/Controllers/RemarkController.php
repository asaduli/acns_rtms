<?php

namespace App\Http\Controllers;

use App\Models\Remark;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class RemarkController extends Controller
{
      private $model = 'Remark';


    public function index( Request $request)
    {
        //
        $qpArr = $request->all();

         $targetArr = Remark::when($request->fil_search, fn($query, $search) => $query->where('name', 'LIKE', '%' . $search . '%'))
                                ->orderBy('order', 'asc')
                                ->paginate(Session::get('paginatorCount'));
         $nameArr = $targetArr->getCollection()->pluck('name'); 
         
        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = $qpArr['page'] - 1;
            return redirect("dropCategory?page=$page");
        }

          return view('remark.index')->with(compact('targetArr','qpArr','nameArr'));
    }

    public function create(Request $request)
    {
        //
        $qpArr = $request->all();
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->model, 1);
        $lastOrderNumber = Helper::getLastOrder($this->model, 1);
        return view('remark.create')->with(compact('qpArr', 'orderList', 'lastOrderNumber'));
    }


    public function store(Request $request)
    {
        //

         $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'order' => 'required|not_in:0'
        ]);

        if ($validator->fails()) {
            return redirect("dropCategory/create$pageNumber")->withInput()->withErrors($validator);
        }

        $target = new Remark();
        $target->name = $request->name;
        $target->order = 0;
        $target->status = $request->status;

        if ($target->save()) {
            Helper::insertOrder($this->model, $request->order, $target->id);
            Session::flash('success', __('label.REMARK_CREATED_SUCCESSFULLY'));
            return redirect('remark');
        } else {
            Session::flash('error', __('label.REMARK_COULD_NOT_BE_CREATED'));
            return redirect("remark/create$pageNumber");
        }
    }


    public function show(Remark $remark)
    {
        //
    }


    public function edit(Request $request,$id)
    {
        //
         $qpArr = $request->all();
        $target = Remark::find($id);
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->model, 2);

        if (is_null($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('dropCategory');
        }

        return view('remark.edit')->with(compact('target', 'qpArr', 'orderList'));
    }

    public function update(Request $request,$id)
    {
        //

        $qpArr = $request->all();
        $target = Remark::find($id);
        $presentOrder = $target->order;
        $pageNumber = $qpArr['filter'];

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'order' => 'required|not_in:0'
        ]);

        if ($validator->fails()) {
            return redirect("remark/$id/edit$pageNumber")
                            ->withInput()
                            ->withErrors($validator);
        }

        $target->name = $request->name;
        $target->order = $request->order;
        $target->status = $request->status;

        if ($target->save()) {
            if ($request->order != $presentOrder) Helper::updateOrder($this->model, $request->order, $target->id, $presentOrder);

            Session::flash('success', __('label.REMARK_UPDATED_SUCCESSFULLY'));
            return redirect("remark$pageNumber");
        } else {
            Session::flash('error', __('label.REMARK_COULD_NOT_BE_UPDATED'));
            return redirect("remark/$id/edit$pageNumber");
        }
    }

 
    public function destroy(Remark $remark)
    {
        //
    }

      public function filter(Request $request){
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to("remark?$url");
    }
}
