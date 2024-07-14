<?php

namespace App\Http\Controllers;

use App\Models\RecHealthProfile;
use App\Models\Recruit;
use App\Models\RecruitBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class RecruitHealthProfileReportController extends Controller
{
    public function index(Request $request)
    {

        $batchList = array('0' => __('label.SELECT_BATCH_OPT')) + RecruitBatch::where('status', '!=', '0')
        ->orderBy('id', 'desc')
        ->pluck('name', 'id')->toArray();
        if($request->generate){

            $request->merge([
                'chestNoArr' => $request->chest_no ? explode(',', $request->chest_no) : null,
                'recruitNoArr' => $request->recruit_no ? explode(',', $request->recruit_no) : null,
            ]);

            $recruits = Recruit::when($request->chestNoArr, fn($query, $value) => $query->whereIn('army_no', $value))
                            ->when($request->recruitNoArr, fn($query, $value) => $query->whereIn('recruit_no', $value))
                            ->when($request->name, fn($query, $value) => $query->where('full_name', 'like', "%$value%"))
                            ->when($request->batch_id, fn($query, $value) => $query->where('batch_id', $value))
                            ->join('recruit_batch', 'recruit_batch.id', 'recruit.batch_id')
                            ->join('training_year', 'training_year.id', 'recruit_batch.training_year_id')
                            ->join('arms_service', 'arms_service.id', 'recruit.arms_svc_id')
                            ->select(['recruit.*', 'arms_service.code as arms_service', 'training_year.name as training_year', 'recruit_batch.name as batch'])
                            ->orderBy('recruit.army_no')
                            ->paginate(Session::get('paginatorCount'));  

            if($recruits->count() == 1){
                return redirect("recuitHealthProfile/viewReport?recruit_id={$recruits->first()->id}");
            }
            
        }

        return view('report.recruitMedicalProfile.index', ['targetArr' => $recruits ?? null,'batchList'=>$batchList]);
    }

    public function viewReport(Request $request)
    {
        $recruit = Recruit::leftJoin('rec_health_profiles', 'rec_health_profiles.recruit_id', 'recruit.id')
                            ->where('recruit.id', request('recruit_id'))
                            ->join('recruit_to_platoon', 'recruit_to_platoon.recruit_id', 'recruit.id')
                            ->join('company_to_platoon', 'company_to_platoon.platoon_id', 'recruit_to_platoon.platoon_id')
                            ->join('company', 'company.id', 'company_to_platoon.company_id')
                            ->selectRaw("recruit.full_name, recruit.photo, CONCAT_WS(' ', CONCAT(recruit.ht_ft,'\''), CONCAT(recruit.ht_inch,'\"')) as height,
                                        recruit_no, company.name as company, rec_health_profiles.health_history, rec_health_profiles.health_issue_during_training")
                            ->first();

        // $recruit->health_history = json_decode($recruit->health_history) ?? json_decode(json_encode(RecHealthProfile::HEALTH_HISTORY_OBJECT)); empty history made by emon vai /Previous code

        $recruit->health_history = json_decode($recruit->health_history) ?? null;
        $recruit->health_issue_during_training = $recruit->health_issue_during_training ? json_decode($recruit->health_issue_during_training) : null;

        // dd($recruit);
        if ($request->view == 'print') {
            return view('report.recruitMedicalProfile.print.viewReport', compact('recruit'));
        } else {
            return view('report.recruitMedicalProfile.viewReport', compact('recruit'));
        }
    }

    public function filter(Request $request)
    {
        $rules = [
            'chest_no' => ['nullable', 'required_without_all:recruit_no,name,batch_id', 'regex:/^\d+(?:,\d+)*$/'],
            'recruit_no' => ['nullable', 'required_without_all:chest_no,name,batch_id', 'regex:/^\d+(?:,\d+)*$/'],
            'name' => ['nullable', 'required_without_all:chest_no,recruit_no,batch_id'],
            'batch_id' => ['nullable', 'required_without_all:chest_no,recruit_no,name'],
        ];

        $validator = Validator::make($request->all(), $rules);

        // $recruitNoArr = $request->recruit_no ? explode(',', $request->recruit_no) : null;
        // $chestNoArr = $request->chest_no ? explode(',', $request->chest_no) : null;

        if($validator->fails()){
            return redirect('recuitHealthProfile')->withInput($request->all())->withErrors($validator);
        }

        // dump($request->all());

        return redirect('recuitHealthProfile?generate=true&' . Arr::query($request->except('_token')));
    }

}
