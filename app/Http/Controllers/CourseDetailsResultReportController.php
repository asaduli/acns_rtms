<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\BonusPenaltyMks;
use App\Models\CharacterAssmtWtDistr;
use App\Models\Company;
use App\Models\CompanyToPlatoon;
use App\Models\CoyAdminJcoMarking;
use App\Models\CoyComdMarking;
use App\Models\CoyTrgCoordMarking;
use App\Models\CoyTrgIncrgMarking;
use App\Models\EventWtDistr;
use App\Models\InstructorParameterConfiguration;
use App\Models\InstructorParameters;
use App\Models\InstructorWtDistr;
use App\Models\MutualAssessment;
use App\Models\ObservationWtDistr;
use App\Models\ParticularWtDistr;
use App\Models\PlBmrInstrMarking;
use App\Models\PlDrillInstrMarking;
use App\Models\PlPtInstrMarking;
use App\Models\PlTacInstrMarking;
use App\Models\PlWpnInstrMarking;
use App\Models\Recruit;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use App\Models\Subject;
use App\Models\Platoon;
use App\Models\RecruitToTrade;
use App\Models\RecruitToPlatoon;
use App\Models\Marking;
use App\Models\TermToBatch;
use App\Models\ObservationMarking;
use App\Models\Term;
use App\Models\TradeEventMksDistr;
use Auth;
use DB;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Validator;
use Helper;

class CourseDetailsResultReportController extends Controller
{

    public function index(Request $request)
    {

           
        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
       
            
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')];

        $companyList = array('0' => __('label.SELECT_COMPANY_OPT'));    
     
        if ($request->generate == 'true') {

            $batchId =  $request->batch_id;

            $sortByList = ['chest_no' => __('label.CHEST_NO'),'recruit_no' => __('label.RECRUIT_NO'), 'position_asc' => __('label.POSITION_ASC'), 'position_desc' => __('label.POSITION_DESC')];
           
            //get batch list
            $batchList =RecruitBatch::where('training_year_id', $request->training_year_id)
                                            ->where('recruit_batch.status', '!=', '0')
                                            ->orderBy('id', 'desc')
                                            ->pluck('name', 'id')->prepend(__('label.SELECT_BATCH_OPT'),'0')->toArray();

            //get subject list
            $subjectList = Subject::where('subject.status', '1')
                                     ->pluck('subject.name', 'subject.id')->toArray();

            //get event list and mks/wt
            $eventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                                    ->join('subject', 'subject.id', 'event_wt_distr.subject_id')
                                    ->distinct('event_wt_distr.subject_id')
                                    ->where('event_wt_distr.batch_id', $request->batch_id)
                                    ->select('subject.id as subject_id', 'event.name as event_name', 'event_wt_distr.particular', 'event.id as event_id', 'event_wt_distr.mark', 'event_wt_distr.weight')
                                    ->orderBy('subject.order', 'asc')
                                    ->orderBy('event.order', 'asc')
                                    ->get();

            $eventList = $eventData = $totalEvent = [];
            if (!empty($eventArr)) {
                foreach ($eventArr as $item) {
                    $eventList[$item->subject_id][$item->event_id]['particular'] = $item->particular;
                    $eventList[$item->subject_id][$item->event_id]['event_name'] = $item->event_name;

                    $eventData[$item->subject_id][$item->event_id]['mark'] = $item->mark;
                    $eventData[$item->subject_id][$item->event_id]['weight'] = $item->weight;

                    $totalEvent['total_event_mark'] = !empty($totalEvent['total_event_mark']) ? $totalEvent['total_event_mark'] : 0;
                    $totalEvent['total_event_mark'] += $item->mark;

                    $totalEvent['total_event_weight'] = !empty($totalEvent['total_event_weight']) ? $totalEvent['total_event_weight'] : 0;
                    $totalEvent['total_event_weight'] += $item->weight;
                }
            }



            //get particular list and particulr mks/wt
            //get particular list
            $particularList = ParticularWtDistr::join('particular', 'particular.id', 'particular_wt_distr.particular_id')
                                                ->where('particular_wt_distr.batch_id', $request->batch_id)
                                                ->where('particular_wt_distr.center_id',1)
                                                ->select(DB::raw("CONCAT(particular_wt_distr.subject_id,'_',particular_wt_distr.event_id,'_',particular_wt_distr.particular_id) as event_particular_id"), 'particular.name')
                                                ->orderBy('particular.order', 'asc')
                                                ->pluck('particular.name', 'event_particular_id')->toArray();

            //get particular mks/wt
            $particularArr = ParticularWtDistr::join('particular', 'particular.id', '=', 'particular_wt_distr.particular_id') //optional join
                                                    ->where('particular_wt_distr.batch_id', $request->batch_id)
                                                    ->where('particular_wt_distr.center_id',1)
                                                ->select(
                                                        DB::raw('sum(particular_wt_distr.mark) as mark'),
                                                        DB::raw('sum(particular_wt_distr.weight) as weight'),
                                                        'particular_wt_distr.subject_id',
                                                        'particular_wt_distr.particular_id',
                                                        'particular_wt_distr.event_id',
                                                        'particular_wt_distr.trade_id'
                                                    )
                                                        ->groupBy('particular_wt_distr.subject_id')
                                                        ->groupBy('particular_wt_distr.event_id')
                                                        ->groupBy('particular_wt_distr.particular_id')
                                                        ->groupBy('particular_wt_distr.trade_id')
                                                        ->orderBy('particular.order', 'asc')
                                                        ->get();


         
            //End Trade event Wt & Mks


            $particularData = $totalParticular= [];
            $rowspan = [];
            if (!empty($particularArr)) {
                foreach ($particularArr as $particular) {

                        $particularData[$particular->subject_id][$particular->event_id][$particular->particular_id]['mark'] = $particular->mark;
                        $particularData[$particular->subject_id][$particular->event_id][$particular->particular_id]['weight'] = $particular->weight;

                        $totalParticular[$particular->subject_id][$particular->event_id]['total_particular_mark'] = !empty($totalParticular[$particular->subject_id][$particular->event_id]['total_particular_mark']) ? $totalParticular[$particular->subject_id][$particular->event_id]['total_particular_mark'] : 0;
                        $totalParticular[$particular->subject_id][$particular->event_id]['total_particular_mark'] += $particular->mark;

                        $totalParticular[$particular->subject_id][$particular->event_id]['total_particular_weight'] = !empty($totalParticular[$particular->subject_id][$particular->event_id]['total_particular_weight']) ? $totalParticular[$particular->subject_id][$particular->event_id]['total_particular_weight'] : 0;
                        $totalParticular[$particular->subject_id][$particular->event_id]['total_particular_weight'] += $particular->weight;

                        $totalParticular['total_particular_mark'] = !empty($totalParticular['total_particular_mark']) ? $totalParticular['total_particular_mark'] : 0;
                        $totalParticular['total_particular_mark'] += $particular->mark;
                    
                }
            }

            // get event total
            $eventTotalMks = (isset($totalEvent['total_event_mark']) ? $totalEvent['total_event_mark'] : 0) + (isset($totalParticular['total_particular_mark']) ? $totalParticular['total_particular_mark'] : 0);
            $eventTotalWt = (isset($totalEvent['total_event_weight']) ? $totalEvent['total_event_weight'] : 0);
            //   end: get event total



            //start get observation mark / wt
            //new Add
            $obserVationMksCount = ObservationMarking::where('batch_id', $request->batch_id)->where('center_id',1)
                                                    ->select('observation_marking.batch_id', 'observation_marking.center_id')->first();

            $observationMksWt = ObservationWtDistr::where('batch_id', $request->batch_id)->first();
            $totalObsnMark = $totalObsnWeight = 0;
            if (!empty($obserVationMksCount)) {
                $totalObsnMark = (isset($observationMksWt->oic_mark) ? $observationMksWt->oic_mark : 0) + (isset($observationMksWt->ci_mark) ? $observationMksWt->ci_mark : 0);
                $totalObsnWeight = (isset($observationMksWt->oic_weight) ? $observationMksWt->oic_weight : 0) + (isset($observationMksWt->ci_weight) ? $observationMksWt->ci_weight : 0);
            }

            //get grand total
            $grandTotalMark = (isset($totalEvent['total_event_mark']) ? $totalEvent['total_event_mark'] : 0) + (isset($totalParticular['total_particular_mark']) ? $totalParticular['total_particular_mark'] : 0) + (isset($totalObsnMark) ? $totalObsnMark : 0) + (!empty($tradeEventMks->marks) ? $tradeEventMks->marks : 0);
            $grandTotalWt = (isset($totalEvent['total_event_weight']) ? $totalEvent['total_event_weight'] : 0) + (isset($totalObsnWeight) ? $totalObsnWeight : 0);



            //get subject header colspan number based on subjectwise event and particular
            //count event
            $countEventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                                            ->where('event_wt_distr.particular', '0')
                                            ->where('event_wt_distr.batch_id', $request->batch_id)
                                            ->select(DB::raw('count(event_wt_distr.event_id) as total_event'), 'event_wt_distr.subject_id')
                                            ->groupBy('event_wt_distr.subject_id')
                                            ->get();
            $countEventList = [];
            if (!empty($countEventArr)) {
                foreach ($countEventArr as $val) {
                    $countEventList[$val->subject_id] = $val->total_event;
                }
            }


            $totalEventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                                            ->where('event_wt_distr.particular', '1')
                                            ->where('event_wt_distr.batch_id', $request->batch_id)
                                            ->select(DB::raw('count(event_wt_distr.event_id) as total_event'), 'event_wt_distr.subject_id')
                                            ->groupBy('event_wt_distr.subject_id')
                                            ->get();
            $totalEventList = [];
            if (!empty($totalEventArr)) {
                foreach ($totalEventArr as $val) {
                    $totalEventList[$val->subject_id] = $val->total_event;
                }
            }
            //count particular
            $countParticulartArr = ParticularWtDistr::where('particular_wt_distr.batch_id', $request->batch_id)
                                                        ->where('particular_wt_distr.center_id',1)
                                                        ->select( DB::raw('count(particular_wt_distr.particular_id) as total_particular'), 'particular_wt_distr.subject_id')
                                                         ->groupBy('particular_wt_distr.subject_id')
                                                         ->get();
            $countParticularList = [];
            if (!empty($countParticulartArr)) {
                foreach ($countParticulartArr as $value) {
                    $countParticularList[$value->subject_id] = $value->total_particular;
                }
            }

            //end table header data query
            //start table body data
            //get recruit data
            $platoonList = Platoon::where('status', '1')->pluck('name', 'id')->toArray();

            $tradeList = RecruitToTrade::join('trade', 'trade.id', 'recruit_to_trade.trade_id')
                ->where('trade.status', '1')
                ->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();

                //get company list
             $companyList =  CompanyToPlatoon::join('recruit_to_platoon', 'recruit_to_platoon.platoon_id', 'company_to_platoon.platoon_id')
                                    ->Join('company', 'company.id', 'company_to_platoon.company_id')
                                    ->distinct('company_to_platoon.company_id')
                                    ->pluck('company.name', 'company.id')
                                    ->prepend(__('label.ALL_COMPANY'),'0')->toArray();
                                            

            $activeTerm = TermToBatch::where('batch_id', $request->batch_id)
                                      ->where('active', '1')
                                      ->where('center_id',1)
                                      ->select('term_id')->first();


            $lastCloseTerm = RecruitToPlatoon::join('term', 'term.id', '=', 'recruit_to_platoon.term_id')
                                            ->where('term.status', '1')
                                            ->where('recruit_to_platoon.batch_id', $request->batch_id)
                                            ->where('recruit_to_platoon.center_id',1)
                                            ->orderBy('term.order', 'desc')
                                            ->select('term.id as term_id')->first();



            $termId = '';
            if (!empty($activeTerm)) {
                $termId = $activeTerm->term_id;
            } else {
                if (!empty($lastCloseTerm)) {
                    $termId = $lastCloseTerm->term_id;
                }
            }


            $instructorList = InstructorParameters::join('instructor_parameter_configuration','instructor_parameter_configuration.instr_parameter_id','instructor_parameters.id')->pluck('instructor_parameters.name', 'instructor_parameters.id')->toArray();

             
           
           
                     //get instructor observation wt
        $instructorAssessmentInfo = InstructorWtDistr::join('instructor_parameter_configuration',function($join) use ($batchId) {
                                                        $join->on('instructor_parameter_configuration.instr_parameter_id','instructor_wt_distr.instructor_id')
                                                             ->where('instructor_parameter_configuration.batch_id', $batchId);
                                                        })->where('instructor_wt_distr.batch_id', $batchId)
                                                        ->selectRaw('term1_weight+term2_weight AS weight,instructor_id')->pluck('weight','instructor_id');


            //start: get mutual assmt wt
            $totalMutualAssessmentWt = CharacterAssmtWtDistr::where('batch_id', $request->batch_id)->where('character_assessment_id', 4)->pluck('weight')->first();
            //end: get mutual assmt wt

            //  get total obsn wt for Bn Comd, Dy Comdt, Comdt
            $observationMksWt = ObservationWtDistr::where('batch_id', $request->batch_id)->first();

            $totalBnComdWt =  (isset($observationMksWt->bn_comd_term1_weight) ? $observationMksWt->bn_comd_term1_weight : 0) + (isset($observationMksWt->bn_comd_term2_weight) ? $observationMksWt->bn_comd_term2_weight : 0);

            $totalDyComdtWt = (isset($observationMksWt->dy_comdt_term1_weight) ? $observationMksWt->dy_comdt_term1_weight : 0) + (isset($observationMksWt->dy_comdt_term2_weight) ? $observationMksWt->dy_comdt_term2_weight : 0);

            $totalComdtWt = (isset($observationMksWt->comdt_term1_weight) ? $observationMksWt->comdt_term1_weight : 0) + (isset($observationMksWt->comdt_term2_weight) ? $observationMksWt->comdt_term2_weight : 0);
            $totalObsnWeight =    $totalBnComdWt +  $totalDyComdtWt + $totalComdtWt;
            //end:  get total obsn wt for Bn Comd, Dy Comdt, Comdt

            $afterCharacterAssmtWt = (isset($totalEvent['total_event_weight']) ? $totalEvent['total_event_weight'] : 0) + (isset($instructorTotalWt) ? $instructorTotalWt : 0) + (isset($totalMutualAssessmentWt) ? $totalMutualAssessmentWt : 0);


            $afterObsnWt = (isset($afterCharacterAssmtWt) ? $afterCharacterAssmtWt : 0) + (isset($totalObsnWeight) ? $totalObsnWeight : 0);

            /* if recruit platoon is also needed term id must be considered*/
            // $recruitArr = RecruitToPlatoon::join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
            //     ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            //     ->where('recruit_to_platoon.batch_id', $request->batch_id)
            //     ->where('recruit_to_platoon.term_id', $termId)
            //     ->where('recruit_to_platoon.center_id', 1)
            //     ->where('recruit.status', '1')->where('recruit.drop_status', '0')
            //     ->select('recruit.*', 'arms_service.code as arms_service', 'recruit_to_platoon.platoon_id')
            //     ->when(($request->sort == 'recruit_no'),function($query){
            //         return $query->orderBy('recruit.recruit_no', 'asc');
            //     })->when(($request->sort == 'army_no' || empty($request->sort)),function($query){
            //         return $query->orderBy('recruit.army_no', 'asc');
            //     })->get();


            // get recruit data
                    
           $recruitArr = RecruitToPlatoon::join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
                                        ->leftJoin('company_to_platoon', 'company_to_platoon.platoon_id', 'recruit_to_platoon.platoon_id')
                                        ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                                        ->where('recruit_to_platoon.batch_id', $request->batch_id)
                                        ->where('recruit_to_platoon.center_id', 1)
                                        ->where('recruit.drop_status', '0')
                                        ->distinct('recruit_to_platoon.recruit_id')
                                        ->when($request->company_id, function ($query, $companyId) {
                                            return $query->where('company_to_platoon.company_id', $companyId);
                                        })->select('recruit.*', 'arms_service.code as arms_service', 'recruit_to_platoon.platoon_id','company_to_platoon.company_id')
                                        ->when(($request->sort == 'recruit_no'),function($query){
                                            return $query->orderBy('recruit.recruit_no', 'asc');
                                        })->when(($request->sort == 'army_no' || empty($request->sort)),function($query){
                                            return $query->orderBy('recruit.army_no', 'asc');
                                        })->get();

            //get assigned mark data
            $markArr = Marking::where('batch_id', $request->batch_id)->where('center_id', 1)->select('marking.*')->get();

            $markData = $totalMark = [];
            if (!empty($markArr)) {
                foreach ($markArr as $mark) {
                    if (!empty($mark->mark)) {
                        $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id][$mark->particular_id]['mark'] = isset($markData[$mark->recruit_id][$mark->subject_id][$mark->event_id][$mark->particular_id]['mark']) ? $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id][$mark->particular_id]['mark'] : 0;
                        $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id][$mark->particular_id]['mark'] += $mark->mark;

                        $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id][$mark->particular_id]['weight'] = isset($markData[$mark->recruit_id][$mark->subject_id][$mark->event_id][$mark->particular_id]['weight']) ? $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id][$mark->particular_id]['weight'] : 0;
                        $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id][$mark->particular_id]['weight'] += $mark->weight;

                        $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id]['event_mark'] = isset($markData[$mark->recruit_id][$mark->subject_id][$mark->event_id]['event_mark']) ? $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id]['event_mark'] : 0;
                        $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id]['event_mark'] += $mark->mark;

                        $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id]['event_weight'] = isset($markData[$mark->recruit_id][$mark->subject_id][$mark->event_id]['event_weight']) ? $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id]['event_weight'] : 0;
                        $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id]['event_weight'] += $mark->weight;

                        $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_mark'] = !empty($totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_mark']) ? $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_mark'] : 0;
                        $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_mark'] += $mark->mark;

                        $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_weight'] = !empty($totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_weight']) ? $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_weight'] : 0;
                        $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_weight'] += $mark->weight;

                        $totalMark[$mark->recruit_id]['total_mark'] = isset($totalMark[$mark->recruit_id]['total_mark']) ? $totalMark[$mark->recruit_id]['total_mark'] : 0;
                        $totalMark[$mark->recruit_id]['total_mark'] += $mark->mark;

                        $totalMark[$mark->recruit_id]['total_weight'] = isset($totalMark[$mark->recruit_id]['total_weight']) ? $totalMark[$mark->recruit_id]['total_weight'] : 0;
                        $totalMark[$mark->recruit_id]['total_weight'] += $mark->weight;
                    }
                    // else {
                    //     $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id][$mark->particular_id]['mark'] = $mark->mark;
                    //     $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id][$mark->particular_id]['weight'] = $mark->weight;

                    //     $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id]['event_mark'] = $mark->mark;
                    //     $markData[$mark->recruit_id][$mark->subject_id][$mark->event_id]['event_weight'] = $mark->weight;

                    //     $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_mark'] = !empty($totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_mark']) ? $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_mark'] : 0;
                    //     $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_mark'] += $mark->mark;

                    //     $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_weight'] = !empty($totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_weight']) ? $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_weight'] : 0;
                    //     $totalMark[$mark->recruit_id][$mark->subject_id][$mark->event_id]['particular_total_weight'] += $mark->weight;

                    //     $totalMark[$mark->recruit_id]['total_mark'] = isset($totalMark[$mark->recruit_id]['total_mark']) ? $totalMark[$mark->recruit_id]['total_mark'] : 0;
                    //     $totalMark[$mark->recruit_id]['total_mark'] += $mark->mark;

                    //     $totalMark[$mark->recruit_id]['total_weight'] = isset($totalMark[$mark->recruit_id]['total_weight']) ? $totalMark[$mark->recruit_id]['total_weight'] : 0;
                    //     $totalMark[$mark->recruit_id]['total_weight'] += $mark->weight;
                    // }
                }
            }

            //for term wise event mark & wt data
            $termMarkArr = Marking::where('batch_id', $request->batch_id)->where('center_id', 1)->select('marking.*')->get()->groupBy(['term_id']);


            $totalTermMark = [];

            foreach ($termMarkArr as $termId => $Recruit) {

                foreach ($Recruit as $recruitId => $mark) {

                    if (!empty($mark->mark)) {

                        $totalTermMark[$mark->recruit_id][$termId]['total_weight'] = isset($totalTermMark[$mark->recruit_id][$termId]['total_weight']) ? $totalTermMark[$mark->recruit_id][$termId]['total_weight'] : 0;
                        $totalTermMark[$mark->recruit_id][$termId]['total_weight'] += $mark->weight;
                    }
                }
            }

            // $mutualMks = MutualAssessment::all(['recruit_id', 'term_id', 'weight'])
            //     ->groupBy(['recruit_id'])

            //     ->transform(function ($values, $key) {
            //         return $values->keyBy('term_id');
            //     })
            //     ->transform(function ($values, $key) {
            //         $term_total = 0;
            //         foreach ($values as $val) {
            //             $term_total += $val->weight;
            //         }
            //         $values['term_total'] = $term_total;
            //         return $values;
            //     });



            // get mutual assmt wt
            $mutualAssmtMarkArr = MutualAssessment::where('batch_id', $request->batch_id)->where('mutual_assessment_marking.center_id', 1)->select('recruit_id', 'weight', 'term_id')
                ->get()->groupBy(['recruit_id', 'term_id']);

            // //  dd($mutualAssmtMarkArr->toArray());



            // // $mutualAssmtMarkArr = MutualAssessment::where('batch_id', $request->batch_id)->where('center_id', 1)->select(DB::raw('sum(weight) as weight ,recruit_id,term_id'))->groupBy('recruit_id','term_id')->get()->groupBy(['recruit_id','term_id']);

            //     // dd($mutualAssmtMarkArr->toArray());


            $mutualAssmtMarkData = [];
            foreach ($mutualAssmtMarkArr as $recruitId => $item) {
                foreach ($item as $temId => $weight) {

                    $mutualAssmtMarkData[$recruitId]['total_weight'] = (isset($mutualAssmtMarkData[$recruitId]['total_weight']) ? $mutualAssmtMarkData[$recruitId]['total_weight'] : 0) + (isset($weight[0]->weight) ? $weight[0]->weight : 0);

                    if ($weight[0]->term_id == 1) {
                        $mutualAssmtMarkData[$recruitId]['term1_weight'] = (isset($weight[0]->weight) ? $weight[0]->weight : 0);
                    } else if ($weight[0]->term_id == 2) {
                        $mutualAssmtMarkData[$recruitId]['term2_weight'] = (isset($weight[0]->weight) ? $weight[0]->weight : 0);
                    }
                }
            }



            // Start: get all instr 1st term + Final term wt summary
            
         //get active instr parameter id list
          $activeInstrArr = InstructorParameterConfiguration::where('batch_id',$request->batch_id)->pluck('instr_parameter_id');

          //get company instr mks data 
  
            $instrWtArr=[];
  
          //get Instr Mrk using Dynamic Model Name By Helper
          //this helper take instructor Parameter Id As argument and return Instructor Marking Model name
              foreach($activeInstrArr As $roleId){
              $instrWtArr[$roleId]=(Helper::getCoyPlInfo($roleId))::where('batch_id', $request->batch_id)->where('center_id', 1)->select('recruit_id', 'weight', 'term_id')
              ->get()->groupBy(['recruit_id', 'term_id'])
              ->transform(function ($item, $recruitId) {
                  $termTotal = 0;
                  $term1Weight = 0;
                  $term2Weight = 0;
                  foreach ($item as $termId => $value) {
                      $termTotal += isset($value[0]->weight) ? $value[0]->weight : 0;
                      if ($termId == 1) {
                          $term1Weight = isset($value[0]->weight) ? $value[0]->weight : 0;
                      } else if ($termId == 2) {
                          $term2Weight = isset($value[0]->weight) ? $value[0]->weight : 0;
                      }
                  }

                  return  [
                      'termTotalWeight' => $termTotal,
                      'term1Weight' => $term1Weight,
                      'term2Weight' => $term2Weight,
                  ];
              });                                                
  
              }

            $allInstrTotalWtArr = [];
            foreach($recruitArr as $recruit){
              $allInstrTotalWtArr[$recruit->id]['total']=0;
              $allInstrTotalWtArr[$recruit->id]['term1']=0;
              $allInstrTotalWtArr[$recruit->id]['term2']=0;
                foreach($instrWtArr As $roleId=>$weightValueArr){
                  $allInstrTotalWtArr[$recruit->id]['total'] +=isset($weightValueArr[$recruit->id]  )? $weightValueArr[$recruit->id]['termTotalWeight']:0;
                  $allInstrTotalWtArr[$recruit->id]['term1'] +=isset($weightValueArr[$recruit->id]  )? $weightValueArr[$recruit->id]['term1Weight']:0;
                  $allInstrTotalWtArr[$recruit->id]['term2'] +=isset($weightValueArr[$recruit->id]  )? $weightValueArr[$recruit->id]['term2Weight']:0;
            }
          }

            $characterAssmtAchievedWtArr = [];
            if (!empty($mutualAssmtMarkData) || !empty($allInstrTotalWtArr)) {

                foreach ($recruitArr as $recruit) {
                    $characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id] = (isset($allInstrTotalWtArr[$recruit->id]['total']) ? $allInstrTotalWtArr[$recruit->id]['total'] : 0)
                        + (isset($mutualAssmtMarkData[$recruit->id]['total_weight']) ? $mutualAssmtMarkData[$recruit->id]['total_weight'] : 0)
                        + (isset($totalMark[$recruit->id]['total_weight']) ? $totalMark[$recruit->id]['total_weight'] : 0);

                        //for rsort on the purpose of calculating position
                    $characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id] = (string)   $characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id];

                    $characterAssmtAchievedWtArr[$recruit->id]['term1_total_weight'] = (string) (isset($allInstrTotalWtArr[$recruit->id]['term1']) ? $allInstrTotalWtArr[$recruit->id]['term1'] : 0)
                        + (isset($mutualAssmtMarkData[$recruit->id]['term1_weight']) ? $mutualAssmtMarkData[$recruit->id]['term1_weight'] : 0)
                        + (isset($totalTermMark[$recruit->id][1]['total_weight']) ? $totalTermMark[$recruit->id][1]['total_weight'] : 0);

                    $characterAssmtAchievedWtArr[$recruit->id]['term2_total_weight'] = (string) (isset($allInstrTotalWtArr[$recruit->id]['term2_total_weight']) ? $allInstrTotalWtArr[$recruit->id]['term2'] : 0)
                        + (isset($mutualAssmtMarkData[$recruit->id]['term2_weight']) ? $mutualAssmtMarkData[$recruit->id]['term2_weight'] : 0)
                        + (isset($totalTermMark[$recruit->id][2]['total_weight']) ? $totalTermMark[$recruit->id][2]['total_weight'] : 0);
                }
            }

          


            //get assigned final mark data (observation_marking table)
            $ObsnMarkArr = ObservationMarking::where('batch_id', $request->batch_id)
                ->where('observation_marking.center_id', 1)
                ->select('observation_marking.*')->get()->groupBy('recruit_id', 'term_id');

            $ObsnMarkData = [];
            foreach ($ObsnMarkArr as $recruitId => $item) {
                foreach ($item as $weight) {
                    $ObsnMarkData[$recruitId]['achieved_wt'] = (isset($ObsnMarkData[$recruitId]['achieved_wt']) ? $ObsnMarkData[$recruitId]['achieved_wt'] : 0) + (isset($weight->achieved_weight) ? $weight->achieved_weight : 0);
                    $ObsnMarkData[$recruitId]['bn_comd_weight'] = (isset($ObsnMarkData[$recruitId]['bn_comd_weight']) ? $ObsnMarkData[$recruitId]['bn_comd_weight'] : 0) + (isset($weight->bn_comd_weight) ? $weight->bn_comd_weight : 0);
                    $ObsnMarkData[$recruitId]['dy_comdt_weight'] = (isset($ObsnMarkData[$recruitId]['dy_comdt_weight']) ? $ObsnMarkData[$recruitId]['dy_comdt_weight'] : 0) + (isset($weight->dy_comdt_weight) ? $weight->dy_comdt_weight : 0);
                    $ObsnMarkData[$recruitId]['comdt_weight'] = (isset($ObsnMarkData[$recruitId]['comdt_weight']) ? $ObsnMarkData[$recruitId]['comdt_weight'] : 0) + (isset($weight->comdt_weight) ? $weight->comdt_weight : 0);
                    $ObsnMarkData[$recruitId]['obsn_total_weight'] = (isset($ObsnMarkData[$recruitId]['obsn_total_weight']) ? $ObsnMarkData[$recruitId]['obsn_total_weight'] : 0) + (isset($weight->total_weight) ? $weight->total_weight : 0);
                    if ($weight->term_id == 1) {
                        $ObsnMarkData[$recruitId]['term1_total_weight'] = (isset($weight->total_weight) ? $weight->total_weight : 0);
                    } else if ($weight->term_id == 2) {
                        $ObsnMarkData[$recruitId]['term2_total_weight'] = (isset($weight->total_weight) ? $weight->total_weight : 0);
                    }
                }
            }

            $bonusPenaltyAddlWtArr = BonusPenaltyMks::where('batch_id', $request->batch_id)
                ->where('center_id', 1)
                ->select('*')->get()->groupBy('recruit_id', 'term_id');

            $bonusPenaltyAddlWtData = [];
            foreach ($bonusPenaltyAddlWtArr as $recruitId => $item) {
                foreach ($item as $weight) {
                    $bonusPenaltyAddlWtData[$recruitId]['achieved_wt'] = (isset($bonusPenaltyAddlWtData[$recruitId]['achieved_wt']) ? $bonusPenaltyAddlWtData[$recruitId]['achieved_wt'] : 0) + (isset($weight->achieved_weight) ? $weight->achieved_weight : 0);
                    $bonusPenaltyAddlWtData[$recruitId]['bonus_weight'] = (isset($bonusPenaltyAddlWtData[$recruitId]['bonus_weight']) ? $bonusPenaltyAddlWtData[$recruitId]['bonus_weight'] : 0) + (isset($weight->bonus_weight) ? $weight->bonus_weight : 0);
                    $bonusPenaltyAddlWtData[$recruitId]['penalty_weight'] = (isset($bonusPenaltyAddlWtData[$recruitId]['penalty_weight']) ? $bonusPenaltyAddlWtData[$recruitId]['penalty_weight'] : 0) + (isset($weight->penalty_weight) ? $weight->penalty_weight : 0);
                    $bonusPenaltyAddlWtData[$recruitId]['additional_weight'] = (isset($bonusPenaltyAddlWtData[$recruitId]['additional_weight']) ? $bonusPenaltyAddlWtData[$recruitId]['additional_weight'] : 0) + (isset($weight->additional_weight) ? $weight->additional_weight : 0);
                    $bonusPenaltyAddlWtData[$recruitId]['total_weight'] = (isset($bonusPenaltyAddlWtData[$recruitId]['total_weight']) ? $bonusPenaltyAddlWtData[$recruitId]['total_weight'] : 0) + (isset($weight->total_weight) ? $weight->total_weight : 0);
                    if ($weight->term_id == 1) {
                        $bonusPenaltyAddlWtData[$recruitId]['term1_total_weight'] = (isset($weight->total_weight) ? $weight->total_weight : 0);
                    } else if ($weight->term_id == 2) {
                        $bonusPenaltyAddlWtData[$recruitId]['term2_total_weight'] = (isset($weight->total_weight) ? $weight->total_weight : 0);
                    }
                }
            }

            //get assigned All Instr wt data (instr obsn marking table)
            //get observation mark data


            $targetArr = [];
            if (!empty($recruitArr)) {
                foreach ($recruitArr as $recruit) {
                    $targetArr[$recruit->id]['recruit_no'] = $recruit->recruit_no;
                    $targetArr[$recruit->id]['chest_no'] = $recruit->army_no;
                    $targetArr[$recruit->id]['trade'] = isset($tradeList[$recruit->id]) ? $tradeList[$recruit->id] : null;
                    $targetArr[$recruit->id]['photo'] = $recruit->photo;
                    $targetArr[$recruit->id]['name'] = $recruit->full_name . (!empty($recruit->nick_name) ?  ' (' . $recruit->nick_name . ')' : '' );
                    $targetArr[$recruit->id]['company_id'] = $recruit->company_id;

                    foreach ($eventList as $subjectId => $values) {
                        foreach ($values as $eventId => $event) {
                            if (isset($particularData[$subjectId][$eventId])) {
                                foreach ($particularData[$subjectId][$eventId] as $particularId => $values) {

                                    if (isset($markData[$recruit->id][$subjectId][$eventId][$particularId]['mark'])) {
                                        $targetArr[$recruit->id]['marking'][$subjectId][$eventId][$particularId]['mark'] = $markData[$recruit->id][$subjectId][$eventId][$particularId]['mark'];
                                    }
                                    if (isset($markData[$recruit->id][$subjectId][$eventId][$particularId]['weight'])) {
                                        $targetArr[$recruit->id]['marking'][$subjectId][$eventId][$particularId]['weight'] = $markData[$recruit->id][$subjectId][$eventId][$particularId]['weight'];
                                    }
                                }
                            } else {

                                if (isset($markData[$recruit->id][$subjectId][$eventId]['event_mark'])) {
                                    $targetArr[$recruit->id]['marking'][$subjectId][$eventId]['mark'] = $markData[$recruit->id][$subjectId][$eventId]['event_mark'];
                                }
                                if (isset($markData[$recruit->id][$subjectId][$eventId]['event_weight'])) {
                                    $targetArr[$recruit->id]['marking'][$subjectId][$eventId]['weight'] = $markData[$recruit->id][$subjectId][$eventId]['event_weight'];
                                }
                            }

                            //show only particular total, event total not showing
                            if ($event['particular'] == '1') {
                                $targetArr[$recruit->id][$subjectId][$eventId]['particular_total_mark'] = isset($totalMark[$recruit->id][$subjectId][$eventId]['particular_total_mark']) ? Helper::numberFormat($totalMark[$recruit->id][$subjectId][$eventId]['particular_total_mark']) : '';
                                $targetArr[$recruit->id][$subjectId][$eventId]['particular_total_weight'] = isset($totalMark[$recruit->id][$subjectId][$eventId]['particular_total_weight']) ? Helper::numberFormat($totalMark[$recruit->id][$subjectId][$eventId]['particular_total_weight']) : '';
                            }
                        }
                    }
                    $targetArr[$recruit->id]['total_event_mark'] = isset($totalMark[$recruit->id]['total_mark']) ?  $totalMark[$recruit->id]['total_mark'] : null;
                    $targetArr[$recruit->id]['total_event_wt'] = isset($totalMark[$recruit->id]['total_weight']) ?  $totalMark[$recruit->id]['total_weight'] : null;
                    $targetArr[$recruit->id]['mutual_assmt_wt'] = isset($mutualAssmtMarkData[$recruit->id]['total_weight']) ?  $mutualAssmtMarkData[$recruit->id]['total_weight'] : null;
                    $targetArr[$recruit->id]['total_character_assmt_wt'] = isset($characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id]) ? $characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id] : null;
                    $targetArr[$recruit->id]['bn_comd_wt'] = isset($ObsnMarkData[$recruit->id]['bn_comd_weight']) ?  $ObsnMarkData[$recruit->id]['bn_comd_weight'] : null;
                    $targetArr[$recruit->id]['dy_comdt_weight'] = isset($ObsnMarkData[$recruit->id]['dy_comdt_weight']) ?  $ObsnMarkData[$recruit->id]['dy_comdt_weight'] : null;
                    $targetArr[$recruit->id]['comdt_wt'] = isset($ObsnMarkData[$recruit->id]['comdt_weight']) ?  $ObsnMarkData[$recruit->id]['comdt_weight'] : null;
                    $targetArr[$recruit->id]['obsn_total_wt'] = isset($ObsnMarkData[$recruit->id]['obsn_total_weight']) ?  $ObsnMarkData[$recruit->id]['obsn_total_weight'] : null;
                    $targetArr[$recruit->id]['bonus_weight'] = isset($bonusPenaltyAddlWtData[$recruit->id]['bonus_weight']) ? $bonusPenaltyAddlWtData[$recruit->id]['bonus_weight'] : null;
                    $targetArr[$recruit->id]['penalty_weight'] = isset($bonusPenaltyAddlWtData[$recruit->id]['penalty_weight']) ? $bonusPenaltyAddlWtData[$recruit->id]['penalty_weight'] : null;
                    $targetArr[$recruit->id]['addl_wt'] = isset($bonusPenaltyAddlWtData[$recruit->id]['additional_weight']) ? $bonusPenaltyAddlWtData[$recruit->id]['additional_weight'] : null;


                    // Start Term1 total wt
                    $targetArr[$recruit->id]['term1_total_weight'] = '';
                    $targetArr[$recruit->id]['term2_total_weight'] = '';

                    if (isset($bonusPenaltyAddlWtData[$recruit->id]['term1_total_weight'])) {
                        $targetArr[$recruit->id]['term1_total_weight'] = $bonusPenaltyAddlWtData[$recruit->id]['term1_total_weight'];
                    } elseif (isset($ObsnMarkData[$recruit->id]['term1_total_weight'])) {
                        $targetArr[$recruit->id]['term1_total_weight'] = $ObsnMarkData[$recruit->id]['term1_total_weight'];
                    } elseif (isset($characterAssmtAchievedWtArr[$recruit->id]['term1_total_weight'])) {
                        $targetArr[$recruit->id]['term1_total_weight'] =  $characterAssmtAchievedWtArr[$recruit->id]['term1_total_weight'];
                    } elseif (isset($totalTermMark[$recruit->id][1]['total_weight'])) {
                        $targetArr[$recruit->id]['term1_total_weight'] = $totalTermMark[$recruit->id][1]['total_weight'];
                    }

                    //End: Term1 Total Wt

                    // Start Term2 total wt
                    if (isset($bonusPenaltyAddlWtData[$recruit->id]['term2_total_weight'])) {
                        $targetArr[$recruit->id]['term2_total_weight'] = $bonusPenaltyAddlWtData[$recruit->id]['term2_total_weight'];
                    } elseif (isset($ObsnMarkData[$recruit->id]['term2_total_weight'])) {
                        $targetArr[$recruit->id]['term2_total_weight'] = $ObsnMarkData[$recruit->id]['term2_total_weight'];
                    } elseif (isset($characterAssmtAchievedWtArr[$recruit->id]['term2_total_weight'])) {
                        $targetArr[$recruit->id]['term2_total_weight'] =  $characterAssmtAchievedWtArr[$recruit->id]['term2_total_weight'];
                    } elseif (isset($totalTermMark[$recruit->id][2]['total_weight'])) {
                        $targetArr[$recruit->id]['term2_total_weight'] = $totalTermMark[$recruit->id][2]['total_weight'];
                    }
                    //End: Term1 Total Wt


                    //TOTAL MARK&WT
                    if (!$bonusPenaltyAddlWtArr->isEmpty()) {
                        $targetArr[$recruit->id]['total_weight'] = isset($bonusPenaltyAddlWtData[$recruit->id]['total_weight']) ?  $bonusPenaltyAddlWtData[$recruit->id]['total_weight'] : null;
                    } else if (!empty($ObsnMarkData)) {
                        $targetArr[$recruit->id]['total_weight'] =  isset($ObsnMarkData[$recruit->id]['obsn_total_weight']) ? $ObsnMarkData[$recruit->id]['obsn_total_weight'] : null;
                    } else if (!empty($characterAssmtAchievedWtArr)) {
                        // $characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id];
                        $targetArr[$recruit->id]['total_weight'] =  isset($characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id]) ? $characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id] : null;
                    } else {
                        $targetArr[$recruit->id]['total_weight'] = isset($totalMark[$recruit->id]['total_weight']) ? $totalMark[$recruit->id]['total_weight'] : null;
                    }
                }
            }

            // dd($targetArr);

            $positionArr = [];
            foreach ($targetArr as $target) {
                if (!in_array($target['total_weight'], $positionArr)) {
                    $positionArr[] = $target['total_weight'];
                }
            }

            rsort($positionArr);


            $ptn2 = 0;
            $positionArr2 = [];
            if (!empty($positionArr)) {
                foreach ($positionArr as $ptn => $value) {
                    if (!empty($value)) {
                        if (!array_key_exists(strval($value), $positionArr2)) {
                            $positionArr2[strval($value)] = ++$ptn2;
                        }
                    }
                }
            }

            $positionArr = $positionArr2;


            foreach ($targetArr as $key => $target) {
                $targetArr[$key]['position'] = isset($positionArr["$target[total_weight]"]) ? $positionArr["$target[total_weight]"] : null;
            }

            if ($request->sort == 'position_asc') {
                usort($targetArr, function ($item1, $item2) {
                    return $item2['total_weight'] <=> $item1['total_weight'];
                });

                $targetArrTmp = $targetArr;
                $targetArr = [];
                foreach ($targetArrTmp as $key => $item) {
                    $targetArr[$key] = $item;
                }
            } else if ($request->sort == 'position_desc') {
                usort($targetArr, function ($item1, $item2) {
                    return $item1['total_weight'] <=> $item2['total_weight'];
                });

                $targetArrTmp = $targetArr;
                $targetArr = [];
                foreach ($targetArrTmp as $key => $item) {
                    $targetArr[$key] = $item;
                }
            }

            // dd($instrWtArr);

            //end position
            if ($request->view == 'excel') {

                $viewFile = 'report.courseDetailsResult.print.index';
                $downloadFileName = 'course_details_result.xlsx';
                $data['request'] = $request;
                $data['batchList'] = $batchList;
                $data['trainingYearList'] = $trainingYearList;
                $data['subjectList'] = $subjectList;
                $data['eventList'] = $eventList;
                $data['eventData'] = $eventData;
                $data['totalEvent'] = $totalEvent;
                $data['eventTotalMks'] = $eventTotalMks;
                $data['eventTotalWt'] = $eventTotalWt;
                $data['particularList'] = $particularList;
                $data['particularData'] = $particularData;
                $data['totalParticular'] = $totalParticular;
                $data['instructorList'] = $instructorList;
                $data['totalMutualAssessmentWt'] = $totalMutualAssessmentWt;
                $data['observationMksWt'] = $observationMksWt;
                $data['totalBnComdWt'] = $totalBnComdWt;
                $data['totalDyComdtWt'] = $totalDyComdtWt;
                $data['totalComdtWt'] = $totalDyComdtWt;
                $data['totalComdtWt'] = $totalComdtWt;
                $data['tradeList'] = $tradeList;
                $data['instructorAssessmentInfo'] = $instructorAssessmentInfo;
                $data['instrWtArr'] = $instrWtArr;
                $data['targetArr'] = $targetArr;
                $data['positionArr'] = $positionArr;
                $data['countEventList'] = $countEventList;
                $data['countParticularList'] = $countParticularList;
                $data['totalEventList'] = $totalEventList;
                $data['afterCharacterAssmtWt'] = $afterCharacterAssmtWt;
                $data['afterObsnWt'] = $afterObsnWt;
                $data['grandTotalMark'] = $grandTotalMark;
                $data['grandTotalWt'] = $grandTotalWt;
                $data['markData'] = $markData;
                $data['totalMark'] = $totalMark;
                $data['companyList'] = $companyList;


                return Excel::download(new ExcelExport($viewFile, $data), $downloadFileName);
            } else {
                return view('report.courseDetailsResult.index')->with(compact(
                    'batchList',
                    'trainingYearList',
                    'subjectList',
                    'eventList',
                    'eventData',
                    'totalEvent',
                    'eventTotalMks',
                    'eventTotalWt',
                    'particularList',
                    'particularData',
                    'totalParticular',
                    'instructorList',
                    'totalMutualAssessmentWt',
                    'observationMksWt',
                    'totalBnComdWt',
                    'totalDyComdtWt',
                    'totalComdtWt',
                    'tradeList',
                    'targetArr',
                    'instructorAssessmentInfo',
                    'instrWtArr',
                    'positionArr',
                    'countEventList',
                    'countParticularList',
                    'totalEventList',
                    'afterCharacterAssmtWt',
                    'afterObsnWt',
                    'grandTotalMark',
                    'grandTotalWt',
                    'markData',
                    'totalMark',
                    'sortByList',
                    'companyList'
                ));
            }
        } //if debug true

        return view('report.courseDetailsResult.index')->with(compact(
            'batchList',
            'trainingYearList',
            'companyList'
        ));
    }

    public function getBatch(Request $request)
    {
        $html = '';
        $batchList = RecruitBatch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();
        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $html = view('report.courseDetailsResult.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }
    public function getCompany(Request $request){
        $companyView='';
           //get company list
       $companyList = ['0' => __('label.SELECT_COMPANY_OPT')] + Company::where('company.center_id', 1)
                                                             ->pluck('company.name', 'company.id')->toArray();
       if(!empty($companyList)){
        $companyView = view('report.courseDetailsResult.showCompany', compact('companyList'))->render();
       }
       return response()->json(['company' => $companyView]);
    }

    public function filter(Request $request)
    {
        $messages = [];
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
        ];
   
        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('courseDetailsResult?training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id  .'&company_id='.$request->company_id. '&sort=' . $request->sort)
                ->withInput()
                ->withErrors($validator);
        }

        return redirect('courseDetailsResult?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id  .'&company_id='.$request->company_id . '&sort=' . $request->sort);
    }

}
