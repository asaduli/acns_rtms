@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-file-pdf-o"></i>@lang('label.DOCUMENT_LIST')
            </div>
            @if(Auth::user()->group_id == 3 )
            <div class="actions">
                <a class="btn btn-default btn-sm create-new" href="{{ URL::to('document/create'.Helper::queryPageStr($qpArr)) }}"> @lang('label.CREATE_NEW_DOCUMENT')
                    <i class="fa fa-plus create-new"></i>
                </a>
            </div>
            @endif
        </div>
        <div class="portlet-body">
            <div id="filterOpt">
                <!-- Begin Filter-->
                {!! Form::open(array('group' => 'form', 'url' => 'document/filter','class' => 'form-horizontal')) !!}

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="docuCatId">@lang('label.CATEGORY') :</label>
                            <div class="col-md-8">
                                {!! Form::select('docu_cat_id', $documentCatList, Request::get('docu_cat_id'), ['class' => 'form-control js-source-states', 'id' => 'docuCatId', 'autocomplete' => 'off']) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="filSearch">@lang('label.SEARCH')</label>
                            <div class="col-md-8">
                                {!! Form::text('fil_search',  Request::get('fil_search'), ['class' => 'form-control tooltips', 'id' => 'filSearch', 'title' => 'Name', 'placeholder' => 'Name', 'autocomplete' => 'off']) !!}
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
                            <th class="vcenter">@lang('label.TITLE')</th>
                            <th class="vcenter">@lang('label.DOCUMENT_CATEGORY_NAME')</th>
                            @if(Auth::user()->group_id == 5 )
                            <th class="text-center vcenter">@lang('label.STATUS')</th>
                            @endif

                            <th class="td-actions text-center vcenter">@lang('label.ACTION')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!$targetArr->isEmpty())
                        <?php
                        $page = Input::get('page');
                        $page = empty($page) ? 1 : $page;
                        $sl = ($page - 1) * Session::get('paginatorCount');
                        ?>
                        @foreach($targetArr as $target)
                        <tr>
                            <td class="vcenter">{!! ++$sl !!}</td>
                            <td class="vcenter">{!! $target->title !!}</td>
                            <td class="vcenter">{!! $target->document_category_name !!}</td>
                            @if(Auth::user()->group_id == 5 )
                            <td class="text-center vcenter">
                                @if($target->status == '1')
                                <span class="label label-sm label-success">@lang('label.ACTIVE')</span>
                                @else
                                <span class="label label-sm label-warning">@lang('label.INACTIVE')</span>
                                @endif
                            </td>
                            @endif
                            <td class="text-center vcenter">
                                <div>
                                    {{ Form::open(array('url' => 'document/' . $target->id.Helper::queryPageStr($qpArr))) }}
                                    {{ Form::hidden('_method', 'DELETE') }}

                                    @if(!empty($target->attachement))
                                    <?php $ext = pathinfo($target->attachement, PATHINFO_EXTENSION);?>
                                    @if($ext == 'pdf')
                                    <a href="{{URL::to('public/uploads/document/'.$target->attachement)}}" class="btn btn-icon-only yellow tooltips" title="@lang('label.VIEW_ATTACHEMENT')" target="_blank">
                                         <i class = "fa fa-eye"></i>
                                    </a>
                                    @endif
                                    <a href ="{{URL::to('document/download',$target->id)}}"  title="@lang('label.DOWNLOAD_ATTACHEMENT')" class="btn btn-icon-only btn-success tooltips">
                                        <i class = "fa fa-download"></i>
                                    </a>

                                    @endif
                                    @if(Auth::user()->group_id == 3 )
                                    <a class="btn btn-icon-only btn-primary tooltips " title="Edit" href="{{ URL::to('document/' . $target->id . '/edit'.Helper::queryPageStr($qpArr)) }}">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <button class="btn btn-icon-only btn-danger delete tooltips" title="Delete" type="submit" data-placement="top" data-rel="tooltip" data-original-title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    @endif
                                    {{ Form::close() }}
                                </div>
                            </td>

                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="8" class="vcenter">@lang('label.NO_DOCUMENT_FOUND')</td>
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
