<?php

namespace App\Http\Controllers;

use App\Models\CenterToBatch;
use App\Models\Batch;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExcelExport;
use App\Models\BatteryToSquad;
use App\Models\SquadToBatch;
use Illuminate\Support\Facades\Validator;

class SquadListReportController extends Controller
{

    public function index(Request $request)
    {

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::whereNot('status', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::where('training_year_id', $request->training_year_id)
                                                                    ->whereNot('status', '0')
                                                                    ->orderBy('id', 'desc')
                                                                    ->pluck('name', 'id')
                                                                    ->toArray();
        $centerList = $targetArr = $termArr = [];

        $batteryArr = BatteryToSquad::join('battery', 'battery.id', 'battery_to_squad.battery_id')
                                    ->where('battery_to_squad.batch_id', $request->batch_id)
                                    ->pluck('battery.name', 'battery.id')
                                    ->toArray();

        $batteryList = array('0' => __('label.SELECT_BATTERY_OPT')) + $batteryArr;

        $termList = TermToBatch::join('term', 'term.id', 'term_to_batch.term_id')
                                ->where('term_to_batch.batch_id', $request->batch_id)
                                // ->where('term_to_batch.center_id', 1)
                                ->pluck('term.name', 'term.id')
                                ->toArray();

        $termList = ['0' => __('label.SELECT_TERM_OPT')] + $termList;

        $squadArr = [];
        if ($request->generate == 'true') {

            if (!empty($request->battery_id)) {

                //battery wise
                $batteryWiseSquad = BatteryToSquad::where('battery_to_squad.batch_id', $request->batch_id)
                                                    ->where('battery_to_squad.battery_id', $request->battery_id)
                                                    // ->where('battery_to_squad.center_id', 1)
                                                    ->pluck('battery_to_squad.squad_id')
                                                    ->toArray();
            }
            //battery wise
            $squadArr = SquadToBatch::join('squad', 'squad.id', '=', 'squad_to_batch.squad_id')
                                    ->where('squad_to_batch.batch_id', $request->batch_id);
                                    // ->where('squad_to_batch.center_id', 1)
                                    // ->where('squad_to_batch.center_id', 1);

            if (!empty($request->battery_id)) {
                $squadArr = $squadArr->whereIn('squad_to_batch.squad_id', $batteryWiseSquad);
            }
            $squadArr = $squadArr->select(
                'squad_to_batch.*',
                'squad.name as squad_name',
            )->get();
        }
        if ($request->view == 'print') {
            return view('report.squadList.print.index')->with(compact(
                'request',
                'trainingYearList',
                'batchList',
                'centerList',
                'termList',
                'squadArr',
                'targetArr',
                'termArr',
                'batteryList'
            ));
        } elseif ($request->view == 'pdf') {
            $pdf = Pdf::loadView('report.squadList.print.index', compact(
                'request',
                'trainingYearList',
                'batchList',
                'centerList',
                'termList',
                'squadArr',
                'targetArr',
                'termArr',
                'batteryList'
            ))
                ->setPaper('a4', 'landscape')
                ->setOption(['defaultFont' => 'sans-serif']);
            return $pdf->download('squad_list.pdf');
        } elseif ($request->view == 'excel') {

            $viewFile = 'report.squadList.print.index';
            $downLoadFileName = 'squad_list.xlsx';

            $data['request'] = $request;
            $data['trainingYearList'] = $trainingYearList;
            $data['batchList'] = $batchList;
            $data['centerList'] = $centerList;
            $data['termList'] = $termList;
            $data['squadArr'] = $squadArr;
            $data['batteryList'] = $batteryList;

            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);
        } else {
            return view('report.squadList.index')->with(compact(
                'request',
                'trainingYearList',
                'batchList',
                'centerList',
                'termList',
                'squadArr',
                'targetArr',
                'termArr',
                'batteryList'
            ));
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
            $html = view('report.squadList.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    // public function getCenter(Request $request)
    // {
    //     $center = '';
    //     //get center list
    //     $centerList = ['0' => __('label.SELECT_CENTER_OPT')] + CenterToBatch::where('center_to_batch.batch_id', $request->batch_id)
    //         ->join('center', 'center.id', '=', 'center_to_batch.center_id')
    //         ->where('center.status', '1')
    //         ->pluck('center.name', 'center.id')->toArray();
    //     if (!empty($centerList)) {
    //         $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
    //         $center = view('report.squadList.showCenter', compact('centerList'))->render();
    //     }
    //     return response()->json(['center' => $center]);
    // }

    // public function getTerm(Request $request)
    // {
    //     $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
    //         ->where('term_to_batch.batch_id', $request->batch_id);
    //     if (!empty($request->center_id)) {
    //         $termList = $termList->where('term_to_batch.center_id', $request->center_id);
    //     } else {
    //         $termList = $termList->where('term_to_batch.center_id', 1);
    //     }

    //     $termList = $termList->pluck('term.name', 'term.id')->toArray();
    //     $termList = ['0' => __('label.SELECT_TERM_OPT')] + $termList;

    //     $html = view('report.squadList.getTerm', compact('termList'))->render();
    //     return response()->json(['html' => $html]);
    // }

    public function getBattery(Request $request)
    {
        $battery = '';

        $batteryArr = BatteryToSquad::join('battery', 'battery.id', 'battery_to_squad.battery_id')
                                    ->where('battery_to_squad.batch_id', $request->batch_id)
                                    ->pluck('battery.name', 'battery.id')
                                    ->toArray();

        $batteryList = array('0' => __('label.SELECT_BATTERY_OPT')) + $batteryArr;

        if (!empty($batteryList)) {
            $battery = view('report.recruitList.showBattery', compact('batteryList'))->render();
        }
        return response()->json(['battery' => $battery]);
    }

    public function filter(Request $request)
    {
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect('squadList?training_year_id='
                            . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id . '&term_id=' . $request->term_id
                            . '&battery_id=' . $request->battery_id)
                            ->withInput()
                            ->withErrors($validator);
        }

        return redirect('squadList?generate=true&training_year_id='
                        . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id . '&term_id=' . $request->term_id
                        . '&battery_id=' . $request->battery_id);
    }

}
