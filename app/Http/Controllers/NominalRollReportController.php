<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\BatteryToSquad;
use App\Models\EventWtDistr;
use App\Models\InstructorWtDistr;
use App\Models\Marking;
use App\Models\MutualAssmtWtDistr;
use App\Models\ObservationWtDistr;
use App\Models\ParticularWtDistr;
use App\Models\SquadToBatch;
use App\Models\Recruit;
use App\Models\Batch;
use App\Models\CharacterAssessmentMarking;
use App\Models\ObservationMarking;
use App\Models\RecruitToSquad;
use App\Models\RecruitToTrade;
use App\Models\RecruitToUnit;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use Barryvdh\DomPDF\Facade\Pdf;
use DB;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Validator;

class NominalRollReportController extends Controller
{

    public function index(Request $request)
    {
        $termId = $request->term_id ?? null;
        $instructorTotalWt = 0;

        $targetArr=collect();

        //get training year list
        $trainingYearList =  TrainingYear::where('status', '!=', '0')
                                        ->orderBy('id', 'desc')
                                        ->pluck('name', 'id')
                                        ->prepend(__('label.SELECT_TRAINING_YEAR_OPT'),'0')->toArray();

        //get active training year info
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();                              

        //get batchList 
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::where('training_year_id', $request->training_year_id ?? $activeTrainingYearInfo->id)
                                                                    ->where('status', '!=', '0')
                                                                    ->orderBy('id', 'desc')
                                                                    ->pluck('name', 'id')->toArray();

        // get activeBatchInfo 
        $activeBatch = Batch::where('training_year_id', $activeTrainingYearInfo->id)
                            ->where('status', '1')
                            ->first();

        //get empty batteryList

        $batteryList =     BatteryToSquad::when($request->batch_id,function($query,$batchId){
                                    return $query->where('battery_to_squad.batch_id',$batchId);
                               },function($query)use($activeBatch){
                                    return $query->where('battery_to_squad.batch_id',$activeBatch->id);
                               })->join('battery','battery.id','battery_to_squad.battery_id')
                                ->pluck('battery.name','battery.id')
                                ->prepend(__('label.SELECT_BATTERY_OPT'),'0')->toArray();
                                                       
        // //get empty term list
        // $termList = ['0' => __('label.SELECT_TERM_OPT')] ;

        //get empty squad list

        $squadList = ['0' => __('label.SELECT_SQUAD_OPT')];


        //get batch total weight
        $batchTotalWtList = Batch::where('training_year_id', $request->training_year_id)->pluck('total_wt', 'id')->toArray();


        if ($request->generate == 'true') {


            //get batch list
            $batchList =  Batch::where('training_year_id', $request->training_year_id)
                                                            ->where('status', '!=', '0')
                                                            ->orderBy('id', 'desc')
                                                            ->pluck('name', 'id')
                                                            ->prepend(__('label.SELECT_BATCH_OPT'),'0')->toArray();
        //    //get term List

        //     $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
        //                             ->where('term_to_batch.batch_id', $request->batch_id)->where('term_to_batch.center_id',1)
        //                             ->pluck('term.name', 'term.id')->prepend(__('label.SELECT_TERM_OPT'))->toArray();



           //get squadList
            $squadList = SquadToBatch::join('squad', 'squad.id', '=', 'squad_to_batch.squad_id')
                                        ->leftJoin('battery_to_squad', 'squad.id', '=', 'battery_to_squad.squad_id')
                                        ->where('squad_to_batch.batch_id', $request->batch_id)
                                        ->when($request->battery_id, function($query,$batteryId){
                                        return $query->where('battery_to_squad.battery_id',$batteryId);
                                        })->pluck('squad.name', 'squad.id')
                                        ->prepend(__('label.SELECT_SQUAD_OPT'),'0')->toArray();


            //get trade list
            $tradeArr = RecruitToTrade::join('trades', 'trades.id', 'recruit_to_trade.trade_id')
                                    ->where('trades.status', '1')
                                    ->pluck('trades.name', 'recruit_to_trade.recruit_id')->toArray();

            //get recruit unit

            $unitArr=RecruitToUnit::join('unit','unit.id','recruit_to_unit.unit_id')
                                        ->where('recruit_to_unit.batch_id',$request->batch_id)
                                        ->where('recruit_to_unit.center_id',1)
                                        ->pluck('unit.name','recruit_to_unit.recruit_id')->toArray();


            //battery wise recruit
            $batteryWiseSquad = BatteryToSquad::where('battery_to_squad.batch_id', $request->batch_id)
                                                    ->where('battery_to_squad.battery_id', $request->battery_id)
                                                    ->where('battery_to_squad.center_id',1)
                                                    ->pluck('battery_to_squad.squad_id')->toArray();


            // endOF Battery Wise Recruit Show


            //for empty request term

            $activeTerm = TermToBatch::where('batch_id', $request->batch_id)
                                     ->where('active', '1')
                                     ->select('term_id')->first();

            $lastCloseTerm = RecruitToSquad::join('term', 'term.id', '=', 'recruit_to_squad.term_id')
                                                ->where('term.status', '1')
                                                ->where('recruit_to_squad.batch_id', $request->batch_id)
                                                ->orderBy('term.order', 'desc')
                                                ->select('term.id as term_id')->first();

            $termIds = '';
            if (!empty($activeTerm)) {
                $termIds = $activeTerm->term_id;
            } else {
                if (!empty($lastCloseTerm)) {
                    $termIds = $lastCloseTerm->term_id;
                }
            }


            //get recruit list
                $targetArr = RecruitToSquad::join('recruit', 'recruit.id', '=', 'recruit_to_squad.recruit_id')
                                                ->leftJoin('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                                                ->leftJoin('battery_to_squad', 'battery_to_squad.squad_id', 'recruit_to_squad.squad_id')
                                                ->leftJoin('rec_edu_level', 'rec_edu_level.recruit_id', 'recruit.id')
                                                ->where('recruit_to_squad.batch_id', $request->batch_id)
                                                ->where('recruit_to_squad.term_id', $termIds)
                                                ->when($request->squad_id,function($query,$squadId){
                                                    return $query->where('recruit_to_squad.squad_id', $squadId);
                                                })->when($request->battery_id , function($query, $batteryId){
                                                    return $query->where('battery_to_squad.battery_id', $batteryId);
                                                })->select('recruit.*' , 'recruit_to_squad.squad_id', 'arms_service.code as arms_name','battery_to_squad.battery_id')
                                                ->orderBy('recruit_to_squad.squad_id', 'asc')
                                                ->orderBy('recruit.recruit_no', 'asc')
                                                ->get()->keyBy('id');                                 
                                                     
            $eventMarkingArr = Marking::where('batch_id', 1)
                                        ->groupBy('recruit_id')
                                        ->selectRaw('recruit_id,SUM(mark)as total_mark,SUM(weight)AS total_weight')
                                        ->get()
                                        ->keyBy('recruit_id');


            $CharacterObservationMarkingArr = CharacterAssessmentMarking::where('batch_id', 1)
                                                                        ->groupBy('recruit_id')
                                                                        ->selectRaw('recruit_id,SUM(mark)as total_mark,SUM(weight)AS total_weight')
                                                                        ->get()
                                                                        ->keyBy('recruit_id');

            $observationMarkingArr = ObservationMarking::where('batch_id', 1)
                                                                        ->groupBy('recruit_id')
                                                                        ->selectRaw('recruit_id,SUM(mark)as total_mark,SUM(weight)AS total_weight')
                                                                        ->get()
                                                                        ->keyBy('recruit_id');
            
                                                                                                                        

            foreach($targetArr AS $recruits){

                $targetArr[$recruits->id]['total_weight'] = (isset($eventMarkingArr[$recruits->id])? $eventMarkingArr[$recruits->id]['total_weight']: 0 )+
                                                        (isset($CharacterObservationMarkingArr[$recruits->id])? $CharacterObservationMarkingArr[$recruits->id]['total_weight']:0) +
                                                        (isset($observationMarkingArr[$recruits->id])?$observationMarkingArr[$recruits->id]['total_weight']:0) ;
            }

            // Here: Calculate overall positions based on 'total_weight'

    
            $positionArr =$targetArr->sortBy([fn($a,$b)=>$b['total_weight']<=>$a['total_weight']]);

            $currentPosition = 1; // Start from position 1
            $previousWeight = null; // To keep track of the previous total_weight
            $positionCounter = 1; // Counter to track the unique positions

            foreach ($positionArr as $recruitId => $data) {
                if ($previousWeight !== null && $data['total_weight'] == $previousWeight) {
                    // If the current total_weight is the same as the previous, assign the same position
                    $data['position'] = $currentPosition;
                } else {
                    // If different, assign a new position and update the current position
                    $data['position'] = $positionCounter;
                    $currentPosition = $positionCounter;
                }
                $targetArr[$recruitId]['position'] = $currentPosition; //assign position to main array
                $previousWeight = $data['total_weight'];
                $positionCounter++; // Increment the position counter for the next unique entry
            }

            // Here: Calculate battery and squad positions based on 'total_weight' within each battery and squad group

            // Group recruits by 'battery_id' and 'squad_id'
            $batteryGroups = $squadGroups = [];
            foreach ($targetArr as $recruitId => $data) {
                $batteryGroups[$data['battery_id']][$recruitId] = $data;
                $squadGroups[$data['squad_id']][$recruitId] = $data;
            }

            // Calculate positions within each 'battery_id'
            foreach ($batteryGroups as $batteryId => $group) {
                uasort($group, function ($a, $b) {
                    return $b['total_weight'] <=> $a['total_weight'];
                });

                $currentPosition = 1; // Start from position 1 for each battery
                $previousWeight = null; // To keep track of the previous total_weight within the battery
                $positionCounter = 1; // Counter to track the unique positions within the battery

                foreach ($group as $recruitId => $data) {
                    if ($previousWeight !== null && $data['total_weight'] == $previousWeight) {
                        // If the current total_weight is the same as the previous, assign the same position
                        $data['battery_position'] = $currentPosition;
                    } else {
                        // If different, assign a new position and update the current position
                        $data['battery_position'] = $positionCounter;
                        $currentPosition = $positionCounter;
                    }
                    $batteryGroups[$batteryId][$recruitId]['battery_position'] = $currentPosition; //assign battery position to batteryGroups array
                    $previousWeight = $data['total_weight'];
                    $positionCounter++; // Increment the position counter for the next unique entry
                }
            }

            // Here: Update the original array with battery positions
            foreach ($batteryGroups as $batteryId => $group) {
                foreach ($group as $recruitId => $data) {
                    $targetArr[$recruitId]['battery_position'] = $data['battery_position'];
                }
            }

            // Calculate positions within each 'squad_id'
            foreach ($squadGroups as $squadId => $group) {
                uasort($group, function ($a, $b) {
                    return $b['total_weight'] <=> $a['total_weight'];
                });

                $currentPosition = 1; // Start from position 1 for each squad
                $previousWeight = null; // To keep track of the previous total_weight within the squad
                $positionCounter = 1; // Counter to track the unique positions within the squad

                foreach ($group as $recruitId => $data) {
                    if ($previousWeight !== null && $data['total_weight'] == $previousWeight) {
                        // If the current total_weight is the same as the previous, assign the same position
                        $data['squad_position'] = $currentPosition;
                    } else {
                        // If different, assign a new position and update the current position
                        $data['squad_position'] = $positionCounter;
                        $currentPosition = $positionCounter;
                    }
                    $squadGroups[$squadId][$recruitId]['squad_position'] = $currentPosition; // Assign squad position to squadGroups array
                    $previousWeight = $data['total_weight'];
                    $positionCounter++; // Increment the position counter for the next unique entry
                }
            }

            // Here: Update the original array with squad positions
            foreach ($squadGroups as $squadId => $group) {
                foreach ($group as $recruitId => $data) {
                    $targetArr[$recruitId]['squad_position'] = $data['squad_position'];
                }
            }

                                                   
        if ($request->view == 'print') {
            return view('report.nominalRoll.print.index')->with(compact( 'trainingYearList', 'batchList' , 'squadList', 'targetArr', 'tradeArr','unitArr'
                , 'batteryList', 'batchTotalWtList'));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.nominalRoll.print.index', compact('request', 'trainingYearList', 'batchList'
            //     , 'centerList', 'termList', 'squadList', 'targetArr', 'finalArr', 'tradeArr', 'recruitTradeArr'
            //     , 'batteryList', 'batchTotalWtList', 'achievedWt', 'totalObsnWeight', 'totalMutualAssessmentWt'
            //     , 'totalAllInstrAssessmentWt', 'headerMksWtTotalArr', 'instructorTotalWt', 'mutualAssessmentInfo', 'bnComdObservationInfo'
            //     , 'dyComdtObservationInfo', 'comdtObservationInfo'))
            //     ->setPaper('a4', 'landscape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('nominal_roll.pdf');

            $mpdf = new \Mpdf\Mpdf([

                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('report.nominalRoll.print.index',  compact('trainingYearList', 'batchList' , 'squadList', 'targetArr', 'tradeArr','unitArr'
                , 'batteryList', 'batchTotalWtList'))->render();

            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();

            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('Nominal_roll.pdf');


        } elseif ($request->view == 'excel') {

            $viewFile = 'report.nominalRoll.print.index';
            $downLoadFileName = 'Nominal_roll_List.xlsx';
            $data['trainingYearList'] = $trainingYearList;
            $data['batchList'] = $batchList;
            $data['squadList'] = $squadList;
            $data['targetArr'] = $targetArr;
            $data['tradeArr'] = $tradeArr;
            $data['unitArr'] = $unitArr;
            $data['batteryList'] = $batteryList;
            $data['batchTotalWtList'] = $batchTotalWtList;
            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);

        } else {
            return view('report.nominalRoll.index')->with(compact('trainingYearList', 'batchList' , 'squadList', 'targetArr', 'tradeArr','unitArr'
                , 'batteryList', 'batchTotalWtList'));
        }

     }else{
        return view('report.nominalRoll.index')->with(compact('trainingYearList','activeTrainingYearInfo','batchList','activeBatch','batteryList','squadList','targetArr'));
     }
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
            $html = view('report.nominalRoll.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getTerm(Request $request)
    {
        $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $request->batch_id);
        if (!empty($request->center_id)) {
            $termList = $termList->where('term_to_batch.center_id', $request->center_id);
        } else {
            $termList = $termList->where('term_to_batch.center_id', 1);
        }

        $termList = $termList->pluck('term.name', 'term.id')->toArray();
        $termList = ['0' => __('label.SELECT_TERM_OPT')] + $termList;

        $html = view('report.nominalRoll.getTerm', compact('termList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getSquad(Request $request)
    {
        $squadList = SquadToBatch::join('squad', 'squad.id', '=', 'squad_to_batch.squad_id')
                                    ->leftJoin('battery_to_squad', 'squad.id', '=', 'battery_to_squad.squad_id')
                                    ->where('squad_to_batch.batch_id', $request->batch_id)
                                    ->where('squad_to_batch.center_id', 1)
                                    ->when($request->battery_id, function($query,$batteryId){
                                    return $query->where('battery_to_squad.battery_id',$batteryId);
                                    })->pluck('squad.name', 'squad.id')
                                    ->prepend(__('label.SELECT_SQUAD_OPT'),'0')->toArray();

        $html = view('report.nominalRoll.getSquad', compact('squadList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getBattery(Request $request)
    {
        $battery = '';
        $batteryArr = BatteryToSquad::join('battery', 'battery.id', '=', 'battery_to_squad.battery_id')
            ->where('battery_to_squad.batch_id', $request->batch_id)->where('battery_to_squad.center_id', 1)
             ->pluck('battery.name', 'battery.id')->toArray();

        $batteryList = array('0' => __('label.SELECT_BATTERY_OPT')) + $batteryArr;

        if (!empty($batteryList)) {
            $battery = view('report.nominalRoll.showBattery', compact('batteryList'))->render();
        }
        return response()->json(['battery' => $battery]);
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
            return redirect('nominalRoll?training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=1' . '&term_id=' . $request->term_id . '&squad_id=' . $request->squad_id
                . '&battery_id=' . $request->battery_id . '&show_result=' . $request->show_result)
                ->withInput()
                ->withErrors($validator);
        }

        return redirect('nominalRoll?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=1' . '&squad_id=' . $request->squad_id . '&battery_id=' . $request->battery_id);
    }

}
