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
        <br> 

        @foreach($details as $detail)
            <h2>{{ $detail->titre }}</h2>
            <p>Note : {{ $detail->note }} / 5</p>
            <img 
                src="{{ $detail->url }}" 
                alt="{{ $detail->titre }}" 
                style="max-width:300px; height:auto; cursor:pointer;" 
                onclick="openModal('{{ $detail->url }}')">
            <br>
    @foreach($tags as $tag)
        #{{ $tag->nom }}
    @endforeach
        @endforeach

        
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

   