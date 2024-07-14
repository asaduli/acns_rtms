<?php

namespace App\Http\Controllers;

use App\Models\BonusPenaltyMks;
use App\Models\CenterToBatch;
use App\Models\CoyAdminJcoMarking;
use App\Models\CoyComdMarking;
use App\Models\CoyTrgCoordMarking;
use App\Models\CoyTrgIncrgMarking;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use App\Models\Marking;
use App\Models\ObservationMarking;
use App\Models\MutualAssessment;
use App\Models\PlBmrInstrMarking;
use App\Models\PlDrillInstrMarking;
use App\Models\PlPtInstrMarking;
use App\Models\PlTacInstrMarking;
use App\Models\PlWpnInstrMarking;
use Illuminate\Http\Request;
use Helper;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SscHscComReportController extends Controller {

    public function index(Request $request) {
        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::whereNot('status', '0')->orderBy('id', 'asc')->pluck('name', 'id')->toArray();

        $batchIdArr = RecruitBatch::whereBetween('training_year_id', [$request->from_id, $request->to_id])->pluck('id')->toArray();

        if ($request->generate == 'true') {

            $allStudentsMarkingTupleFromAllTabel = Marking::whereIn('batch_id', $batchIdArr)
                                                    ->selectRaw('sum(weight) as total_weight, recruit_id, batch_id')
                                                    ->groupBy('recruit_id')
                                                    #region company instructor marking union
                                                    ->unionAll(
                                                        CoyAdminJcoMarking::whereIn('batch_id', $batchIdArr)
                                                                        ->selectRaw('sum(weight) as total_weight, recruit_id, batch_id')
                                                                        ->groupBy('recruit_id')
                                                    )
                                                    ->unionAll(
                                                        CoyComdMarking::whereIn('batch_id', $batchIdArr)
                                                                        ->selectRaw('sum(weight) as total_weight, recruit_id, batch_id')
                                                                        ->groupBy('recruit_id')
                                                    )
                                                    ->unionAll(
                                                        CoyTrgCoordMarking::whereIn('batch_id', $batchIdArr)
                                                                        ->selectRaw('sum(weight) as total_weight, recruit_id, batch_id')
                                                                        ->groupBy('recruit_id')
                                                    )
                                                    ->unionAll(
                                                        CoyTrgIncrgMarking::whereIn('batch_id', $batchIdArr)
                                                                        ->selectRaw('sum(weight) as total_weight, recruit_id, batch_id')
                                                                        ->groupBy('recruit_id')
                                                    )
                                                    #endregion company instructor marking union
                                                    #region platoon instructor marking union
                                                    ->unionAll(
                                                        PlBmrInstrMarking::whereIn('batch_id', $batchIdArr)
                                                                        ->selectRaw('sum(weight) as total_weight, recruit_id, batch_id')
                                                                        ->groupBy('recruit_id')
                                                    )
                                                    ->unionAll(
                                                        PlDrillInstrMarking::whereIn('batch_id', $batchIdArr)
                                                                        ->selectRaw('sum(weight) as total_weight, recruit_id, batch_id')
                                                                        ->groupBy('recruit_id')
                                                    )
                                                    ->unionAll(
                                                        PlPtInstrMarking::whereIn('batch_id', $batchIdArr)
                                                                        ->selectRaw('sum(weight) as total_weight, recruit_id, batch_id')
                                                                        ->groupBy('recruit_id')
                                                    )
                                                    ->unionAll(
                                                        PlTacInstrMarking::whereIn('batch_id', $batchIdArr)
                                                                        ->selectRaw('sum(weight) as total_weight, recruit_id, batch_id')
                                                                        ->groupBy('recruit_id')
                                                    )
                                                    ->unionAll(
                                                        PlWpnInstrMarking::whereIn('batch_id', $batchIdArr)
                                                                        ->selectRaw('sum(weight) as total_weight, recruit_id, batch_id')
                                                                        ->groupBy('recruit_id')
                                                    )
                                                    #endregion platoon instructor marking union
                                                    #region mutual assessment marking union
                                                    ->unionAll(
                                                        MutualAssessment::whereIn('batch_id', $batchIdArr)
                                                                            ->selectRaw(
                                                                                'sum( weight ) as total_weight, recruit_id, batch_id'
                                                                            )
                                                                            ->groupBy('recruit_id')
                                                    )
                                                    #endregion mutual assessment marking union
                                                    #region observation marking union
                                                    ->unionAll(
                                                        ObservationMarking::whereIn('batch_id', $batchIdArr)
                                                                            ->selectRaw(
                                                                                'sum( COALESCE( bn_comd_weight, 0 ) + COALESCE( dy_comdt_weight, 0 )
                                                                                    + COALESCE( comdt_weight, 0 ) ) as total_weight, recruit_id, batch_id'
                                                                            )
                                                                            ->groupBy('recruit_id')
                                                    )
                                                    #endregion observation marking union
                                                    #region bonus penalty marking union
                                                    ->unionAll(
                                                        BonusPenaltyMks::whereIn('batch_id', $batchIdArr)
                                                                            ->selectRaw(
                                                                                'sum( additional_weight ) as total_weight, recruit_id, batch_id'
                                                                            )
                                                                            ->groupBy('recruit_id')
                                                    );
                                                    #endregion bonus penalty marking union

            $perStudentsTotalMarking = DB::query()
                                        ->fromSub($allStudentsMarkingTupleFromAllTabel, 'subquery')
                                        ->join('recruit', 'recruit.id', 'subquery.recruit_id')
                                        ->selectRaw('subquery.batch_id, sum(total_weight) as total_weight, subquery.recruit_id, recruit.full_name')
                                        ->groupBy('recruit_id');


            $finalTargetArr = DB::query()->fromSub(
                        $perStudentsTotalMarking, 'subquery'
                    )
                    ->join('rec_edu_level', 'rec_edu_level.recruit_id', 'subquery.recruit_id')
                    ->join('rec_academic_level', 'rec_academic_level.id', 'rec_edu_level.academic_level_id')
                    ->join('recruit_batch', 'recruit_batch.id', 'subquery.batch_id')
                    ->selectRaw('subquery.batch_id, recruit_batch.name as batch_name, rec_academic_level.id as academic_level, rec_academic_level.name as academic_name, avg(total_weight) as mark')
                    ->groupBy('academic_level', 'batch_id')
                    ->get()
                    ->groupBy('batch_id')
                    ->transform(function($value, $index){
                        $value = $value->transform(function($value1, $index){
                            $value1->mark = Helper::numberformat($value1->mark);
                            return $value1;
                        });
                        return $value->keyBy('academic_level');
                    });


            $batchList = $finalTargetArr->collapse()->pluck('batch_name', 'batch_id')->all();


            // $finalTargetArr = json_decode($finalTargetArr, true);
            // $finalTargetArr = $finalTargetArr->transform(function($value,$index){
            //     $value = $value->mapWithKeys(function($value, $index){
            //         return [$value->academic_name => $value->mark];
            //     });
            //     return $value;
            // });
            // dd($finalTargetArr[17][1]->mark);
            // dd($finalTargetArr, $batchList);








            // $sampleCollection = [
            //     [
            //         'batch_id' => '17',
            //         'academic_level' => '1',
            //         'academic_name' => 'ssc',
            //         'mark' => 20.9
            //     ],
            //     [
            //         'batch_id' => '17',
            //         'academic_level' => '2',
            //         'academic_name' => 'hsc',
            //         'mark' => 50.9
            //     ],
            //     [
            //         'batch_id' => '14',
            //         'academic_level' => '1',
            //         'academic_name' => 'ssc',
            //         'mark' => 20.9
            //     ],
            //     [
            //         'batch_id' => '14',
            //         'academic_level' => '2',
            //         'academic_name' => 'hsc',
            //         'mark' => 50.9
            //     ]
            // ];
            // $finalTargetArr = [ '17' => ['1' => ['ssc' => '20.9'], '2' => ['hsc' => '50.9']] , '14' => ['1' => ['ssc' => '20.9'], '2' => ['hsc' => '50.9']]];
            // $batchList = [ '14' => '2021' , '17' => '1996'];

            return view('trendAnalysis.sscHscCom.index')->with(compact('trainingYearList', 'batchList', 'finalTargetArr'));
        }

        return view('trendAnalysis.sscHscCom.index', compact('trainingYearList'));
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


        $rules = [
            'from_id' => 'required|not_in:0',
            'to_id' => 'required|not_in:0',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect('sscHscCom?from_id=' . $request->from_id . '&to_id=' . $request->to_id . '&center_id=' . $request->center_id)
                            ->withErrors($validator);
        }

        return redirect('sscHscCom?generate=true&' . Arr::query($request->except('_token')));
    }

}
