<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contact</title>
    <link rel="stylesheet" href="projet.css">
</head>
<body>

<?php include("header.php"); ?>

<section id="contact" class="contact">

    <h2>Besoin d'un renseignement ? <br>Contactez-nous</h2>

    <form method="POST" action="contact.php">

        <label for="contact-nom">Nom *</label>
        <input type="text" id="contact-nom" name="nom" required>

        <label for="contact-prenom">Prénom *</label>
        <input type="text" id="contact-prenom" name="prenom" required>

        <label for="contact-email">Email *</label>
        <input type="email" id="contact-email" name="email" required>

        <label for="contact-tel">Téléphone *</label>
        <input type="tel" id="contact-tel" name="telephone" required>

        <label for="contact-message">Message *</label>
        <textarea id="contact-message" name="message" rows="5" required></textarea>

        <button type="submit">Envoyer</button>

    </form>

</section>

<?php include("footer.php"); ?>

</body>
</html>