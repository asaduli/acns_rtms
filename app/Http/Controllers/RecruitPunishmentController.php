<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Punishment;
use App\Models\Recruit;
use App\Models\RecruitToPunishment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

class RecruitPunishmentController extends Controller
{

    public function index(Request $request){
        $qpArr = $request->all();

        // $activeBatch = Batch::active()->first();
        $targetArr = Batch::active()
                            ->first()
                            ->recruits()
                            ->join('recruit_to_punishment', function($join) {
                                $join->on('recruit_to_punishment.recruit_id', 'recruit.id');
                                    // ->where('recruit.batch_id', $activeBatch->id);
                            })
                            ->join('punishments', 'punishments.id', 'recruit_to_punishment.punishment_id')
                            ->when($request->recruit_name, fn($query, $recruitName) => $query->where('recruit.full_name', 'like', "%$recruitName%"))
                            ->when($request->recruit_no, fn($query, $recruitNo) => $query->where('recruit.recruit_no', $recruitNo))
                            ->select('punishments.name as punishment', 'recruit_to_punishment.*',
                                    'recruit.photo', 'recruit.army_no', 'recruit.recruit_no', 'recruit.full_name')
                            ->orderByDesc('recruit_to_punishment.date')
                            ->orderBy('recruit.full_name')
                            ->paginate(Session::get('paginatorCount'));

        // return $targetArr;

        $modifiedTargetArr = $targetArr->getCollection()
                        ->groupBy(['date'])
                        ->transform(function($value, $index){
                            $value->transform(function($value1, $index) use($value){
                                if($index == 0){
                                    $value1->dateRowSpan = $value->count();
                                }
                                return $value1;
                            });
                            // return dd($value);
                            return $value->groupBy('punishment_id')
                                        ->transform(function($valueX, $index){
                                            return $valueX->transform(function($valueB, $index) use($valueX){
                                                        if($index == 0){
                                                            $valueB->punishmentRowSpan = $valueX->count();
                                                        }
                                                        return $valueB;
                                                    });
                                            // return $valueX;
                                        });
                        })
                        ->flatten(2);

        // dd($modifiedTargetArr->toArray());
        $targetArr->setCollection($modifiedTargetArr);
        // return $targetArr;

        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = $qpArr['page'] - 1;
            return redirect("punishments/?page=$page");
        }

        return view('recruitPunishment.index')->with(compact('targetArr','qpArr'));
    }

    public function create(Request $request){
        $qpArr = $request->all();
        $recruitNoArr = ['0' => __('label.SELECT_RECRUIT_OPT')] + Batch::active()
                                                                        ->first()
                                                                        ->recruits()
                                                                        ->selectRaw("CONCAT(recruit_no, ' (', full_name, ')') as recruit_no, id")
                                                                        ->pluck('recruit_no', 'id')
                                                                        ->toArray();
        $punishmentIdArr = ['0' => __('label.SELECT_PUNISHMENT_OPT')] + Punishment::active()->pluck('name', 'id')->toArray();
        return view('recruitPunishment.create')->with(compact('qpArr', 'recruitNoArr', 'punishmentIdArr'));
    }

    public function store(Request $request){

        // dd($request->all());
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';

        $rule = [
            'recruit_id' => ['required', 'not_in:0', Rule::exists(Recruit::class, 'id')->where('batch_id', Batch::active()->value('id'))],
            'date' => ['required', 'date'],
            'punishment_id' => ['required', 'not_in:0', Rule::exists(Punishment::class, 'id')->where('status', '1')],
            'remarks' => ['nullable'],
        ];
        $messages = [
            '*.not_in' => 'The :attribute field is required',
        ];
        $customAttributes = [
            'punishment_id' => 'punishment',
        ];
        $validatedData = collect($request->validate($rule, $messages, $customAttributes));

        // dd($validatedData);
        Recruit::find($validatedData->get('recruit_id'))
                ->punishments()
                ->attach($validatedData->get('punishment_id'), $validatedData->only(['date', 'remarks'])->toArray() + ['created_by' => Auth::id(), 'updated_by' => Auth::id()]);

        // if ($target->save()) {
        //     Helper::insertOrder($this->model, $request->order, $target->id);
        //     Session::flash('success', __('label.PUNISHMENT_ADDED_SUCCESSFULLY'));
        //     return redirect('punishments');
        // } else {
        //     Session::flash('error', __('label.PUNISHMENT_COULD_NOT_BE_ADDED'));
        //     return redirect("punishments/create$pageNumber");
        // }
        Session::flash('success', __('label.RECRUIT_PUNISHMENT_RECORD_CREATED_SUCCESSFULLY'));
        return redirect('recruitPunishment');
    }

    public function getPunishment(Request $request){
        $recruit = Batch::active()->first()->recruits()->where('id', $request->query('recruit_id'))->first();
        $recruit->punishments = $recruit->punishments()->wherePivot('date', $request->query('date'))->get();

        $html = view('recruitPunishment.getPunishment', compact('recruit'))->render();
        return response(['html' => $html]);
    }

    public function edit(Request $request, $id){

        $qpArr = $request->all();
        $target = RecruitToPunishment::with(['recruit', 'punishment'])->find($id);

        $punishmentIdArr = ['0' => __('label.SELECT_PUNISHMENT_OPT')] + Punishment::active()->pluck('name', 'id')->toArray();
        $recruit = $target->recruit()->selectRaw("CONCAT(recruit_no, ' (', full_name, ')') as recruit_no, id")->first();

        // if (is_null($target)) {
            // Session::flash('error', __('label.INVALID_DATA_ID'));
            // return redirect('punishments');
        // }
        return view('recruitPunishment.edit')->with(compact('qpArr', 'target', 'recruit', 'punishmentIdArr'));
    }

    public function update(Request $request, $id){

        // dd($request->all(), $id);
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];

        $rule = [
            'date' => ['required', 'date'],
            'punishment_id' => ['required', 'not_in:0', Rule::exists(Punishment::class, 'id')->where('status', '1')],
            'remarks' => ['nullable'],
        ];
        $messages = [
            '*.not_in' => 'The :attribute field is required',
        ];
        $customAttributes = [
            'punishment_id' => 'punishment',
        ];
        $validatedData = collect($request->validate($rule, $messages, $customAttributes));

        $recruitPunishment = RecruitToPunishment::find($id);
        $recruitPunishment->date = $validatedData->get('date');
        $recruitPunishment->punishment_id = $validatedData->get('punishment_id');
        $recruitPunishment->remarks = $validatedData->get('remarks');

        if ($recruitPunishment->save()) {
            Session::flash('success', __('label.RECRUIT_PUNISHMENT_RECORD_UPDATED_SUCCESSFULLY'));
            return redirect("recruitPunishment$pageNumber");
        } else {
            Session::flash('error', __('label.RECRUIT_PUNISHMENT_RECORD_COULD_NOT_BE_UPDATED'));
            return redirect("recruitPunishment/$id/edit$pageNumber");
        }
    }

    public function destroy(Request $request, $id){

        $target = RecruitToPunishment::find($id);

        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? "?page={$qpArr['page']}" : '?page=';

        if (is_null($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }

        //Check Dependency before deletion
        // $dependencyArr = ['User' => 'branch_id'];

        // foreach ($dependencyArr as $model => $key) {
        //     $namespacedModel = '\\App\\Models\\' . $model;
        //     $dependentData = $namespacedModel::where($key, $id)->first();
        //     if (!empty($dependentData)) {
        //         Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
        //         return redirect('branch' . $pageNumber);
        //     }
        // }

        if ($target->delete()) {
            Session::flash('error', __('label.RECRUIT_PUNISHMENT_RECORD_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.RECRUIT_PUNISHMENT_RECORD_COULD_NOT_BE_DELETED'));
        }
        return redirect("recruitPunishment$pageNumber");
    }

    public function filter(Request $request){
        // dd($request->all());
        $url = "recruit_name=$request->recruit_name&recruit_no=$request->recruit_no";
        return Redirect::to("recruitPunishment?$url");
    }






























    // public function index(Request $request) {

    //     // $batch = Batch::active()->with(['recruits' => fn($query) => $query,
    //     //                                 'recruits.punishments'])->first();
    //                                                         // ->recruits()
    //                                                         // ->has('punishments')

    //                                                         // ->get();
    //     $activeBatch = Batch::active()->first();

    //     // $var = RecruitToPunishment::with(['recruit' => function($query) use($batch){
    //     //                                 $query->where('batch_id', $batch->id);
    //     //                             }])->get();
    //     // $var = RecruitToPunishment::with('recruit')->get();
    //     $recruitPunishments = Recruit::join('recruit_to_punishment', function($join) use($activeBatch){
    //                         $join->on('recruit_to_punishment.recruit_id', 'recruit.id')
    //                             ->where('recruit.batch_id', $activeBatch->id);
    //                     })
    //                     ->join('punishments', 'punishments.id', 'recruit_to_punishment.punishment_id')
    //                     ->select('punishments.name as punishment', 'recruit_to_punishment.*',
    //                             'recruit.photo', 'recruit.army_no', 'recruit.recruit_no', 'recruit.full_name')
    //                     ->orderByDesc('recruit_to_punishment.date')
    //                     ->orderBy('recruit.full_name')
    //                     ->paginate(Session::get('paginatorCount'));

    //     dd($recruitPunishments);

    //     //change page number after delete if no data has current page
    //     if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
    //         $page = $qpArr['page'] - 1;
    //         return redirect("punishments/?page=$page");
    //     }

    //     // dd($var->toArray());
    //     // dd($batch);
    //     // if($request->hasAny(['name', 'recruit_no'])){
    //     //     $batch->load(['recruits' => function($query){
    //     //         $query->when(request('name'), fn($query, $name) => $query->where('full_name', 'like', "%$name%"))
    //     //             ->when(request('recruit_no'), fn($query, $recruitNo) => $query->whereIn('recruit_no', str($recruitNo)->explode(',')));
    //     //     }]);
    //     // }
    //     // dd($batch);

    //     // if($batch->relationLoaded('recruits')){
    //         // dd($batch->recruits);
    //     // }
    //     // $batch = Batch::active()->first()->recruits()->join()

    //     return view('recruitPunishment.index')->with(compact('recruitPunishments', 'activeBatch'));
    // }

    // public function getDropRecruit(Request $request) {
    //     $qpArr = $request->all();

    //     $target = Recruit::where('recruit.id', $request->recruit_id)
    //                     ->join('batches', 'batches.id', '=', 'recruit.batch_id')
    //                     ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
    //                     ->join('center', 'center.id', '=', 'recruit.center_id')
    //                     ->select('arms_service.code as arms_service_code', 'batches.name as batch_name', 'center.name as center_name','recruit.*')->first();

    //     $dropStatus = DropStatus::orderBy('id', 'asc')->pluck('name', 'id')->toArray();

    //     $dropCategoryArr = DropCategory::with('subCategory')->select('name', 'id')->where('parent_id', '0')->get();

    //     $groupListArr = array();

    //     $dropCatListArr = [];
    //     foreach ($dropCategoryArr as $dropCatArr) {
    //         foreach ($dropCatArr->subCategory as $dropCat) {
    //             $dropCatListArr[$dropCatArr->name][$dropCat->id] = $dropCat->name;
    //         }
    //     }

    //     $categoryList = array('0' => __('label.SELECT_CATEGORY_OPT')) + $dropCatListArr;
    //     $view = view('dropRecruit.dropRecruit', compact('qpArr', 'target', 'dropStatus', 'categoryList'))->render();
    //     return response()->json(['html' => $view]);
    // }

    // public function getPunishmentModal(Request $request) {

    //     // dd($request->all());
    //     $recruit = Recruit::find($request->recruit_id);
    //     // dd($recruit->toArray(), RecruitToPunishment::all()->toArray());
    //     $view = view('recruitPunishment.recruitPunishment')->render();
    //     return response()->json(['html' => $view]);
    // }

    // public function savevDropRecruit(Request $request) {
    //     // echo '<pre>';
    //     // print_r($request->all());
    //     // exit;
    //     $messages = [
    //         'drop_sts_id.not_in' => 'Drop Status field is required.',
    //     ];
    //     $rules = [
    //         'drop_date' => 'required',
    //         'drop_remarks' => 'required',
    //         'drop_sts_id' => 'required|not_in:0',
    //         'drop_category_id' => 'required|not_in:0',
    //     ];
    //     $validator = Validator::make($request->all(), $rules, $messages);
    //     if ($validator->fails()) {
    //         return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
    //     } else {
    //         $update = Recruit::where('id', $request->recruit_id)->update(['drop_sts_id' => $request->drop_sts_id, 'drop_date' => $request->drop_date
    //             , 'drop_status' => '1', 'drop_remarks' => $request->drop_remarks, 'drop_category_id' => $request->drop_category_id]);
    //         if ($update) {
    //             return json_encode(['response' => true]);
    //         }
    //     }
    // }

    // public function filter(Request $request) {

    //     // dd($request->all());
    //     // $name = Helper::arrayToStringUseComma($request->name);
    //     // $recruitNo = Helper::arrayToStringUseComma($request->recruit_no);
    //     $url ="name=$request->name&recruit_no=$request->recruit_no";
    //     return Redirect::to('recruitPunishment?' . $url);
    // }
}
