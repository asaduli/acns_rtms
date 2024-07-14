<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\BonusPenaltyMks;
use App\Models\CoyAdminJcoMarking;
use App\Models\CoyComdMarking;
use App\Models\CoyTrgCoordMarking;
use App\Models\CoyTrgIncrgMarking;
use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\ModuleWtDistr;
use App\Models\MutualAssessment;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use App\Models\ObservationMarking;
use App\Models\PlBmrInstrMarking;
use App\Models\PlDrillInstrMarking;
use App\Models\PlPtInstrMarking;
use App\Models\PlTacInstrMarking;
use App\Models\PlWpnInstrMarking;
use App\Models\TermToEvent;
use Barryvdh\DomPDF\Facade\Pdf;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use PHPExcel_Style_Border;
use PHPExcel_Worksheet_Drawing;


class ReportAnalysisController extends Controller {

    public function index(Request $request) {
        // dd($request->all());

        $trainingYearSelect = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::whereNot('status', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchSelect = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
                                                                            ->whereNot('status', '0')
                                                                            ->orderBy('id', 'desc')
                                                                            ->pluck('name', 'id')
                                                                            ->toArray();

        $request->merge([
            'subject_id' => $request->subject_id ? explode(',', $request->subject_id) : null,
            'event_id' => $request->event_id ? explode(',', $request->event_id) : null,
        ]);


        $subjectList = EventWtDistr::join('subject', 'subject.id', 'event_wt_distr.subject_id')
                                    ->where('event_wt_distr.batch_id', $request->batch_id)
                                    ->orderBy('subject.order', 'asc')
                                    ->pluck('subject.name', 'subject.id')->toArray();

        $eventList = TermToEvent::join('event_wt_distr', 'event_wt_distr.event_id', 'term_to_event.event_id')
                                ->join('event', 'event.id', 'term_to_event.event_id')
                                ->where('term_to_event.batch_id', $request->batch_id)
                                ->when($request->subject_id, function($query) use($request){
                                    $query->whereIn('event_wt_distr.subject_id', $request->subject_id);
                                })
                                ->pluck('event.name', 'event.id')
                                ->toArray();


        if ($request->generate == 'true') {



            $batchIdArr = RecruitBatch::whereTrainingYearId($request->training_year_id)
                                        ->when($request->batch_id, function($query) use($request){
                                            $query->whereId($request->batch_id);
                                        })
                                        ->pluck('id')
                                        ->all();

            #region weight calculation
            $curatedWeight = EventWtDistr::whereIn('batch_id', $batchIdArr)
                                        ->selectRaw(' sum(weight) as total_weight')
                                        ->when($request->subject_id, function($query) use($request){
                                            $query->whereIn('subject_id', $request->subject_id);
                                        })
                                        ->when($request->event_id, function($query) use($request){
                                            $query->whereIn('event_id', $request->event_id);
                                        })
                                        ->when(!$request->anyFilled(['subject_id', 'event_id']), function($query) use($batchIdArr){
                                            $query->unionAll(
                                                ModuleWtDistr::whereIn('batch_id', $batchIdArr)
                                                                ->whereIn('module_id', [14,16]) //14 : character assessment, 16: observation
                                                                ->selectRaw(' sum(weight) as total_weight ')
                                            );
                                        })
                                        ->get()->sum('total_weight');
            #endregion weight calculation

            #region student mark calculation
            $allStudentsMarkingTupleFromAllTabel = Marking::whereIn('batch_id', $batchIdArr)
                                                            ->selectRaw('sum(COALESCE(weight,0)) as achived_weight, recruit_id, batch_id')
                                                            ->when($request->subject_id, function($query) use($request){
                                                                $query->whereIn('subject_id', $request->subject_id);
                                                            })
                                                            ->when($request->event_id, function($query) use($request){
                                                                $query->whereIn('event_id', $request->event_id);
                                                            })
                                                            ->groupBy('recruit_id')
                                                            #region company instructor marking union
                                                            ->when($request->isNotFilled(['subject_id', 'event_id']), function($query) use($batchIdArr){
                                                                $query->unionAll(
                                                                            CoyAdminJcoMarking::whereIn('batch_id', $batchIdArr)
                                                                                            ->selectRaw('sum(COALESCE(weight,0)) as achived_weight, recruit_id, batch_id')
                                                                                            ->groupBy('recruit_id')
                                                                        )
                                                                        ->unionAll(
                                                                            CoyComdMarking::whereIn('batch_id', $batchIdArr)
                                                                                            ->selectRaw('sum(COALESCE(weight,0)) as achived_weight, recruit_id, batch_id')
                                                                                            ->groupBy('recruit_id')
                                                                        )
                                                                        ->unionAll(
                                                                            CoyTrgCoordMarking::whereIn('batch_id', $batchIdArr)
                                                                                            ->selectRaw('sum(COALESCE(weight,0)) as achived_weight, recruit_id, batch_id')
                                                                                            ->groupBy('recruit_id')
                                                                        )
                                                                        ->unionAll(
                                                                            CoyTrgIncrgMarking::whereIn('batch_id', $batchIdArr)
                                                                                            ->selectRaw('sum(COALESCE(weight,0)) as achived_weight, recruit_id, batch_id')
                                                                                            ->groupBy('recruit_id')
                                                                        );
                                                            })
                                                            #endregion company instructor marking union
                                                            #region platoon instructor marking union
                                                            ->when($request->isNotFilled(['subject_id', 'event_id']), function($query) use($batchIdArr){
                                                                $query->unionAll(
                                                                            PlBmrInstrMarking::whereIn('batch_id', $batchIdArr)
                                                                                            ->selectRaw('sum(COALESCE(weight,0)) as achived_weight, recruit_id, batch_id')
                                                                                            ->groupBy('recruit_id')
                                                                        )
                                                                        ->unionAll(
                                                                            PlDrillInstrMarking::whereIn('batch_id', $batchIdArr)
                                                                                            ->selectRaw('sum(COALESCE(weight,0)) as achived_weight, recruit_id, batch_id')
                                                                                            ->groupBy('recruit_id')
                                                                        )
                                                                        ->unionAll(
                                                                            PlPtInstrMarking::whereIn('batch_id', $batchIdArr)
                                                                                            ->selectRaw('sum(COALESCE(weight,0)) as achived_weight, recruit_id, batch_id')
                                                                                            ->groupBy('recruit_id')
                                                                        )
                                                                        ->unionAll(
                                                                            PlTacInstrMarking::whereIn('batch_id', $batchIdArr)
                                                                                            ->selectRaw('sum(COALESCE(weight,0)) as achived_weight, recruit_id, batch_id')
                                                                                            ->groupBy('recruit_id')
                                                                        )
                                                                        ->unionAll(
                                                                            PlWpnInstrMarking::whereIn('batch_id', $batchIdArr)
                                                                                            ->selectRaw('sum(COALESCE(weight,0)) as achived_weight, recruit_id, batch_id')
                                                                                            ->groupBy('recruit_id')
                                                                        );
                                                            })
                                                            #endregion platoon instructor marking union
                                                            #region mutual assessment marking union
                                                            ->when($request->isNotFilled(['subject_id', 'event_id']), function($query) use($batchIdArr){
                                                                $query->unionAll(
                                                                            MutualAssessment::whereIn('batch_id', $batchIdArr)
                                                                                                ->selectRaw(
                                                                                                    'sum(COALESCE(weight,0)) as achived_weight, recruit_id, batch_id'
                                                                                                )
                                                                                                ->groupBy('recruit_id')
                                                                        );
                                                            })
                                                            #endregion mutual assessment marking union
                                                            #region observation marking union
                                                            ->when($request->isNotFilled(['subject_id', 'event_id']), function($query) use($batchIdArr){
                                                                $query->unionAll(
                                                                            ObservationMarking::whereIn('batch_id', $batchIdArr)
                                                                                                ->selectRaw(
                                                                                                    'sum( COALESCE( bn_comd_weight, 0 ) + COALESCE( dy_comdt_weight, 0 )
                                                                                                        + COALESCE( comdt_weight, 0 ) ) as achived_weight, recruit_id, batch_id'
                                                                                                )
                                                                                                ->groupBy('recruit_id')
                                                                        );
                                                            })
                                                            #endregion observation marking union
                                                            #region bonus penalty marking union
                                                            ->when($request->isNotFilled(['subject_id', 'event_id']), function($query) use($batchIdArr){
                                                                $query->unionAll(
                                                                            BonusPenaltyMks::whereIn('batch_id', $batchIdArr)
                                                                                                ->selectRaw(
                                                                                                    'sum( COALESCE(additional_weight,0) ) as achived_weight, recruit_id, batch_id'
                                                                                                )
                                                                                                ->groupBy('recruit_id')
                                                                        );
                                                            });
                                                            #endregion bonus penalty marking union


            $perStudentsTotalMarking = DB::query()
                                        ->fromSub($allStudentsMarkingTupleFromAllTabel, 'subquery')
                                        ->join('recruit', 'recruit.id', 'subquery.recruit_id')
                                        ->join('recruit_batch', 'recruit_batch.id', 'recruit.batch_id')
                                        ->join('arms_service', 'arms_service.id', 'recruit.arms_svc_id')
                                        ->selectRaw('subquery.batch_id as batch_id, recruit_batch.name as batch, subquery.recruit_id,
                                                    recruit.full_name,recruit.army_no, recruit.photo, round(sum(achived_weight), 2) as total_achived_weight, round(sum(achived_weight) / ? * 100, 2) as percentage,
                                                    recruit.recruit_no, arms_service.code as arms_svc', [$curatedWeight])
                                        ->groupBy('recruit_id')
                                        ->when($request->check_id == '1', function($query) use($request){
                                            $query->having('percentage', '>', $request->wt_above);
                                        })
                                        ->when($request->check_id == '2', function($query) use($request){
                                            $query->havingBetween('percentage', [$request->wt_from, $request->wt_to]);
                                        })
                                        ->when($request->check_id == '3', function($query) use($request){
                                            $query->having('percentage', '<', $request->wt_below);
                                        })
                                        ->orderBy('recruit_no')
                                        ->get();
            #endregion student mark calculation

            if ($request->view == 'print') {
                return view('trendAnalysis.reportAnalysis.print.index', compact('trainingYearSelect', 'batchSelect', 'curatedWeight', 'perStudentsTotalMarking'));
            } elseif ($request->view == 'pdf') {
                return Pdf::loadView('trendAnalysis.reportAnalysis.print.index', compact('trainingYearSelect', 'batchSelect', 'subjectList', 'eventList', 'curatedWeight', 'perStudentsTotalMarking'))
                        ->setPaper('a4', 'landscape')
                        // ->setOption(['defaultFont' => 'Nirmala UI'])
                        ->download('mks_analysis.pdf');

            } elseif ($request->view == 'excel') {

                $viewFile='trendAnalysis.reportAnalysis.print.index';
                $downloadFileName='mks_analysis.xlsx';

                $data['trainingYearSelect']=$trainingYearSelect;
                $data['batchSelect']=$batchSelect;
                $data['curatedWeight']=$curatedWeight;
                $data['perStudentsTotalMarking']=$perStudentsTotalMarking;

                return Excel::download(new ExcelExport($viewFile,$data),$downloadFileName);

            } else {
                return view('trendAnalysis.reportAnalysis.index', compact('trainingYearSelect', 'batchSelect', 'subjectList', 'eventList', 'curatedWeight', 'perStudentsTotalMarking'));
            }

        }

        return view('trendAnalysis.reportAnalysis.index', compact('trainingYearSelect', 'batchSelect', 'subjectList', 'eventList'));

    }




























    public function getBatch(Request $request) {
        $batchList = RecruitBatch::where('training_year_id', $request->training_year_id)
                        ->where('status', '!=', '0')->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();

        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $html = view('trendAnalysis.reportAnalysis.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getSubject(Request $request) {

        $subjectList = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
                                    ->where('event_wt_distr.batch_id', $request->batch_id)
                                    ->orderBy('subject.order', 'asc')
                                    ->pluck('subject.name', 'subject.id')->toArray();

        $subject = view('trendAnalysis.reportAnalysis.showSubject', compact('subjectList'))->render();

        return response()->json(['subject' => $subject]);
    }

    public function getEvent(Request $request) {
        $html = '';

        $eventList = TermToEvent::join('event_wt_distr', 'event_wt_distr.event_id', '=', 'term_to_event.event_id')
                ->join('event', 'event.id', '=', 'term_to_event.event_id')
                ->where('term_to_event.batch_id', $request->batch_id);
        // if (!empty($request->center_id)) {
        //     $eventList = $eventList->where('term_to_event.center_id', $request->center_id);
        // } else if (Auth::user()->center_id) {
        //     $eventList = $eventList->where('term_to_event.center_id', Auth::user()->center_id);
        // }
        if (!empty($request->subject_id)) {
            $eventList = $eventList->whereIn('event_wt_distr.subject_id', $request->subject_id);
        }
        $eventList = $eventList->pluck('event.name', 'event.id')->toArray();

        $html = view('trendAnalysis.reportAnalysis.showEvent', compact('eventList'))->render();


        return response()->json(['html' => $html]);
    }

    public function filter(Request $request) {

        // dd($request->all());

        $rules = [
            'training_year_id' => ['required','not_in:0'],
            'wt_above' => [Rule::requiredIf($request->check_id == 1)],
            'wt_from' => [Rule::requiredIf($request->check_id == 2)],
            'wt_to' => [Rule::requiredIf($request->check_id == 2)],
            'wt_below' => [Rule::requiredIf($request->check_id == 3)],
        ];

        $request->whenFilled('event_id', function($input) use($request){
            $request->merge(['event_id' => Helper::arrayToString($input)]);
        });
        $request->whenFilled('subject_id', function($input) use($request){
            $request->merge(['subject_id' => Helper::arrayToString($input)]);
        });


        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect('reportAnalysis?' . Arr::query($request->except('_token')))->withErrors($validator);
        }

        return redirect('reportAnalysis?generate=true&' . Arr::query($request->except('_token')));
    }

    // private function downloadExcel($request, $trainingYearList, $batchArr, $centerArr, $recruitArr, $recruitPercentWt, $achievedWtArr, $grandTotalWt) {
    //     return Excel::create('mks_analysis', function($excel) use($request, $trainingYearList, $batchArr, $centerArr, $recruitArr, $recruitPercentWt
    //                     , $achievedWtArr, $grandTotalWt) {
    //                 $excel->sheet('mks_analysis', function($sheet) use($request, $trainingYearList, $batchArr, $centerArr, $recruitArr, $recruitPercentWt
    //                         , $achievedWtArr, $grandTotalWt) {

    //                     $cellIndex = [];
    //                     $chr = 65;
    //                     $prefix = '';
    //                     $prefixCount = 0;
    //                     for ($i = 0; $i <= 500; $i++) {

    //                         if ($chr > 90) {
    //                             $chr = 65;
    //                             $prefix = chr(65 + $prefixCount);
    //                             $prefixCount++;
    //                         }

    //                         $cellIndex[$i] = $prefix . chr($chr);
    //                         $chr++;
    //                     }

    //                     //img
    //                     $objDrawing = new PHPExcel_Worksheet_Drawing;
    //                     $hIndex = 0;
    //                     $nextIndex = 9;

    //                     $cellNo = $cellIndex[$hIndex] . '1';
    //                     $imgPath = public_path('img/logo_small_print.png');
    //                     $sheet->mergeCells($cellNo . ':' . $cellIndex[$nextIndex] . '1');
    //                     $objDrawing->setPath($imgPath); //my image path
    //                     $objDrawing->setCoordinates($cellNo);
    //                     $sheet->setSize($cellNo, 8, 50);
    //                     $objDrawing->setResizeProportional(false);
    //                     $objDrawing->setWidth(180);
    //                     $objDrawing->setHeight(40);
    //                     $objDrawing->setWorksheet($sheet);
    //                     $objDrawing->setOffsetX(50);
    //                     $objDrawing->setOffsetY(15);

    //                     //report name
    //                     $title = __('label.REPORT_ANALYSIS');
    //                     $hIndex = 0;
    //                     $nextIndex = 9;

    //                     $sheet->mergeCells($cellIndex[$hIndex] . '2:' . $cellIndex[$nextIndex] . '3');
    //                     $sheet->cell($cellIndex[$hIndex] . '2', function ($cell) use ($title) {
    //                         $cell->setValue($title)->setAlignment('center')
    //                                 ->setValignment('center');
    //                     });
    //                     //                        title end
    //                     // Item 1
    //                     $hIndex = 0;
    //                     $nextIndex = 9;

    //                     $trYear = $trainingYearList[$request->training_year_id];
    //                     $batch = !empty($batchArr[$request->batch_id]) ? $batchArr[$request->batch_id] : __('label.ALL');
    //                     $center = !empty($centerArr[$request->center_id]) ? $centerArr[$request->center_id] : __('label.ALL');
    //                     $searchWt = '';
    //                     if (isset($request->wt_above)) {
    //                         $searchWt = __('label.ABOVE') . ':' . $request->wt_above . '%';
    //                     } elseif (isset($request->wt_from) || isset($request->wt_to)) {
    //                         $fromWt = isset($request->wt_from) ? $request->wt_from . '%' : '--';
    //                         $toWt = isset($request->wt_to) ? $request->wt_to . '%' : '--';
    //                         $searchWt = __('label.FROM') . ':' . $fromWt . ' ' . __('label.BORDER_TO') . ':' . $toWt;
    //                     } elseif (isset($request->wt_below)) {
    //                         $searchWt = __('label.BELOW') . ':' . $request->wt_below . '%';
    //                     }
    //                     $searchValue = __('label.TRAINING_YEAR') . ':' . $trYear . ' ' . __('label.BATCH') . ':' . $batch . ' ' . __('label.CENTER') . ':' . $center . ' ' . $searchWt;
    //                     $sheet->mergeCells($cellIndex[$hIndex] . '4:' . $cellIndex[$nextIndex] . '4');
    //                     $sheet->cell($cellIndex[$hIndex] . '4', function ($cell) use ($searchValue) {
    //                         $cell->setValue($searchValue)->setAlignment('center')
    //                                 ->setValignment('center');
    //                     });

    //                     //Header1
    //                     $hIndex = 0;
    //                     $Header = [
    //                         0 => __('label.SL_NO'),
    //                         1 => __('label.PHOTO'),
    //                         2 => __('label.RECRUIT_NO'),
    //                         3 => __('label.NAME'),
    //                         4 => __('label.ARMS_SERVICES'),
    //                         5 => __('label.BATCH'),
    //                         6 => __('label.CENTER'),
    //                     ];

    //                     foreach ($Header as $item) {
    //                         $nextIndex = $hIndex;
    //                         $sheet->mergeCells($cellIndex[$hIndex] . '5:' . $cellIndex[$nextIndex] . '6');
    //                         $sheet->cell($cellIndex[$hIndex] . '5', function ($cell) use ($item) {
    //                             $cell->setValue($item)
    //                                     ->setAlignment('center')
    //                                     ->setValignment('center');
    //                         });
    //                         $hIndex++;
    //                     } //

    //                     $nextIndex = $hIndex + 2;
    //                     $sheet->mergeCells($cellIndex[$hIndex] . '5:' . $cellIndex[$nextIndex] . '5');
    //                     $sheet->cell($cellIndex[$hIndex] . '5', function ($cell) {
    //                         $cell->setValue(__('label.WT'))
    //                                 ->setAlignment('center')
    //                                 ->setValignment('center');
    //                     });

    //                     //Header 2
    //                     $sheet->cell($cellIndex[$hIndex] . '6', function ($cell) {
    //                         $cell->setValue(__('label.TOTAL'))
    //                                 ->setAlignment('center')
    //                                 ->setValignment('center');
    //                     });
    //                     $hIndex++;
    //                     $sheet->cell($cellIndex[$hIndex] . '6', function ($cell) {
    //                         $cell->setValue(__('label.ACHIEVED'))
    //                                 ->setAlignment('center')
    //                                 ->setValignment('center');
    //                     });
    //                     $hIndex++;
    //                     $sheet->cell($cellIndex[$hIndex] . '6', function ($cell) {
    //                         $cell->setValue(__('label.PARCENTAGE'))
    //                                 ->setAlignment('center')
    //                                 ->setValignment('center');
    //                     });


    //                     //Item 1 data
    //                     $vIndex = 7;
    //                     if (!empty($recruitArr)) {
    //                         $sl = 0;
    //                         foreach ($recruitArr as $target) {
    //                             $hIndex = 0;
    //                             $sheet->cell($cellIndex[$hIndex++] . $vIndex, ++$sl);

    //                             $objDrawing = new PHPExcel_Worksheet_Drawing;
    //                             //img
    //                             $cellNo = $cellIndex[$hIndex++] . $vIndex;
    //                             if (!empty($target['photo'])) {
    //                                 $imgPath = public_path('uploads/recruit/' . $target['photo']);
    //                             } else {
    //                                 $imgPath = public_path('img/unknown.png');
    //                             }
    //                             $objDrawing->setPath($imgPath); //my image path
    //                             $objDrawing->setCoordinates($cellNo);
    //                             $sheet->setSize($cellNo, 8, 50);
    //                             $objDrawing->setResizeProportional(false);
    //                             $objDrawing->setWidth(50);
    //                             $objDrawing->setHeight(60);
    //                             $objDrawing->setWorksheet($sheet);

    //                             $sheet->cell($cellIndex[$hIndex++] . $vIndex, $target['recruit_no']);
    //                             $sheet->cell($cellIndex[$hIndex++] . $vIndex, $target['full_name']);
    //                             $sheet->cell($cellIndex[$hIndex++] . $vIndex, $target['arms_service']);
    //                             $sheet->cell($cellIndex[$hIndex++] . $vIndex, $target['batch_name']);
    //                             $sheet->cell($cellIndex[$hIndex++] . $vIndex, $target['center_name']);
    //                             $sheet->cell($cellIndex[$hIndex++] . $vIndex, !empty($grandTotalWt[$target['batch_id']]) ? $grandTotalWt[$target['batch_id']] : '0.00');
    //                             $sheet->cell($cellIndex[$hIndex++] . $vIndex, !empty($achievedWtArr[$target['id']]) ? $achievedWtArr[$target['id']] : '0.00');
    //                             $sheet->cell($cellIndex[$hIndex++] . $vIndex, !empty($recruitPercentWt[$target['id']]) ? $recruitPercentWt[$target['id']] : '0.00');

    //                             $vIndex++;
    //                         }
    //                     }

    //                     $borderIndex = $hIndex - 1;
    //                     $hIndex = 0;
    //                     $vIndex += 1;
    //                     $nextIndex1 = 4;
    //                     $nextIndex2 = 9;

    //                     $sheet->mergeCells($cellIndex[$hIndex] . $vIndex . ':' . $cellIndex[$nextIndex1] . ++$vIndex);
    //                     $sheet->cell($cellIndex[$hIndex] . --$vIndex, function ($cell) {
    //                         $cell->setValue(__('label.REPORT_GENERATED_ON') . ' ' . Helper::printDateTime(date('Y-m-d H:i:s')) . ' by ' . '  ' . Auth::user()->rank->code . ' ' . Auth::user()->full_name)
    //                                 ->setAlignment('left')
    //                                 ->setValignment('center');
    //                     });

    //                     $nextIndex1 += 1;

    //                     $sheet->mergeCells($cellIndex[$nextIndex1] . $vIndex . ':' . $cellIndex[$nextIndex2] . ++$vIndex);
    //                     $sheet->cell($cellIndex[$nextIndex1] . --$vIndex, function ($cell) {
    //                         $cell->setValue(__('label.POWERED_BY') . ' ' . __('label.SWAPNOLOKE'))
    //                                 ->setAlignment('right')
    //                                 ->setValignment('center');
    //                     });

    //                     $styleArray = [
    //                         'borders' => [
    //                             'allborders' => [
    //                                 'style' => PHPExcel_Style_Border::BORDER_THIN,
    //                             ],
    //                         ],
    //                     ];
    //                     $sheet->getStyle('A1:' . $cellIndex[$nextIndex2] . ++$vIndex)->applyFromArray($styleArray);
    //                 });
    //             })->download('xlsx');
    // }

}
