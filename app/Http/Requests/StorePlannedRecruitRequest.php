<?php

namespace App\Http\Requests;

use App\Models\Batch;
use App\Models\Skill;
use App\Models\TrainingYear;
use Helper;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePlannedRecruitRequest extends FormRequest
{
    // public function authorize()
    // {
    //     return false;
    // }

    public function rules()
    {
        return [
            'training_year_id' => [
                'required',
                'not_in:0',
                Rule::exists(TrainingYear::class, 'id')->where(function ($query) {
                    return $query->where('status', '0');
                })
            ],
            'batch_id' => [
                'required',
                'not_in:0',
                Rule::exists(Batch::class, 'id')->where(function ($query) {
                    return $query->whereNot('status', '2');
                })
            ],
            'full_name' => 'required',
            'photo' => 'nullable|max:250|mimes:jpeg,png,jpg',
            'mobile_no' => 'nullable|numeric',

            'father_name' => 'required',
            'father_profession_id' => ['nullable', Rule::excludeIf(request('father_profession_id') == '0'), 'exists:App\Models\Profession,id'],
            'father_phone' => 'nullable|numeric',

            'mother_name' => 'required',
            'mother_profession_id' => ['nullable', Rule::excludeIf(request('mother_profession_id') == '0'), 'exists:App\Models\Profession,id'],
            'mother_phone' => 'nullable|numeric',

            'sibling' => 'array',
            'sibling.*.sibling_name' => ['nullable', 'required_unless:sibling.*.sibling_relation_id,0', 'exclude_if:sibling.*.sibling_name,null'],
            // 'sibling.*.sibling_relation_id' => ['nullable', 'required_with:sibling.*.sibling_name', 'exclude_if:sibling.*.sibling_name,null', 'not_in:0'],

            'permanent_division_id' => 'required|not_in:0|exists:App\Models\Division,id',
            'permanent_district_id' => 'required|not_in:0|exists:App\Models\District,id',
            'permanent_thana_id' => 'required|not_in:0|exists:App\Models\Thana,id',
            'permanent_post_office' => 'required',
            'permanent_village' => 'nullable',

            'present_address_is_same_as_permanent_address' => 'nullable|in:1',

            'present_division_id' => 'nullable|required_without:present_address_is_same_as_permanent_address|exclude_with:present_address_is_same_as_permanent_address|not_in:0|exists:App\Models\Division,id',
            'present_district_id' => 'nullable|required_without:present_address_is_same_as_permanent_address|exclude_with:present_address_is_same_as_permanent_address|not_in:0|exists:App\Models\District,id',
            'present_thana_id' => 'nullable|required_without:present_address_is_same_as_permanent_address|exclude_with:present_address_is_same_as_permanent_address|not_in:0|exists:App\Models\Thana,id',
            'present_post_office' => 'nullable|required_without:present_address_is_same_as_permanent_address',
            'present_village' => 'nullable',

            'ssc_division_id' => 'required|not_in:0|exists:App\Models\RecDivision,id',
            'ssc_board_id' => 'required|not_in:0|exists:App\Models\Board,id',
            'ssc_grade_id' => 'required|not_in:0|exists:App\Models\Grade,id',
            'ssc_result' => 'required',

            'hsc_division_id' => ['nullable', Rule::requiredIf(request()->hsc_board_id != '0' || request()->hsc_grade_id != '0' || request()->filled('hsc_result')), Rule::excludeIf(request()->hsc_division_id == '0' && request()->hsc_board_id == '0' && request()->hsc_grade_id == '0' && !request()->filled('hsc_result')), 'not_in:0', 'exists:App\Models\RecDivision,id'],
            'hsc_board_id' => ['nullable', Rule::requiredIf(request()->hsc_division_id != '0' || request()->hsc_grade_id != '0' || request()->filled('hsc_result')), Rule::excludeIf(request()->hsc_division_id == '0' && request()->hsc_board_id == '0' && request()->hsc_grade_id == '0' && !request()->filled('hsc_result')), 'not_in:0', 'exists:App\Models\Grade,id'],
            'hsc_grade_id' => ['nullable', Rule::requiredIf(request()->hsc_division_id != '0' || request()->hsc_board_id != '0' || request()->filled('hsc_result')), Rule::excludeIf(request()->hsc_division_id == '0' && request()->hsc_board_id == '0' && request()->hsc_grade_id == '0' && !request()->filled('hsc_result')), 'not_in:0', 'exists:App\Models\Grade,id'],
            'hsc_result' => ['nullable', Rule::requiredIf(request()->hsc_division_id != '0' || request()->hsc_board_id != '0' || request()->hsc_grade_id != '0')],

            'bru_id' => 'required|not_in:0|exists:App\Models\Bru,id',
            'height_feet' => ['nullable', 'required_with:height_inch'],
            'height_inch' => ['nullable', 'required_with:height_feet'],
            'religion_id' => ['required', 'not_in:0'],
            'other_skill_id' => 'nullable|array',
            'other_skill_id.*' => Rule::forEach(function ($value, $attribute) {
                return [
                    Rule::exists(Skill::class, 'id')->where('type', '2'),
                ];
            }),

            'sport_skill_id' => ['nullable', 'exclude_if:sport_skill_id,0', Rule::exists(Skill::class, 'id')->where('type', '1')],
            'sport_playing_level_id' => ['nullable', 'exclude_if:sport_playing_level_id,0', Rule::in(array_keys(Helper::skillLevel()))],
        ];
    }

    public function messages()
    {
        return [
            '*.not_in' => ':attribute field is required',
            'sibling.*.sibling_relation_id.not_in' => ':attribute field is required',
            'sibling.*.sibling_name.required_unless' => ':attribute field is required',
            '*.required' => ':attribute field is required',
            'present_post_office.required_without' => ':attribute field is required',
        ];
    }

    public function attributes()
    {
        return [
            'training_year_id' => 'training year',
            'batch_id' => 'batch',
            'father_name' => 'father\'s name',
            'father_profession_id' => 'father\'s profession',
            'mother_name' => 'mother\'s name',
            'mother_profession_id' => 'mother\'s profession',

            'sibling.*.sibling_name' => 'sibling name',
            'sibling.*.sibling_relation_id' => 'sibling relation',

            'permanent_division_id' => 'division',
            'permanent_district_id' => 'district',
            'permanent_thana_id' => 'thana',
            'permanent_post_office' => 'post office',

            'present_division_id' => 'division',
            'present_district_id' => 'district',
            'present_thana_id' => 'thana',
            'present_post_office' => 'post office',

            'ssc_division_id' => 'division',
            'ssc_board_id' => 'board',
            'ssc_grade_id' => 'grade',
            'ssc_result' => 'result',

            'hsc_division_id' => 'division',
            'hsc_board_id' => 'board',
            'hsc_grade_id' => 'grade',
            'hsc_result' => 'result',

            'bru_id' => 'bru',
            'height_feet' => 'height (feet)',
            'height_inch' => 'height (inch)',

            'religion_id' => 'religion'
        ];
    }

    public function withValidator($validator)
    {
        $rule = [
            'required',
            'not_in:0'
        ];

        $validator->sometimes('sibling.*.sibling_relation_id', 'exclude', function ($input, $item) {
            return blank($item->sibling_name) && $item->sibling_relation_id == 0;
        });
        $validator->sometimes('sibling.*.sibling_relation_id', $rule, function ($input, $item) {
            return filled($item->sibling_name);
        });

    }

    // protected function passedValidation()
    // {
    // }
}
