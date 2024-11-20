@extends("template")
@section("content")
<DOCTYPE html>
     <html>
          <body>
          <h1> Nos albums des photos</h1> 

@php
    $titres = ['Été','Hiver'];
@endphp

@foreach($albums as $index => $album)
    <a href="/albums/{{ $album->id }}">
        {{ $titres[$index] ?? $album->titre }}
    </a><br>
@endforeach

</body>
</html>
   
@endsection


