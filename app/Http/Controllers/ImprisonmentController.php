<?php

namespace App\Http\Controllers;

use App\Models\BonusPenaltyWtDistr;
use App\Models\TermToBatch;
use Validator;
use App\Models\Imprisonment;
use App\Models\PenaltyWtDistr;
use App\Models\Recruit;
use App\Models\RecruitBatch;
use App\Models\RecruitToPlatoon;
use App\Models\Term;
use App\Models\TrainingYear;
use Session;
use Redirect;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;

class ImprisonmentController extends Controller
{

    private $controller = 'Imprisonment';

    public function __construct()
    {
    }

    public function index(Request $request)
    {

        $nameArr = Imprisonment::leftJoin('recruit', 'recruit.id', 'imprisonment.rect_id')
            ->select('recruit.id', 'recruit.recruit_no', 'recruit.full_name')->orderBy('order', 'asc')->get();

            // dd($nameArr);
        //passing param for custom function
        $qpArr = $request->all();

        $targetArr = Imprisonment::leftJoin('term', 'term.id', 'imprisonment.term_id')
            ->leftJoin('recruit', 'recruit.id', 'imprisonment.rect_id')
            ->select(
                'imprisonment.id',
                'imprisonment.training_year_id',
                'imprisonment.term_id',
                'imprisonment.rect_id',
                'imprisonment.occurrence',
                'imprisonment.number_of_days',
                'imprisonment.from_date',
                'imprisonment.to_date',
                'imprisonment.order',
                'imprisonment.per_day_weight',
                'imprisonment.remarks',
                'imprisonment.total_weight',
                'term.name as term_name',
                'recruit.id as recruit_id',
                'recruit.recruit_no',
                'recruit.army_no',
                'recruit.full_name as recruit_name',
                'recruit.nick_name',
            )
            ->orderBy('imprisonment.order', 'asc');

       //begin filtering
       $searchText = $request->fil_search;
       if (!empty($searchText)) {
           $targetArr->where(function ($query) use ($searchText) {
               $query->where('recruit.full_name', 'LIKE', '%' . $searchText . '%');
           });
       }


        // $targetArr = $targetArr->paginate(Session::get('paginatorCount'));
        $targetArr = $targetArr->get();


        // dd($targetArr);


        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/imprisonment?page=' . $page);
        } else {
            return view('imprisonment.index')->with(compact('targetArr','nameArr', 'qpArr'));
        }
    }

    public function create(Request $request)
    {

        $qpArr = $request->all();

     


        $activeTrainingYear = TrainingYear::where('status', '1')->first();

        $activeBatch = RecruitBatch:: where('training_year_id',$activeTrainingYear->id)->where('status', '1')->first();

        $activeTerm =  TermToBatch::join('term','term.id','term_to_batch.term_id')
        ->where('term_to_batch.batch_id',$activeBatch->id)
        ->where('term_to_batch.active','1')
        ->select('term.name','term.id')->first();

      
        $recruitList = ['0' => __('label.SELECT_RECRUIT_OPT')] + RecruitToPlatoon::join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
                                                                 ->where('recruit.batch_id', $activeBatch->id)
                                                                 ->where('drop_status', '0')
                                                                 ->where('recruit_to_platoon.term_id', $activeTerm->id)
                                                                 ->select(DB::raw("CONCAT(full_name, ' (',  army_no,' )' ) as rect_full_name, recruit.id"))
                                                                 ->orderBy('army_no')->pluck('rect_full_name', 'id')->toArray();

        // dd($recruitList);


        $bonusPenaltyWt = PenaltyWtDistr::where('batch_id', $activeBatch->id)->where('category_id',2);
                      
        if($activeTerm->id ==1){
            $bonusPenaltyWt = $bonusPenaltyWt->value('term1_wt');
           } 
           else if($activeTerm->id ==2){
            $bonusPenaltyWt = $bonusPenaltyWt->value('term2_wt');
           }   


        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);

        return view('imprisonment.create')->with(compact(
            'qpArr',
            'orderList',
            'lastOrderNumber',
            'activeTrainingYear',
            'recruitList',
            'activeTerm',
            'activeBatch',
            'bonusPenaltyWt',
        ));
    }

    public function recruitSave(Request $request)
    {

        // dd($request->all());

        $qpArr = $request->all();

        $rules = $messages = [];

        $pageNumber = !empty($qpArr['page']) ? $qpArr['page'] : '';

        $rules = [
            'number_of_days' => 'required',
            'rect_id' => 'required|not_in:0',
            'from_date' => 'required',
            'to_date' => 'required',

        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 400);
        }
        // dd($request->all());

        $target = new Imprisonment;
        $target->training_year_id = $request->training_year_id;
        $target->term_id = $request->term_id;
        $target->rect_id = $request->rect_id;
        $target->batch_id = $request->batch_id;
        $target->occurrence = $request->occurrence;
        $target->number_of_days = $request->number_of_days;
        $target->per_day_weight = $request->per_day_weight;
        $target->total_weight = $request->number_of_days * $request->per_day_weight;
        $target->from_date = Helper::dateFormatConvert($request->from_date);
        $target->to_date = Helper::dateFormatConvert($request->to_date);
        $target->order = $request->order;
        $target->remarks = $request->remarks;

        // dd($target);

        if ($target->save()) {
            Helper::insertOrder($this->controller, $request->order, $target->id);

            return Response::json(['success' => true, 'id' => $target->id, 'message' => __('label.IMPRISONMENT_HAS_BEEN_SAVED_SUCCESSFULLY')], 200);
        } else {
            Session::flash('error', __('label.IMPRISONMENT_COULD_NOT_BE_SAVED'));
            // return redirect('participationInCompetition/create' . $pageNumber);
            return Response::json(array('success' => false, 'message' => __('label.MARK_NOT_PUT')), 401);
        }
    }


    public function recruitUpdate(Request $request)
    {
        $target = Imprisonment::find($request->id);
        // dd($target);
        $presentOrder = $target->order;
        $rules = [
            'number_of_days' => 'required',
            'rect_id' => 'required|not_in:0',
            'from_date' => 'required',
            'to_date' => 'required',

        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 400);
        }


        $qpArr = $request->all();
        $target->training_year_id = $request->training_year_id;
        $target->batch_id = $request->batch_id;
        $target->term_id = $request->term_id;
        $target->rect_id = $request->rect_id;
        $target->occurrence = $request->occurrence;
        $target->number_of_days = $request->number_of_days;
        $target->per_day_weight = $request->per_day_weight;
        $target->total_weight = $request->number_of_days * $request->per_day_weight;
        $target->from_date = Helper::dateFormatConvert($request->from_date);
        $target->to_date = Helper::dateFormatConvert($request->to_date);
        $target->order = $request->order;
        $target->remarks = $request->remarks;

        // dd($request->all());


        if ($target->save()) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $target->id, $presentOrder);
            }            // Session::flash('success', __('label.TIER_CREATED_SUCCESSFULLY'));
            // return redirect("participationInCompetition/$request->rect_id/edit");

            return Response::json(['success' => true, 'id' => $target->id, 'message' => __('label.PARTICIPATION_HAS_BEEN_UPDATED_SUCCESSFULLY')], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.MARK_NOT_PUT')), 401);
        }
    }

    public function edit(Request $request, $id)
    {
        $target = Imprisonment::find($id);

        $activeBatch = RecruitBatch::where('status', '1')->first();


        // dd($id);
        $activeTrainingYear = TrainingYear::where('status', '1')->first();

        $activeTerm =  TermToBatch::join('term','term.id','term_to_batch.term_id')
        ->where('term_to_batch.batch_id',$activeBatch->id)
        ->where('term_to_batch.active','1')
        ->select('term.name','term.id')->first();


        $recruitList = ['0' => __('label.SELECT_RECRUIT_OPT')] + Recruit::where('batch_id', $activeBatch->id)->where('drop_status', '0')->select(DB::raw("CONCAT(full_name, ' ',  recruit_no ) as rect_full_name, id"))->pluck('rect_full_name', 'id')->toArray();




        $bonusPenaltyWt = PenaltyWtDistr::where('batch_id', $activeBatch->id)->where('category_id',2);
                      
        if($activeTerm->id ==1){
            $bonusPenaltyWt = $bonusPenaltyWt->value('term1_wt');
           } 
           else if($activeTerm->id ==2){
            $bonusPenaltyWt = $bonusPenaltyWt->value('term2_wt');
           }   

        $recruitProfile = Recruit::select(
            'recruit.*',
            'recruit_batch.name as batch_name',
            'recruit_to_trade.trade_id'
        )
            ->leftJoin('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id')
            ->leftJoin('recruit_to_trade', 'recruit_to_trade.recruit_id', '=', 'recruit.id')
            ->where('recruit.id', $target->rect_id)
            ->first();
        // dd($target);

        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);

        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('imprisonment');
        }

        //passing param for custom function
        $qpArr = $request->all();

        return view('imprisonment.edit')->with(compact(
            'target',
            'qpArr',
            'orderList',
            'activeTrainingYear',
            'activeTerm',
            'recruitList',
            'recruitProfile',
            'activeBatch',
            'bonusPenaltyWt',

        ));
    }

    
    public function destroy(Request $request, $id)
    {
        $target = Imprisonment::find($id);

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }

        //Check Dependency before deletion
        $dependencyArr = [
            // 'EventAssessmentMarking' => 'grade_id',
            //            , 'EventMarkingLock' => 'syndicate_id', 'Marking' => 'syndicate_id'
            //            , 'ParticularMarkingLock' => 'syndicate_id', 'SyndicateToBatch' => 'syndicate_id', 'PlCmdrToSyndicate' => 'syndicate_id'
            //            , 'RctState' => 'syndicate_id', 'RecruitToSyndicate' => 'syndicate_id'
        ];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('imprisonment' . $pageNumber);
            }
        }


        if ($target->delete()) {
            Helper::deleteOrder($this->controller, $target->order);
            Session::flash('error', __('label.PARTICIPATION_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.PARTICIPATION_COULD_NOT_BE_DELETED'));
        }
        return redirect('imprisonment' . $pageNumber);
    }

    public function filter(Request $request)
    {
        $url = 'fil_search=' . urlencode($request->fil_search);
        return Redirect::to('imprisonment?' . $url);
    }
}
