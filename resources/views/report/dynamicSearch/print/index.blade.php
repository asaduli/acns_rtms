
@if ($request->view == 'print' || $request->view == 'pdf')
 <html>
    <head>
        <title>@lang('label.RTMS_TITLE')</title>
        @if(Request::get('view') == 'print')
        <link rel="shortcut icon" href="{{URL::to('/')}}/public/img/favicon.ico" />
        <link href="{{asset('public/assets/layouts/layout/css/downloadPdfPrint/print.css')}}" rel="stylesheet" type="text/css" />
        @elseif(Request::get('view') == 'pdf')
        <link rel="shortcut icon" href="{!! base_path() !!}/public/img/favicon.ico" />
        <link href="{{ base_path().'/public/assets/layouts/layout/css/downloadPdfPrint/print.css'}}" rel="stylesheet" type="text/css"
              />
        <link href="{{ base_path().'/public/assets/layouts/layout/css/downloadPdfPrint/pdf.css'}}" rel="stylesheet" type="text/css"
              />
        @endif
    </head>
    <body>
        <div class="header">
            @if(Request::get('view') == 'pdf')
            <img src="{!! base_path() !!}/public/img/logo_small_print.png" alt="RTMS Logo" /> @else
            <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="RTMS Logo" /> @endif
            <p>@lang('label.DYNAMIC_SEARCH')</p>
        </div>

        <div id="reportBody">
            <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-head-fixer-color">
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
                                </tr>
                                @if(!empty(Request::get('show_result')))
                                <tr>
                                    <th class="vcenter text-center">@lang('label.TOTAL')</th>
                                    <th class="text-center vcenter">@lang('label.ACHIEVED')</th>
                                </tr>
                                @endif
                            </thead>
                            @if($request->generate == 'true')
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
                                        @if(Request::get('view') == 'pdf')
                                        <?php if (!empty($target['photo'])) { ?>
                                            <img width="50" height="auto"
                                                 src="{!! base_path() !!}/public/uploads/recruit/{{$target['photo']}}"
                                                 alt="{{ $target['full_name']}}" />
                                             <?php } else { ?>
                                            <img width="50" height="auto" src="{!! base_path() !!}/public/img/unknown.png"
                                                 alt="{{ $target['full_name']}}" />
                                             <?php } ?>
                                        @else
                                        <?php if (!empty($target['photo'])) { ?>
                                            <img width="50" height="auto"
                                                 src="{{URL::to('/')}}/public/uploads/recruit/{{$target['photo']}}"
                                                 alt="{{ $target['full_name']}}" />
                                             <?php } else { ?>
                                            <img width="50" height="auto" src="{{URL::to('/')}}/public/img/unknown.png"
                                                 alt="{{ $target['full_name']}}" />
                                             <?php } ?>
                                        @endif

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
                                    <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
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
        <table class="no-border">
            <tr>
                <td class="no-border text-left ">@lang('label.REPORT_GENERATED_ON') {{ Helper::printDateTime(date('Y-m-d H:i:s')).' by '.Auth::user()->rank->code.'
                    '.Auth::user()->full_name }}
                </td>
                <td class="no-border  text-right">@lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY') <b>@lang('label.SWAPNOLOKE')</b></td>
            </tr>
        </table>

        @else
                <table>

                    <tr>
                        <th colspan="14" rowspan="2" style="text-align : center; vertical-align: middle;font-size:15px;font-weight:bold;"> @lang('label.DYNAMIC_SEARCH')</th>
                    </tr>
                    <tr></tr>

                    <?php
                    $rowspan =1;
                    if (!empty(Request::get('show_result'))) {
                        $rowspan = 2;
                    }
                    ?>
                     <tr >
                        @if(in_array(1, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}" id="serNo">@lang('label.SERIAL')</th>
                        @endif
                        @if(in_array(2, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.PHOTO')</th>
                        @endif
                        @if(in_array(4, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.CHEST_NO')</th>
                        @endif
                        @if(in_array(3, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.RECRUIT_NO')</th>
                        @endif        
                        @if(in_array(5, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.NAME')</th>
                        @endif
                        @if(in_array(6, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.RECRUIT_TRADE')</th>
                        @endif
                        @if(in_array(7, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.ALLOCATE_TRADE')</th>
                        @endif
                        @if(in_array(8, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.ARMS')</th>
                        @endif
                        @if(in_array(9, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.BATCH')</th>
                        @endif

                        @if(in_array(11, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.ACADEMIC_LEVEL')</th>
                        @endif
                        @if(in_array(12, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.GRADE')</th>
                        @endif
                        @if(in_array(13, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.SKILL')</th>
                        @endif
                        @if(in_array(14, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.MARITAL_STATUS')</th>
                        @endif
                        @if(in_array(15, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.RELIGION')</th>
                        @endif
                        @if(in_array(16, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.MOBILE')</th>
                        @endif
                        @if(in_array(17, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.HEIGHT')</th>
                        @endif
                        @if(in_array(18, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.DATE_OF_BIRTH')</th>
                        @endif
                        @if(in_array(19, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.TRANSFERRED_UNIT')</th>
                        @endif
                        @if(in_array(20, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.IDENTIFICATION_MARK')</th>
                        @endif
                        @if(in_array(21, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.CASE_RELATED_INFO')</th>
                        @endif
                        @if(in_array(22, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.DIVISION')</th>
                        @endif
                        @if(in_array(23, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.DISTRICT')</th>
                        @endif
                        @if(in_array(24, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.THANA')</th>
                        @endif
                        @if(in_array(25, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.BORDER_DISTANCE')<br/>(@lang('label.KM'))</th>
                        @endif
                        @if(in_array(26, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.VERIFICATION')</th>
                        @endif
                        @if(in_array(27, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.PROFESSION') (@lang('label.FAMILY_MEMBER'))</th>
                        @endif
                        @if(in_array(28, $targetColumn))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="{{$rowspan}}">@lang('label.RELATION') (@lang('label.MAIN_EARNING_MEMBER'))</th>
                        @endif
                        @if(!empty(Request::get('show_result')))
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" colspan="2">@lang('label.WT')</th>
                        @endif
                    </tr>
                    @if(!empty(Request::get('show_result')))
                    <tr>
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">@lang('label.TOTAL')</th>
                        <th  style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">@lang('label.ACHIEVED')</th>
                    </tr>
                    @endif

                    @if (!empty($targetArr))
                    <?php $sl = 0; ?>
                       @foreach ($targetArr as $target)
                          <tr>
                            @if(in_array(1, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">{{++$sl}}</td>
                            @endif
                            @if(in_array(2, $targetColumn))
                            <td
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            @if (!empty($target['photo']) && File::exists('public/uploads/recruit/' . $target['photo']))
                                <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                    width="50" height="60"
                                    src="public/uploads/recruit/{{ $target['photo'] }}"
                                    alt="{!! $target->name ?? '' !!}">
                            @else
                                <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                    width="50" height="60" src="public/img/unknown.png"
                                    alt="{!! $target->name ?? '' !!}">
                            @endif

                            </td>
                            @endif
                            @if(in_array(4, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">{{$target['army_no']}}</td>
                            @endif
                            @if(in_array(3, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">{{$target['recruit_no']}}</td>
                            @endif
                         
                            @if(in_array(5, $targetColumn))
                            <td style="border:1px solid #000; text-align : left; display: inline-block; vertical-align: middle;">{{$target['full_name']}}</td>
                            @endif
                            @if(in_array(6, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">{{!empty($tradeList[$target['recruit_trade']])?$tradeList[$target['recruit_trade']]:''}}</td>
                            @endif
                            @if(in_array(7, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">{{!empty($allocteTradeList[$target['trade_id']])?$allocteTradeList[$target['trade_id']]:''}}</td>
                            @endif
                            @if(in_array(8, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">{{$target['code']}}</td>
                            @endif
                            @if(in_array(9, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">{{$target['batch_name']}}</td>
                            @endif

                            @if(in_array(11, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                @if(!empty($target['academic_level_id']))
                                {{!empty($academicLevelList[$target['academic_level_id']])?$academicLevelList[$target['academic_level_id']]:''}}
                                @endif
                            </td>
                            @endif
                            @if(in_array(12, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                @if(!empty($target['grade_id']))
                                {{!empty($gradeList[$target['grade_id']])?$gradeList[$target['grade_id']]:''}} ({{$target['result']}})
                                @endif
                            </td>
                            @endif
                            @if(in_array(13, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                @if(!empty($target['rec_skill_id']))
                                {{!empty($skillList[$target['rec_skill_id']])?$skillList[$target['rec_skill_id']]:''}}
                                @endif
                            </td>
                            @endif
                            @if(in_array(14, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                @if(!empty($target['marital_status']))
                                {{!empty($maritalStatusList[$target['marital_status']])?$maritalStatusList[$target['marital_status']]:''}}
                                @endif
                            </td>
                            @endif
                            @if(in_array(15, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                @if(!empty($target['religion_id']))
                                {{!empty($religionList[$target['religion_id']])?$religionList[$target['religion_id']]:''}}
                                @endif
                            </td>
                            @endif
                            @if(in_array(16, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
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
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">{{$height}}</td>
                            @endif
                            @if(in_array(18, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">{{Helper::formatDate2($target['date_of_birth'])}}</td>
                            @endif
                            @if(in_array(19, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">{{$target['transferred_unit']}}</td>
                            @endif
                            @if(in_array(20, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">{{$target['indentification_mark']}}</td>
                            @endif
                            @if(in_array(21, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                @if(!empty($target['civil_case_cat_id']))
                                {{!empty($civilCaseCatList[$target['civil_case_cat_id']])?$civilCaseCatList[$target['civil_case_cat_id']]:''}}
                                @endif
                            </td>
                            @endif
                            @if(in_array(22, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                @if(!empty($target['permanent_division_id']))
                                {{!empty($divisionList[$target['permanent_division_id']])?$divisionList[$target['permanent_division_id']]:''}}
                                @endif
                            </td>
                            @endif
                            @if(in_array(23, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                @if(!empty($target['permanent_district_id']))
                                {{!empty($districtArr[$target['permanent_district_id']])?$districtArr[$target['permanent_district_id']]:''}}
                                @endif
                            </td>
                            @endif
                            @if(in_array(24, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                @if(!empty($target['permanent_thana_id']))
                                {{!empty($thanaArr[$target['permanent_thana_id']])?$thanaArr[$target['permanent_thana_id']]:''}}
                                @endif
                            </td>
                            @endif
                            @if(in_array(25, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                @if(!empty($target['border_distance']))
                                {{$target['border_distance']}}
                                @endif
                            </td>
                            @endif
                            @if(in_array(26, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                @if(!empty($target['verify_status']))
                                {{!empty($verificationList[$target['verify_status']])?$verificationList[$target['verify_status']]:''}}
                                @endif
                            </td>
                            @endif
                            @if(in_array(27, $targetColumn))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                @if(!empty($target['profession_id']))
                                {{!empty($professionList[$target['profession_id']])?$professionList[$target['profession_id']]:''}}
                                @endif
                            </td>
                            @endif
                            @if(in_array(28, $targetColumn))
                            <td  style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                @if(!empty($target['relation_family_id']))
                                {{!empty($familyRelationList[$target['relation_family_id']])?$familyRelationList[$target['relation_family_id']]:''}}
                                @lang('label.NAME') :
                                {{!empty($target['earner_name'])?$target['earner_name']:''}}<br/>
                                @lang('label.MONTHLY_INCOME') : {{!empty($target['monthly_income'])?$target['monthly_income']:''}}
                                @endif
                            </td>
                            @endif
                            @if(!empty(Request::get('show_result')))
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {{ !empty($batchTotalWtList[$target['batch_id']])?$batchTotalWtList[$target['batch_id']]:0}}
                            </td>
                            <td   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {{ !empty($achieveWt[$target['id']])? Helper::numberFormat($achieveWt[$target['id']]):0}}
                            </td>
                            @endif


                        </tr>

                        @endforeach

                        @else
                        <tbody>
                            <tr>
                                <td colspan="28">@lang('label.NO_DATA_FOUND')</td>
                            </tr>
                        </tbody>
                        @endif


                </table>
                <table>
                    <tr>
                        <td colspan="6" rowspan="2"
                            style="text-align : left; display: inline-block; vertical-align: middle; ">
                            {{ __('label.REPORT_GENERATED_ON') .
                                ' ' .
                                Helper::printDateTime(date('Y-m-d H:i:s')) .
                                ' by ' .
                                Auth::user()->rank->code .
                                ' ' .
                                Auth::user()->full_name }}
                        </td>
                        <td style="text-align : right; vertical-align: middle;" colspan="5" rowspan="2">
                            @lang('label.PRINTED_FROM_RTMS_SOFTWARE')
                             @lang('label.POWERED_BY') &nbsp;
                            <b>@lang('label.SWAPNOLOKE')</b>
                        </td>
                    </tr>
                </table>



        @endif

        @if ($request->view == 'print')
        <script type="text/javascript">
            document.addEventListener("DOMContentLoaded", function (event) {
                window.print();
            });
        </script>
        </body>
        </html>
        @endif
