<?php

namespace App\Http\Controllers;

use App\Models\CharacterAssessment;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class CharacterAssessmentController extends Controller
{
    //
    private $controller = 'CharacterAssessment';

    public function index(Request $request) {

        $nameArr = CharacterAssessment::select('name')->orderBy('order', 'asc')->get();

        //passing param for custom function
        $qpArr = $request->all();

        $targetArr = CharacterAssessment::select('*')->orderBy('order', 'asc');

        //begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('character_assessment.name', 'LIKE', '%' . $searchText . '%');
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
            return redirect('/characterAssessment?page=' . $page);
        }


        return view('characterAssessment.index')->with(compact('targetArr', 'qpArr', 'nameArr'));
    }

    public function create(Request $request) { //passing param for custom function
        $qpArr = $request->all();
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);
        return view('characterAssessment.create')->with(compact('qpArr', 'orderList', 'lastOrderNumber'));
    }

    public function store(Request $request) {
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
        //end back same page after update

        $validator = Validator::make($request->all(), [
                    'name' => 'required|unique:character_assessment',
        ]);

        if ($validator->fails()) {
            return redirect('characterAssessment/create' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }

        $target = new CharacterAssessment;
        $target->name = $request->name;
        $target->order = 0;
        $target->module_wise_obsn = isset($request->module_wise_obsn) ? $request->module_wise_obsn : '0';
        $target->status = $request->status;

        if ($target->save()) {
            Helper :: insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success', __('label.CHARACTER_ASSESSMENT_CREATED_SUCCESSFULLY'));
            return redirect('characterAssessment');
        } else {
            Session::flash('error', __('label.CHARACTER_ASSESSMENT_COULD_NOT_BE_CREATED'));
            return redirect('characterAssessment/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id) {
        $target = CharacterAssessment::find($id);
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('characterAssessment');
        }

        //passing param for custom function
        $qpArr = $request->all();
        return view('characterAssessment.edit')->with(compact('target', 'qpArr', 'orderList'));
    }

    public function update(Request $request, $id) {
        $target = CharacterAssessment::find($id);
        $presentOrder = $target->order;
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update

        $validator = Validator::make($request->all(), [
                    'name' => 'required|unique:character_assessment,name,' . $id,
        ]);

        if ($validator->fails()) {
            return redirect('characterAssessment/' . $id . '/edit' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }

        $target->name = $request->name;
        $target->order = $request->order;
        $target->module_wise_obsn = isset($request->module_wise_obsn) ? $request->module_wise_obsn : '0';
        $target->status = $request->status;

        if ($target->save()) {
            if ($request->order != $presentOrder) {
                Helper :: updateOrder($this->controller, $request->order, $target->id, $presentOrder);
            }
            Session::flash('success', __('label.CHARACTER_ASSESSMENT_UPDATED_SUCCESSFULLY'));
            return redirect('characterAssessment' . $pageNumber);
        } else {
            Session::flash('error', __('label.CHARACTER_ASSESSMENT_COULD_NOT_BE_UPDATED'));
            return redirect('characterAssessment/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id) {
        $target = CharacterAssessment::find($id);

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }
        // $dependencyArr = ['character_assessmentToBatch' => 'character_assessment_id', 'character_assessmentToEvent' => 'character_assessment_id', 'character_assessmentToParticular' => 'character_assessment_id'
        //     , 'EventMarkingLock' => 'character_assessment_id', 'ParticularMarkingLock' => 'character_assessment_id'
        //     , 'Marking' => 'character_assessment_id', 'PlCmdrToSquad' => 'character_assessment_id', 'RecruitToSquad' => 'character_assessment_id'];
        // foreach ($dependencyArr as $model => $key) {
        //     $namespacedModel = '\\App\\Models\\' . $model;
        //     $dependentData = $namespacedModel::where($key, $id)->first();
        //     if (!empty($dependentData)) {
        //         Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
        //         return redirect('characterAssessment' . $pageNumber);
        //     }
        // }

        if ($target->delete()) {
            Helper :: deleteOrder($this->controller, $target->order);
            Session::flash('error', __('label.CHARACTER_ASSESSMENT_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.CHARACTER_ASSESSMENT_COULD_NOT_BE_DELETED'));
        }
        return redirect('characterAssessment' . $pageNumber);
    }

    public function filter(Request $request) {
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to('characterAssessment?' . $url);
    }

}
