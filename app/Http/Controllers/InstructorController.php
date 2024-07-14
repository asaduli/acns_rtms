<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Grade;
use App\Models\Instructor;
use App\Models\InstructorGrade;
use App\Models\InstructorGradeMks;
use App\Models\InstructorTrait;
use App\Models\InstructorTraitMarkingLock;
use App\Models\InstructorTraitMks;
use App\Models\InstructorTraitWtSetup;
use App\Models\Rank;
use App\Models\RecruitBatch;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Psy\VersionUpdater\Installer;

class InstructorController extends Controller
{
    //

    public function index(Request $request)
    {


        //passing param for custom function

        $qpArr = $request->all();



        $batchList = array('0' => __('label.SELECT_BATCH_OPT')) + RecruitBatch::orderBy('id', 'asc')
            ->where('status', '1')
            ->pluck('name', 'id')->toArray();
        $rankList = array('0' => __('label.SELECT_RANK_OPT')) + Rank::orderBy('order', 'asc')->where('status', '1')->pluck('code', 'id')->toArray();

        $targetArr = Instructor::join('rank', 'rank.id', 'instructors.rank_id')
            ->join('districts', 'districts.id', 'instructors.district_id')
            ->leftJoin('instructor_to_batch', 'instructors.id', 'instructor_to_batch.instructor_id')
            ->leftJoin('recruit_batch','recruit_batch.id','instructor_to_batch.batch_id')
            ->select('instructors.*', 'rank.code AS rank', 'districts.name AS district','recruit_batch.name as batch_name','recruit_batch.id as batch_id');



        //begin filtering
        $searchText = $request->fil_search;

        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('instructors.first_name', 'LIKE', '%' . $searchText . '%')
                    ->orWhere('instructors.last_name', 'LIKE', '%' . $searchText . '%');
            });
        }

        if (!empty($request->fil_batch_id)) {
            $targetArr = $targetArr->where('recruit_batch.id', $request->fil_batch_id);
        }
        if (!empty($request->fil_rank_id)) {
            $targetArr = $targetArr->where('rank.id', $request->fil_rank_id);
        }


        //end filtering
        //        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));
        $targetArr = $targetArr->get();

        // dd($targetArr);

        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/instructor?page=' . $page);
        }

        $prevGradeMksData =InstructorGradeMks::when($request->fil_batch_id,function($query,$batchId){
            $query->where('batch_id',$batchId);
           })->pluck('assessment_status','instructor_id')->toArray();

         $prevTraitMksData  = InstructorTraitMks::when($request->fil_batch_id,function($query,$batchId){
            $query->where('batch_id',$batchId);

         })->pluck('mks','instructor_id')->toArray();

    
         $traitLockData = InstructorTraitMarkingLock::when($request->fil_batch_id,function($query,$batchId){
            $query->where('batch_id',$batchId);

         })->pluck('status','instructor_id'
         )->toArray();


        return view('instructor.index')->with(compact('qpArr', 'targetArr', 'batchList', 'rankList','prevGradeMksData','prevTraitMksData','traitLockData'));
    }

    public function create(Request $request)
    {
        // Security Check *************** access superAdmn / admin
        if (Auth::user()->group_id != 3) {
            return redirect('dashboard');
        }
        // End Security Check
        //passing param for custom function
        $qpArr = $request->all();


        $rankList = array('0' => __('label.SELECT_RANK_OPT')) + Rank::orderBy('order', 'asc')
            ->where('status', '1')
            ->pluck('code', 'id')->toArray();

        $districtList  = array('0' => __('label.SELECT_DISTRICT_OPT'))  + District::pluck('name', 'id')->toArray();



        return view('instructor.create')->with(compact('qpArr', 'rankList', 'districtList',));
    }

    public function store(Request $request)
    {

        // Security Check *************** access superAdmn 
        if (Auth::user()->group_id != 3) {
            return redirect('dashboard');
        }
        // End Security Check
        //passing param for custom function
        $qpArr = $request->all();

        // dd($qpArr);


        $pageNumber = $qpArr['filter'];

        $rules = [
            'rank_id' => 'required|not_in:0',
            'first_name' => 'required',
            'last_name' => 'required',
            'personal_no' => 'required',
            'date_of_birth' => 'required|date',
            'district_id' => 'required|not_in:0',
        ];

        if (!empty($request->photo)) {
            $rules['photo'] = 'max:250|mimes:jpeg,png,jpg';
        }



        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {

            return redirect('instructor/create' . $pageNumber)
                ->withInput(Input::except('photo',))
                ->withErrors($validator);
        }


        //file upload
        $file = $request->file('photo');
        if (!empty($file)) {
            $fileName = uniqid() . "_" . Auth::user()->id . "." . $file->getClientOriginalExtension();
            $uploadSuccess = $file->move('public/uploads/instructor', $fileName);
        }

        $target = new Instructor;

        $target->center_id = 1;
        $target->rank_id = $request->rank_id;
        $target->first_name = $request->first_name;
        $target->last_name = $request->last_name;
        $target->date_of_birth = $request->date_of_birth;
        $target->personal_no = $request->personal_no;
        $target->email = $request->email;
        $target->phone = $request->phone;
        $target->photo = !empty($fileName) ? $fileName : '';
        $target->district_id = $request->district_id;
        $target->detail_address = $request->detail_address;
        $target->status = $request->status;
        if ($target->save()) {
            Session::flash('success', __('label.INSTRUCTOR_CREATED_SUCCESSFULLY'));
            return redirect('instructor');
        } else {
            Session::flash('error', __('label.INSTRUCTOR_COULD_NOT_BE_CREATED'));
            return redirect('instructor/create' . $pageNumber);
        }
    }
    public function edit(Request $request, $id)
    {
        // Security Check *************** access superAdmn / admin
        if (Auth::user()->group_id != 3) {
            return redirect('dashboard');
        }
        // End Security Check

        $qpArr = $request->all();
        $target = Instructor::find($id);
        $userNameArr = User::select('users.full_name')->where('status', '1')->orderBy('id', 'desc')->get();

        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('instructor');
        }

        $rankList = array('0' => __('label.SELECT_RANK_OPT')) + Rank::orderBy('order', 'asc')->where('status', '1')->pluck('code', 'id')->toArray();

        $districtList  = array('0' => __('label.SELECT_DISTRICT_OPT'))  + District::pluck('name', 'id')->toArray();

        return view('instructor.edit')->with(compact('target', 'qpArr', 'rankList', 'districtList'));
    }

    public function update(Request $request, $id)
    {
        // Security Check *************** access superAdmn / admin
        if (Auth::user()->group_id != 3) {
            return redirect('dashboard');
        }
        // End Security Check

        $target = Instructor::find($id);
        $previousFileName = $target->photo;

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update


        $rules = [
            'rank_id' => 'required|not_in:0',
            'first_name' => 'required',
            'last_name' => 'required',
            'personal_no' => 'required',
            'date_of_birth' => 'required|date',
            'district_id' => 'required|not_in:0',
        ];

        $validator = Validator::make($request->all(), $rules);


        if (!empty($request->photo)) {
            $validator->photo = 'max:1024|mimes:jpeg,png,gif,jpg';
        }

        if ($validator->fails()) {
            return redirect('instructor/' . $id . '/edit' . $pageNumber)
                ->withInput($request->all)
                ->withErrors($validator);
        }

        if (!empty($request->photo)) {
            $prevfileName = 'public/uploads/instructor/' . $target->photo;

            if (File::exists($prevfileName)) {
                File::delete($prevfileName);
            }
        }

        $file = $request->file('photo');
        if (!empty($file)) {
            $fileName = uniqid() . "_" . Auth::user()->id . "." . $file->getClientOriginalExtension();
            $uploadSuccess = $file->move('public/uploads/instructor', $fileName);
            //            echo '<pre>';print_r($fileName);exit;
        }


        $target->center_id = 1;
        $target->rank_id = $request->rank_id;
        $target->first_name = $request->first_name;
        $target->last_name = $request->last_name;
        $target->date_of_birth = $request->date_of_birth;
        $target->personal_no = $request->personal_no;
        $target->email = $request->email;
        $target->phone = $request->phone;
        $target->photo = !empty($fileName) ? $fileName : '';
        $target->district_id = $request->district_id;
        $target->detail_address = $request->detail_address;
        $target->status = $request->status;


        if ($target->save()) {
            Session::flash('success', __('label.INSTRUCTOR_UPDATED_SUCCESSFULLY'));
            return redirect('instructor' . $pageNumber);
        } else {
            Session::flash('error', __('label.INSTRUCTOR_COULD_NOT_BE_UPDATED'));
            return redirect('instructor/' . $id . '/edit' . $pageNumber);
        }
    }


    public function filter(Request $request)
    {

        $url = 'fil_search=' . $request->fil_search . '&fil_batch_id=' . $request->fil_batch_id . '&fil_rank_id=' . $request->fil_rank_id;
        return Redirect::to('instructor?' . $url);
    }

    public function destroy(Request $request, $id)
    {


        $target = Instructor::findorFail($id);

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }
       // Check Dependency before deletion
        $dependencyArr = ['InstructorGradeMks' => 'instructor_id', 'InstructorTraitMks' => 'instructor_id'
            , 'InstructorTraitMarkingLock' => 'instructor_id'];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('instructor' . $pageNumber);
            }
        }
        //


        $fileName = 'public/uploads/instructor/' . $target->photo;
        if (File::exists($fileName)) {
            File::delete($fileName);
        }

        if ($target->delete()) {
            Session::flash('error', __('label.INSTRUCTOR_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.INSTRUCTOR_COULD_NOT_BE_DELETED'));
        }
        return redirect('instructor' . $pageNumber);
    }


    public function instructorProfile(Request $request, $id)
    {

        $instructorId = $id;

        $target =  Instructor::join('rank', 'rank.id', 'instructors.rank_id')
            ->join('districts', 'districts.id', 'instructors.district_id')
            ->select('instructors.*', 'rank.code AS rank', 'districts.name AS district')
            ->where('instructors.id', $instructorId)->first();

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
            return redirect('dashboard');
        }

        return view('instructor.instructorProfile')->with(compact('target'));
    }

    public function instrAssmt(Request $request){

        $instructorId = $request->instr_id;
        $batchId= isset($request->batch_id) ? $request->batch_id:null;

        $target =  Instructor::join('rank', 'rank.id', 'instructors.rank_id')
            ->join('districts', 'districts.id', 'instructors.district_id')
            ->select('instructors.*', 'rank.code AS rank', 'districts.name AS district')
            ->where('instructors.id', $instructorId)->first();

         //get grade list 
        $gradeList =InstructorGrade::where('status','1')->orderBy('order','desc')->pluck('name','id')->toArray();
        
        //get previous GradeMks Data
        $previousGradeMksData = InstructorGradeMks::where('instructor_id',$instructorId)->where('batch_id',$batchId)->first();

       
        //get trait list
        $traitList =InstructorTrait::where('status',1)->orderBy('order','asc')->pluck('name','id')->toArray();


        //get trait previous wt value
        $previousTraitMksData = InstructorTraitMks::where('instructor_id',$instructorId)->where('batch_id',$batchId)->get()->keyBy('trait_id');


        //calculating total wt using collection method 
        $prevTraitTotal =  $previousTraitMksData->sum('mks');

        //get average trait wt using collection method
        $prevTraitAvg =  $previousTraitMksData->avg('mks');



        $traitWtSetupData = InstructorTraitWtSetup::where('batch_id',$batchId)->first();

        //get lock status

        $traitLockStatus = InstructorTraitMarkingLock::where('instructor_id',$instructorId)->where('batch_id',$batchId)->first();

  

        $view = view('instructor.instrAssmt', compact('target','gradeList','previousGradeMksData','traitList','previousTraitMksData','prevTraitTotal','prevTraitAvg','traitLockStatus','traitWtSetupData','batchId'))->render();
        return response()->json(['html' => $view]);
    }
}
