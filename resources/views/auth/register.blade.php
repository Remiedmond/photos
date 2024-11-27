@extends("template")
@section("content")
@include("error")
<form id="formulaire" action="{{route("register")}}" method="post">
    @csrf
    <input id="case" type="text" name="name" required placeholder="Name" /><br />
    <input id="case" type="email" name="email" required placeholder="Email" /><br />
    <input id="case" type="password" name="password" required placeholder="password" /><br />
    <input id="case" type="password" name="password_confirmation" required placeholder="password" /><br />
    <input type="submit" id="bouton"/><br />
</form>
<p id="dejaCompte">Déjà un compte  ? <a id="connectezVous" href="{{route("login")}}">Connectez vous</a></p>
   
@endsection