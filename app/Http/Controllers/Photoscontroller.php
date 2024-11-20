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
       $albums  = DB::select('SELECT * FROM albums WHERE id=?', [$id]);
       if(count($albums) == 0) 
                    return view("404"); 
       $albums = $albums[0];
       $phots = DB::select("SELECT * FROM photos WHERE  album_id=?", [$id]);
       $tags = [];
       foreach($phots as $p){ 
            $tags[$p->id] = DB::select("SELECT * FROM tags JOIN possede_tag ON possede_tag.tag_id = tags.id JOIN photos ON photos.id = possede_tag.photo_id  WHERE photos.id = ?", [$p->id]);
       }
            return view("detailalbum", compact("albums","phots", "tags"));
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
