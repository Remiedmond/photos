@extends("template")
@section("content")
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Contact - Création de Photos</title>
   <link rel="stylesheet" href="styles.css">
</head>
<body>
@if (session('success'))
            <div class="alert alert-success">
               {{ session('success') }}
            </div>
         @endif
  
         <h1>Contactez-nous</h1>
        

         <p class="textContact">Pour immortaliser vos moments, n'hésitez pas à nous contacter !</p>
   

   <main class="contact-form">
      <form action="{{ route('contact.envoyer') }}" method="POST">
         @csrf <!-- Ajoute le token CSRF nécessaire -->
         <div class="form-group">
            <label for="name">Votre nom :</label>
            <input id="case" type="text" id="name" name="name" placeholder="Entrez votre nom" required>
         </div>
         <div class="form-group">
            <label for="email">Votre email :</label>
            <input id="case" type="email" id="email" name="email" placeholder="Entrez votre email" required>
         </div>
         <div class="form-group">
            <label for="message">Votre message :</label>
            <textarea id="case" name="message" rows="6" placeholder="Dites-nous ce que vous avez en tête..." required></textarea>
         </div>
         <div class="form-group">
            <label for="service">Type de projet :</label>
            <select id="bouton" name="service" required>
               <option value="portrait">Portrait</option>
               <option value="mariage">Mariage</option>
               <option value="événementiel">Événementiel</option>
               <option value="produit">Produit</option>
            </select>
         </div>
         <button id="bouton" type="submit" class="btn-submit">Envoyer</button>
      </form>
   </main>

</body>

</html>

@endsection
