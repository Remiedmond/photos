@extends("template")
@section("content")
@include("error")


<form id="formulaire" action="{{route("login")}}" method="post">
@csrf
  <input id="case" type="email" name="email" required placeholder="Email" /><br />
  <input id="case" type="password" name="password" required placeholder="password" /><br />
  <p id="rememberMe">Remember me<input type="checkbox" name="remember"   /><br /></p>
  <input id="bouton" type="submit" /><br />
</form>
   
@endsection