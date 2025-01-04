<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Focus &copy</title>
	<link href="/styles/style.css" rel="stylesheet">
    <link href="/styles/script.js" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
	</head>
	<body>
	<nav class="navigation">
    <div class="navgauche">
        <a id="navalogo" href="/"><p id="logo">Focus &copy;</p></a>
    </div>
    
    <div class="navcentre">
        <p id="barre"> | </p>
        <a id='navaaccueil' href="/"><p id='accueil'> Accueil </p></a>
        <p id="barre"> | </p>
        <a id='navasection' href="/photos"><p id="photos"> Toutes les photos </p></a>
        <p id="barre"> | </p>
        <a id="navacontact" href="/contact"><p id="contact"> Contactez-nous </p></a>
        <p id="barre"> | </p>
        <a id="navacontact" href="/recherche"><i class='bx bx-search'></i><p id="recherche"></a>
    </div>
    
    <div class="navdroite">
        @auth
            <p id="connecte">Bonjour <a class="red" href="/mesphotos">{{ Auth::user()->name }}</a></p>
            <a id="navalogout" href="{{ route("logout") }}" onclick="document.getElementById('logout').submit(); return false;">Logout</a>
            <form id="logout" action="{{ route("logout") }}" method="post">
                @csrf
            </form>
        @else
            <a id="navaconnex" href="{{ route("login") }}">Connexion</a>
            <p id="barre"> | </p>
            <a id="navainscri" href="{{ route("register") }}">Inscription</a>
        @endauth
    </div>

    <!-- Menu Burger -->
    <div class="menu-burger" onclick="toggleMenu()">
        <div></div>
        <div></div>
        <div></div>
    </div>
</nav>

<script>
    // Fonction pour activer/désactiver l'affichage du menu
    function toggleMenu() {
        const nav = document.querySelector('.navigation');
        nav.classList.toggle('active');
    }
</script>

    
    <main>
    @yield("content")
    </main>
    

</body>

<footer class="footer">
   <p>&copy; Rémi Edmond & Valentin Lantoine. Tous droits réservés.</p>
</footer>

</html>