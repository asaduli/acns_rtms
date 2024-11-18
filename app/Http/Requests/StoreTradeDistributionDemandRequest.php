<?php

namespace App\Http\Requests;

use App\Models\Batch;
use Illuminate\Foundation\Http\FormRequest;

class StoreTradeDistributionDemandRequest extends FormRequest
{


    // protected $stopOnFirstFailure = true;
    // public function authorize()
    // {
    //     return false;
    // }

    protected function prepareForValidation()
    {
        $this->merge([
            'demands' => $this->collect('demands')->transform(function($item, $key){
                            $item['player_acquisition'] = filter_var($item['player_acquisition'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
                            return $item;
                        })->toArray(),
        ]);
        // dd($this);
    }


    public function rules()
    {
        return [
            'demands.*' => 'array',
            'demands.*.trade_id' => 'required|exists:trades,id',
            // 'demands.*.trade_name' => 'required|exists:trades,name',
            'demands.*.allocations' => 'array',
            // 'demands.*.allocations.*.division_category_id' => 'required|in:1,2',
            'demands.*.allocations.*.division_category' => 'required|in:science,non-science',
            'demands.*.allocations.*.number' => 'nullable|gt:0',
            'demands.*.player_acquisition' => 'boolean',
            // 'trigger' => 'required|in:draft,save_and_start_distribution',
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

            #region validation: at least one divison
            $this->collect('demands')->pluck('allocations')->each(function($item, $key) use($validator){
                if(collect($item)->pluck('number')->filter(fn($item) => $item)->isEmpty()){
                    $validator->errors()->add(
                        'division', __('label.YOU_MUST_ENTER_DEMAND_TO_AT_LEAST_ONE_DIVISION_FOR_EACH_TRADE')
                    );
                }
            });
            #endregion validation: at least one divison

            #region division-wise allocation check
            /* $divisionWiseAllocationFromSystem = Batch::active()->first()->recruits()
                                        ->with(['education:id,recruit_id,academic_level_id,division' => ['division:id,category'], 'dropLog'])
                                        ->get()
                                        ->filter(fn($recruit) => is_null($recruit->dropLog) || $recruit->dropLog->status == 1 )
                                        ->pluck('education')
                                        ->flatMap(function($item, $key){
                                            return $item->where('academic_level_id', 1);
                                        })
                                        ->transform(function($item, $key){
                                            if($item->getRelationValue('division')->category == 1){
                                                $categoryName = 'science';
                                            }
                                            else if($item->getRelationValue('division')->category == 2){
                                                $categoryName = 'non_science';
                                            }
                                            return $categoryName;
                                        })
                                        ->countBy()
                                        ->union(['science' => 0, 'non_science' => 0]); */


            $divisionWiseAllocationFromSystem = Batch::active()
                                                        ->with(['recruits' => ['education.division', 'dropLog']])
                                                        ->first()
                                                        ->getRelationValue('recruits')
                                                        ->filter(fn($recruit) => is_null($recruit->dropLog) || $recruit->dropLog->status == 1 )
                                                        ->flatMap
                                                        ->education
                                                        ->filter(fn($item) => $item->academic_level_id == 1)
                                                        ->map(function($item){
                                                            $item->getRelationValue('division')->category == 1 ?
                                                            $item->getRelationValue('division')->category_name = 'science' : $item->getRelationValue('division')->category_name = 'non-science';
                                                            return $item->getRelationValue('division');
                                                        })
                                                        ->countBy('category_name')
                                                        ->union(['science' => 0, 'non-science' => 0]);


            $divisionWiseAllocationFromDemand = $this->collect('demands')
                                        ->pluck('allocations')
                                        ->collapse()
                                        ->mapToGroups(fn($item, $key) => [ $item['division_category'] => $item['number'] ])
                                        ->transform(fn($item, $key) => $item->sum())
                                        ->each(function($count, $division) use($divisionWiseAllocationFromSystem, $validator){

                                            if( $divisionWiseAllocationFromSystem->get($division) < $count ){
                                                $validator->errors()->add(
                                                    "$division validation error", __('label.SYSTEM_HAS_X_NUMBER_OF_RECRUITS_IN_X_BUT_YOU_ARE_ASKING_X_DEMAND_HAS_BEEN_OVERFLOWN',
                                                                            ['recruit_count' => $divisionWiseAllocationFromSystem->get($division),
                                                                            'asking_count' => $count,
                                                                            'pool' => $division])
                                                );
                                            };

                                        });
            #endregion division-wise allocation check

            // dd($divisionWiseAllocationFromDemand, $divisionWiseAllocationFromSystem);
        });
    }
}
