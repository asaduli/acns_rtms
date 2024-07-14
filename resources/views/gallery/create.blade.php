@extends('layouts.default.master')
@section('data_count')
<!-- BEGIN CONTENT BODY -->
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-file-image-o"></i>@lang('label.CREATE_GALLERY') </div>
            <div class="tools">
            </div>
        </div>
        <div class="portlet-body form">
            <!-- BEGIN FORM-->
            {{ Form::open(array('role' => 'form', 'url' => 'gallery', 'files'=> true, 'class' => 'form-horizontal', 'id'=>'galleryCreate')) }}
            <div class="form-body">
                <div class="row">
                    <div class="col-md-7">
                        <div class="form-group">
                            <label class="col-md-4 text-right control-label">{{__('label.PHOTO_ALBUM')}} :<span class="required"> *</span></label>
                            <div class="col-md-6">
                                {{Form::select('photo_album_id', $photoAlbumList, Request::get('photo_album_id'), array('class' => 'form-control js-source-states', 'id' => 'photoAlbum'))}}
                                <span class="help-block text-danger"> {{ $errors->first('photo_album_id') }}</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">@lang('label.NAME') :</label>
                            <div class="col-md-6">
                                {{ Form::text('name', Request::get('name'), array('id'=> 'name', 'class' => 'form-control')) }}
                                <span class="help-block text-danger"> {{ $errors->first('name') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-4 control-label">@lang('label.PHOTO') : <span class="required"> *</span></label>
                            <div class="col-md-8">
                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                    <div class="fileinput-new thumbnail" style="width: 100%; height: 150px;">
                                        <img src="{{URL::to('/')}}/public/img/no-image.png" alt=""/>
                                    </div>
                                    <div class="fileinput-preview fileinput-exists thumbnail" style="max-width: 200px; max-height: 150px;"> </div>
                                    <div>
                                        <span class="btn default btn-file">
                                            <span class="fileinput-new">@lang('label.BROWSE_IMAGE')</span>
                                            <span class="fileinput-exists"> Change </span>
                                            {{Form::file('photo', array('id' => 'fileImage','accept'=>'image/*'))}}
                                        </span>
                                        <a href="javascript:;" class="btn red fileinput-exists" data-dismiss="fileinput"> @lang('label.REMOVE') </a>
                                    </div>
                                      <span class="help-block text-danger"> {{ $errors->first('photo') }}</span>
                                </div>
                                <div class="clearfix margin-top-10">
                                    <span class="label label-danger">@lang('label.NOTE')</span> @lang('label.GALLERY_IMAGE__DESCRIPTION_FOR_UPLOAD')
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="order">@lang('label.ORDER') :<span class="text-danger"> *</span></label>
                            <div class="col-md-6">
                                {!! Form::select('order', $orderList, null, ['class' => 'form-control js-source-states', 'id' => 'order']) !!}
                                <span class="text-danger">{{ $errors->first('order') }}</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">@lang('label.STATUS') :</label>
                            <div class="col-md-6">
                                {{Form::select('status', array('1' => 'Active', '0' => 'Inactive'), Request::get('status'), array('class' => 'form-control js-source-states-hidden-search', 'id' => 'courseStatus'))}}
                                <span class="help-block text-danger">{{ $errors->first('status') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-offset-3 col-md-9">
                        <button type="submit" class="btn btn-circle green testt">Submit</button>
                        <a href="{{URL::to('gallery')}}">
                            <button type="button" class="btn btn-circle grey-salsa btn-outline">Cancel</button>
                        </a>
                    </div>
                </div>
            </div>
            {{ Form::close() }}
            <!-- END FORM-->
        </div>
    </div>
</div>

<script type="text/javascript">
    $(function () {
        $(document).on("submit", '#galleryCreate', function (event) {
            //This function use for sweetalert confirm message
            event.preventDefault();
            var form = this;
            swal({
                title: 'Are you sure you want to Submit?',
//            text: '<strong></strong>',
                type: 'warning',
                html: true,
                allowOutsideClick: true,
                showConfirmButton: true,
                showCancelButton: true,
                confirmButtonClass: 'btn-info',
                cancelButtonClass: 'btn-danger',
                confirmButtonText: 'Yes, I agree',
                cancelButtonText: 'No, I do not agree',
            },
                    function (isConfirm) {
                        if (isConfirm) {
                            toastr.info("Loading...", "Please Wait.", {"closeButton": true});
                            form.submit();
                        } else {
                            //swal(sa_popupTitleCancel, sa_popupMessageCancel, "error");

                        }
                    });
        });
    });
</script>
@stop

