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


    
    function detailAlbum($id) {
        $albums = DB::select('SELECT * FROM albums WHERE id = ?', [$id]);
        if (empty($albums)) {
            return view('404');
        }
        $album = $albums[0];
        $photos = DB::select('SELECT * FROM photos WHERE album_id = ?', [$id]);
        $tags = [];
        foreach ($photos as $photo) {
            $tags[$photo->id] = DB::select('SELECT tags.* FROM tags JOIN possede_tag ON possede_tag.tag_id = tags.id  WHERE possede_tag.photo_id = ?', [$photo->id]);
        }
    
        return view('detailalbum', compact('album', 'photos', 'tags'));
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
    

function tags() {
    $tags=(Tag::all());  // Je récupère l ensemble des tags
    return view("tags", ["tags" => $tags]);  // Je les donne à la vue
}

    public function detailTag($id) {
        $detailTag = DB::select("SELECT * FROM tags WHERE id = ?", [$id]);
        if (empty($detailTag)) {
            return view("404");
        }
        $detailTag = $detailTag[0];

        $photos = DB::select("SELECT photos.* FROM photos JOIN possede_tag ON possede_tag.photo_id = photos.id WHERE possede_tag.tag_id = ?", [$id]);

        $tags=(Tag::all());

        return view('detailTag', compact('detailTag', 'tags', 'photos'));
    }

    function recherche(Request $request){
        $albums = DB::SELECT("SELECT * FROM albums");
        if($request->input('ordre') == null) {
            $recherche= Photo::all();
        } else {
            $recherche = Photo::all()->sortBy($request->input('ordre'));
        }
        return view("recherche", compact("recherche","albums",));
    }



}
