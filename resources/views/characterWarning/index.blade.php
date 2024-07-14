@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.CHARACTER_WARNING_PENALTY')
            </div>
            <div class="actions">
                <a class="btn btn-default btn-sm create-new" href="{{ URL::to('characterWarning/create'.Helper::queryPageStr($qpArr)) }}"> @lang('label.CREATE_NEW_CHARACTER_WARNING_PENALTY')
                    <i class="fa fa-plus create-new"></i>
                </a>
            </div>
        </div>
        <div class="portlet-body">

            <div class="row">
                <div class="col-md-12">
                    <!-- Begin Filter-->
                    {!! Form::open(array('group' => 'form', 'url' => 'characterWarning/filter','class' => 'form-horizontal')) !!}
                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="filSearch">@lang('label.SEARCH')</label>
                                <div class="col-md-8">
                                    {!! Form::text('fil_search',  Request::get('fil_search'), ['class' => 'form-control tooltips', 'id' => 'filSearch', 'title' => __('label.RECRUIT_NAME'), 'placeholder' =>  __('label.RECRUIT_NAME'), 'list' => 'characterWarningCode', 'autocomplete' => 'off']) !!}
                                    <datalist id="characterWarningCode">
                                        @if (!$nameArr->isEmpty())
                                        @foreach($nameArr as $item)
                                        <option value="{{$item->full_name}}" />
                                        @endforeach
                                        @endif
                                    </datalist>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="form">
                                <button type="submit" class="btn btn-md green-seagreen btn-outline filter-submit margin-bottom-20">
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
            </div>



            <div class="table-responsive">
                <table class="table table-bordered table-hover" id='dataTable'>
                    <thead>
                        <tr>
                            <th class="text-center vcenter">@lang('label.SL_NO')</th>
                            <th class="text-center vcenter">@lang('label.TERM')</th>
                            <th class="text-center vcenter">@lang('label.CHEST_NO')</th>
                            <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                            <th class="text-center vcenter">@lang('label.RECRUIT_NAME')</th>
                            <th class="text-center vcenter">@lang('label.OCCURRENCE')</th>
                            <th class="text-center vcenter">@lang('label.DATE_OF_OCCURRENCE')</th>
                            <th class="text-center vcenter">@lang('label.REMARKS')</th>
                            <th class="text-center vcenter">@lang('label.WEIGHT')</th>
                            <th class="text-center vcenter">@lang('label.ORDER')</th>
                            <th class="td-actions text-center vcenter">@lang('label.ACTION')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!$targetArr->isEmpty())
                        <?php
                        $page = Request::get('page');
                        $page = empty($page) ? 1 : $page;
                        $sl = ($page - 1) * Session::get('paginatorCount');
                        ?>
                        @foreach($targetArr as $target)
                        <tr>
                            <td class="text-center vcenter">{{ ++$sl }}</td>
                            <td class="text-center vcenter">{{ $target->term_name }}</td>
                            <td class="text-center vcenter">{{ $target->army_no }}</td>
                            <td class="text-center vcenter">{{ $target->recruit_no }}</td>
                            <td class="text-center vcenter">{{ $target->recruit_name }}</td>
                            <td class="text-center vcenter">{{ $target->occurrence }}</td>
                            <td class="text-center vcenter">{{ !empty($target->date_of_occurrence) ? Helper::formatDate($target->date_of_occurrence) : '0000.00.0' }}</td>
                            <td class="text-center vcenter">{{ $target->remarks }}</td>
                            <td class="text-center vcenter">{{ Helper::numberformat($target->weight) }}</td>

                            {{-- <td class="text-center vcenter">

                                {{ $target->marks_from }}<span> @lang('label.TO') {{ $target->marks_to }}</td> --}}
                            <td class="text-center vcenter">{{ $target->order }}</td>

                            <td class="td-actions vcenter text-center">
                                <div class="width-inherit">
                                    {{ Form::open(array('url' => 'characterWarning/' . $target->id.Helper::queryPageStr($qpArr))) }}
                                    {{ Form::hidden('_method', 'DELETE') }}

                                    <a class="btn btn-xs btn-primary tooltips " title="Edit" href="{{ URL::to('characterWarning/' . $target->id . '/edit'.Helper::queryPageStr($qpArr)) }}">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <button class="btn btn-xs btn-danger delete tooltips" title="Delete" type="submit" data-placement="top" data-rel="tooltip" data-original-title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    {{ Form::close() }}
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="11" class="vcenter">@lang('label.DATA_NOT_FOUND')</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            {{-- @include('layouts.paginator') --}}
        </div>
    </div>
</div>
<script type="text/javascript">
    $(function() {
        $('#dataTable').dataTable({
            "paging": true,
            "info": false,

        });

    });
</script>
@stop
