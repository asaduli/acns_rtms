@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-cubes"></i>@lang('label.SLIDER_LIST')
            </div>
            <div class="actions">
                <a class="btn btn-default btn-sm create-new" href="{{ URL::to('slider/create'.Helper::queryPageStr($qpArr)) }}"> @lang('label.CREATE_NEW_PHOTO')
                    <i class="fa fa-plus create-new"></i>
                </a>
            </div>
        </div>
        <div class="portlet-body">
            <div class="row">
                <!-- Begin Filter-->
                {!! Form::open(array('group' => 'form', 'url' => 'slider/filter','class' => 'form-horizontal')) !!}
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="filSearch">@lang('label.SEARCH')</label>
                            <div class="col-md-8">
                                {!! Form::text('fil_search',  Request::get('fil_search'), ['class' => 'form-control tooltips', 'id' => 'filSearch', 'title' => 'Caption', 'placeholder' => 'Caption','autocomplete' => 'off']) !!} 
                                <datalist id="term">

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
                <div class="col-md-12">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th class="vcenter">@lang('label.SL_NO')</th>
                                <th class="vcenter">@lang('label.TITLE')</th>
                                <th class="text-center vcenter">@lang('label.BANNER_IMAGE')</th>
                                <th class="text-center vcenter">@lang('label.ORDER')</th>
                                <th class="text-center vcenter">@lang('label.STATUS')</th>
                                <th class="td-actions text-center vcenter">@lang('label.ACTION')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (!$targetArr->isEmpty())
                            <?php
                            $page = Input::get('page');
                            $page = empty($page) ? 1 : $page;
                            $sl = ($page - 1) * 10;
                            ?>
                            @foreach($targetArr as $slider)

                            <tr class="contain-center">
                                <td>{{ ++$sl }}</td>
                                <td>{{ $slider->caption }}</td>
                                <td class="text-center">
                                    @if(isset($slider->banner_image))
                                    <img width="100" height="auto" src="{{URL::to('/')}}/public/uploads/slider/{{$slider->banner_image}}"}}">
                                    @endif
                                </td>
                                <td class="text-center">{{ $slider->order }}</td>
                                <td class="text-center vcenter">
                                    @if($slider->status == '1')
                                    <span class="label label-sm label-success">@lang('label.ACTIVE')</span>
                                    @else
                                    <span class="label label-sm label-warning">@lang('label.INACTIVE')</span>
                                    @endif
                                </td>
                                <td  class="text-center vcenter">
                                    <div>
                                        {{ Form::open(array('url' => 'slider/' . $slider->id.'/'.Helper::queryPageStr($qpArr))) }}
                                        {{ Form::hidden('_method', 'DELETE') }}
                                        <a class="btn btn-icon-only btn-primary tooltips" title="Edit" href="{{ URL::to('slider/' . $slider->id . '/edit'.Helper::queryPageStr($qpArr)) }}">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <button class="btn btn-icon-only btn-danger delete tooltips" title="Delete" type="submit" data-placement="top" data-rel="tooltip" data-original-title="Delete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                        {{ Form::close() }}
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td colspan="8">@lang('label.NO_PHOTO_FOUND')</td>
                            </tr>
                            @endif 
                        </tbody>
                    </table>
                </div>
            </div>
            @include('layouts.paginator')
        </div>
    </div>
</div>
<!-- END CONTENT BODY -->
@stop
