<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Titre de la page</title>
	<link href="/styles/style.css" rel="stylesheet">
    <link href="/styles/script.js" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
	</head>
	<body>
	<nav class="navigation">
        <a id='navaaccueil' href="/"><p id='accueil'> Accueil<i class='bx bx-home'alt="Accueil"></i></p></a>
        <a id='navasection' href="/photos"><p id="photos"> Toutes les photos</i></p></a>
</nav>
    
    <main>
    @yield("content")
    </main>
    

</body>

</html>