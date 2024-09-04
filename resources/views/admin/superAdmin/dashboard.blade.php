@extends('layouts.default.master')
@section('data_count')
@if (session('status'))
<div class="alert alert-success">
    {{ session('status') }}
</div>
@endif

<div class="portlet-body">
    <!-- <div class="page-bar bg-default">
             <ul class="page-breadcrumb margin-top-10">
                 <li>
                     <a href="{{ url('dashboard') }}">@lang('label.DASHBOARD')</a>
                     <i class="fa fa-circle"></i>
                 </li>
                 <li>
                     <span class="bold" style="color: #006400">@lang('label.WELCOME_TO_RECRUIT_TRAINING_MANAGEMENT_SOFTWARE_STCS')</span>
                 </li>
             </ul>
             <div class="page-toolbar margin-top-15">
                 <h5 class="dashboard-date bold" style="color: #006400"><span class="icon-calendar"></span> Today is <span class="bold" style="color: #006400">{!! date('d F Y') !!}</span> </h5>
             </div>
         </div>-->
    @if (!$majorEvent->isEmpty())
    <div class="dashboard-scroller">
        <div class="marquee">

            <?php
            $str = '';
            ?>
            @foreach ($majorEvent as $item)
            <?php $str .= '<i class="fa fa-bullhorn" aria-hidden="true"></i>&nbsp;' . $item->name . ' (' . Helper::formatDate2($item->from_date) . __('label.TO') . Helper::formatDate2($item->to_date) . ')' . ' || '; ?>
            @endforeach
            <?php
            echo trim($str, ' || ');
            ?>

        </div>
    </div>
    <div class="clear-fix"></div>

    @endif

    @if (!empty($userDashboard))
    <?php
    $col1Slider = '';
    if (!empty($dashboardLayout[1]) && in_array(1, $dashboardLayout[1])) {
        $col1Slider = 'slider-div';
    }
    ?>
    <div class="row margin-top-20 {{ $col1Slider }}">
        <div class="col-md-6">
            @if (!empty($dashboardLayout[1][0]))
            @include('admin.layoutContent.content' . $dashboardLayout[1][0])
            @endif
        </div>
        <div class="col-md-6">
            @if (!empty($dashboardLayout[2][0]))
            @include('admin.layoutContent.content' . $dashboardLayout[2][0])
            @endif
        </div>
    </div>
    <div class="row {{ $col1Slider }}">
        <div class="col-md-6">
            @if (!empty($dashboardLayout[1][1]))
            @include('admin.layoutContent.content' . $dashboardLayout[1][1])
            @endif
        </div>
        <div class="col-md-6">
            @if (!empty($dashboardLayout[2][1]))
            @include('admin.layoutContent.content' . $dashboardLayout[2][1])
            @endif
        </div>
    </div>
    <div class="row {{ $col1Slider }}">
        <div class="col-md-6">
            @if (!empty($dashboardLayout[1][2]))
            @include('admin.layoutContent.content' . $dashboardLayout[1][2])
            @endif
        </div>
        <div class="col-md-6">
            @if (!empty($dashboardLayout[2][2]))
            @include('admin.layoutContent.content' . $dashboardLayout[2][2])
            @endif
        </div>
    </div>
    <div class="row {{ $col1Slider }}">
        <div class="col-md-6">
            @if (!empty($dashboardLayout[1][3]))
            @include('admin.layoutContent.content' . $dashboardLayout[1][3])
            @endif
        </div>
        <div class="col-md-6">
            @if (!empty($dashboardLayout[2][3]))
            @include('admin.layoutContent.content' . $dashboardLayout[2][3])
            @endif
        </div>
    </div>
    @else
    <!--- START:: Slider Area ------->
    <div class="row margin-bottom-20">
        <div class="col-md-12">
            @include('layouts.default.slider')
        </div>
    </div>
    <!--- END:: Slider Area ------->
    <!-- STRAT:TERM & Major Events Block -->
    <div class="row margin-top-10">
        <?php
        $colClass = !empty($majorEvent) ? '3' : '4';
        ?>
        <div class="col-lg-{{$colClass}} col-md-{{$colClass}} col-sm-6 col-xs-12">
            <div class="dashboard-stat-v2 dashboard-stat2 dashboard-stat green-steel term-dashboard-stat green-stat height-100 tooltips">
                <div class="display term-dashboard-display">
                    <div class="number">
                        <h3>
                            <small class="font-white">Term-1</small>
                        </h3>
                        <small class="font-white">Progress 58%</small>
                    </div>
                    <div class="">
                        <svg id="animated-1" class="count-svg" data-svg-val="1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="120" height="120" viewBox="0 0 120 120" style="width: 80px;
                             height: 80px;
                             float: right;">

                        <?php
                        $fDash = (58 * 251.2) / 100;
                        $lDash = 251.2 - $fDash;
                        ?>
                        <path id="progress2" stroke-linecap="round" stroke-width="10" stroke="#a2dad7"
                              fill="none" stroke-dasharray="251.2,0"
                              d="M50 10
                              a 40 40 0 0 1 0 80
                              a 40 40 0 0 1 0 -80" >
                        </path>
                        <path id="progress-1" stroke-linecap="round" stroke-width="10" stroke="#ffffff" fill="none"
                              stroke-dasharray="{{$fDash . ',' . $lDash}}"
                              d="M50 10
                              a 40 40 0 0 1 0 80
                              a 40 40 0 0 1 0 -80">
                        </path>
                        <text id="count-1" x="50" y="50" text-anchor="middle" dy="7" font-size="20" class="" fill="#ffffff">58</text>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-{{$colClass}} col-md-{{$colClass}} col-sm-6 col-xs-12">
            <div class="dashboard-stat-v2 dashboard-stat2 dashboard-stat red-steel term-dashboard-stat red-stat height-100 tooltips">
                <div class="display term-dashboard-display">
                    <div class="number">
                        <h3>
                            <small class="font-white">Term-2</small>
                        </h3>
                        <small class="font-white">Progress 36%</small>
                    </div>
                    <div class="">
                        <svg id="animated-2" class="count-svg" data-svg-val="2" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="120" height="120" viewBox="0 0 120 120" style="width: 80px;
                             height: 80px;
                             float: right;">
                        <circle cx="50" cy="50" r="50" fill="#C49F4701"/>
                        <?php
                        $fDash = (36 * 251.2) / 100;
                        $lDash = 251.2 - $fDash;
                        ?>
                        <path id="progress2" stroke-linecap="round" stroke-width="10" stroke="#f1a5aa"
                              fill="none" stroke-dasharray="251.2,0"
                              d="M50 10
                              a 40 40 0 0 1 0 80
                              a 40 40 0 0 1 0 -80" >
                        </path>
                        <path id="progress-2" stroke-linecap="round" stroke-width="10" stroke="#ffffff" fill="none"
                              stroke-dasharray="{{$fDash . ',' . $lDash}}"
                              d="M50 10
                              a 40 40 0 0 1 0 80
                              a 40 40 0 0 1 0 -80">
                        </path>
                        <text id="count-2" x="50" y="50" text-anchor="middle" dy="7" font-size="20" fill="#ffffff" class="bold font-white">36</text>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-{{$colClass}} col-md-{{$colClass}} col-sm-6 col-xs-12">
            <div class="dashboard-stat-v2 dashboard-stat2 dashboard-stat red-steel term-dashboard-stat purple-stat height-100 tooltips">
                <div class="display term-dashboard-display">
                    <div class="number">
                        <h3>
                            <small class="font-white">Term-3</small>
                        </h3>
                        <small class="font-white">Progress 96%</small>
                    </div>
                    <div class="">
                        <svg id="animated-3" class="count-svg" data-svg-val="3" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="120" height="120" viewBox="0 0 120 120" style="width: 80px;
                             height: 80px;
                             float: right;">
                        <circle cx="50" cy="50" r="50" fill="#C49F4701"/>
                        <?php
                        $fDash = (96 * 251.2) / 100;
                        $lDash = 251.2 - $fDash;
                        ?>
                        <path id="progress2" stroke-linecap="round" stroke-width="10" stroke="#c7a2d5"
                              fill="none" stroke-dasharray="251.2,0"
                              d="M50 10
                              a 40 40 0 0 1 0 80
                              a 40 40 0 0 1 0 -80" >
                        </path>
                        <path id="progress-3" stroke-linecap="round" stroke-width="10" stroke="#ffffff" fill="none"
                              stroke-dasharray="{{$fDash . ',' . $lDash}}"
                              d="M50 10
                              a 40 40 0 0 1 0 80
                              a 40 40 0 0 1 0 -80">
                        </path>
                        <text id="count-3"  x="50" y="50" text-anchor="middle" dy="7" font-size="20" fill="#ffffff" class="bold font-white">96</text>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        <!--START: major events-->
        <div class="col-lg-{{$colClass}} col-md-{{$colClass}} col-sm-6 col-xs-12">
            <div class="border border-default dashboard-stat-v2 dashboard-stat margin-bottom-0 height-100">
                <div class="dashboard-title-back-style height-30">
                    <h4 class="font-white text-center bold font-12">@lang('label.MAJOR_EVENTS')</h4>
                </div>
                <div class="padding-5">
                    <marquee direction="up" onmouseover="this.stop();" onmouseout="this.start();" class="height-100">
                        @if (!$majorEvent->isEmpty())
                        @foreach ($majorEvent as $item)

                        <div class="desc font-green"><span class="wt-bold">@lang('label.EVENT_ITEM'):</span>{{ $item->name }}</div>
                        <div class="desc font-blue-dark"><span class="wt-bold">@lang('label.DATE'):</span>
                            {{ Helper::formatDate2($item->from_date) }}
                            {{ isset($item->to_date) ? __('label.TO') . ' ' . Helper::formatDate2($item->to_date) : '' }}
                        </div>

                        @endforeach
                        @endif
                    </marquee>
                </div>
            </div>
        </div>    
        <!--END: major events-->
    </div>
    <!-- END:TERM & Major Events Block -->
    <!--START CHART-->
    <div class="row margin-top-10">
      
        <div class="col-md-6">
            <div class="dashboard-stat-v2 dashboard-stat">
                <!--        <div class="font-white dashboard-title-back-style">
                    <h4 class="text-center bold">@lang('label.RECRUIT_STATISTICS') (@lang('label.ALL_BATCHES'))</h4>
                </div>-->
                
                <div class="font-white dashboard-title-back-style">
                    <h4 class="text-center bold font-13">@lang('label.RECRUIT_STATISTICS') (@lang('label.ACTIVE_TRAINING_YEAR'))</h4>
                </div>
                <div class="tabbable-line">
                    <ul class="nav nav-tabs ">
                        @if (!empty($batchList))
                        <?php
                        $sl = 0;
                        ?>
                        @foreach ($batchList as $batchId => $item)
                        <?php
                        ++$sl;
                        if ($sl == 1) {
                            $active = 'active';
                        } else {
                            $active = '';
                        }
                        ?>
                        <li class="{{ $active }}">
                            <a class="batch" data-id="{{ $batchId }}"
                               data-toggle="tab">{{ $item }}</a>
                        </li>
                        @endforeach
                        @endif
                    </ul>
                    <?php
                    if (empty($batchList)) {
                        $border = 'border: 1px solid #F8F9F9;text-align: center;';
                    } else {
                        $border = '';
                    }
                    ?>
                    <div id="getChart" style="min-width:250px; height: 300px; margin: 0 auto;"></div>
<!--                    <div class="tab-content" style="{{ $border }}">
                        <div class="tab-pane active">

                            @if (!empty($batchList))

                            @else
                            <span>@lang('label.BATCH_NOT_ASSIGN')</span>
                            @endif
                        </div>
                    </div>-->
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="dashboard-stat-v2 dashboard-stat">
                <div class="font-white dashboard-title-back-style">
                    <h4 class="text-center bold font-13">@lang('label.ABSENT') (@lang('label.TODAY'))</h4>
                </div>
                <div id="absentChartDiv" style="min-width:250px; height: 300px; margin: 0 auto;"></div>
            </div>
        </div>
    </div>
    <!--END CHART-->
    @endif


    <!--data count-->
    <div class="row margin-top-10">
        <?php
        $colMd = '8';
        ?>
        @if ($recruitDropStatus->isEmpty())
        <?php
        $colMd = '12';
        ?>
        @endif
        <div class="col-md-{{ $colMd }}">
            <div class="">
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-3">
                            <div class="text-center">
                                <div class="dot bg-white rounded dashboard-dots">
                                    <span class="wt-bold text-center display-block font-green-steel">0{{ $countCurrentBatch }}</span>
                                    <span class="bold text-center display-block font-12 font-green-steel">@lang('label.CURRENT_BATCHES')</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div style="text-align:center">
                                <div class="dot bg-white rounded dashboard-dots">
                                    <span class="wt-bold text-center font-red-steel display-block">{{ count($countTotalEvent) }}</span>
                                    <span class="font-12 text-center font-red-steel display-block">@lang('label.TOTAL_EVENT')</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div style="text-align:center">
                                <div class="dot bg-white rounded dashboard-dots">
                                    <span class="wt-bold text-center font-blue-steel display-block">{{ $recruitJoint }}</span>
                                    <span class="font-12 text-center font-blue-steel display-block">@lang('label.TOTAL_STRENGTH')</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div style="text-align:center">
                                <div class="dot bg-white rounded dashboard-dots">
                                    <span class="wt-bold text-center font-purple-steel display-block">{{ $recruitJoint }}</span>
                                    <span class="font-12 text-center font-purple-steel display-block">@lang('label.TOTAL_STRENGTH')</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--drop chart center wise-->
        @if (!$recruitDropStatus->isEmpty())
        <div class="col-md-4">
            <div class="dashboard-stat-v2 dashboard-stat">
                <div class="font-white dashboard-title-back-style">
                    <h4 class="text-center bold font-13">@lang('label.ACTIVE_TRAINING_YEAR_DROP_STATUS')</h4>
                </div>
                <div id="pieChartDiv" style="min-width: 50%; height:100px; margin: 0 auto;"></div>
            </div>
        </div>
        @endif
    </div>
    <!--data count-->
    <!--Active year START CHART-->
    @if (!empty($batchList))
    @if (!empty($activeYearRecruitPlain))
    <!--<div class="row margin-bottom-10">
    <div class="col-md-12">
        <div class="font-white dashboard-title-back-style">
            <h4 class="text-center bold">@lang('label.RECRUIT_STATISTICS') (@lang('label.ACTIVE_TRAINING_YEAR'))</h4>
        </div>
        <div class="tabbable-line">
            <ul class="nav nav-tabs ">
                @if (!empty($batchList))
    <?php
    $sl = 0;
    ?>
                @foreach ($batchList as $batchId => $item)
    <?php
    ++$sl;
    if ($sl == 1) {
        $active = 'active';
    } else {
        $active = '';
    }
    ?>
                <li class="{{ $active }}">
                    <a class="batch" data-id="{{ $batchId }}" data-toggle="tab">{{ $item }}</a>
                </li>
@endforeach
@endif
            </ul>
    <?php
    if (empty($batchList)) {
        $border = 'border: 1px solid #F8F9F9;text-align: center;';
    } else {
        $border = '';
    }
    ?>
            <div class="tab-content" style="{{ $border }}">
                <div class="tab-pane active">
                    @if (!empty($batchList))
<div id="getChart">
                    </div>
@else
<span>@lang('label.BATCH_NOT_ASSIGN')</span>
@endif
                </div>
            </div>
        </div>
    </div>
</div>-->
    @endif
    @endif
    <div class="row margin-top-10">

        <!--RELATIONSHIP SETUP SHORT ICON-->
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
            <a class="dashboard-stat dashboard-stat-v2 blue-madison tooltips"
               href="{{ URL::to('centerToBatch') }}" title="@lang('label.RELATIONSHIP_SETUP')">
                <div class="visual">
                    <svg class="" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 250 250">
                    <image x="5" y="5" xlink:href="data:img/png;base64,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"/>
                    </svg>
                </div>
                <div class="details">
                    <div class="number">
                        <svg class="fsvg-card-inner" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 250 250">
                        <image x="5" y="5" xlink:href="data:img/png;base64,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"/>
                        </svg>
                    </div>
                    <div class="desc font-13">@lang('label.CENTER_TO_BATCH')</div>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
            <a class="dashboard-stat dashboard-stat-v2 bg-yellow green tooltips"
               href="{{ URL::to('moduleToBatch') }}" title="@lang('label.RELATIONSHIP_SETUP')">
                <div class="visual">
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 250 250">
                    <image xlink:href="data:img/png;base64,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"/>
                    </svg>
                </div>
                <div class="details">
                    <div class="number">
                        <svg class="fsvg-card-inner" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 250 250">
                        <image xlink:href="data:img/png;base64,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"/>
                        </svg>
                    </div>
                    <div class="desc font-13">@lang('label.MODULE_TO_BATCH')</div>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
            <a class="dashboard-stat dashboard-stat-v2 green tooltips"
               href="{{ URL::to('subjectToModule') }}" title="@lang('label.RELATIONSHIP_SETUP')">
                <div class="visual">
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 250 250">
                    <image xlink:href="data:img/png;base64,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"/>
                    </svg>
                </div>
                <div class="details">
                    <div class="number">
                        <svg class="fsvg-card-inner" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 250 250">
                        <image xlink:href="data:img/png;base64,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"/>
                        </svg>
                    </div>
                    <div class="desc font-13">@lang('label.SUBJECT_TO_MODULE')</div>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
            <a class="dashboard-stat dashboard-stat-v2 red-soft tooltips"
               href="{{ URL::to('eventToSubject') }}" title="@lang('label.RELATIONSHIP_SETUP')">
                <div class="visual">
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 250 250">
                    <image xlink:href="data:img/png;base64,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"/>
                    </svg>
                </div>
                <div class="details">
                    <div class="number">
                        <svg class="fsvg-card-inner" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 250 250">
                        <image xlink:href="data:img/png;base64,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"/>
                        </svg>
                    </div>
                    <div class="desc font-13">@lang('label.EVENT_TO_SUBJECT')</div>
                </div>
            </a>
        </div> <!--END RELATIONSHIP SETUP SHORT ICON-->
        <!--MARK AND WT DISTR SETUP SHORT ICON-->
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
            <a class="dashboard-stat dashboard-stat-v2 purple-plum tooltips"
               href="{{ URL::to('moduleWtDistr') }}" title="@lang('label.MODULE_WT_DISTR')">
                <div class="visual">
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 250 250">
                    <image x="1" y="1" xlink:href="data:img/png;base64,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"/>
                    </svg>

                </div>
                <div class="details">
                    <div class="number">
                        <svg class="fsvg-card-inner" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 250 250">
                        <image x="1" y="1" xlink:href="data:img/png;base64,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"/>
                        </svg>

                    </div>
                    <div class="desc font-13">@lang('label.MODULE_WT_DISTR')</div>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
            <a class="dashboard-stat dashboard-stat-v2 green-soft tooltips"
               href="{{ URL::to('subjectWtDistr') }}" title="@lang('label.SUBJECT_WT_DISTR')">
                <div class="visual">
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 250 250">
                    <image x="1" y="1" xlink:href="data:img/png;base64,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"/>
                    </svg>
                </div>
                <div class="details">
                    <div class="number">
                        <svg class="fsvg-card-inner" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 250 250">
                        <image x="1" y="1" xlink:href="data:img/png;base64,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"/>
                        </svg>
                    </div>
                    <div class="desc font-13">@lang('label.SUBJECT_WT_DISTR')</div>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
            <a class="dashboard-stat dashboard-stat-v2 dashboard-card-color tooltips"
               href="{{ URL::to('eventWtDistr') }}" title="@lang('label.EVENT_WT_DISTR')">
                <div class="visual">
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 250 250">
                    <image x="1" y="1" xlink:href="data:img/png;base64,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"/>
                    </svg>
                </div>
                <div class="details">
                    <div class="number">
                        <svg class="fsvg-card-inner" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 250 250">
                        <image x="1" y="1" xlink:href="data:img/png;base64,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"/>
                        </svg>
                    </div>
                    <div class="desc font-13">@lang('label.EVENT_WT_DISTR')</div>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
            <a class="dashboard-stat dashboard-stat-v2 blue-hoki tooltips"
               href="{{ URL::to('observationWtDistr') }}" title="@lang('label.OBSERVATION_WT_DISTR')">
                <div class="visual">
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 250 250">
                    <image x="1" y="1" xlink:href="data:img/png;base64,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"/>
                    </svg>
                </div>
                <div class="details">
                    <div class="number">
                        <svg  class="fsvg-card-inner" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 250 250">
                        <image x="1" y="1" xlink:href="data:img/png;base64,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"/>
                        </svg>
                    </div>
                    <div class="desc font-13">@lang('label.OBSERVATION_WT_DISTR')</div>
                </div>
            </a>
        </div> <!--END MARK AND WT DISTR SETUP SHORT ICON-->

        <!--REPORT SETUP SHORT ICON-->
        @if (in_array(Auth::user()->group_id, [1, 2]))
        <!--        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <a class="dashboard-stat dashboard-stat-v2 green-seagreen tooltips"
                       href="{{ URL::to('squadWiseResult') }}" title="@lang('label.REPORT')">
                        <div class="visual">
                            <i class="fa fa-file-text-o"></i>
                        </div>
                        <div class="details">
                            <div class="number">
                                <i class="fa fa-file-text-o"></i>
                            </div>
                            <div class="desc">@lang('label.SQUAD_WISE_RESULT')</div>
                        </div>
                    </a>
                </div>
        
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <a class="dashboard-stat dashboard-stat-v2 red-soft tooltips"
                       href="{{ URL::to('eventWiseResult') }}" title="@lang('label.REPORT')">
                        <div class="visual">
                            <i class="fa fa-list-alt"></i>
                        </div>
                        <div class="details">
                            <div class="number">
                                <i class="fa fa-list-alt"></i>
                            </div>
                            <div class="desc">@lang('label.EVENT_WISE_RESULT')</div>
                        </div>
                    </a>
                </div>
        
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <a class="dashboard-stat dashboard-stat-v2 blue-madison tooltips"
                       href="{{ URL::to('courseResult') }}" title="@lang('label.REPORT')">
                        <div class="visual">
                            <i class="fa fa-file-text-o"></i>
                        </div>
                        <div class="details">
                            <div class="number">
                                <i class="fa fa-file-text-o"></i>
                            </div>
                            <div class="desc">@lang('label.COURSE_RESULT')</div>
                        </div>
                    </a>
                </div>
        
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <a class="dashboard-stat dashboard-stat-v2 green   tooltips"
                       href="{{ URL::to('courseDetailsResult') }}" title="@lang('label.REPORT')">
                        <div class="visual">
                            <i class="fa fa-list-alt"></i>
                        </div>
                        <div class="details">
                            <div class="number">
                                <i class="fa fa-list-alt"></i>
                            </div>
                            <div class="desc">@lang('label.COURSE_DETAILS_RESULT')</div>
                        </div>
                    </a>
                </div>
        
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <a class="dashboard-stat dashboard-stat-v2 dashboard-card-bg-1 tooltips"
                       href="{{ URL::to('markWtDistr') }}" title="@lang('label.REPORT')">
                        <div class="visual">
                            <svg class="" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 250 250">
                            <image x="5" y="5" xlink:href="data:img/png;base64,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"/>
                            </svg>
                        </div>
                        <div class="details">
                            <div class="number">
                                <svg class="fsvg-card-inner" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 250 250">
                                <image x="5" y="5" xlink:href="data:img/png;base64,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"/>
                                </svg>
                            </div>
                            <div class="desc font-13">@lang('label.MODULE_WT_DISTRIBUTION')</div>
                        </div>
                    </a>
                </div>
        
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <a class="dashboard-stat dashboard-stat-v2 green-seagreen tooltips"
                       href="{{ URL::to('recruitList') }}" title="@lang('label.REPORT')">
                        <div class="visual">
                            <i class="fa fa-list"></i>
                        </div>
                        <div class="details">
                            <div class="number">
                                <span>
                                    <i class="fa fa-list"></i>
                                </span>
                            </div>
                            <div class="desc">@lang('label.RECRUIT_LIST')</div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <a class="dashboard-stat dashboard-stat-v2 red-soft tooltips"
                       href="{{ URL::to('squadList') }}" title="@lang('label.REPORT')">
                        <div class="visual">
                            <i class="fa fa-reorder"></i>
                        </div>
                        <div class="details">
                            <div class="number">
                                <span>
                                    <i class="fa fa-reorder"></i>
                                </span>
                            </div>
                            <div class="desc">@lang('label.SQUAD_LIST')</div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <a class="dashboard-stat dashboard-stat-v2 blue-madison tooltips"
                       href="{{ URL::to('recruitBioData') }}" title="@lang('label.REPORT')">
                        <div class="visual">
                            <i class="fa fa-file-text-o"></i>
                        </div>
                        <div class="details">
                            <div class="number">
                                <i class="fa fa-file-text-o"></i>
                            </div>
                            <div class="desc">@lang('label.RECRUIT_BIO_DATA')</div>
                        </div>
                    </a>
                </div>-->
        @endif
    </div>
</div>

<!--Ets Summary modal-->
<div class="modal fade" id="etsSummaryModal" tabindex="-1" role="basic" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div id="showEtsSummary">
        </div>
    </div>
</div>
<script src="{{ asset('public/js/apexcharts.min.js') }}" type="text/javascript"></script>
<script>
 var options1 = {
                        series: [{
                        name: '',
                                data: [1472,1416]
                        }],
                                annotations: {
                                points: [{
                                x: 'Bananas',
                                        seriesIndex: 0,
                                        label: {
                                        borderColor: '#775DD0',
                                                offsetY: 0,
                                                style: {
                                                color: '#fff',
                                                        background: '#775DD0',
                                                },
                                                text: '',
                                        }
                                }]
                                },
                                chart: {
                                height: 200,
                                        type: 'bar',
                                },
                                plotOptions: {
                                bar: {
                                    distributed: true,
                                    borderRadius: 10,
                                    columnWidth: '30%',
                                }
                                },
                               colors: ['#e99823','#359ace'],
                                dataLabels: {
                                enabled: false,
                                },
                                stroke: {
                                width: 0
                                },
                                grid: {
                                row: {
                                colors: ['#fff', '#f2f2f2']
                                }
                                },
                                xaxis: {
                                    labels: {
                                    rotate: - 60
                                    },
                                            categories: ['Forecasted by PA Date', 'Total Strength'],
                                            tickPlacement: 'on',

                                },
                                yaxis: {
                                title: {
                                text: '',
                                },
                                       
                                },
 
                                fill: {
                                type: 'gradient',
                                        gradient: {
                                        shade: 'light',
                                                type: "horizontal",
                                                shadeIntensity: 0.25,
                                                gradientToColors: undefined,
                                                inverseColors: true,
                                                opacityFrom: 0.85,
                                                opacityTo: 0.85,
                                                stops: [50, 0, 100]
                                        },
                                }
                        };
                        var chart1 = new ApexCharts(document.querySelector("#getChart"), options1);
                        chart1.render();

</script>
<script src="{{asset('public/js/snap.svg-min.js')}}" type="text/javascript"></script>

<script type="text/javascript">
                        $(function() {
                        //ABSENT BAR CHART START
                        var colors = ['#008FFB', '#26a69a', '#775DD0', '#FF4560', '#00E396', '#FEB019',
                                '#546E7A', '#D10CE8'
                        ];
                        var options2 = {
                        chart: {
                        height: 330,
                                type: 'bar',
                                toolbar: {
                                show: false
                                },
                                events: {
                                dataPointSelection: function(event, chartContext, config) {

                                var absentState = config.w.config.series[0].data[config
                                        .dataPointIndex];
                                var categoriesName = config.w.globals.labels[config
                                        .dataPointIndex];
                                // console.log(config.w.globals.labels[config.dataPointIndex]);
                                $.ajax({
                                url: "{{ URL::to('dashboard/getAttendanceSummary') }}",
                                        type: "POST",
                                        dataType: "json",
                                        headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                                                .attr('content')
                                        },
                                        data: {
                                        categories_name: categoriesName,
                                        },
                                        beforeSend: function() {
                                        //     App.blockUI({boxed: true});
                                        },
                                        success: function(res) {
                                        $("#etsSummaryModal").modal("show");
                                        $("#showEtsSummary").html(res.html);
                                        $('.tooltips').tooltip();
                                        //table header fix
                                        $(".table-head-fixer-color")
                                                .tableHeadFixer();
                                        },
                                        error: function(jqXhr, ajaxOptions,
                                                thrownError) {
                                        if (jqXhr.status == 400) {
                                        var errorsHtml = '';
                                        var errors = jqXhr.responseJSON
                                                .message;
                                        $.each(errors, function(key,
                                                value) {
                                        errorsHtml += '<li>' +
                                                value[0] + '</li>';
                                        });
                                        toastr.error(errorsHtml, jqXhr
                                                .responseJSON.heading,
                                                options);
                                        } else if (jqXhr.status == 401) {
                                        toastr.error(jqXhr.responseJSON
                                                .message, '', options);
                                        } else {
                                        toastr.error('Error',
                                                'Something went wrong',
                                                options);
                                        }
                                        //                        App.unblockUI();
                                        }
                                }); //ajax
                                }
                                },
                        },
                                colors: colors,
                                plotOptions: {
                                bar: {
                                horizontal: false,
                                        columnWidth: '50%',
                                        distributed: true,
                                        // endingShape: 'rounded',
                                        dataLabels: {
                                        position: 'top', // top, center, bottom
                                        },
                                },
                                },
                                dataLabels: {
                                enabled: true,
                                        formatter: function(val) {
                                        return val;
                                        },
                                        offsetY: - 20,
                                        style: {
                                        fontSize: '12px',
                                                colors: ["#000"]
                                        }
                                },
                                stroke: {
                                show: true,
                                        width: 2,
                                        // colors: ['transparent']
                                },
                                series: [{
                                name: "@lang('label.RECRUIT')",
                                        data: [
<?php
$cmh = !empty($otherAbsentArr[2]) ? count($otherAbsentArr[2]) : 0;
$awol_osl = !empty($otherAbsentArr[4]) ? count($otherAbsentArr[4]) : 0;
$comd = !empty($otherAbsentArr[6]) ? count($otherAbsentArr[6]) : 0;
$leave = !empty($otherAbsentArr[7]) ? count($otherAbsentArr[7]) : 0;
$tmc = !empty($otherAbsentArr[8]) ? count($otherAbsentArr[8]) : 0;
$attn_b = !empty($otherAbsentArr[9]) ? count($otherAbsentArr[9]) : 0;
$attn_c = !empty($otherAbsentArr[10]) ? count($otherAbsentArr[10]) : 0;
?>

                                        "{{ $cmh }}",
                                                "{{ $awol_osl }}",
                                                "{{ $comd }}",
                                                "{{ $leave }}",
                                                "{{ $tmc }}",
                                                "{{ $attn_b }}",
                                                "{{ $attn_c }}",
                                        ]
                                }, ],
                                xaxis: {
                                labels: {
                                rotate: - 45,
                                        style: {
                                        colors: colors,
                                                fontSize: '14px'
                                        }
                                },
                                        categories: [
                                                "@lang('label.CMH')",
                                                "@lang('label.AWOL/OSL')",
                                                "@lang('label.COMD')",
                                                "@lang('label.LEAVE')",
                                                "@lang('label.TMC')",
                                                "@lang('label.ATTN_B')",
                                                "@lang('label.ATTN_C/LINE_SICK')",
                                        ],
                                },
                                yaxis: {
                                title: {
                                text: 'Absent'
                                }
                                },
                                fill: {
                                //                                opacity: 1
                                type: 'gradient',
                                        gradient: {
                                        shade: 'light',
                                                type: "horizontal",
                                                shadeIntensity: 0.50,
                                                gradientToColors: undefined,
                                                inverseColors: true,
                                                opacityFrom: 0.95,
                                                opacityTo: 0.95,
                                                stops: [80, 50, 80]
                                        },
                                },
                                tooltip: {
                                y: {
                                formatter: function(val) {
                                return val
                                }
                                }
                                }
                        }

                        var chart2 = new ApexCharts(
                                document.querySelector("#absentChartDiv"),
                                options2
                                );
                        chart2.render();
                        //Endof absent Chart
                        //BAR CHART END

                        //        pie chart


                        // Create chart instance
//                            var piechart = am4core.create("pieChartDiv1", am4charts.PieChart3D);
//                            piechart.hiddenState.properties.opacity = 0; // this creates initial fade-in

                        // Set data
                        // var selected;
                        // var types = [


                        //];
                        // Add data
//                            piechart.data = generateChartData();
//                            piechart.innerRadius = am4core.percent(40);
//                            piechart.depth = 20;
//                            // Add and configure Series
//                            var pieSeries = piechart.series.push(new am4charts.PieSeries3D());
//                            pieSeries.dataFields.value = "percent";
//                            pieSeries.dataFields.category = "type";
//                            //        pieSeries.slices.template.propertyFields.fill = "color";
//                            pieSeries.slices.template.propertyFields.isActive = "pulled";
//                            pieSeries.slices.template.strokeWidth = 0;
//                            pieSeries.slices.template.cornerRadius = 5;
//                            pieSeries.colors.step = 3;
//                            function generateChartData() {
//                            var chartData = [];
//                            for (var i = 0; i < types.length; i++) {
//                            if (i == selected) {
//                            for (var x = 0; x < types[i].subs.length; x++) {
//                            chartData.push({
//                            type: types[i].subs[x].type,
//                                    percent: types[i].subs[x].percent,
//                                    color: types[i].color,
//                                    pulled: true
//                            });
//                            }
//                            } else {
//                            chartData.push({
//                            type: types[i].type,
//                                    percent: types[i].percent,
//                                    color: types[i].color,
//                                    id: i
//                            });
//                            }
//                            }
//                            return chartData;
//                            }
//
//                            pieSeries.slices.template.events.on("hit", function(event) {
//                            if (event.target.dataItem.dataContext.id != undefined) {
//                            selected = event.target.dataItem.dataContext.id;
//                            } else {
//                            selected = undefined;
//                            }
//                            piechart.data = generateChartData();
//                            });




                        var options3 = {
                        responsive: true,
                                maintainAspectRatio: false,
                                series: [90, 10],
                                chart: {
                                width: 300,
                                        height: 150,
                                        type: 'donut',
                                },
                                plotOptions: {
                                pie: {
                                startAngle: - 90,
                                        endAngle: 270
                                }
                                },
                                dataLabels: {
                                enabled: false
                                },
                                fill: {
                                type: 'gradient',
                                },
                                legend: {
                                formatter: function(val, opts) {
                                return val + " - " + opts.w.globals.series[opts.seriesIndex]
                                }
                                },
                                title: {
                                text: ''
                                },
                                responsive: [{
                                breakpoint: 480,
                                        options: {
                                        chart: {
                                        width: 200
                                        },
                                                legend: {
                                                position: 'bottom'
                                                }
                                        }
                                }]
                        };
                        var chart3 = new ApexCharts(document.querySelector("#pieChartDiv"), options3);
                        chart3.render();
                        //        ajax start
                        $(document).on("click", ".batch", function() {
                        var batchId = $(this).data("id");
                        var options = {
                        closeButton: true,
                                debug: false,
                                positionClass: "toast-bottom-right",
                                onclick: null
                        };
                        $.ajax({
                        url: "{{ URL::to('/dashboard/getBatchActiveYear') }}",
                                type: "POST",
                                dataType: "json",
                                headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                        'content')
                                },
                                data: {
                                batch_id: batchId,
                                },
                                beforeSend: function() {
                                App.blockUI({
                                boxed: true
                                });
                                },
                                success: function(res) {
                                //$('#getChart').html(res.html);
                                $('.js-source-states').select2();
                                App.unblockUI();
                                },
                                error: function(jqXhr, ajaxOptions, thrownError) {
                                toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error',
                                        options);
                                App.unblockUI();
                                }
                        }); //ajax
                        });
                        //batch wise data

                        var batchId = $(".batch").data("id");
                        var options = {
                        closeButton: true,
                                debug: false,
                                positionClass: "toast-bottom-right",
                                onclick: null
                        };
                        $.ajax({
                        url: "{{ URL::to('/dashboard/getBatchActiveYear') }}",
                                type: "POST",
                                dataType: "json",
                                headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                data: {
                                batch_id: batchId,
                                },
                                beforeSend: function() {
                                App.blockUI({
                                boxed: true
                                });
                                },
                                success: function(res) {
                                //$('#getChart').html(res.html);
                                $('.js-source-states').select2();
                                App.unblockUI();
                                },
                                error: function(jqXhr, ajaxOptions, thrownError) {
                                toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                                App.unblockUI();
                                }
                        }); //ajax





                        $(function () {
                        var count1 = $(('#count-1'));
                        var count2 = $(('#count-2'));
                        var count3 = $(('#count-3'));
                        //var dataVal = $(('.count-svg').attr('data-svg-val'));
                        $({Counter: 0}).animate({Counter: count1.text()}, {
                        duration: 2000,
                                easing: 'linear',
                                step: function () {
                                count1.text(Math.ceil(this.Counter) + "%");
                                }

                        });
                        $({Counter: 0}).animate({Counter: count2.text()}, {
                        duration: 2000,
                                easing: 'linear',
                                step: function () {
                                count2.text(Math.ceil(this.Counter) + "%");
                                }
                        });
                        $({Counter: 0}).animate({Counter: count3.text()}, {
                        duration: 2000,
                                easing: 'linear',
                                step: function () {
                                count3.text(Math.ceil(this.Counter) + "%");
                                }
                        });
                        var s1 = Snap('#animated-1');
                        var s2 = Snap('#animated-2');
                        var s3 = Snap('#animated-3');
                        var progress1 = $('svg#animated-1 path#progress-1');
                        var progress2 = $('svg#animated-2 path#progress-2');
                        var progress3 = $('svg#animated-3 path#progress-3');
                        progress1.attr({strokeDasharray: '0, 251.2'});
                        progress2.attr({strokeDasharray: '0, 251.2'});
                        progress3.attr({strokeDasharray: '0, 251.2'});
                        s1.animate(0, 251.2, function (value) {
                        progress1.attr({'stroke-dasharray': value + ',251.2'});
                        }, 2000);
                        s2.animate(0, 251.2, function (value) {
                        progress2.attr({'stroke-dasharray': value + ',251.2'});
                        }, 2000);
                        s3.animate(0, 251.2, function (value) {
                        progress3.attr({'stroke-dasharray': value + ',251.2'});
                        }, 2000);
                        });
                        });




</script>
<!--EOF SHORT ICON-->
@endsection
