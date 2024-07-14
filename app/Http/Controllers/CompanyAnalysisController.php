<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\RecruitBatch;
use App\Models\RecruitToPlatoon;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CompanyAnalysisController extends Controller
{
    //

    public function index(Request $request) {
        $centerList  = $companyArr = $companyList= $finalCompanyArr= [];

//get center List before and after generate trendAnalysis

        $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
                ->where('term_to_batch.batch_id', $request->batch_id)
                ->where('term_to_batch.center_id',1)
                ->pluck('term.name', 'term.id')->toArray();

        $termList = array('0' => __('label.SELECT_TERM_OPT')) + $termList;


//strin to array
        $subjectIdArr = Helper::stringToArray($request->subject_id);
        $eventIdArr = Helper::stringToArray($request->event_id);
        $companyIdArr = Helper::stringToArray($request->company_id);


      
//SUBJECT LIST
        $subjectList = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
                        ->where('event_wt_distr.batch_id', $request->batch_id)
                        ->orderBy('subject.order', 'asc')
                        ->pluck('subject.name', 'subject.id')->toArray();

        //get event List before and after generate trendAnalysis
        $eventList = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                ->where('event_wt_distr.batch_id', $request->batch_id);
        if (!empty($request->subject_id)) {
            $eventList = $eventList->whereIn('event_wt_distr.subject_id', $subjectIdArr);
        }
        $eventList = $eventList->orderBy('event.order', 'asc')
                        ->pluck('event.name', 'event.id')->toArray();



        

//get platoon List before and after generate trendAnalysis
        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)->where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
      
        if ($request->generate == 'true') {

                $companyList = Company::where('status',1)->pluck('name','id')->toArray();
                 

                    //for show on var chart
                    $companyArr = Company::where('status', 1)
                    ->when($companyIdArr,function($query,$companyIdArr){
                       $query->whereIn('company.id',$companyIdArr);
                      })
                    ->pluck('company.name', 'company.id')->toArray();        

              


//Mark show (%) way platoon wise total event
            $markingArr = Marking::join('recruit_to_platoon', function($join) use($request){
                            $join->on('recruit_to_platoon.recruit_id', 'marking.recruit_id')
                                ->where('recruit_to_platoon.batch_id', $request->batch_id)
                                ->where('recruit_to_platoon.term_id', $request->term_id);
                        })
                        ->join('company_to_platoon','recruit_to_platoon.platoon_id','company_to_platoon.platoon_id')
                        ->where('marking.term_id', $request->term_id)
                        ->where('marking.batch_id', $request->batch_id);

            if (empty($request->event_id)) {
                $markingArr = $markingArr->whereIn('marking.subject_id', $subjectIdArr);
            }
            if (!empty($request->event_id)) {
                $markingArr = $markingArr->whereIn('marking.event_id', $eventIdArr);
            }

            // dd($markingArr->get()->all());

            $markingArr = $markingArr->groupBy('marking.recruit_id', 'marking.event_id')
                            ->select(DB::raw('sum(marking.weight) as total_weight')
                                    , 'event_id', 'marking.recruit_id', 'company_to_platoon.company_id')->get();

                                    // dd($markingArr);


            $finalMarkingArr= [];
            if (!$markingArr->isEmpty()) {
                foreach ($markingArr as $item) {

                    $finalMarkingArr[$item->company_id][$item->recruit_id] = $item->total_weight;
                    asort($finalMarkingArr[$item->company_id]);
                    $finalCompanyArr[$item->company_id]['max'] = max($finalMarkingArr[$item->company_id]);
                    if (count($finalMarkingArr[$item->company_id]) != 0) {
                        $finalCompanyArr[$item->company_id]['average'] = array_sum($finalMarkingArr[$item->company_id]) / count($finalMarkingArr[$item->company_id]);
                    } else {
                        $finalCompanyArr[$item->company_id]['average'] = 0;
                    }

                    $finalCompanyArr[$item->company_id]['min'] = min($finalMarkingArr[$item->company_id]);
                }
            }
 


            // dd($finalPlatoonArr, $markingArr, $finalMarkingArr);

        } //if debug true



        return view('trendAnalysis.companyAnalysis.index')->with(compact('request', 'trainingYearList', 'batchList', 'eventList'
                                , 'centerList', 'termList', 'finalCompanyArr', 'companyArr','companyList','companyIdArr', 'subjectList'
                                , 'subjectIdArr', 'eventIdArr'));
    }

    public function getBatch(Request $request) {
        $html = '';
        $batchList = RecruitBatch::where('training_year_id', $request->training_year_id)
                        ->where('status', '!=', '0')->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();

        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $html = view('trendAnalysis.companyAnalysis.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getTermSubject(Request $request) {
        $showTerm = $center = $subject = '';

         //get center list
  
       //get batch wise module and subject
        $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
                ->where('term_to_batch.batch_id', $request->batch_id)
                ->where('term_to_batch.center_id',1)
                ->pluck('term.name', 'term.id')->toArray();

        if (!empty($termList)) {
            $termList = array('0' => __('label.SELECT_TERM_OPT')) + $termList;
            $showTerm = view('trendAnalysis.companyAnalysis.showTerm', compact('termList'))->render();
        }

       //SUBJECT LIST
        $subjectList = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
                        ->where('event_wt_distr.batch_id', $request->batch_id)
                        ->orderBy('subject.order', 'asc')
                        ->pluck('subject.name', 'subject.id')->toArray();

        $subject = view('trendAnalysis.companyAnalysis.showSubject', compact('subjectList'))->render();

        return response()->json(['showTerm' => $showTerm, 'center' => $center, 'subject' => $subject]);
    }

    public function getEvent(Request $request) {

        $event = '';
        $eventList = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                ->where('event_wt_distr.batch_id', $request->batch_id);
        if (!empty($request->subject_id)) {
            $eventList = $eventList->whereIn('event_wt_distr.subject_id', $request->subject_id);
        }
        $eventList = $eventList->orderBy('event.order', 'asc')
                        ->pluck('event.name', 'event.id')->toArray();

        $event = view('trendAnalysis.companyAnalysis.showEvent', compact('eventList'))->render();

        return response()->json(['event' => $event]);
    }
    public function getCompany(Request $request)
    {

        $companyList =Company::where('status',1)->pluck('name','id')->toArray();


        $company = view('trendAnalysis.companyAnalysis.showCompany', compact('companyList'))->render();

        return response()->json(['company' => $company]);
    }      


    public function filter(Request $request) {
        $messages = [];
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
            'term_id' => 'required|not_in:0',
            'subject_id' => 'required|not_in:0',
        ];
        
        //array to string
        $subjectId = Helper::arrayToString($request->subject_id);
        $eventId = Helper::arrayToString($request->event_id);
        $companyId = Helper::arrayToString($request->company_id);


        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('companyAnalysis?training_year_id='
                                    . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id
                                    . '&term_id=' . $request->term_id . '&subject_id=' . $subjectId . '&event_id=' . $eventId . '&company_id='. $companyId )
                            ->withInput()
                            ->withErrors($validator);
        }

        return redirect('companyAnalysis?generate=true&training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id
                . '&term_id=' . $request->term_id . '&subject_id=' . $subjectId . '&event_id=' . $eventId . '&company_id='. $companyId);
    }
}
