<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\BatteryToSquad;
use App\Models\SquadToBatch;
use App\Models\Batch;
use App\Models\RecruitToSquad;
use App\Models\RecruitToTrade;
use App\Models\RecruitToUnit;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use Barryvdh\DomPDF\Facade\Pdf;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;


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
                                            ->prepend(__('label.SELECT_TRAINING_YEAR_OPT'),'0')
                                            ->toArray();

        //get active training year info
        $activeTrainingYearInfo = TrainingYear::active()->first();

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
        //get empty batteryList

        $batteryList =     BatteryToSquad::when($request->batch_id,function($query,$batchId){
                                    return $query->where('battery_to_squad.batch_id',$batchId);
                               })
                                 ->when($activeBatch,function($query) use($activeBatch){
                                $query->where('battery_to_squad.batch_id',$activeBatch->id);
                                    
                                 })
                                ->join('battery','battery.id','battery_to_squad.battery_id')
                                ->pluck('battery.name','battery.id')
                                ->prepend(__('label.SELECT_BATTERY_OPT'),'0')->toArray();


        //get empty squad list

        $squadList = ['0' => __('label.SELECT_SQUAD_OPT')];


        //get batch total weight
        $batchTotalWtList = Batch::where('training_year_id', $request->training_year_id)->pluck('total_wt', 'id')->toArray();


        if ($request->generate == 'true') {

            $sortByList = ['position_asc' => __('label.POSITION_ASC'), 'position_desc' => __('label.POSITION_DESC'), 'recruit_no' => __('label.RECRUIT_NO')];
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

            $unitArr=RecruitToUnit::join('units','units.id','recruit_to_unit.unit_id')
                                    ->join('recruit', 'recruit.id', 'recruit_to_unit.recruit_id')
                                    ->where('recruit.batch_id', $request->batch_id)
                                    ->pluck('units.name','recruit_to_unit.recruit_id')
                                    ->toArray();


            //battery wise recruit
            $batteryWiseSquad = BatteryToSquad::where('battery_to_squad.batch_id', $request->batch_id)
                                                    ->where('battery_to_squad.battery_id', $request->battery_id)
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

            $termIds = $activeTerm->term_id ?? $lastCloseTerm->term_id ;

                  $totalMarking = DB::table('marking')->where('batch_id', $request->batch_id)
                                        ->groupBy('recruit_id')
                                        ->selectRaw('recruit_id,SUM(mark)as total_mark,SUM(weight)AS total_weight')
                                        ->unionAll(DB::table('character_assessment_marking')->where('batch_id', $request->batch_id)
                                                                                ->groupBy('recruit_id')
                                                                                ->selectRaw('recruit_id,SUM(mark)as total_mark,SUM(weight)AS total_weight')                                                                           
                                        )->unionAll(
                                            DB::table('observation_marking')->where('batch_id', $request->batch_id)
                                                                        ->groupBy('recruit_id')
                                                                        ->selectRaw('recruit_id,SUM(mark)as total_mark,SUM(weight)AS total_weight')
                                        );

            //get recruit list
                $targetArr =RecruitToSquad::joinSub($totalMarking,'totalMarking',function($join){
                                                $join->on('totalMarking.recruit_id', 'recruit_to_squad.recruit_id');
                                            })
                                            ->join('recruit', 'recruit.id', 'recruit_to_squad.recruit_id')
                                            ->leftJoin('battery_to_squad', 'battery_to_squad.squad_id', 'recruit_to_squad.squad_id')
                                            // ->leftJoin('rec_edu_level', 'rec_edu_level.recruit_id', 'recruit.id')
                                            ->where('recruit_to_squad.batch_id', $request->batch_id)
                                            ->where('recruit_to_squad.term_id', $termIds)
                                            // ->select('recruit.*', 'recruit_to_squad.squad_id', 'battery_to_squad.battery_id')
                                            ->selectRaw('recruit.*, recruit_to_squad.squad_id, battery_to_squad.battery_id,
                                                            dense_rank() over (order by SUM(coalesce(total_weight,0)) desc) as position,
                                                            dense_rank() over (partition by battery_id order by SUM(coalesce(total_weight,0)) desc) as battery_position,
                                                            dense_rank() over (partition by squad_id order by SUM(coalesce(total_weight,0)) desc) as squad_position,
                                                            SUM(total_mark) as total_mark, SUM(total_weight) as total_weight')
                                            ->groupBy('recruit.id')
                                            ->get();
               
               $targetArr= $targetArr->when($request->battery_id,function($collection,$batteryId){
                                           return $collection->where('battery_id',$batteryId);
                                         })
                                       ->when($request->squad_id,function($collection,$squadId){
                                           return $collection->where('squad_id',$squadId);
                                         })
                                         ->when($request->sort,function($collection,$sort){

                                               switch ($sort) {
                                                    case 'army_no':
                                                          return  $collection->sortBy('army_no');
                                                        break;

                                                    case 'recruit_no':
                                                            return  $collection->sortBy('recruit_no');
                                                        break;

                                                    case 'position_desc':
                                                            return  $collection->sortByDesc('position');
                                                        break;      
                                                    
                                                    default:
                                                             return  $collection->sortBy('position');
                                                        break;
                                                }

                                         });

                            
                     


            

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
            return view('report.nominalRoll.index')->with(compact('trainingYearList', 'batchList' , 'squadList', 'targetArr', 'tradeArr','unitArr', 'batteryList', 'batchTotalWtList','sortByList'));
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
        $squadList = SquadToBatch::join('squad', 'squad.id', 'squad_to_batch.squad_id')
                                    ->leftJoin('battery_to_squad', 'squad.id', 'battery_to_squad.squad_id')
                                    ->where('squad_to_batch.batch_id', $request->batch_id)
                                    // ->where('squad_to_batch.center_id', 1)
                                    ->when($request->battery_id, function($query, $batteryId){
                                        $query->where('battery_to_squad.battery_id', $batteryId);
                                    })->pluck('squad.name', 'squad.id')
                                    ->prepend(__('label.SELECT_SQUAD_OPT'),'0')
                                    ->toArray();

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
                . '&battery_id=' . $request->battery_id . '&show_result=' . $request->show_result . '&sort=' . $request->sort)
                ->withInput()
                ->withErrors($validator);
        }

        return redirect('nominalRoll?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=1' . '&squad_id=' . $request->squad_id . '&battery_id=' . $request->battery_id  . '&sort=' . $request->sort);
    }

}
