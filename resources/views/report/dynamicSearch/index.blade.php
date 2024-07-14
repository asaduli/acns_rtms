@extends('layouts.default.master')

@section('data_count')
<!--****************sidebar overlay::::::::::::::::::::::::::::::-->
@include('report.dynamicSearch.dynamicSearch')
<!--::::::::::::::::::::sidebar overlay:::::::::::::::::::::::::-->
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title margin-top-20">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.DYNAMIC_SEARCH')
            </div>
            <div class="actions">
                <span class="show-dynamic-style-hover tooltips" title="@lang('label.DYNAMIC_SEARCH')" id="showDynamicNav">
                    <i class="fa fa-search"></i> @lang('label.SEARCH')
                </span>
                @if(!empty($targetArr))
                <?php $oparator = (count($_GET)) ? '&' : '?'; ?>
                <a class="btn btn-md green-seagreen vcenter" target="_blank"
                   href="{!! URL::full().$oparator.'view=print' !!}">
                    <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i> </span>
                </a>
                <a class="btn btn-warning vcenter" href="{!! URL::full().$oparator.'view=pdf' !!}">
                    <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i
                            class="fa fa-file-pdf-o"></i></span>
                </a>
                <a class="btn btn-primary vcenter" href="{!! URL::full().$oparator.'view=excel' !!}">
                    <span class="tooltips" title="@lang('label.EXCEL_DOWNLOAD')"><i class="fa fa-file-excel-o"></i> </span>
                </a>
                @endif
            </div>
        </div>
        <div class="portlet-body">
            @if(!empty($targetArr))
            {!! Form::open(array('group' => 'form', 'url' => 'dynamicSearch/filter','class' => 'form-horizontal')) !!}
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-6 text-right" for="columnId">@lang('label.SELECTED_COLUMNS') :</label>
                        <div class="col-md-5">
                            <span class="multiselect-native-select">
                                <!--js-source-states form-control   btn btn-default mt-multiselect-->
                                {!! Form::select('column_id[]', $columnArr, !empty($targetColumn)?$targetColumn:null, [ 'class' => 'mt-multiselect btn btn-default', 'id' => 'columnId', 'multiple' , 'data-width' => '100%']) !!}
                                {!! Form::hidden('full_url', URL::full(), null, [ 'class' => 'mt-multiselect btn btn-default js-source-states form-control','placeholder'=>'Select Column', 'id' => 'columnId', 'multiple' , 'data-width' => '100%']) !!}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form text-left">
                        <button type="submit"
                                class="btn btn-md green filter-submit filter-btn">
                            <i class="fa fa-search"></i> @lang('label.GENERATE')
                        </button>
                    </div>
                </div>
                {!! Form::close() !!}
            </div>
            @endif
            <!--data empty endif-->
            <div id="reportBody">
                <div class="row">
                    <div class="col-md-12">
                        <div class="sample webkit-scrollbar" style="max-height: 550px;">
                            <table class="table table-bordered table-hover table-head-fixer-color"  id="fixTable">
                                @if($request->generate == 'true')
                                <thead>
                                    <?php
                                    $rowspan = 0;
                                    if (!empty(Request::get('show_result'))) {
                                        $rowspan = 2;
                                    }
                                    ?>
                                    <tr class="text-center">
                                        @if(in_array(1, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}" id="serNo">@lang('label.SERIAL')</th>
                                        @endif
                                        @if(in_array(2, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.PHOTO')</th>
                                        @endif
                                        @if(in_array(4, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.CHEST_NO')</th>
                                        @endif
                                        @if(in_array(3, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.RECRUIT_NO')</th>
                                        @endif
                                        @if(in_array(5, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.NAME')</th>
                                        @endif
                                        @if(in_array(6, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.RECRUIT_TRADE')</th>
                                        @endif
                                        @if(in_array(7, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.ALLOCATE_TRADE')</th>
                                        @endif
                                        @if(in_array(8, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.ARMS_SERVICES')</th>
                                        @endif
                                        @if(in_array(9, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.BATCH')</th>
                                        @endif

                                        @if(in_array(11, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.ACADEMIC_LEVEL')</th>
                                        @endif
                                        @if(in_array(12, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.GRADE')</th>
                                        @endif
                                        @if(in_array(13, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.SKILL')</th>
                                        @endif
                                        @if(in_array(14, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.MARITAL_STATUS')</th>
                                        @endif
                                        @if(in_array(15, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.RELIGION')</th>
                                        @endif
                                        @if(in_array(16, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.MOBILE')</th>
                                        @endif
                                        @if(in_array(17, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.HEIGHT')</th>
                                        @endif
                                        @if(in_array(18, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.DATE_OF_BIRTH')</th>
                                        @endif
                                        @if(in_array(19, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.TRANSFERRED_UNIT')</th>
                                        @endif
                                        @if(in_array(20, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.IDENTIFICATION_MARK')</th>
                                        @endif
                                        @if(in_array(21, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.CASE_RELATED_INFO')</th>
                                        @endif
                                        @if(in_array(22, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.DIVISION')</th>
                                        @endif
                                        @if(in_array(23, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.DISTRICT')</th>
                                        @endif
                                        @if(in_array(24, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.THANA')</th>
                                        @endif
                                        @if(in_array(25, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.BORDER_DISTANCE')<br/>(@lang('label.KM'))</th>
                                        @endif
                                        @if(in_array(26, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.VERIFICATION')</th>
                                        @endif
                                        @if(in_array(27, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.PROFESSION') (@lang('label.FAMILY_MEMBER'))</th>
                                        @endif
                                        @if(in_array(28, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.RELATION') (@lang('label.MAIN_EARNING_MEMBER'))</th>
                                        @endif
                                        @if(!empty(Request::get('show_result')))
                                        <th class="text-center vcenter" colspan="2">@lang('label.WT')</th>
                                        @endif
                                        @if(in_array(29, $targetColumn))
                                        <th class="text-center vcenter" rowspan="{{$rowspan}}">@lang('label.VIEW')</th>
                                        @endif
                                    </tr>
                                    @if(!empty(Request::get('show_result')))
                                    <tr>
                                        <th class="vcenter text-center">@lang('label.TOTAL')</th>
                                        <th class="text-center vcenter">@lang('label.ACHIEVED')</th>
                                    </tr>
                                    @endif
                                </thead>
                                <tbody>
                                    @if(!empty($targetArr))
                                    <?php
                                    $sl = 0;
                                    ?>
                                    @foreach($targetArr as $target)
                                    <tr>
                                        @if(in_array(1, $targetColumn))
                                        <td class="text-center vcenter" id="serNo2">{{++$sl}}</td>
                                        @endif
                                        @if(in_array(2, $targetColumn))
                                        <td class="text-center vcenter">
                                            <?php if (!empty($target['photo'])) { ?>
                                                <img width="50" height="auto"
                                                     src="{{URL::to('/')}}/public/uploads/recruit/{{$target['photo']}}"
                                                     alt="{{ $target['full_name']}}" />
                                                 <?php } else { ?>
                                                <img width="50" height="auto" src="{{URL::to('/')}}/public/img/unknown.png"
                                                     alt="{{ $target['full_name']}}" />
                                                 <?php } ?>
                                        </td>
                                        @endif
                                        @if(in_array(4, $targetColumn))
                                        <td class="text-center vcenter">{{$target['army_no']}}</td>
                                        @endif
                                        @if(in_array(3, $targetColumn))
                                        <td class="text-center vcenter">{{$target['recruit_no']}}</td>
                                        @endif
                                        @if(in_array(5, $targetColumn))
                                        <td class="text-left vcenter">{{$target['full_name']}}</td>
                                        @endif
                                        @if(in_array(6, $targetColumn))
                                        <td class="text-center vcenter">{{!empty($tradeList[$target['recruit_trade']])?$tradeList[$target['recruit_trade']]:''}}</td>
                                        @endif
                                        @if(in_array(7, $targetColumn))
                                        <td class="text-center vcenter">{{!empty($allocteTradeList[$target['trade_id']])?$allocteTradeList[$target['trade_id']]:''}}</td>
                                        @endif
                                        @if(in_array(8, $targetColumn))
                                        <td class="text-center vcenter">{{$target['code']}}</td>
                                        @endif
                                        @if(in_array(9, $targetColumn))
                                        <td class="text-center vcenter">{{$target['batch_name']}}</td>
                                        @endif

                                        @if(in_array(11, $targetColumn))
                                        <td class="text-center vcenter">
                                            @if(!empty($target['academic_level_id']))
                                            {{!empty($academicLevelList[$target['academic_level_id']])?$academicLevelList[$target['academic_level_id']]:''}}
                                            @endif
                                        </td>
                                        @endif
                                        @if(in_array(12, $targetColumn))
                                        <td class="text-center vcenter">
                                            @if(!empty($target['grade_id']))
                                            {{!empty($gradeList[$target['grade_id']])?$gradeList[$target['grade_id']]:''}} ({{$target['result']}})
                                            @endif
                                        </td>
                                        @endif
                                        @if(in_array(13, $targetColumn))
                                        <td class="text-left vcenter">
                                            @if(!empty($target['rec_skill_id']))
                                            {{!empty($skillList[$target['rec_skill_id']])?$skillList[$target['rec_skill_id']]:''}}
                                            @endif
                                        </td>
                                        @endif
                                        @if(in_array(14, $targetColumn))
                                        <td class="text-left vcenter">
                                            @if(!empty($target['marital_status']))
                                            {{!empty($maritalStatusList[$target['marital_status']])?$maritalStatusList[$target['marital_status']]:''}}
                                            @endif
                                        </td>
                                        @endif
                                        @if(in_array(15, $targetColumn))
                                        <td class="text-left vcenter">
                                            @if(!empty($target['religion_id']))
                                            {{!empty($religionList[$target['religion_id']])?$religionList[$target['religion_id']]:''}}
                                            @endif
                                        </td>
                                        @endif
                                        @if(in_array(16, $targetColumn))
                                        <td class="text-right vcenter">
                                            {{!empty($target['mobile_no'])?$target['mobile_no']:''}}
                                        </td>
                                        @endif
                                        @if(in_array(17, $targetColumn))
                                        <?php
                                        $height = $target['ht_ft'] . '\' ' . $target['ht_inch'] . '"';
                                        if ($target['ht_ft'] == 0 && $target['ht_inch'] == 0) {
                                            $height = '';
                                        }
                                        ?>
                                        <td class="text-center vcenter">{{$height}}</td>
                                        @endif
                                        @if(in_array(18, $targetColumn))
                                        <td class="text-center vcenter">{{Helper::formatDate2($target['date_of_birth'])}}</td>
                                        @endif
                                        @if(in_array(19, $targetColumn))
                                        <td class="text-left vcenter">{{$target['transferred_unit']}}</td>
                                        @endif
                                        @if(in_array(20, $targetColumn))
                                        <td class="text-left vcenter">{{$target['indentification_mark']}}</td>
                                        @endif
                                        @if(in_array(21, $targetColumn))
                                        <td class="text-left vcenter">
                                            @if(!empty($target['civil_case_cat_id']))
                                            {{!empty($civilCaseCatList[$target['civil_case_cat_id']])?$civilCaseCatList[$target['civil_case_cat_id']]:''}}
                                            @endif
                                        </td>
                                        @endif
                                        @if(in_array(22, $targetColumn))
                                        <td class="text-left vcenter">
                                            @if(!empty($target['permanent_division_id']))
                                            {{!empty($divisionList[$target['permanent_division_id']])?$divisionList[$target['permanent_division_id']]:''}}
                                            @endif
                                        </td>
                                        @endif
                                        @if(in_array(23, $targetColumn))
                                        <td class="text-left vcenter">
                                            @if(!empty($target['permanent_district_id']))
                                            {{!empty($districtArr[$target['permanent_district_id']])?$districtArr[$target['permanent_district_id']]:''}}
                                            @endif
                                        </td>
                                        @endif
                                        @if(in_array(24, $targetColumn))
                                        <td class="text-left vcenter">
                                            @if(!empty($target['permanent_thana_id']))
                                            {{!empty($thanaArr[$target['permanent_thana_id']])?$thanaArr[$target['permanent_thana_id']]:''}}
                                            @endif
                                        </td>
                                        @endif
                                        @if(in_array(25, $targetColumn))
                                        <td class="text-right vcenter">
                                            @if(!empty($target['border_distance']))
                                            {{$target['border_distance']}}
                                            @endif
                                        </td>
                                        @endif
                                        @if(in_array(26, $targetColumn))
                                        <td class="text-left vcenter bold">
                                            @if(!empty($target['verify_status']))
                                            {{!empty($verificationList[$target['verify_status']])?$verificationList[$target['verify_status']]:''}}
                                            @endif
                                        </td>
                                        @endif
                                        @if(in_array(27, $targetColumn))
                                        <td class="text-left vcenter">
                                            @if(!empty($target['profession_id']))
                                            {{!empty($professionList[$target['profession_id']])?$professionList[$target['profession_id']]:''}}
                                            @endif
                                        </td>
                                        @endif
                                        @if(in_array(28, $targetColumn))
                                        <td class="text-left vcenter">
                                            @if(!empty($target['relation_family_id']))
                                            {{!empty($familyRelationList[$target['relation_family_id']])?$familyRelationList[$target['relation_family_id']]:''}}
                                            @lang('label.NAME') :
                                            {{!empty($target['earner_name'])?$target['earner_name']:''}}<br/>
                                            @lang('label.MONTHLY_INCOME') : {{!empty($target['monthly_income'])?$target['monthly_income']:''}}
                                            @endif
                                        </td>
                                        @endif
                                        @if(!empty(Request::get('show_result')))
                                        <td class="text-right vcenter">
                                            {{ !empty($batchTotalWtList[$target['batch_id']])?$batchTotalWtList[$target['batch_id']]:0}}
                                        </td>
                                        <td class="text-right vcenter">
                                            {{ !empty($achieveWt[$target['id']])?$achieveWt[$target['id']]:0}}
                                        </td>
                                        @endif
                                        @if(in_array(29, $targetColumn))
                                        <td class="vcenter text-center">
                                            @if(array_key_exists($target['id'],$courseReportArr))
                                            <a class="btn green-sharp tooltips vcenter" target="_blank" title="@lang('label.VIEW_COURSE_REPORT')"
                                               href="{!! URL::to('courseReport/reportView/'.$target['id'])!!}">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            @endif
                                            <a class="btn yellow-gold tooltips vcenter" target="_blank" title="@lang('label.VIEW_BIO_DATA_REPORT')"
                                               href="{!! URL::to('recruitBioData/viewReport?recruit_id=' . $target['id'].'&recruit_no=' . $target['recruit_no'])!!}">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <a class="btn btn-primary tooltips vcenter" target="_blank" title="@lang('label.VIEW_DETAILS_RESULT')"
                                               href="{!! URL::to('resultAnalysis?generate=true'.'&training_year_id=' . $target['training_year_id'].'&batch_id=' . $target['batch_id'].'&center_id=' . $target['center_id'].'&recruit_no=' . $target['recruit_no'])!!}">
                                                <i class="fa fa-area-chart"></i>
                                            </a>
                                            <a class="btn btn-primary tooltips vcenter" target="_blank" title="@lang('label.VIEW_HEALTH_REPORT')"
                                               href="{{ url("recuitHealthProfile/viewReport?recruit_id={$target['id']}") }}">
                                                <i class="fa fa-heartbeat"></i>
                                            </a>
                                        </td>
                                        @endif
                                    </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="28">@lang('label.NO_DATA_FOUND')</td>
                                    </tr>
                                    @endif
                                </tbody>
                                @else
                                <tbody>
                                    <tr>
                                        <td colspan="28">@lang('label.NO_DATA_FOUND')</td>
                                    </tr>
                                </tbody>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(function () {

        $(document).on('click', '#showDynamicNav', function () {
            $("#dynamicSearchBtn").fadeIn();
        });

        $("#fixTable").tableHeadFixer({
            "left": 7
        });
        // start scrollbar //
        $('.sample').floatingScrollbar();

        //all selected
        var allSelected = false;
        $('#columnId').multiselect({
            numberDisplayed: 0,
            includeSelectAllOption: true,
            onSelectAll: function () {
                allSelected = true;
            },
            onChange: function () {
                allSelected = false;
            }
        });
        //endof all select

        // Present Division Wise District Load
        $(document).on('change', '#presentDivisionId', function (e) {
            var divisionId = $(this).val();
            $('#permanentThanaId').html('<option value="0">@lang("label.SELECT_THANA_OPT")</option>');
            $.ajax({
                url: "{{ URL::to('dynamicSearch/getDivisionWiseDistrict') }}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    division_id: divisionId,
                    type: 2 // type 2 for present address
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    if (res.html != '') {
                        $('#permanentDistrictId').html(res.html);
                    } else {
                        $('#permanentDistrictId').html('<option value="0">@lang("label.SELECT_DISTRICT_OPT")</option>');

                    }
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            });
        });
        // EOF --Present Division Wise District Load
        // Present District Wise Thana
        $(document).on('change', '#permanentDistrictId', function (e) {
            var districtId = $(this).val();
            $.ajax({
                url: "{{ URL::to('dynamicSearch/getDistrictWiseThana') }}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    district_id: districtId,
                    type: 2 // type 2 for present address
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    if (res.html != '') {
                        $('#permanentThanaId').html(res.html);
                    } else {
                        $('#permanentThanaId').html('<option value="0">@lang("label.SELECT_THANA_OPT")</option>');

                    }
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            });
        });
        // EOF --Present District Wise Thana
    });
</script>
@stop
