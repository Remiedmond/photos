@extends("template")
@section("content")

            <div class="pageaccueil">

  
            
@auth
    <h1> Voici un formulaire pour ajouter des albums </h1>

@include("error")

<div class="albums" >

<!-- Create Post Form -->
<form action="photos/ajoutalbum " method="POST" enctype="multipart/form-data">
    @csrf
    <label for="titre">Titre :</label>
    <input type="text" id="case" value="{{old('titre')}}" name="titre" required>
    
    <label for="date">Date :</label>
    <input type="date" id="case" name="creation" required>
    <input type="submit" value="Valider" id = "bouton" >
</form>


@endauth
</div>

            <h1 id="titreAlbum">Nos albums de photos</h1>
<div class = "trie" >
    
    <a href="?ordre=creation" id = "link" >Trier par date de création</a> | 
    <a href="?ordre=titre" id = "link" >Trier par titre</a>
</div>

                
    

<div class="albums-container">
    @foreach($albums as $album)
    <a href="/albums/{{ $album->id }}"><div class="albumsclique">
    <div class="album-content">
            <p href="/albums/{{ $album->id }}" class="album-titre">
                {{ $album->titre }}
            </p>
            @auth
            @if ($album->user_id == Auth::id())
            <form action="/albums/supprimer/{{ $album->id }}" method="POST" class="delete-form">
                @csrf
                <button type="submit" class="delete-button" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet album ?')">
                    Supprimer
                </button>
            </form>
            @endif
            @endauth
            
        </div>
        
    </div>
    </a>
    @endforeach
</div>






@endsection

