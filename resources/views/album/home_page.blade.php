@extends('layouts.default.master')
@section('data_count')
<!-- BEGIN CONTENT BODY -->
<div class="col-md-12">
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-file-image-o"></i>@lang('label.VIEW_ALBUMS') </div>
            <div class="tools">
            </div>
        </div>
        <div class="portlet-body form">
            <!-- BEGIN FORM-->
            <div class="form-body">
                <div class="row">
                    <div class="myg_album_container myg_clearfix">
                        @if(!empty($targetArr))
                        @foreach($targetArr as $albumId => $item)
                        <div class="myg_album_image_wrap col-sm-3" data-myg-album-id="{{$albumId}}">
                            <a href="{{ URL::to('gallery/'.$albumId) }}" class="anima-lightbox">
                                <div class="myg_album_image" data-event="myg_open_album_gallery" data-myg-album-id="150">
                                    <?php $i = 1; ?>
									@if(!empty($item['gallery']))
                                    @foreach($item['gallery'] as $key => $image)
                                    <img src="{{URL::to('/')}}/public/uploads/gallery/thumb/{{$image['photo']}}" alt="{{$image['name']}}" class="myg_album_photo{{$i++}}">
                                    @endforeach
                                    @else
                                    @if(!empty($item['cover_photo']))
                                    <img src="{{URL::to('/')}}/public/uploads/photoAlbum/{{$item['cover_photo']}}" alt="{{$item['album']}}" class="myg_album_photo{{$i++}}">
                                    @else
                                    <img src="{{URL::to('/')}}/public/img/no_image.png" alt="" class="myg_album_photo{{$i++}}"/>
                                    @endif
                                    @endif
                                    <?php $i = 1; ?>
                                </div>
                            </a>
                            <!--<div class="myg_album_image_count">{{$item['total_image']}} images</div>-->
                           
                            <p class="mt-content-title uppercase margin-top-10 album-title"><b>{{$item['album']}}</b></p>
                        </div>
                        
                        @endforeach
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

            <!-- END FORM-->
        </div>
    </div>
</div>
@stop