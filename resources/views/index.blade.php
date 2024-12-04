@extends("template")
@section("content")
<DOCTYPE html>
     <html>
          <body>

            <div class="pageaccueil">

              
            <h1 id="titreAlbum">Nos albums de photos</h1>
<div class = "trie" >
    
    <a href="?ordre=creation" id = "link" >Trier par date de création</a> | 
    <a href="?ordre=titre" id = "link" >Trier par titre</a>
</div>

                
    
<div class ="albums" >
    @foreach($albums as $album)
        <a href="/albums/{{ $album->id }}" id="saison">
            {{ $album->titre }}
        </a><br>
<<<<<<< HEAD
    @endforeach
</div>

    <p id = "texte" > Voici un formulaire pour ajouter des albums </p>
=======
        @auth
        <form action="/albums/supprimer/{{ $album->id }}" method="POST">
            @csrf
    <input type="hidden" name="delete_id" value="">
    <button type="submit" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet album ?')">
        Supprimer
    </button>
</form>
@endauth
</br>
@endforeach



@auth
    <p> Voici un formulaire pour ajouter des albums </p>
>>>>>>> ea77ac93d41463f0f33407b0a24e62a8cabc2c27


@include("error")

 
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

<style>
 label {
            display: block;
            margin-top: 1rem;
            font-weight: bold;
            color: #555;
            text-align: left;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"] {
            width: 100%;
            padding: 0.5rem;
            margin-top: 0.3rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 1rem;
        }

        input[type="file"] {
            padding: 0.3rem;
            background-color: #f9f9f9;
        }

        button[type="submit"] {
            width: 100%;
            padding: 0.7rem;
            margin-top: 1.5rem;
            background-color: #4CAF50;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button[type="submit"]:hover {
            background-color: #45a049;
        }

        
    </style>
</body>
</html>
   
@endsection

