<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class AppointmentController extends Controller
{

    private $controller = 'Appointment';

    public function index(Request $request)
    {

        $nameArr = Appointment::select('code')->orderBy('order', 'asc')->get();
        //passing param for custom function
        $qpArr = $request->all();

        $targetArr = Appointment::select(
            'appointment.id',
            'appointment.name as appointment_name',
            'appointment.code',
            'appointment.type',
            'appointment.order',
            'appointment.status'
        )
            ->orderBy('appointment.order', 'asc');

        $serviceList = null;
        //begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('appointment.name', 'LIKE', '%' . $searchText . '%')
                    ->orWhere('appointment.code', 'LIKE', '%' . $searchText . '%');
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
            return redirect('/appointment?page=' . $page);
        }

        if ($request->download == 'pdf') {
            // $rankCode = Rank::select('code')->where('id', Auth::user()->rank_id)->first();

            // $pdf = PDF::loadView('appointment.printAppointment', compact('targetArr', 'rankCode'))->setPaper('a4', 'portrait')
            //     ->setOptions(['defaultFont' => 'sans-serif']);
            // return $pdf->download('appointmentList.pdf');
        } else {
            return view('appointment.index')->with(compact('targetArr', 'qpArr', 'serviceList', 'nameArr'));
        }
    }

    public function create(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();
        $serviceList = [];
        $typeArr = ['0' => __('label.SELECT_TYPE'), '1' => __('label.GENERAL'), '2' => __('label.BATTALION')];
        $orderList = ['0' => __('label.SELECT_ORDER_OPT')] + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);

        return view('appointment.create')->with(compact('serviceList', 'qpArr', 'typeArr', 'orderList', 'lastOrderNumber'));
    }

    public function store(Request $request)
    {
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
        //end back same page after update


        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'type' => 'required|not_in:0',
            'code' => 'required',
            'order' => 'required|not_in:0'
        ]);

        if ($validator->fails()) {
            return redirect('appointment/create' . $pageNumber)
                ->withInput()
                ->withErrors($validator);
        }

        $target = new Appointment;
        $target->name = $request->name;
        $target->code = $request->code;
        $target->information = $request->information;
        $target->type = $request->type;
        $target->order = 0;
        $target->status = $request->status;

        if ($target->save()) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success', __('label.APPOINTMENT_CREATED_SUCCESSFULLY'));
            return redirect('appointment');
        } else {
            Session::flash('error', __('label.APPOINTMENT_COULD_NOT_BE_CREATED'));
            return redirect('appointment/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id)
    {
        $target = Appointment::find($id);
        $typeArr = ['0' => __('label.SELECT_TYPE'), '1' => __('label.GENERAL'), '2' => __('label.BATTALION')];
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);

        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('appointment');
        }

        //passing param for custom function
        $qpArr = $request->all();
        return view('appointment.edit')->with(compact('target', 'qpArr', 'typeArr', 'orderList'));
    }

    public function update(Request $request, $id)
    {
        $target = Appointment::find($id);
        $presentOrder = $target->order;
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update


        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'type' => 'required|not_in:0',
            'code' => 'required',
            'order' => 'required|not_in:0'
        ]);

        if ($validator->fails()) {
            return redirect('appointment/' . $id . '/edit' . $pageNumber)
                ->withInput()
                ->withErrors($validator);
        }

        $target->name = $request->name;
        $target->code = $request->code;
        $target->information = $request->information;
        $target->type = $request->type;
        $target->order = $request->order;
        $target->status = $request->status;

        if ($target->save()) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $target->id, $presentOrder);
            }
            Session::flash('success', __('label.APPOINTMENT_UPDATED_SUCCESSFULLY'));
            return redirect('appointment' . $pageNumber);
        } else {
            Session::flash('error', __('label.APPOINTMENT_COULD_NOT_BE_UPDATED'));
            return redirect('appointment/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id)
    {
        $target = Appointment::find($id);

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }

        //Check Dependency before deletion
        $dependencyArr = ['User' => 'appointment_id'];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('appointment' . $pageNumber);
            }
        }

        if ($target->delete()) {
            Helper::deleteOrder($this->controller, $target->order);
            Session::flash('error', __('label.APPOINTMENT_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.SERVICE_COULD_NOT_BE_DELETED'));
        }
        return redirect('appointment' . $pageNumber);
    }

    public function filter(Request $request)
    {
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to('appointment?' . $url);
    }
}
