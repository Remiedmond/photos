<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Focus &copy</title>
	<link href="/styles/style.css" rel="stylesheet">
    <link href="/styles/script.js" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
	</head>
	<body>
	<nav class="navigation">
        <a id="navalogo" href="/"><p id="logo"> Focus &copy;</p></a>
        <p id="barre"> | </p>
        <a id='navaaccueil' href="/"><p id='accueil'> Accueil </p></a>
        <p id="barre"> | </p>
        <a id='navasection' href="/photos"><p id="photos"> Toutes les photos </i></p></a>
        <p id="barre"> | </p>
        <a id="navacontact" href="/contact"><p id="contact"> Contactez-nous </p></a>
        <p id="barre"> | </p>
        @auth
        <p id="connecte">Bonjour {{Auth::user()->name}}</p>
        <a id="navalogout" href="{{route("logout")}}"
           onclick="document.getElementById('logout').submit(); return false;">Logout</a>
        <form id="logout" action="{{route("logout")}}" method="post">
            @csrf
        </form>
        @else
            <a id="navaconnex" href="{{route("login")}}">Connexion</a>
            <p id="barre"> | </p>
            <a id="navainscri" href="{{route("register")}}">inscription</a>
        @endauth
    </nav>
    
    <main>
    @yield("content")
    </main>
    

</body>

<footer class="footer">
   <p>&copy; Rémi Edmond & Valentin Lantoine. Tous droits réservés.</p>
</footer>

</html>