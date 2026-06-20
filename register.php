<?php
include("db.php");

$error = "";

if(isset($_POST['register'])){

    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $mdp = $_POST['mdp'];


    if(strlen($mdp) < 6){
        $error = "❌ Mot de passe trop court (min 6 caractères)";
    } else {

        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($check) > 0){
            $error = "❌ Email déjà utilisé";
        } else {

            mysqli_query($conn,
            "INSERT INTO users(nom, prenom, email, mdp)
            VALUES('$nom','$prenom','$email','$mdp')");

            header("Location: index.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Inscription</title>
<link rel="stylesheet" href="projet.css">
</head>
<body>

<div class="auth-container">

<h2>Inscription</h2>

<?php if($error != "") echo "<p style='color:red'>$error</p>"; ?>

<form method="POST">

<input type="text" name="nom" placeholder="Nom" required>
<input type="text" name="prenom" placeholder="Prenom" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="mdp" placeholder="Mot de passe" required>

<button type="submit" name="register">Créer compte</button>

</form>

<a href="login.php">Connexion</a>
<br><br>
<a href="index.php">⬅ Accueil</a>

</div>

</body>
</html>