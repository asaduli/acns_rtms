<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\DocumentCategory;
use App\Models\Document;
use App\Models\Fmn;
use App\Models\Bde;
use App\Models\Unit;
use App\Models\User;
use Session;
use Response;
use Redirect;
use Auth;
use File;
use Input;
use URL;
use Hash;
use DB;
use Illuminate\Http\Request;

class DocumentController extends Controller {

    public function index(Request $request) {

        $nameArr = Document::select('title')->where('status', '1')->orderBy('docu_cat_id', 'asc')->get();
        $documentCatList = array('0' => __('label.SELECT_DOCU_CAT_OPT')) + DocumentCategory::where('status', '1')->pluck('name', 'id')->toArray();

        //passing param for custom function
        $qpArr = $request->all();
        $targetArr = Document::join('document_category', 'document_category.id', '=', 'document.docu_cat_id')
                ->select('document.*', 'document_category.name as document_category_name')
                // ->where('document.center_id',Auth::user()->center_id);
               ;
        if(Auth::user()->group_id != 5){
                $targetArr = $targetArr->where('document.status','1');
        }
        //begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('document.title', 'LIKE', '%' . $searchText . '%');
            });
        }

        if (!empty($request->docu_cat_id)) {
            $targetArr->where('document.docu_cat_id', $request->docu_cat_id);
        }

        //end filtering
        $targetArr = $targetArr->orderBy('document.docu_cat_id', 'asc')->paginate(Session::get('paginatorCount'));


        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/user?page=' . $page);
        }
        return view('document.index')->with(compact('qpArr', 'targetArr', 'nameArr', 'documentCatList'));
    }

    public function create(Request $request) {
        //passing param for custom function
        $qpArr = $request->all();
        $documentCatList = array('0' => __('label.SELECT_DOCU_CAT_OPT')) + DocumentCategory::where('status', '1')->pluck('name', 'id')->toArray();
        return view('document.create')->with(compact('qpArr', 'documentCatList'));
    }

    public function store(Request $request) {

        //passing param for custom function
        // dd($request->all());
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];

        $rules = [
            'docu_cat_id' => 'required|not_in:0',
            'title' => 'required|unique:document',
            'attachement' => 'required',
        ];

        $messages = array(
            'docu_cat_id.required' => __('label.DOCU_CAT_REQUIRED'),
            'docu_cat_id.not_in' => __('label.DOCU_CAT_INVALID'),
        );

        if (!empty($request->attachement)) {
            $rules['attachement'] = 'mimes:pdf,doc';
        }
        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('document/create' . $pageNumber)
                            ->withInput(Input::except('attachement'))
                            ->withErrors($validator);
        }

        //file upload
        $file = $request->file('attachement');
        if (!empty($file)) {
            $fileName = uniqid() . "_" . Auth::user()->id . "." . $file->getClientOriginalExtension();
            $uploadSuccess = $file->move('public/uploads/document', $fileName);
        }

        $target = new Document;
        $target->center_id = Auth::user()->center_id;
        $target->docu_cat_id = $request->docu_cat_id;
        $target->title = $request->title;
        $target->description = $request->description;
        $target->attachement = !empty($fileName) ? $fileName : '';
        $target->status = $request->status;

        if ($target->save()) {
            Session::flash('success', __('label.DOCUMENT_CREATED_SUCCESSFULLY'));
            return redirect('document');
        } else {
            Session::flash('error', __('label.DOCUMENT_COULD_NOT_BE_CREATED'));
            return redirect('document/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id) {
        $qpArr = $request->all();
        $target = Document::find($id);
        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('document');
        }
        $documentCatList = array('0' => __('label.SELECT_DOCU_CAT_OPT')) + DocumentCategory::where('status', '1')->pluck('name', 'id')->toArray();
        return view('document.edit')->with(compact('target', 'qpArr', 'documentCatList'));
    }

    public function update(Request $request, $id) {

        $target = Document::find($id);
    // dd($request->all());
        $previousFileName = $target->attachement;

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update

        $rules = [
            'docu_cat_id' => 'required|not_in:0',
            'title' => 'required|unique:document,title,' . $id,
            'attach_file' => 'required',
        ];
        $messages = array(
            'docu_cat_id.required' => __('label.DOCU_CAT_REQUIRED'),
            'docu_cat_id.not_in' => __('label.DOCU_CAT_INVALID'),
        );

        if (!empty($request->attachement)) {
            $rules['attach_file'] = 'required|file|mimes:pdf,doc|max:4096';
        }
        $validator = Validator::make($request->all(), $rules, $messages);

        // dd($request->all());

        if ($validator->fails()) {

            // dd($validator);

            return redirect('document/' . $id . '/edit' . $pageNumber)
                            ->withInput($request->all)
                            ->withErrors($validator);
        }

        $file = $request->file('attach_file');

        // if (!empty($request->attach_file)) {
        //     $prevfileName = 'public/uploads/document/' . $target->attachement;

        //     if (File::exists($prevfileName)) {
        //         File::delete($prevfileName);
        //     }
        // }

        // $file = $request->file('attach_file');
        // if (!empty($file)) {
        //     $fileName = uniqid() . "_" . Auth::user()->id . "." . $file->getClientOriginalExtension();
        //     $uploadSuccess = $file->move('public/uploads/document', $fileName);
        // }



        if (!empty($file)) {

            $prevfileName = 'public/uploads/document/'. $target->attachement;
            //delete previous file
            if (File::exists($prevfileName)) {
                File::delete($prevfileName);
            }

            $fileName = uniqid() . "_" . Auth::user()->id . "." . $file->getClientOriginalExtension();
            $fileOriginalName = $file->getClientOriginalName();
            $file->move('public/uploads/document/', $fileName);
        }


        $target->center_id = Auth::user()->center_id;
        $target->docu_cat_id = $request->docu_cat_id;
        $target->title = $request->title;
        $target->description = $request->description;

        $target->attachement = !empty($fileName) ? $fileName : $request->attach_file;

        // if (!empty($fileName)) {
        //     $target->attachement = $fileName;
        // }
        $target->status = $request->status;

        if ($target->save()) {
            Session::flash('success', __('label.DOCUMENT_UPDATE_SUCCESSFULLY'));
            return redirect('document' . $pageNumber);
        } else {
            Session::flash('error', __('label.DOCUMENT_COULD_NOT_BE_UPDATE'));
            return redirect('document/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id) {
        $target = Document::find($id);
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update
        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }
        $fileName = 'public/uploads/document/' . $target->attachement;
        if (File::exists($fileName)) {
            File::delete($fileName);
        }
        if ($target->delete()) {
            Session::flash('error', __('label.DOCUMENT_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.DOCUMENT_COULD_NOT_BE_DELETED'));
        }
        return redirect('document' . $pageNumber);
    }

    public function download(Request $request, $id) {
        $target = Document::find($id);
        if (!empty($target->attachement)) {
            $file = public_path() . '/uploads/document/' . $target->attachement;
            return Response::download($file, $target->attachement);
        } else {
            Session::flash('error', __('label.ATTACHED_FILE_CAN_NOT_FIND'));
            return Redirect::to('document');
        }
    }

    public function filter(Request $request) {
        $url = 'fil_search=' . $request->fil_search.'&docu_cat_id=' . $request->docu_cat_id;
        return Redirect::to('document?' . $url);
    }

}
