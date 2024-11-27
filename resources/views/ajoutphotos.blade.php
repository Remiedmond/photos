

<p> Voici un formulaire pour ajouter des films </p>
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
    
    <select name="album_id">
    <option></option>
    @foreach($albums as $album)
        <option value ="{{$album->id}}">{{$p->titre}}</option>
    @endforeach
    </select>
    </br>
    <select name='idGenre'>
    <option></option>
    @foreach($genres as $g)
        <option value ="{{$g->id}}">{{$g->type}}</option>
    @endforeach
    </select>
    <select name="acteurs[]" multiple>
    <option></option>
    @foreach($personnes as $p)
        <option value ="{{$p->id}}">{{$p->prenom}} {{$p->nom}}</option>
    @endforeach
    </select>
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


@endsection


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