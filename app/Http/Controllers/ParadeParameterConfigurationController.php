<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\ParadeStateParameter;
use App\Models\ParadeStateParameterToBatch;
use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;

class ParadeParameterConfigurationController extends Controller
{

    public function index(Request $request){

        $activeTrainingYear = TrainingYear::where('status', '1')->first();

        if (empty($activeTrainingYear)) {
            $void['header'] = __('label.PARADE_PARAMETER_CONFIGURATION');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::where('training_year_id', $activeTrainingYear->id)
                                                                    ->orderBy('id', 'desc')
                                                                    ->pluck('name', 'id')
                                                                    ->toArray();
        return view('paradeParameterConfiguration.index')->with(compact('activeTrainingYear', 'batchList'));
    }

    public function getBatch(Request $request) {
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::whereNot('status', '0')
                                                                ->where('training_year_id', $request->training_year_id)
                                                                ->orderBy('id', 'desc')
                                                                ->pluck('name', 'id')
                                                                ->toArray();

        $view = view('paradeParameterConfiguration.getBatch', compact('batchList'))->render();
        return response()->json(['html' => $view]);
    }

    public function getConfiguration(Request $request) {

        $batch = Batch::with('paradeStateParameters')->find($request->batch_id);

        $paradeStateParameters = ParadeStateParameter::all();

        $view = view('paradeParameterConfiguration.getConfiguration', compact('paradeStateParameters', 'batch'))->render();
        return response()->json(['html' => $view]);
    }

    public function saveConfiguration(Request $request){

        // dd($request->all());
        $batch = Batch::with('paradeStateParameters')->find($request->batch_id);

        $rules = [
            'batch_id' => 'required',
            // 'daily_period' => 'required|integer|min:1',
            'parade_state_parameter_id' => 'array',
            'absent_period_count' => 'array',
            // 'absent_period_count.*' => 'integer|min:1|lte:daily_period',
            'absent_period_count.*' => ['integer', 'min:1', function($attribute, $value, $fail) use($batch){
                if ($value > $batch->daily_period) {
                   $fail('each absent period count should be less than daily period');
                }
            }],
        ];

        // $messages = [
        //     'absent_period_count.*.lte' => 'each absent period count should be less than daily period'
        // ];

        $validator = Validator::make($request->all(), $rules)->stopOnFirstFailure()->validate();
        // dd($request->all());

        $collect = collect($request->parade_state_parameter_id)
                    ->flip()
                    ->transform(function($value, $index){
                        return [
                            'absent_period_count' => isset(request('absent_period_count')[$index]) ? request('absent_period_count')[$index] : null,
                            'created_by' => Auth::id(),
                            'updated_by' => Auth::id(),
                        ];
                    });

        $flags = $batch->paradeStateParameters()->sync($collect);

        // dd(collect($a)->flatten());

        if (collect($flags)->flatten()->isNotEmpty()) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(['success' => false, 'message' => __('label.COULD_NOT_CONFIGURED')], 401);
        }
    }

}
