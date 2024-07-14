<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\Gallery;
use App\Models\PhotoAlbum;
use Session;
use Redirect;
use Auth;
use File;
use Helper;
use Image;
use Input;
use Illuminate\Http\Request;

class GalleryController extends Controller {

    private $controller = 'Gallery';

    public function index(Request $request) {
        $qpArr = $request->all();
        $targetArr = Gallery::join('photo_album', 'photo_album.id', '=', 'gallery.photo_album_id')
                ->select('gallery.*', 'photo_album.title as photo_album_title')
                // ->where('gallery.center_id',Auth::user()->center_id)
                ->orderBy('photo_album.id', 'desc')
                ->orderBy('gallery.order', 'asc')
                ->paginate(Session::get('paginatorCount'));
        return view('gallery.index')->with(compact('qpArr', 'targetArr'));
    }

    public function create(Request $request) {
        $qpArr = $request->all();
        $photoAlbumList = ['0' => __('label.SELECT_PHOTO_ALBUM_OPT')] + PhotoAlbum::where('status', '1')
                        ->pluck('title', 'id')->toArray();
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        return view('gallery.create')->with(compact('qpArr', 'photoAlbumList', 'orderList'));
    }

    public function store(Request $request) {
        $rules = array(
            'photo_album_id' => 'required|not_in:0',
            'order' => 'required|not_in:0',
            'photo' => 'required',
        );
        if ($request->hasFile('photo')) {
            $rules['photo'] = 'max:2048|mimes:jpeg,png,gif,jpg';
        }
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return Redirect::to('gallery/create')
                            ->withErrors($validator)
                            ->withInput(Input::except(array('photo', 'thumb')));
        }

        //Gallery photo upload
        $photoUpload = TRUE;
        $photoName = FALSE;

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $destinationPath = 'public/uploads/gallery/originalImage/';
            $fileExtension = $file->getClientOriginalExtension();
            $photofilename = uniqid() . '.' . $fileExtension;

            $image_resize = Image::make($file->path());
            $destinationPath = public_path() . '/uploads/gallery/originalImage/';
            if (!File::isDirectory($destinationPath)) {
                $isDir = File::makeDirectory($destinationPath, 0755, true, true);
            }
            $image_resize->resize(350, 233);

            $thumbPath = public_path() . '/uploads/gallery/thumb/';
            if (!File::isDirectory($thumbPath)) {
                $pathDir = File::makeDirectory($thumbPath, 0755, true, true);
            }

            $image_resize->save($thumbPath . $photofilename);
            $uploadSuccess = $file->move($destinationPath, $photofilename);

            if ($uploadSuccess) {
                $photoName = TRUE;
            } else {
                $photoUpload = FALSE;
            }
        }

        if ($photoUpload === FALSE) {
            Session::flash('error', 'Photo Coul\'d not be uploaded');
            return Redirect::to('gallery/create')
                            ->withInput($request->all());
        }


        $gallery = new Gallery;
        if ($photoName !== FALSE) {
            $gallery->photo = $photofilename;
            $gallery->thumb = $photofilename;
        }
        $gallery->photo_album_id = $request->photo_album_id;
        $gallery->center_id = Auth::user()->center_id;
        $gallery->name = $request->name;
        $gallery->order = 0;
        $gallery->status = $request->status;

        if ($gallery->save()) {
            Helper :: insertOrder($this->controller, $request->order, $gallery->id);
            Session::flash('success', __('label.GALLERY') . __('label.HAS_BEEN_CREATED_SUCESSFULLY'));
            return Redirect::to('gallery');
        } else {
            Session::flash('error', __('label.GALLERY') . __('label.COULD_NOT_BE_CREATED_SUCESSFULLY'));
        }
    }

    public function filter() {
        $groupId = Input::get('group_id');
        $rankId = Input::get('rank_id');
        $appointmentIid = Input::get('appointment_id');
        $searchText = Input::get('search_text');
        return Redirect::to('users?group_id=' . $groupId . '&rank_id=' . $rankId . '&appointment_id=' . $appointmentIid . '&search_text=' . $searchText);
    }

    public function edit($id) {
        // get the gallery
        $gallery = Gallery::find($id);
        $photoAlbumList = ['0' => __('label.SELECT_PHOTO_ALBUM_OPT')] + PhotoAlbum::where('status', '1')
                        ->pluck('title', 'id')->toArray();
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        $data['gallery'] = $gallery;
        $data['photoAlbumList'] = $photoAlbumList;
        $data['orderList'] = $orderList;
        return view('gallery.edit', $data);
    }

    public function update(Request $request, $id) {
        // validate
        $rules = array(
            'photo_album_id' => 'required|not_in:0',
            'order' => 'required|not_in:0',
        );
        if ($request->hasFile('photo')) {
            $rules['photo'] = 'max:2048|mimes:jpeg,png,gif,jpg';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return Redirect::to('gallery/' . $id . '/edit')
                            ->withErrors($validator)
                            ->withInput(Input::except('photo', 'thumb'));
        }


        //Gallery photo upload
        $photoUpload = TRUE;
        $photoName = FALSE;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            //$destinationPath = 'public/uploads/gallery/originalImage/';
            $fileExtension = $file->getClientOriginalExtension();
            $photofilename = uniqid() . '.' . $fileExtension;

            $image_resize = Image::make($file->path());
            $destinationPath = public_path() . '/uploads/gallery/originalImage/';
            if (!File::isDirectory($destinationPath)) {
                $isDir = File::makeDirectory($destinationPath, 0755, true, true);
            }
            $image_resize->resize(350, 233);

            $thumbPath = public_path() . '/uploads/gallery/thumb/';
            if (!File::isDirectory($thumbPath)) {
                $pathDir = File::makeDirectory($thumbPath, 0755, true, true);
            }

            $image_resize->save($thumbPath . $photofilename);
            $uploadSuccess = $file->move($destinationPath, $photofilename);


            if ($uploadSuccess) {
                $photoName = TRUE;
            } else {
                $photoUpload = FALSE;
            }
        }

        if ($photoUpload === FALSE) {
            Session::flash('error', 'Photo Coul\'d not be uploaded');
            return Redirect::to('gallery/create')
                            ->withInput($request->except(array('photo')));
        }

        $gallery = Gallery::find($id);
        $presentOrder = $gallery->order;
        if ($photoName !== FALSE) {
            $userExistsOrginalFile = 'public/uploads/gallery/originalImage/' . $gallery->photo;
            if (file_exists($userExistsOrginalFile)) {
                File::delete($userExistsOrginalFile);
            }//if user uploaded success
            $userExistsOrginalFile = 'public/uploads/gallery/thumb/' . $gallery->thumb;
            if (file_exists($userExistsOrginalFile)) {
                File::delete($userExistsOrginalFile);
            }//if user uploaded success
        }//if file uploaded success


        $gallery->photo_album_id = $request->photo_album_id;
        $gallery->center_id = Auth::user()->center_id;
        $gallery->name = $request->name;
        $gallery->order = $request->order;
        $gallery->status = $request->status;


        if ($photoName !== FALSE) {
            $gallery->photo = $photofilename;
            $gallery->thumb = $photofilename;
        }
        if ($gallery->save()) {
            if ($request->order != $presentOrder) {
                Helper :: updateOrder($this->controller, $request->order, $gallery->id, $presentOrder);
            }
            Session::flash('success', __('label.GALLERY') . __('label.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('gallery');
        } else {
            Session::flash('error', __('label.GALLERY') . __('label.COUD_NOT_BE_UPDATED'));
            return Redirect::to('gallery/' . $id . '/edit');
        }
    }

    public function destroy($id) {

        // delete user table
        $gallery = Gallery::where('id', '=', $id)->first();
        $userExistsOrginalFile = public_path() . '/uploads/gallery/originalImage/' . $gallery->photo;
        if (file_exists($userExistsOrginalFile)) {
            File::delete($userExistsOrginalFile);
        }//if user uploaded success

        $userExistsThumbnailFile = public_path() . '/uploads/gallery/thumb/' . $gallery->thumb;
        if (file_exists($userExistsThumbnailFile)) {
            File::delete($userExistsThumbnailFile);
        }//if user uploaded success

        if ($gallery->delete()) {
            Helper :: deleteOrder($this->controller, $gallery->order);
            Session::flash('error', __('label.GALLERY') . __('label.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('gallery');
        } else {
            Session::flash('error', __('label.GALLERY') . __('label.COULD_NOT_BE_DELETED'));
            return Redirect::to('gallery');
        }
    }

}
