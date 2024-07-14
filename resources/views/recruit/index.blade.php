@extends('layouts.default.master')

@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-user"></i>@lang('label.RECRUIT_LIST')
                </div>
                @cannot('rmo')
                <div class="actions">
                    <a class="btn btn-default btn-sm create-new"
                        href="{{ URL::to('recruit/create' . Helper::queryPageStr($qpArr)) }}">
                        @lang('label.CREATE_NEW_RECRUIT')
                        <i class="fa fa-plus create-new"></i>
                    </a>
                </div>
                    
                @endcannot
           
            </div>
            <div class="portlet-body">
                <div id="filterOpt">
                    <!-- Begin Filter-->
                    {!! Form::open(['group' => 'form', 'url' => 'recruit/filter', 'class' => 'form-horizontal']) !!}

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="batchId">@lang('label.BATCH'):</label>
                                <div class="col-md-8">
                                    {!! Form::select('fil_batch_id', $batchList, Request::get('fil_batch_id'), [
                                        'class' => 'form-control js-source-states',
                                        'id' => 'batchId',
                                    ]) !!}
                                </div>
                            </div>
                        </div>
                        {{-- <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="armsSvcId">@lang('label.ARMS_SERVICES'):</label>
                                <div class="col-md-8">
                                    {!! Form::select('fil_arms_svc_id', $armsServiceList, Request::get('fil_arms_svc_id'), [
                                        'class' => 'form-control js-source-states',
                                        'id' => 'armsSvcId',
                                    ]) !!}
                                </div>
                            </div>
                        </div> --}}
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="companyId">@lang('label.COMPANY'):</label>
                                <div class="col-md-8">
                                    {!! Form::select('company_id', $companyList, Request::get('company_id'), [
                                        'class' => 'form-control js-source-states',
                                        'id' => 'companyId',
                                    ]) !!}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="filSearch">@lang('label.NAME'):</label>
                                <div class="col-md-8">
                                    {!! Form::text('fil_search', Request::get('fil_search'), [
                                        'class' => 'form-control
                                                                                                        tooltips',
                                        'id' => 'filSearch',
                                        'title' => 'Name',
                                        'placeholder' => 'Name',
                                        'list' => 'recruitName',
                                        'autocomplete' => 'off',
                                    ]) !!}
                                    <datalist id="recruitName">
                                        @if (!$nameArr->isEmpty())
                                            @foreach ($nameArr as $item)
                                                <option value="{{ $item->full_name }}" />
                                            @endforeach
                                        @endif
                                    </datalist>
                                </div>
                            </div>
                        </div>


                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="chestNo">@lang('label.CHEST_NO'): <span
                                        class="font-blue-steel tooltips" data-placement="bottom" title="@lang('label.CHEST_NO_FORMAT_SUPPORT')">
                                        <i class="fa fa-info-circle "></i></span></label>
                                <div class="col-md-8">
                                    {!! Form::text('chest_no[]', Request::get('chest_no'), [
                                        'class' => 'form-control',
                                        'placeholder' => 'Enter Chest No',
                                        'autocomplete' => 'off',
                                        'id' => 'chestNo',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('chest_no') }}</span>

                                    {{-- <span class="font-blue-steel">@lang('label.CHEST_NO_FORMAT_SUPPORT')</span> --}}

                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="recruitNo">@lang('label.TEMP_NO'): <span
                                        class="font-blue-steel tooltips" data-placement="bottom"
                                        title="@lang('label.FORMAT_SUPPORT')"><i class="fa fa-info-circle"></i></span></label>
                                <div class="col-md-8">
                                    {!! Form::text('recruit_no[]', Request::get('recruit_no'), [
                                        'class' => 'form-control',
                                        'placeholder' => 'Enter Temporary No',
                                        'autocomplete' => 'off',
                                        'id' => 'recruitNo',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('recruit_no') }}</span>
                                    {{-- <span class="font-blue-steel">@lang('label.FORMAT_SUPPORT')</span> --}}


                                </div>
                            </div>
                        </div>


                        <div class="text-center col-md-4 ">
                            <div class="form">
                                <button type="submit" class="btn btn-md green filter-submit margin-bottom-20 filter-btn">
                                    <i class="fa fa-search"></i> @lang('label.FILTER')
                                </button>
                            </div>
                        </div>


                    </div>

                    <div class="row">


                    </div>
                    {!! Form::close() !!}
                    <!-- End Filter -->
                </div>


                <div class=" text-center ">
                    <b class="totalNoofRec label label-success">@lang('label.TOTAL_NO_OF_RECT'): {{ count($targetArr) }}</b>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="dataTable">
                        <thead>
                            <tr>
                                <th class="text-center vcenter">@lang('label.SL_NO')</th>
                                <th class="text-center vcenter">@lang('label.PHOTO')</th>
                                <th class="text-center vcenter">@lang('label.CHEST_NO')</th>
                                <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                <th class="text-center vcenter">@lang('label.FULL_NAME')</th>
                                <th class="text-center vcenter">@lang('label.BATCH')</th>
                                <th class="text-center vcenter">@lang('label.COMPANY')</th>
                                {{-- <th class="text-center vcenter">@lang('label.ARMS_AND_SERVICES')</th> --}}
                                {{-- <th class="text-center vcenter">@lang('label.CENTER')</th>
                            <th class="text-center vcenter">@lang('label.TRANSFERRED_UNIT')</th> --}}
                                <th class="td-actions text-center vcenter">@lang('label.ACTION')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (!$targetArr->isEmpty())
                                <?php
                                $page = Input::get('page');
                                $page = empty($page) ? 1 : $page;
                                //                        $sl = ($page - 1) * Session::get('paginatorCount');
                                $sl = 0;
                                ?>
                                @foreach ($targetArr as $target)
                                    <tr>
                                        <td class="vcenter">{{ ++$sl }}</td>
                                        <td class="text-center vcenter">
                                            <?php if (!empty($target->photo)) { ?>
                                            <img width="50" height="auto"
                                                src="{{ URL::to('/') }}/public/uploads/recruit/{{ $target->photo }}"
                                                alt="{{ $target->full_name }}" />
                                            <?php } else { ?>
                                            <img width="50" height="auto"
                                                src="{{ URL::to('/') }}/public/img/unknown.png"
                                                alt="{{ $target->full_name }}" />
                                            <?php } ?>
                                        </td>

                                        {{-- showing as chest no --}}
                                        <td class="vcenter text-center ">{!! $target->army_no !!}</td>
                                        <td class="vcenter text-center ">{!! $target->recruit_no !!}</td>
                                        <td class="vcenter">{!! $target->full_name !!}</td>
                                        <td class="text-center vcenter">{!! $target->batch_name !!}</td>
                                        <td class="text-center vcenter">
                                            {{ !empty($target->company) ? $target->company : __('label.NOT_ASSIGNED_YET') }}
                                        </td>
                                        {{-- <td class="vcenter text-center">{{ $target->arms_service_code  }}</td> --}}
                                        {{-- <td class="text-center vcenter">{!! $target->center_name !!}</td>
                            <td class="vcenter">{!! $target->transferred_unit !!}</td> --}}
                                        <td class="text-center vcenter">
                                            <div>
                                                @cannot('rmo')
                                                {!! Form::open(['url' => 'recruit/' . $target->id . '/' . Helper::queryPageStr($qpArr)]) !!}
                                                {!! Form::hidden('_method', 'DELETE') !!}

                                                <a class="btn btn-xs btn-primary tooltips vcenter" title="Edit"
                                                    href="{!! URL::to('recruit/' . $target->id . '/edit' . Helper::queryPageStr($qpArr)) !!}">
                                                    <i class="fa fa-edit"></i>
                                                </a>

                                                <button class="btn btn-xs btn-danger delete tooltips vcenter" title="Delete"
                                                    type="submit" data-placement="top" data-rel="tooltip"
                                                    data-original-title="Delete">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                                    
                                                @endcannot

                                                @php
                                                    if(Auth::user()->group_id == 14){
                                                        $title = __('label.VIEW_HEALTH_PROFILE');
                                                        $icon ='fa fa-heartbeat';
                                                    }
                                                    else{
                                                        $title = 'Details';
                                                        $icon ='fa fa-eye';
                                                    }
                                                @endphp
                                   
                                                <a class="btn btn-xs btn-info tooltips vcenter " title="{{$title  }}"
                                                    href="{!! URL::to('recruitDetails/' . $target->id . Helper::queryPageStr($qpArr)) !!}">
                                                    <i class="{{$icon  }}"></i>
                                                </a>

                                                {!! Form::close() !!}
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="12" class="vcenter">@lang('label.NO_RECRUIT_FOUND')</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <?php // @include('layouts.paginator')
                ?>

            </div>
        </div>
    </div>
    <script type="text/javascript">
        $(function() {
            $('#dataTable').dataTable({
                "paging": true,
                "info": false,
                //            "oLanguage": {
                //                "sSearch": "Search Word ",
                //            }
            });
            //filter show hide work just pause


            //        $('.filter-btn').on('click', function () {
            //            $('.filter-info').show('slow');
            //            $('#filterOpt').hide('slow');
            //            $('#filterShow').show('slow');
            //            return false;
            //        })
            //        $('#viewIcon').on('click', function () {
            //            $('.filter-info').hide('slow');
            //            $('#filterOpt').show('slow');
            //            $('#filterShow').hide('slow');
            //            return false;
            //
            //        })

        });
    </script>

@stop
