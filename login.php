<?php
session_start();
include("db.php");

$error = "";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $mdp = $_POST['mdp'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    $user = mysqli_fetch_assoc($result);

    if($user && $mdp == $user['mdp']){

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['connecte'] = true;

        header("Location: index.php");
        exit();

    } else {
        $error = "❌ Email ou motdepasse incorrects";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Connexion</title>
<link rel="stylesheet" href="projet.css">
</head>
<body>

<div class="auth-container">

<h2>Connexion</h2>

<?php if($error != "") echo "<p style='color:red'>$error</p>"; ?>

<form method="POST">

<input type="email" name="email" placeholder="Email" required>
<input type="password" name="mdp" placeholder="Mot de passe" required>

<button type="submit" name="login">Se connecter</button>

</form>

<a href="register.php">Créer compte</a><br>
<a href="index.php">⬅ Accueil</a>

</div>

</body>
</html>