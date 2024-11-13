@extends("template")
@section("content")
<DOCTYPE html>
     <html>
          <body>
          <h1> Les albums des photos</h1> 

@foreach($albums as $album)
<a href="/albums/{{ $album->id}}">{{$album->titre}} </br> 
@endforeach
</body>
</html>
   
@endsection


