@extends("template")
@section("content")

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Détails de l'album</title>
        <style>
            
            .modal {
                display: none; 
                position: fixed;
                z-index: 1000;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                overflow: auto;
                background-color: rgba(0, 0, 0, 0.8); 
            }

            .modal-content {
                display: block;
                margin: 5% auto;
                max-width: 80%;
            }

            .modal-content img {
                width: 100%;
                height: auto;
            }

            .close {
                position: absolute;
                top: 10px;
                right: 25px;
                color: white;
                font-size: 30px;
                font-weight: bold;
                cursor: pointer;
            }
        </style>
    </head>
    <body>
        <h1>Les photos</h1>
        @if(request()->input("ordre")=="tags")
        @endif
        <a href="?ordre=titre" id = "link" >Tri par titre</a>
        <a href="?ordre=creation" id = "link" >Tri par creation</a>

        </br> 

       @if($phots==null)
    <p>Il n'y a aucune photos dans cet album.</p>
@else
    @foreach($phots as $photo)
        <h2 id = "titrePhoto" >{{ $photo->titre }}</h2>
        <p>Note : {{ $photo->note }} / 5</p>
        <img 
            src="{{ $photo->url }}" 
            alt="{{ $photo->titre }}" 
            style="max-width:300px; height:auto; cursor:pointer;" 
            onclick="openModal('{{ $photo->url }}')">
        <br>

        <p id = "hashtag" >@if(isset($tags[$photo->id]))
            @foreach($tags[$photo->id] as $tag)
                #{{ $tag->nom }}
            @endforeach
        @endif
        </p>
    @endforeach
@endif


        
        <div id="imageModal" class="modal">
            <span class="close" onclick="closeModal()">&times;</span>
            <div class="modal-content">
                <img id="modalImage" src="" alt="Image agrandie">
            </div>
        </div>

        <script>
           

            function openModal(imageUrl) {
                const modal = document.getElementById("imageModal");
                const modalImg = document.getElementById("modalImage");
                modal.style.display = "block"; 
                modalImg.src = imageUrl; 
            }

            
            function closeModal() {
                const modal = document.getElementById("imageModal");
                modal.style.display = "none"; 
            }

            
            window.onclick = function(e) {
                const modal = document.getElementById("imageModal");
                if (e.target === modal) {
                    closeModal();
                }
            }
        </script>
    </body>
</html>
@endsection

   