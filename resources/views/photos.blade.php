@extends("template")
@section("content")

@include("error")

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

<h1 id="toutPhoto">Toutes les photos</h1>
<div>
    <a href="/photos?ordre=titre" id="bouton">Trier par titre</a>
    <a href="/photos?ordre=note" id="bouton">Trier par note</a>
</div>

<div class="coteacote">
    @foreach($photos as $photo)
    <div>
        <h1>{{ $photo->titre }}</h1>
        <p>Note : {{ $photo->note }} / 5</p>
        <img class="photo-image" id="photo"  src="{{ $photo->url }}" alt="Photo">
        @auth
        <p>
            @if ($photo->user_id == Auth::id())
                La photo provient de l'utilisateur : {{ Auth::user()->name }}
            @else
                La photo provient des créateurs.
            @endif
        </p>
        @endauth

        @auth
            @if ($photo->user_id == Auth::id())
                <form action="{{ url('/photos/supprimer/' . $photo->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette photo ?')">
                        Supprimer
                    </button>
                </form>
            @endif
        @endauth
    </div>
    @endforeach
</div>
    

<style>
.coteacote {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
    margin-top: 40px;
    width: 100%;
}

.coteacote div {
    padding: 10px;
    border: 1px solid #ccc;
    text-align: center;
    border-radius: 5px;
    background-color: #f2eba3cd;  
}

.coteacote h1{
    margin-top:-0.2rem;
    margin-bottom:-0.2rem;
}

.photo-image {
    width: 100%;
    height: 300px; 
    object-fit: cover; 
    border-radius: 4px;
    margin-bottom: 10px;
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


<script>


function cleanTags() {
        let tagsInput = document.getElementById('tags');
        tagsInput.value = tagsInput.value.replace(/#/g, '').trim();
    }


document.addEventListener("DOMContentLoaded", () => {
    const photos = document.querySelectorAll("#photo");

    photos.forEach(photo => {
        photo.addEventListener("click", () => {
            const toutlecran = document.createElement("div");
            toutlecran.style.position = "fixed";
            toutlecran.style.top = "0";
            toutlecran.style.left = "0";
            toutlecran.style.width = "100%";
            toutlecran.style.height = "100%";
            toutlecran.style.backgroundColor = "rgba(0, 0, 0, 0.8)";
            toutlecran.style.display = "flex";
            toutlecran.style.justifyContent = "center";
            toutlecran.style.alignItems = "center";
            toutlecran.style.zIndex = "1000";

            const toutlecranImage = document.createElement("img");
            toutlecranImage.src = photo.src;
            toutlecranImage.style.maxWidth = "90%";
            toutlecranImage.style.maxHeight = "90%";

            toutlecran.appendChild(toutlecranImage);

            toutlecran.addEventListener("click", () => {
                document.body.removeChild(toutlecran);
            });

            document.body.appendChild(toutlecran);
        });
    });
});
</script>
@endsection
