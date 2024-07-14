<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\MajorEvent;
use Redirect;
use Session;
use Illuminate\Http\Request;

class MajorEventController extends Controller {

    private $controller = 'MajorEvent';

    public function index(Request $request) {

        $nameArr = MajorEvent::select('name')->get();

        //passing param for custom function
        $qpArr = $request->all();

        $targetArr = MajorEvent::select('*');

        //begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('major_event.name', 'LIKE', '%' . $searchText . '%');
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
            return redirect('/majorEvent?page=' . $page);
        }


        return view('majorEvent.index')->with(compact('targetArr', 'qpArr', 'nameArr'));
    }

    public function create(Request $request) { //passing param for custom function
        $qpArr = $request->all();
        return view('majorEvent.create')->with(compact('qpArr'));
    }

    public function store(Request $request) {
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
        //end back same page after update

        $validator = Validator::make($request->all(), [
                    'name' => 'required',
                    'from_date' => 'required|date'
        ]);

        if ($validator->fails()) {
            return redirect('majorEvent/create' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }

        $target = new MajorEvent;
        $target->name = $request->name;
        $target->from_date = $request->from_date;
        $target->to_date = $request->to_date;
        $target->status = $request->status;

        if ($target->save()) {
            Session::flash('success', __('label.MAJOR_EVENT_CREATED_SUCCESSFULLY'));
            return redirect('majorEvent');
        } else {
            Session::flash('error', __('label.MAJOR_EVENT_COULD_NOT_BE_CREATED'));
            return redirect('majorEvent/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id) {
        $target = MajorEvent::find($id);

        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('majorEvent');
        }

        //passing param for custom function
        $qpArr = $request->all();
        return view('majorEvent.edit')->with(compact('target', 'qpArr'));
    }

    public function update(Request $request, $id) {
        $target = MajorEvent::find($id);
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update

        $validator = Validator::make($request->all(), [
                    'name' => 'required',
                    'from_date' => 'required|date'
        ]);

        if ($validator->fails()) {
            return redirect('majorEvent/' . $id . '/edit' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }

        $target->name = $request->name;
        $target->from_date = $request->from_date;
        $target->to_date = $request->to_date;
        $target->status = $request->status;

        if ($target->save()) {
            Session::flash('success', __('label.MAJOR_EVENT_UPDATED_SUCCESSFULLY'));
            return redirect('majorEvent' . $pageNumber);
        } else {
            Session::flash('error', __('label.MAJOR_EVENT_COULD_NOT_BE_UPDATED'));
            return redirect('majorEvent/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id) {
        $target = MajorEvent::find($id);

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }

        if ($target->delete()) {
            Session::flash('error', __('label.MAJOR_EVENT_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.MAJOR_EVENT_COULD_NOT_BE_DELETED'));
        }
        return redirect('majorEvent' . $pageNumber);
    }

    public function filter(Request $request) {
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to('majorEvent?' . $url);
    }

}
