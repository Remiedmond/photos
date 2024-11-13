@extends("template")
@section("content")
<DOCTYPE html>
     <html>
          <body>
          <h1> Liste des Albums</h1> 
<ul>
@foreach($albums as $album)
<li><a href="/albums/{{ $album->id}}">{{$album->titre}} </br> </a></li>
@endforeach
</ul>
</body>
</html>
   
@endsection


