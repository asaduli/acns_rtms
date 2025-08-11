<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePlannedRecruitRequest;
use App\Models\Recruit;
use App\Models\Batch;
use App\Models\Address;
use App\Models\EduLevel;
use App\Models\CloseRelativeInfo;
use App\Models\EarningInfo;
use App\Models\GeneralInfo;
use App\Models\Member;
use App\Models\OverseasRelative;
use App\Models\ServingRelative;
use App\Models\GovtJobExperience;
use App\Models\SpecialSkill;
use App\Models\AcademicActivity;
use App\Models\Appointment;
use App\Models\Bru;
use App\Models\Battery;
use App\Models\Board;
use App\Models\District;
use App\Models\Division;
use App\Models\Grade;
use App\Models\PoliticalActivity;
use App\Models\Profession;
use App\Models\RecDivision;
use App\Models\RelationFamily;
use App\Models\Skill;
use App\Models\Thana;
use App\Models\Trade;
use App\Models\TrainingYear;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class RecruitController extends Controller {



    // common properties for all  function
    
    
     public $batchArray;
     public $bruArray;
     public $tradeArray;
     public $religionArray;
     public $educationDivisionArray;
     public $educationBoardArray;
     public $educationGradeArray;
     public $skillArray;
     public $skillLevelArray;

     public function __construct(){

         $this->batchArray =  Batch::orderBy('id', 'asc')->where('status', '1')->pluck('name', 'id')->prepend(__('label.SELECT_BATCH_OPT'),'0')->toArray();
         $this->bruArray= Bru::orderBy('order')->pluck('name', 'id')->prepend(__('label.SELECT_BRU_OPT'),'0')->toArray();
         $this->religionArray = ['0' => __('label.SELECT_RELIGION_OPT'),'1' => __('label.ISLAM'),'2' => __('label.HINDUISM'), '3' => __('label.BUDDHISM'), '4' => __('label.CHRISTIANITY'),'5' => __('label.OTHERS')];
         $this->educationDivisionArray = RecDivision::orderBy('order')->pluck('name', 'id')->prepend(__('label.SELECT_DIVISION_OPT'),'0')->toArray();
         $this->educationBoardArray = Board::pluck('name', 'id')->prepend(__('label.SELECT_BOARD_OPT'),'0')->toArray();
         $this->educationGradeArray =  Grade::pluck('name', 'id')->prepend(__('label.SELECT_GRADE_OPT'),'0')->toArray();
         $this->skillArray = Skill::active()->get();
         $this->skillLevelArray = ['0' => __('label.SELECT_SKILL_LEVEL_OPT')] + Helper::skillLevel();
         $this->tradeArray = Trade::orderBy('order')
                            ->selectRaw("id, name, CASE WHEN type = 1 THEN 'Trade 1' WHEN type = 2 THEN 'Trade 2' END as type")
                            ->get()
                            ->groupBy('type')
                            ->transform(function($value, $index){
                                return $value->transform(fn($value, $index) => [$value['id'] => $value['name']])->mapWithKeys(fn($value) => $value);
                            })
                            ->toArray();
     }

    public function index(Request $request) {

        $qpArr = $request->all();

        $batchList =$this->batchArray;

        $batteryList =Battery::pluck('battery.name', 'battery.id')->prepend(__('label.SELECT_BATTERY_OPT'),'0')->toArray();  

        $nameArr = Recruit::where('status', '1')->orderBy('id', 'asc')->pluck('full_name');

        $targetArr = Recruit::join('batches', 'batches.id', '=', 'recruit.batch_id')
                            // ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                            ->leftJoin('recruit_to_squad',function($join){
                                $join->on('recruit_to_squad.recruit_id','recruit.id')
                                ->join('squad','squad.id','recruit_to_squad.squad_id');
                            })
                            ->leftJoin('battery_to_squad', function ($join) {
                                $join->on('battery_to_squad.squad_id', 'recruit_to_squad.squad_id')
                                ->join('battery','battery.id','battery_to_squad.battery_id');

                            })
                            // ->leftJoin('recruit_to_squad', 'recruit_to_squad.squad_id', 'recruit_to_squad.squad_id')
                            ->when($request->fil_batch_id, fn($query, $batchId) => $query->where('army_no', $batchId))
                            ->when($request->battery_id, fn($query, $batteryId) => $query->where('battery.id', $batteryId))
                            ->when($request->fil_search, fn($query, $name) => $query->where('full_name', 'LIKE', "%$name%"))
                            ->when($request->army_no, fn($query, $armyNo) => $query->whereIn('army_no', explode(',', $armyNo)))
                            ->when($request->recruit_no, fn($query, $recruitNo) => $query->whereIn('recruit_no', explode(',', $recruitNo)))

                            ->select('batches.name as batch_name','recruit.*','battery.name as battery')
                            ->orderBy('recruit.recruit_no', 'asc')
                            ->distinct('recruit.id')
                            // dd($targetArr);
                            ->paginate(Session::get('paginatorCount'));

                            // return $targetArr;
        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('recruit?page=' . $page);
        }

        return view('recruit.index')->with(compact('qpArr', 'nameArr', 'targetArr', 'batchList', 'batteryList'));
    }

    public function create(Request $request) {

        $qpArr = $request->all();
        $batchList = $this->batchArray;
        $bruArr = $this->bruArray;
        $religionList = $this->religionArray;
        $educationDivisionArr = $this->educationDivisionArray;
        $educationBoardArr = $this->educationBoardArray;
        $educationGradeArr = $this->educationGradeArray;
        $skill = $this->skillArray;
        $skillLevel = $this->skillLevelArray;
        $tradeArr = $this->tradeArray;

        return view('recruit.create')->with(compact('qpArr', 'batchList', 'bruArr', 'religionList', 'tradeArr','educationDivisionArr','educationBoardArr','educationGradeArr','skill','skillLevel'));
    }

    public function store(Request $request) {

        // dd($request->all());

        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        $messages = [
            '*.not_in' => 'The :attribute is required',
        ];
        $customAttributes = [
            'batch_id' => 'batch',
            'bru_id' => 'bru name',
            'trade_id' => 'trade',
            'religion_id' => 'religion',
            'height_feet' => 'height (feet)',
            'height_inch' => 'height (inch)',
            
            'ssc_division_id' => 'division',
            'ssc_board_id' => 'board',
            'ssc_grade_id' => 'grade',
            'ssc_result' => 'result',

            'hsc_division_id' => 'division',
            'hsc_board_id' => 'board',
            'hsc_grade_id' => 'grade',
            'hsc_result' => 'result',
            'sport_skill_id'=>'skill name',
            'sport_playing_level_id'=>'player skill level',
        ];
        $rules = [
            'batch_id' => ['required', 'not_in:0', Rule::exists(Batch::class, 'id')->where('status', '1')],
            'bru_id' => 'required|not_in:0',
            'trade_id' => ['nullable', Rule::exists(Trade::class, 'id')],
            'recruit_no' => 'required|numeric|unique:recruit',
            'army_no' => 'nullable|numeric|unique:recruit',
            'full_name' => 'required',
            'religion_id' => 'required|not_in:0',
            'mobile_no' => 'nullable',
            'height_feet' => 'required',
            'height_inch' => ['required_with:height_feet'],
            'is_player' => 'sometimes|accepted',
            'photo' => 'sometimes|nullable|max:250|mimes:jpeg,png,jpg',
            'status' => 'required|in:0,1',
            
            'ssc_division_id' => 'required|not_in:0|exists:App\Models\RecDivision,id',
            'ssc_board_id' => 'required|not_in:0|exists:App\Models\Board,id',
            'ssc_grade_id' => 'required|not_in:0|exists:App\Models\Grade,id',
            'ssc_result' => 'required',

            'hsc_division_id' => ['nullable', Rule::requiredIf(request()->hsc_board_id != '0' || request()->hsc_grade_id != '0' || request()->filled('hsc_result')), Rule::excludeIf(request()->hsc_division_id == '0' && request()->hsc_board_id == '0' && request()->hsc_grade_id == '0' && !request()->filled('hsc_result')), 'not_in:0', 'exists:App\Models\RecDivision,id'],
            'hsc_board_id' => ['nullable', Rule::requiredIf(request()->hsc_division_id != '0' || request()->hsc_grade_id != '0' || request()->filled('hsc_result')), Rule::excludeIf(request()->hsc_division_id == '0' && request()->hsc_board_id == '0' && request()->hsc_grade_id == '0' && !request()->filled('hsc_result')), 'not_in:0', 'exists:App\Models\Grade,id'],
            'hsc_grade_id' => ['nullable', Rule::requiredIf(request()->hsc_division_id != '0' || request()->hsc_board_id != '0' || request()->filled('hsc_result')), Rule::excludeIf(request()->hsc_division_id == '0' && request()->hsc_board_id == '0' && request()->hsc_grade_id == '0' && !request()->filled('hsc_result')), 'not_in:0', 'exists:App\Models\Grade,id'],
            'hsc_result' => ['nullable', Rule::requiredIf(request()->hsc_division_id != '0' || request()->hsc_board_id != '0' || request()->hsc_grade_id != '0')],

            'sport_skill_id' => [Rule::excludeIf(request()->missing('is_player')), Rule::requiredIf(request()->is_player =='1'),'not_in:0', Rule::exists(Skill::class, 'id')->where('type', '1')],
            'sport_playing_level_id' => [Rule::excludeIf(request()->missing('is_player')),Rule::requiredIf(request()->is_player =='1'),'not_in:0',Rule::in(array_keys(Helper::skillLevel()))],
        ];

        $validator = Validator::make($request->all(), $rules, $messages, $customAttributes);

        if ($validator->fails()) {
            return redirect('recruit/create' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }

        $validatedData = $validator->safe()->collect();

        $fileName = null;
        if ($file = $validatedData->get('photo')) {
            $fileName = uniqid() . "_" . Auth::id() . "." . $file->getClientOriginalExtension();
            $file->move('public/uploads/recruit', $fileName);
        }

        DB::beginTransaction();
        try {
            $target = new Recruit;
            $target->batch_id = $validatedData->get('batch_id');
            $target->bru_id = $validatedData->get('bru_id');
            // $target->trade_id = $validatedData->get('trade_id');
            $target->recruit_no = $validatedData->get('recruit_no');
            $target->army_no = $validatedData->get('army_no');
            $target->full_name = $validatedData->get('full_name');
            $target->religion_id = $validatedData->get('religion_id');
            $target->mobile_no = $validatedData->get('mobile_no');
            $target->height_feet = $validatedData->get('height_feet');
            $target->height_inch = $validatedData->get('height_inch');
            $target->is_player = $validatedData->get('is_player', '0');
            $target->status = $validatedData->get('status');
            $target->photo = $fileName;
            $target->save();

            if($validatedData->get('trade_id')){
                $target->recruitToTrade()->create([
                    'trade_id' => $validatedData->get('trade_id'),
                    'trade_allocation_type' => '1',
                ]);
            }
             #region education
            $education = new EduLevel;
            $education->recruit_id = $target->id;
            $education->academic_level_id = 1; // 1 for ssc
            $education->grade_id = $validatedData->get('ssc_grade_id');
            $education->board_id = $validatedData->get('ssc_board_id');
            $education->division = $validatedData->get('ssc_division_id');
            $education->result = $validatedData->get('ssc_result');
            $education->save();

            if($validatedData->has(['hsc_division_id', 'hsc_grade_id', 'hsc_result'])){
                $education = new EduLevel;
                $education->recruit_id = $target->id;
                $education->academic_level_id = 2; // 1 for ssc
                $education->grade_id = $validatedData->get('hsc_grade_id');
                $education->board_id = $validatedData->get('hsc_board_id');
                $education->division = $validatedData->get('hsc_division_id');
                $education->result = $validatedData->get('hsc_result');
                $education->save();
            }
            #endregion education

            if($validatedData->has(['is_player'])){
                $skill = new SpecialSkill;
                $skill->recruit_id = $target->id;
                $skill->rec_skill_id = $validatedData->get('sport_skill_id');
                $skill->level = $validatedData->get('sport_playing_level_id');
                $skill->save();
        }

            $target->push();
            DB::commit();
        } catch (\Exception $e) {
            File::delete(public_path("uploads/recruit/$fileName"));
            DB::rollback();
            throw $e;
            Session::flash('error', __('label.RECRUIT_COULD_NOT_BE_CREATED'));
            return redirect('recruit/create' . $pageNumber);
        }

        Session::flash('success', __('label.RECRUIT_CREATED_SUCCESSFULLY'));
        return redirect('recruit');
    }

    public function edit(Request $request, $id) {


        // dd(Recruit::find($id)->isPlanned());
        $qpArr = $request->all();
        $target = Recruit::find($id);

        if (is_null($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('recruit');
        }

        $qpArr = $request->all();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::orderBy('id', 'asc')
                                                                    ->when($target->isPlanned(), fn($query) => $query->where('status', '0'),
                                                                    fn($query) => $query->where('status', '1'))
                                                                    // ->where('status', '1')
                                                              ->pluck('name', 'id')->toArray();
        $bruArr = $this->bruArray;
        $religionList = $this->religionArray;
        $educationDivisionArr =$this->educationDivisionArray;
        $educationBoardArr = $this->educationBoardArray;
        $educationGradeArr = $this->educationGradeArray;
        $tradeArr = $this->tradeArray;
        $skill = $this->skillArray;
        $skillLevel = $this->skillLevelArray;
            
        return view('recruit.edit')->with(compact('qpArr', 'target', 'batchList', 'bruArr', 'religionList', 'tradeArr','educationDivisionArr','educationBoardArr','educationGradeArr','skill','skillLevel'));
    }

    public function update(Request $request, $id) {

        $target = Recruit::find($id);
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];

        $messages = [
            '*.not_in' => 'The :attribute is required',
        ];
        $customAttributes = [
            'batch_id' => 'batch',
            'bru_id' => 'bru name',
            'trade_id' => 'trade',
            'religion_id' => 'religion',
            'height_feet' => 'height (feet)',
            'height_inch' => 'height (inch)',
             'ssc_division_id' => 'division',
            'ssc_board_id' => 'board',
            'ssc_grade_id' => 'grade',
            'ssc_result' => 'result',

            'hsc_division_id' => 'division',
            'hsc_board_id' => 'board',
            'hsc_grade_id' => 'grade',
            'hsc_result' => 'result',
            'sport_skill_id'=>'skill name',
            'sport_playing_level_id'=>'player skill level',
        ];
        $rules = [
            'batch_id' => ['required', 'not_in:0', Rule::exists(Batch::class, 'id')->where('status', '1')],
            'bru_id' => 'required|not_in:0',
            'trade_id' => ['nullable', Rule::exists(Trade::class, 'id')],
            'recruit_no' => ['required', 'numeric', Rule::unique(Recruit::class)->ignore($target)],
            'army_no' => ['nullable', 'numeric', Rule::unique(Recruit::class)->ignore($target)],
            'full_name' => 'required',
            'religion_id' => 'required|not_in:0',
            'mobile_no' => 'nullable',
            'height_feet' => ['nullable', 'required_with:height_inch'],
            'height_inch' => ['nullable', 'required_with:height_feet'],
            'is_player' => 'sometimes|accepted',
            'photo' => 'sometimes|nullable|max:250|mimes:jpeg,png,jpg',
            'status' => 'required|in:0,1',
            'ssc_division_id' => 'required|not_in:0|exists:App\Models\RecDivision,id',
            'ssc_board_id' => 'required|not_in:0|exists:App\Models\Board,id',
            'ssc_grade_id' => 'required|not_in:0|exists:App\Models\Grade,id',
            'ssc_result' => 'required',

            'hsc_division_id' => ['nullable', Rule::requiredIf(request()->hsc_board_id != '0' || request()->hsc_grade_id != '0' || request()->filled('hsc_result')), Rule::excludeIf(request()->hsc_division_id == '0' && request()->hsc_board_id == '0' && request()->hsc_grade_id == '0' && !request()->filled('hsc_result')), 'not_in:0', 'exists:App\Models\RecDivision,id'],
            'hsc_board_id' => ['nullable', Rule::requiredIf(request()->hsc_division_id != '0' || request()->hsc_grade_id != '0' || request()->filled('hsc_result')), Rule::excludeIf(request()->hsc_division_id == '0' && request()->hsc_board_id == '0' && request()->hsc_grade_id == '0' && !request()->filled('hsc_result')), 'not_in:0', 'exists:App\Models\Grade,id'],
            'hsc_grade_id' => ['nullable', Rule::requiredIf(request()->hsc_division_id != '0' || request()->hsc_board_id != '0' || request()->filled('hsc_result')), Rule::excludeIf(request()->hsc_division_id == '0' && request()->hsc_board_id == '0' && request()->hsc_grade_id == '0' && !request()->filled('hsc_result')), 'not_in:0', 'exists:App\Models\Grade,id'],
            'hsc_result' => ['nullable', Rule::requiredIf(request()->hsc_division_id != '0' || request()->hsc_board_id != '0' || request()->hsc_grade_id != '0')],

            'sport_skill_id' => [Rule::excludeIf(request()->missing('is_player')), Rule::requiredIf(request()->is_player =='1'),'not_in:0', Rule::exists(Skill::class, 'id')->where('type', '1')],
            'sport_playing_level_id' => [Rule::excludeIf(request()->missing('is_player')),Rule::requiredIf(request()->is_player =='1'),'not_in:0',Rule::in(array_keys(Helper::skillLevel()))],
        ];

        $validator = Validator::make($request->all(), $rules, $messages, $customAttributes);
      

        if ($validator->fails()) {
            return redirect('recruit/' . $id . '/edit' . $pageNumber)       
                            ->withInput()
                            ->withErrors($validator);
        }

        $validatedData = $validator->safe()->collect();

        $fileName = null;
        if ($file = $validatedData->get('photo')) {
            File::delete(public_path("uploads/recruit/$target->photo"));
            $fileName = uniqid() . "_" . Auth::id() . "." . $file->getClientOriginalExtension();
            $file->move('public/uploads/recruit', $fileName);
        }


        DB::beginTransaction();
        try {
            $target->batch_id = $validatedData->get('batch_id');
            $target->bru_id = $validatedData->get('bru_id');
            // $target->trade_id = $validatedData->get('trade_id');
            $target->recruit_no = $validatedData->get('recruit_no');
            $target->army_no = $validatedData->get('army_no');
            $target->full_name = $validatedData->get('full_name');
            $target->religion_id = $validatedData->get('religion_id');
            $target->mobile_no = $validatedData->get('mobile_no');
            $target->height_feet = $validatedData->get('height_feet');
            $target->height_inch = $validatedData->get('height_inch');
            $target->is_player = $validatedData->get('is_player', '0');
            $target->status = $validatedData->get('status');
            $target->photo = $fileName ?? $target->photo;

            if($target->recruitToTrade){
                $target->recruitToTrade->trade_id = $validatedData->get('trade_id');
            }else if($validatedData->get('trade_id')){
                $target->recruitToTrade()->create([
                    'trade_id' => $validatedData->get('trade_id'),
                    'trade_allocation_type' => '1',
                ]);
            }

            #region ssc result
            if($target->educationSsc){
            $target->educationSsc->grade_id = $validatedData->get('ssc_grade_id');
            $target->educationSsc->board_id = $validatedData->get('ssc_board_id');
            $target->educationSsc->division = $validatedData->get('ssc_division_id');
            $target->educationSsc->result = $validatedData->get('ssc_result');

            }else{
             $target->educationSsc()->create([
            'academic_level_id' => 1, // 1 for ssc
            'recruit_id' => $target->id,
            'grade_id' => $validatedData->get('ssc_grade_id'),
            'board_id' => $validatedData->get('ssc_board_id'),
            'division' => $validatedData->get('ssc_division_id'),
            'result' => $validatedData->get('ssc_result')
             ]);

            }
            #endregion 

            #region Hsc result

            if($target->educationHsc){
                $target->educationHsc->grade_id = $validatedData->get('hsc_grade_id');
                $target->educationHsc->board_id = $validatedData->get('hsc_board_id');
                $target->educationHsc->division = $validatedData->get('hsc_division_id');
                $target->educationHsc->result = $validatedData->get('hsc_result');
            }else if($validatedData->has(['hsc_division_id', 'hsc_grade_id', 'hsc_result'])){
                $target->educationHsc()->create([
                         'recruit_id' => $target->id,
                         'academic_level_id' => 2, // 1 for ssc
                         'grade_id' => $validatedData->get('hsc_grade_id'),
                         'board_id' => $validatedData->get('hsc_board_id'),
                         'division' => $validatedData->get('hsc_division_id'),
                         'result' => $validatedData->get('hsc_result')
                      ]);
                        
            }

            if($validatedData->has('is_player')){

                if($target->SpecialSkill->first()){
                     $target->SpecialSkill[0]->rec_skill_id = $validatedData->get('sport_skill_id');
                     $target->SpecialSkill[0]->level = $validatedData->get('sport_playing_level_id');
                }else{
                     $target->SpecialSkill()->create([
                    'recruit_id' => $target->id,
                    'rec_skill_id' => $validatedData->get('sport_skill_id'),
                    'level' => $validatedData->get('sport_playing_level_id'),
                     ]);

                }
            }else{

                   SpecialSkill::find($target->SpecialSkill[0]->id)->delete();

            }

            #endregion
   

            // dd($target);
 
            $target->push();

            DB::commit();
        } catch (\Exception $e) {
            File::delete(public_path("uploads/recruit/$fileName"));
            DB::rollback();
            throw $e;
            Session::flash('error', __('label.RECRUIT_COULD_NOT_BE_UPDATED'));
            return redirect('recruit/' . $id . '/edit' . $pageNumber);
        }

        Session::flash('success', __('label.RECRUIT_UPDATED_SUCCESSFULLY'));
        return redirect('recruit' . $pageNumber);
    }

    public function destroy(Request $request, $id) {

        $target = Recruit::findOrFail($id);
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update
        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }

        //Check Dependency before deletion
        $dependencyArr = ['RecruitToSquad' => 'recruit_id', 'Marking' => 'recruit_id'
            , 'ObservationMarking' => 'recruit_id', 'RecruitToSquad' => 'recruit_id', /* 'RecruitToTrade' => 'recruit_id' */];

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

        File::delete(public_path("public/uploads/recruit/$target->photo"));

        if ($target->delete()) {
            Session::flash('error', __('label.RECRUIT_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.RECRUIT_COULD_NOT_BE_DELETED'));
        }
        return redirect('recruit' . $pageNumber);
    }

    public function filter(Request $request) {

        // $recruitNo = Helper::arrayToStringUseComma($request->recruit_no);
        // $armyNo = Helper::arrayToStringUseComma($request->army_no);
        // dd($request->all());

        $url = "fil_search=$request->fil_search&fil_batch_id=$request->fil_batch_id&recruit_no=$request->recruit_no&army_no=$request->army_no&battery_id=$request->battery_id";
        return Redirect::to('recruit?' . $url);
    }

    public function createPlannedRecruit(Request $request) {

        $qpArr = $request->all();

        $trainingYearArr = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '0')->pluck('name', 'id')->toArray();

        $batchList = array('0' => __('label.SELECT_BATCH_OPT'));
        $batchList += old('training_year_id') ? Batch::where('training_year_id', old('training_year_id'))->pluck('name', 'id')->toArray() : [];

        $bloodGroupList = array('0'=>__('label.SELECT_BLOOD_GROUP_OPT')) + Helper::bloodGroup();
        $professionArr = ['0'=>__('label.SELECT_PROFESSION_OPT')] + Profession::orderBy('order')->pluck('name', 'id')->toArray();
        $brotherOrSister = ['0' => __('label.SELECT_RELATION_OPT')] + RelationFamily::whereIn('name', ['brother', 'sister'])->pluck('name', 'id')->toArray();

        $divisionArr = ['0'=>__('label.SELECT_DIVISION_OPT')] + Division::pluck('name', 'id')->toArray();

        $permanentDistrictArr = ['0'=>__('label.SELECT_DISTRICT_OPT')];
        $permanentThanaArr  = ['0' => __('label.SELECT_THANA_OPT')];
        $permanentDistrictArr += old('permanent_division_id') ? District::where('division_id', old('permanent_division_id'))->pluck('name', 'id')->toArray() : [];
        $permanentThanaArr += old('permanent_district_id') ? Thana::where('district_id', old('permanent_district_id'))->pluck('name', 'id')->toArray() : [];

        $presentDistrictArr = ['0'=>__('label.SELECT_DISTRICT_OPT')];
        $presentThanaArr  = ['0' => __('label.SELECT_THANA_OPT')];
        $presentDistrictArr += old('present_division_id') ? District::where('division_id', old('present_division_id'))->pluck('name', 'id')->toArray() : [];
        $presentThanaArr += old('present_district_id') ? Thana::where('district_id', old('present_district_id'))->pluck('name', 'id')->toArray() : [];

        $educationDivisionArr = $this->educationDivisionArray;
        $educationBoardArr = $this->educationBoardArray;
        $educationGradeArr = $this->educationGradeArray;
        $bruArr = $this->bruArray;
        $skill = $this->skillArray;
         $skillLevel = $this->skillLevelArray;
        $religionArr = $this->religionArray;

        // session()->flash('error', 'ok');

        return view('recruit.createPlannedRecruit')->with(compact('qpArr', 'batchList', 'religionArr', 'trainingYearArr', 'brotherOrSister',
                                                                'bloodGroupList', 'professionArr', 'divisionArr', 'permanentDistrictArr', 'permanentThanaArr',
                                                                'presentDistrictArr', 'presentThanaArr',
                                                                'educationDivisionArr', 'educationBoardArr', 'educationGradeArr', 'bruArr', 'skill', 'skillLevel'));
    }

    public function storePlannedRecruit(StorePlannedRecruitRequest $request){

        // dd($request);
        $validatedData = $request->safe()->collect();
        // dd($validatedData);

        if($validatedData->has('present_address_is_same_as_permanent_address')){
            $validatedData = $validatedData->merge([
                                'present_division_id' => $validatedData->get('permanent_division_id'),
                                'present_district_id' => $validatedData->get('permanent_district_id'),
                                'present_thana_id' => $validatedData->get('permanent_thana_id'),
                                'present_post_office' => $validatedData->get('permanent_post_office'),
                                'present_village' => $validatedData->get('permanent_village'),
                            ]);
        }

        DB::beginTransaction();
        try {

            #region recruit
            // $file = $request->file('photo');
            $fileName = null;
            if ($file = $validatedData->get('photo')) {
                $fileName = uniqid() . "_" . Auth::user()->id . "." . $file->getClientOriginalExtension();
                $uploadSuccess = $file->move('public/uploads/recruit', $fileName);
            }

            $recruit = new Recruit;
            $recruit->batch_id = $validatedData->get('batch_id');
            $recruit->full_name = $validatedData->get('full_name');
            $recruit->mobile_no = $validatedData->get('mobile_no');
            $recruit->photo = $fileName;
            $recruit->bru_id = $validatedData->get('bru_id');
            $recruit->height_feet = $validatedData->get('height_feet');
            $recruit->height_inch = $validatedData->get('height_inch');
            $recruit->religion_id = $validatedData->get('religion_id');
            $recruit->save();
            #endregion recruit

            #region father-mother
            $recFamilyMember = new Member;
            $recFamilyMember->recruit_id = $recruit->id;
            $recFamilyMember->relation_family_id = 1; // 1 for father
            $recFamilyMember->name = $validatedData->get('father_name');
            $recFamilyMember->profession_id = $validatedData->get('father_profession_id');
            $recFamilyMember->mobile = $validatedData->get('father_phone');
            $recFamilyMember->save();

            $recFamilyMember = new Member;
            $recFamilyMember->recruit_id = $recruit->id;
            $recFamilyMember->relation_family_id = 2; // 2 for mother
            $recFamilyMember->name = $validatedData->get('mother_name');
            $recFamilyMember->profession_id = $validatedData->get('mother_profession_id');
            $recFamilyMember->mobile = $validatedData->get('mother_phone');
            $recFamilyMember->save();
            #endregion father-mother

            #region sibling
            collect($validatedData->get('sibling'))->filter()->each(function($value, $index) use($recruit){
                $recSibling = new Member;
                $recSibling->recruit_id = $recruit->id;
                $recSibling->relation_family_id = $value['sibling_relation_id'];
                $recSibling->name = $value['sibling_name'];
                $recSibling->save();
            });
            #endregion sibling

            #region permanent-present address
            $address = new Address;
            $address->recruit_id = $recruit->id;

            $address->permanent_division_id = $validatedData->get('permanent_division_id');
            $address->permanent_district_id = $validatedData->get('permanent_district_id');
            $address->permanent_thana_id = $validatedData->get('permanent_thana_id');
            $address->permanent_post_office = $validatedData->get('permanent_post_office');
            $address->permanent_vil_road_house = $validatedData->get('permanent_village');

            $address->same_as_permanent = $validatedData->get('present_address_is_same_as_permanent_address', '0');

            $address->present_division_id = $validatedData->get('present_division_id');
            $address->present_district_id = $validatedData->get('present_district_id');
            $address->present_thana_id = $validatedData->get('present_thana_id');
            $address->present_post_office = $validatedData->get('present_post_office');
            $address->present_vil_road_house = $validatedData->get('present_village');
            $address->save();
            #endregion permanent-present address

            #region education
            $education = new EduLevel;
            $education->recruit_id = $recruit->id;
            $education->academic_level_id = 1; // 1 for ssc
            $education->grade_id = $validatedData->get('ssc_grade_id');
            $education->board_id = $validatedData->get('ssc_board_id');
            $education->division = $validatedData->get('ssc_division_id');
            $education->result = $validatedData->get('ssc_result');
            $education->save();

            if($validatedData->has(['hsc_division_id', 'hsc_grade_id', 'hsc_result'])){
                $education = new EduLevel;
                $education->recruit_id = $recruit->id;
                $education->academic_level_id = 2; // 1 for ssc
                $education->grade_id = $validatedData->get('hsc_grade_id');
                $education->board_id = $validatedData->get('hsc_board_id');
                $education->division = $validatedData->get('hsc_division_id');
                $education->result = $validatedData->get('hsc_result');
                $education->save();
            }
            #endregion education

            #region skill
            collect($validatedData->get('other_skill_id'))->each(function($value, $index) use($recruit){
                $skill = new SpecialSkill;
                $skill->recruit_id = $recruit->id;
                $skill->rec_skill_id = $value;
                $skill->save();
            });

            if($validatedData->has(['sport_skill_id'])){
                $skill = new SpecialSkill;
                $skill->recruit_id = $recruit->id;
                $skill->rec_skill_id = $validatedData->get('sport_skill_id');
                $skill->level = $validatedData->get('sport_playing_level_id');
                $skill->save();
            }
            #endregion skill

        } catch (\Throwable $th) {
            File::delete(public_path("uploads/recruit/$fileName"));
            DB::rollBack();
            throw $th;
            Session::flash('error', __('label.RECRUIT_COULD_NOT_BE_CREATED'));
            return redirect('recruit/createPlannedRecruit')->withInput();
        }
        DB::commit();
        Session::flash('success', __('label.RECRUIT_CREATED_SUCCESSFULLY'));
        return redirect('recruit');
    }

}
