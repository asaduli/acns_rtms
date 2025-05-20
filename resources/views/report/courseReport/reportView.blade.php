@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.VIEW_COURSE_REPORT')
                </div>
                <div class="actions">
                    <?php $oparator = count($_GET) ? '&' : '?'; ?>
                    <a class="btn btn-md green-seagreen vcenter" target="_blank" href="{!! URL::full() . $oparator . 'view=print' !!}">
                        <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i> </span>
                    </a>
                    <a class="btn btn-warning vcenter" href="{!! URL::full() . $oparator . 'view=pdf' !!}">
                        <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i class="fa fa-file-pdf-o"></i></span>
                    </a>
                    <a class="btn btn-primary vcenter" href="{{ url('courseReport/docxDownload/' . $recruitInfo->id) }}">
                        <span class="tooltips" title="@lang('label.DOCX')">
                            <i class="fa fa-file-word-o"></i></span>
                    </a>
                </div>
            </div>
            <div class="portlet-body">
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
                                                            <span class="bold">@lang('label.CHEST_NO'): {{ $recruitInfo->army_no }}</span>
                                                        @else
                                                            <span class="bold">@lang('label.RECRUIT_NO'):
                                                                {{ $recruitInfo->recruit_no }}</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-left"><span
                                                            class="bold">@lang('label.RANK_RECT')/@lang('label.TRADE'):
                                                            {{ !empty($recruitTradeInfo) ? $recruitTradeInfo->name : '' }}</span>
                                                    </td>
                                                    <td class="text-left"><span class="bold">@lang('label.NAME'):
                                                            {{ $recruitInfo->full_name }}</span></td>
                                                </tr>
                                                <tr>
                                                    <td><span class="bold">@lang('label.DATE_OF_BIRTH'):
                                                            {{ Helper::printDate($recruitInfo->date_of_birth) }}</span></td>
                                                    <td class="text-left"><span class="bold">@lang('label.HEIGHT'):
                                                            {{ $recruitInfo->height }} @lang('label.FEET')</span></td>
                                                    <td class="text-left"><span class="bold">@lang('label.TRANSFERRED_UNIT'):
                                                        {{ !empty($recruitUnitInfo->name) ? $recruitUnitInfo->name : __('label.N_A') }}</span>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                        </div>
                    {{-- End Recruit Basic Info --}}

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
                                                <div class="form-group margin-bottom-0">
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
                                            <td> B.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.REMARKS_TITLE_ONE'):
                                                </span>{{ !empty($targetArr->pt->remark) ? $targetArr->pt->remark . '.' : __('label.N_A') }}
                                            </td>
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
                                                    <div class="form-group margin-bottom-0">
                                                        <div class="mt-checkbox-inline">
                                                            <label>
                                                                A.&nbsp;&nbsp;&nbsp; <span
                                                                    class="bold">@lang('label.STANDARD'): </span>
                                                            </label>
                                                            @if (empty($recruitDataArr['drillResultPercentage']))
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
                                                        <?php
                                                        $sl = 1;
                                                        ?>
                                                        @if (!empty($targetArr->drill->remarks))
                                                            @foreach ($targetArr->drill->remarks as $item)
                                                            @if(!empty($item))
                                                                ({{ $sl++ }})
                                                                &nbsp;{{ !empty($item) ? $drillArr[$item].(isset($targetArr->drill->text)? " : {$targetArr->drill->text}" :'')  :''}}<br />

                                                            @endif    
                                                            @endforeach
                                                        @else
                                                            @lang('label.N_A')
                                                        @endif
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
                                                        <div class="form-group margin-bottom-0">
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
                                                        @if (!empty($targetArr->firing->small_remarks))
                                                            {{ $targetArr->firing->small_remarks }}.
                                                        @else
                                                            @lang('label.N_A')
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td> B.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.GRENADE').
                                                        </span><br />
                                                        <!--type 12-->
                                                        <div class="form-group margin-bottom-0">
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
                                                        @if (!empty($targetArr->firing->grenade_remarks))
                                                            {{ $targetArr->firing->grenade_remarks }}.
                                                        @else
                                                            @lang('label.N_A')
                                                        @endif
                                                    </td>

                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                    {{-- Firing End --}}

                    {{-- Assault Course Start --}}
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
                                                    <div class="form-group margin-bottom-0">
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
                                                <td> B.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.REMARKS_IF_ANY'): </span>
                                                    @if (!empty($targetArr->assault->remarks))
                                                        {{ $targetArr->assault->remarks }}.
                                                    @else
                                                        @lang('label.N_A')
                                                    @endif
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    {{-- Assault Course End --}}

                    {{-- Beyonet Fighting Start --}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6 margin-bottom-10">
                                        <span class="bold">5. </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span
                                            class="border-style-r2 bold">@lang('label.BAYONET_FIGHTING').</span><br /><br />
                                        <!--type 16 and 17-->
                                        <span class="margin-left-r">@lang('label.FINISH_MINUTE') <span
                                                class="bold">{{ !empty($recruitDataArr['bayonetFightingArr']['own_minute'][$recruitInfo->id]) ? $recruitDataArr['bayonetFightingArr']['own_minute'][$recruitInfo->id] : 0 }}</span>
                                            @lang('label.MINUTE').
                                            <span
                                                class="bold">{{ !empty($recruitDataArr['bayonetFightingArr']['first_position_minute']) ? $recruitDataArr['bayonetFightingArr']['first_position_minute'] : 0 }}</span>
                                            @lang('label.1ST_PLACE_OCCUPATION') </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    {{-- Beyonet Fighting End --}}

                    {{-- MAP Structure Start (BMR) --}}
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
                                        {{-- <tbody>
                                        <tr>
                                            <!--type 18 & 19-->
                                            <td> A.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.FINAL_EXAM_RESULT'): </span>{{$recruitDataArr['mapReadingBmrResult']}}.</td>
                                        </tr>
                                        <tr>
                                            <!--type 20-->
                                            <td> B.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.OBTAINED_NUMBER'): </span>
                                                {{!empty($recruitDataArr['mapReadingBmrPercent'])?helper::numberformat($recruitDataArr['mapReadingBmrPercent']):0}}@lang('label.PARCENTAGE').
                                            </td>
                                        </tr>
                                        <tr>
                                            <!--type 21-->
                                            <td> C.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.POSITION'): </span>
                                                {{$recruitDataArr['bmrRecruitPosition']}}.
                                            </td>
                                        </tr>

                                    </tbody> --}}



                                        {{-- New BMR Start --}}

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

                                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Obtained Marks:
                                                            {{ $recruitDataArr['bmrWrittenPercentage'] }}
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

                                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Obtained Marks:
                                                            {{ $recruitDataArr['bmrPracticalPercentage'] }}
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <!--type 29-->
                                                <td>
                                                    <label>
                                                        C.&nbsp;&nbsp;&nbsp; <span
                                                            class="bold">@lang('label.REMARKS_IF_ANY'): </span>
                                                    </label>

                                                    &nbsp;&nbsp;&nbsp;
                                                    @if (!empty($targetArr->bmr->remarks))
                                                        {{ $targetArr->bmr->remarks }}.
                                                    @else
                                                        @lang('label.N_A')
                                                    @endif
                                                </td>
                                            </tr>

                                        </tbody>


                                        {{-- New BMR End --}}




                                    </table>
                                    </table>
                                </div>
                            </div>
                        </div>
                    {{-- Map Structure End (BMR) --}}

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
                                                    @if (!empty($targetArr->boxing->physical_fitness))
                                                        <div class="form-group margin-bottom-0">
                                                            <div class="mt-checkbox-inline">
                                                                <label>
                                                                    A.&nbsp;&nbsp;&nbsp; <span
                                                                        class="bold">@lang('label.PHYSICAL_FITNESS'): </span>
                                                                </label>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                    {{  isset($targetArr->boxing->physical_fitness) && ($targetArr->boxing->physical_fitness == '1') ?  'checked' : ''  }}
                                                                        disabled> @lang('label.GOOD')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                    {{  isset($targetArr->boxing->physical_fitness) && ($targetArr->boxing->physical_fitness == '2') ?  'checked' : ''  }}
                                                                        disabled> @lang('label.SATISFACTORY')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                    {{  isset($targetArr->boxing->physical_fitness) && ($targetArr->boxing->physical_fitness == '3') ?  'checked' : ''  }}
                                                                        disabled> @lang('label.NEED_DEVELOPMENT')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>

                                                            </div>
                                                        </div>
                                                    @else
                                                        A.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.PHYSICAL_FITNESS'):
                                                        </span>
                                                        @lang('label.N_A').
                                                    @endif
                                                </td>
                                                <!--type 23-->
                                                <td>
                                                    @if (!empty($targetArr->boxing->mental_courage))
                                                        <div class="form-group margin-bottom-0">
                                                            <div class="mt-checkbox-inline">
                                                                <label>
                                                                    B.&nbsp;&nbsp;&nbsp; <span
                                                                        class="bold">@lang('label.MENTAL_COURAGE'):</span>
                                                                </label>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                    {{  isset($targetArr->boxing->mental_courage) && ($targetArr->boxing->mental_courage == '1') ?  'checked' : ''  }}
                                                                        disabled> @lang('label.GOOD')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                    {{  isset($targetArr->boxing->mental_courage) && ($targetArr->boxing->mental_courage == '2') ?  'checked' : ''  }}
                                                                        disabled> @lang('label.SATISFACTORY')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                    {{  isset($targetArr->boxing->mental_courage) && ($targetArr->boxing->mental_courage == '3') ?  'checked' : ''  }}
                                                                        disabled> @lang('label.NEED_DEVELOPMENT')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>

                                                            </div>
                                                        </div>
                                                    @else
                                                        B.&nbsp;&nbsp;&nbsp; <span
                                                            class="bold">@lang('label.MENTAL_COURAGE'):</span>
                                                        @lang('label.N_A').
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <!--type 24-->
                                                <td>
                                                    @if (!empty($targetArr->boxing->result))
                                                        <div class="form-group margin-bottom-0">
                                                            <div class="mt-checkbox-inline">
                                                                <label>
                                                                    C.&nbsp;&nbsp;&nbsp; <span
                                                                        class="bold">@lang('label.RESULT'): </span>
                                                                </label>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                    {{  isset($targetArr->boxing->result) && ($targetArr->boxing->result == '1') ?  'checked' : ''  }}
                                                                        disabled> @lang('label.WINNER')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                    {{  isset($targetArr->boxing->result) && ($targetArr->boxing->result == '2') ?  'checked' : ''  }}
                                                                        disabled> @lang('label.VANQUISHED')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    @else
                                                        C.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.RESULT'):
                                                        </span>
                                                        @lang('label.N_A').
                                                    @endif
                                                </td>
                                                <!--type 25-->
                                                <td>
                                                    @if (!empty($targetArr->boxing->overall_standard))
                                                        <div class="form-group margin-bottom-0">
                                                            <div class="mt-checkbox-inline">
                                                                <label>
                                                                    D.&nbsp;&nbsp;&nbsp; <span
                                                                        class="bold">@lang('label.OVERALL_STANDARD'): </span>
                                                                </label>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                    {{  isset($targetArr->boxing->overall_standard) && ($targetArr->boxing->overall_standard == '1') ?  'checked' : ''  }}
                                                                        disabled> @lang('label.GOOD')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                    {{  isset($targetArr->boxing->overall_standard) && ($targetArr->boxing->overall_standard == '2') ?  'checked' : ''  }}
                                                                        disabled> @lang('label.SATISFACTORY')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                                <span class="course-report-breck-sl">&#47;</span>
                                                                <label class="mt-checkbox">
                                                                    <input type="checkbox"
                                                                    {{  isset($targetArr->boxing->overall_standard) && ($targetArr->boxing->overall_standard == '3') ?  'checked' : ''  }}
                                                                        disabled> @lang('label.NEED_DEVELOPMENT')
                                                                    <span class="course-report-checkbox"></span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    @else
                                                        D.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.OVERALL_STANDARD'):
                                                        </span>
                                                        @lang('label.N_A').
                                                    @endif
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
                                                    {{ Helper::mapReadingBmrGrade($recruitDataArr['finalResultParcentage']) }}.
                                                </td>
                                                <!--type 28-->
                                                <td> B.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.OBTAINED_NUMBER'): </span>
                                                    {{ Helper::numberFormat($recruitDataArr['finalResultParcentage']) }}@lang('label.PARCENTAGE').
                                                </td>
                                            </tr>
                                            <tr>
                                                <!--type 29-->
                                                <td> C.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.REMARKS_TITLE_FIVE'): </span>
                                                    @if (!empty($targetArr->final_result->val_4))
                                                        {{ $targetArr->final_result->val_4 }}.
                                                    @else
                                                        @lang('label.N_A')
                                                    @endif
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
                                        <span class="bold">8 </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span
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

                                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Obtained Marks:
                                                            {{ $recruitDataArr['gmtWrittenPercentage'] }}
                                                    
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

                                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Obtained Marks:
                                                                {{ $recruitDataArr['gmtPracticalPercentage'] }}
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <!--type 29-->
                                                <td>
                                                    <label>
                                                        C.&nbsp;&nbsp;&nbsp; <span
                                                            class="bold">@lang('label.REMARKS_IF_ANY'): </span>
                                                    </label>

                                                    &nbsp;&nbsp;&nbsp;
                                                    @if (!empty($targetArr->gmt->remarks))
                                                        {{ $targetArr->gmt->remarks }}.
                                                    @else
                                                        @lang('label.N_A')
                                                    @endif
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
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-12 margin-bottom-10">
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
                                                </td>
                                                @foreach ($characterValueArr as $key => $item)
                                                    <?php
                                                    if ($targetArr->character->loyalty == $key) {
                                                        $bgColor = 'bg-red bg-font-red';
                                                    } else {
                                                        //                                                $bgColor = "bg-blue-madison bg-font-blue-madison";
                                                        $bgColor = 'bg-white bg-font-white';
                                                    }
                                                    ?>
                                                    <td class="text-left"><span
                                                            class="{{ $bgColor }} bold char-value-style">{{ $key }}</span>
                                                    </td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <!--type 31-->
                                                <td> B.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.HONESTY'): </span>
                                                </td>
                                                @foreach ($characterValueArr as $key => $item)
                                                    <?php
                                                    if ($targetArr->character->honesty == $key) {
                                                        $bgColor = 'bg-red bg-font-red';
                                                    } else {
                                                        //                                                $bgColor = "bg-blue-dark bg-font-blue-dark";
                                                        $bgColor = 'bg-white bg-font-white';
                                                    }
                                                    ?>
                                                    <td class="text-left"><span
                                                            class="{{ $bgColor }} bold char-value-style">{{ $key }}</span>
                                                    </td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <!--type 32-->
                                                <td> C.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.DISCIPLINE'): </span>
                                                </td>
                                                @foreach ($characterValueArr as $key => $item)
                                                    <?php
                                                    if ($targetArr->character->discipline == $key) {
                                                        $bgColor = 'bg-red bg-font-red';
                                                    } else {
                                                        //                                                $bgColor = "bg-green-meadow bg-font-green-meadow";
                                                        $bgColor = 'bg-white bg-font-white';
                                                    }
                                                    ?>
                                                    <td class="text-left"><span
                                                            class="{{ $bgColor }} bold char-value-style">{{ $key }}</span>
                                                    </td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <!--type 33-->
                                                <td> D.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.RELIABILITY'): </span>
                                                </td>
                                                @foreach ($characterValueArr as $key => $item)
                                                    <?php
                                                    if ($targetArr->character->reliability == $key) {
                                                        $bgColor = 'bg-red bg-font-red';
                                                    } else {
                                                        //                                                $bgColor = "bg-green-sharp bg-font-green-sharp";
                                                        $bgColor = 'bg-white bg-font-white';
                                                    }
                                                    ?>
                                                    <td class="text-left"><span
                                                            class="{{ $bgColor }} bold char-value-style">{{ $key }}</span>
                                                    </td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <!--type 34-->
                                                <td> E.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.SPONTANEITY'): </span>
                                                </td>
                                                @foreach ($characterValueArr as $key => $item)
                                                    <?php
                                                    if ($targetArr->character->spontaneity == $key) {
                                                        $bgColor = 'bg-red bg-font-red';
                                                    } else {
                                                        //                                                $bgColor = "bg-yellow-soft bg-font-yellow-soft";
                                                        $bgColor = 'bg-white bg-font-white';
                                                    }
                                                    ?>
                                                    <td class="text-left"><span
                                                            class="{{ $bgColor }} bold char-value-style">{{ $key }}</span>
                                                    </td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <!--type 35-->
                                                <td> F.&nbsp;&nbsp;&nbsp; <span class="bold">@lang('label.RELATIONSHIPS_WITH_CO_WORKERS'): </span>
                                                </td>
                                                @foreach ($characterValueArr as $key => $item)
                                                    <?php
                                                    if ($targetArr->character->co_operation == $key) {
                                                        $bgColor = 'bg-red bg-font-red';
                                                    } else {
                                                        $bgColor = 'bg-white bg-font-white';
                                                        //                                                $bgColor = "bg-blue-oleo bg-font-blue-oleo";
                                                    }
                                                    ?>
                                                    <td class="text-left"><span
                                                            class="{{ $bgColor }} bold char-value-style">{{ $key }}</span>
                                                    </td>
                                                @endforeach
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="table-responsive margin-left-r">
                                    <table class="table borderless border border-default">
                                        <thead>
                                            <tr>
                                                <th class="text-center">
                                                    <span
                                                        style="border-bottom: 1px solid #000 !important;">@lang('label.STANDARD')</span>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($characterValueArr as $item)
                                                <tr>
                                                    <td class="text-left">{{ $item }}</td>
                                                </tr>
                                            @endforeach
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

                   {{-- Special Skill Start --}}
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
                                            @if (!empty($targetArr->specialist->val_1))
                                                <?php
                                                $i = 0;
                                                ?>
                                                @foreach ($targetArr->specialist as $item)
                                                    @if (!empty($item))
                                                        <tr>
                                                            <td>
                                                                {{ $upperCaseAlpArr[$i++] }}.&nbsp;&nbsp;{{ $item }}.
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                            @else
                                                &nbsp;&nbsp; @lang('label.N_A')
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                   {{-- Special Skill End --}}

                    {{--Overall Evaluation Start  --}}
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
                                                    {{ !empty($targetArr->overall_evaluation) ? $targetArr->overall_evaluation : __('label.N_A') }}.
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    {{--Overall Evaluation End  --}}

                    {{-- Final Result Start --}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6 margin-bottom-10">
                                        <span class="bold">13. </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span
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
             
                    </div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
@stop
