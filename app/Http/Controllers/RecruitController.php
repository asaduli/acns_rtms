<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\Recruit; //model class
use App\Models\RecruitBatch; //model class
use App\Models\ArmsService; //model class
use App\Models\Address; //model class
use App\Models\EduLevel; //model class
use App\Models\CloseRelativeInfo; //model class
use App\Models\EarningInfo; //model class
use App\Models\GeneralInfo; //model class
use App\Models\Member; //model class
use App\Models\OverseasRelative; //model class
use App\Models\ServingRelative; //model class
use App\Models\GovtJobExperience; //model class
use App\Models\SpecialSkill; //model class
use App\Models\AcademicActivity; //model class
use App\Models\BattalionAppointment;
use App\Models\BRU;
use App\Models\Company;
use App\Models\CovidVaccineDose;
use App\Models\PoliticalActivity; //model class
use Session;
use Redirect;
use Auth;
use File;
use Helper;
use Input;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RecruitController extends Controller {

    private $tradeArr = ['1' => 'Trade 1', '2' => 'Trade 2'];

    public function index(Request $request) {

        $nameArr = Recruit::select('full_name')->where('status', '1')->orderBy('id', 'asc')->get();

        //passing param for custom function

        $qpArr = $request->all();

        $recruitNo = '';
        $chestNo = '';
        if (!empty($request->temp_no)) {
            $recruitNo = explode(',', $request->temp_no);
        }
        if (!empty($request->chest_no)) {
            $chestNo = explode(',', $request->chest_no);
        }


        $batchList = array('0' => __('label.SELECT_BATCH_OPT')) + RecruitBatch::orderBy('id', 'asc')
                        ->where('status', '1')
                        ->pluck('name', 'id')->toArray();
         $companyList =  array('0' => __('label.SELECT_COMPANY_OPT')) + Company::where('company.center_id', '1') ->pluck('company.name', 'company.id')->toArray();              
        $armsServiceList = array('0' => __('label.SELECT_ARMS_AND_SVC')) + ArmsService::orderBy('order', 'asc')
                        ->where('status', '1')
                        ->pluck('code', 'id')->toArray();

        $targetArr = Recruit::join('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id')
                ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->leftJoin('recruit_to_platoon',function($join){
                    $join->on('recruit_to_platoon.recruit_id','recruit.id')
                    ->join('platoon','platoon.id','recruit_to_platoon.platoon_id');
                })
                ->leftJoin('company_to_platoon', function ($join) {
                    $join->on('company_to_platoon.platoon_id', 'recruit_to_platoon.platoon_id')
                       ->join('company','company.id','company_to_platoon.company_id');
                     
                })
                ->distinct('recruit.id')
                // ->leftJoin('recruit_to_platoon', 'recruit_to_platoon.platoon_id', 'recruit_to_platoon.platoon_id')
                ->select('arms_service.code as arms_service_code', 'recruit_batch.name as batch_name','recruit.*','company.name AS company','platoon.name As platoon')
                // ->where('recruit.center_id', 1 )
                ->orderBy('recruit.army_no', 'asc');



        $tradeArr = ['0' => __('label.SELECT_RECRUIT_TRADE_OPT')] + $this->tradeArr;

        //begin filtering
        $searchText = $request->fil_search;

        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('recruit.full_name', 'LIKE', '%' . $searchText . '%');
            });
        }

        if (!empty($recruitNo)) {
            $targetArr = $targetArr->whereIn('recruit.recruit_no', $recruitNo);
        }
          if (!empty($chestNo)) {
            $targetArr = $targetArr->whereIn('recruit.army_no', $chestNo);
        }
        if (!empty($request->fil_batch_id)) {
            $targetArr = $targetArr->where('recruit.batch_id', '=', $request->fil_batch_id);
        }

        // if (!empty($request->fil_arms_svc_id)) {
        //     $targetArr = $targetArr->where('recruit.arms_svc_id', '=', $request->fil_arms_svc_id);
        // }
        if (!empty($request->company_id)) {
            $targetArr = $targetArr->where('company.id', $request->company_id);
        }

        // if (!empty($request->fil_recruit_trade)) {
        //     $targetArr = $targetArr->where('recruit.recruit_trade', '=', $request->fil_recruit_trade);
        // }

        //end filtering
//        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));
        $targetArr = $targetArr->get();

        // dd($targetArr);


        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/user?page=' . $page);
        }


        return view('recruit.index')->with(compact('qpArr', 'targetArr', 'batchList'
                                , 'armsServiceList', 'nameArr', 'tradeArr','companyList'));
    }

    public function create(Request $request) {

    
        // create method can be accessable only for Super Admin

        //   Security Check   
        if (! Gate::allows('super_admin')) {
            return redirect('dashboard');
        }
        // End: Security Check 

        //gate facade method will check if the performing user is superadmin or not. 
        //if user is not super admin then it will show en unauthorized  exception.

 
        // Gate::authorize('super_admin');


        //passing param for custom function
        $qpArr = $request->all();
//        $batchList = array('0' => __('label.SELECT_BATCH_OPT')) + RecruitBatch::orderBy('id', 'asc')
//                        ->where('status', '1')
//                        ->pluck('name', 'id')->toArray();

        $batchList = RecruitBatch::join('center_to_batch', 'center_to_batch.batch_id', '=', 'recruit_batch.id')
                        ->where('center_to_batch.center_id', 1 )
                        ->orderBy('recruit_batch.id', 'desc')
                        ->pluck('recruit_batch.name', 'recruit_batch.id')->toArray();


        if (empty($batchList)) {
            $void['header'] = __('label.RECRUIT_LIST');
            $void['body'] = __('label.THERE_IS_NO_RELATION_CENTER_TO_BATCH');
            return view('layouts.void', compact('void'));
        }


        $batchList = array('0' => __('label.SELECT_BATCH_OPT')) + $batchList;
        $armsServiceList = array('0' => __('label.SELECT_ARMS_AND_SVC')) + ArmsService::orderBy('order', 'asc')
                        ->where('status', '1')
                        ->pluck('code', 'id')->toArray();

        $religionList = array('0' => __('label.SELECT_RELIGION_OPT'),
            '1' => __('label.ISLAM')
            , '2' => __('label.HINDUISM')
            , '3' => __('label.BUDDHISM')
            , '4' => __('label.CHRISTIANITY')
            , '5' => __('label.OTHERS'));
        $tradeArr = ['0' => __('label.SELECT_RECRUIT_TRADE_OPT')] + $this->tradeArr;

        $bloodGroupList = array('0'=>__('label.SELECT_BLOOD_GROUP_OPT')) + Helper::bloodGroup();

        $covidVaccineDoseList = array('0'=>__('label.SELECT_VACCINE_DOSE_OPT')) + CovidVaccineDose::orderBy('order', 'asc')->where('status', '1') ->pluck('name', 'id')->toArray();

        $bruList = array('0'=>__('label.SELECT_BRU_OPT')) + BRU::orderBy('order', 'asc')->where('status', '1') ->pluck('name', 'id')->toArray();

        $battalionAppointmentList = array('0'=>__('label.SELECT_APPOINTMENT_OPT')) + BattalionAppointment::orderBy('order', 'asc')->where('status', '1') ->pluck('name', 'id')->toArray();



        

        return view('recruit.create')->with(compact('qpArr', 'batchList', 'armsServiceList', 'religionList', 'tradeArr','bloodGroupList','covidVaccineDoseList','bruList','battalionAppointmentList'));
    }

    public function store(Request $request) {


         // store method can be accessable only for Super Admin

         //   Security Check   
        if (! Gate::allows('super_admin')) {
            return redirect('dashboard');
        }
        // End: Security Check 

        //gate facade method will check if the performing user is superadmin or not. 
        //if user is not super admin then it will show en unauthorized  exception.

        // Gate::authorize('super_admin');
        //passing param for custom function
        $qpArr = $request->all();

        $messages = [
            // 'army_no.required' => 'chest no input field is required',
        ];

        $pageNumber = $qpArr['filter'];
        $rules = [
            'batch_id' => 'required|not_in:0',
            'arms_svc_id' => 'required|not_in:0',
            'recruit_trade' => 'required|not_in:0',
            'recruit_no' => 'required|numeric|unique:recruit',
            'army_no' => 'required|numeric|unique:recruit',
            'full_name' => 'required',
            'date_of_birth' => 'required|date',
            'religion_id' => 'required|not_in:0',
            'blood_group_id' => 'required|not_in:0',
           
        ];
        if (!empty($request->photo)) {
            $rules['photo'] = 'max:250|mimes:jpeg,png,jpg';
        }
     
        $validator = Validator::make($request->all(), $rules,$messages,[
            'recruit_no' => 'temporary no',
            'army_no' =>'chest no',
        ]);
        if ($validator->fails()) {
            return redirect('recruit/create' . $pageNumber)
                            ->withInput(Input::except('photo'))
                            ->withErrors($validator);
        }

        //file upload
        $file = $request->file('photo');
        if (!empty($file)) {
            $fileName = uniqid() . "_" . Auth::user()->id . "." . $file->getClientOriginalExtension();
            $uploadSuccess = $file->move('public/uploads/recruit', $fileName);
        }

        $target = new Recruit;
        $target->batch_id = $request->batch_id;
        $target->center_id = 1 ;
        $target->arms_svc_id = $request->arms_svc_id;
        $target->recruit_trade = $request->recruit_trade;
        $target->recruit_no = $request->recruit_no;
        $target->army_no = $request->army_no;
        $target->full_name = $request->full_name;
        $target->nick_name = $request->nick_name;
        $target->indentification_mark = $request->indentification_mark;
        $target->email = $request->email;
        $target->cast = $request->cast;
        $target->religion_id = $request->religion_id;
        $target->blood_group_id = $request->blood_group_id;
        $target->nid_no = !empty($request->nid_no) ? $request->nid_no : null;
        $target->date_of_birth = $request->date_of_birth;
        $target->birth_certificate_no = $request->birth_certificate_no;
        $target->mobile_no = $request->mobile_no;
        $target->ht_ft = $request->ft;
        $target->ht_inch = $request->inch;
        $target->transferred_unit = $request->transferred_unit;
        $target->photo = !empty($fileName) ? $fileName : '';
        $target->status = $request->status;
        $target->interview_taken = !empty($request->interview_taken) ?  $request->interview_taken : '0';
        $target->interview_remarks = $request->interview_remarks;
        $target->covid_vac_id = $request->covid_vac_id;
        $target->bru_id = $request->bru_id;
        $target->appointment_id = $request->appointment_id;

        if ($target->save()) {
            Session::flash('success', __('label.RECRUIT_CREATED_SUCCESSFULLY'));
            return redirect('recruit');
        } else {
            Session::flash('error', __('label.RECRUIT_COULD_NOT_BE_CREATED'));
            return redirect('recruit/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id) {


        // Edit method can be accessable only for Super Admin

            //   Security Check   
            if (! Gate::allows('super_admin')) {
                return redirect('dashboard');
            }
            // End: Security Check

        //gate facade method will check if the performing user is superadmin or not. 
        //if user is not super admin then it will show en unauthorized  exception.


        $userNameArr = '';

        $qpArr = $request->all();
        $target = Recruit::find($id);


        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('recruit');
        }

//        $batchList = array('0' => __('label.SELECT_BATCH_OPT')) + RecruitBatch::orderBy('id', 'asc')
//                        ->where('status', '1')
//                        ->pluck('name', 'id')->toArray();
        $batchList = array('0' => __('label.SELECT_BATCH_OPT')) + RecruitBatch::join('center_to_batch', 'center_to_batch.batch_id', '=', 'recruit_batch.id')
                        ->where('center_to_batch.center_id', 1 )
                        ->orderBy('recruit_batch.id', 'desc')
                        ->pluck('recruit_batch.name', 'recruit_batch.id')->toArray();
        $armsServiceList = array('0' => __('label.SELECT_ARMS_AND_SVC')) + ArmsService::orderBy('order', 'asc')
                        ->where('status', '1')
                        ->pluck('code', 'id')->toArray();

        $religionList = array('0' => __('label.SELECT_RELIGION_OPT'),
            '1' => __('label.ISLAM')
            , '2' => __('label.HINDUISM')
            , '3' => __('label.BUDDHISM')
            , '4' => __('label.CHRISTIANITY')
            , '5' => __('label.OTHERS'));

        $tradeArr = ['0' => __('label.SELECT_RECRUIT_TRADE_OPT')] + $this->tradeArr;
        $bloodGroupList = array('0'=>__('label.SELECT_BLOOD_GROUP_OPT')) + Helper::bloodGroup();

        $covidVaccineDoseList = array('0'=>__('label.SELECT_VACCINE_DOSE_OPT')) + CovidVaccineDose::orderBy('order', 'asc')->where('status', '1') ->pluck('name', 'id')->toArray();


        $bruList = array('0'=>__('label.SELECT_BRU_OPT')) + BRU::orderBy('order', 'asc')->where('status', '1') ->pluck('name', 'id')->toArray();

        $battalionAppointmentList = array('0'=>__('label.SELECT_APPOINTMENT_OPT')) + BattalionAppointment::orderBy('order', 'asc')->where('status', '1') ->pluck('name', 'id')->toArray();

        return view('recruit.edit')->with(compact('target', 'qpArr', 'userNameArr'
                                , 'batchList', 'armsServiceList', 'religionList', 'tradeArr','bloodGroupList','covidVaccineDoseList','bruList','battalionAppointmentList'));
    }

    public function update(Request $request, $id) {


        // Update method can be accessable only for Super Admin

                //   Security Check   
                if (! Gate::allows('super_admin')) {
                    return redirect('dashboard');
                }
                // End: Security Check

        //gate facade method will check if the performing user is superadmin or not. 
        //if user is not super admin then it will show en unauthorized  exception.

        // Gate::authorize('super_admin');
 

        $target = Recruit::find($id);
        $previousFileName = !empty($target->photo) ? $target->photo : '';

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update

        $messages = [
            // 'army_no.required' => 'chest no input field is required',
        ];

        $rules = [
            'batch_id' => 'required|not_in:0',
            'arms_svc_id' => 'required|not_in:0',
            'recruit_trade' => 'required|not_in:0',
            'recruit_no' => 'required|numeric|unique:recruit,recruit_no,' . $id,
            'army_no' => 'required|numeric|unique:recruit,army_no,' . $id,
            'full_name' => 'required',
            'date_of_birth' => 'required|date',
            'religion_id' => 'required|not_in:0',
            'blood_group_id' => 'required|not_in:0',
           
        ];
        

        $validator = Validator::make($request->all(), $rules,$messages,[
            'recruit_no' => 'temporary no',
            'army_no' =>'chest no',
        ]);


        if (!empty($request->photo)) {
            $validator->photo = 'max:1024|mimes:jpeg,png,gif,jpg';
        }

        if ($validator->fails()) {
            return redirect('recruit/' . $id . '/edit' . $pageNumber)
                            ->withInput($request->all)
                            ->withErrors($validator);
        }

        if (!empty($request->photo)) {
            $prevfileName = 'public/uploads/recruit/' . $target->photo;

            if (File::exists($prevfileName)) {
                File::delete($prevfileName);
            }
        }

        $file = $request->file('photo');
        if (!empty($file)) {
            $fileName = uniqid() . "_" . Auth::user()->id . "." . $file->getClientOriginalExtension();
            $uploadSuccess = $file->move('public/uploads/recruit', $fileName);
        }

        $target->batch_id = $request->batch_id;
        $target->center_id = 1 ;
        $target->arms_svc_id = $request->arms_svc_id;
        $target->recruit_trade = $request->recruit_trade;
        $target->recruit_no = $request->recruit_no;
        $target->army_no = $request->army_no;
        $target->full_name = $request->full_name;
        $target->nick_name = $request->nick_name;
        $target->indentification_mark = $request->indentification_mark;
        $target->email = $request->email;
        $target->cast = $request->cast;
        $target->religion_id = $request->religion_id;
        $target->blood_group_id = $request->blood_group_id;
        $target->nid_no = !empty($request->nid_no) ? $request->nid_no : null;
        $target->date_of_birth = $request->date_of_birth;
        $target->birth_certificate_no = $request->birth_certificate_no;
        $target->mobile_no = $request->mobile_no;
        $target->ht_ft = $request->ft;
        $target->ht_inch = $request->inch;
        $target->transferred_unit = $request->transferred_unit;
        $target->photo = !empty($fileName) ? $fileName : $previousFileName;
        $target->status = $request->status;
        $target->interview_taken = !empty($request->interview_taken) ?  $request->interview_taken : '0';
        $target->interview_remarks = $request->interview_remarks;
        $target->covid_vac_id = $request->covid_vac_id;
        $target->bru_id = $request->bru_id;
        $target->appointment_id = $request->appointment_id;

        if ($target->save()) {
            Session::flash('success', __('label.RECRUIT_UPDATED_SUCCESSFULLY'));
            return redirect('recruit' . $pageNumber);
        } else {
            Session::flash('error', __('label.RECRUIT_COULD_NOT_BE_UPDATED'));
            return redirect('recruit/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id) {


         // Delete method can be accessable only for Super Admin
          //   Security Check   
        if (! Gate::allows('super_admin')) {
            return redirect('dashboard');
        }
        // End: Security Check

        //gate facade method will check if the performing user is superadmin or not. 
        //if user is not super admin then it will show en unauthorized  exception.

        // Gate::authorize('super_admin');


        $target = Recruit::findorFail($id);



        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }
        //Check Dependency before deletion
        $dependencyArr = ['RecruitToPlatoon' => 'recruit_id', 'Marking' => 'recruit_id'
            , 'ObservationMarking' => 'recruit_id', 'RecruitToPlatoon' => 'recruit_id', 'RecruitToTrade' => 'recruit_id'];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('recruit' . $pageNumber);
            }
        }
        //delete all recruit releted table




        Address::where(['recruit_id' => $target->id])->delete();
        EduLevel::where(['recruit_id' => $target->id])->delete();
        CloseRelativeInfo::where(['recruit_id' => $target->id])->delete();
        EarningInfo::where(['recruit_id' => $target->id])->delete();
        GeneralInfo::where(['recruit_id' => $target->id])->delete();
        Member::where(['recruit_id' => $target->id])->delete();
        OverseasRelative::where(['recruit_id' => $target->id])->delete();
        ServingRelative::where(['recruit_id' => $target->id])->delete();
        GovtJobExperience::where(['recruit_id' => $target->id])->delete();
        SpecialSkill::where(['recruit_id' => $target->id])->delete();
        AcademicActivity::where(['recruit_id' => $target->id])->delete();
        PoliticalActivity::where(['recruit_id' => $target->id])->delete();


        $fileName = 'public/uploads/recruit/' . $target->photo;
        if (File::exists($fileName)) {
            File::delete($fileName);
        }

        if ($target->delete()) {
            Session::flash('error', __('label.RECRUIT_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.RECRUIT_COULD_NOT_BE_DELETED'));
        }
        return redirect('recruit' . $pageNumber);
    }

    public function filter(Request $request) {

        $recruitNo = Helper::arrayToStringUseComma($request->recruit_no);
        $chestNo = Helper::arrayToStringUseComma($request->chest_no);

        $url = 'fil_search=' . $request->fil_search . '&fil_batch_id=' . $request->fil_batch_id. '&temp_no=' . $recruitNo.'&chest_no='.$chestNo . '&company_id=' .$request->company_id ;
        return Redirect::to('recruit?' . $url);
    }

}
