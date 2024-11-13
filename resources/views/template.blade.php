<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Titre de la page</title>
	<link href="/styles/style.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
	</head>
	<body>
	<nav class="container">
            <a class ="noir" href="/films"> <p> Liste des Films </p> </a>
            <a class ="noir" href="/personne"> <p>Liste des Acteurs/trices</p> </a>
            <a class ="noir" href="/genres"> <p>Liste des genres</p> </a>
        <a class ="noir"href="/"><p> Accueil<i class='bx bx-home'alt="Accueil"></i></p></a>
</nav>
    
    <main>
    @yield("content")
    </main>
    

</body>

</html>