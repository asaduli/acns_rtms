@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-users"></i>@lang('label.VIEW_PHOTO_ALBUM')
            </div>
            <div class="actions">
                <a class="btn btn-default btn-sm create-new" href="{{ URL::to('photoAlbum/create'.Helper::queryPageStr($qpArr)) }}"> @lang('label.CREATE_PHOTO_ALBUM')
                    <i class="fa fa-plus create-new"></i>
                </a>
            </div>
        </div>
        <div class="portlet-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr class="text-center info">
                            <th class="vcenter">@lang('label.SL_NO')</th>
                            <th class=" text-center vcenter">@lang('label.TITLE')</th>
                            <th class="text-center vcenter">@lang('label.DESCRIPTION')</th>
                            <th class="text-center vcenter">@lang('label.COVER_PHOTO')</th>
                            <th class="vcenter">@lang('label.ACTION')</th>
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
                            <td class="vcenter">{{ ++$sl }}</td>
                            <td class="text-center vcenter">{{ $target->title }}</td>
                            <td class="text-center vcenter">{{ $target->description }}</td>
                            <td class="text-center vcenter">
                                <img src="{{URL::to('/')}}/public/uploads/photoAlbum/{{ $target->cover_photo }}" width="100px" height="100px" alt=""/>
                            </td>
                            <td class="text-center vcenter">
                                <div>
                                    {{ Form::open(array('url' => 'photoAlbum/' . $target->id.'/'.Helper::queryPageStr($qpArr), 'class' => 'delete-form-inline')) }}
                                    {{ Form::hidden('_method', 'DELETE') }}
                                    <a class="btn btn-icon-only btn-primary tooltips vcenter" title="Edit" href="{{ URL::to('photoAlbum/' . $target->id . '/edit'.Helper::queryPageStr($qpArr)) }}">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    
                                    <button class="btn btn-icon-only btn-danger delete tooltips vcenter" title="Delete" type="submit" data-placement="top" data-rel="tooltip" data-original-title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    {{ Form::close() }}
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="6" class="vcenter">@lang('label.NO_DATA_FOUND')</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            @include('layouts.paginator')
        </div>	
    </div>
</div>
@stop