@extends("template")
@section("content")
<DOCTYPE html>
     <html>
          <body>

          <p id = "texte" > Voici un formulaire pour ajouter des photos </p>
<!-- /resources/views/post/create.blade.php -->
 

@include("error")

 @auth
<!-- Create Post Form -->
<form action="photos/ajoutphotos" method="POST" enctype="multipart/form-data">
    @csrf
    <label for="titre">Titre :</label>
    <input type="text" id="case" value="{{old('titre')}}" name="titre" required>
    
    <label for="image">Image :</label>
    <input type="file" id="case" name="image" required>
    
    <label for="note">Note :</label>
    <input type="number" id="case" value="note" name="note" required>
    
    <label for="titre">Tags :</label>
    <input type="text" id="case" name="tags" placehorder="tag1,tag2...">

    <select name="album_id" id="choixAlbum">
    <option></option>
    @foreach($albums as $album)
        <option value ="{{$album->id}}" id = "optionAlbum" >{{$album->titre}}</option>
    @endforeach
    </select>
    </br>
    
    </br>
    <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir ajouter cette photo ?')">Ajouter</button>
</form>
@endauth


          <h1 id = "toutPhoto" > Toutes les photos </h1>
</br> 
<div> 
   
     <a href="/photos?ordre=titre" id = "bouton" >Trier par titre</a> 
     <a href="/photos?ordre=note" id = "bouton" >Trier par note</a> 
    </div>

<div class="coteacote">
    @foreach($photos as $photo)
    <div>
        <h1>{{ $photo->titre }}</h1>
        <p>Note : {{ $photo->note }} / 5</p>
        <img class="maxwdi" src="{{ $photo->url }}">
        @auth
        <form action="photos" method="GET">
                        <input type="hidden" name="delete_id" value="{{ $photo->id }}">
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette photo ?')">Supprimer</button>
                    </form>
        @endauth
    </div>
    
    @endforeach
    
</div>

<style>
.maxwdi {
    max-width: 600px;
    min-width: 600px;
    height: auto;
    object-fit:cover;
}

.coteacote {
  display: grid;
  grid-template-columns: 1fr 1fr; /* Deux colonnes égales */
  margin-bottom: 20px;
  gap:20px;
  width: 100%;
  margin-top: 40px;
}

.coteacote div {
  padding: 10px;
  border: 1px solid #ccc;
    
}

h1, p {
  margin: 0 0 10px;
}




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
            background-color: #efe035;
            color: #fff;
            border: none;
            border-radius: 25px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
            font-weight: bold;
        }

        button[type="submit"]:hover {
            background-color: #121213;
        }

        
    </style>
</body>
</html>
   
@endsection