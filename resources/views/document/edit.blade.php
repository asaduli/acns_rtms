@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-user"></i>@lang('label.EDIT_DOCUMENT')
            </div>
        </div>
        <div class="portlet-body form">
            {!! Form::model($target, ['route' => array('document.update', $target->id), 'method' => 'PATCH', 'files'=> true, 'class' => 'form-horizontal'] ) !!}
            {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
            {{csrf_field()}}
            <div class="form-body">
                <div class="row">
                    <div class="col-md-8">

                        <div class="form-group">
                            <label class="control-label col-md-4" for="groupId">@lang('label.DOCUMENT_CATEGORY') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('docu_cat_id', $documentCatList, null, ['class' => 'form-control js-source-states', 'id' => 'docuCatId', 'autocomplete' => 'off']) !!}
                                <span class="text-danger">{{ $errors->first('docu_cat_id') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="title">@lang('label.TITLE') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::text('title', null, ['id'=> 'title', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                <span class="text-danger">{{ $errors->first('title') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="description">@lang('label.DESCRIPTION') :</label>
                            <div class="col-md-8">
                                {!! Form::textarea('description', null, ['id'=> 'description', 'class' => 'form-control', 'autocomplete' => 'off','size' => '50x5']) !!}
                                <span class="text-danger">{{ $errors->first('description') }}</span>
                            </div>
                        </div>

                        {{-- <div class="form-group">
                            <label class="control-label col-md-4" for="attachement">@lang('label.ATTACHEMENT') :</label>
                            <div class="col-md-8">
                                {!! Form::file('attachement', null, ['id'=> 'attachement', 'class' => 'form-control']) !!}
                                <span class="text-danger">{{ $errors->first('attachement') }}</span>
                                <div class="clearfix margin-top-10">
                                    <span class="label label-danger">@lang('label.NOTE')</span> @lang('label.ATTACHEMENT_NOTE')
                                </div>
                            </div>
                        </div> --}}


                        <div class="form-group">
                            <label class="control-label col-md-4" for="attachFile">@lang('label.ATTACH_FILE') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">



                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                    <div class="input-group">
                                        <div class="form-control uneditable-input input-fixed input-medium"
                                            data-trigger="fileinput" style="width: 100%!important;">
                                            <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                            <span
                                                class="fileinput-filename">{{ !empty($target->attachement) ? $target->attachement : '' }}</span>
                                        </div>
                                        <span class="input-group-addon btn default btn-file">
                                            <span class="fileinput-new"> @lang('label.SELECT_FILE') </span>
                                            <span class="fileinput-exists"> @lang('label.CHANGE') </span>
                                            {!! Form::file('attach_file', null, ['id' => 'attachFile', 'class' => 'form-control']) !!}

                                        </span>
                                        @if (!empty($target->attachement))
                                            <a href="javascript:;" class="input-group-addon btn red"
                                                data-dismiss="fileinput"> @lang('label.REMOVE')</a>
                                        @else
                                            <a href="javascript:;" class="input-group-addon btn red fileinput-exists"
                                                data-dismiss="fileinput"> @lang('label.REMOVE')</a>
                                        @endif


                                    </div>
                                </div>
                                <div class="clearfix margin-top-10">
                                    <span class="label label-danger">@lang('label.NOTE')</span> @lang('label.ATTACHEMENT_NOTE')
                                </div>
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="control-label col-md-4" for="status">@lang('label.STATUS') :</label>
                            <div class="col-md-8">
                                {!! Form::select('status', ['1' => __('label.ACTIVE'), '2' => __('label.INACTIVE')], null, ['class' => 'form-control js-source-states-2', 'id' => 'status']) !!}
                                <span class="text-danger">{{ $errors->first('status') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-offset-4 col-md-8">
                        <button class="btn btn-circle green" type="submit">
                            <i class="fa fa-check"></i> @lang('label.SUBMIT')
                        </button>
                        <a href="{{ URL::to('/document'.Helper::queryPageStr($qpArr)) }}" class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                    </div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>
@stop
