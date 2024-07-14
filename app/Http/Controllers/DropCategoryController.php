<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\DropCategory;
use Session;
use Redirect;
use Illuminate\Http\Request;

class DropCategoryController extends Controller {

    private $controller = 'DropCategory';
    private $parentArr = [];

    public function index(Request $request) {
        //passing param for custom function
        $qpArr = $request->all();
        $targetArr = DropCategory::select('drop_category.*')->orderBy('name', 'asc');
        $nameArr = DropCategory::select('name')->orderBy('name','asc')->get();
       //begin filtering
        $searchText = $request->search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('name', 'LIKE', '%' . $searchText . '%');
            });
        }
        //end filtering

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        if (!$targetArr->isEmpty()) {
            foreach ($targetArr as $target) {

                if (!empty($target->parent_id)) {
                    //calling recursive function findParentCategory
                    $this->findParentCategory($target->parent_id, $target->id);
                }
            }
        }
        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/dropCategory?page=' . $page);
        }

        $parentArr = $this->parentArr;
        //echo '<pre>';print_r($parentArr);exit;

        return view('dropCategory.index')->with(compact('targetArr', 'qpArr', 'parentArr','nameArr'));
    }

    public function findParentCategory($parentId = null, $id = null) {
        $dataArr = DropCategory::find($parentId);

        $this->parentArr[$id] = isset($this->parentArr[$id]) ? $this->parentArr[$id] : '';
        $this->parentArr[$id] = !empty($dataArr['name']) ? $dataArr['name'] . ' &raquo; ' . $this->parentArr[$id] : '';


        if (!empty($dataArr['parent_id'])) {
            $this->findParentCategory($dataArr['parent_id'], $id);
        }

        //exclude last &raquo; sign
        $this->parentArr[$id] = trim($this->parentArr[$id], ' &raquo; ');
        return true;
    }

    public function create(Request $request) { //passing param for custom function
        $qpArr = $request->all();
        $categoryArr = DropCategory::orderBy('name', 'asc')->select('name', 'id', 'parent_id')->where('parent_id','0')->get();
        $parentArr = [];

        if (!$categoryArr->isEmpty()) {

            foreach ($categoryArr as $category) {
                //calling recursive function findParentCategory
                $this->findParentCategory($category->parent_id, $category->id);
                $parentArr[$category->id] = trim($this->parentArr[$category->id] . ' &raquo; ' . $category->name, ' &raquo; ');
            }
        }
        return view('dropCategory.create')->with(compact('qpArr', 'parentArr'));
    }

    public function store(Request $request) {
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
        //end back same page after update

        $validator = Validator::make($request->all(), [
                    'name' => 'required|unique:drop_category',
        ]);

        if ($validator->fails()) {
            return redirect('dropCategory/create' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }

        $target = new DropCategory;
        $target->name = $request->name;
        $target->parent_id = $request->parent_id;
        $target->description = $request->description;
        $target->status = $request->status;

        if ($target->save()) {
            Session::flash('success', __('label.DROP_CATEGORY_CREATED_SUCCESSFULLY'));
            return redirect('dropCategory');
        } else {
            Session::flash('error', __('label.DROP_CATEGORY_COULD_NOT_BE_CREATED'));
            return redirect('dropCategory/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id) {
        $target = DropCategory::find($id);
        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('dropCategory');
        }
        //calling recursive function findParentCategory

        $categoryArr = DropCategory::orderBy('name', 'asc')->select('id', 'parent_id','name')->where('parent_id','0')->where('id', '!=', $id)->get();
        //echo '<pre>';print_r($categoryArr);exit;
        $parentArr = [];

        if (!$categoryArr->isEmpty()) {
            foreach ($categoryArr as $category) {
                //calling recursive function findParentCategory
                $this->findParentCategory($category->parent_id, $category->id);
                $parentArr[$category->id] = trim($this->parentArr[$category->id] . ' &raquo; ' . $category->name, ' &raquo; ');
            }
        }
        //passing param for custom function
        $qpArr = $request->all();

        return view('dropCategory.edit')->with(compact('target', 'qpArr', 'parentArr'));
    }

    public function update(Request $request, $id) { //print_r($request->all());exit;
        $target = DropCategory::find($id);
        //echo '<pre>';print_r($target);exit;
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter']; //!empty($qpArr['page']) ? '?page='.$qpArr['page'] : '';
        //end back same page after update

        $validator = Validator::make($request->all(), [
                    'name' => 'required|unique:drop_category,name,' . $id,
        ]);

        if ($validator->fails()) {
            return redirect('dropCategory/' . $id . '/edit' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }

        $target->name = $request->name;
        $target->parent_id = $request->parent_id;
        $target->description = $request->description;
        $target->status = $request->status;

        if ($target->save()) {
            Session::flash('success', __('label.DROP_CATEGORY_UPDATED_SUCCESSFULLY'));
            return redirect('dropCategory' . $pageNumber);
        } else {
            Session::flash('error', __('label.DROP_CATEGORY_COULD_NOT_BE_UPDATED'));
            return redirect('dropCategory/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id) {
        $target = DropCategory::find($id);

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }

        //Dependency
        $dependencyArr = ['Recruit' => 'drop_category_id'];

        foreach($dependencyArr as $model => $key){
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $id)->first();
            if(!empty($dependentData)){
                Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL'). $model);
                return redirect('dropCategory' . $pageNumber);
            }
        }

        if ($target->delete()) {
            Session::flash('error', __('label.DROP_CATEGORY_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.DROP_CATEGORY_COULD_NOT_BE_DELETED'));
        }
        return redirect('dropCategory' . $pageNumber);
    }

    public function filter(Request $request) {
        $url = 'search=' . $request->search;
        return Redirect::to('dropCategory?' . $url);
    }

}
