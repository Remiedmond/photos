@extends("template")
@section("content")
<DOCTYPE html>
     <html>
          <body>
          <h1> Toutes les photos </h1>
</br> 
<a href="?ordre=note">Trier par note</a>
<a href="?ordre=titre">Trier par titre</a>

@foreach($photos as $photo)
<h1 class="#">{{ $photo->titre}}</h1>
<p class="#">note : {{ $photo->note}} / 5</p>
<img src="{{ $photo->url}}">
</br>

@endforeach

</body>
</html>
   
@endsection