<?php

namespace App\Http\Controllers;

use App\Models\BnComdObservationMarkingLock;
use App\Models\BonusPenaltyMksLock;
use Validator;
use App\Models\TermToBatch;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use App\Models\CenterToBatch;
use App\Models\ComdtObservationMarkingLock;
use App\Models\CompanyInstObservationMarkingLock;
use App\Models\DyComdtObservationMarkingLock;
use App\Models\Wing;
use App\Models\Term;
use App\Models\User;
use App\Models\MarkWeight;
use App\Models\LockTerm;
use App\Models\ServiceCourse;
use App\Models\TermToEvent;
use App\Models\EventMarkingLock;
use App\Models\TermToParticular;
use App\Models\ParticularMarkingLock;
use App\Models\Event;
use App\Models\InstructorParameters;
use App\Models\MutualAssessmentMarkingLock;
use App\Models\PlatoonInstObservationMarkingLock;
use Session;
use Redirect;
use Helper;
use Response;
use Auth;
use DB;
use Illuminate\Http\Request;

class TermToBatchController extends Controller {

    public function index(Request $request) {

        $trainingYearList = [];

        $activeTrainingYear = TrainingYear::select('id', 'name')->where('status', '1')->first();
        if (empty($activeTrainingYear)) {
            $void['header'] = __('label.TERM_SCHEDULING');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + CenterToBatch::join('recruit_batch', 'recruit_batch.id', '=', 'center_to_batch.batch_id')
                        ->where('recruit_batch.training_year_id', $activeTrainingYear->id)
                        ->where('center_to_batch.center_id', 1 )
                        ->pluck('recruit_batch.name', 'recruit_batch.id')->toArray();

        return view('termToBatch.index')->with(compact('trainingYearList', 'activeTrainingYear', 'batchList'));
    }

    public function batchSchedule(Request $request) {

        $termArr = Term::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $previousDataArr = TermToBatch::select('id', 'batch_id', 'term_id', 'initial_date', 'termination_date'
                                , 'number_of_week', 'status', 'active')
                        ->where('batch_id', $request->batch_id)
                        ->where('center_id', 1 )
                        ->get()->toArray();

        $prevData = [];

        foreach ($previousDataArr as $item) {
            $prevData[$item['term_id']] = $item;
        }


        $html = view('termToBatch.batchSchedule', compact('termArr', 'prevData'))->render();
        return response()->json(compact('html'));
    }

    public function saveBatch(Request $request) {
        $termArr = $request->term_id;
        $initialDateArr = $request->initial_date;
        $terminationDateArr = $request->termination_date;
        $numberOfWeekArr = $request->number_of_week;
        $rules = $messages = [];
        $termNameArr = Term::pluck('name', 'id')->toArray();

        if (!empty($termArr)) {
            foreach ($termArr as $termId) {
                $rules['initial_date.' . $termId] = 'required|date';
                $rules['termination_date.' . $termId] = 'required|date|after:initial_date.' . $termId;
                $rules['number_of_week.' . $termId] = 'required|numeric';

                $messages['initial_date.' . $termId . '.required'] = 'Intial Date is Required for ' . $termNameArr[$termId];
                $messages['initial_date.' . $termId . '.date'] = 'Intial Date is Supported Only Date for ' . $termNameArr[$termId];
                $messages['termination_date.' . $termId . '.date'] = 'Termination  Date is Supported Only Date for ' . $termNameArr[$termId];
                $messages['termination_date.' . $termId . '.required'] = 'Termination Date  is Required  for ' . $termNameArr[$termId];
                $messages['termination_date.' . $termId . '.after'] = 'Termination Date  must be greater than Initial Date  for ' . $termNameArr[$termId];
                $messages['number_of_week.' . $termId . '.required'] = 'Number of Week is Required for ' . $termNameArr[$termId];
                $messages['number_of_week.' . $termId . '.numeric'] = 'Number of Week must be Date for ' . $termNameArr[$termId];
            }
        }
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return Response::json(['success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()], 400);
        }

        $data = [];
        $i = 1;
//delete prev batch info

        TermToBatch::where('batch_id', $request->batch_id)
                ->where('center_id', 1 )
                ->where('status', '0')->delete();

        if (!empty($termArr)) {
            foreach ($termArr as $termId => $value) {
                $data['batch_id'] = $request->batch_id;
                $data['center_id'] = 1 ;
                $data['term_id'] = $termId;
                $data['initial_date'] = $initialDateArr[$termId];
                $data['termination_date'] = $terminationDateArr[$termId];
                $data['number_of_week'] = $numberOfWeekArr[$termId];
                $data['updated_by'] = Auth::user()->id;
                $data['updated_at'] = date('Y-m-d H:i:s');

                $updateTermToBatch = TermToBatch::where('batch_id', $request->batch_id)->where('center_id', 1 )
                                ->where('term_id', $termId)->update($data);
                if (!$updateTermToBatch) {
                    TermToBatch::insert($data);
                }
            }

            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.NO_TERM_HAS_BEEN_ASSIGNED_WITH_THIS_COURSE')), 401);
        }
    }

    public function activationOrClosing() {
        $activeTrainingYear = TrainingYear::select('id', 'name')->where('status', '1')->first();
        if (empty($activeTrainingYear)) {
            $void['header'] = __('label.TERM_SCHEDULING_ACTIVATION_CLOSING');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }
        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '1')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + CenterToBatch::join('recruit_batch', 'recruit_batch.id', '=', 'center_to_batch.batch_id')
                        ->where('recruit_batch.training_year_id', $activeTrainingYear->id)
                        ->where('center_to_batch.center_id', 1 )
                        ->pluck('recruit_batch.name', 'recruit_batch.id')->toArray();



        return view('termToBatch.activationOrClosing', compact('activeTrainingYear', 'trainingYearList', 'batchList'));
    }

    public function getActiveOrClose(Request $request) {

        $activeInactiveTerm = TermToBatch::select('term_to_batch.*', 'term.name as term_name')
                ->join('term', 'term.id', '=', 'term_to_batch.term_id')
                ->where('term_to_batch.batch_id', $request->batch_id)
                ->where('term_to_batch.center_id', 1 )
                ->orderBy('term.order', 'asc')
                ->get();

        $html = view('termToBatch.getActiveOrClose', compact('activeInactiveTerm'))->render();
        return response()->json(compact('html'));
    }

    public function activeInactive(Request $request) {

        $termInfo = Term::select('term.name')
                ->join('term_to_batch', 'term.id', '=', 'term_to_batch.term_id')
                ->where('term_to_batch.batch_id', $request->batch_id)
                ->where('term_to_batch.center_id', 1 )
                ->where('term_to_batch.term_id', $request->term_id)
                ->where('term_to_batch.id', $request->id)
                ->first();

        if ($request->status == '1') {

            //Find out if there is already any active term under this RecruitBatch
            $alreadyActiveTerm = Term::select('term.name')
                    ->join('term_to_batch', 'term.id', '=', 'term_to_batch.term_id')
                    ->where('term_to_batch.status', '1')
                    ->where('term_to_batch.batch_id', $request->batch_id)
                    ->first();

            if (!empty($alreadyActiveTerm)) {
                //if any active term found, don't proceed further
                // return Response::json(array('success' => false, 'message' => $alreadyActiveTerm->name . ' ' . __('label.IS_ALREADY_ACTIVE')), 401);
            }

            $update = TermToBatch::where('term_id', $request->term_id)
                    ->where('batch_id', $request->batch_id)
                    ->where('center_id', 1 )
                    ->where('id', $request->id)
                    ->update(['status' => $request->status, 'active' => '1']);

            $update1 = TermToBatch::where('batch_id', $request->batch_id)
                    ->where('center_id', 1 )
                    ->where('id', '!=', $request->id)
                    ->update(['active' => '0']);

            if ($update) {
                return Response::json(['success' => true, 'message' => $termInfo->name . ' ' . __('label.HAS_BEEN_ACTIVATED')], 200);
            } else {
                return Response::json(array('success' => false, 'message' => __('label.TERM_COULD_NOT_BE_ACTIVATED')), 401);
            }
        } else {
            // dd(date('Y m d h:i:s'));

            #region event level lock checking
            $eventAndParticularlocked = ParticularMarkingLock::where([['batch_id',$request->batch_id], ['term_id',$request->term_id]])
                                                        // ->where('status', '1')
                                                        ->union(
                                                            EventMarkingLock::where([['batch_id',$request->batch_id], ['term_id',$request->term_id]])
                                                                            // ->where('status', '1')
                                                                            ->selectRaw('event_id , NULL as particular_id')
                                                        )
                                                        ->get(['event_id', 'particular_id'])
                                                        ->keyBy(function($value, $index){
                                                            return isset($value->particular_id) ? "{$value->event_id}_{$value->particular_id}" : $value->event_id;
                                                        });

            $termToDetailEvent = Term::join('term_to_event', function($join) use($request){
                                            $join->on('term_to_event.term_id', 'term.id')
                                                ->where('batch_id', $request->batch_id)
                                                ->where('term_id', $request->term_id);
                                        })
                                        ->join('event', 'event.id', 'term_to_event.event_id')
                                        ->leftJoin('term_to_particular', function($join) use($request){
                                            $join->on('term_to_particular.term_id', 'term.id')
                                                ->on('term_to_particular.event_id', 'event.id')
                                                ->where('term_to_particular.batch_id', $request->batch_id)
                                                ->where('term_to_particular.term_id', $request->term_id);
                                        })
                                        ->leftJoin('particular', 'particular.id', 'term_to_particular.particular_id')
                                        ->get([/* 'term.id as term_id', 'term.name as term', */ 'event.id as event_id', 'event.name as event', 'particular.id as particular_id', 'particular.name as particular'])
                                        ->keyBy(function($value, $index){
                                            return isset($value->particular_id) ? "{$value->event_id}_{$value->particular_id}" : $value->event_id;
                                        });

            $openEvents = $termToDetailEvent->diffKeys($eventAndParticularlocked)->transform(function($value, $index){
                                                                                    $value->message = $value->particular ? "$value->event ($value->particular)" : "$value->event";
                                                                                    return $value;
                                                                                })
                                                                                ->pluck('message');

            if($openEvents->isNotEmpty()) return Response::json(array('success' => false, 'heading' => __('label.FOLLOWING_EVENT_NOT_FORWARDED'), 'message' => $openEvents), 400);
            #endregion event level lock checking

            #region character assessment level lock checking
            $companyLevelInstructorWithCompany = InstructorParameters::join('instructor_parameter_configuration', 'instructor_parameter_configuration.instr_parameter_id', 'instructor_parameters.id')
                                                                    ->where('instructor_parameter_configuration.type_id', '1')
                                                                    ->crossJoin('company')
                                                                    ->where('type', 1)
                                                                    ->get(['instructor_parameters.id as instructor_id',
                                                                            'instructor_parameters.name as instructor',
                                                                            'company.id as company_id',
                                                                            'company.name as company'
                                                                    ])
                                                                    ->keyBy(function($value, $index){
                                                                        return "instructor{$value->instructor_id}_company{$value->company_id}";
                                                                    });

            $companyLevelInstructorLocked = CompanyInstObservationMarkingLock::where([['batch_id', $request->batch_id], ['term_id', $request->term_id]])
                                                                    // ->where('status', '1')
                                                                    ->get()
                                                                    ->keyBy(function($value, $index){
                                                                        return "instructor{$value->coy_role_id}_company{$value->company_id}";
                                                                    });

            $openCompanyLevelMarking = $companyLevelInstructorWithCompany->diffKeys($companyLevelInstructorLocked)->transform(function($value, $index){
                                                                        $value->message = "$value->instructor ($value->company)";
                                                                        return $value;
                                                                    })
                                                                    ->pluck('message');

            // dd($companyLevelInstructorLocked->toArray(), $openCompanyLevelMarking->toArray());
            

            $platoonLevelInstructorWithPlatoon = InstructorParameters::join('instructor_parameter_configuration', 'instructor_parameter_configuration.instr_parameter_id', 'instructor_parameters.id')
                                                                    ->where('instructor_parameter_configuration.type_id', '2')
                                                                    ->crossJoin('platoon_to_batch', function($join) use($request){
                                                                        $join->where('platoon_to_batch.batch_id', $request->batch_id);
                                                                    })
                                                                    ->join('platoon', 'platoon.id', 'platoon_to_batch.platoon_id')
                                                                    ->where('type', 2)
                                                                    ->get(['instructor_parameters.id as instructor_id',
                                                                            'instructor_parameters.name as instructor',
                                                                            'platoon.id as platoon_id',
                                                                            'platoon.name as platoon'
                                                                    ])
                                                                    ->keyBy(function($value, $index){
                                                                        return "instructor{$value->instructor_id}_platoon{$value->platoon_id}";
                                                                    });

            $platoonLevelInstructorLocked = PlatoonInstObservationMarkingLock::where([['batch_id', $request->batch_id], ['term_id', $request->term_id]])
                                                                            // ->where('status', '1')
                                                                            ->get()
                                                                            ->keyBy(function($value, $index){
                                                                                return "instructor{$value->pl_role_id}_platoon{$value->platoon_id}";
                                                                            });


            $openPlatoonLevelMarking = $platoonLevelInstructorWithPlatoon->diffKeys($platoonLevelInstructorLocked)->transform(function($value, $index){
                                                                                $value->message = "$value->instructor ($value->platoon)";
                                                                                return $value;
                                                                            })
                                                                            ->pluck('message');


            $mutualAssessmentMarkingState = MutualAssessmentMarkingLock::where([['batch_id', $request->batch_id], ['term_id', $request->term_id]])
                                                                        // ->where('status', '1')
                                                                        ->first() ? collect([]) : collect(['Mutual Assessment']);

            if($openCompanyLevelMarking->isNotEmpty() || $openPlatoonLevelMarking->isNotEmpty() || $mutualAssessmentMarkingState->isNotEmpty()) return Response::json(array('success' => false, 'heading' => __('label.FOLLOWING_EVENT_NOT_FORWARDED'), 'message' => $openCompanyLevelMarking->merge($openPlatoonLevelMarking)->merge($mutualAssessmentMarkingState)), 400);
            #endregion character assessment level lock checking

            #region obsn level lock checking
            $bnComdtMarkingLock = BnComdObservationMarkingLock::where([['batch_id', $request->batch_id], ['term_id', $request->term_id]])
                                                            // ->where('status', '1')
                                                            ->firstOr(function(){
                                                                return Response::json(array('success' => false, 'heading' => __('label.FOLLOWING_EVENT_NOT_FORWARDED'), 'message' => ['Bn Comdt Marking']), 400);
                                                            });
            if($bnComdtMarkingLock::class == 'Illuminate\Http\JsonResponse') return $bnComdtMarkingLock;

            $dyComdtMarkingLock = DyComdtObservationMarkingLock::where([['batch_id', $request->batch_id], ['term_id', $request->term_id]])
                                                            // ->where('status', '1')
                                                            ->firstOr(function(){
                                                                return Response::json(array('success' => false, 'heading' => __('label.FOLLOWING_EVENT_NOT_FORWARDED'), 'message' => ['Dy Comdt Marking']), 400);
                                                            });
            if($dyComdtMarkingLock::class == 'Illuminate\Http\JsonResponse') return $dyComdtMarkingLock;

            $comdtMarkingLock = ComdtObservationMarkingLock::where([['batch_id', $request->batch_id], ['term_id', $request->term_id]])
                                                            // ->where('status', '1')
                                                            ->firstOr(function(){
                                                                return Response::json(array('success' => false, 'heading' => __('label.FOLLOWING_EVENT_NOT_FORWARDED'), 'message' => ['Comdt Marking']), 400);
                                                            });
            if($comdtMarkingLock::class == 'Illuminate\Http\JsonResponse') return $comdtMarkingLock;
            #endregion obsn level lock checking

            #region bonus penalty level lock checking
            $bonusPenaltyMarkingLock = BonusPenaltyMksLock::where([['batch_id', $request->batch_id], ['term_id', $request->term_id]])
                                                            // ->where('status', '1')
                                                            ->firstOr(function(){
                                                                return Response::json(array('success' => false, 'heading' => __('label.FOLLOWING_EVENT_NOT_FORWARDED'), 'message' => ['Bonus Penalty Marking']), 400);
                                                            });

            if($bonusPenaltyMarkingLock::class == 'Illuminate\Http\JsonResponse') return $bonusPenaltyMarkingLock;
            #endregion bonus penalty level lock checking

            TermToBatch::where('id', $request->id)->update(['status' => $request->status, 'updated_by' => $request->user()->id, 'updated_at' => date('Y-m-d H:i:s')]);
            return Response::json(['success' => true, 'message' => Term::find($request->term_id)->name . ' ' . __('label.HAS_BEEN_CLOSED')], 200);
        }
    }

    public function redioAcIn(Request $request) {

        $termInfo = Term::select('term.name')
                ->join('term_to_batch', 'term.id', '=', 'term_to_batch.term_id')
                ->where('term_to_batch.batch_id', $request->batch_id)
                ->where('term_to_batch.center_id', 1 )
                ->where('term_to_batch.term_id', $request->term_id)
                ->where('term_to_batch.id', $request->id)
                ->first();
        $update = TermToBatch::where('term_id', $request->term_id)
                ->where('batch_id', $request->batch_id)
                ->where('center_id', 1 )
                ->where('id', $request->id)
                ->update(['active' => '1']);

        $update1 = TermToBatch::where('batch_id', $request->batch_id)
                ->where('center_id', 1 )
                ->where('id', '!=', $request->id)
                ->update(['active' => '0']);

        if ($update) {
            return Response::json(['success' => true, 'message' => $termInfo->name . ' ' . __('label.HAS_BEEN_ACTIVATED')], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.TERM_COULD_NOT_BE_ACTIVATED')), 401);
        }
    }

}
