<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\Company;
use App\Service;
use App\CompanyToPlatoon;
use Session;
use Redirect;
use Helper;
use Response;
use App;
use View;
use PDF;
use Auth;
use Input;
use Illuminate\Http\Request;

class CompanyController extends Controller
{

    private $controller = 'Company';

    public function __construct()
    {
    }

    public function index(Request $request)
    {

        $nameArr = Company::select('code')->orderBy('order', 'asc')->get();

        //passing param for custom function
        $qpArr = $request->all();

        $targetArr = Company::select(
            'company.id',
            'company.name as company_name',
            'company.code',
            'company.order',
            'company.status'
        )
            // ->where('center_id', Auth::user()->center_id)
            ->orderBy('company.order', 'asc');

        //begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('company.name', 'LIKE', '%' . $searchText . '%')
                    ->orWhere('company.code', 'LIKE', '%' . $searchText . '%');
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
            return redirect('/company?page=' . $page);
        }

        if ($request->download == 'pdf') {
            $companyCode = Company::select('code')->where('id', Auth::user()->company_id)->first();
            $pdf = PDF::loadView('company.printCompany', compact('targetArr', 'companyCode'))->setPaper('a4', 'portrait')
                ->setOptions(['defaultFont' => 'sans-serif']);
            return $pdf->download('companyList.pdf');
        } else {
            return view('company.index')->with(compact('targetArr', 'qpArr', 'nameArr'));
        }
    }

    public function create(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();

        $centerId = Auth::user()->center_id;
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1, $centerId, 'center_id');
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1, $centerId, 'center_id');

        return view('company.create')->with(compact('qpArr', 'orderList', 'lastOrderNumber'));
    }

    public function store(Request $request)
    {
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
        //end back same page after update

        $centerId = Auth::user()->center_id;
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:company,name,NULL,id,center_id,' . $centerId,
            'code' => 'required|unique:company,code,NULL,id,center_id,' . $centerId,
            'order' => 'required|not_in:0'
        ]);


        if ($validator->fails()) {
            return redirect('company/create' . $pageNumber)
                ->withInput()
                ->withErrors($validator);
        }


        $target = new Company;
        $target->name = $request->name;
        $target->center_id = Auth::user()->center_id;
        $target->code = $request->code;
        $target->order = 0;
        $target->status = $request->status;

        if ($target->save()) {
            Helper::insertOrder($this->controller, $request->order, $target->id, $target->center_id, 'center_id');
            Session::flash('success', __('label.COMPANY_CREATED_SUCCESSFULLY'));
            return redirect('company');
        } else {
            Session::flash('error', __('label.COMPANY_COULD_NOT_BE_CREATED'));
            return redirect('company/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id)
    {
        $target = Company::find($id);

        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, $request->operation, $target->center_id, 'center_id');

        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('company');
        }

        //passing param for custom function
        $qpArr = $request->all();
        return view('company.edit')->with(compact('target', 'qpArr', 'orderList'));
    }

    public function update(Request $request, $id)
    {
        $target = Company::find($id);
        $presentOrder = $target->order;
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update
        $centerId = Auth::user()->center_id;
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:company,name,' . $id . ',id,center_id,' . $centerId,
            'code' => 'required|unique:company,code,' . $id . ',id,center_id,' . $centerId,
            'order' => 'required|not_in:0'
        ]);

        if ($validator->fails()) {
            return redirect('company/' . $id . '/edit' . $pageNumber)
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
            Session::flash('success', trans('label.COMPANY_UPDATED_SUCCESSFULLY'));
            return redirect('/company' . $pageNumber);
        } else {
            Session::flash('error', trans('label.COMPANY_CUOLD_NOT_BE_UPDATED'));
            return redirect('company/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id)
    {
        $target = Company::find($id);


        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }
        //Check Dependency before deletion
        $dependencyArr = ['CompanyToPlatoon' => 'company_id'];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;

            $dependentData = $namespacedModel::where($key, $id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('company' . $pageNumber);
            }
        }

        if ($target->delete()) {
            Helper::deleteOrder($this->controller, $target->order, $target->center_id, 'center_id');
            Session::flash('error', __('label.COMPANY_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.COMPANY_COULD_NOT_BE_DELETED'));
        }
        return redirect('company' . $pageNumber);
    }

    public function filter(Request $request)
    {
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to('company?' . $url);
    }
}
