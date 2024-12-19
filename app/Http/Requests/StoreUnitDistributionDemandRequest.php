<?php

namespace App\Http\Requests;

use App\Models\Batch;
use App\Models\RecruitToTrade;
use Illuminate\Foundation\Http\FormRequest;

class StoreUnitDistributionDemandRequest extends FormRequest
{


    // protected $stopOnFirstFailure = true;
    // public function authorize()
    // {
    //     return false;
    // }

    public function rules()
    {
        return [
            'demands.*' => 'array',
            'demands.*.unit_id' => 'required|exists:units,id',
            'demands.*.allocations' => 'array',
            'demands.*.allocations.*.trade_id' => 'required|exists:trades,id',
            'demands.*.allocations.*.number' => 'nullable|gt:0',
        ];
    }

    public function messages()
    {
        return [
            'demands.*.allocations.*.number.gt' => __('label.0_IS_NOT_ALLOWED_INSTEAD_LEAVE_EMPTY'),
        ];
    }


    public function withValidator($validator)
    {
        $validator->after(function ($validator) {

            #region validation: at least one trade
            $this->collect('demands')
                ->pluck('allocations')
                ->collapse()
                ->groupBy('trade_id')
                ->transform( fn($item, $key) => ['trade_name' => collect($item)->first()['trade_name'], 'count' => collect($item)->sum('number')] )
                ->each(function($item, $key) use($validator){

                    if($item['count'] == '0'){
                        $validator->errors()->add(
                            "{$item['trade_name']} validation error", __('label.YOU_MUST_PICK_AT_LEAST_ONE_RECRUIT_IN_TOTAL_FROM_X_TRADE', ['trade_name' => $item['trade_name']])
                        );
                    }

                });
            #endregion validation: at least one trade

            #region trade-wise allocation check
            $tradeWiseRecruitAllocationFromSystem = Batch::where('batches.status', '1')
                                                        ->join('recruit', 'recruit.batch_id', 'batches.id')
                                                        ->join('recruit_to_trade', 'recruit_to_trade.recruit_id', 'recruit.id')
                                                        ->join('trades', 'trades.id', 'recruit_to_trade.trade_id')
                                                        ->selectRaw('trades.id as trade_id, trades.name as trade_name, COUNT(trades.id) as recruit_count')
                                                        ->groupBy('trades.id')
                                                        ->get()
                                                        ->keyBy('trade_id');

            // dd($recruitCountPerTrade->toArray());

            $tradeWiseRecruitAllocationFromDemand = $this->collect('demands')
                                                ->pluck('allocations')
                                                ->collapse()
                                                ->mapToGroups(fn($item, $key) => [ $item['trade_id'] => $item['number'] ])
                                                ->transform(fn($item, $key) => $item->sum())
                                                ->each(function($item, $key) use($tradeWiseRecruitAllocationFromSystem, $validator){

                                                    if( $tradeWiseRecruitAllocationFromSystem->get($key)->recruit_count < $item ){
                                                        $validator->errors()->add(
                                                            "{$tradeWiseRecruitAllocationFromSystem->get($key)->trade_name} validation error", __('label.SYSTEM_HAS_X_NUMBER_OF_RECRUITS_IN_X_BUT_YOU_ARE_ASKING_X_DEMAND_HAS_BEEN_OVERFLOWN',
                                                                                ['recruit_count' => $tradeWiseRecruitAllocationFromSystem->get($key)->recruit_count,
                                                                                'asking_count' => $item,
                                                                                'pool' => $tradeWiseRecruitAllocationFromSystem->get($key)->trade_name])
                                                        );
                                                    };

                                                });

            // dd($recruitCountPerTrade->toArray(), $tradeWiseAllocationFromDemand);
            #endregion division-wise allocation check

        });
    }
}
