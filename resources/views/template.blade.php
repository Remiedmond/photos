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
        <a id="navalogo" href="/"><p id="logo"> MMI Création 2024</p></a>
        <p id="barre"> | </p>
        <a id='navaaccueil' href="/"><p id='accueil'> Accueil </p></a>
        <p id="barre"> | </p>
        <a id='navasection' href="/photos"><p id="photos"> Toutes les photos </i></p></a>
        <p id="barre"> | </p>
        <a id="navacontact" href="/contact"><p id="contact"> Contactez-nous </p></a>
</nav>
    
    <main>
    @yield("content")
    </main>
    

</body>

</html>