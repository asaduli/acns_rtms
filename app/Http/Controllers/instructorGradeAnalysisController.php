<?php

namespace App\Http\Controllers;

use App\Models\InstructorGrade;
use App\Models\InstructorGradeMks;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class instructorGradeAnalysisController extends Controller
{
    //

    public function index(Request $request){

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)->where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        
        $gradeList = InstructorGrade::whereNot('status','0')->orderBy('order','desc')->pluck('name','id')->toArray();

         if ($request->generate == 'true') {



            $gradeIdArr = Helper::stringToArray($request->grade_id);

            $gradeArr = InstructorGrade::where('status', 1)
            ->when($gradeIdArr,function($query,$gradeIdArr){
               $query->whereIn('id',$gradeIdArr);
              })
            ->pluck('name', 'id')->toArray();      

           $instrGradeMksArr = InstructorGradeMks::where('batch_id',$request->batch_id)
                               ->groupBy('grade_id')
                               ->when($gradeIdArr,function($query,$gradeIdArr){
                               
                                $query->whereIn('grade_id',$gradeIdArr);

                               })->select(DB::raw('count(*) as noOfInstr,grade_id'))->get()->keyBy('grade_id');




        return view('trendAnalysis.instructorGradeAnalysis.index',compact('trainingYearList','batchList','gradeList','request','gradeIdArr','instrGradeMksArr','gradeArr'));

        }
        return view('trendAnalysis.instructorGradeAnalysis.index',compact('trainingYearList','batchList','gradeList','request'));
     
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
            $html = view('trendAnalysis.instructorGradeAnalysis.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function filter(Request $request) {
        $messages = [];
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
           
        ];

        $gradeId = Helper::arrayToString($request->grade_id);
     
        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('instructor-grade-report?training_year_id='
                                    . $request->training_year_id . '&batch_id=' . $request->batch_id . '&grade_id=' . $gradeId)
                            ->withInput()
                            ->withErrors($validator);
        }

        return redirect('instructor-grade-report?generate=true&training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id . '&grade_id=' . $gradeId);
    }

}
