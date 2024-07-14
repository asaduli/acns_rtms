<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\User; //model class
use App\Models\UserGroup; //model class
use App\Models\Rank; //model class
use App\Models\Appointment; //model class
use App\Models\Center; //model class
use App\Models\Term; //model class
use App\Models\Module; //model class
use App\Models\CourseReport; //model class
use App\Models\EventMarkingLock; //model class
use App\Models\ModuleWtDistr; //model class
use App\Models\ParticularMarkingLock; //model class
use App\Models\PlatoonToBatch; //model class
use App\Models\SubjectWtDistr; //model class
use App\Models\TermToParticular; //model class
use Session;
use Response;
use Redirect;
use Auth;
use Input;
use File;
use URL;
use Hash;
use Illuminate\Http\Request;

class UserController extends Controller {

    public function __construct() {
        Validator::extend('complexPassword', function($attribute, $value, $parameters) {

            $password = $parameters[0];

            if (preg_match('/^\S*(?=\S{8,})(?=\S*[a-z])(?=\S*[!@#$%^&*()])(?=\S*[\d])\S*$/', Input::get('password'))) {
                return true;
            }
            return false;
        });
    }

    public function index(Request $request) {
        // Security Check *************** access superAdmn / admin
        if (Auth::user()->group_id !=3) {
            return redirect('dashboard');
        }
        // End Security Check

        $nameArr = User::select('full_name')->where('status', '1')->orderBy('group_id', 'asc')->get();

        //passing param for custom function

        $qpArr = $request->all();
        // $userPermissionArr = [ '3' => ['1','3', '4', '6', '7', '8', '10', '11', '12','13']]; //Previous Array  
        $userPermissionArr = [ '1','3', '4', '6', '7','8', '10', '11', '12','13','14']; 

        $groupList = UserGroup::select('user_group.id', 'user_group.name as user_group_name')
                                    ->whereIn('user_group.id', $userPermissionArr)
                                    ->orderBy('user_group.order', 'asc')
                                    ->pluck('user_group_name','user_group.id')
                                    ->prepend( __('label.SELECT_USER_GROUP_OPT'),'0');


        $rankList = array('0' => __('label.SELECT_RANK_OPT')) + Rank::orderBy('order', 'asc')
                                                                    ->where('status', '1')
                                                                    ->pluck('code', 'id')->toArray();
        $appointmentList = array('0' => __('label.SELECT_APPOINTMENT_OPT')) + Appointment::orderBy('order', 'asc')
                                                                                            ->where('status', '1')
                                                                                            ->pluck('code', 'id')->toArray();

        $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + Center::orderBy('order', 'asc')->pluck('name', 'id')->toArray();

        $targetArr = User::with('rank', 'appointment')
                            ->join('user_group', 'user_group.id', '=', 'users.group_id')
                            ->leftJoin('center', 'center.id', '=', 'users.center_id')
                            ->select('user_group.category_id', 'user_group.name as group_name', 'center.name as center_name'
                                    , 'users.group_id', 'users.id', 'users.center_id'
                                    , 'users.full_name', 'users.official_name', 'users.username'
                                    , 'users.personal_no', 'users.rank_id', 'users.appointment_id'
                                    , 'users.photo', 'users.status')
                            ->whereIn('user_group.id', $userPermissionArr)
                            ->orderBy('user_group.order', 'asc');

        //begin filtering
        $searchText = $request->fil_search;

        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('users.full_name', 'LIKE', '%' . $searchText . '%');
            });
        }

        if (!empty($request->fil_group_id)) {
            $targetArr = $targetArr->where('users.group_id', '=', $request->fil_group_id);
        }

        if (!empty($request->fil_rank_id)) {
            $targetArr = $targetArr->where('users.rank_id', '=', $request->fil_rank_id);
        }

        if (!empty($request->fil_appointment_id)) {
            $targetArr = $targetArr->where('users.appointment_id', '=', $request->fil_appointment_id);
        }


        //end filtering


        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/user?page=' . $page);
        }

        return view('user.index')->with(compact('qpArr', 'targetArr', 'groupList'
                                , 'rankList', 'appointmentList', 'nameArr', 'centerList'));
    }

    public function create(Request $request) {
        // Security Check *************** access superAdmn / admin
        if (Auth::user()->group_id != 3) {
            return redirect('dashboard');
        }
        // End Security Check
        //passing param for custom function
        $qpArr = $request->all();

        $userNameArr = User::select('users.full_name')->where('status', '1')->orderBy('id', 'desc')->get();

        $userPermissionArr = ['1', '2', '3', '4', '6','7', '8', '10', '11', '12' ,'13','14'];
        
        $groupList = UserGroup::select('user_group.id', 'user_group.name as user_group_name')
                                ->whereIn('user_group.id', $userPermissionArr)
                                ->orderBy('user_group.order', 'asc')
                                ->pluck('user_group_name','user_group.id')
                                ->prepend( __('label.SELECT_USER_GROUP_OPT'),'0');


        $rankList = array('0' => __('label.SELECT_RANK_OPT')) + Rank::orderBy('order', 'asc')
                                                                    ->where('status', '1')
                                                                    ->pluck('code', 'id')->toArray();

        $appointmentList = array('0' => __('label.SELECT_APPOINTMENT_OPT')) + Appointment::orderBy('order', 'asc')
                                                                                            ->where('status', '1')
                                                                                            ->pluck('code', 'id')->toArray();


        return view('user.create')->with(compact('qpArr', 'groupList', 'userNameArr'
                                , 'rankList', 'appointmentList'));
    }

    public function store(Request $request) {
        // Security Check *************** access superAdmn / admin
        if (Auth::user()->group_id != 3) {
            return redirect('dashboard');
        }
        // End Security Check
        //passing param for custom function
        $qpArr = $request->all();

        // dd($qpArr);


        $pageNumber = $qpArr['filter'];

        $rules = [
            'group_id' => 'required|not_in:0',
            'rank_id' => 'required|not_in:0',
            'appointment_id' => 'required|not_in:0',
            'personal_no' => 'required',
            'full_name' => 'required',
            'official_name' => 'required',
            'username' => 'required|unique:users|alpha_dash',
            'password' => 'required|complex_password:,' . $request->password,
            'conf_password' => 'required|same:password',
        ];

        if (!empty($request->photo)) {
            $rules['photo'] = 'max:250|mimes:jpeg,png,jpg';
        }
        // if ($request->group_id >= 4) {
        //     $rules['center_id'] = 'required|not_in:0';
        // }

        $messages = array(
            'password.complex_password' => __('label.WEAK_PASSWORD_FOLLOW_PASSWORD_INSTRUCTION'),
        );

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {

            return redirect('user/create' . $pageNumber)
                            ->withInput(Input::except('photo', 'password', 'conf_password'))
                            ->withErrors($validator);
        }


        //file upload
        $file = $request->file('photo');
        if (!empty($file)) {
            $fileName = uniqid() . "_" . Auth::user()->id . "." . $file->getClientOriginalExtension();
            $uploadSuccess = $file->move('public/uploads/user', $fileName);
        }

        $target = new User;
        $target->group_id = $request->group_id;

        // if ($request->group_id >= 4) {
        //     if (!empty($request->center_id)) {
        //         $target->center_id = $request->center_id;
        //     }
        // } else {
        //     $target->center_id = null;
        // }
        $target->center_id = 1;
        $target->rank_id = $request->rank_id;
        $target->appointment_id = $request->appointment_id;
        $target->personal_no = $request->personal_no;
        $target->full_name = $request->full_name;
        $target->official_name = $request->official_name;
        $target->username = $request->username;
        $target->password = Hash::make($request->password);
        $target->email = $request->email;
        $target->phone = $request->phone;
        $target->photo = !empty($fileName) ? $fileName : '';
        $target->status = $request->status;

        if ($target->save()) {
            Session::flash('success', __('label.USER_CREATED_SUCCESSFULLY'));
            return redirect('user');
        } else {
            Session::flash('error', __('label.USER_COULD_NOT_BE_CREATED'));
            return redirect('user/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id) {
        // Security Check *************** access superAdmn / admin
        if (Auth::user()->group_id != 3) {
            return redirect('dashboard');
        }
        // End Security Check

        $qpArr = $request->all();
        $target = User::find($id);
        $userNameArr = User::select('users.full_name')->where('status', '1')->orderBy('id', 'desc')->get();

        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('user');
        }

        //passing param for custom function
        $userPermissionArr = ['1', '2', '3', '4', '6','7', '8', '10', '11', '12' ,'13','14'];

        $groupList = UserGroup::select('user_group.id', 'user_group.name as user_group_name')
                                ->whereIn('user_group.id', $userPermissionArr)
                                ->orderBy('user_group.order', 'asc')
                                ->pluck('user_group_name','user_group.id')
                                ->prepend( __('label.SELECT_USER_GROUP_OPT'),'0');


        $rankList = array('0' => __('label.SELECT_RANK_OPT')) + Rank::orderBy('order', 'asc')
                                                                    ->where('status', '1')
                                                                    ->pluck('code', 'id')->toArray();
        $appointmentList = array('0' => __('label.SELECT_APPOINTMENT_OPT')) + Appointment::orderBy('order', 'asc')
                                                                                            ->where('status', '1')
                                                                                            ->pluck('code', 'id')->toArray();
        $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + Center::orderBy('order', 'asc')
                                                                        ->where('status', '1')
                                                                        ->pluck('name', 'id')->toArray();

        return view('user.edit')->with(compact('target', 'qpArr', 'groupList', 'rankList', 'appointmentList'
                                , 'userNameArr', 'centerList'));
    }

    public function update(Request $request, $id) {
        // Security Check *************** access superAdmn / admin
        if (Auth::user()->group_id != 3) {
            return redirect('dashboard');
        }
        // End Security Check

        $target = User::find($id);
        $previousFileName = $target->photo;

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update

        $messages = array(
            'password.complex_password' => __('label.WEAK_PASSWORD_FOLLOW_PASSWORD_INSTRUCTION'),
        );

        $rules = [
            'group_id' => 'required|not_in:0',
            'rank_id' => 'required|not_in:0',
            'appointment_id' => 'required|not_in:0',
            'personal_no' => 'required',
            'full_name' => 'required',
            'official_name' => 'required',
            'username' => 'required|alpha_dash|unique:users,username,' . $id
        ];


        if (!empty($request->password)) {
            $rules['password'] = 'complex_password:,' . $request->password;
            $rules['conf_password'] = 'same:password';
        }

        // if ($request->group_id >= 4) {
        //     $rules['center_id'] = 'required|not_in:0';
        // }

        $validator = Validator::make($request->all(), $rules, $messages);


        if (!empty($request->photo)) {
            $validator->photo = 'max:1024|mimes:jpeg,png,gif,jpg';
        }

        if ($validator->fails()) {
            return redirect('user/' . $id . '/edit' . $pageNumber)
                            ->withInput($request->all)
                            ->withErrors($validator);
        }

        if (!empty($request->photo)) {
            $prevfileName = 'public/uploads/user/' . $target->photo;

            if (File::exists($prevfileName)) {
                File::delete($prevfileName);
            }
        }

        $file = $request->file('photo');
        if (!empty($file)) {
            $fileName = uniqid() . "_" . Auth::user()->id . "." . $file->getClientOriginalExtension();
            $uploadSuccess = $file->move('public/uploads/user', $fileName);
//            echo '<pre>';print_r($fileName);exit;
        }

        $target->group_id = $request->group_id;
        $target->center_id = 1;
        $target->rank_id = $request->rank_id;
        $target->appointment_id = $request->appointment_id;
        $target->personal_no = $request->personal_no;
        $target->full_name = $request->full_name;
        $target->official_name = $request->official_name;
        $target->username = $request->username;
        if (!empty($request->password)) {
            $target->password = Hash::make($request->password);
        }
        $target->email = $request->email;
        $target->phone = $request->phone;
        $target->photo = !empty($fileName) ? $fileName : $previousFileName;
        $target->status = $request->status;



        if ($target->save()) {
            Session::flash('success', __('label.USER_UPDATED_SUCCESSFULLY'));
            return redirect('user' . $pageNumber);
        } else {
            Session::flash('error', __('label.USER_COULD_NOT_BE_UPDATED'));
            return redirect('user/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id) {
        // Security Check *************** access superAdmn / admin
        if (Auth::user()->group_id !=3) {
            return redirect('dashboard');
        }
        // End Security Check

        $target = User::find($id);

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }

        $dependencyArr = [
            //administrativs dependancyArr
            'Rank' => ['1' => 'created_by', '2' => 'updated_by'],
            'Appointment' => ['1' => 'created_by', '2' => 'updated_by'],
            'User' => ['1' => 'created_by', '2' => 'updated_by'],
            'TrainingYear' => ['1' => 'created_by', '2' => 'updated_by'],
            'ArmsService' => ['1' => 'created_by', '2' => 'updated_by'],
            'Center' => ['1' => 'created_by', '2' => 'updated_by'],
            'Term' => ['1' => 'created_by', '2' => 'updated_by'],
            'Trade' => ['1' => 'created_by', '2' => 'updated_by'],
            'Module' => ['1' => 'created_by', '2' => 'updated_by'],
            'Subject' => ['1' => 'created_by', '2' => 'updated_by'],
            'Event' => ['1' => 'created_by', '2' => 'updated_by'],
            'MajorEvent' => ['1' => 'created_by', '2' => 'updated_by'],
            'CenterToBatch' => ['1' => 'updated_by'],
            'CiToBatch' => ['1' => 'ci_id', '2' => 'updated_by'],
            'CourseReport' => ['1' => 'created_by'],
            'DropCategory' => ['1' => 'created_by', '2' => 'updated_by'],
            'EventMarkingLock' => ['1' => 'locked_by'],
            'EventWtDistr' => ['1' => 'updated_by'],
            'Marking' => ['1' => 'updated_by'],
            'ModuleWtDistr' => ['1' => 'updated_by'],
            'ObservationMarking' => ['1' => 'updated_by'],
            'ObservationWtDistr' => ['1' => 'updated_by'],
            'Particular' => ['1' => 'created_by', '2' => 'updated_by'],
            'Platoon' => ['1' => 'created_by', '2' => 'updated_by'],
            'ParticularMarkingLock' => ['1' => 'locked_by'],
            'ParticularWtDistr' => ['1' => 'updated_by'],
            'PlatoonToBatch' => ['1' => 'updated_by'],
            'RctState' => ['1' => 'created_by', '2' => 'unlock_request_by'],
            'RecruitBatch' => ['1' => 'created_by', '2' => 'updated_by'],
            'RecruitToPlatoon' => ['1' => 'updated_by'],
            'RecruitToTrade' => ['1' => 'updated_by'],
            'SubjectWtDistr' => ['1' => 'updated_by'],
            'TermToBatch' => ['1' => 'updated_by'],
            'TermToEvent' => ['1' => 'updated_by'],
            'TermToParticular' => ['1' => 'updated_by'],
            'AbsentRecord' => ['1' => 'updated_by'],
            'TrainingCell' => ['1' => 'created_by', '2' => 'updated_by'],
            'MutualAssessment' => [ '1' => 'updated_by'],
            'MutualAssmtWtDistr' => [ '1' => 'updated_by'],
            'MutualAssessmentMarkingLock' => [ '1' => 'locked_by'],
            'CoyComdMarking' => [ '1' => 'created_by', '2' => 'updated_by'],
            'CoyAdminJcoMarking' => [ '1' => 'created_by', '2' => 'updated_by'],
            'CoyTrgIncrgMarking' => [ '1' => 'created_by', '2' => 'updated_by'],
            'CoyTrgCoordMarking' => [ '1' => 'created_by', '2' => 'updated_by'],
            'PlPtInstrMarking' => [ '1' => 'created_by', '2' => 'updated_by'],
            'PlDrillInstrMarking' => [ '1' => 'created_by', '2' => 'updated_by'],
            'PlBmrInstrMarking' => [ '1' => 'created_by', '2' => 'updated_by'],
            'PlTacInstrMarking' => [ '1' => 'created_by', '2' => 'updated_by'],
            'PlWpnInstrMarking' => [ '1' => 'created_by', '2' => 'updated_by'],
            'CompanyInstObservationMarkingLock' => [ '1' => 'locked_by'],
            'PlatoonInstObservationMarkingLock' => [ '1' => 'locked_by'],
            'BnComdObservationMarkingLock' => [ '1' => 'locked_by'],
            'ComdtObservationMarkingLock' => [ '1' => 'locked_by'],
            'DyComdtObservationMarkingLock' => [ '1' => 'locked_by'],
            'BonusPenaltyMksLock' => [ '1' => 'locked_by'],
            'BonusPenaltyMks' => [ '1' => 'updated_by'],
            'BonusPenaltyWtDistr' => [ '1' => 'updated_by'],


        ];
        foreach ($dependencyArr as $model => $val) {
            foreach ($val as $index => $key) {
                $namespacedModel = 'App\\Models\\' . $model;
                $dependentData = $namespacedModel::where($key, $id)->first();
                if (!empty($dependentData)) {
                    Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                    return redirect('user' . $pageNumber);
                }
            }
        }

        $fileName = 'public/uploads/user/' . $target->photo;
        if (File::exists($fileName)) {
            File::delete($fileName);
        }

        if ($target->delete()) {
            Session::flash('error', __('label.USER_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.USER_COULD_NOT_BE_DELETED'));
        }
        return redirect('user' . $pageNumber);
    }

    public function filter(Request $request) {
        $url = 'fil_search=' . $request->fil_search . '&fil_group_id=' . $request->fil_group_id . '&fil_rank_id=' . $request->fil_rank_id .
                '&fil_appointment_id=' . $request->fil_appointment_id . '&fil_center_id=' . $request->fil_center_id;
        return Redirect::to('user?' . $url);
    }

    public function getCenter(Request $request) {
        $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + Center::orderBy('order', 'asc')
                        ->where('status', '1')
                        ->pluck('name', 'id')->toArray();
        $html = view('user.getCenter', compact('centerList'))->render();

        return Response::json(['success' => true, 'html' => $html]);
    }

    public function changePassword() {
        return view('user.changePassword');
    }

    public function updatePassword(Request $request) {
        $target = User::find(Auth::user()->id);

        $rules = [
            //'current_password' => 'required',
            'password' => 'required|complex_password:,' . $request->password,
            'conf_password' => 'required',
        ];
        $messages = array(
            'password.complex_password' => __('label.WEAK_PASSWORD_FOLLOW_PASSWORD_INSTRUCTION'),
        );

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('changePassword')
                            ->withInput(Input::except('current_password', 'password', 'conf_password'))
                            ->withErrors($validator);
        }

        $target->password = Hash::make($request->password);
        if ($target->save()) {
            Session::flash('success', __('label.PASSWORD_UPDATED_SUCCESSFULLY'));
            return redirect('dashboard');
        } else {
            Session::flash('error', __('label.PASSWORD_COULD_NOT_BE_UPDATED'));
            return view('user.changePassword');
        }
    }

    public function myProfile(Request $request) {

        $userId = Auth::user()->id;

        $target = User::with('rank', 'appointment')
                        ->join('user_group', 'user_group.id', '=', 'users.group_id')
                        ->leftJoin('center', 'center.id', '=', 'users.center_id')
                        ->select('user_group.category_id', 'user_group.name as group_name', 'center.name as center_name'
                                , 'users.group_id', 'users.id', 'users.center_id'
                                , 'users.full_name', 'users.official_name', 'users.username'
                                , 'users.personal_no', 'users.rank_id', 'users.appointment_id'
                                , 'users.photo', 'users.phone', 'users.email')
                        ->orderBy('user_group.order', 'asc')
                        ->where('users.id', $userId)->first();

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
            return redirect('dashboard');
        }

        return view('user.myProfile')->with(compact('target'));
    }

    public function accountSetting(Request $request) {

        $userId = Auth::user()->id;

        $target = User::with('rank', 'appointment')
                        ->join('user_group', 'user_group.id', '=', 'users.group_id')
                        ->leftJoin('center', 'center.id', '=', 'users.center_id')
                        ->select('user_group.category_id', 'user_group.name as group_name', 'center.name as center_name'
                                , 'users.group_id', 'users.id', 'users.center_id'
                                , 'users.full_name', 'users.official_name', 'users.username'
                                , 'users.personal_no', 'users.rank_id', 'users.appointment_id'
                                , 'users.photo', 'users.phone', 'users.email')
                        ->orderBy('user_group.order', 'asc')
                        ->where('users.id', $userId)->first();

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
            return redirect('dashboard');
        }

        $userPermissionArr = [ '1', '3', '6', '7', '8', '10','11','12', '13','14'];//SuperAdmin

        $groupList = UserGroup::select('user_group.id', 'user_group.name as user_group_name')
                                ->whereIn('user_group.id', $userPermissionArr)
                                ->orderBy('user_group.order', 'asc')
                                ->pluck('user_group_name','user_group.id')
                                ->prepend( __('label.SELECT_USER_GROUP_OPT'),'0');


        $rankList = array('0' => __('label.SELECT_RANK_OPT')) + Rank::orderBy('order', 'asc')
                                                                    ->where('status', '1')
                                                                    ->pluck('code', 'id')->toArray();
        $appointmentList = array('0' => __('label.SELECT_APPOINTMENT_OPT')) + Appointment::orderBy('order', 'asc')
                                                                                            ->where('status', '1')
                                                                                            ->pluck('code', 'id')->toArray();

        $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + Center::orderBy('order', 'asc')->pluck('name', 'id')->toArray();


        return view('user.accountSetting')->with(compact('target', 'groupList', 'rankList', 'appointmentList', 'centerList'));
    }

    public function updateProfile(Request $request) {
        $id = Auth::user()->id;
        $target = User::find($id);
        $rules = $messages = [];
        if ($request->update_id == 1) {
            //update personal info

            $rules = [
                'group_id' => 'required|not_in:0',
                'rank_id' => 'required|not_in:0',
                'appointment_id' => 'required|not_in:0',
                'personal_no' => 'required',
                'full_name' => 'required',
                'official_name' => 'required',
                'username' => 'required|alpha_dash|unique:users,username,' . $id
            ];


            $target->group_id = $request->group_id;
            $target->center_id = 1;
            $target->rank_id = $request->rank_id;
            $target->appointment_id = $request->appointment_id;
            $target->personal_no = $request->personal_no;
            $target->full_name = $request->full_name;
            $target->official_name = $request->official_name;
            $target->username = $request->username;
            if (!empty($request->password)) {
                $target->password = Hash::make($request->password);
            }
            $target->email = $request->email;
            $target->phone = $request->phone;
        } elseif ($request->update_id == 2) {
            //update photo
            $validator = Validator::make($request->all(), $rules);
            if (!empty($request->photo)) {
                $validator->photo = 'max:1024|mimes:jpeg,png,gif,jpg';
            }

            if ($validator->fails()) {
                return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
            }

            //delete previous photo from image folder if upload new photo
            if (!empty($request->photo)) {
                $prevfileName = 'public/uploads/user/' . $target->photo;

                if (File::exists($prevfileName)) {
                    File::delete($prevfileName);
                }
            }

            $file = $request->file('photo');
            if (!empty($file)) {
                $fileName = uniqid() . "_" . Auth::user()->id . "." . $file->getClientOriginalExtension();
                $uploadSuccess = $file->move('public/uploads/user', $fileName);
            }
            $target->photo = !empty($fileName) ? $fileName : $prevfileName;
        } elseif ($request->update_id == 3) {
            //update password
            $rules['password'] = 'required|complex_password:,' . $request->password;
            $rules['conf_password'] = 'same:password';

            $messages = array(
                'password.complex_password' => __('label.WEAK_PASSWORD_FOLLOW_PASSWORD_INSTRUCTION'),
            );
            if (!empty($request->password)) {
                $target->password = Hash::make($request->password);
            }
        }

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
        }

        if ($target->save()) {
            return Response::json(['success' => true, 'message' => __('label.USER_UPDATED_SUCCESSFULLY')], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.USER_COULD_NOT_BE_UPDATED')), 401);
        }
    }

    public function getProfileCenter(Request $request) {
        $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + Center::orderBy('order', 'asc')
                        ->where('status', '1')
                        ->pluck('name', 'id')->toArray();
        $html = view('user.getProfileCenter', compact('centerList'))->render();

        return Response::json(['success' => true, 'html' => $html]);
    }

    public function setRecordPerPage(Request $request) {

        $referrerArr = explode('?', URL::previous());
        $queryStr = '';
        if (!empty($referrerArr[1])) {
            $queryParam = explode('&', $referrerArr[1]);
            foreach ($queryParam as $item) {
                $valArr = explode('=', $item);
                if ($valArr[0] != 'page') {
                    $queryStr .= $item . '&';
                }
            }
        }

        $url = $referrerArr[0] . '?' . trim($queryStr, '&');

        if ($request->record_per_page > 999) {
            Session::flash('error', __('label.NO_OF_RECORD_MUST_BE_LESS_THAN_999'));
            return redirect($url);
        }

        if ($request->record_per_page < 1) {
            Session::flash('error', __('label.NO_OF_RECORD_MUST_BE_GREATER_THAN_1'));
            return redirect($url);
        }

        $request->session()->put('paginatorCount', $request->record_per_page);
        return redirect($url);
    }

}
