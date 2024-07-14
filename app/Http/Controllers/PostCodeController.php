<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\PostCode;
use App\Models\Division;
use App\Models\District;
use App\Models\Thana;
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

class PostCodeController extends Controller {

    private $controller = 'PostCode';

    public function __construct() {

    }

    public function index(Request $request) {
        //passing param for custom function
        $qpArr = $request->all();


        $targetArr = PostCode::join('divisions', 'divisions.id', '=', 'post_code.division_id')
                ->join('districts', 'districts.id', '=', 'post_code.district_id')
                ->join('thana', 'thana.id', '=', 'post_code.thana_id')
                ->select('post_code.id', 'post_code.post_office'
                        , 'post_code.code', 'post_code.status'
                        , 'divisions.name as division_name', 'districts.name as district_name'
                        , 'thana.name as thana_name')
                ->orderBy('post_code.division_id', 'asc');

        //begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('post_code.post_office', 'LIKE', '%' . $searchText . '%')
                        ->orWhere('post_code.code', 'LIKE', '%' . $searchText . '%');
            });
        }
        //end filtering
        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/postCode?page=' . $page);
        }

        return view('postCode.index')->with(compact('request', 'targetArr', 'qpArr'));
    }

    public function create(Request $request) {
        //passing param for custom function
        $qpArr = $request->all();

        $divisionList = ['0' => __('label.SELECT_DIVISION_OPT')] + Division::where('country_id', '18')->pluck('name', 'id')->toArray();
        $districtList = ['0' => __('label.SELECT_DISTRICT_OPT')] + District::where('division_id', Input::old('division_id'))->pluck('name', 'id')->toArray();
        $thanaList = ['0' => __('label.SELECT_THANA_OPT')] + Thana::where('district_id', Input::old('district_id'))->pluck('name', 'id')->toArray();

        return view('postCode.create')->with(compact('qpArr', 'divisionList', 'districtList', 'thanaList'));
    }

    public function getDivisionWiseDistrict(Request $request) {
        $html = '';
        $districtList = District::where('division_id', $request->division_id)->pluck('name', 'id')->toArray();
        if (!empty($districtList)) {
            $districtList = ['0' => __('label.SELECT_DISTRICT_OPT')] + $districtList;
            $html = view('postCode.showDistrictDiv', compact('districtList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getDistrictWiseThana(Request $request) {
        $html = '';
        $thanaList = Thana::where('district_id', $request->district_id)->pluck('name', 'id')->toArray();
        if (!empty($thanaList)) {
            $thanaList = ['0' => __('label.SELECT_THANA_OPT')] + $thanaList;
            $html = view('postCode.showThanaDiv', compact('thanaList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function store(Request $request) {

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
        //end back same page after update

        $validator = Validator::make($request->all(), [
                    'division_id' => 'required|not_in:0',
                    'district_id' => 'required|not_in:0',
                    'thana_id' => 'required|not_in:0',
                    'post_office' => 'required',
                    'code' => 'required|unique:post_code,code',
        ]);


        if ($validator->fails()) {
            return redirect('postCode/create' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }


        $target = new PostCode;
        $target->division_id = $request->division_id;
        $target->district_id = $request->district_id;
        $target->thana_id = $request->thana_id;
        $target->post_office = $request->post_office;
        $target->code = $request->code;
        $target->status = $request->status;

        if ($target->save()) {
            Session::flash('success', __('label.POST_CODE_CREATED_SUCCESSFULLY'));
            return redirect('postCode');
        } else {
            Session::flash('error', __('label.POST_CODE_COULD_NOT_BE_CREATED'));
            return redirect('postCode/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id) {
        $target = PostCode::find($id);

        $divisionList = ['0' => __('label.SELECT_DIVISION_OPT')] + Division::where('country_id', '18')->pluck('name', 'id')->toArray();

        $districtArr = District::orderBy('division_id', 'asc');
        if (Input::old('division_id')) {
            $districtArr = $districtArr->where('division_id', Input::old('division_id'));
        } elseif (!empty($target)) {
            $districtArr = $districtArr->where('division_id', $target->division_id);
        }
        $districtArr = $districtArr->pluck('name', 'id')->toArray();
        $districtList = ['0' => __('label.SELECT_DISTRICT_OPT')] + $districtArr;

        $thanaArr = Thana::orderBy('district_id', 'asc');
        if (Input::old('district_id')) {
            $thanaArr = $thanaArr->where('district_id', Input::old('district_id'));
        } elseif (!empty($target)) {
            $thanaArr = $thanaArr->where('district_id', $target->district_id);
        }
        $thanaArr = $thanaArr->pluck('name', 'id')->toArray();

        $thanaList = ['0' => __('label.SELECT_THANA_OPT')] + $thanaArr;

        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('postCode');
        }

        //passing param for custom function
        $qpArr = $request->all();

        return view('postCode.edit')->with(compact('target', 'qpArr', 'divisionList', 'districtList', 'thanaList'));
    }

    public function update(Request $request, $id) {
        $target = PostCode::find($id);
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update

        $validator = Validator::make($request->all(), [
                    'division_id' => 'required|not_in:0',
                    'district_id' => 'required|not_in:0',
                    'thana_id' => 'required|not_in:0',
                    'post_office' => 'required',
                    'code' => 'required|unique:post_code,code,' . $id . ',id'
        ]);

        if ($validator->fails()) {
            return redirect('postCode/' . $id . '/edit' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }

        $target->division_id = $request->division_id;
        $target->district_id = $request->district_id;
        $target->thana_id = $request->thana_id;
        $target->post_office = $request->post_office;
        $target->code = $request->code;
        $target->status = $request->status;

        if ($target->save()) {
            Session::flash('success', trans('label.POST_CODE_UPDATED_SUCCESSFULLY'));
            return redirect('/postCode' . $pageNumber);
        } else {
            Session::flash('error', trans('label.POST_CODE_CUOLD_NOT_BE_UPDATED'));
            return redirect('postCode/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id) {
        $target = PostCode::find($id);

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }
        //Check Dependency before deletion
//        $dependencyArr = ['User' => 'post_id'];
//
//        foreach ($dependencyArr as $model => $key) {
//            $namespacedModel = '\\App\\' . $model;
//            $dependentData = $namespacedModel::where($key, $id)->first();
//            if (!empty($dependentData)) {
//                Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
//                return redirect('postCode' . $pageNumber);
//            }
//        }

        if ($target->delete()) {
            Session::flash('error', __('label.POST_CODE_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.POST_CODE_COULD_NOT_BE_DELETED'));
        }
        return redirect('postCode' . $pageNumber);
    }

    public function filter(Request $request) {
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to('postCode?' . $url);
    }

}
