<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\Slider;
use Session;
use Redirect;
use Helper;
use App;
use Auth;
use Input;
use File;
use Illuminate\Http\Request;

class SliderController extends Controller {

    private $controller = 'Slider';

    public function __construct() {

    }

    public function index(Request $request) {
        //passing param for custom function
        $qpArr = $request->all();

        $targetArr = Slider::select('*')
                ->orderBy('slider.order', 'asc');

        //begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('slider.caption', 'LIKE', '%' . $searchText . '%');
            });
        }
        //end filtering
        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/slider?page=' . $page);
        }

        //echo '<pre>';print_r($galleryArr->toArray());exit;
        return view('slider.index')->with(compact('targetArr', 'qpArr'));
    }

    public function filter(Request $request) {
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to('slider?' . $url);
    }

    public function edit(Request $request, $id) {
        $target = Slider::find($id);
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);

        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('slider');
        }

        //passing param for custom function
        $qpArr = $request->all();
        return view('slider.edit')->with(compact('target', 'qpArr', 'orderList'));
    }

    public function update(Request $request, $id) {
        $target = Slider::find($id);
        $presentOrder = $target->order;
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter']; //!empty($qpArr['page']) ? '?page='.$qpArr['page'] : '';
        //end back same page after update
        $rules = [
            'caption' => 'required',
            'order' => 'required|not_in:0'
        ];

        if (!empty($request->banner_image)) {
            $rules = [
                'banner_image' => 'max:2048|mimes:jpeg,jpg|dimensions:width=1046,height=380'];
        }

        $validator = Validator::make($request->all(), $rules);


        if ($validator->fails()) {
            return redirect('slider/' . $id . '/edit' . $pageNumber)
                            ->withInput($request->all())
                            ->withErrors($validator);
        }

        if (!empty($request->banner_image)) {
            $prevfileName = 'public/uploads/slider/' . $target->banner_image;

            if (File::exists($prevfileName)) {
                File::delete($prevfileName);
            }
        }

        $file = $request->file('banner_image');

        if (!empty($file)) {
            $fileName = uniqid() . "_" . Auth::user()->id . "." . $file->getClientOriginalExtension();
            $file->move('public/uploads/slider', $fileName);
        }


        $target->caption = $request->caption;
        $target->order = $request->order;
        $target->banner_image = !empty($fileName) ? $fileName : $target->banner_image;
		$target->status = $request->status;

        if ($target->save()) {
            if ($request->order != $presentOrder) {
                Helper :: updateOrder($this->controller, $request->order, $target->id, $presentOrder);
            }
            Session::flash('success', __('label.PHOTO_UPDATED_SUCCESSFULLY'));
            return redirect('slider' . $pageNumber);
        } else {
            Session::flash('error', __('label.PHOTO_COULD_NOT_BE_UPDATED'));
            return redirect('slider/' . $id . '/edit' . $pageNumber);
        }
    }

    public function create(Request $request) { //passing param for custom function
        $qpArr = $request->all();
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);
        return view('slider.create')->with(compact('qpArr','orderList','lastOrderNumber'));
    }

    public function store(Request $request) {
        //begin back same page after update
        $qpArr = $request->all();

        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
        //end back same page after update

        $rules = [
            'caption' => 'required',
            'banner_image' => 'required',
            'order' => 'required|not_in:0'
        ];

        if (!empty($request->banner_image)) {
            $rules['banner_image'] = 'max:2048|mimes:jpeg,jpg|dimensions:width=1046,height=380';
        }
        $validator = Validator::make($request->all(), $rules);
        //echo '<pre>';print_r($validator->errors());exit;
        if ($validator->fails()) {
            return redirect('slider/create' . $pageNumber)
                            ->withInput(Input::except('banner_image'))
                            ->withErrors($validator);
        }

        //file upload
        $file = $request->file('banner_image');

        if (!empty($file)) {
            $fileName = uniqid() . "_" . Auth::user()->id . "." . $file->getClientOriginalExtension();
            $file->move('public/uploads/slider', $fileName);
        }

        $target = new Slider;
        $target->caption = $request->caption;
        $target->order = 0;
        $target->banner_image = !empty($fileName) ? $fileName : '';
        $target->status = $request->status;

        if ($target->save()) {
            Helper :: insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success', __('label.PHOTO_CREATED_SUCCESSFULLY'));
            return redirect('slider');
        } else {
            Session::flash('error', __('label.PHOTO_COULD_NOT_BE_CREATED'));
            return redirect('slider/create' . $pageNumber);
        }
    }

	public function destroy(Request $request, $id) {
        $target = Slider::find($id);

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }

        $fileName = 'public/uploads/slider/' . $target->banner_image;
        if (File::exists($fileName)) {
            File::delete($fileName);
        }



        if ($target->delete()) {
             Helper :: deleteOrder($this->controller, $target->order);
            Session::flash('error', __('label.PHOTO_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.PHOTO_COULD_NOT_BE_DELETED'));
        }
        return redirect('slider' . $pageNumber);
    }

    //***************************************  Thumbnails Generating Functions :: End *****************************
}
