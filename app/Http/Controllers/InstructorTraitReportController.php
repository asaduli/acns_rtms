<?php

namespace App\Http\Controllers;

use App\Models\InstructorTrait;
use App\Models\InstructorTraitMks;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;

class InstructorTraitReportController extends Controller
{
    public function index(Request $request) {
        $trainingYearList = TrainingYear::where('status', '1')->pluck('name','id')->prepend(__('label.SELECT_TRAINING_YEAR_OPT'),'0');

        $batchList = $request->whenHas('training_year_id', function($input){
            return ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $input)
                                                        ->whereNot('status', '0')->orderBy('id', 'desc')
                                                        ->pluck('name', 'id')->toArray();
        }, fn() => ['0' => __('label.SELECT_BATCH_OPT')]);

        $traitList = InstructorTrait::orderBy('order')->pluck('name','id')->prepend(__('label.SELECT_TRAIT'), '0');


        if($request->generate){
            $instructorTraitMarks = InstructorTraitMks::when($request->trait_id, function($query, $value){
                                    $query->where('trait_id', $value);
                                })
                                ->join('instructor_trait', 'instructor_trait.id', 'instructor_trait_mks.trait_id')
                                ->join('instructors', 'instructors.id', 'instructor_trait_mks.instructor_id')
                                ->join('rank', 'rank.id', 'instructors.rank_id')
                                ->when($request->trait_id, function($query, $value){
                                    $query->where('instructor_trait_mks.trait_id', $value);
                                })
                                ->selectRaw("instructors.id as instructor_id, CONCAT_WS(' ', rank.code, instructors.first_name, instructors.last_name) as instructor
                                            , mks")
                                ->orderBy('instructor_trait.order')
                                ->get()
                                ->mapToGroups(function($item, $index){
                                    return [$item['instructor'] => $item['mks']];
                                })
                                ->transform(function($item, $key){
                                    return ['name' => $key, 'data' => $item];
                                })
                                ->values();

            // dd($instructorTraitMarks->toArray(), $request->all());

            $chartTitle = __('label.INSTRUCTOR_TRAIT');
            return view('trendAnalysis.instructorTraitAnalysis.index', compact('trainingYearList', 'batchList', 'traitList', 'chartTitle', 'instructorTraitMarks'));
        }

        return view('trendAnalysis.instructorTraitAnalysis.index', compact('trainingYearList', 'batchList', 'traitList'));
    }

    public function getBatch(Request $request) {
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
                                                                        ->whereNot('status', '0')->orderBy('id', 'desc')
                                                                        ->pluck('name', 'id')->toArray();

        $html = view('trendAnalysis.instructorTraitAnalysis.showBatch', compact('batchList'))->render();
        return response()->json(['html' => $html]);
    }

    public function filter(Request $request) {

        $rules =[
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
            'trait_id' => 'exclude_if:trait_id,0|exists:instructor_trait,id'
        ];
        $validator = Validator::make($request->all(), $rules);

        if($validator->fails()){
            return redirect('instructor-trait-report?' . Arr::query($request->except('_token')))
                    ->withErrors($validator);
        }

        return redirect('instructor-trait-report?generate=true&' . Arr::query($request->except('_token')));
    }
}
