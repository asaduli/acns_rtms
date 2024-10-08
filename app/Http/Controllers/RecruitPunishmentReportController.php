<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Battery;
use App\Models\BatteryToSquad;

use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExcelExport;

class RecruitPunishmentReportController extends Controller
{
    public function index(Request $request)
    {
        $qpArr = $request->all();
        $batchId = $request->batch_id;
        $batteryId = $request->battery_id;
        $trainingYearList = TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->prepend(__('label.SELECT_TRAINING_YEAR_OPT'), '0')->toArray();

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')];
        $batteryList = array('0' => __('label.ALL_BATTERY'));

        if ($request->generate == 'true') {
            //get recruit data
            $batchList = Batch::where('training_year_id', $request->training_year_id)
                ->where('status', '!=', '0')
                ->orderBy('id', 'desc')
                ->pluck('name', 'id')->prepend(__('label.SELECT_BATCH_OPT'), '0')->toArray();


            //get battery list
            $batteryList = BatteryToSquad::join('recruit_to_squad', 'recruit_to_squad.squad_id', 'battery_to_squad.squad_id')
                ->join('battery', 'battery.id', 'battery_to_squad.battery_id')
                ->distinct('battery_to_squad.battery_id')
                ->pluck('battery.name', 'battery.id')
                ->prepend(__('label.ALL_BATTERY'), '0')->toArray();

            $targetArr = Batch::active()
                ->first()
                ->recruits()
                ->join('recruit_to_punishment', function ($join) {
                    $join->on('recruit_to_punishment.recruit_id', 'recruit.id');
                    // ->where('recruit.batch_id', $activeBatch->id);
                })
                ->join('punishments', 'punishments.id', 'recruit_to_punishment.punishment_id')
                ->leftJoin('recruit_to_squad', function ($join) use ($batchId) {
                    $join->on('recruit_to_squad.recruit_id', 'recruit.id')->where('recruit_to_squad.batch_id', $batchId);
                })
                ->leftJoin('battery_to_squad', function ($join) {
                    $join->on('battery_to_squad.squad_id', 'recruit_to_squad.squad_id');
                })
                ->when($request->battery_id, function ($query, $batteryId) {
                    return $query->where('battery_to_squad.battery_id', $batteryId);
                })
                ->when($request->recruit_name, fn($query, $recruitName) => $query->where('recruit.full_name', 'like', "%$recruitName%"))
                ->when($request->recruit_no, fn($query, $recruitNo) => $query->where('recruit.recruit_no', $recruitNo))
                ->select(
                    'punishments.name as punishment',
                    'recruit_to_punishment.*',
                    'recruit.photo',
                    'recruit.army_no',
                    'recruit.recruit_no',
                    'recruit.full_name',
                    'recruit_to_squad.squad_id as squad_id',
                    'battery_to_squad.id as battery_id'
                )
                ->orderByDesc('recruit_to_punishment.date')
                ->orderBy('recruit.full_name')
                ->paginate(Session::get('paginatorCount'));

            $modifiedTargetArr = $targetArr->getCollection()
                ->groupBy(['date'])
                ->transform(function ($value, $index) {
                    $value->transform(function ($value1, $index) use ($value) {
                        if ($index == 0) {
                            $value1->dateRowSpan = $value->count();
                        }
                        return $value1;
                    });
                    // return dd($value);
                    return $value->groupBy('punishment_id')
                        ->transform(function ($valueX, $index) {
                            return $valueX->transform(function ($valueB, $index) use ($valueX) {
                                if ($index == 0) {
                                    $valueB->punishmentRowSpan = $valueX->count();
                                }
                                return $valueB;
                            });
                            // return $valueX;
                        });
                })
                ->flatten(2);

            // dd($modifiedTargetArr->toArray());
            $targetArr->setCollection($modifiedTargetArr);
            // return $targetArr;

            //change page number after delete if no data has current page
            if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
                $page = $qpArr['page'] - 1;
                return redirect("recruit-punishment-report/?page=$page");
            }



            if ($request->view == 'print') {
                return view('report.recruitPunishment.print.index')->with(compact(
                    'qpArr',
                    'request',
                    'targetArr',
                    'trainingYearList',
                    'batchList',
                    'batteryList'
                ));
            } elseif ($request->view == 'pdf') {

                $mpdf = new \Mpdf\Mpdf([

                    'default_font' => 'nikosh',
                    'mode' => 'utf-8',
                ]);
                $html = view('report.recruitPunishment.print.index', compact(
                    'qpArr',
                    'request',
                    'targetArr',
                    'trainingYearList',
                    'batchList',
                    'batteryList'
                ))->render();
                $mpdf->defaultfooterfontsize = 7;
                $mpdf->defaultfooterfontstyle = 'R';
                $mpdf->defaultfooterline = 0;
                $mpdf->setFooter('Page {PAGENO} of {nbpg}');
                $mpdf->AddPage();
                $mpdf->WriteHTML($html);
                $mpdf->OutputHttpDownload('rct_punishment.pdf');
            } elseif ($request->view == 'excel') {

                $viewFile = 'report.recruitPunishment.print.index';
                $downLoadFileName = 'rct_punishment.xlsx';
                $data['request'] = $request;
                $data['batchList'] = $batchList;
                $data['batteryList'] = $batteryList;
                $data['trainingYearList'] = $trainingYearList;
                $data['targetArr'] = $targetArr;

                return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);
            } else {
                return view('report.recruitPunishment.index')->with(compact(
                    'qpArr',
                    'request',
                    'targetArr',
                    'trainingYearList',
                    'batchList',
                    'batteryList'
                ));
            }
        } else {
            return view('report.recruitPunishment.index')->with(compact('trainingYearList', 'batchList', 'batteryList'));
        }
    }


    public function getBatch(Request $request)
    {
        $html = '';
        $batchList = Batch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();

        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $html = view('report.recruitPunishment.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getBattery(Request $request)
    {
        $batteryView = '';
        //get battery list
        $batteryList = BatteryToSquad::join('recruit_to_squad', 'recruit_to_squad.squad_id', 'battery_to_squad.squad_id')
            ->join('battery', 'battery.id', 'battery_to_squad.battery_id')
            ->distinct('battery_to_squad.battery_id')
            ->pluck('battery.name', 'battery.id')
            ->prepend(__('label.ALL_BATTERY'), '0')->toArray();
        if (!empty($batteryList)) {
            $batteryView = view('report.recruitPunishment.showBattery', compact('batteryList'))->render();
        }
        return response()->json(['battery' => $batteryView]);
    }

    public function filter(Request $request)
    {

        $messages = [];
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
            'battery_id' => 'required|not_in:0',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('recruit-punishment-report?training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id
                . '&battery_id=' . $request->battery_id)
                ->withInput()
                ->withErrors($validator);
        }

        return redirect('recruit-punishment-report?generate=true&training_year_id=' . $request->training_year_id . '&batch_id=' . $request->batch_id
            . '&battery_id=' . $request->battery_id . '&recruit_name=' . $request->recruit_name . '&recruit_no=' . $request->recruit_no);
    }
}
