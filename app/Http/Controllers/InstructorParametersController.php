<?php

namespace App\Http\Controllers;

use App\Models\InstructorParameters;
use Illuminate\Http\Request;
use Redirect;
use Session;
use Helper;
use Validator;

class InstructorParametersController extends Controller
{

    private $controller = 'InstructorParameters';

    public function index(Request $request) {

        $nameArr = InstructorParameters::select('name')->orderBy('order', 'asc')->get();

        //passing param for custom function
        $qpArr = $request->all();

        $targetArr = InstructorParameters::select('id','type', 'name', 'order', 'status')->orderBy('order', 'asc');

        //begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('instructor_parameters.name', 'LIKE', '%' . $searchText . '%');
            });
        }
        //end filtering

        if ($request->download == 'pdf') {
            $targetArr = $targetArr->get();
        } else {
            $targetArr = $targetArr->paginate(session::get('paginatorCount'));
        }

        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/instructorParameter?page=' . $page);
        }


        return view('instructorParameter.index')->with(compact('targetArr', 'qpArr', 'nameArr'));
    }



    public function store(Request $request) {
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
        //end back same page after update

        $validator = Validator::make($request->all(), [
                    'name' => 'required|unique:instructor_parameters',
        ]);

        if ($validator->fails()) {
            return redirect('instructor/create' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }

        $target = new InstructorParameters;
        $target->type= $request->type;
        $target->name = $request->name;
        $target->order = 0;
        $target->status = $request->status;

        if ($target->save()) {
            Helper :: insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success', __('label.INSTRUCTOR_CREATED_SUCCESSFULLY'));
            return redirect('instructor');
        } else {
            Session::flash('error', __('label.INSTRUCTOR_COULD_NOT_BE_CREATED'));
            return redirect('instructorParameter/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id) {
        $target = InstructorParameters::find($id);
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('term');
        }

        //passing param for custom function
        $qpArr = $request->all();
        return view('instructorParameter.edit')->with(compact('target', 'qpArr', 'orderList'));
    }

    public function update(Request $request, $id) {
        $target = InstructorParameters::find($id);
        $presentOrder = $target->order;
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update

        $validator = Validator::make($request->all(), [
                    'name' => 'required|unique:instructor_parameters,name,' . $id,
        ]);

        if ($validator->fails()) {
            return redirect('instructorParameter/' . $id . '/edit' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }
        $target->name = $request->name;
        $target->order = $request->order;

        if ($target->save()) {
            if ($request->order != $presentOrder) {
                Helper :: updateOrder($this->controller, $request->order, $target->id, $presentOrder);
            }
            Session::flash('success', __('label.INSTRUCTOR_UPDATED_SUCCESSFULLY'));
            return redirect('instructorParameter' . $pageNumber);
        } else {
            Session::flash('error', __('label.INSTRUCTOR_COULD_NOT_BE_UPDATED'));
            return redirect('instructorParameter/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id) {
        $target = InstructorParameters::find($id);

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }
        // $dependencyArr = ['TermToBatch' => 'term_id', 'TermToEvent' => 'term_id', 'TermToParticular' => 'term_id'
        //     , 'EventMarkingLock' => 'term_id', 'ParticularMarkingLock' => 'term_id'
        //     , 'Marking' => 'term_id', 'PlCmdrToPlatoon' => 'term_id', 'RecruitToPlatoon' => 'term_id'];
        // foreach ($dependencyArr as $model => $key) {
        //     $namespacedModel = '\\App\\Models\\' . $model;
        //     $dependentData = $namespacedModel::where($key, $id)->first();
        //     if (!empty($dependentData)) {
        //         Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
        //         return redirect('term' . $pageNumber);
        //     }
        // }

        if ($target->delete()) {
            Helper :: deleteOrder($this->controller, $target->order);
            Session::flash('error', __('label.INSTRUCTOR_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.INSTRUCTOR_COULD_NOT_BE_DELETED'));
        }
        return redirect('instructorParameter' . $pageNumber);
    }

    public function filter(Request $request) {
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to('instructorParameter?' . $url);
    }
}
