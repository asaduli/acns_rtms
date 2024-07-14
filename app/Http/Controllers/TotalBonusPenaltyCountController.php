<?php

namespace App\Http\Controllers;

use App\Models\AbsentRecord;
use App\Models\BonusPenaltyWtDistr;
use App\Models\CharacterWarning;
use Validator;
use App\Models\ExtraDrill;
use App\Models\Imprisonment;
use App\Models\ParticipationInCompetition;
use App\Models\Recruit;
use App\Models\RecruitBatch;
use App\Models\RecruitToPlatoon;
use App\Models\Term;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use Session;
use Redirect;
use Helper;
use PDF;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;


class TotalBonusPenaltyCountController extends Controller
{

    private $controller = 'TotalBonusPenaltyCount';

    public function __construct()
    {
    }

    public function index(Request $request)
    {
        $activeTrainingYear = TrainingYear::where('status', '1')->first();

        $batchId = RecruitBatch::where('training_year_id', $activeTrainingYear->id)->where('status', '1')->first();

        $termId = TermToBatch::join('term', 'term.id', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $batchId->id)
            ->where('term_to_batch.active', '1')
            ->select('term.name', 'term.id')->first();


        $recruitArr = RecruitToPlatoon::join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
            ->join('platoon', 'platoon.id', 'recruit_to_platoon.platoon_id')
            ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->where('recruit_to_platoon.batch_id', $batchId->id)
            ->where('recruit_to_platoon.term_id', $termId->id)
            ->where('recruit_to_platoon.center_id', Auth::user()->center_id)
            ->where('recruit.drop_status', '0')
            // ->where('recruit_to_platoon.term_id', $termId->id)
            ->distinct('recruit_to_platoon.recruit_id');




        $recruitArr = $recruitArr->select('recruit.*', 'arms_service.code as arms_service', 'recruit_to_platoon.platoon_id')
            ->orderBy('recruit_to_platoon.platoon_id', 'asc')
            ->orderBy('recruit.recruit_no', 'asc')
            ->get();


        $bonusMarking = ParticipationInCompetition::where('batch_id', $batchId->id)
            ->where('term_id', $termId->id)
            ->select('participation_in_competition.rect_id', 'participation_in_competition.event_weight', 'participation_in_competition.first_position_wt', 'participation_in_competition.total_weight')->get();



        $bonusData = [];
        if (!empty($recruitArr)) {
            foreach ($bonusMarking as $mark) {
                $bonusData[$mark->rect_id]['event_weight'] = !empty($bonusData[$mark->rect_id]['event_weight']) ? $bonusData[$mark->rect_id]['event_weight'] : 0;
                $bonusData[$mark->rect_id]['event_weight'] += $mark->event_weight;

                $bonusData[$mark->rect_id]['first_position_wt'] = !empty($bonusData[$mark->rect_id]['first_position_wt']) ? $bonusData[$mark->rect_id]['first_position_wt'] : 0;
                $bonusData[$mark->rect_id]['first_position_wt'] += $mark->first_position_wt;

                $bonusData[$mark->rect_id]['total_weight'] = !empty($bonusData[$mark->rect_id]['total_weight']) ? $bonusData[$mark->rect_id]['total_weight'] : 0;
                $bonusData[$mark->rect_id]['total_weight'] += $mark->total_weight;
            }
        }


        $imprisonmentPenalty = Imprisonment::where('batch_id', $batchId->id)
            ->where('term_id', $termId->id)
            ->select('imprisonment.rect_id', 'imprisonment.total_weight')->get();

        $imprisonmentPenaltyData = [];
        if (!empty($recruitArr)) {
            foreach ($imprisonmentPenalty as $item) {
                $imprisonmentPenaltyData[$item->rect_id]['total_weight'] = !empty($imprisonmentPenaltyData[$item->rect_id]['total_weight']) ? $imprisonmentPenaltyData[$item->rect_id]['total_weight'] : 0;
                $imprisonmentPenaltyData[$item->rect_id]['total_weight'] += $item->total_weight;
            }
        }


        $characterWarningPenalty = CharacterWarning::where('batch_id', $batchId->id)
            ->where('term_id', $termId->id)
            ->select('character_warning.rect_id', 'character_warning.date_of_occurrence', 'character_warning.weight')
            ->get();

        $characterWarningPenaltyData = [];

        if (!empty($recruitArr)) {
            foreach ($characterWarningPenalty as $item) {
                $characterWarningPenaltyData[$item->rect_id]['weight'] = !empty($characterWarningPenaltyData[$item->rect_id]['weight']) ? $characterWarningPenaltyData[$item->rect_id]['weight'] : 0;
                $characterWarningPenaltyData[$item->rect_id]['weight'] += $item->weight;
            }
        }


        $extraDrillPenalty = ExtraDrill::where('batch_id', $batchId->id)
            ->where('term_id', $termId->id)
            ->select('extra_drill.rect_id', 'extra_drill.date', 'extra_drill.per_day_weight')
            ->get();

        $extraDrillPenaltyData = [];


        if (!empty($recruitArr)) {
            foreach ($extraDrillPenalty as $item) {
                $extraDrillPenaltyData[$item->rect_id]['per_day_weight'] = !empty($extraDrillPenaltyData[$item->rect_id]['per_day_weight']) ? $extraDrillPenaltyData[$item->rect_id]['per_day_weight'] : 0;
                $extraDrillPenaltyData[$item->rect_id]['per_day_weight'] += $item->per_day_weight;
            }
        }



        $absentPenalty = AbsentRecord::where('batch_id', $batchId->id)
            ->where('term_id', $termId->id)
            ->select('absent_record.rect_id', 'absent_record.total_weight')
            ->get();

            // dd($absentPenalty);


        $absentPenaltyData = [];

        if (!empty($recruitArr)) {
            foreach ($absentPenalty as $item) {
                $absentPenaltyData[$item->rect_id]['total_weight'] = !empty($absentPenaltyData[$item->rect_id]['total_weight']) ? $absentPenaltyData[$item->rect_id]['total_weight'] : 0;
                $absentPenaltyData[$item->rect_id]['total_weight'] += $item->total_weight;
            }
        }

// dd($absentPenalty);


        $totalPenaltyWeightData = [];

        if (!empty($recruitArr)) {
            foreach ($recruitArr as $recruit) {
                $totalPenaltyWeightData[$recruit->id] =
                    (isset($extraDrillPenaltyData[$recruit->id]['per_day_weight']) ? $extraDrillPenaltyData[$recruit->id]['per_day_weight'] : 0) +
                    (isset($characterWarningPenaltyData[$recruit->id]['weight']) ? $characterWarningPenaltyData[$recruit->id]['weight'] : 0) +
                    (isset($imprisonmentPenaltyData[$recruit->id]['total_weight']) ? $imprisonmentPenaltyData[$recruit->id]['total_weight'] : 0) +
                    (isset($absentPenaltyData[$recruit->id]['total_weight']) ? $absentPenaltyData[$recruit->id]['total_weight'] : 0);
            }
        }



        $totalBonusWeightData = [];

        if (!empty($recruitArr)) {
            foreach ($recruitArr as $recruit) {
                $totalBonusWeightData[$recruit->id] = (isset($bonusData[$recruit->id]['event_weight']) ? $bonusData[$recruit->id]['event_weight'] : 0) +
                    (isset($bonusData[$recruit->id]['first_position_wt']) ? $bonusData[$recruit->id]['first_position_wt'] : 0);
            }
        }



        $totalAdditionalWeightData = [];

        if (!empty($recruitArr)) {
            foreach ($recruitArr as $recruit) {
                $totalAdditionalWeightData[$recruit->id] = (isset($bonusData[$recruit->id]['event_weight']) ? $bonusData[$recruit->id]['event_weight'] : 0) +
                    (isset($bonusData[$recruit->id]['first_position_wt']) ? $bonusData[$recruit->id]['first_position_wt'] : 0) - (isset($absentPenaltyData[$recruit->id]['total_weight']) ? $absentPenaltyData[$recruit->id]['total_weight'] : 0) -
                    (isset($extraDrillPenaltyData[$recruit->id]['per_day_weight']) ? $extraDrillPenaltyData[$recruit->id]['per_day_weight'] : 0) -
                    (isset($characterWarningPenaltyData[$recruit->id]['weight']) ? $characterWarningPenaltyData[$recruit->id]['weight'] : 0) -
                    (isset($imprisonmentPenaltyData[$recruit->id]['total_weight']) ? $imprisonmentPenaltyData[$recruit->id]['total_weight'] : 0);
            }
        }

        // dd($totalAdditionalWeightData);

        // dd($bonusData);

        return view('totalBonusPenaltyCount.index', compact(
            'termId',
            'batchId',
            'activeTrainingYear',
            'recruitArr',
            'bonusData',
            'imprisonmentPenaltyData',
            'characterWarningPenaltyData',
            'extraDrillPenaltyData',
            'absentPenaltyData',
            'totalPenaltyWeightData',
            'totalBonusWeightData',
            'totalAdditionalWeightData',
        ));
    }


    public function recruitSave(Request $request)
    {

        // dd($request->all());
        $qpArr = $request->all();

        $rules = $messages = [];

        $pageNumber = !empty($qpArr['page']) ? $qpArr['page'] : '';

        $rules = [
            'rect_id' => 'required|not_in:0',
            'date' => 'required',

        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 400);
        }


        $target = new ExtraDrill;
        $target->training_year_id = $request->training_year_id;
        $target->term_id = $request->term_id;
        $target->rect_id = $request->rect_id;
        $target->date = Helper::dateFormatConvert($request->date);
        $target->per_day_weight = $request->per_day_weight;
        $target->remarks = $request->remarks;
        $target->order = $request->order;

        // dd($target);

        if ($target->save()) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            // return redirect("participationInCompetition/$request->rect_id/edit");

            return Response::json(['success' => true, 'id' => $target->id, 'message' => __('label.EXTRA_DRILL_HAS_BEEN_SAVED_SUCCESSFULLY')], 200);
        } else {

            return Response::json(array('success' => false, 'message' => __('label.EXTRA_DRILL_COULD_NOT_BE_SAVED')), 401);
        }
    }


    public function recruitUpdate(Request $request)
    {
        // dd($request->all());
        $target = ExtraDrill::find($request->id);
        $presentOrder = $target->order;
        $qpArr = $request->all();

        $rules = [
            'rect_id' => 'required|not_in:0',
            'date' => 'required',

        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 400);
        }

        $target->training_year_id = $request->training_year_id;
        $target->term_id = $request->term_id;
        $target->rect_id = $request->rect_id;
        $target->date = Helper::dateFormatConvert($request->date);
        $target->per_day_weight = $request->per_day_weight;
        $target->remarks = $request->remarks;
        $target->order = $request->order;

        if ($target->save()) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $target->id, $presentOrder);
            }
            return Response::json(['success' => true, 'id' => $target->id, 'message' => __('label.EXTRA_DRILL_HAS_BEEN_UPDATED_SUCCESSFULLY')], 200);
        } else {

            return Response::json(array('success' => false, 'message' => __('label.EXTRA_DRILL_COULD_NOT_BE_UPDATED')), 401);
        }
    }

    public function edit(Request $request, $id)
    {
        $target = ExtraDrill::find($id);
        $activeTrainingYear = TrainingYear::where('status', '1')->where('id', $target->training_year_id)->first();
        $activeTerm = Term::where('status', '1')->where('id', $target->term_id)->first();
        $recruitList = ['0' => __('label.SELECT_RECRUIT_OPT')] + Recruit::where('drop_status', '0')->select(DB::raw("CONCAT(full_name, ' ',  recruit_no ) as rect_full_name, id"))->pluck('rect_full_name', 'id')->toArray();

        $recruitProfile = Recruit::select(
            'recruit.*'
        )
            ->where('recruit.id', $target->rect_id)
            ->first();
        // dd($target);

        $activeBatch = RecruitBatch::where('status', '1')->first();

        $bonusPenaltyWt = BonusPenaltyWtDistr::where('batch_id', 17)->select('extra_drill_penalty')->first();


        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);

        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('extraDrill');
        }

        //passing param for custom function
        $qpArr = $request->all();

        return view('extraDrill.edit')->with(compact(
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
        $target = ExtraDrill::find($id);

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
                return redirect('extraDrill' . $pageNumber);
            }
        }

        if ($target->delete()) {
            Helper::deleteOrder($this->controller, $target->order);
            Session::flash('error', __('label.EXTRA_DRILL_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.EXTRA_DRILL_COULD_NOT_BE_DELETED'));
        }
        return redirect('extraDrill' . $pageNumber);
    }

    public function filter(Request $request)
    {
        $url = 'fil_search=' . urlencode($request->fil_search);
        return Redirect::to('extraDrill?' . $url);
    }
}
