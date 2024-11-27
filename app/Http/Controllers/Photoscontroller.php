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

    public function album(Request $request) {
        if($request->input('ordre') == null) {
            $album = Album::all();
        } else {
            $album = Album::all()->sortBy($request->input('ordre'));
        }
        return view("index", ["album" => $album]);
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

    public function photosnotecroissante(Request $request){
        if($request->input('ordre') == null) {
            $photosnotecroissante = Album::all();
        } else {
            $photosnotecroissante = Album::all()->sortBy($request->input('ordre'));
        }
       // $notecroissante = DB::SELECT("SELECT id, titre, url, note, album_id FROM albums ORDER BY note DESC");
        return view("photos", ["photosnotecroissante" => $photosnotecroissante]);
    }
    
    function photostitrecroissant(){
        $titrecroissant = DB::SELECT("SELECT id, titre, url, note, album_id FROM albums ORDER BY titre ASC");
        return view("photos", ["titrecroissant" => $titrecroissant]);
    }
   

    function contact(){
        return view('contact');
    
    
    }


    function apropos(){
        return redirect('/contact');
    
    }

}
