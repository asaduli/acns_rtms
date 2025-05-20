@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.GENERATE_COURSE_REPORT')
                </div>
            </div>
            <div class="portlet-body">
                {!! Form::open(['group' => 'form', 'url' => '', 'class' => 'form-horizontal', 'id' => 'submitForm']) !!}
                {!! Form::hidden('recruit_id', $recruitInfo->id, null, ['id' => 'recruitId']) !!}
                <div id="reportBody">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="text-center signal-center-style">@lang('label.ARTILLERY_CENTER_AND_SCHOOL')</div>
                            <div class="logo text-center">
                                <img src="{{ URL::to('/') }}/public/img/logo.png" alt="logo" height="150px" width="150px" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-offset-4 col-md-4">
                            <div class="text-center bold  margin-top-10">
                                <span class="signal-font-title">@lang('label.COURSE_REPORT_TITLE') </span>
                            </div>
                            <div class="text-center bold  margin-top-10">
                                <span class="signal-font-title">@lang('label.RECT_BATCH'):
                                    {{ $batchList[$recruitInfo->batch_id] }}</span>
                            </div>
                        </div>
                    </div>
                  {{-- Recruit Basic Info Start --}}
                      <div class="portlet-body">
                        <div class="row">
                            <div class="col-md-12 margin-top-20 duration-style">
                                <span class="text-left">@lang('label.DURATION'): &nbsp;&nbsp;&nbsp;&nbsp;</span><span
                                    class="signal-font-title">{{ Helper::printDate($batchDuration->initial_date) }}</span>&nbsp;&nbsp;&nbsp;&nbsp;
                                @lang('label.TO') &nbsp;&nbsp;&nbsp;&nbsp; <span
                                    class="signal-font-title">{{ Helper::printDate($batchDuration->termination_date) }}</span>
                            </div>
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-hover table-bordered">
                                        <tbody>
                                            <tr>
                                                <td>
                                                    @if (!empty($recruitInfo->army_no))
                                                    <span class="bold">@lang('label.CHEST_NO')</span>:
                                                    {{ $recruitInfo->army_no }}

                                                    @else
                                                    <span class="bold">@lang('label.RECRUIT_NO')</span>:
                                                    {{ $recruitInfo->recruit_no }}
                                                    @endif
                                                </td>
                                                <td class="text-left"><span
                                                        class="bold">@lang('label.RANK_RECT')/@lang('label.TRADE')</span>:
                                                    {{ !empty($recruitTradeInfo) ? $recruitTradeInfo->name : '' }}
                                                </td>
                                                <td class="text-left"><span class="bold">@lang('label.NAME')</span>:
                                                    {{ $recruitInfo->full_name }}</td>
                                            </tr>
                                            <tr>
                                                <td><span class="bold">@lang('label.DATE_OF_BIRTH')</span>:
                                                    {{ Helper::printDate($recruitInfo->date_of_birth) }}</td>
                                                <td class="text-left"><span class="bold">@lang('label.HEIGHT')</span>:
                                                    {{ $recruitInfo->height }} @lang('label.FEET')</td>
                                                <td class="text-left"><span class="bold">@lang('label.TRANSFERRED_UNIT')</span>:
                                                    {{ !empty($recruitUnitInfo->name) ? $recruitUnitInfo->name : __('label.N_A') }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                      </div>
                  {{--Recruit Basic Info End  --}}

                  {{-- Physical Fitness Start --}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6 margin-bottom-10">
                                        <span class="bold">1. </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span
                                            class="border-style-r2 bold">@lang('label.PHYSICAL_FITNESS').</span>
                                    </div>
                                </div>
                                <div class="table-responsive margin-left-r">
                                    <table class="table borderless">
                                        <tbody>
                                            <tr>
                                                <!--type 1-->
                                                <td>
                                                    <div class="margin-bottom-0">
                                                        <div class="mt-checkbox-inline">
                                                            <label>
                                                                A.&nbsp;&nbsp;&nbsp; <span
                                                                    class="bold">@lang('label.STANDARD'): </span>
                                                            </label>
                                                            @if (empty($recruitDataArr['physicalFitnessResultPercentage']))
                                                                 @lang('label.N_A')
                                                            @else
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['physicalFitnessResultPercentage'] == '1' ? 'checked' : '' }}
                                                                        disabled> @lang('label.GOOD')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['physicalFitnessResultPercentage'] == '2' ? 'checked' : '' }}
                                                                        disabled> @lang('label.SATISFACTORY')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['physicalFitnessResultPercentage'] == '3' ? 'checked' : '' }}
                                                                        disabled> @lang('label.NEED_DEVELOPMENT')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <!--type 2-->
                                                <td> B.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.REMARKS_TITLE_ONE'): </span>
                                                    {!! Form::text('pt[remark]', __('label.COURSE_REMARKS1_B'), ['id' => 'typeId2', 'size' => '50x2']) !!}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                  {{-- Physical Fitness End --}}

                  {{-- Drill Start --}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6 margin-bottom-10">
                                        <span class="bold">2. </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span
                                            class="border-style-r2 bold">@lang('label.DRILL').</span>
                                    </div>
                                </div>
                                <div class="table-responsive margin-left-r">
                                    <table class="table borderless">
                                        <tbody>
                                            <tr>
                                                <!--type 3-->
                                                <td>
                                                    <div class="margin-bottom-0">
                                                        <div class="mt-checkbox-inline">
                                                            <label>
                                                                A.&nbsp;&nbsp;&nbsp; <span
                                                                    class="bold">@lang('label.STANDARD'): </span>
                                                            </label>
                                                            @if (empty($recruitDataArr['drillResultPercentage']) )
                                                                  @lang('label.N_A')
                                                            @else
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['drillResultPercentage'] == '1' ? 'checked' : '' }}
                                                                        disabled> @lang('label.GOOD')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['drillResultPercentage'] == '2' ? 'checked' : '' }}
                                                                        disabled> @lang('label.SATISFACTORY')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['drillResultPercentage'] == '3' ? 'checked' : '' }}
                                                                        disabled> @lang('label.NEED_DEVELOPMENT')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <!--type 4 to type 9-->
                                                <td> B.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.REMARKS_IF_ANY')
                                                        :</span><br />
                                                    <div class="margin-left-r">
                                                        (1)&nbsp;&nbsp; <span>{!! Form::checkbox('drill[remarks][1]', '1', false, ['id' => 'type_4']) !!}
                                                            @lang('label.TITLE_one')</span><br />
                                                        (2)&nbsp;&nbsp;<span> {!! Form::checkbox('drill[remarks][2]', '2', false, ['id' => 'type_5']) !!}
                                                            @lang('label.TITLE_two')</span><br />
                                                        (3)&nbsp;&nbsp; <span>{!! Form::checkbox('drill[remarks][3]', '3', false, ['id' => 'type_6']) !!}
                                                            @lang('label.TITLE_three')</span><br />
                                                        (4)&nbsp;&nbsp; <span>{!! Form::checkbox('drill[remarks][4]', '4', false, ['id' => 'type_7']) !!}
                                                            @lang('label.TITLE_four')</span> :
                                                        <span id="textId"
                                                            style="display:none;">{!! Form::text('drill[text]', null, ['size' => '40x2', 'id' => 'type_8']) !!}</span><br />
                                                        (5)&nbsp;&nbsp; <span>{!! Form::checkbox('drill[remarks][5]', '5', false, ['id' => 'type_9']) !!}
                                                            @lang('label.TITLE_five')</span><br />
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                  {{-- Drill End --}}
                
                  {{-- Firing Start --}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6 margin-bottom-10">
                                        <span class="bold">3. </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span
                                            class="border-style-r2 bold">@lang('label.FIRING').</span>
                                    </div>
                                </div>
                                <div class="table-responsive margin-left-r">
                                    <table class="table borderless">
                                        <tbody>
                                            <tr>

                                                <td> A.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.SMALL_ARMS').
                                                    </span><br />
                                                    <!--type 10-->
                                                    <div class="margin-bottom-0">
                                                        <div class="mt-checkbox-inline">
                                                            <label>
                                                                <span
                                                                    class="margin-left-r">(1)&nbsp;&nbsp;&nbsp;</span><span
                                                                    class="bold">@lang('label.STANDARD'): </span>
                                                            </label>
                                                            @if (empty($recruitDataArr['firingSmallArmsResultPercentage']))
                                                               @lang('label.N_A')
                                                            @else
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['firingSmallArmsResultPercentage'] == '1' ? 'checked' : '' }}
                                                                        disabled> @lang('label.GOOD')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['firingSmallArmsResultPercentage'] == '2' ? 'checked' : '' }}
                                                                        disabled> @lang('label.SATISFACTORY')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['firingSmallArmsResultPercentage'] == '3' ? 'checked' : '' }}
                                                                        disabled> @lang('label.NEED_DEVELOPMENT')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <!--type 11-->
                                                    <span class="margin-left-r">(2)&nbsp;&nbsp;&nbsp;</span><span
                                                        class="bold">@lang('label.REMARKS_IF_ANY'):</span>
                                                    {!! Form::text('firing[small_remarks]', __('label.COURSE_REMARKS3_B'), ['id' => 'typeId11', 'size' => '50x2']) !!}

                                                </td>

                                            </tr>
                                            <tr>

                                                <td> B.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.GRENADE').
                                                    </span><br />
                                                    <!--type 12-->
                                                    <div class="margin-bottom-0">
                                                        <div class="mt-checkbox-inline">
                                                            <label>
                                                                <span
                                                                    class="margin-left-r">(1)&nbsp;&nbsp;&nbsp;</span><span
                                                                    class="bold">@lang('label.STANDARD'): </span>
                                                            </label>
                                                            @if (empty($recruitDataArr['grenadeFiringResultPercentage']))
                                                                  @lang('label.N_A')
                                                            @else
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['grenadeFiringResultPercentage'] == '1' ? 'checked' : '' }}
                                                                        disabled> @lang('label.GOOD')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['grenadeFiringResultPercentage'] == '2' ? 'checked' : '' }}
                                                                        disabled> @lang('label.SATISFACTORY')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['grenadeFiringResultPercentage'] == '3' ? 'checked' : '' }}
                                                                        disabled> @lang('label.NEED_DEVELOPMENT')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <!--type 13-->
                                                    <span class="margin-left-r">(2)&nbsp;&nbsp;&nbsp;</span><span
                                                        class="bold">@lang('label.REMARKS_IF_ANY'):</span>
                                                    {!! Form::text('firing[grenade_remarks]', __('label.COURSE_REMARKS3_B'), ['id' => 'typeId13', 'size' => '50x2']) !!}
                                                </td>

                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                  {{-- Firing End --}}

                  {{-- Assault Start --}}          
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6 margin-bottom-10">
                                        <span class="bold">4. </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span
                                            class="border-style-r2 bold">@lang('label.ASSAULT_COURSE').</span>
                                    </div>
                                </div>
                                <div class="table-responsive margin-left-r">
                                    <table class="table borderless">
                                        <tbody>
                                            <tr>
                                                <!--type 14-->
                                                <td>
                                                    <div class="margin-bottom-0">
                                                        <div class="mt-checkbox-inline">
                                                            <label>
                                                                A.&nbsp;&nbsp;&nbsp; <span
                                                                    class="bold">@lang('label.STANDARD'): </span>
                                                            </label>
                                                            @if (empty($recruitDataArr['assaultCourseResultPercentage']))
                                                               @lang('label.N_A')
                                                            @else
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['assaultCourseResultPercentage'] == '1' ? 'checked' : '' }}
                                                                        disabled> @lang('label.GOOD')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['assaultCourseResultPercentage'] == '2' ? 'checked' : '' }}
                                                                        disabled> @lang('label.SATISFACTORY')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['assaultCourseResultPercentage'] == '3' ? 'checked' : '' }}
                                                                        disabled> @lang('label.NEED_DEVELOPMENT')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <!--type 15-->
                                                <td> B.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.REMARKS_TITLE_FOUR') :</span>
                                                    {!! Form::text('assault[remarks]', __('label.COURSE_REMARKS4_B'), ['id' => 'typeId15', 'size' => '50x2']) !!}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                  {{-- Assault End --}}
 
                  {{--Beyonet Fighting Start  --}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6 margin-bottom-10">
                                        <span class="bold">5. </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span
                                            class="border-style-r2 bold">@lang('label.BAYONET_FIGHTING').</span><br /><br />
                                        <!--type 16 and 17-->
                                        <span class="margin-left-r">@lang('label.FINISH_MINUTE')
                                            {{ !empty($recruitDataArr['bayonetFightingArr']['own_minute'][$recruitInfo->id]) ? $recruitDataArr['bayonetFightingArr']['own_minute'][$recruitInfo->id] : 0 }}
                                            @lang('label.MINUTE').
                                            {{ !empty($recruitDataArr['bayonetFightingArr']['first_position_minute']) ? $recruitDataArr['bayonetFightingArr']['first_position_minute'] : 0 }}
                                            @lang('label.1ST_PLACE_OCCUPATION') </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                  {{-- Beyonet Fighting End --}}

                  {{-- BMR Start --}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6 margin-bottom-10">
                                        <span class="bold">6. </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span
                                            class="border-style-r2 bold">@lang('label.MAP_STRUCTURE').</span>
                                    </div>
                                </div>
                                <div class="table-responsive margin-left-r">
                                    <table class="table borderless">

                                        <tbody>
                                            <tr>
                                                <!--type 1-->
                                                <td>
                                                    <div class="margin-bottom-0">
                                                        <div class="mt-checkbox-inline">
                                                            <label>
                                                                A.&nbsp;&nbsp;&nbsp; <span
                                                                    class="bold">@lang('label.WRITTEN'): </span>
                                                            </label>
                                                            &nbsp;&nbsp;&nbsp;

                                                            @if (empty($recruitDataArr['bmrWrittenPercentage']))
                                                                @lang('label.N_A')
                                                            @else
                                                                @lang('label.PASS')
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['bmrWrittenPercentage'] == '1' ? 'checked' : '' }}
                                                                        disabled>
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                @lang('label.FAIL')
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['bmrWrittenPercentage'] == '2' ? 'checked' : '' }}
                                                                        disabled>
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                            @endif

                                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Obtained Marks: {{ $recruitDataArr['bmrWrittenPercentage'] }}
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>


                                            <tr>
                                                <!--type 1-->
                                                <td>
                                                    <div class="margin-bottom-0">
                                                        <div class="mt-checkbox-inline">
                                                            <label>
                                                                B.&nbsp;&nbsp;&nbsp; <span
                                                                    class="bold">@lang('label.PRACTICAL'): </span>
                                                            </label>

                                                            &nbsp;&nbsp;&nbsp;
                                                            @if (empty($recruitDataArr['bmrPracticalPercentage']))
                                                                @lang('label.N_A')
                                                            @else
                                                                @lang('label.PASS')
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['bmrPracticalPercentage'] == '1' ? 'checked' : '' }}
                                                                        disabled>
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                {{-- <span class="course-report-breck-sl">&#47;</span> --}}

                                                                @lang('label.FAIL')
                                                                <label class="mt-checkbox">

                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['bmrPracticalPercentage'] == '2' ? 'checked' : '' }}
                                                                        disabled>
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>


                                                            @endif

                                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Obtained Marks: {{ $recruitDataArr['bmrPracticalPercentage'] }}
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <!--type 29-->
                                                <td> C.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.REMARKS_IF_ANY'): </span>
                                                    {!! Form::text('bmr[remarks]', __('label.REMARKS_FOR_BMR'), ['id' => 'bmrRemarks', 'size' => '60x2']) !!}
                                                </td>
                                            </tr>

                                        </tbody>


                                    </table>
                                </div>
                            </div>
                        </div>
                  {{-- BMR End --}}

                  {{-- Boxing Start --}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6 margin-bottom-10">
                                        <span class="bold">7. </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span
                                            class="border-style-r2 bold">@lang('label.BOXING_KARATE').</span>
                                    </div>
                                </div>
                                <div class="table-responsive margin-left-r">
                                    <table class="table borderless">
                                        <tbody>
                                            <tr>
                                                <!--type 22-->
                                                <td>
                                                        <div class="margin-bottom-0">
                                                            <div class="mt-checkbox-inline">
                                                                <label>
                                                                    A.&nbsp;&nbsp;&nbsp; <span
                                                                        class="bold">@lang('label.PHYSICAL_FITNESS'):  <span class="text-danger">*</span>  </span>
                                                                </label>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox" name="boxing[physical_fitness]" value="1"> @lang('label.GOOD')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox" name="boxing[physical_fitness]" value="2"> @lang('label.SATISFACTORY')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox" name="boxing[physical_fitness]" value="3"> @lang('label.NEED_DEVELOPMENT')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>

                                                            </div>
                                                        </div>
                                                 
                                                </td>
                                                <!--type 23-->
                                                <td>

                                                        <div class="margin-bottom-0">
                                                            <div class="mt-checkbox-inline">
                                                                <label>
                                                                    B.&nbsp;&nbsp;&nbsp; <span
                                                                        class="bold">@lang('label.MENTAL_COURAGE'):  <span class="text-danger">*</span> </span>
                                                                </label>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"  name="boxing[mental_courage]" value="1"> @lang('label.GOOD')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"  name="boxing[mental_courage]" value="2" > @lang('label.SATISFACTORY')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox" name="boxing[mental_courage]" value="3"> @lang('label.NEED_DEVELOPMENT')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>

                                                            </div>
                                                        </div>
                                                
                                                </td>
                                            </tr>
                                            <tr>
                                                <!--type 24-->
                                                <td>
                                                  
                                                        <div class="margin-bottom-0">
                                                            <div class="mt-checkbox-inline">
                                                                <label>
                                                                    C.&nbsp;&nbsp;&nbsp; <span
                                                                        class="bold">@lang('label.RESULT'):  <span class="text-danger">*</span>  </span>
                                                                </label>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox" name="boxing[result]" value="1"> @lang('label.WINNER')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox" name="boxing[result]" value="2"> @lang('label.VANQUISHED')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                   
                                                </td>
                                                <!--type 25-->
                                                <td>
                                                        <div class="margin-bottom-0">
                                                            <div class="mt-checkbox-inline">
                                                                <label>
                                                                    D.&nbsp;&nbsp;&nbsp; <span
                                                                        class="bold">@lang('label.OVERALL_STANDARD'):  <span class="text-danger">*</span> </span>
                                                                </label>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox" name="boxing[overall_standard]" value="1"> @lang('label.GOOD')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox" name="boxing[overall_standard]" value="2"> @lang('label.SATISFACTORY')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox" name="boxing[overall_standard]" value="3" > @lang('label.NEED_DEVELOPMENT')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                   
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                  {{-- Boxing End --}}

                  <!--final result-->
                        {{-- <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6 margin-bottom-10">
                                        <span class="bold">8. </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span
                                            class="border-style-r2 bold">@lang('label.FINAL_RESULT').</span>
                                    </div>
                                </div>
                                <div class="table-responsive margin-left-r">
                                    <table class="table borderless">
                                        <tbody>
                                            <tr>
                                                <!--type 26 & 27-->
                                                <td> A.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.RESULT'): </span>
                                                    {{ Helper::mapReadingBmrGrade($recruitDataArr['finalResultParcentage']) }}
                                                </td>
                                                <!--type 28-->
                                                <td> B.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.OBTAINED_NUMBER'): </span>
                                                    {{ Helper::numberformat($recruitDataArr['finalResultParcentage']) }}@lang('label.PARCENTAGE')
                                                </td>
                                            </tr>
                                            <tr>
                                                <!--type 29-->
                                                <td> C.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.REMARKS_TITLE_FIVE'): </span>
                                                    {!! Form::text('final_result[val_4]', __('label.COURSE_REMARKS8_C'), ['id' => 'typeId29', 'size' => '60x2']) !!}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div> --}}
                  <!--end final result-->

                  {{-- General Military Training Start --}}

                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6 margin-bottom-10">
                                        <span class="bold">8</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span
                                            class="border-style-r2 bold">@lang('label.GENERAL_MILITARY_TRAINING').</span>
                                    </div>
                                </div>
                                <div class="table-responsive margin-left-r">
                                    <table class="table borderless">
                                        <tbody>
                                            <tr>
                                                <!--type 1-->
                                                <td>
                                                    <div class="margin-bottom-0">
                                                        <div class="mt-checkbox-inline">
                                                            <label>
                                                                A.&nbsp;&nbsp;&nbsp; <span
                                                                    class="bold">@lang('label.WRITTEN'): </span>
                                                            </label>
                                                            &nbsp;&nbsp;&nbsp;

                                                            <!-- START::ARPITA -->
                                                            @if (empty($recruitDataArr['gmtWrittenPercentage']))
                                                                @lang('label.N_A')
                                                            @else
                                                                @lang('label.PASS')
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['gmtWrittenPercentage'] == '1' ? 'checked' : '' }}
                                                                        disabled>
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                @lang('label.FAIL')
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['gmtWrittenPercentage'] == '2' ? 'checked' : '' }}
                                                                        disabled>
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                            @endif

                                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Obtained Marks: {{ $recruitDataArr['gmtWrittenPercentage'] }}

                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>


                                            <tr>
                                                <!--type 1-->
                                                <td>
                                                    <div class="margin-bottom-0">
                                                        <div class="mt-checkbox-inline">
                                                            <label>
                                                                B.&nbsp;&nbsp;&nbsp; <span
                                                                    class="bold">@lang('label.PRACTICAL'): </span>
                                                            </label>

                                                            &nbsp;&nbsp;&nbsp;
                                                            @if (empty($recruitDataArr['gmtPracticalPercentage']))
                                                                @lang('label.N_A')
                                                            @else
                                                                @lang('label.PASS')
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['gmtPracticalPercentage'] == '1' ? 'checked' : '' }}
                                                                        disabled>
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                {{-- <span class="course-report-breck-sl">&#47;</span> --}}

                                                                @lang('label.FAIL')
                                                                <label class="mt-checkbox">

                                                                    <input type="checkbox"
                                                                        {{ $recruitDataArr['gmtPracticalPercentage'] == '2' ? 'checked' : '' }}
                                                                        disabled>
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>

                                                            @endif

                                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Obtained Marks: {{ $recruitDataArr['gmtPracticalPercentage'] }}
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <!--type 29-->
                                                <td> C.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.REMARKS_IF_ANY'): </span>
                                                    {!! Form::text('gmt[remarks]', __('label.REMARKS_FOR_GMT'), ['id' => 'gmtRemarks', 'size' => '60x2']) !!}
                                                </td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                  {{-- General Military Training End --}}

                  {{-- Academic Result Start --}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6 margin-bottom-10">
                                        <span class="bold">9. </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span
                                            class="border-style-r2 bold">@lang('label.ACADEMIC').</span>
                                    </div>
                                </div>
                                <div class="table-responsive margin-left-r">
                                    <table class="table table-hover table-bordered">
                                        <thead>
                                            <tr>
                                                <th>@lang('label.DESCRIPTION')</th>
                                                <th>@lang('label.EXAM')</th>
                                                <th>@lang('label.YEAR_ACHIVEMENT')</th>
                                                <th>@lang('label.DIVISION')</th>
                                                <th>@lang('label.RESULT')</th>
                                                <th>@lang('label.REMARKS')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (!$educationLevelArr->isEmpty())
                                                <?php $i = 0; ?>

                                                <td rowspan="{{ count($educationLevelArr) }}" class="vcenter">@lang('label.ADMISSION_TIME')</td>
                                                @foreach ($educationLevelArr as $target)
                                                    <?php
                                                    if ($i > 0) {
                                                        echo '<tr>';
                                                    }
                                                    ?>
                                                    <td>{{ $target->academic_name }} </td>
                                                    <td> {{ $target->year_achivement }} </td>
                                                    <td>{{ helper::eduDivision($target->division) }} </td>
                                                    <td>{{ $target->grade }} ({{ $target->result }})</td>
                                                    <td>{{ !empty($target->remarks) ? $target->remarks : 'Nill' }}</td>
                                                    </tr>
                                                    <?php $i++; ?>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="6">@lang('label.NO_DATA_FOUND')</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                  {{-- Academic Result End --}}

                  {{-- Character Evaluation Start --}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6 margin-bottom-10">
                                        <span class="bold">10. </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span
                                            class="border-style-r2 bold">@lang('label.SPECIAL_OBSERVATION').</span>
                                    </div>
                                </div>
                                <div class="table-responsive margin-left-r">
                                    <table class="table borderless">
                                        <tbody>
                                            <tr>
                                                <!--type 30-->
                                                <td> A.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.LOYALTY'): </span>
                                                    {!! Form::select('character[loyalty]', $characterValueArr, null, ['class' => '', 'id' => 'typeId30']) !!}
                                                </td>
                                            </tr>
                                            <tr>
                                                <!--type 31-->
                                                <td> B.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.HONESTY'): </span>
                                                    {!! Form::select('character[honesty]', $characterValueArr, null, ['class' => '', 'id' => 'typeId31']) !!}
                                                </td>
                                            </tr>
                                            <tr>
                                                <!--type 32-->
                                                <td> C.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.DISCIPLINE'): </span>
                                                    {!! Form::select('character[discipline]', $characterValueArr, null, ['class' => '', 'id' => 'typeId32']) !!}
                                                </td>
                                            </tr>
                                            <tr>
                                                <!--type 33-->
                                                <td> D.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.RELIABILITY'): </span>
                                                    {!! Form::select('character[reliability]', $characterValueArr, null, ['class' => '', 'id' => 'typeId33']) !!}
                                                </td>
                                            </tr>
                                            <tr>
                                                <!--type 34-->
                                                <td> E.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.SPONTANEITY'): </span>
                                                    {!! Form::select('character[spontaneity]', $characterValueArr, null, ['class' => '', 'id' => 'typeId34']) !!}
                                                </td>
                                            </tr>
                                            <tr>
                                                <!--type 35-->
                                                <td> F.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.RELATIONSHIPS_WITH_CO_WORKERS'): </span>
                                                    {!! Form::select('character[co_operation]', $characterValueArr, null, ['class' => '', 'id' => 'typeId35']) !!}
                                                </td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                  {{-- Character Evaluation End --}}

                  {{-- Sports & Other Skill Start --}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6 margin-bottom-10">
                                        <span class="bold">11. </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span
                                            class="border-style-r2 bold">@lang('label.SPORTS_EXPERTNESS').</span>
                                    </div>
                                </div>
                                <div class="table-responsive margin-left-r">
                                    <table class="table borderless">
                                        <tbody>
                                            @if (!$recruitDataArr['rectSkill']->isEmpty())
                                                <?php $i = 0; ?>
                                                @foreach ($recruitDataArr['rectSkill'] as $item)
                                                    <tr>
                                                        <td>{{ $upperCaseAlpArr[$i++] }}.&nbsp;&nbsp;&nbsp;
                                                            {{ $item->skill }}.
                                                @endforeach
                                                </td>
                                                </tr>
                                            @else
                                                <tr>
                                                    <td>@lang('label.N_A')</td>
                                                </tr>
                                            @endif

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                  {{-- Sports & Other Skill End --}}

                  {{-- Special Skills Start --}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12 margin-bottom-10">
                                        <span class="bold">12. </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span
                                            class="border-style-r2 bold">@lang('label.SIGNIFICANT_SPECIAL_INDIVIDUALISM').</span>
                                    </div>
                                </div>
                                <div class="table-responsive margin-left-r">
                                    <table class="table borderless">
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <!--type 50 to 59-->
                                                    <div class="field_wrapper">
                                                        A.&nbsp;&nbsp; {!! Form::text('specialist[val_1]', __('label.COURSE_REMARKS12_A'), ['size' => '110x2', 'id' => 'typeId50']) !!}
                                                        <a href="javascript:void(0);" class="add_button tooltips"
                                                            title="Add field"> <span
                                                                class="btn btn-circle green-haze">@lang('label.ADD')</span></a><br />
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                  {{-- Special Skill End --}}

                  {{-- Overall Evaluation Start --}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12 margin-bottom-10">
                                        <span class="bold">13. </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span
                                            class="border-style-r2 bold">@lang('label.OVERALL_EVALUATION').</span>
                                    </div>
                                </div>
                                <div class="table-responsive margin-left-r">
                                    <table class="table borderless">
                                        <tbody>
                                            <tr>
                                                <td>
                                                    {!! Form::textarea('overall_evaluation', __('label.COURSE_REMARKS13'), ['id' => 'typeId60', 'size' => '60x5']) !!}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                  {{-- Overall Evaluation End --}}
 
                  {{-- Final Result Start --}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6 margin-bottom-10">
                                        <span class="bold">14. </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span
                                            class="border-style-r2 bold">@lang('label.FINAL_RESULT').</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="table-responsive margin-left-r">
                                            <table class="table table-hover table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center">@lang('label.EARNED_POSITION')</th>
                                                        <th class="text-center">@lang('label.TOTAL_RECRUIT')</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="text-center">
                                                            {{ $recruitDataArr['rectPosition'] }}
                                                        </td>
                                                        <td class="text-center">
                                                            {{ $recruitDataArr['totalRect'] }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                  {{-- Final Result End --}}

                  {{-- Signature Start --}}
                        <div class="row margin-top-20">
                            <div class="col-md-12">
                                <div class="table-responsive margin-left-r">
                                    <table class="table borderless">
                                        <tbody>
                                            <tr>
                                                <td class="text-center col-md-4 col-md-offset-4">
                                                    <div class="border-top-style col-md-offset-2 col-md-6">
                                                        <span>@lang('label.OIC_COY')</span>
                                                    </div>
                                                </td>
                                                <td class="text-center col-md-4">
                                                    <div class="border-top-style col-md-offset-2 col-md-6">
                                                        <span>@lang('label.HEAD_TEACHER')</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="table-responsive margin-left-r">
                                    <table class="table borderless">
                                        <tbody>
                                            <tr>
                                                <td class="text-center col-md-4 col-md-offset-4">
                                                    <span class="">@lang('label.DATE'):
                                                    </span><span>_____________________</span>
                                                </td>
                                             
                                                <td class="text-center col-md-4">
                                                    <span class="margin-right-style">@lang('label.DATE'):
                                                    </span></span><span>________________________</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                  {{-- Signature End --}}

                  {{-- Submit Start --}}
                        <div class="row">
                            <input type="hidden" name="status" id="statusId" value="" />
                            <div class="col-md-offset-4 col-md-8">
                                <button class="button-submit btn btn-circle green" data-save="2" type="submit">
                                    <i class="fa fa-check"></i> @lang('label.SAVE_AS_DRAFT')
                                </button>
                                <button class="button-submit-final btn btn-circle red" data-final="3" type="submit">
                                    <i class="fa fa-check"></i> @lang('label.SAVE_AND_FINALIZED')
                                </button>
                                <a class="btn btn-circle default" href="javascript:history.back()">
                                    <i class="fa fa-check"></i> @lang('label.CANCEL')
                                </a>
                            </div>
                        </div>
                  {{-- Submit End --}}

                    </div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
    <script type="text/javascript">
        //    type_4_4 hide and show
        $(document).ready(function() {
            $('#type_7').change(function() {
                if (this.checked) {
                    $('#textId').show('slow');
                    $('#type_8').val("@lang('label.COURSE_REMARKS2_B')");
                } else {
                    $('#textId').hide('slow');
                    $('#type_8').val('');
                }
            });
        });
        //    multiple input fields
        $(document).ready(function() {

             // the selector will match all input controls of type :checkbox
            // and attach a click event handler 
            $("input:checkbox").on('click', function() {
                // in the handler, 'this' refers to the box clicked on
                $(`input:checkbox[name='${this.getAttribute("name")}']`).not(this).prop('checked', false)

            });


            var upperCaseAlp = ["AA", "A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L", "M", "N", "O",
                "P", "Q", "R", "S", "T", "U", "V", "W", "X", "Y", "Z"
            ];


            var maxField = 20; //Input fields increment limitation
            var addButton = $('.add_button'); //Add button selector
            var wrapper = $('.field_wrapper'); //Input field wrapper
            var fieldHTML = ''; //New input field html
            var x = 1; //Initial field counter is 1

            //Once add button is clicked
            $(addButton).click(function() {
                //Check maximum number of input fields
                if (x < maxField) {
                    x++; //Increment field counter
                    var field = '<br/><div><span id="test"></span>' + upperCaseAlp[x] +
                        '.&nbsp;&nbsp;&nbsp;<input type="text" name="specialist[val_' + x +
                        ']" size="110x2" value="@lang('label.COURSE_REMARKS12_A')"/><a href="javascript:void(0);" class="remove_button">&nbsp;<span class="btn btn-circle red">Remove</span></a></div>';
                    fieldHTML = field;
                    $(wrapper).append(fieldHTML); //Add field html

                }
            });

            //Once remove button is clicked
            $(wrapper).on('click', '.remove_button', function(e) {
                e.preventDefault();
                $(this).parent('div').remove(); //Remove field html
                x--; //Decrement field counter
            });
            });


        // from submit start
        $(document).on('click', '.button-submit,.button-submit-final', function(e) {
            e.preventDefault();
            var formSave = $(this).data('save');
            var formFinalSave = $(this).data('final');
            if (formSave == 2) {
                $('#statusId').val(formSave);
            } else {
                $('#statusId').val(formFinalSave);
            }

            var form_data = new FormData($('#submitForm')[0]);
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null,
            };
            if (formFinalSave == 3) { // start if
                swal({
                    title: "@lang('label.FINALIZED_SAVE_MSG')",
                    text: "@lang('label.FINALIZED_SAVE_MSG_ALERT')",
                    type: 'warning',
                    html: true,
                    showCancelButton: true,
                    confirmButtonColor: '#DD6B55',
                    confirmButtonText: 'Yes, confirm',
                    cancelButtonText: 'No, Cancel',
                    closeOnConfirm: true,
                    closeOnCancel: true
                }, function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            url: "{{ URL::to('courseReport/reportGenerate/save') }}",
                            type: "POST",
                            datatype: 'json',
                            cache: false,
                            contentType: false,
                            processData: false,
                            data: form_data,
                            success: function(res) {
                                toastr.success(res, 'Course Report Generate Successfully',
                                    options);
                                    setTimeout(() => {
                                        window.location.replace(document.referrer); 
                                                        // history.back();
                                                        //  location.reload();                                  

                                                   }, 700);
                                // window.location = "{{ URL::to('courseReport') }}";
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON.message;
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value[0] + '</li>';
                                    });
                                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.message, 'Error', options);
                                } else {
                                    toastr.error('Something went wrong', 'Error', options);
                                }
                                App.unblockUI();
                            }
                        });
                    }

                });

                //endif
            } else { //else if
                swal({
                    title: 'Are you sure?',
                    type: 'warning',
                    html: true,
                    showCancelButton: true,
                    confirmButtonColor: '#DD6B55',
                    confirmButtonText: 'Yes, Save',
                    cancelButtonText: 'No, Cancel',
                    closeOnConfirm: true,
                    closeOnCancel: true
                }, function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            url: "{{ URL::to('courseReport/reportGenerate/save') }}",
                            type: "POST",
                            datatype: 'json',
                            cache: false,
                            contentType: false,
                            processData: false,
                            data: form_data,
                            success: function(res) {
                                toastr.success(res, 'Course Report Generate Successfully',
                                    options);
                                    setTimeout(() => {
                                        window.location.replace(document.referrer); 
                                                        // history.back();
                                                        //  location.reload();                                  

                                                   }, 700);
                                // window.location = "{{ URL::to('courseReport') }}";
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON.message;
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value[0] + '</li>';
                                    });
                                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.message, 'Error', options);
                                } else {
                                    toastr.error('Something went wrong', 'Error', options);
                                }
                                App.unblockUI();
                            }
                        });
                    }

                });
            }
            //endif

        });

        //end form submit
    </script>
@stop
