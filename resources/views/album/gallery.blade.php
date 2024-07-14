@extends('layouts.default.master')
@section('data_count')
<!-- BEGIN CONTENT BODY -->
<div class="col-md-12">
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-file-image-o"></i><?php echo ((!$albumInfo->isEmpty) ? $albumInfo->title : __('label.VIEW_GALLERY')) ?></div>
            <div class="tools">
            </div>
        </div>
        <div class="portlet-body form">
            <!-- BEGIN FORM-->
            <div class="form-body">
                <div class="row">
                    <div class="col-md-12">
                        <!--<div class="row">
                            <div class="col-md-12">
                                <header class="page-head">
                                    <h2 class="fw-light dark-color mb-1 section-title"><?php //echo ((!$albumInfo->isEmpty) ? $albumInfo->title : __('label.VIEW_GALLERY'))  ?></h2>
                                    <hr class="small">
                                </header>
                            </div>
                        </div>-->
                        <div class="col-md-12">
                            <div class="bacco-gallery">
                                @if(!$getGphoto->isEmpty())
                                <ul id="lightgallery" class="list-unstyled row">
                                    @foreach($getGphoto as $item)
                                    @if($item->photo)
                                    <li class="col-xs-12 col-sm-4 col-md-3" data-responsive="{{URL::to('/')}}/public/uploads/gallery/originalImage/{{$item->photo}} 375, {{URL::to('/')}}/public/uploads/gallery/originalImage/{{$item->photo}} 480" data-src="{{URL::to('/')}}/public/uploads/gallery/originalImage/{{$item->photo}}" data-sub-html="<h4>{{$item->name}}</h4>">                       
                                        <img class="img-responsive tooltips" src="{{URL::to('/')}}/public/uploads/gallery/thumb/{{$item->thumb}}" id="galleryimg" title="{{$item->name}}">
                                    </li>
                                    @else
                                    @if(!empty($albumInfo->cover_photo))
                                    <li class="col-xs-12 col-sm-4 col-md-3" data-responsive="{{URL::to('/')}}/public/uploads/photoAlbum/{{$albumInfo->cover_photo}} 375, {{URL::to('/')}}/public/uploads/photoAlbum/{{$albumInfo->cover_photo}} 480" data-src="{{URL::to('/')}}/public/uploads/photoAlbum/{{$albumInfo->cover_photo}}" data-sub-html="<h4>{{$albumInfo->title}}</h4>">    
                                        <img class="img-responsive tooltips" src="{{URL::to('/')}}/public/uploads/photoAlbum/{{$albumInfo->cover_photo}}" alt="{{$albumInfo->title}}" id="galleryimg" title="{{$albumInfo->title}}">
                                    </li>
                                    @else
                                    <img src="{{URL::to('/')}}/public/img/no_image.png" alt=""/>
                                    @endif
                                    @endif
                                    @endforeach
                                </ul>
                                @else
                                <div class="col-md-12">
                                    <div class="alert alert-danger alert-dismissable">
                                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
                                        <p><i class="fa fa-bell-o fa-fw"></i>{{__('label.NO_PHOTO_AT_GALLERY')}}</p>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- END FORM-->
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function () {
        $('#lightgallery').lightGallery();
    });
</script>
@stop