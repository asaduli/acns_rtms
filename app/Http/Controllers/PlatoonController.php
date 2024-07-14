<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\Platoon;
use Session;
use Redirect;
use Helper;
use PDF;
use Auth;
use Illuminate\Http\Request;

class PlatoonController extends Controller {

    private $controller = 'Platoon';

    public function __construct() {

    }

    public function index(Request $request) {

        $nameArr = Platoon::select('code')
                ->where('center_id',Auth::user()->center_id)->orderBy('order', 'asc')->get();

        //passing param for custom function
        $qpArr = $request->all();

        $targetArr = Platoon::select('platoon.id', 'platoon.name as platoon_name', 'platoon.code', 'platoon.order', 'platoon.status')
                // ->where('center_id',Auth::user()->center_id)
                ->orderBy('platoon.order', 'asc');

        //begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('platoon.name', 'LIKE', '%' . $searchText . '%')
                        ->orWhere('platoon.code', 'LIKE', '%' . $searchText . '%');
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
            return redirect('/platoon?page=' . $page);
        }

        if ($request->download == 'pdf') {
            $platoonCode = Platoon::select('code')->where('id', Auth::user()->platoon_id)->first();
            $pdf = PDF::loadView('platoon.printPlatoon', compact('targetArr', 'platoonCode'))->setPaper('a4', 'portrait')
                    ->setOptions(['defaultFont' => 'sans-serif']);
            return $pdf->download('platoonList.pdf');
        } else {
            return view('platoon.index')->with(compact('targetArr', 'qpArr', 'nameArr'));
        }
    }

    public function create(Request $request) {
        //passing param for custom function
        $qpArr = $request->all();
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);

        return view('platoon.create')->with(compact('qpArr', 'orderList', 'lastOrderNumber'));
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
            return redirect('platoon/create' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }


        $target = new Platoon;
        $target->name = $request->name;
        $target->center_id = Auth::user()->center_id;
        $target->code = $request->code;
        $target->order = 0;
        $target->status = $request->status;

        if ($target->save()) {
            Helper :: insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success', __('label.PLATOON_CREATED_SUCCESSFULLY'));
            return redirect('platoon');
        } else {
            Session::flash('error', __('label.PLATOON_COULD_NOT_BE_CREATED'));
            return redirect('platoon/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id) {
        $target = Platoon::find($id);
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);

        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('platoon');
        }

        //passing param for custom function
        $qpArr = $request->all();

        return view('platoon.edit')->with(compact('target', 'qpArr', 'orderList'));
    }

    public function update(Request $request, $id) {
        $target = Platoon::find($id);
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
            return redirect('platoon/' . $id . '/edit' . $pageNumber)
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
            Session::flash('success', trans('label.PLATOON_UPDATED_SUCCESSFULLY'));
            return redirect('/platoon' . $pageNumber);
        } else {
            Session::flash('error', trans('label.PLATOON_CUOLD_NOT_BE_UPDATED'));
            return redirect('platoon/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id) {
        $target = Platoon::find($id);

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }

//Check Dependency before deletion
        $dependencyArr = ['PlatoonToBatch' => 'platoon_id', 'PlatoonToBatch' => 'platoon_id'
            , 'RctState' => 'platoon_id','RecruitToPlatoon' => 'platoon_id'];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('platoon' . $pageNumber);
            }
        }

        if ($target->delete()) {
            Helper :: deleteOrder($this->controller, $target->order);
            Session::flash('error', __('label.PLATOON_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.PLATOON_COULD_NOT_BE_DELETED'));
        }
        return redirect('platoon' . $pageNumber);
    }

    public function filter(Request $request) {
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to('platoon?' . $url);
    }

}
