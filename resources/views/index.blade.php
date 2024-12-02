@extends("template")
@section("content")
<DOCTYPE html>
     <html>
          <body>

            <div class="pageaccueil">

              
            <h1 id="titreAlbum">Nos albums de photos</h1>
<div>
    <a href="?ordre=creation">Trier par date de création</a> | 
    <a href="?ordre=titre">Trier par titre</a>
</div>

                
    @php
        $titres = ['Été','Hiver'];
    @endphp

    @foreach($albums as $index => $album)
        <a href="/albums/{{ $album->id }}" id="saison">
            {{ $titres[$index] ?? $album->titre }}
        </a><br>
    @endforeach

    <p> Voici un formulaire pour ajouter des albums </p>


@include("error")

 
<!-- Create Post Form -->
<form action="photos/ajoutalbum " method="POST" enctype="multipart/form-data">
    @csrf
    <label for="titre">Titre :</label>
    <input type="text" id="titre" value="{{old('titre')}}" name="titre" required>
    
    <label for="date">Date :</label>
    <input type="date" id="creation" name="creation" required>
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

