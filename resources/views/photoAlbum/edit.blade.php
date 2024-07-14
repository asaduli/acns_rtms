@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-file-image-o"></i>{{__('label.EDIT_PHOTO_ALBUM')}} </div>
            <div class="tools">
            </div>
        </div>

        <div class="portlet-body form">
            <!-- BEGIN FORM-->
            {{ Form::model($photoAlbum, array('route' => array('photoAlbum.update', $photoAlbum->id), 'method' => 'PATCH', 'files'=> true, 'class' => 'form-horizontal', 'id' => 'photoAlbumEdit')) }}
            <div class="form-body">
                <div class="row">
                    <div class="col-md-6">

                        <div class="form-group">
                            <label class="col-md-4 control-label">@lang('label.TITLE') :<span class="required"> *</span></label>
                            <div class="col-md-8">
                                {{ Form::text('title', Request::get('title'), array('id'=> 'title', 'class' => 'form-control')) }}
                                <span class="help-block text-danger"> {{ $errors->first('title') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-4 control-label">@lang('label.DESCRIPTION') :</label>
                            <div class="col-md-8">
                                {{ Form::textarea('description', Request::get('description'), array('id'=> 'description', 'rows' => 5, 'cols' => 40,'class' => 'form-control')) }}
                                <span class="help-block text-danger"> {{ $errors->first('description') }}</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">@lang('label.COVER_PHOTO') :</label>
                            <div class="col-md-8">
                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                    <div class="fileinput-new thumbnail" style="width: 100%; height: 150px;">
                                         @if(!empty($photoAlbum->cover_photo))
                                        <img src="{{URL::to('/')}}/public/uploads/photoAlbum/{{$photoAlbum->cover_photo}}"  style="width: 200px; height: 150px;" id="prevImage" alt="{{ $photoAlbum->cover_photo}}"/>
                                        @else
                                        <img src="{{URL::to('/')}}/public/img/no-image.png" alt=""/>
                                        @endif
                                    </div>
                                    <div class="fileinput-preview fileinput-exists thumbnail" style="max-width: 200px; max-height: 150px;"> </div>
                                    <div>
                                        <span class="btn default btn-file">
                                            <span class="fileinput-new">@lang('label.BROWSE_IMAGE')</span>
                                            <span class="fileinput-exists"> Change </span>
                                            {{Form::file('cover_photo', array('id' => 'fileImage','accept'=>'image/*'))}}
                                        </span>
                                        <a href="javascript:;" class="btn red fileinput-exists" data-dismiss="fileinput"> @lang('label.REMOVE') </a>
                                    </div>
                                    <span class="help-block text-danger"> {{ $errors->first('cover_photo') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">@lang('label.STATUS')  : </label>
                            <div class="col-md-8">
                                {{Form::select('status', array('1' => __('label.ACTIVE'), '0' => __('label.INACTIVE')), Request::get('status'), array('class' => 'form-control'))}}
                                <span class="help-block text-danger">{{ $errors->first('status') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-offset-3 col-md-9">
                        <button type="submit" class="btn btn-circle green">Submit</button>
                        <a href="{{URL::to('photoAlbum')}}">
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

    $(document).on("submit", '#photoAlbumEdit', function (event) {
        //This function use for sweetalert confirm message
        event.preventDefault();
        var form = this;
        swal({
            title: 'Are you sure you want to Submit?',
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
</script>

@stop

