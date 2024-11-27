@extends("template")
@section("content")
<DOCTYPE html>
     <html>
          <body>

            <div class="pageaccueil">

                <img src='/img/picture.jpg' id='picture'>

                <h1 id="titreAlbum"> Nos albums des photos</h1>
                <a href="?ordre=creation">Trier par date de création</a>
                
                <a href="?ordre=titre">Trier par titre</a> 
                </br>

    @php
        $titres = ['Été','Hiver'];
    @endphp

    @foreach($albums as $index => $album)
        <a href="/albums/{{ $album->id }}" id="saison">
            {{ $titres[$index] ?? $album->titre }}
        </a><br>
    @endforeach

    </div>

</body>
</html>
   
@endsection


