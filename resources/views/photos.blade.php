@extends("template")
@section("content")
<DOCTYPE html>
     <html>
          <body>
          <h1> Liste des Albums</h1> 

@foreach($photos as $photo)
<img src="{{ $photo->url}}">
</br>
@endforeach

</body>
</html>
   
@endsection