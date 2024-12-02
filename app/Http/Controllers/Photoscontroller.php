<?php

namespace App\Http\Controllers;


use Carbon\Carbon;
use App\Models\Album;
use App\Models\Photo;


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
        $albums = DB::SELECT("SELECT * FROM albums");
        return view("photos", compact("photos","albums"));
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



    public function  photosnotecroissante(Request $request) {
        $ordre = $request->input('ordre');
        
        if ($ordre == null) {
            $photosnotecroissante = Album::orderBy('creation', 'asc')->orderBy('titre', 'asc')->get();
        } else {
            if (in_array($ordre, ['creation', 'titre', 'note'])) {
                $photosnotecroissante = Album::orderBy($ordre, 'asc')->get();
            } else {
                $photosnotecroissante = Album::orderBy('creation', 'asc')->orderBy('titre', 'asc')->get();
            }
        }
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
        $photo->save();  
       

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
   

    $album->save();

    return redirect('/');
}
    

}
