<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\DocumentCategory;
use Session;
use Redirect;
use Helper;
use Response;
use App;
use View;
use Auth;
use Input;
use Illuminate\Http\Request;

class DocumentCategoryController extends Controller {

    private $controller = 'DocumentCategory';

    public function __construct() {

    }

    public function index(Request $request) {

        //passing param for custom function
        $qpArr = $request->all();

        $targetArr = DocumentCategory::select('document_category.id', 'document_category.name as document_category_name', 'document_category.status'
                ,'document_category.description')
                ->orderBy('document_category.name', 'asc');

        //begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('document_category.name', 'LIKE', '%' . $searchText . '%');
            });
        }
        //end filtering

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));


        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/documentCategory?page=' . $page);
        }

        return view('documentCategory.index')->with(compact('targetArr', 'qpArr'));
    }

    public function create(Request $request) {
        //passing param for custom function
        $qpArr = $request->all();
        return view('documentCategory.create')->with(compact('qpArr'));
    }

    public function store(Request $request) {
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
        //end back same page after update

        $validator = Validator::make($request->all(), [
                    'name' => 'required|unique:document_category',
                    'description' => 'required'
        ]);


        if ($validator->fails()) {
            return redirect('documentCategory/create' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }


        $target = new DocumentCategory;
        $target->name = $request->name;
        $target->description = $request->description;
        $target->status = $request->status;

        if ($target->save()) {
            Session::flash('success', __('label.DOCUMENT_CATEGORY_CREATED_SUCCESSFULLY'));
            return redirect('documentCategory');
        } else {
            Session::flash('error', __('label.DOCUMENT_CATEGORY_COULD_NOT_BE_CREATED'));
            return redirect('documentCategory/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id) {
        $target = DocumentCategory::find($id);
        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('documentCategory');
        }

        //passing param for custom function
        $qpArr = $request->all();

        return view('documentCategory.edit')->with(compact('target', 'qpArr'));
    }

    public function update(Request $request, $id) {
        $target = DocumentCategory::find($id);
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update


        $validator = Validator::make($request->all(), [
                    'name' => 'required|unique:document_category,name,' . $id,
                    'description' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect('documentCategory/' . $id . '/edit' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }

        $target->name = $request->name;
        $target->description = $request->description;
        $target->status = $request->status;

        if ($target->save()) {
            Session::flash('success', trans('label.DOCUMENT_CATEGORY_UPDATE_SUCCESSFULLY'));
            return redirect('/documentCategory' . $pageNumber);
        } else {
            Session::flash('error', trans('label.DOCUMENT_CATEGORY_COULD_NOT_BE_UPDATE'));
            return redirect('documentCategory/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id) {
        $target = DocumentCategory::find($id);

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }

        //Check Dependency before deletion
        $dependencyArr = ['Document' => 'docu_cat_id'];
        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('documentCategory' . $pageNumber);
            }
        }

        if ($target->delete()) {
            Session::flash('error', __('label.DOCUMENT_CATEGORY_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.DOCUMENT_CATEGORY_COULD_NOT_BE_DELETED'));
        }
        return redirect('documentCategory' . $pageNumber);
    }

    public function filter(Request $request) {
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to('documentCategory?' . $url);
    }

}
