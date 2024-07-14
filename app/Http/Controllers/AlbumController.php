<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\PhotoAlbum;
use Auth;

class AlbumController extends Controller {

    public function albumList() {
        $photoAlbum = PhotoAlbum::where('status', '=', '1')
                        ->where('center_id',1)
                        ->orderBy('id', 'ASC')->get();



        $targetArr = array();
        if (!$photoAlbum->isEmpty()) {
            foreach ($photoAlbum as $album) {
                //Find the total galleries image count in album wise
                $galleryCount = Gallery::where('photo_album_id', $album->id)->where('center_id', 1)->count();

                $getGphoto = Gallery::where('status', '1')->where('photo_album_id', $album->id)
                                ->where('center_id', 1)
                                ->limit(3)
                                ->select('id', 'name', 'photo', 'thumb')
                                ->orderBy('id', 'asc')->get()->toArray();
                //if (!empty($getGphoto)) {
                $targetArr[$album->id]['album'] = $album->title;
                $targetArr[$album->id]['cover_photo'] = $album->cover_photo;
                $targetArr[$album->id]['total_image'] = $galleryCount;
                $targetArr[$album->id]['gallery'] = $getGphoto;
                //}
            }
        }

        return view('album.home_page')->with(compact('targetArr'));
    }

    public function galleriesList($albumId = null) {
        $getGphoto = Gallery::where('status', '1')->where('photo_album_id', $albumId)
                        ->where('center_id', Auth::user()->center_id)
                        ->select('id', 'name', 'photo', 'thumb')
                        ->orderBy('order', 'asc')->get();

        $albumInfo = PhotoAlbum::find($albumId);
        return view('album.gallery')->with(compact('albumInfo', 'getGphoto'));
    }

}
