<?php

namespace App\Http\Controllers;

use App\Models\TrainingYear;
use App\Models\Batch;
use App\Models\Battery;
use App\Models\RctState;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;

class ParadeStateReportController extends Controller
{

    public function index(Request $request)
    {

        $request->whenFilled('battery_ids', function($input) use(&$request){
                    $request->replace([
                        ...$request->all(),
                        'battery_ids' => explode(',', $request->battery_ids),
                    ]);
                })
                ->whenFilled('absent_ids', function($input) use(&$request){
                    $request->replace([
                        ...$request->all(),
                        'absent_ids' => explode(',', $request->absent_ids),
                    ]);
                });

        $trainingYears = TrainingYear::with('batches')
                                    ->whereNot('status', '0')
                                    ->orderBy('id', 'desc')
                                    ->get();

        $batches = $trainingYears->flatMap->batches;

        $batteriesWithSquad = Battery::join('battery_to_squad', 'battery_to_squad.battery_id', 'battery.id')
                                    ->join('squad', 'squad.id', 'battery_to_squad.squad_id')
                                    ->when(blank($request->battery_ids) && $batches->where('status', '1')->first(), function($query) use($request, $batches){
                                        $query->where('batch_id', $batches->where('status', '1')->first()->id);
                                    })
                                    ->select('battery.id as battery_id', 'battery.name as battery_name', 'battery.order as battery_order',
                                            'squad.id as squad_id', 'squad.name as squad_name', 'squad.order as squad_order')
                                    ->get();

        $absentParadeParameters = $batches->when($request->batch_id, function($collection, $batchId){
                                                return $collection->where('id', $batchId);
                                            }, function($collection){
                                                return $collection->where('status', '1');
                                            })
                                            ->first()?->paradeStateParameters()?->absent()?->orderBy('parade_state_parameters.order')
                                            ->get();


        if($request->missing('generate')){
            return view('report.paradeStateReport.index')->with([
                                                                'trainingYears'      => $trainingYears,
                                                                'trainingYearList'   => $trainingYears->pluck('name', 'id')->prepend(__('label.SELECT_TRAINING_YEAR_OPT'),'0'),
                                                                'batches'            => $batches,
                                                                'batchList'          => $batches->pluck('name', 'id')->prepend(__('label.SELECT_BATCH_OPT'),'0'),
                                                                'batteriesWithSquad' => $batteriesWithSquad,
                                                                'batteryList'        => $batteriesWithSquad->sortBy('battery_order')->pluck('battery_name', 'battery_id'),
                                                                'absentList'         => $absentParadeParameters?->pluck('name', 'id'),
                                                            ]);
        }

        $recruits = $batches->where('id', $request->batch_id)
                            ->first()
                            ->recruits()
                            ->with(['squads' => function($query) use($batches){
                                        $query->wherePivot('term_id', $batches->where('id', request('batch_id'))->first()->terms()->wherePivot('active', '1')->first()->id);
                                    },
                                    'squads.batteries' => fn($query) => $query->wherePivot('batch_id', $batches->where('id', $request->batch_id)->first()->id)
                                    ])
                            ->get();

        $rctStates = RctState::join('battery_to_squad', function($join) use($request){
                                $join->on('battery_to_squad.squad_id', 'rct_state.squad_id')
                                    ->where('battery_to_squad.batch_id', $request->batch_id);
                            })
                            ->join('battery', 'battery.id', 'battery_to_squad.battery_id')
                            ->whereIn('battery_to_squad.battery_id', $request->battery_ids)
                            ->where('rct_state.batch_id', $request->batch_id)
                            ->where('rct_state.state_date', $request->date_of_state)
                            ->select('battery.id as battery_id', 'rct_state.info')
                            ->get()
                            ->transform(function($item, $key) use($absentParadeParameters, $recruits){
                                $item->info = collect(json_decode($item->info, true))
                                            ->filter(fn($item, $key) => in_array($item['parade_state'], $absentParadeParameters->whereIn('id', request('absent_ids'))->pluck('id')->all()))
                                            ->transform(function($item, $key) use($absentParadeParameters, $recruits){
                                                $item['recruit_name'] = $recruits->where('id', $key)->first()->full_name;
                                                $item['recruit_photo'] = $recruits->where('id', $key)->first()->photo;
                                                $item['recruit_no'] = $recruits->where('id', $key)->first()->recruit_no;

                                                $item['parade_state_name'] = $absentParadeParameters->where('id', $item['parade_state'])->first()->name;
                                                $item['parade_order'] = $absentParadeParameters->where('id', $item['parade_state'])->first()->order;
                                                return $item;
                                            });
                                return $item;
                            })
                            ->reject(fn($item) => $item['info']->isEmpty())
                            ->groupBy('battery_id')
                            ->transform(function($item, $key){
                                return $item->reduce(function($carry, $item1){
                                                return ['battery_id' => $item1->battery_id, 'info' => $carry['info']->merge($item1->info)];
                                            }, ['battery_id' => null, 'info' => collect()]);
                            })
                            ->transform(function($item, $key) use($absentParadeParameters){
                                $item['info'] = $absentParadeParameters->whereIn('id', request('absent_ids'))
                                                                        ->keyBy('id')
                                                                        ->transform(fn()=>collect())
                                                                        ->replaceRecursive($item['info']->groupBy('parade_state'));
                                return $item;
                            });

        $targetArr = $recruits->flatMap->squads->flatMap->batteries->whereIn('id', $request->collect('battery_ids')->intersect($rctStates->keys()))
                                                                    ->groupBy('id')->transform(function($item, $key) use($rctStates){
                                                                        return [
                                                                            'battery_id' => $item->first()->id,
                                                                            'battery_name' => $item->first()->name,
                                                                            'recruit_count' => $item->count(),
                                                                            'info' => $rctStates->get($item->first()->id)['info'],
                                                                        ];
                                                                    })
                                                                    // ->replaceRecursive($rctStates)
                                                                    ->transform(function($item, $key) use($absentParadeParameters){
                                                                        $item['info'] = $item['info']->map(fn($item1, $key1) => ['parade_state_name' => $absentParadeParameters->where('id', $key1)->first()->name, 'recruits' => $item1]);
                                                                        return $item;
                                                                    });
        $rctStates->transform(function($item,$batteryId){

                        $count = collect($item['info'])->transform(function($info,$id){
                                              return collect($info)->count();
                        });
                        return $count;    
        })->flatmap(function($item,$key){
            return $item;
        })->dd();                                                      

        // dd($rctStates, $targetArr);

        if ($request->view == 'print') {
            return view('report.paradeStateReport.print.index')->with([
                                                                'trainingYears'      => $trainingYears,
                                                                'trainingYearList'   => $trainingYears->pluck('name', 'id')->prepend(__('label.SELECT_TRAINING_YEAR_OPT'),'0'),
                                                                'batches'            => $batches,
                                                                'batchList'          => $batches->pluck('name', 'id')->prepend(__('label.SELECT_BATCH_OPT'),'0'),
                                                                'batteriesWithSquad' => $batteriesWithSquad,
                                                                'batteryList'        => $batteriesWithSquad->sortBy('battery_order')->pluck('battery_name', 'battery_id'),
                                                                'absentList'         => $absentParadeParameters->pluck('name', 'id'),

                                                                'targetArr'          => $targetArr,
                                                            ]);
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.paradeStateReport.print.index', compact('request', 'trainingYearList', 'trainingYearInfo', 'batchList',
            //                                                                 'squadList', 'recruitArr', 'termList', 'absentList', 'stateStatusArr',
            //                                                                 'rctStateArr', 'rectStateList', 'absentIds', 'presentIds',
            //                                                                 'rctStateInfo', 'totalStateArr'))
            //             ->setPaper('a4', 'landscape')
            //             ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('state_details.pdf');
        }
        return view('report.paradeStateReport.index')->with([
                                                            'trainingYears'      => $trainingYears,
                                                            'trainingYearList'   => $trainingYears->pluck('name', 'id')->prepend(__('label.SELECT_TRAINING_YEAR_OPT'),'0'),
                                                            'batches'            => $batches,
                                                            'batchList'          => $batches->pluck('name', 'id')->prepend(__('label.SELECT_BATCH_OPT'),'0'),
                                                            'batteriesWithSquad' => $batteriesWithSquad,
                                                            'batteryList'        => $batteriesWithSquad->sortBy('battery_order')->pluck('battery_name', 'battery_id'),
                                                            'absentList'         => $absentParadeParameters->pluck('name', 'id'),

                                                            'targetArr'          => $targetArr,
                                                        ]);
    }

    public function getBatch(Request $request)
    {
        $html = '';
        $batchList = Batch::where('training_year_id', $request->training_year_id)
                            ->whereNot('status', '0')
                            ->orderBy('id', 'desc')
                            ->pluck('name', 'id')
                            ->toArray();

        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $html = view('report.paradeStateReport.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getBatterySquad(Request $request)
    {
        $batteriesWithSquad = Battery::join('battery_to_squad', 'battery_to_squad.battery_id', 'battery.id')
                            ->join('squad', 'squad.id', 'battery_to_squad.squad_id')
                            ->where('battery_to_squad.batch_id', $request->batch_id)
                            ->select('battery.id as battery_id', 'battery.name as battery_name', 'battery.order as battery_order',
                                    'squad.id as squad_id', 'squad.name as squad_name', 'squad.order as squad_order')
                            ->get();

        $batteryList = $batteriesWithSquad->pluck('battery_name', 'battery_id');
        $showBattery = view('report.paradeStateReport.showBattery', compact('batteryList'))->render();

        $squadList = $batteriesWithSquad->pluck('squad_name', 'squad_id');
        $showSquad = view('report.paradeStateReport.showSquad', compact('squadList'))->render();

        return response()->json(['battery' => $showBattery, 'squad' => $showSquad]);

    }

    public function filter(Request $request)
    {
        // dd($request->all());
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
            'battery_ids'=> 'required|array',
            'squad_ids'=> 'sometimes|array',
            'date_of_state' => 'required|date|before_or_equal:today',
            'absent_ids' => 'required|array',
            'is_detais' => 'sometimes|accepted',
        ];

        $customAttributes = [
            'battery_ids' => 'Battery',
            'squad_ids' => 'Squad',
            'absent_ids' => 'Parameters',
        ];

        $query = Arr::query([
            'training_year_id' => $request->training_year_id,
            'batch_id' => $request->batch_id,
            'battery_ids' => $request->battery_ids ? implode(',', $request->battery_ids) : null,
            'squad_ids' => $request->squad_ids ? implode(',', $request->squad_ids) : null,
            'date_of_state' => $request->date_of_state,
            'absent_ids' => $request->absent_ids ? implode(',', $request->absent_ids) : null,
            'is_detail' => $request->is_detail,
        ]);

        $validator = Validator::make($request->all(), $rules, [], $customAttributes);
        if ($validator->fails()) {
            return redirect("paradeStateReport?$query")
                                ->withInput()
                                ->withErrors($validator);
        }

        // dd($validator->safe());

        return redirect("paradeStateReport?generate=true&$query");
    }
}
