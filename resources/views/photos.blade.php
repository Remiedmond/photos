@extends("template")
@section("content")
<DOCTYPE html>
     <html>
          <body>
          <h1> Toutes les photos </h1>
</br> 
<div> 
   
     <a href="/photos?ordre=titre">Trier par titre</a> 
     <a href="/photos?ordre=note">Trier par note</a> 
    </div>

@foreach($photos as $photo)
<h1 class="#">{{ $photo->titre}}</h1>
<p class="#">note : {{ $photo->note}} / 5</p>
<img src="{{ $photo->url}}">
</br>

@endforeach
<p> Voici un formulaire pour ajouter des photos </p>
<!-- /resources/views/post/create.blade.php -->
 
<h1>Create Post</h1>
@include("error")

 
<!-- Create Post Form -->
<form action="photos/ajoutphotos" method="POST" enctype="multipart/form-data">
    @csrf
    <label for="titre">Titre :</label>
    <input type="text" id="titre" value="{{old('titre')}}" name="titre" required>
    
    <label for="image">Image :</label>
    <input type="file" id="image" name="image" required>
    
    <label for="note">Note :</label>
    <input type="number" id="note" value="note" name="note" required>
    
    <label for="titre">Tags :</label>
    <input type="text" id="tags" name="tags" placehorder="tag1,tag2...">

    <select name="album_id">
    <option></option>
    @foreach($albums as $album)
        <option value ="{{$album->id}}">{{$album->titre}}</option>
    @endforeach
    </select>
    </br>
    
    </br>
    <input type="submit" value="Valider">



<!--
    <label for="titre">Titre :</label>
    <input type="text" id="titre" name="titre" required>
    
    <label for="image">Image :</label>
    <input type="file" id="image" name="image" accept="image/*" required>
    
    <label for="annee">Date de Sortie :</label>
    <input type="number" id="annee" name="annee" required>
    
    <label for="nbSpectateur">Nombre de Spectateurs :</label>
    <input type="number" id="nbSpectateur" name="nbSpectateur" required>
    
    <button type="submit">Ajouter</button> -->
</form>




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