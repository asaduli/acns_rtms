@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-heartbeat"></i>@lang('label.HEALTH_PROFILE')
            </div>
        </div>
        <div class="portlet-body">

            <div class="row">
                <!-- Begin Filter-->
                {!! Form::open(array('group' => 'form', 'url' => 'recuitHealthProfile/filter', 'class' => 'form-horizontal')) !!}
                <div class="row">
                    <div class="col-md-12">

                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="chestNo">@lang('label.CHEST_NO'):</label>
                                <div class="col-md-8">
                                    {!! Form::text('chest_no', request('chest_no'), 
                                    ['class' =>'form-control tooltips','placeholder'=>'Enter Chest No','autocomplete'=>'off','id' => 'chestNo',' data-placement'=>'bottom', 'title' =>__('label.CHEST_NO_FORMAT_SUPPORT'),]) !!}
                                    <span class="text-danger">{{ $errors->first('chest_no') }}</span>
                                    
                                {{-- <span class="font-blue-steel">@lang('label.CHEST_NO_FORMAT_SUPPORT')</span> --}}

                                  
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="recruitNo">@lang('label.RECRUIT_NO'):</label>
                                <div class="col-md-8">
                                    {!! Form::text('recruit_no', request('recruit_no'),
                                     ['class' =>'form-control tooltips','placeholder'=>'Enter Recruit No','autocomplete'=>'off','id' => 'recruitNo',' data-placement'=>'bottom', 'title' =>__('label.FORMAT_SUPPORT')]) !!}
                                    <span class="text-danger">{{ $errors->first('recruit_no') }}</span>
                                    {{-- <span class="font-blue-steel">@lang('label.FORMAT_SUPPORT')</span> --}}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label col-md-3" for="name">@lang('label.NAME'):</label>
                                <div class="col-md-8">
                                    {!! Form::text('name', request('name'), ['class' => 'form-control', 'placeholder' => 'Name' ,'autocomplete'=>'off','id' => 'name']) !!}
                                    <span class="text-danger">{{ $errors->first('name') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="batchId">@lang('label.BATCH'):</label>
                                <div class="col-md-8">
                                    {!! Form::select('batch_id', $batchList, Request::get('batch_id'), [
                                        'class' => 'form-control js-source-states',
                                        'id' => 'batchId',
                                    ]) !!}
                                </div>
                            </div>
                        </div>
             

                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class=" col-md-offset-5 col-md-4">
                            <button type="submit" class="btn btn-md green filter-submit margin-bottom-20">
                                <i class="fa fa-search"></i> @lang('label.GENERATE')
                            </button>
                        </div>
                    </div>
                </div>
                {!! Form::close() !!}
                <!-- End Filter -->
            </div>

            @if(request('generate'))
                @if($targetArr->isNotEmpty())
                    <!-- START:: User Basic Info -->
                    <div class="portlet-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="sample webkit-scrollbar" style="max-height: 550px;">
                                    <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                        <thead>
                                            <tr>
                                                <th class="vcenter">@lang('label.SL_NO')</th>
                                                <th class="vcenter text-center">@lang('label.PHOTO')</th>
                                                <th class="text-center vcenter">@lang('label.CHEST_NO')</th>
                                                <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                                <th class="vcenter">@lang('label.NAME')</th>
                                                <th class="text-center vcenter">@lang('label.ARMS_SERVICES')</th>
                                                <th class="vcenter">@lang('label.RANK_RECT')/@lang('label.TRADE')</th>
                                                <th class="vcenter text-center">@lang('label.TRAINING_YEAR')</th>
                                                <th class="vcenter text-center" width="10%">@lang('label.BATCH')</th>
                                                <th class="vcenter text-center">@lang('label.VIEW_REPORT')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {{-- @if(!$recruitInfoArr->isEmpty()) --}}
                                            @foreach($targetArr as $recruit)
                                                <tr>
                                                    <td class="vcenter">{{ $loop->iteration }}</td>
                                                    <td class="vcenter text-center">
                                                        <img width="50" height="60" src='{{ asset($recruit->photo ? "public/uploads/recruit/$recruit->photo" : "public/img/unknown.png") }}' alt="{{ $recruit->full_name }}"/>
                                                    </td>
                                                    <td class="vcenter text-center">{{ $recruit->army_no }}</td>
                                                    <td class="vcenter text-center">{{ $recruit->recruit_no }}</td>
                                                    <td class="vcenter">
                                                        {{ $recruit->full_name .(!empty($recruit->nick_name) ? ' ('. $recruit->nick_name .')' : '') }}
                                                    </td>
                                                    <td class="vcenter text-center">{{ $recruit->arms_service }}</td>
                                                    <td class="vcenter text-center">{{ $recruit->tradeName }}</td>
                                                    <td class="vcenter text-center">{{ $recruit->training_year }}</td>
                                                    <td class="vcenter text-center">{{ $recruit->batch }}</td>
                                                    <td class="vcenter text-center">
                                                        <a class="btn yellow-gold tooltips vcenter" title="@lang('label.VIEW_HEALTH_REPORT')" href="{!! URL::to("recuitHealthProfile/viewReport?recruit_id=$recruit->id") !!}">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @include('layouts.paginator')
                            </div>
                        </div>
                    </div>
                    <!-- END:: User Basic Info -->
                @else
                    <div class="alert alert-info" role="alert">
                        <i class="fa fa-bell-o" aria-hidden="true"></i>
                        @lang('label.NO_RECRUIT_FOUND')
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@stop
