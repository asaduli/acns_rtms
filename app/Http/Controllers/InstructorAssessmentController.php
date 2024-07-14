<?php

namespace App\Http\Controllers;

use App\Models\InstructorGrade;
use App\Models\InstructorGradeMks;
use App\Models\InstructorTrait;
use App\Models\InstructorTraitMarkingLock;
use App\Models\InstructorTraitMks;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;

class InstructorAssessmentController extends Controller
{
    //

    public function saveGradeMks(Request $request)
    {

        $instr_id = $request->instr_id;
        $batchId = $request->batch_id;
        $gradeId = $request->grade_id;
        $saveOrlock = $request->save_or_lock;



        if (!empty($request)) {

            $gradeVal = InstructorGrade::where('status', 1)->where('id', $gradeId)->value('order');

            try {
                //code...
                $data = [];
                $msg = __('label.INSTRUCTOR_GRADE_HAS_BEEN_SAVED_AS_DRAFT_SUCCESSFULLY');

                $data['batch_id'] = $batchId;
                $data['instructor_id'] = $instr_id;
                $data['grade_id'] = $gradeId;
                $data['grade_value'] = $gradeVal;
                $data['assessment_status'] = $saveOrlock;
                $data['updated_at'] = date('Y-m-d H:i:s');
                $data['updated_by'] = Auth::user()->id;

                if ($saveOrlock == "2") {
                    $data['locked_at'] = date('Y-m-d H:i:s');
                    $data['locked_by'] = Auth::user()->id;
                    $msg = __('label.INSTRUCTOR_GRADE_HAS_BEEN_SAVED_AND_LOCKED_SUCCESSFULLY');
                }


                //insert or update grade mks

                if (InstructorGradeMks::upsert($data, ['batch_id', 'instructor_id'], ['updated_by', 'updated_at', 'locked_at', 'locked_by', 'assessment_status', 'grade_id', 'grade_value'])) {

                    return Response::json(['success' => true, 'message' => $msg], 200);
                } else {
                    return Response::json(array('success' => false, 'message' => __('label.INSTRUCTOR_GRADE_COULD_NOT_BE_SAVED')), 401);
                }
            } catch (\Exception $e) {
                return Response::json(array('success' => false, 'message' => __('label.SOMETHING_WENT_WRONG')), 401);
            }
        }
    }

    public function saveTraitMks(Request $request)
    {



        $saveOrlock = $request->save_or_lock;
        $traitWtArr = $request->trait_wt;
        $batchId = $request->batch_id;
        $instrId = $request->instr_id;

        if (!empty($traitWtArr)) {

            $traitList = InstructorTrait::where('status', 1)->orderBy('order', 'asc')->pluck('name', 'id')->toArray();


            if ($saveOrlock == '2') {
                $rules = $messages = [];

                foreach ($traitWtArr as $traitId => $traitMks) {

                    $rules['trait_wt.' . $traitId] = 'required';
                    $messages['trait_wt.' . $traitId . '.required'] = $traitList[$traitId] . ' ' . __("label.WT_NOT_PUT");
                }

                $validator = Validator::make($request->all(), $rules, $messages);
                if ($validator->fails()) {
                    return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
                }
            }

            try {
                $data = [];
                $i = 0;
                foreach ($traitWtArr as $traitId => $traitMks) {
                    $data[$i]['batch_id'] = $batchId;
                    $data[$i]['instructor_id'] = $instrId;
                    $data[$i]['trait_id'] = $traitId;
                    $data[$i]['mks'] = $traitMks;
                    $data[$i]['updated_at'] = date('Y-m-d H:i:s');
                    $data[$i]['updated_by'] = Auth::user()->id;
                    $i++;
                }

                if (!empty($data)) {


                    InstructorTraitMks::upsert($data, ['batch_id', 'instructor_id', 'trait_id'], ['updated_by', 'updated_at', 'mks']);

                    if ($saveOrlock == '2') {
                        $traitData = new InstructorTraitMarkingLock;
                        $traitData->batch_id = $batchId;
                        $traitData->instructor_id = $instrId;
                        $traitData->status = '1';
                        $traitData->locked_at = date('Y-m-d H:i:s');
                        $traitData->locked_by = Auth::user()->id;
                        $traitData->save();

                        return Response::json(['success' => true, 'message' =>  __('label.INSTRUCTOR_TRAIT_MARKS_HAVE_BEEN_SAVED_ADN_LOCKED')], 200);
                    } else if ($saveOrlock == '1') {
                        return Response::json(['success' => true, 'message' =>  __('label.INSTRUCTOR_TRAIT_MARKS_HAVE_BEEN_SAVED_AS_DRAFT')], 200);
                    }
                } else {
                    return Response::json(array('success' => false, 'message' => __('label.INSTRUCTOR_TRAIT_MARKS_COULD_NOT_BE_SAVED')), 401);
                }
            } catch (\Exception $e) {
                //throw $e;
                return Response::json(array('success' => false, 'message' => __('label.SOMETHING_WENT_WRONG')), 401);
            }
        }
    }
}
