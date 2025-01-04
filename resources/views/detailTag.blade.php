@extends("template")
            
@section("content")
    <h1>Détails du Tag : {{ $detailTag->nom }}</h1>


<h2>Photos Associées</h2>
<div class="album-container">
    @if (!empty($photos))
        @foreach ($photos as $photo)
            <div class="photo-card">
                <img id="photo" src="{{ $photo->url }}" alt="Photo {{ $photo->titre }}">
                <p><strong>Titre :</strong> {{ $photo->titre }}</p>
                <p><strong>Note :</strong> {{ $photo->note }} / 5</p>
            </div>
        @endforeach
    @else
        <p>Aucune photo associée à ce tag.</p>
    @endif
</div>


<h2>Autres Tags </h2>
<ul>
    @foreach ($tags as $tag)
        <li>
            <a href="{{ route('detailTag', $tag->id) }}">{{ $tag->nom }}</a>
        </li>
    @endforeach
</ul>


@endsection

<style>
        .album-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            width: 100%;
            justify-content: center;
        }
        .photo-card {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 10px;
            text-align: center;
            background-color: #f2eba3cd;
        }
        .photo-card img {
            min-width: 400px;
            max-width: 450px;
                height: 300px;
            border-radius: 8px;
        }


        
    ul {
        list-style-type: none; 
        padding: 0; 
        margin: 0; 
        display :flex;
        flex-direction: row;
        gap :5px;
    }

  
    ul li {
        margin: 10px 0;
    }

    /* Style des liens */
    ul li a {
        display: inline-block; 
        text-decoration: none; 
        color: #efe035;
        font-weight: bold; 
        padding: 10px 15px; 
        border: 2px solid #efe035; 
        border-radius: 5px;
        transition: all 0.3s ease; 
    }

   
    ul li a:hover {
        background-color: #efe035; 
        color: white; 
        border-color: #efe035;
    }

    @media (max-width: 768px) {
        .photo-card img {
            min-width: 250px;
            max-width: 300px;
                height: 300px;
            border-radius: 8px;
            object-fit:cover;
        }

    ul {
        flex-direction: column; 
        
    }

    ul li a {
        padding: 12px 20px;
        font-size: 1rem;
    }
}
    </style>

<script>
    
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