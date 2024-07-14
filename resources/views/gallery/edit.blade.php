@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-file-image-o"></i>{{__('label.EDIT_GALLERY')}} </div>
            <div class="tools">
            </div>
        </div>

        <div class="portlet-body form">
            <!-- BEGIN FORM-->
            {{ Form::model($gallery, array('route' => array('gallery.update', $gallery->id), 'method' => 'PATCH', 'files'=> true, 'class' => 'form-horizontal', 'id' => 'galleryid')) }}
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
                            <label class="col-md-4 control-label">@lang('label.PHOTO') : </label>
                            <div class="col-md-8">
                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                    <div class="fileinput-new thumbnail" style="width: 100%; height: 150px;">
                                        @if(!empty($gallery->photo))
                                        <img src="{{URL::to('/')}}/public/uploads/gallery/originalImage/{{$gallery->photo}}"  style="width: 200px; height: 150px;" id="prevImage" alt="{{ $gallery->photo}}"/>
                                        @else
                                        <img src="{{URL::to('/')}}/public/img/no-image.png" alt=""/>
                                        @endif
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
                        <button type="submit" class="btn btn-circle green">Submit</button>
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
    $(document).on("submit", '#galleryid', function (event) {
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

