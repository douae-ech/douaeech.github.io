<?php session_start(); ?>

<header>

<div class="logo">FITNESS CLUB</div>

<nav>
    <a href="index.php">Accueil</a>
    <a href="about.php">À propos</a>
    <a href="activites.php">Activités</a>
    <a href="coachs.php">Coachs</a>
    <a href="tarifs.php">Tarifs</a>
    <a href="contact.php">Contact</a>

    <?php if(isset($_SESSION['connecte'])) { ?>

        <a href="profil.php">Mon Profil</a>
        <a href="logout.php">Déconnexion</a>

    <?php } else { ?>

        <a href="login.php">Connexion</a>


    <?php } ?>
</nav>

</header>