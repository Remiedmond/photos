<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


use function Laravel\Prompts\select;
class Photoscontroller extends Controller
{
    public function index(){
        $albums = DB::SELECT("SELECT * FROM albums");
        return view("index", ["albums" => $albums]);
    
    
    }

    function photos(){
        $photos = DB::SELECT("SELECT * FROM photos");
        return view("photos", ["photos" => $photos]);
    }

    function detailalbum($id) {
       
            $details = DB::select("SELECT albums.*, photos.* FROM albums JOIN photos ON albums.id = photos.album_id WHERE photos.album_id = ?", [$id]);
            $tags = DB::select("SELECT DISTINCT tags.* FROM albums JOIN photos ON albums.id = photos.album_id JOIN possede_tag ON photos.id = possede_tag.photo_id JOIN tags ON possede_tag.tag_id = tags.id WHERE albums.id = ?", [$id]); 
            return view("detailalbum", compact("details", "tags"));
    }

    function tags(){
        $tags = DB::select("SELECT  tags.* FROM photos JOIN possede_tag ON photos.id = possede_tag.photo_id JOIN tags ON possede_tag.tag_id = tags.id WHERE albums.id = ?", [$id]); 
        return view("detailsalbum", ["tags" => $tags]);
    }
    
   

    function contact(){
        return view('contact');
    
    
    }
    function apropos(){
        return redirect('/contact');
    
    
    }

}
