<?php

namespace App\Http\Controllers;

use App\Models\BonusPenaltyWtDistr;
use App\Models\TermToBatch;
use Validator;
use App\Models\CharacterWarning;
use App\Models\PenaltyWtDistr;
use App\Models\Recruit;
use App\Models\RecruitBatch;
use App\Models\RecruitToPlatoon;
use App\Models\Term;
use App\Models\TrainingYear;
use Session;
use Redirect;
use Helper;
use PDF;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Mime\CharacterStream;

class CharacterWarningController extends Controller
{

    private $controller = 'CharacterWarning';

    public function __construct()
    {
    }

    public function index(Request $request)
    {

        $nameArr = CharacterWarning::leftJoin('recruit', 'recruit.id', 'character_warning.rect_id')
        ->select('recruit.id', 'recruit.recruit_no', 'recruit.full_name')->orderBy('order', 'asc')->get();

        //passing param for custom function
        $qpArr = $request->all();

        $targetArr = CharacterWarning::leftJoin('term', 'term.id', 'character_warning.term_id')
            ->leftJoin('recruit', 'recruit.id', 'character_warning.rect_id')
            ->select(
                'character_warning.id',
                'character_warning.training_year_id',
                'character_warning.term_id',
                'character_warning.rect_id',
                'character_warning.occurrence',
                'character_warning.date_of_occurrence',
                'character_warning.order',
                'character_warning.weight',
                'character_warning.remarks',
                'term.name as term_name',
                'recruit.id as recruit_id',
                'recruit.full_name as recruit_name',
                'recruit.nick_name',
                'recruit.army_no',
                'recruit.recruit_no',
            )
            ->orderBy('character_warning.order', 'asc');

        // begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('recruit.full_name', 'LIKE', '%' . $searchText . '%');
            });
        }

        // end filtering

            // $targetArr = $targetArr->paginate(Session::get('paginatorCount'));
            $targetArr = $targetArr->get();

        // dd($targetArr);

        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/characterWarning?page=' . $page);
        } else {
            return view('characterWarning.index')->with(compact('targetArr', 'nameArr', 'qpArr'));
        }
    }

    public function create(Request $request)
    {
        //passing param for custom function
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


        $penaltyWt = PenaltyWtDistr::where('batch_id', $activeBatch->id)->where('category_id',3);
        if($activeTerm->id ==1){
            $penaltyWt = $penaltyWt->value('term1_wt');
           } 
           else if($activeTerm->id ==2){
            $penaltyWt = $penaltyWt->value('term2_wt');
           }   



        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);

        return view('characterWarning.create')->with(compact(
            'qpArr',
            'orderList',
            'lastOrderNumber',
            'activeTrainingYear',
            'recruitList',
            'activeTerm',
            'activeBatch',
            'penaltyWt',
        ));
    }


    public function recruitSave(Request $request)
    {

        // dd($request->all());
        $qpArr = $request->all();

        $rules = $messages = [];

        $pageNumber = !empty($qpArr['page']) ? $qpArr['page'] : '';

        $rules = [
            'occurrence' => 'required',
            'rect_id' => 'required|not_in:0',
            'date_of_occurrence' => 'required',

        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 400);
        }


        $target = new CharacterWarning;
        $target->training_year_id = $request->training_year_id;
        $target->batch_id = $request->batch_id;
        $target->term_id = $request->term_id;
        $target->rect_id = $request->rect_id;
        $target->occurrence = $request->occurrence;
        $target->date_of_occurrence = Helper::dateFormatConvert($request->date_of_occurrence);
        $target->remarks = $request->remarks;
        $target->weight = $request->weight;
        $target->order = $request->order;

        // dd($target);

        if ($target->save()) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            // return redirect("participationInCompetition/$request->rect_id/edit");

            return Response::json(['success' => true, 'id' => $target->id, 'message' => __('label.CHARACTER_WARNING_HAS_BEEN_SAVED_SUCCESSFULLY')], 200);
        } else {

            return Response::json(array('success' => false, 'message' => __('label.CHARACTER_WARNING_COULD_NOT_BE_SAVED')), 401);
        }
    }


    public function recruitUpdate(Request $request)
    {


        $rules = [
            'occurrence' => 'required',
            'rect_id' => 'required|not_in:0',
            'date_of_occurrence' => 'required',

        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 400);
        }

        // dd($request->all());
        $target = CharacterWarning::find($request->id);
        $presentOrder = $target->order;
        $qpArr = $request->all();

        $target->training_year_id = $request->training_year_id;
        $target->batch_id = $request->batch_id;
        $target->term_id = $request->term_id;
        $target->rect_id = $request->rect_id;
        $target->occurrence = $request->occurrence;
        $target->date_of_occurrence = Helper::dateFormatConvert($request->date_of_occurrence);
        $target->remarks = $request->remarks;
        $target->weight = $request->weight;
        $target->order = $request->order;

        if ($target->save()) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $target->id, $presentOrder);
            }

            return Response::json(['success' => true, 'id' => $target->id, 'message' => __('label.CHARACTER_WARNING_HAS_BEEN_UPDATED_SUCCESSFULLY')], 200);
        } else {
            // Session::flash('error', __('label.TIER_COULD_NOT_BE_CREATED'));
            return Response::json(array('success' => false, 'message' => __('label.CHARACTER_WARNING_COULD_NOT_BE_UPDATED')), 401);
        }
    }

    public function edit(Request $request, $id)
    {
        $target = CharacterWarning::find($id);
        
        $activeTrainingYear = TrainingYear::where('status', '1')->where('id', $target->training_year_id)->first();
        $activeBatch = RecruitBatch:: where('training_year_id',$activeTrainingYear->id)->where('status', '1')->first();
        $activeTerm =  TermToBatch::join('term','term.id','term_to_batch.term_id')
        ->where('term_to_batch.batch_id',$activeBatch->id)
        ->where('term_to_batch.active','1')
        ->select('term.name','term.id')->first();

        $recruitList = ['0' => __('label.SELECT_RECRUIT_OPT')] + Recruit::where('batch_id', $activeBatch->id)->where('drop_status', '0')->select(DB::raw("CONCAT(full_name, ' ',  recruit_no ) as rect_full_name, id"))->pluck('rect_full_name', 'id')->toArray();

        $recruitProfile = Recruit::select(
            'recruit.*'
        )
            ->where('recruit.id', $target->rect_id)
            ->first();
        // dd($target);


        $penaltyWt = PenaltyWtDistr::where('batch_id', $activeBatch->id)->where('category_id',3);
        if($activeTerm->id ==1){
            $penaltyWt = $penaltyWt->value('term1_wt');
           } 
           else if($activeTerm->id ==2){
            $penaltyWt = $penaltyWt->value('term2_wt');
           }   


        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);

        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('characterWarning');
        }

        //passing param for custom function
        $qpArr = $request->all();

        return view('characterWarning.edit')->with(compact(
            'target',
            'qpArr',
            'orderList',
            'activeTrainingYear',
            'activeTerm',
            'recruitList',
            'recruitProfile',
            'activeBatch',
            'penaltyWt',
        ));
    }



    public function destroy(Request $request, $id)
    {
        $target = CharacterWarning::find($id);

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
                return redirect('characterWarning' . $pageNumber);
            }
        }


        if ($target->delete()) {
            Helper::deleteOrder($this->controller, $target->order);
            Session::flash('error', __('label.CHARACTER_WARNING_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.CHARACTER_WARNING_COULD_NOT_BE_DELETED'));
        }
        return redirect('characterWarning' . $pageNumber);
    }

    public function filter(Request $request)
    {
        $url = 'fil_search=' . urlencode($request->fil_search);
        return Redirect::to('characterWarning?' . $url);
    }
}
