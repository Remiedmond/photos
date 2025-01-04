@extends("template")
    @section("content")
    <h1>Type :</h1> 
        @foreach ($tags as $tag)
        <a href="/tags/{{ $tag->id}}">{{$tag->nom}}</a>
        </br>
        </br>   
    @endforeach
    @endsection

