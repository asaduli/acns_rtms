<?php

namespace App\Http\Controllers;


use App\Models\BonusWtDistr;
use App\Models\FirstInAnyTest;
use App\Models\Recruit;
use App\Models\RecruitBatch;
use App\Models\RecruitToPlatoon;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class FirstInAnyTestController extends Controller
{
    //
    private $controller = 'FirstInAnyTest';

    public function index(Request $request)
    {

        $nameArr = FirstInAnyTest::select('test_name')->orderBy('order', 'asc')->distinct()->get();
   

        //passing param for custom function
        $qpArr = $request->all();

        $targetArr =FirstInAnyTest::leftJoin('term', 'term.id', 'first_in_test.term_id')
            ->leftJoin('recruit', 'recruit.id', 'first_in_test.rect_id')
            ->select(
                 'first_in_test.*',
                'term.name as term_name',
                'recruit.id as recruit_id',
                'recruit.full_name as recruit_name',
                'recruit.nick_name',
                'recruit.army_no',
                'recruit.recruit_no',
            )
            ->orderBy('first_in_test.order', 'asc');

        //begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('first_in_test.test_name', 'LIKE', '%' . $searchText . '%');
            });
        }

        //end filtering

            // $targetArr = $targetArr->paginate(Session::get('paginatorCount'));
            $targetArr = $targetArr->get();
        

        // dd($targetArr);


        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/firstInAnyTest?page=' . $page);
        } else {
            return view('bonusManagement.firstInAnyTest.index')->with(compact('targetArr', 'qpArr', 'nameArr'));
        }
    }

    public function create(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();

        $activeBatch = RecruitBatch::where('status', '1')->first();

        $activeTrainingYear = TrainingYear::where('status', '1')->first();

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

           //get term wise weight
        $firstInTestWt = BonusWtDistr::where('batch_id', $activeBatch->id)->where('category_id',1)
                                        ->when(($activeTerm->id==1),function($collection){
                                               return  $collection->value('term1_wt');
                                        },
                                        function($collection){
                                         return  $collection->value('term2_wt');
                                        });
 
        // dd($bonusPenaltyWt->first_place_bonus);

        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);

        return view('bonusManagement.firstInAnyTest.create')->with(compact(
            'qpArr',
            'orderList',
            'lastOrderNumber',
            'activeTrainingYear',
            'activeBatch',
            'recruitList',
            'activeTerm',
            'firstInTestWt',
        ));
    }

    public function save(Request $request){



        $rules = [
            'test_name' => 'required',
            'rect_id' => 'required|not_in:0',

        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 400);
        }
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? $qpArr['page'] : '';

        $target = new FirstInAnyTest();
        $target->batch_id = $request->batch_id;
        $target->rect_id = $request->rect_id;
        $target->term_id = $request->term_id;
        $target->test_name = $request->test_name;
        $target->date = isset($request->test_date) ? Helper::dateFormatConvert($request->test_date): null;
        $target->achieved_weight = $request->bonus_weight;
        $target->order = $request->order;
        $target->remarks = $request->remarks;

        if ($target->save()) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            return Response::json(['success' => true, 'id' => $target->id, 'message' => __('label.FIRST_IN_TEST_BONUS_CREATED_SUCCESSFULLY')], 200);
        } else {
            
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_CREATED')), 401);
        }

    }
    public function edit(Request $request, $id)
    {
        $target = FirstInAnyTest::find($id);

        $activeBatch = RecruitBatch::where('status', '1')->first();
        // dd($id);
        $activeTrainingYear = TrainingYear::where('status', '1')->first();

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


           //get term wise weight
           $firstInTestWt = BonusWtDistr::where('batch_id', $activeBatch->id)->where('category_id',1)
           ->when(($activeTerm->id==1),function($collection){
                  return  $collection->value('term1_wt');
           },
           function($collection){
            return  $collection->value('term2_wt');
           });

        // dd($bonusPenaltyWt);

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
            return redirect('firstInAnyTest');
        }

        $qpArr = $request->all();

        return view('bonusManagement.firstInAnyTest.edit')->with(compact(
            'target',
            'qpArr',
            'orderList',
            'activeTrainingYear',
            'activeBatch',
            'activeTerm',
            'recruitList',
            'recruitProfile',
            'firstInTestWt',
        ));
    }

    public function update(Request $request)
    {

        $target = FirstInAnyTest::find($request->id);
        $presentOrder = $target->order;

        $rules = [
            'test_name' => 'required',
            'rect_id' => 'required|not_in:0',

        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 400);
        }

        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? $qpArr['page'] : '';

        $target->batch_id = $request->batch_id;
        $target->rect_id = $request->rect_id;
        $target->term_id = $request->term_id;
        $target->test_name = $request->test_name;
        $target->date = isset($request->test_date) ? Helper::dateFormatConvert($request->test_date): null;
        $target->achieved_weight = $request->bonus_weight;
        $target->order = $request->order;
        $target->remarks = $request->remarks;

        if ($target->save()) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $target->id, $presentOrder);
            }
         

            return Response::json(['success' => true, 'id' => $target->id, 'message' => __('label.FIRST_IN_ANY_TEST_BONUS_HAS_BEEN_UPDATED_SUCCESSFULLY')], 200);
        } else {
         
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_BE_UPDATED')), 401);
        }
    }
    
    public function destroy(Request $request, $id)
    {
        $target = FirstInAnyTest::find($id);

        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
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
                return redirect('firstInAnyTest' . $pageNumber);
            }
        }

        if ($target->delete()) {
            Helper::deleteOrder($this->controller, $target->order);
            Session::flash('error', __('label.FIRST_IN_ANY_TEST_BONUS_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.FIRST_IN_TEST_BONUS_COULD_NOT_BE_DELETED'));
        }
        return redirect('firstInAnyTest' . $pageNumber);
    }
    public function filter(Request $request)
    {
        $url = 'fil_search=' . urlencode($request->fil_search);
        return Redirect::to('firstInAnyTest?' . $url);
    }

}
