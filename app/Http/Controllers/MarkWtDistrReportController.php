<?php

namespace App\Http\Controllers;

use App\Models\CenterToBatch;
use App\Models\EventWtDistr;
use App\Models\ParticularWtDistr;
use App\Models\Batch;
use App\Models\TrainingYear;
use App\Models\ObservationWtDistr;
use App\Models\Subject;
use Auth;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExcelExport;
use App\Models\CharacterAssessment;
use App\Models\CharacterAssmtWtDistr;
use App\Models\InstructorParameters;
use App\Models\InstructorWtDistr;
use App\Models\Observer;
use Validator;
use DB;

class MarkWtDistrReportController extends Controller
{

    public function index(Request $request)
    {


        //get training year list
        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();


        //get active training year info
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();

        //get batchList 
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::when($request->training_year_id,function($query)use($request){
                                                                    $query->where('training_year_id', $request->training_year_id);
                                                                })
                                                                ->when( $activeTrainingYearInfo,function($query) use($activeTrainingYearInfo){
                                                                            $query->where('training_year_id', $activeTrainingYearInfo->id);
                                                                })
                                                                ->where('status', '!=', '0')
                                                                ->orderBy('id', 'desc')
                                                                ->pluck('name', 'id')
                                                                ->toArray();
        // get activeBatchInfo 
        $activeBatch = Batch::when($activeTrainingYearInfo,function($query) use($activeTrainingYearInfo){
                                    $query->where('training_year_id',$activeTrainingYearInfo->id);
                                    })
                                    ->where('status', '1')
                                    ->first();

            $combinedData=collect();


        // generate true  start  //

        if ($request->generate == 'true') {

            $markWtList = $targetArr = $totalParMksWtArr = [];



            $subjectList = Subject::where('status','1')->pluck('name','id')->toArray();

            $eventList = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                                    ->where('event_wt_distr.batch_id', $request->batch_id)
                                    ->where('event.status', '1')
                                    ->pluck('event.name', 'event_wt_distr.event_id')->toArray();

             $characterAssessmentParameterList = CharacterAssessment::where('status',1)->pluck('name','id')->toArray();
             
             $observerList = Observer::where('status','1')->pluck('name','id')->toArray();


            $eventWTDistrData = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                                                ->where('event_wt_distr.batch_id', $request->batch_id)
                                                ->where('event_wt_distr.particular', '0')
                                                ->where('event.status', '1')
                                                ->select(
                                                    'event_wt_distr.module_id',
                                                    'event_wt_distr.subject_id',
                                                    'event_wt_distr.event_id',
                                                    'event_wt_distr.mark',
                                                    'event_wt_distr.weight',
                                                    'event.name',
                                                )->get();


            $parWTDistrData = ParticularWtDistr::join('particular', 'particular.id', '=', 'particular_wt_distr.particular_id')
                                                ->where('particular_wt_distr.batch_id', $request->batch_id)
                                                ->where('particular.status', '1')
                                                ->select(
                                                    'particular_wt_distr.module_id',
                                                    'particular_wt_distr.subject_id',
                                                    'particular_wt_distr.event_id',
                                                    'particular_wt_distr.particular_id',
                                                    'particular_wt_distr.mark',
                                                    'particular_wt_distr.weight',
                                                    'particular.name',
                                                )->get();


            $combinedData = $eventWTDistrData->mergeRecursive($parWTDistrData)
                                                                ->groupBy(['subject_id', 'event_id', 'particular_id'])
                                                                ->transform(function ($item, $key) {
                                                                    $item = collect($item)->transform(function ($item, $key) {
                                                                        $item = $item->count() == 1 ? $item->collapse()->first()->only(['mark', 'weight', 'name']) : $item->map(function ($item, $index) {
                                                                            return [
                                                                                "mark" => $item->first()->mark,
                                                                                "weight" => $item->first()->weight,
                                                                                "name" => $item->first()->name,
                                                                            ];
                                                                        });
                                                                        return $item;
                                                                    });
                                                                    return $item;
                                                                });                                              
           
                
         $subjectTotalMarkArray =      $combinedData->map(function($item){
                                                                return $item->sum(function($item){
                                                                    if(!is_array($item)){
                                                                        return $item->sum('mark');
                                                                    }else{
                                                                        return $item['mark'];
                                                                    }
                                                                });
                                                            });

           $subjectTotalWtArray =     $combinedData->map(function($item){
                                                            return $item->sum(function($item){
                                                                if(!is_array($item)){
                                                                    return $item->sum('weight');
                                                                }else{
                                                                    return $item['weight'];
                                                                }
                                                            });
                                                        });                                         

            $subjectRowSpanCount = $combinedData->map(function ($item) {
                                                                    return $item->map(function ($events) {
                                                                        $count = 0;
                                                                        if (is_array($events)) {
                                                                            $count++;
                                                                        } else {
                                                                            $count += $events->count();
                                                                        }
                                                                        return $count;
                                                                    })->sum();
                                                                });

            $eventRowSpanCount = $combinedData->mapWithKeys(fn($value) => $value)->map(function ($events) {
                                                                    $count = 0;
                                                                    if (is_array($events)) {
                                                                        $count++;
                                                                    } else {
                                                                        $count += $events->count();
                                                                    }
                                                                    return $count;
                                                                });

            $characterAssessmentWtDistrData = CharacterAssmtWtDistr::where('batch_id',$request->batch_id)
                                                                ->select('character_assessment_id','mark','weight')
                                                                ->get()->keyBy('character_assessment_id')->map(fn($item)=>$item->only('mark','weight'));
                                        
            
            $observationWtDistrData = ObservationWtDistr::where('batch_id',$request->batch_id)
                                                                ->select('observer_id','mark','weight')
                                                                ->get()
                                                                ->keyBy('observer_id')->map(fn($item)=>$item->only('mark','weight'));    
                                                                                                                
               
                                                                
            // dd($observationWtDistrData);
            // generate true  end
            if ($request->view == 'print') {
                return view('report.markWtDistr.print.index')->with(compact(
                    'trainingYearList',
                    'batchList',
                    'eventList',
                    'subjectList',
                    'characterAssessmentParameterList',
                    'observerList',
                    'combinedData',
                    'subjectTotalMarkArray',
                    'subjectTotalWtArray',
                    'subjectRowSpanCount',
                    'eventRowSpanCount',
                    'characterAssessmentWtDistrData',
                    'observationWtDistrData'
                
                ));
            } elseif ($request->view == 'pdf') {

                // $pdf = Pdf::loadView('report.markWtDistr.print.index', compact(
                //     'request',
                //     'trainingYearList',
                //     'trainingYearInfo',
                //     'batchList',
                //     'centerList',
                //     'targetArr',
                //     'markWtList',
                //     'eventList',
                //     'totalParMksWtArr',
                //     'subMksWtArr',
                //     'subMksWtArr',
                //     'subjectList',
                //     'totalRowsapnCount',
                //     'tradeEvMksTotal',
                //     'totalBnComdWt',
                //     'totalDyComdtWt',
                //     'totalComdtWt',
                //     'totalMutualAssessmentWt',
                //     'instructorNameAndWt'
                // ))
                //     ->setPaper('a2', 'landascape')
                //     //                    ->setPaper('a2', 'landascape')
                //     ->setOption(['defaultFont' => 'sans-serif']);
                // return $pdf->download('mark_wt_distr_report.pdf');

                $mpdf = new \Mpdf\Mpdf([
                    'default_font' => 'nikosh',
                    'mode' => 'utf-8',
                ]);
                $html = view('report.markWtDistr.print.index',  compact(
                    'trainingYearList',
                    'batchList',
                    'eventList',
                    'subjectList',
                    'characterAssessmentParameterList',
                    'observerList',
                    'combinedData',
                    'subjectTotalMarkArray',
                    'subjectTotalWtArray',
                    'subjectRowSpanCount',
                    'eventRowSpanCount',
                    'characterAssessmentWtDistrData',
                    'observationWtDistrData'
                
                    
                ))->render();

                $mpdf->defaultfooterfontsize = 7;
                $mpdf->defaultfooterfontstyle = 'R';
                $mpdf->defaultfooterline = 0;
                $mpdf->setFooter('Page {PAGENO} of {nbpg}');
                $mpdf->AddPage();
                $mpdf->WriteHTML($html);
                $mpdf->OutputHttpDownload('mark_wt_distr_report.pdf');
            } elseif ($request->view == 'excel') {

                $viewFile = 'report.markWtDistr.print.index';
                $downLoadFileName = 'mark_wt_distr_report.xlsx';
                $data['trainingYearList'] = $trainingYearList;
                $data['batchList'] = $batchList;
                $data['eventList'] = $eventList;
                $data['subjectList'] = $subjectList;
                $data['characterAssessmentParameterList'] = $characterAssessmentParameterList;
                $data['observerList'] = $observerList;
                $data['combinedData'] = $combinedData;
                $data['subjectTotalMarkArray'] = $subjectTotalMarkArray;
                $data['subjectTotalWtArray'] = $subjectTotalWtArray;
                $data['subjectRowSpanCount'] = $subjectRowSpanCount;
                $data['eventRowSpanCount'] = $eventRowSpanCount;
                $data['characterAssessmentWtDistrData'] = $characterAssessmentWtDistrData;
                $data['observationWtDistrData'] = $observationWtDistrData;
                return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);
            } else {
                return view('report.markWtDistr.index')->with(compact(
                    'trainingYearList',
                    'batchList',
                    'eventList',
                    'subjectList',
                    'characterAssessmentParameterList',
                    'observerList',
                    'combinedData',
                    'subjectTotalMarkArray',
                    'subjectTotalWtArray',
                    'subjectRowSpanCount',
                    'eventRowSpanCount',
                    'characterAssessmentWtDistrData',
                    'observationWtDistrData'

                ));
            }
        }

        return view('report.markWtDistr.index')->with(compact('trainingYearList', 'activeTrainingYearInfo', 'batchList', 'activeBatch', 'request','combinedData'));
    }

    public function getBatch(Request $request)
    {
        $html = '';
        $batchList = Batch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();

        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $html = view('report.markWtDistr.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function filter(Request $request)
    {
        $messages = [];
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
        ];
        // if (in_array(Auth::user()->group_id, ['1', '2'])) {
        //     $rules['center_id'] = 'required|not_in:0';
        // }

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('markWtDistr?training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id)
                ->withInput()
                ->withErrors($validator);
        }

        return redirect('markWtDistr?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id);
    }
}
