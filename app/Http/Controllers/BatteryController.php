<?php

namespace App\Http\Controllers;

use App\Models\Battery;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class BatteryController extends Controller
{

    private $controller = 'Battery';

    public function index(Request $request)
    {

        $nameArr = Battery::select('code')->orderBy('order', 'asc')->get();

        //passing param for custom function
        $qpArr = $request->all();

        $targetArr = Battery::select(
            'battery.id',
            'battery.name as battery_name',
            'battery.code',
            'battery.order',
            'battery.status'
        )
            // ->where('center_id', Auth::user()->center_id)
            ->orderBy('battery.order', 'asc');

        //begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('battery.name', 'LIKE', '%' . $searchText . '%')
                    ->orWhere('battery.code', 'LIKE', '%' . $searchText . '%');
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
            return redirect('/battery?page=' . $page);
        }


        return view('battery.index')->with(compact('targetArr', 'qpArr', 'nameArr'));
    }

    public function create(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();

        $centerId = Auth::user()->center_id;
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1, $centerId, 'center_id');
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1, $centerId, 'center_id');

        return view('battery.create')->with(compact('qpArr', 'orderList', 'lastOrderNumber'));
    }

    public function store(Request $request)
    {
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
        //end back same page after update

        $centerId = Auth::user()->center_id;
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:battery,name,NULL,id,center_id,' . $centerId,
            'code' => 'required|unique:battery,code,NULL,id,center_id,' . $centerId,
            'order' => 'required|not_in:0'
        ]);


        if ($validator->fails()) {
            return redirect('battery/create' . $pageNumber)
                ->withInput()
                ->withErrors($validator);
        }


        $target = new Battery;
        $target->name = $request->name;
        $target->center_id = Auth::user()->center_id;
        $target->code = $request->code;
        $target->order = 0;
        $target->status = $request->status;

        if ($target->save()) {
            Helper::insertOrder($this->controller, $request->order, $target->id, $target->center_id, 'center_id');
            Session::flash('success', __('label.BATTERY_CREATED_SUCCESSFULLY'));
            return redirect('battery');
        } else {
            Session::flash('error', __('label.BATTERY_COULD_NOT_BE_CREATED'));
            return redirect('battery/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id)
    {
        $target = Battery::find($id);

        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, $request->operation, $target->center_id, 'center_id');

        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('battery');
        }

        //passing param for custom function
        $qpArr = $request->all();
        return view('battery.edit')->with(compact('target', 'qpArr', 'orderList'));
    }

    public function update(Request $request, $id)
    {
        $target = Battery::find($id);
        $presentOrder = $target->order;
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update
        $centerId = Auth::user()->center_id;
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:battery,name,' . $id . ',id,center_id,' . $centerId,
            'code' => 'required|unique:battery,code,' . $id . ',id,center_id,' . $centerId,
            'order' => 'required|not_in:0'
        ]);

        if ($validator->fails()) {
            return redirect('battery/' . $id . '/edit' . $pageNumber)
                ->withInput()
                ->withErrors($validator);
        }

        $target->name = $request->name;
        $target->center_id = Auth::user()->center_id;
        $target->code = $request->code;
        $target->order = $request->order;
        $target->status = $request->status;

        if ($target->save()) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $target->id, $presentOrder, $target->center_id, 'center_id');
            }
            Session::flash('success', trans('label.BATTERY_UPDATED_SUCCESSFULLY'));
            return redirect('/battery' . $pageNumber);
        } else {
            Session::flash('error', trans('label.BATTERY_CUOLD_NOT_BE_UPDATED'));
            return redirect('battery/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id)
    {
        $target = Battery::find($id);


        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }
        //Check Dependency before deletion
        $dependencyArr = ['BatteryToSquad' => 'battery_id'];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;

            $dependentData = $namespacedModel::where($key, $id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('battery' . $pageNumber);
            }
        }

        if ($target->delete()) {
            Helper::deleteOrder($this->controller, $target->order, $target->center_id, 'center_id');
            Session::flash('error', __('label.BATTERY_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.BATTERY_COULD_NOT_BE_DELETED'));
        }
        return redirect('battery' . $pageNumber);
    }

    public function filter(Request $request)
    {
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to('battery?' . $url);
    }
}
