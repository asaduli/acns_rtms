<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\PhotoAlbum;
use App\Models\Division;
use App\Models\Subject;
use App\Models\DivisionToSubject;
use Session;
use Redirect;
use Auth;
use File;
use URL;
use Helper;
use Hash;
use DB;
use Image;
use Response;
use Input;
use Illuminate\Http\Request;

class PhotoAlbumController extends Controller
{

    public function index(Request $request)
    {
        $qpArr = $request->all();
        $targetArr = PhotoAlbum::select('photo_album.*')
            // ->where('photo_album.center_id', Auth::user()->center_id)
            ->paginate(Session::get('paginatorCount'));
        return view('photoAlbum.index')->with(compact('qpArr', 'targetArr'));
    }

    public function create(Request $request)
    {
        $qpArr = $request->all();
        return view('photoAlbum.create')->with(compact('qpArr'));
    }

    public function store(Request $request)
    {
        $rules = array(
            'title' => 'required',
            'cover_photo' => 'required',
        );
        if ($request->hasFile('cover_photo')) {
            $rules['cover_photo'] = 'max:2048|mimes:jpeg,png,gif,jpg';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return Redirect::to('photoAlbum/create')
                ->withErrors($validator)
                ->withInput(Input::except('cover_photo'));
        }

        //photoAlbum photo upload
        $photoUpload = TRUE;
        $photoName = FALSE;
        if ($request->hasFile('cover_photo')) {
            $file = $request->file('cover_photo');
            $fileExtension = $file->getClientOriginalExtension();
            $photofilename = uniqid() . '.' . $fileExtension;


            $image_resize = Image::make($file->path());
            $destinationPath = public_path() . '/uploads/photoAlbum/';
            if (!File::isDirectory($destinationPath)) {
                $isDir = File::makeDirectory($destinationPath, 0755, true, true);
            }
            $image_resize->resize(350, 233);
            $uploadSuccess = $image_resize->save($destinationPath . $photofilename);

            if ($uploadSuccess) {
                $photoName = TRUE;
            } else {
                $photoUpload = FALSE;
            }
        }

        if ($photoUpload === FALSE) {
            Session::flash('error', 'Photo Coul\'d not be uploaded');
            return Redirect::to('photoAlbum/create')
                ->withInput($request->all());
        }



        $photoAlbum = new PhotoAlbum;
        $photoAlbum->center_id = 1 ;
        $photoAlbum->title = $request->title;
        $photoAlbum->description = $request->description;
        $photoAlbum->status = $request->status;
        if ($photoName !== FALSE) {
            $photoAlbum->cover_photo = $photofilename;
        }

        if ($photoAlbum->save()) {
            Session::flash('success', __('label.PHOTO_ALBUM') . __('label.HAS_BEEN_CREATED_SUCESSFULLY'));
            return Redirect::to('photoAlbum');
        } else {
            Session::flash('error', __('label.PHOTO_ALBUM') . __('label.COULD_NOT_BE_CREATED_SUCESSFULLY'));
        }
    }

    public function edit(Request $request, $id)
    {
        // get the photoAlbum
        $qpArr = $request->all();
        $photoAlbum = PhotoAlbum::find($id);
        return view('photoAlbum.edit')->with(compact('qpArr', 'photoAlbum'));
    }

    public function update(Request $request, $id)
    {

        // validate
        $rules = array(
            'title' => 'required',

        );
        if ($request->hasFile('cover_photo')) {
            $rules['cover_photo'] = 'max:2048|mimes:jpeg,png,gif,jpg';
        }

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return Redirect::to('photoAlbum/' . $id . '/edit')
                ->withErrors($validator)
                ->withInput(Input::except('cover_photo'));
        }


        //photoAlbum photo upload
        $photoUpload = TRUE;
        $photoName = FALSE;
        if ($request->hasFile('cover_photo')) {
            $file = $request->file('cover_photo');
            $fileExtension = $file->getClientOriginalExtension();
            $photofilename = uniqid() . '.' . $fileExtension;

            $image_resize = Image::make($file->path());
            $destinationPath = public_path() . '/uploads/photoAlbum/';
            if (!File::isDirectory($destinationPath)) {
                $isDir = File::makeDirectory($destinationPath, 0755, true, true);
            }
            $image_resize->resize(350, 233);
            $uploadSuccess = $image_resize->save($destinationPath . $photofilename);


            if ($uploadSuccess) {
                $photoName = TRUE;
            } else {
                $photoUpload = FALSE;
            }
        }

        if ($photoUpload === FALSE) {
            Session::flash('error', 'Photo Coul\'d not be uploaded');
            return Redirect::to('photoAlbum/' . $id . '/edit')
                ->withInput(Input::except(array('cover_photo')));
        }

        $photoAlbum = PhotoAlbum::find($id);

        if ($photoName !== FALSE) {

            $userExistsOrginalFile = 'public/uploads/photoAlbum/' . $photoAlbum->cover_photo;
            if (file_exists($userExistsOrginalFile)) {
                File::delete($userExistsOrginalFile);
            } //if user uploaded success
        } //if file uploaded success

        $photoAlbum->center_id = 1 ;
        $photoAlbum->title = $request->title;
        $photoAlbum->description = $request->description;
        $photoAlbum->status = $request->status;

        if ($request->hasFile('cover_photo')) {
            if ($photoName !== FALSE) {
                $photoAlbum->cover_photo = $photofilename;
            }
        }

        if ($photoAlbum->save()) {
            Session::flash('success', __('label.PHOTO_ALBUM') . __('label.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('photoAlbum');
        } else {
            Session::flash('error', __('label.PHOTO_ALBUM') . __('label.COUD_NOT_BE_UPDATED'));
            return Redirect::to('photoAlbum/' . $id . '/edit');
        }
    }

    public function destroy($id)
    {
        // delete user table
        $photoAlbum = PhotoAlbum::where('id', '=', $id)->first();
        $userExistsOrginalFile = 'public/uploads/photoAlbum/' . $photoAlbum->cover_photo;
        if (file_exists($userExistsOrginalFile)) {
            File::delete($userExistsOrginalFile);
        } //if user uploaded success

        if ($photoAlbum->delete()) {
            Session::flash('error', __('label.PHOTO_ALBUM') . __('label.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('photoAlbum');
        } else {
            Session::flash('error', __('label.PHOTO_ALBUM') . __('label.COULD_NOT_BE_DELETED'));
            return Redirect::to('photoAlbum');
        }
    }
}
