<?php
session_start();
include("db.php");

if(!isset($_SESSION['connecte'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* ===== afficher user ===== */
$user = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM users WHERE id='$user_id'"));

/* ===== afficher suivi ===== */
$suivi = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM suivi WHERE user_id='$user_id'"));

/* ===== modifier profil ===== */
if(isset($_POST['update_profile'])){

    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];

    mysqli_query($conn,
    "UPDATE users 
     SET nom='$nom', prenom='$prenom', email='$email'
     WHERE id='$user_id'");

    header("Location: profil.php");
    exit();
}

/* ===== sauvegarder suivi ===== */
if(isset($_POST['save_suivi'])){

    $poids = $_POST['poids'];
    $objectif = $_POST['objectif'];
    $activite = $_POST['activite'];

    if($suivi){
        mysqli_query($conn,
        "UPDATE suivi 
         SET poids='$poids', objectif='$objectif', activite='$activite'
         WHERE user_id='$user_id'");
    } else {
        mysqli_query($conn,
        "INSERT INTO suivi(user_id, poids, objectif, activite)
         VALUES('$user_id', '$poids', '$objectif', '$activite')");
    }

    header("Location: profil.php");
    exit();
}

/* ===== supprimer compte ===== */
if(isset($_GET['delete'])){

    // supprimer d'abord les dépendances
    mysqli_query($conn,
    "DELETE FROM suivi WHERE user_id='$user_id'");

    mysqli_query($conn,
    "DELETE FROM users WHERE id='$user_id'");

    session_unset();
    session_destroy();

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Profil</title>
    <link rel="stylesheet" href="projet.css">
</head>
<body>

<div class="auth-container">

    <h2>👤 Mon Profil</h2>

    <!-- profil -->
    <form method="POST">

        <input type="text" name="nom" value="<?= $user['nom'] ?>" required>
        <input type="text" name="prenom" value="<?= $user['prenom'] ?>" required>
        <input type="email" name="email" value="<?= $user['email'] ?>" required>

        <button type="submit" name="update_profile">Modifier Profil</button>

    </form>

    <hr>

    <!-- suivi -->
    <h2>📊 Suivi activité</h2>

    <form method="POST">

        <input type="number" step="0.1" name="poids"
               placeholder="Poids"
               value="<?= $suivi['poids'] ?? '' ?>">

        <input type="number" step="0.1" name="objectif"
               placeholder="Objectif"
               value="<?= $suivi['objectif'] ?? '' ?>">

        <input type="text" name="activite"
               placeholder="Activité"
               value="<?= $suivi['activite'] ?? '' ?>">

        <button type="submit" name="save_suivi">Enregistrer</button>

    </form>

    <br>

    <!-- supprimer compte -->
    <a href="profil.php?delete=1"
       onclick="return confirm('Supprimer ton compte ?')"
       style="color:red;">
       ❌ Supprimer le compte
    </a>

    <br><br>

    <a href="logout.php">🚪 Déconnexion</a><br>
    <a href="index.php">🏠 Accueil</a>

</div>

</body>
</html>