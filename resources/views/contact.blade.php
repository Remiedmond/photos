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
  
      <h1>Contactez-nous</h1>
      <p>Pour immortaliser vos moments, n'hésitez pas à nous contacter !</p>
   

   <main class="contact-form">
      <form action="#" method="POST">
         <div class="form-group">
            <label for="name">Votre nom :</label>
            <input type="text" id="name" name="name" placeholder="Entrez votre nom" required>
         </div>
         <div class="form-group">
            <label for="email">Votre email :</label>
            <input type="email" id="email" name="email" placeholder="Entrez votre email" required>
         </div>
         <div class="form-group">
            <label for="message">Votre message :</label>
            <textarea id="message" name="message" rows="6" placeholder="Dites-nous ce que vous avez en tête..." required></textarea>
         </div>
         <div class="form-group">
            <label for="service">Type de projet :</label>
            <select id="service" name="service" required>
               <option value="portrait">Portrait</option>
               <option value="mariage">Mariage</option>
               <option value="événementiel">Événementiel</option>
               <option value="produit">Produit</option>
            </select>
         </div>
         <button type="submit" class="btn-submit">Envoyer</button>
      </form>
   </main>

   <footer class="footer">
      <p>&copy; 2024 Création de Photos. Tous droits réservés.</p>
   </footer>
</body>
<style>
    /* Styles de base */

main {
   font-family: 'Arial', sans-serif;
   color: #333;
   background: #f9f9f9;
   line-height: 1.6;
   display: flex;
   flex-direction: column;
   align-items: center;
   justify-content: center;
   min-height: 100vh;
}

/* Formulaire */
.contact-form {
   background: #fff;
   padding: 2rem;
   border-radius: 8px;
   box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
   width: 90%;
   max-width: 600px;
}

.contact-form .form-group {
   margin-bottom: 1.5rem;
}

.contact-form label {
   display: block;
   font-weight: bold;
   margin-bottom: 0.5rem;
}

.contact-form input,
.contact-form textarea,
.contact-form select {
   width: 100%;
   padding: 0.8rem;
   border: 1px solid #ddd;
   border-radius: 4px;
   font-size: 1rem;
   color: #333;
}

.contact-form input:focus,
.contact-form textarea:focus,
.contact-form select:focus {
   border-color: #007BFF;
   outline: none;
}

.contact-form textarea {
   resize: none;
}

.contact-form .btn-submit {
   background: #007BFF;
   color: #fff;
   padding: 0.8rem 1.5rem;
   border: none;
   border-radius: 4px;
   font-size: 1rem;
   cursor: pointer;
   transition: background 0.3s ease;
}

.contact-form .btn-submit:hover {
   background: #0056b3;
}

/* Footer */
.footer {
   margin-top: 2rem;
   text-align: center;
   font-size: 0.9rem;
   color: #666;
}
</style>
</html>

@endsection
