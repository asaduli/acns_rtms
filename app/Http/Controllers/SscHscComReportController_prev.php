<?php

namespace App\Http\Controllers;

use App\Models\CenterToBatch;
use App\Models\RecruitBatch;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use App\Models\Recruit;
use App\Models\AcademicLevel;
use App\Models\Board;
use App\Models\Division;
use App\Models\District;
use App\Models\Marking;
use App\Models\ObservationMarking;
use App\Models\EventWtDistr;
use App\Models\ObservationWtDistr;
use Auth;
use Illuminate\Http\Request;

use Helper;
use Validator;
use DB;

class SscHscComReportController extends Controller {

    public function index(Request $request) {
        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'asc')->pluck('name', 'id')->toArray();


        //get center List before and after generate trendAnalysis
        $batchIdArr = RecruitBatch::whereBetween('training_year_id', [$request->from_id, $request->to_id])
                        ->pluck('id')->toArray();

        $centerList = $batchList = $finalTargetArr = [];
        if (in_array(Auth::user()->group_id, ['1', '2'])) {
            $centerList = CenterToBatch::join('center', 'center.id', '=', 'center_to_batch.center_id')
                            ->whereIn('center_to_batch.batch_id', $batchIdArr)
                            ->where('center.status', '1')
                            ->pluck('center.name', 'center.id')->toArray();
            $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
        }



        if ($request->generate == 'true') {


            $batchList = RecruitBatch::whereBetween('training_year_id', [$request->from_id, $request->to_id])
                            ->orderBy('name', 'asc')
                            ->pluck('name', 'id')->toArray();


            //get event list and mks/wt
            $eventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                    ->join('subject', 'subject.id', 'event_wt_distr.subject_id')
                    ->distinct('event_wt_distr.subject_id')
                    ->whereIn('event_wt_distr.batch_id', $batchIdArr)
                    ->select('event_wt_distr.batch_id', 'event_wt_distr.event_id', 'event_wt_distr.weight')
                    ->get();

            //start get observation mark / wt
            $observationMksWt = ObservationWtDistr::whereIn('batch_id', $batchIdArr)->get();
            $observationWtArr = [];
            if (!$observationMksWt->IsEmpty()) {
                foreach ($observationMksWt as $item) {
                    $observationWtArr[$item->batch_id]['wt'] = (isset($item->oic_weight) ? $item->oic_weight : 0) + (isset($item->ci_weight) ? $item->ci_weight : 0);
                }
            }


            //total event wt grandTotalWt
            $EventDataArr = $totalEventArr = $grandTotalWt = [];
            if (!empty($eventArr)) {
                foreach ($eventArr as $item) {
                    $EventDataArr[$item->batch_id]['total_event_weight'][$item->event_id] = $item->weight;
                    $totalEventArr[$item->batch_id]['total_event_weight'] = array_sum($EventDataArr[$item->batch_id]['total_event_weight']);
                    $grandTotalWt[$item->batch_id] = (isset($totalEventArr[$item->batch_id]['total_event_weight']) ? $totalEventArr[$item->batch_id]['total_event_weight'] : 0) + (isset($observationWtArr[$item->batch_id]['wt']) ? $observationWtArr[$item->batch_id]['wt'] : 0);
                }
            }

            // Final Exam Result Marking wt
            $markingArr = Marking::whereIn('marking.batch_id', $batchIdArr);
            if (!empty($request->center_id)) {
                $markingArr = $markingArr->where('marking.center_id', $request->center_id);
            } else if (Auth::user()->center_id) {
                $markingArr = $markingArr->where('marking.center_id', Auth::user()->center_id);
            }
            $markingArr = $markingArr->groupBy('marking.recruit_id', 'marking.batch_id')
                    ->select(DB::raw('sum(marking.weight) as total_weight'), 'marking.recruit_id', 'marking.batch_id')
                    ->get();

            // CI & OIC Observation Wt
            $observationWtInfo = ObservationMarking::whereIn('batch_id', $batchIdArr);
            if (!empty($request->center_id)) {
                $observationWtInfo = $observationWtInfo->where('center_id', $request->center_id);
            } else if (Auth::user()->center_id) {
                $observationWtInfo = $observationWtInfo->where('center_id', Auth::user()->center_id);
            }
            $observationWtInfo = $observationWtInfo->select('oic_weight', 'ci_weight', 'recruit_id', 'batch_id')
                    ->get();

            $observationDataArr = [];
            if (!$observationWtInfo->isEmpty()) {
                foreach ($observationWtInfo as $item) {
                    // CI & OIC Weight
                    $observationDataArr['weight'][$item->batch_id][$item->recruit_id] = (!empty($item->oic_weight) ? $item->oic_weight : 0) + (!empty($item->ci_weight) ? $item->ci_weight : 0);
                }
            }


            // Total Wt Percenteg batch && Recruit wise
            $markDataArr = $rectWtPercentgArr = [];
            if (!$markingArr->isEmpty()) {
                foreach ($markingArr as $item) {
                    // pl cmdr wt
                    $markDataArr['weight'][$item->batch_id][$item->recruit_id] = $item->total_weight;
                    // pl Cmdr /CI/OIC total weight
                    $markDataArr['total_weight'][$item->batch_id][$item->recruit_id] = (!empty($observationDataArr['weight'][$item->batch_id][$item->recruit_id]) ? $observationDataArr['weight'][$item->batch_id][$item->recruit_id] : 0) + (!empty($markDataArr['weight'][$item->batch_id][$item->recruit_id]) ? $markDataArr['weight'][$item->batch_id][$item->recruit_id] : 0);
                    //final recruit wt
                    if (!empty($grandTotalWt[$item->batch_id])) {
                        $rectWtPercentgArr[$item->batch_id][$item->recruit_id] = Helper::numberformat(($markDataArr['total_weight'][$item->batch_id][$item->recruit_id] * 100) / ($grandTotalWt[$item->batch_id]));
                    } else {
                        $rectWtPercentgArr[$item->batch_id][$item->recruit_id] = 0;
                    }
                }
            }

            //ENDOF Total Wt Percenteg batch && Recruit wise
            //recruit
            $recruitArr = Recruit::join('rec_edu_level', 'rec_edu_level.recruit_id', '=', 'recruit.id')
                    ->join('rec_academic_level', 'rec_academic_level.id', '=', 'rec_edu_level.academic_level_id');
            if (!empty($request->center_id)) {
                $recruitArr = $recruitArr->where('recruit.center_id', $request->center_id);
            } elseif (Auth::user()->center_id) {
                $recruitArr = $recruitArr->where('recruit.center_id', Auth::user()->center_id);
            }
            $recruitArr = $recruitArr->whereIn('recruit.batch_id', $batchIdArr)
                            ->orderBy('recruit.recruit_no', 'asc')
                            ->select('recruit.id as recruit_id', 'recruit.batch_id', 'recruit.recruit_no', 'rec_edu_level.academic_level_id'
                                    , 'rec_academic_level.name')->get();
            //ENDOF recruit
            //Recreit Id Indentify Academic Level Wise
            $academicLevelOne = $academicLevelTwo = [];
            if (!$recruitArr->isEmpty()) {
                foreach ($recruitArr as $item) {
                    if ($item->academic_level_id == '2') {
                        //Hsc
                        $academicLevelTwo[$item->academic_level_id][$item->recruit_id] = $item->recruit_id;
                    }
                    if ($item->academic_level_id == '1') {
                        //SSC
                        $academicLevelOne[$item->academic_level_id][$item->recruit_id] = $item->recruit_id;
                    }
                }
            }
            $finalAcaLevOneArr[1] = array_diff($academicLevelOne[1], $academicLevelTwo[2]);
            //ENDOF Recreit Id Indentify Academic Level Wise
            //FINAL RESULT SSC && HSC LEVEL WISE (Percenteg) this variavle use finalTargetArr
            $targetDataArr = $targetSumArr = $finalTargetArr = [];
            if (!$recruitArr->isEmpty()) {
                foreach ($recruitArr as $item) {
                    if (!empty($academicLevelTwo)) {
                        if (array_key_exists($item->recruit_id, $academicLevelTwo[2])) {
                            $targetDataArr[$item->batch_id][2][$item->recruit_id] = !empty($rectWtPercentgArr[$item->batch_id][$item->recruit_id]) ? $rectWtPercentgArr[$item->batch_id][$item->recruit_id] : 0;
                            if (count($targetDataArr[$item->batch_id][2]) != 0) {
                                $targetSumArr[$item->batch_id][2]['total_parcent'] = array_sum($targetDataArr[$item->batch_id][2]) / count($targetDataArr[$item->batch_id][2]);
                            } else {
                                $targetSumArr[$item->batch_id][2]['total_parcent'] = 0;
                            }


                            $finalTargetArr[$item->batch_id][2]['hsc'] = Helper::numberformat($targetSumArr[$item->batch_id][2]['total_parcent']);
                        }
                    }
                    if (!empty($finalAcaLevOneArr)) {
                        if (array_key_exists($item->recruit_id, $finalAcaLevOneArr[1])) {
                            $targetDataArr[$item->batch_id][1][$item->recruit_id] = !empty($rectWtPercentgArr[$item->batch_id][$item->recruit_id]) ? $rectWtPercentgArr[$item->batch_id][$item->recruit_id] : 0;
                            if (count($targetDataArr[$item->batch_id][1]) != 0) {
                                $targetSumArr[$item->batch_id][1]['total_parcent'] = array_sum($targetDataArr[$item->batch_id][1]) / count($targetDataArr[$item->batch_id][1]);
                            } else {
                                $targetSumArr[$item->batch_id][1]['total_parcent'] = 0;
                            }

                            $finalTargetArr[$item->batch_id][1]['ssc'] = Helper::numberformat($targetSumArr[$item->batch_id][1]['total_parcent']);
                        }
                    }
                }
            }

            //ENDOF FINAL RESULT SSC && HSC LEVEL WISE (Percenteg)
        }// end generate true


        return view('trendAnalysis.sscHscCom.index')->with(compact('request', 'trainingYearList', 'batchList'
                                , 'centerList', 'finalTargetArr'));
    }

    public function getCenter(Request $request) {
        $batchIdArr = RecruitBatch::whereBetween('training_year_id', [$request->fromTrYear_id, $request->toTrYear_id])
                        ->pluck('id')->toArray();

        $center = '';
        //get center list
        $centerList = ['0' => __('label.SELECT_CENTER_OPT')] + CenterToBatch::whereIn('center_to_batch.batch_id', $batchIdArr)
                        ->join('center', 'center.id', '=', 'center_to_batch.center_id')
                        ->where('center.status', '1')
                        ->pluck('center.name', 'center.id')->toArray();
        if (!empty($centerList)) {
            $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
            $center = view('trendAnalysis.sscHscCom.showCenter', compact('centerList'))->render();
        }

        return response()->json(['center' => $center]);
    }

    public function filter(Request $request) {

        $messages = [];
        $rules = [
            'from_id' => 'required|not_in:0',
            'to_id' => 'required|not_in:0',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('sscHscCom?from_id='
                                    . $request->from_id . '&to_id=' . $request->to_id . '&center_id=' . $request->center_id)
                            ->withInput()
                            ->withErrors($validator);
        }



        return redirect('sscHscCom?generate=true&from_id='
                . $request->from_id . '&to_id=' . $request->to_id . '&center_id=' . $request->center_id);
    }

}
