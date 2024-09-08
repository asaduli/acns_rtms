<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class BatchController extends Controller
{

    public function index(Request $request)
    {

        //passing param for custom function
        $qpArr = $request->all();
        $targetArr = Batch::join('training_year', 'training_year.id', '=', 'batches.training_year_id')
            ->select('batches.*', 'training_year.name as training_year_name')
            ->orderBy('batches.id', 'asc');

        //begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('name', 'LIKE', '%' . $searchText . '%');
            });
        }
        //end filtering
        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/batch?page=' . $page);
        }

        return view('batch.index')->with(compact('targetArr', 'qpArr'));
    }

    public function create(Request $request)
    { //passing param for custom function
        $qpArr = $request->all();
        $trainingYearList = array('0' => __('label.SELECT_TRAINING_YEAR_OPT')) + TrainingYear::orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        return view('batch.create')->with(compact('qpArr', 'trainingYearList'));
    }

    public function store(Request $request)
    {

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
        //end back same page after update
        $messages = array(
            'name.required' => 'The Batch ID field is required.',
        );
        $validator = Validator::make($request->all(), [
            'training_year_id' => 'required|not_in:0',
            'name' => 'required',
            'initial_date' => 'required|date',
            'total_wt' => 'required|numeric',
            'planned_rect' => 'required|numeric',
            'daily_period' => 'required|integer|min:1',
            'termination_date' => 'required|date|after_or_equal:initial_date',
            'no_of_weeks' => 'required',
        ], $messages);

        if ($validator->fails()) {
            return redirect('batch/create' . $pageNumber)
                ->withInput()
                ->withErrors($validator);
        }

        $target = new Batch;
        $target->training_year_id = $request->training_year_id;
        $target->name = $request->name;
        $target->total_wt = $request->total_wt;
        $target->planned_rect = $request->planned_rect;
        $target->daily_period = $request->daily_period;
        $target->initial_date = $request->initial_date;
        $target->termination_date = $request->termination_date;
        $target->no_of_weeks = $request->no_of_weeks;
        $target->short_info = $request->short_info;

        if ($target->save()) {
            Session::flash('success', __('label.RECRUIT_BATCH_CREATED_SUCCESSFULLY'));
            return redirect('batch');
        } else {
            Session::flash('error', __('label.RECRUIT_BATCH_COULD_NOT_BE_CREATED'));
            return redirect('batch/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id)
    {
        $target = Batch::find($id);

        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('batch');
        }

        //passing param for custom function
        $qpArr = $request->all();
        $trainingYearList = array('0' => __('label.SELECT_TRAINING_YEAR_OPT')) + TrainingYear::orderBy('year', 'asc')->pluck('name', 'id')->toArray();
        return view('batch.edit')->with(compact('target', 'trainingYearList', 'qpArr'));
    }

    public function update(Request $request, $id)
    {
        $target = Batch::find($id);

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update

        $messages = array(
            'name.required' => 'The Batch ID field is required.',
        );
        $validator = Validator::make($request->all(), [
            'training_year_id' => 'required|not_in:0',
            'name' => 'required',
            'initial_date' => 'required|date',
            'total_wt' => 'required|numeric',
            'planned_rect' => 'required|numeric',
            'daily_period' => 'required|integer|min:1',
            'termination_date' => 'required|date|after_or_equal:initial_date',
            'no_of_weeks' => 'required',
        ], $messages);

        if ($validator->fails()) {
            return redirect('batch/' . $id . '/edit' . $pageNumber)
                ->withInput()
                ->withErrors($validator);
        }

        $target->training_year_id = $request->training_year_id;
        $target->name = $request->name;
        $target->total_wt = $request->total_wt;
        $target->planned_rect = $request->planned_rect;
        $target->daily_period = $request->daily_period;
        $target->initial_date = $request->initial_date;
        $target->termination_date = $request->termination_date;
        $target->no_of_weeks = $request->no_of_weeks;
        $target->short_info = $request->short_info;

        if ($target->save()) {
            Session::flash('success', __('label.RECRUIT_BATCH_UPDATED_SUCCESSFULLY'));
            return redirect('batch' . $pageNumber);
        } else {
            Session::flash('error', __('label.RECRUIT_BATCH_COULD_NOT_BE_UPDATED'));
            return redirect('batch/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id)
    {
        $target = Batch::find($id);

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }

        //Check Dependency before deletion
        $dependencyArr = [
              'CourseReport' => 'batch_id'
            , 'EventMarkingLock' => 'batch_id', 'EventWtDistr' => 'batch_id'
            , 'Marking' => 'batch_id', 'ObservationMarking' => 'batch_id', 'ObservationWtDistr' => 'batch_id'
            , 'ParticularMarkingLock' => 'batch_id', 'ParticularWtDistr' => 'batch_id'
            , 'SquadToBatch' => 'batch_id', 'RctState' => 'batch_id', 'Recruit' => 'batch_id'
            , 'RecruitToSquad' => 'batch_id', 'RecruitToTrade' => 'batch_id'
            , 'ModuleWtDistr' => 'batch_id', 'TermToBatch' => 'batch_id'
            , 'TermToEvent' => 'batch_id', 'TermToParticular' => 'batch_id'
        ];


        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('batch' . $pageNumber);
            }
        }

        if ($target->delete()) {
            Session::flash('error', __('label.RECRUIT_BATCH_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.RECRUIT_BATCH_COULD_NOT_BE_DELETED'));
        }
        return redirect('batch' . $pageNumber);
    }

    public function filter(Request $request)
    {
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to('batch?' . $url);
    }

    // public function close(Request $request)
    // {

    //     $target = Batch::find($request->id);
    //     if (empty($target)) {
    //         return Response::json(array('success' => false, 'message' => __('label.INVALID_DATA_ID')), 401);
    //     }
    //     //dependency check

    //      $closeTermInfo = TermToBatch::where('batch_id',$request->id)->where('center_id',1)->where('status','2')->select(DB::raw('count(*) as term_count'))->pluck('term_count')->first();

    //     //end dependency check

    //     if($closeTermInfo != 2){
    //         return Response::json(array('success' => false, 'message' => __('label.SINCE_TERM_NOT_CLOSED_YET_BATCH_COULD_NOT_BE_CLOSED')), 401);
    //     }
    //     else{
    //         $target->status = '2';

    //         if ($target->save()) {
    //             return Response::json(['success' => true, 'message' => $target->name . ' ' . __('label.HAS_BEEN_CLOSED')], 200);
    //         } else {
    //             return Response::json(array('success' => false, 'message' => __('label.BATCH_COULD_NOT_BE_CLOSED')), 401);
    //         }

    //     }


    // }

    public function changeStatus(Request $request) {

        $batch = Batch::where('id', $request->id)->first();

        if ($request->status == '1') {
            $activeBatch = Batch::where('status', '1')->first();
            if ($activeBatch) {
                return Response::json(array('success' => false, 'message' => $activeBatch->name . ' ' . __('label.IS_ALREADY_ACTIVE')), 401);
            } else {
                $batch->status = $request->status;
                if ($batch->save()) {
                    return Response::json(['success' => true, 'message' => $batch->name . ' ' . __('label.HAS_BEEN_ACTIVATED')], 200);
                } else {
                    return Response::json(['success' => false, 'message' => __('label.COULD_NOT_BE_ACTIVATED')], 401);
                }
            }
        } else {
            $batch->status = $request->status;
            if ($batch->save()) {
                return Response::json(['success' => true, 'message' => $batch->name . ' ' . __('label.HAS_BEEN_CLOSED')], 200);
            } else {
                return Response::json(['success' => false, 'message' => __('label.COURSE_COULD_NOT_BE_CLOSED')], 401);
            }
        }
    }
}
