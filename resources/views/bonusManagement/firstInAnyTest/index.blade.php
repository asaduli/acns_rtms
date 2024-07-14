@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.FIRST_IN_ANY_TEST')
                </div>
                <div class="actions">
                    <a class="btn btn-default btn-sm create-new"
                        href="{{ URL::to('firstInAnyTest/create' . Helper::queryPageStr($qpArr)) }}"> @lang('label.CREATE_NEW')
                        <i class="fa fa-plus create-new"></i>
                    </a>
                </div>
            </div>
            <div class="portlet-body">

                <div class="row">
                    <div class="col-md-12">
                        <!-- Begin Filter-->
                        {!! Form::open(['group' => 'form', 'url' => 'firstInAnyTest/filter', 'class' => 'form-horizontal']) !!}
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="filSearch">@lang('label.SEARCH')</label>
                                    <div class="col-md-8">
                                        {!! Form::text('fil_search', Request::get('fil_search'), [
                                            'class' => 'form-control tooltips',
                                            'id' => 'filSearch',
                                            'title' => __('label.TEST_NAME'),
                                            'placeholder' => __('label.TEST_NAME'),
                                            'list' => 'bestInAnyTestCode',
                                            'autocomplete' => 'off',
                                        ]) !!}
                                        <datalist id="bestInAnyTestCode">
                                            @if (!$nameArr->isEmpty())
                                                @foreach ($nameArr as $item)
                                                    <option value="{{ $item->test_name }}" />
                                                @endforeach
                                            @endif
                                        </datalist>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="form">
                                    <button type="submit"
                                        class="btn btn-md green-seagreen btn-outline filter-submit margin-bottom-20">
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
                    <table class="table table-bordered table-hover" id="dataTable">
                        <thead>
                            <tr>
                                <th class="text-center vcenter">@lang('label.SL_NO')</th>
                                <th class="text-center vcenter">@lang('label.TERM')</th>
                                <th class="text-center vcenter">@lang('label.TEST_NAME')</th>
                                <th class="text-center vcenter">@lang('label.DATE')</th>
                                <th class="text-center vcenter">@lang('label.CHEST_NO')</th>
                                <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                <th class="text-center vcenter">@lang('label.RECRUIT_NAME')</th>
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
                                @foreach ($targetArr as $target)
                                    <tr>
                                        <td class="text-center vcenter">{{ ++$sl }}</td>
                                        <td class="text-center vcenter">{{ $target->term_name }}</td>
                                        <td class="text-center vcenter">{{ $target->test_name }}</td>
                                        <td class="text-center vcenter">
                                            {{ !empty($target->date) ? Helper::formatDate($target->date) : 'N/A' }}</td>
                                        <td class="text-center vcenter">{{ $target->army_no }}</td>
                                        <td class="text-center vcenter">{{ $target->recruit_no }}</td>
                                        <td class="text-center vcenter">{{ $target->recruit_name }}</td>

                                        <td class="td-actions vcenter text-center">
                                            <div class="width-inherit">
                                                {{ Form::open(['url' => 'firstInAnyTest/' . $target->id . Helper::queryPageStr($qpArr)]) }}
                                                {{ Form::hidden('_method', 'DELETE') }}

                                                <a class="btn btn-xs btn-primary tooltips " title="Edit"
                                                    href="{{ URL::to('firstInAnyTest/' . $target->id . '/edit' . Helper::queryPageStr($qpArr)) }}">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <button class="btn btn-xs btn-danger delete tooltips" title="Delete"
                                                    type="submit" data-placement="top" data-rel="tooltip"
                                                    data-original-title="Delete">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                                {{ Form::close() }}
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="8" class="vcenter">@lang('label.DATA_NOT_FOUND')</td>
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
