@extends("template")
@section("content")

@include("error")



<h1 id="toutPhoto">Toutes mes photos</h1>
<div class="coteacote">
    @foreach($mesphotos as $photo)
        @auth
            @if ($photo->user_id == Auth::id())
                <div>
                    <h1>{{ $photo->titre }}</h1>
                    <p>Note : {{ $photo->note }} / 5</p>
                    <img class="maxwdi" src="{{ $photo->url }}" alt="Photo">
                    <form action="{{ url('/photos/supprimer/' . $photo->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette photo ?')">
                            Supprimer
                        </button>
                    </form>
                </div>
            @endif
        @endauth
    @endforeach
</div>


@auth
<h1 id="toutPhoto">Voici un formulaire pour ajouter des photos</h1>
<form action="photos/ajoutphotos" method="POST" enctype="multipart/form-data" onsubmit="cleanTags()">
    @csrf
    <label for="titre">Titre :</label>
    <input type="text" id="case" value="{{ old('titre') }}" name="titre" required>
    
    <label for="image">Image :</label>
    <input type="file" id="case" name="image" required>
    
    <label for="note">Note :</label>
    <input type="number" id="case" value="{{ old('note') }}" name="note" required min="0" max="5" step="1">

    <label for="tags">Tags :</label>
    <input type="text" id="case" name="tags" placeholder="tag1,tag2...">
    
    <label for="album_id">Choisissez un album :</label>
    <select name="album_id" id="choixAlbum">
        <option value="">-- Sélectionner un album --</option>
        @foreach($albums as $album)
            <option value="{{ $album->id }}">{{ $album->titre }}</option>
        @endforeach
    </select>
    
    <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir ajouter cette photo ?')">Ajouter</button>
</form>
@endauth
<style>
.maxwdi {
    max-width: 600px;
    height: auto;
}

.coteacote {
    display: grid;
    grid-template-columns: 1fr 1fr; /* Deux colonnes égales */
    margin-top: 40px;
    gap: 20px;
    width: 100%;
}

.coteacote div {
    padding: 10px;
    border: 1px solid #ccc;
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

@endsection
