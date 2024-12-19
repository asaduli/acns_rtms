@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.LOG_REPORT')
                </div>
              
                    @if (request()->generate == 'true' && $logData->isNotEmpty())
                        <div class="actions">
                            <?php $oparator = count($_GET) ? '&' : '?'; ?>
                            <a class="btn btn-md green-seagreen vcenter" target="_blank" href="{!! URL::full() . $oparator . 'view=print' !!}">
                                <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i> </span>
                            </a>
                            <a class="btn btn-warning vcenter" href="{!! URL::full().$oparator.'view=pdf' !!}">
                               <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i class="fa fa-file-pdf-o"></i></span>
                           </a>
                        </div>
                    @endif
         
            </div>
            <div class="portlet-body">

                <!-- Begin Filter-->
                {!! Form::open(['group' => 'form', 'url' => 'logReport/filter', 'class' => 'form-horizontal']) !!}

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="dateOfState">@lang('label.FROM_DATE') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                <div class="input-group date datepicker" data-date-start-date=""
                                    data-date-end-date="{!! date('Y-m-d') !!}" style="z-index: 999 !important;">
                                    {!! Form::text('from_date',!empty(Request::get('from_date')) ? Request::get('from_date') : date('Y-m-d'),
                                        ['id' => 'fromDate', 'class' => 'form-control', 'placeholder' => 'yyyy-mm-dd', 'readonly' => ''],
                                    ) !!}
                                    <span class="input-group-btn">
                                        <button class="btn default reset-date" type="button" remove="fromDate">
                                            <i class="fa fa-times"></i>
                                        </button>
                                        <button class="btn default date-set" type="button">
                                            <i class="fa fa-calendar"></i>
                                        </button>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-danger">{{ $errors->first('from_date') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="dateOfState">@lang('label.TO_DATE') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                <div class="input-group date datepicker" data-date-start-date=""
                                    data-date-end-date="{!! date('Y-m-d') !!}" style="z-index: 999 !important;">
                                    {!! Form::text('to_date',!empty(Request::get('to_date')) ? Request::get('to_date') : date('Y-m-d'),
                                        ['id' => 'toDate', 'class' => 'form-control', 'placeholder' => 'yyyy-mm-dd', 'readonly' => ''],
                                    ) !!}
                                    <span class="input-group-btn">
                                        <button class="btn default reset-date" type="button" remove="toDate">
                                            <i class="fa fa-times"></i>
                                        </button>
                                        <button class="btn default date-set" type="button">
                                            <i class="fa fa-calendar"></i>
                                        </button>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-danger">{{ $errors->first('to_date') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 col-md-offset-1">
                        <button type="submit" class="btn btn-md green filter-submit margin-bottom-20">
                            <i class="fa fa-search"></i> @lang('label.GENERATE')
                        </button>
                    </div>

                </div>      
                {!! Form::close() !!}
                <!-- End Filter -->

                <div class="row">
                    <div id="reportBody">
                        @if (request()->generate == 'true')

                        <div class="col-md-12">
                                <div class="sample webkit-scrollbar" style="max-height: 550px;">
                                    <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                        <thead>
                                            <tr>
                                                <th class="vcenter text-center">@lang('label.DATE')</th>
                                                <th class="vcenter text-center">@lang('label.NAME')</th>
                                                <th class="vcenter text-center">@lang('label.USER_GROUP')</th>
                                                <th class="vcenter text-center">@lang('label.LOGIN')</th>
                                                <th class="vcenter">@lang('label.LOGOUT')</th>

                                            </tr>
                                        
                                        </thead>
                                        <tbody>
                                            @if ($logData->isNotEmpty())

                                                    @foreach ($logData as $date=>$users)

                                                         @foreach ($users as $userData)

                                                            @foreach ( $userData['info'] as $item )                                
                                                     
                                                                <tr>

                                                                    @if(isset($item['date_span_count']))
                                                                    <td rowspan="{{ $item['date_span_count'] }}"  class="vcenter">{{ $date }}</td>
                                                                    @endif
                                                                    @if(isset($item['user_span_count']))
                                                                    <td rowspan="{{ $item['user_span_count'] }}" class="vcenter">{{ $userData['user_name'] }} </td>
                                                                    <td rowspan="{{ $item['user_span_count'] }}" class="vcenter">{{  $userData['group_name'] }}</td>
                                                                    @endif                                       
                                                                    <td>{{  !empty($item['login_datetime']) ?"{$item['login_datetime']->format('F, d Y h:i:s A')} ({$item['login_datetime']->diffForHumans()})" :''}}</td>
                                                                    <td>{{  !empty($item['logout_datetime']) ? "{$item['logout_datetime']->format('F, d Y h:i:s A')} ({$item['logout_datetime']->diffForHumans()})":''}}</td>
                                                                </tr>
                                                            @endforeach

                                                        @endforeach

                                                    @endforeach
                                                    <!--end foreach recruitArr-->
    
                                            @else
                                                <tr>
                                                    <td colspan="5" class="vcenter">@lang('label.NO_DATA_FOUND')</td>
                                                </tr>
                                            @endif
                                            <!--end check recruitArr-->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $(function() {
            $("#fixTable").tableHeadFixer({
                "left": 7
            });
            // start scrollbar //
            $('.sample').floatingScrollbar();

        });
    </script>
@stop
