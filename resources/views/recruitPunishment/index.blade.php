@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-cubes"></i>@lang('label.RECRUIT_PUNISHMENT')
            </div>
            <div class="actions">
                <a class="btn btn-default btn-sm create-new" href="{{ URL::to('recruitPunishment/create'. Helper::queryPageStr($qpArr)) }}"> @lang('label.CREATE_PUNISHMENT_RECORD_FOR_A_RECRUIT')
                    <i class="fa fa-plus create-new"></i>
                </a>
            </div>
        </div>
        <div class="portlet-body">
            <div class="row">
                <!-- Begin Filter-->
                {!! Form::open(array('group' => 'form', 'url' => 'recruitPunishment/filter','class' => 'form-horizontal')) !!}
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="recruitName">@lang('label.RECRUIT_NAME')</label>
                            <div class="col-md-8">
                                {!! Form::text('recruit_name',  Request::get('recruit_name'), ['class' => 'form-control tooltips', 'id' => 'recruitName', 'placeholder' => 'Full Name', 'list' => 'recruitNameList', 'autocomplete' => 'off']) !!}
                                {{-- <datalist id="recruitNameList">
                                    @foreach($targetArr->getCollection()->pluck('full_name') as $name)
                                        <option value="{{$name}}">
                                    @endforeach
                                </datalist> --}}
                                {{-- @dump($targetArr->getCollection()->pluck('full_name')) --}}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="recruitNo">@lang('label.RECRUIT_NO')</label>
                            <div class="col-md-8">
                                {!! Form::text('recruit_no',  Request::get('recruit_no'), ['class' => 'form-control tooltips', 'id' => 'recruitNo', 'placeholder' => 'Recruit No', 'autocomplete' => 'off']) !!}
                                {{-- <datalist id="punishmentList">
                                    @foreach($targetArr->getCollection()->pluck('full_name') as $name)
                                        <option value="{{$name}}">
                                    @endforeach
                                </datalist> --}}
                                {{-- @dump($targetArr->getCollection()->pluck('full_name')) --}}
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

            {{-- <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th class="vcenter">@lang('label.SL_NO')</th>
                            <th class="text-center vcenter vcenter">@lang('label.NAME')</th>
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
                                        {{ Form::open(array('url' => "punishments/$target->id/" . Helper::queryPageStr($qpArr))) }}
                                        @method('DELETE')
                                        <a class="btn btn-icon-only btn-primary tooltips" title="Edit" href="{{ URL::to("punishments/$target->id/edit" . Helper::queryPageStr($qpArr)) }}">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <button class="btn btn-icon-only btn-danger delete tooltips" title="Delete" type="submit" data-placement="top" data-rel="tooltip" data-original-title="Delete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                        {{ Form::close() }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">@lang('label.NO_PUNISHMENT_FOUND')</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div> --}}

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th class="text-center vcenter">@lang('label.DATE')</th>
                            <th class="text-center vcenter">@lang('label.PUNISHMENT')</th>
                            <th class="text-center vcenter">@lang('label.REMARKS')</th>
                            <th class="text-center vcenter">@lang('label.PHOTO')</th>
                            <th class="text-center vcenter">@lang('label.FULL_NAME')</th>
                            <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                            <th class="text-center vcenter">@lang('label.ACTION')</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- @php
                            $page = Input::get('page');
                            $page = empty($page) ? 1 : $page;
                            $sl = ($page - 1) * Session::get('paginatorCount');
                        @endphp --}}
                        @forelse($targetArr as $target)
                        <tr>
                            @if($target->dateRowSpan)
                                <td class="text-center vcenter" rowspan="{{ $target->dateRowSpan }}">
                                    {{ $target->date }}
                                </td>
                            @endif
                            @if($target->punishmentRowSpan)
                                <td class="text-center vcenter" rowspan="{{ $target->punishmentRowSpan }}">
                                    {{ $target->punishment }}
                                </td>
                            @endif
                            <td @class(['vcenter', 'text-center' => blank($target->remarks)])>
                                {{ $target->remarks ?? '--' }}
                            </td>
                            <td class="text-center vcenter">
                                <img width="50" src='{{ asset($target->photo ? "public/uploads/recruit/$target->photo" : "public/img/unknown.png") }}' alt="{{ $target->full_name }}">
                            </td>
                            <td class="vcenter">{{ $target->full_name }}</td>
                            <td class="text-center vcenter">{{ $target->recruit_no }}</td>
                            <td class="text-center vcenter">
                                <div>
                                    {{ Form::open(array('url' => "recruitPunishment/$target->id/" . Helper::queryPageStr($qpArr))) }}
                                    @method('DELETE')

                                    <a class="btn btn-icon-only btn-primary tooltips" title="Edit" href="{{ URL::to("recruitPunishment/$target->id/edit" . Helper::queryPageStr($qpArr)) }}">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <button class="btn btn-icon-only btn-danger delete tooltips" title="Delete" type="submit" data-placement="top" data-rel="tooltip" data-original-title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </button>

                                    {{ Form::close() }}
                                </div>
                            </td>
                        </tr>
                        @empty
                            <td colspan="12" class="vcenter">@lang('label.NO_RECRUIT_PUNISHMENT_FOUND')</td>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @include('layouts.paginator')
        </div>
    </div>
</div>
@stop
