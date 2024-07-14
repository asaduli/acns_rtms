@if ($request->view == 'print' || $request->view == 'pdf')

    <html>

    <head>
        <title>@lang('label.RTMS_TITLE')</title>
        @if (Request::get('view') == 'print')
            <link rel="shortcut icon" href="{{ URL::to('/') }}/public/img/favicon.ico" />
            <link href="{{ asset('public/assets/layouts/layout/css/downloadPdfPrint/print.css') }}" rel="stylesheet"
                type="text/css" />
        @elseif(Request::get('view') == 'pdf')
            <link rel="shortcut icon" href="{!! base_path() !!}/public/img/favicon.ico" />
            <link href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/print.css' }}"
                rel="stylesheet" type="text/css" />
            <link href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/pdf.css' }}"
                rel="stylesheet" type="text/css" />
        @endif
    </head>

    <body>
        <div class="header">
            @if (Request::get('view') == 'pdf')
                <img src="{!! base_path() !!}/public/img/logo_small_print.png" alt="DSCSC Logo" />
            @else
                <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="RTMS Logo" />
            @endif

            <p>@lang('label.PASSOUT_STATE')</p>
        </div>

        <div class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
            <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[$request->training_year_id] }}</span> |
            <span>@lang('label.BATCH'):
                {{ !empty($request->batch_id) ? $batchList[$request->batch_id] : __('label.ALL') }}</span> |
            <span>@lang('label.TERM'):
                {{ !empty($request->term_id) ? $termList[$request->term_id] : __('label.ALL') }}</span> |
            <span>@lang('label.COMPANY'):
                {{ !empty($request->company_id) ? $companyList[$request->company_id] : __('label.ALL') }}</span> |
            <span>@lang('label.PLATOON'):
                {{ !empty($request->platoon_id) ? $platoonList[$request->platoon_id] : __('label.ALL') }}</span>
        </div>
        <table class="table table-bordered table-hover">
            <thead>
                <?php
                $rowspan = 0;
                if (!empty(Request::get('show_result'))) {
                    $rowspan = 2;
                }
                $numCol = 11;
                ?>
                <tr>
                    <th class="vcenter text-center" rowspan="{{ $rowspan }}">@lang('label.SL_NO')</th>
                    <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.PHOTO')</th>
                    <th class="vcenter text-center" rowspan="{{ $rowspan }}">@lang('label.NAME')</th>
                    <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.CHEST_NO')</th>
                    <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.RECRUIT_NO')</th>
                    <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.TRANSFERRED_UNIT')</th>
                    <th class="vcenter text-center" rowspan="{{ $rowspan }}">@lang('label.TRADE')</th>
                    <th class="vcenter text-center" rowspan="{{ $rowspan }}">@lang('label.SPECIAL_SKILL')</th>
                    <th class="vcenter text-center" rowspan="{{ $rowspan }}">@lang('label.ARMS_SVC')</th>
                    <th class="vcenter text-center" rowspan="{{ $rowspan }}">@lang('label.RECRUIT_TRADE')</th>
                    <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.MOBILE')</th>
                    @if (empty(Request::get('batch_id')))
                        <?php $numCol++; ?>
                        <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.BATCH')</th>
                    @endif
                    @if (!empty(Request::get('show_result')))
                        <th class="text-center vcenter" colspan="{{ $rowspan }}">@lang('label.WT')</th>
                    @endif
                </tr>
                @if (!empty(Request::get('show_result')))
                    <?php $numCol += 2; ?>
                    <tr>
                        <th class="vcenter text-center">@lang('label.TOTAL')</th>
                        <th class="text-center vcenter">@lang('label.ACHIEVED')</th>
                    </tr>
                @endif
            </thead>
            <tbody>
                @if ($targetArr->isNotEmpty())
                    <?php
                    $sl = 0;
                    $platoonId = null;
                    ?>
                    @foreach ($targetArr as $item)
                        <?php
                        if ($item->platoon_id != $platoonId) {
                            $platoonId = $item->platoon_id;

                            if (!empty($platoonList[$item->platoon_id])) {
                                $platoonName = $platoonList[$item->platoon_id];
                            } else {
                                $platoonName = null;
                            }
                            echo '<tr class="bg-grey-steel">
                                                                                                                                                                                                                                  <th colspan="' .
                                $numCol .
                                '" class="text-center">' .
                                $platoonName .
                                '</th>
                                                                                                                                                                                                                              </tr>';
                        }
                        ?>
                        <tr>
                            <td class="vcenter text-center">{!! ++$sl !!}</td>
                            <td class="vcenter text-center">
                                @if (!empty($item->photo))
                                    @if (Request::get('view') == 'pdf')
                                        <img width="50" height="60"
                                            src="{!! base_path() !!}/public/uploads/recruit/{!! $item->photo !!}"
                                            alt="{!! $item->full_name !!}" />
                                    @else
                                        <img width="50" height="60"
                                            src="{!! URL::to('/') !!}/public/uploads/recruit/{!! $item->photo !!}"
                                            alt="{!! $item->full_name !!}" />
                                    @endif
                                @else
                                    @if (Request::get('view') == 'pdf')
                                        <img width="50" height="60"
                                            src="{!! base_path() !!}/public/img/unknown.png"
                                            alt="{!! $item->full_name !!}" />
                                    @else
                                        <img width="50" height="60"
                                            src="{!! URL::to('/') !!}/public/img/unknown.png"
                                            alt="{!! $item->full_name !!}" />
                                    @endif
                                @endif
                            </td>
                            <td class="vcenter text-left">{!! $item->full_name !!}</td>
                            <td class="vcenter text-center">{!! $item->army_no !!}</td>
                            <td class="vcenter text-center">{!! $item->recruit_no !!}</td>
                            <td class="vcenter text-center">{!! isset($unitArr[$item->id])?$unitArr[$item->id]:"" !!}</td>
                            <td class="vcenter text-center">{!! !empty($tradeArr[$item->id]) ? $tradeArr[$item->id] : __('label.NOT_ASSIGNED_TRADE') !!}</td>
                            <td class="vcenter text-center">
                                @if (!empty($item->SpecialSkill))
                                    @foreach ($item->SpecialSkill as $skill)
                                        {!! !empty($skill['skill_name'])
                                            ? '<i class="fa fa-long-arrow-right"></i>&nbsp;' . $skill['skill_name'] . '<br/>'
                                            : '' !!}
                                    @endforeach
                                @else
                                    1
                                @endif
                            </td>
                            <td class="vcenter text-center">{!! $item->arms_name !!}</td>
                            <td class="vcenter text-center">{!! !empty($recruitTradeArr[$item->recruit_trade]) ? $recruitTradeArr[$item->recruit_trade] : null !!}</td>
                            <td class="vcenter text-left">{!! $item->mobile_no !!}</td>
                            @if (empty(Request::get('batch_id')))
                                <td class="vcenter text-left">{!! !empty($batchList[$item->batch_id]) ? $batchList[$item->batch_id] : '' !!}</td>
                            @endif
                            @if (!empty(Request::get('show_result')))
                            <td class="vcenter text-center">
                                <?php
                                //calculation grand total wt
                                $afterCharacterAssmtTotal = (isset($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0) + $instructorTotalWt + (isset($mutualAssessmentInfo->weight) ? $mutualAssessmentInfo->weight : 0);
                                $afterBnComdAssmtTotal = $afterCharacterAssmtTotal + (isset($bnComdObservationInfo->bn_comd_weight) ? $bnComdObservationInfo->bn_comd_weight : 0);
                                $afterDyComdtAssmtTotal = $afterBnComdAssmtTotal + (isset($dyComdtObservationInfo->dy_comdt_weight) ? $dyComdtObservationInfo->dy_comdt_weight : 0);
                                $gTotalWt = $afterDyComdtAssmtTotal + (isset($comdtObservationInfo->comdt_weight) ? $comdtObservationInfo->comdt_weight : 0);
                                ?>

                                {!! !empty($gTotalWt) ? Helper::numberFormat($gTotalWt) : '' !!}
                            </td>
                            <td class="vcenter text-center">

                                {!! !empty($finalArr[$item->id]['total_weight'])
                                    ? Helper::numberFormat($finalArr[$item->id]['total_weight'])
                                    : '--' !!}

                            </td>
                            @endif
                        </tr>
                    @endforeach
                    <!-- end foreach tergetArr -->
                @else
                    <tr>
                        <td colspan="{{ $numCol }}" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                    </tr>
                @endif
                <!-- end check recruitArr -->
            </tbody>
        </table>
        <table class="no-border">
            <tr>
                <td class="no-border text-left ">@lang('label.REPORT_GENERATED_ON')
                    {{ Helper::printDateTime(date('Y-m-d H:i:s')) .
                        ' by ' .
                        Auth::user()->rank->code .
                        '
                                                                                                                                                                                    ' .
                        Auth::user()->full_name }}
                </td>
                <td class="no-border  text-right">@lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY') <b>@lang('label.SWAPNOLOKE')</b></td>
            </tr>
        </table>
    @else


                <table>
                    <thead>
                        <tr>
                            <th colspan="11" rowspan="2"
                                style="text-align : center; vertical-align: middle; font-size:15px;font-weight:bold;">
                                @lang('label.PASSOUT_STATE')
                            </th>
                        </tr>
                        <tr>

                        </tr>
                    </thead>
                </table>
        <table>

            <thead>
                <tr>
                    <th colspan="11" rowspan="2"
                        style="border:1px solid #000; text-align : left; vertical-align: middle; font-size:12px;font-weight:bold;">
                        <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[request()->training_year_id] }}</span> |
                        <span>@lang('label.BATCH'): {{ $batchList[request()->batch_id] }}</span> |
                        <span>@lang('label.TERM'): {{ !empty(request()->term_id) ? $termList[request()->term_id] : __('label.ALL') }}</span> |
                        <span>@lang('label.COMPANY'): {{!empty(request()->company_id) ? $companyList[request()->company_id] : __('label.ALL') }}</span> |
                        <span>@lang('label.PLATOON'): {{ !empty(request()->platoon_id) ? $platoonList[request()->platoon_id] : __('label.ALL') }}</span>

                    </th>
                </tr>
                <tr></tr>
            
            </thead>

        </table>

        <table>

            <thead>
                <?php
                $rowspan = 0;
                if (!empty(Request::get('show_result'))) {
                    $rowspan = 2;
                }
                $numCol = 10;
                ?>

                <tr>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center; font-weight:bold;">
                        @lang('label.SL_NO')</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight:bold;">
                        @lang('label.PHOTO')</th>
                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight:bold;">
                            @lang('label.NAME')</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight:bold;">
                        @lang('label.RECRUIT_NO')</th>

                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight:bold;">
                        @lang('label.CHEST_NO')</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight:bold;">
                        {{ __('label.TRANSFERRED_UNIT') }}</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight:bold;">
                        @lang('label.TRADE')</th>

                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight:bold;">
                        {{ __('label.SPECIAL_SKILL') }}</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight:bold;">
                        {{ __('label.ARMS_SERVICE') }}</th>

                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight:bold;">
                        @lang('label.RECRUIT_TRADE')</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight:bold;">
                        @lang('label.MOBILE')</th>

                    @if (empty(Request::get('batch_id')))
                        <?php $numCol++; ?>
                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight:bold;" rowspan="{{ 1 }}">
                            @lang('label.BATCH')</th>
                    @endif
                    @if (!empty(Request::get('show_result')))
                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight:bold;"  colspan="{{ $rowspan }}">@lang('label.WT')</th>
                    @endif
                </tr>
                @if (!empty(Request::get('show_result')))
                    <?php $numCol += 1; ?>
                    <tr>
                        <th colspan= {{ $numCol }}></th>
                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight:bold;">@lang('label.TOTAL')</th>
                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight:bold;">@lang('label.ACHIEVED')</th>
                    </tr>
                @endif


            </thead>

            <tbody>

                @if ($targetArr->isNotEmpty())
                    <?php
                    $sl = 0;
                    $platoonId = null;
                    ?>
                    @foreach ($targetArr as $item)
                        <?php
                        if ($item->platoon_id != $platoonId) {
                            $platoonId = $item->platoon_id;

                            if (!empty($platoonList[$item->platoon_id])) {
                                $platoonName = $platoonList[$item->platoon_id];
                            } else {
                                $platoonName = null;
                            }
                            echo '<tr class="bg-grey-steel">
                                                                                                                                                                                                                                  <th colspan="' .
                                $numCol .
                                '" class="text-center" style="border:1px solid #000; text-align : center;">' .
                                $platoonName .
                                '</th>
                                                                                                                                                                                                                              </tr>';
                        }
                        ?>

                        <tr>
                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! ++$sl !!}
                            </td>

                            <td class="text-center vcenter"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">

                                @if (!empty($item['photo']) && File::exists('public/uploads/recruit/' . $item['photo']))
                                    <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                        width="50" height="60"
                                        src="public/uploads/recruit/{{ $item['photo'] }}"
                                        alt="{!! $item->full_name ?? '' !!}">
                                @else
                                    <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                        width="50" height="60" src="public/img/unknown.png"
                                        alt="{!! $item->full_name ?? '' !!}">
                                @endif
                            </td>
                            <td class="vcenter text-center"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! $item['full_name'] !!}
                        </td>

                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $item['recruit_no'] !!}
                            </td>

                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $item['army_no'] !!}
                            </td>

                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! isset($unitArr[$item->id])?$unitArr[$item->id]:"" !!}
                            </td>
                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! !empty($tradeArr[$item->id]) ? $tradeArr[$item->id] : __('label.NOT_ASSIGNED_TRADE') !!}
                            </td>
                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">

                                @if (!empty($item->SpecialSkill))
                                    @foreach ($item->SpecialSkill as $skill)
                                        {!! !empty($skill['skill_name'])
                                            ? '<i class="fa fa-long-arrow-right"></i>&nbsp;' . $skill['skill_name'] . '<br/>'
                                            : '' !!}
                                    @endforeach
                                @else
                                    1
                                @endif
                            </td>
                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $item['arms_name'] !!}

                            </td>
                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! !empty($recruitTradeArr[$item->recruit_trade]) ? $recruitTradeArr[$item->recruit_trade] : null !!}

                            </td>
                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $item['mobile_no'] !!}
                            </td>

                            @if (empty(Request::get('batch_id')))
                                <td class="vcenter text-left"
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    {!! !empty($batchList[$item->batch_id]) ? $batchList[$item->batch_id] : '' !!}
                                </td>
                            @endif
                            @if (!empty(Request::get('show_result')))
                            <td class="vcenter text-center"  style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                <?php
                                //calculation grand total wt
                                $afterCharacterAssmtTotal = (isset($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0) + $instructorTotalWt + (isset($mutualAssessmentInfo->weight) ? $mutualAssessmentInfo->weight : 0);
                                $afterBnComdAssmtTotal = $afterCharacterAssmtTotal + (isset($bnComdObservationInfo->bn_comd_weight) ? $bnComdObservationInfo->bn_comd_weight : 0);
                                $afterDyComdtAssmtTotal = $afterBnComdAssmtTotal + (isset($dyComdtObservationInfo->dy_comdt_weight) ? $dyComdtObservationInfo->dy_comdt_weight : 0);
                                $gTotalWt = $afterDyComdtAssmtTotal + (isset($comdtObservationInfo->comdt_weight) ? $comdtObservationInfo->comdt_weight : 0);
                                ?>

                                {!! !empty($gTotalWt) ? Helper::numberFormat($gTotalWt) : '' !!}
                            </td>
                            <td class="vcenter text-center"  style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">

                                {!! !empty($finalArr[$item->id]['total_weight'])
                                    ? Helper::numberFormat($finalArr[$item->id]['total_weight'])
                                    : '--' !!}

                            </td>
                            @endif

                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="12" class="vcenter">@lang('label.NO_RECRUIT_FOUND')</td>
                    </tr>
                @endif

            </tbody>

        </table>

        <table>

            <tr></tr>
            <tr>
                <td colspan="5" rowspan="2"
                    style="text-align : left; display: inline-block; vertical-align: middle; ">
                    {{ __('label.REPORT_GENERATED_ON') .
                        ' ' .
                        Helper::printDateTime(date('Y-m-d H:i:s')) .
                        ' by ' .
                        Auth::user()->rank->code .
                        '
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         ' .
                        Auth::user()->full_name }}
                </td>

                <td></td>

                <td class="no-border  text-right" style="text-align : right;" colspan="3" rowspan="2">
                    @lang('label.PRINTED_FROM_RTMS_SOFTWARE')
                    @lang('label.POWERED_BY') &nbsp;
                    @lang('label.SWAPNOLOKE')
                </td>
            </tr>

        </table>

@endif
<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function(event) {
        window.print();
    });
</script>
</body>

</html>
