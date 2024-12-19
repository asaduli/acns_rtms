@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-cubes"></i>@lang('label.PARADE_STATE_PARAMETERS')
            </div>
            <div class="actions">
                <a class="btn btn-default btn-sm create-new" href="{{ URL::to('paradeState/create'.Helper::queryPageStr($qpArr)) }}"> @lang('label.CREATE_NEW_PARAMETER')
                    <i class="fa fa-plus create-new"></i>
                </a>
            </div>
        </div>
        <div class="portlet-body">
            <div class="row">
                <!-- Begin Filter-->
                {!! Form::open(array('group' => 'form', 'url' => 'paradeState/filter','class' => 'form-horizontal')) !!}
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="filSearch">@lang('label.SEARCH')</label>
                            <div class="col-md-8">
                                {!! Form::text('fil_search',  Request::get('fil_search'), ['class' => 'form-control tooltips', 'id' => 'filSearch', 'title' => 'Name', 'placeholder' => 'Name', 'list' => 'paradeList', 'autocomplete' => 'off']) !!}
                                <datalist id="paradeList">
                                    @foreach($nameArr as $name)
                                        <option value="{{$name}}">
                                    @endforeach
                                </datalist>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form">
                            <button type="submit" class="btn btn-md green btn-outline filter-submit margin-bottom-20">
                                <i class="fa fa-search"></i> @lang('label.FILTER')
                            </button>
                        </div>
                    </div>
                </div>
                {!! Form::close() !!}
                <!-- End Filter -->
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th class="vcenter">@lang('label.SL_NO')</th>
                            <th class="text-center vcenter vcenter">@lang('label.NAME')</th>
                            <th class="text-center vcenter vcenter">@lang('label.CODE')</th>
                            <th class="text-center vcenter vcenter">@lang('label.TYPE')</th>
                            <th class="text-center vcenter">@lang('label.ORDER')</th>
                            <th class="text-center vcenter">@lang('label.STATUS')</th>
                            <th class="td-actions text-center vcenter">@lang('label.ACTION')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $page = Input::get('page');
                            $page = empty($page) ? 1 : $page;
                            $sl = ($page - 1) * Session::get('paginatorCount');
                        @endphp
                        @forelse($targetArr as $target)
                            <tr>
                                <td class="vcenter">{{ ++$sl }}</td>
                                <td class="vcenter">{{ $target->name }}</td>
                                <td class="vcenter">{{ $target->code }}</td>
                                <td class="vcenter text-center">
                                    @if ($target->type == '1')
                                        <span class="label label-sm label-primary">@lang('label.PRESENT')</span>
                                    @else
                                        <span class="label label-sm label-default">@lang('label.ABSENT')</span>
                                    @endif
                                </td>
                                <td class="text-center vcenter">{{ $target->order }}</td>
                                <td class="text-center vcenter">
                                    @if($target->status)
                                        <span class="label label-sm label-success">@lang('label.ACTIVE')</span>
                                    @else
                                        <span class="label label-sm label-warning">@lang('label.INACTIVE')</span>
                                    @endif
                                </td>
                                <td  class="text-center vcenter">
                                    <div>
                                        {{ Form::open(array('url' => "paradeState/$target->id/" . Helper::queryPageStr($qpArr))) }}
                                        @method('DELETE')
                                        <a class="btn btn-icon-only btn-primary tooltips" title="Edit" href="{{ URL::to("paradeState/$target->id/edit" . Helper::queryPageStr($qpArr)) }}">
                                            <i class="fa fa-edit"></i>
                                        </a>

                                        {{-- functional but commented as keys are used in elsewhere --}}
                                        {{-- <button class="btn btn-icon-only btn-danger delete tooltips" title="Delete" type="submit" data-placement="top" data-rel="tooltip" data-original-title="Delete">
                                            <i class="fa fa-trash"></i>
                                        </button> --}}

                                        {{ Form::close() }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">@lang('label.NO_PARAMETER_FOUND')</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @include('layouts.paginator')
        </div>
    </div>
</div>
@stop
