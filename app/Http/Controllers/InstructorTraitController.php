<?php

namespace App\Http\Controllers;

use App\Models\InstructorTrait;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class InstructorTraitController extends Controller
{
    //
    private $controller = 'InstructorTrait';

    public function index(Request $request) {

        $nameArr = InstructorTrait::select('name')->orderBy('order', 'asc')->get();

        //passing param for custom function
        $qpArr = $request->all();

        $targetArr = InstructorTrait::select('instructor_trait.id', 'instructor_trait.name', 'instructor_trait.order', 'instructor_trait.status')->orderBy('order', 'asc');

        //begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('instructor_trait.name', 'LIKE', '%' . $searchText . '%');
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
            return redirect('/instructorTrait?page=' . $page);
        }


        return view('instructorTrait.index')->with(compact('targetArr', 'qpArr', 'nameArr'));
    }

    public function create(Request $request) { //passing param for custom function
        $qpArr = $request->all();
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);
        return view('instructorTrait.create')->with(compact('qpArr', 'orderList', 'lastOrderNumber'));
    }

    public function store(Request $request) {
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
        //end back same page after update

        $validator = Validator::make($request->all(), [
                    'name' => 'required|unique:instructor_Trait',
        ]);

        if ($validator->fails()) {
            return redirect('instructorTrait/create' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }

        $target = new InstructorTrait;
        $target->name = $request->name;
        $target->order = 0;
        $target->status = $request->status;

        if ($target->save()) {
            Helper:: insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success', __('label.TRAIT_CREATED_SUCCESSFULLY'));
            return redirect('instructorTrait');
        } else {
            Session::flash('error', __('label.TRAIT_COULD_NOT_BE_CREATED'));
            return redirect('instructorTrait/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id) {
        $target = InstructorTrait::find($id);
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('instructorTrait');
        }

        //passing param for custom function
        $qpArr = $request->all();
        return view('instructorTrait.edit')->with(compact('target', 'qpArr', 'orderList'));
    }

    public function update(Request $request, $id) {
        $target = InstructorTrait::find($id);
        $presentOrder = $target->order;
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update

        $validator = Validator::make($request->all(), [
                    'name' => 'required|unique:instructor_Trait,name,' . $id,
        ]);

        if ($validator->fails()) {
            return redirect('instructorTrait/' . $id . '/edit' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }

        $target->name = $request->name;
        $target->order = $request->order;
        $target->status = $request->status;

        if ($target->save()) {
            if ($request->order != $presentOrder) {
                Helper :: updateOrder($this->controller, $request->order, $target->id, $presentOrder);
            }
            Session::flash('success', __('label.TRAIT_UPDATED_SUCCESSFULLY'));
            return redirect('instructorTrait' . $pageNumber);
        } else {
            Session::flash('error', __('label.TRAIT_COULD_NOT_BE_UPDATED'));
            return redirect('instructorTrait/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id) {
        $target = InstructorTrait::find($id);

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
            Session::flash('error', __('label.TRAIT_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.TRAIT_COULD_NOT_BE_DELETED'));
        }
        return redirect('instructorTrait' . $pageNumber);
    }

    public function filter(Request $request) {
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to('instructorTrait?' . $url);
    }

}
