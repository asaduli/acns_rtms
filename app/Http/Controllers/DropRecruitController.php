<?php

namespace App\Http\Controllers;

use App\Models\Recruit;
use App\Models\Batch;
use App\Models\DropCategory;
use App\Models\DropLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class DropRecruitController extends Controller {

    public function index(Request $request) {

        //passing param for custom function
        $qpArr = $request->all();

        $activeBatch = Batch::active()->first();

        $targetArr = $activeBatch->recruits()
                                ->with('dropLog')
                                // ->leftJoin('recruit_to_squad',function($join){
                                //     $join->on('recruit_to_squad.recruit_id','recruit.id')
                                //     ->join('squad','squad.id','recruit_to_squad.squad_id');
                                // })
                                // ->leftJoin('battery_to_squad', function ($join) {
                                //     $join->on('battery_to_squad.squad_id', 'recruit_to_squad.squad_id')
                                //     ->join('battery','battery.id','battery_to_squad.battery_id');

                                // })
                                // ->when($request->batch_id, fn($query, $batchId) => $query->where('army_no', $batchId))
                                // ->when($request->battery_id, fn($query, $batteryId) => $query->where('battery.id', $batteryId))
                                ->when($request->name, fn($query, $name) => $query->where('full_name', 'LIKE', "%$name%"))
                                ->when($request->army_no, fn($query, $armyNo) => $query->whereIn('army_no', explode(',', $armyNo)))
                                ->when($request->recruit_no, fn($query, $recruitNo) => $query->whereIn('recruit_no', explode(',', $recruitNo)))

                                // ->distinct('recruit_to_squad.recruit_id')
                                ->select('recruit.*')
                                ->orderBy('recruit.recruit_no', 'asc')
                                ->paginate(Session::get('paginatorCount'));

        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/dropRecruit?page=' . $page);
        }

        return view('dropRecruit.index')->with(compact('qpArr', 'targetArr', 'activeBatch'));
    }

    public function getDropRecruit(Request $request) {

        $qpArr = $request->all();

        $target = Recruit::with(['dropLog', 'batch'])->where('id', $request->recruit_id)->first();
        // dd($target);

        $dropCategoryArr = DropCategory::pluck('name', 'id')->prepend(__('label.SELECT_CATEGORY_OPT'), '0');

        $view = view('dropRecruit.dropRecruit', compact('qpArr', 'target', 'dropCategoryArr'))->render();
        return response()->json(['html' => $view]);
    }

    public function saveDropRecruit(Request $request) {

        // dd($request->all());
        $rules = [
            'trigger' => 'required|in:draft,clear,drop',
            'recruit_id' => 'required|exists:recruit,id',
            'drop_category_id' => 'sometimes|exists:drop_category,id',
            'date' => 'sometimes|date',
            'remarks' => 'sometimes',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
        }

        $validatedData = $validator->safe()->collect();

        $recruit = Recruit::find($validatedData->get('recruit_id'));

        if($validatedData->get('trigger') == 'clear'){
            $recruit->dropLog()->delete();
        }
        if($validatedData->get('trigger') == 'drop'){
            $recruit->dropLog->status = '2';
            $recruit->push();
        }
        if($validatedData->get('trigger') == 'draft'){
            $dropLog = $recruit->dropLog()->find($validatedData->get('recruit_id')) ?? new DropLog;
            $dropLog->drop_category_id = $validatedData->get('drop_category_id');
            $dropLog->date = $validatedData->get('date');
            $dropLog->remarks = $validatedData->get('remarks');
            $recruit->dropLog()->save($dropLog);
        }


        // $update = Recruit::where('id', $request->recruit_id)->update(['drop_sts_id' => $request->drop_sts_id, 'drop_date' => $request->drop_date
        //     , 'drop_status' => '1', 'drop_remarks' => $request->drop_remarks, 'drop_category_id' => $request->drop_category_id]);
        // if ($update) {
        //     return json_encode(['response' => true]);
        // }
        return json_encode(['response' => true]);

    }

    public function filter(Request $request) {
        $url ="name=$request->name&recruit_no=$request->recruit_no&army_no=$request->army_no";
        return Redirect::to('dropRecruit?' . $url);
    }

}
