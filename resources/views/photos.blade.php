@extends("template")
@section("content")
<DOCTYPE html>
     <html>
          <body>
          <h1> Toutes les photos </h1>
</br> 

@foreach($photos as $photo)
<h1 class="#">{{ $photo->titre}}</h1>
<p class="#">note : {{ $photo->note}} / 5</p>
<img src="{{ $photo->url}}">
</br>

@endforeach

</body>
</html>
   
@endsection