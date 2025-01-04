@extends("template")
@section("content")

<h1>Les photos</h1>
@if(request()->input("ordre")=="tags")
@endif


@if($photos == null)
<div class='homer'>
    <p>Il n'y a pas encore de photos </br> pour en ajouter </br> cliquez <a href="/mesphotos">ici</a></p>
    <img class="maxwdi" src="../../img/vide.gif" alt="Photo">
</div>
@else
<div class="carousel-container">
    <div class="carousel">
        @foreach($photos as $photo)
        <div class="carousel-item">
            <img id="photo" src="{{ $photo->url }}" alt="{{ $photo->titre }}" style="max-width:500px; min-width:500px; height:auto; cursor:pointer;">
            <h2 id="titrePhoto">{{ $photo->titre }}</h2>
            <p>Note : {{ $photo->note }} / 5</p>
            <p id="hashtag">
                @if(isset($tags[$photo->id]))
                @foreach($tags[$photo->id] as $tag)
                    <a href="{{ route('detailTag', $tag->id) }}"> #{{ $tag->nom }}</a>
                @endforeach
                @endif
            </p>
        </div>
        @endforeach
    </div>
    <button class="prev" onclick="moveSlide(-1)">&#10094;</button>
    <button class="next" onclick="moveSlide(1)">&#10095;</button>
</div>
@endif



<a href="{{ url()->previous() }}" class="retour">← Retour</a>


<script>
document.addEventListener("DOMContentLoaded", () => {
    const photos = document.querySelectorAll("#photo");

    photos.forEach(photo => {
        photo.addEventListener("click", () => {
            const toutlecran = document.createElement("div");
            toutlecran.style.position = "fixed";
            toutlecran.style.top = "0";
            toutlecran.style.left = "0";
            toutlecran.style.width = "100vw";
            toutlecran.style.height = "100vh";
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

let index = 0;

function moveSlide(direction) {
    const slides = document.querySelectorAll(".carousel-item");
    index += direction;
    
    if (index < 0) {
        index = slides.length - 1;
    } else if (index >= slides.length) {
        index = 0;
    }
    
    document.querySelector(".carousel").style.transform = `translateX(-${index * 100}%)`;
}
</script>

<style>
.maxwdi {
    max-width: 600px;
    height: auto;
    
}

.carousel-container {
    position: relative;
    max-width: 100%;
    overflow: hidden;
    margin-top: 1rem;
}

.carousel {
    display: flex;
    transition: transform 0.5s ease;
}

.carousel-item {
    min-width: 100%;
    max-width: 100%;
    position: relative;
}

.carousel-item img {
    width: 100%;
    height: auto;
}

#titrePhoto {
    font-size: 24px;
    font-weight: bold;
    text-align: center;
}

#hashtag {
    text-align: center;
    font-size: 16px;
    color: #555;
}

button {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background-color: rgba(0, 0, 0, 0.5);
    color: white;
    border: none;
    font-size: 30px;
    cursor: pointer;
    padding: 10px;
    border-radius: 50%;
    z-index: 1;
}

.prev {
    left: 10px;
}

.next {
    right: 10px;
}

button:hover {
    background-color: rgba(0, 0, 0, 0.8);
}
</style>

@endsection
