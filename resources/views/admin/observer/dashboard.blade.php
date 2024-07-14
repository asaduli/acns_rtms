@extends('layouts.default.master')
@section('data_count')
@if (session('status'))
<div class="alert alert-success">
    {{ session('status') }}
</div>
@endif

<div class="portlet-body">
    <!--<div class="page-bar bg-default">
        <ul class="page-breadcrumb margin-top-10">
            <li>
                <a href="{{url('dashboard')}}">@lang('label.DASHBOARD')</a>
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
    @if(!$majorEvent->isEmpty())
    <div class="dashboard-scroller">
        <div class="marquee">

            <?php
            $str = '';
            ?>
            @foreach($majorEvent as $item)
            <?php $str .= '<i class="fa fa-envelope-o"></i> ' . $item->name . ' (' . Helper::formatDate2($item->from_date) . __('label.TO') . Helper::formatDate2($item->to_date) . ')' . ' || '; ?>
            @endforeach
            <?php
            echo trim($str, " || ");
            ?>
        </div>
    </div>
    <div class="clear-fix"></div>
</div>
@endif
<!--- START:: Slider Area ------->
<div class="row slider-div">
    <div class="col-md-7">
        @include('layouts.default.slider')
    </div>
    <div class="col-md-5">
        <!--major events-->
        <div class="border border-default" >
            <div class="font-white dashboard-title-back-style">
                <h4 class="text-center bold">@lang('label.MAJOR_EVENTS')</h4>
            </div>
            <div>
                <marquee direction="up" onmouseover="this.stop();" onmouseout="this.start();" class="dash-marquee">
                    @if(!$majorEvent->isEmpty())
                    @foreach($majorEvent as $item)
                    <ul class="feeds margin-bottom-10 bold">
                        <li style="border-radius:4% !important">
                            <div class="col1">
                                <div class="cont">
                                    <div class="cont-col2">
                                        <div class="desc font-green">@lang('label.EVENT_ITEM'): {{$item->name}}</div>
                                        <div class="desc font-blue-dark">@lang('label.DATE'): {{Helper::formatDate2($item->from_date)}} {{isset($item->to_date)?__('label.TO').' '. Helper::formatDate2($item->to_date):'' }}</div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                    @endforeach
                    @endif
                </marquee>
            </div>
        </div>
    </div>
</div>
<!--- END:: Slider Area ------->
<br/>
<!--REPORT SHORT ICON-->
<div class="row">
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <a class="dashboard-stat dashboard-stat-v2 blue-madison tooltips" href="{{URL::to('platoonWiseResult')}}" title="@lang('label.REPORT')">
            <div class="visual">
                <i class="fa fa-file-text-o"></i>
            </div>
            <div class="details">
                <div class="number">
                    <i class="fa fa-file-text-o"></i>
                </div>
                <div class="desc">@lang('label.PLATOON_WISE_RESULT')</div>
            </div>
        </a>
    </div>

    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <a class="dashboard-stat dashboard-stat-v2 green-seagreen tooltips" href="{{URL::to('eventWiseResult')}}" title="@lang('label.REPORT')">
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
        <a class="dashboard-stat dashboard-stat-v2 red tooltips" href="{{URL::to('courseResult')}}" title="@lang('label.REPORT')">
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
        <a class="dashboard-stat dashboard-stat-v2 blue-hoki   tooltips" href="{{URL::to('courseDetailsResult')}}" title="@lang('label.REPORT')">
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

    @if(in_array(Auth::user()->group_id,[1,2]))
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <a class="dashboard-stat dashboard-stat-v2 yellow-gold tooltips" href="{{URL::to('markWtDistr')}}" title="@lang('label.REPORT')">
            <div class="visual">
                <i class="fa fa-filter"></i>
            </div>
            <div class="details">
                <div class="number">
                    <i class="fa fa-filter"></i>
                </div>
                <div class="desc">@lang('label.MARKS_WT_DISTRIBUTION')</div>
            </div>
        </a>
    </div>

    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <a class="dashboard-stat dashboard-stat-v2 blue-madison tooltips" href="{{URL::to('recruitList')}}" title="@lang('label.REPORT')">
            <div class="visual">
                <i class="fa fa-list"></i>
            </div>
            <div class="details">
                <div class="number">
                    <span>
                        <i class="fa fa-list" ></i>
                    </span>
                </div>
                <div class="desc">@lang('label.RECRUIT_LIST')</div>
            </div>
        </a>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <a class="dashboard-stat dashboard-stat-v2 green-seagreen tooltips" href="{{URL::to('platoonList')}}" title="@lang('label.REPORT')">
            <div class="visual">
                <i class="fa fa-reorder"></i>
            </div>
            <div class="details">
                <div class="number">
                    <span>
                        <i class="fa fa-reorder" ></i>
                    </span>
                </div>
                <div class="desc">@lang('label.PLATOON_LIST')</div>
            </div>
        </a>
    </div>
    @endif
    @if(in_array(Auth::user()->group_id,[4]))
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <a class="dashboard-stat dashboard-stat-v2 green-seagreen tooltips" href="{{URL::to('dropRecruitList')}}" title="@lang('label.REPORT')">
            <div class="visual">
                <i class="fa fa-reorder"></i>
            </div>
            <div class="details">
                <div class="number">
                    <span>
                        <i class="fa fa-reorder" ></i>
                    </span>
                </div>
                <div class="desc">@lang('label.DROP_RECRUIT_LIST')</div>
            </div>
        </a>
    </div>
    @endif
</div>
<!--EOF SHORT ICON-->

@endsection