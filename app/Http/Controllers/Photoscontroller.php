<?php

namespace App\Http\Controllers;


use Carbon\Carbon;
use App\Models\Tag;
use App\Models\Album;
use App\Models\Photo;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use function Laravel\Prompts\select;
use Illuminate\Support\Facades\Auth;

class Photoscontroller extends Controller
{
    public function index(Request $request){
        $albums = Album::all();
        if($request->input('ordre') == null) {
            $albums = Album::all();
        } else {
            $albums = Album::all()->sortBy($request->input('ordre'));
        }
        return view("index", ["albums" => $albums]);    
    
    }

function supprimerAlbum($AlbumId) {
    $album = Album::findOrFail($AlbumId);
    if($album->user_id != Auth::id())
        abort(404);    
    Album::destroy($AlbumId); // Suppression de l'album avec l'ID donné
        return redirect()->back()->with('success', 'Album supprimé avec succès.');
}  

    function photos(Request $request){
        $albums = DB::SELECT("SELECT * FROM albums");
        if($request->input('ordre') == null) {
            $photos= Photo::all();
        } else {
            $photos = Photo::all()->sortBy($request->input('ordre'));
        }
        return view("photos", compact("photos","albums",));
    }

    function mesphotos(Request $request){
        $albums = DB::SELECT("SELECT * FROM albums");
        if($request->input('ordre') == null) {
            $mesphotos= Photo::all();
        } else {
            $mesphotos = Photo::all()->sortBy($request->input('ordre'));
        }
        return view("mesphotos", compact("mesphotos","albums",));
    }

    function supprimerPhoto($PhotoId) {
        $photo = Photo::findOrFail($PhotoId);
        if($photo->user_id != Auth::id())
            abort(404);    
            Photo::destroy($PhotoId); // Suppression de la photo avec l'ID donné
            return redirect()->back()->with('success', 'La photo a été supprimée avec succès.');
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
    

    function contact(){
        return view('contact');
    
    
    }


    function apropos(){
        return redirect('/contact');
    
    }

    
    public function ajoutphotos(Request $request){
        $request->validate([
            'titre' =>"required|min:3",
            'image' =>"file|mimes:jpg,jpeg,bmp,png,webp",
            'note' =>"required|numeric|min:0,max:5",
            'album_id' =>"required",
                
        ]);
        
        $hashname =$request->file("image")->hashname();
        $request->file("image")->storeAs("public/images",$hashname);
        $photo=new Photo();
        $photo->titre = $request->input('titre');
        $photo->url = "/storage/images/$hashname";
        $photo->note = $request->input('note');
        $photo->album_id = $request->input('album_id');
        $photo->user_id = Auth::id();
        $photo->save(); 
        
        $tags =explode(",",$request->input('tags'));
        foreach($tags as $tag){
            $tag = trim($tag);
            $untag= Tag::where('nom', $tag)->first();
            if($untag == null){
                $untag= new Tag();
                $untag ->nom = $tag;
                $untag->save();
            }
            $photo->tags()->attach($untag->id);
        }
       

        return redirect('/photos');
    }

    public function ajoutalbum(Request $request)
{
    $request->validate([
        'titre' => "required|min:3",
        'creation' => "required",
    ]);

    $album = new Album();
    $album->titre = $request->input('titre');
    $album->creation =  $request->input('creation');
    $album->user_id = Auth::id();
    $album->save();

    return redirect('/');
}
    

}
