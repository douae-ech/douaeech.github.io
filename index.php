<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fitness Club</title>
    <link rel="stylesheet" href="projet.css">
</head>
<body>

<?php include("header.php"); ?>

<?php
$images = [
    "https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=1200&auto=format&fit=crop",
    "https://images.unsplash.com/photo-1517836357463-d25dfeac3438?q=80&w=1200&auto=format&fit=crop",
    "https://images.unsplash.com/photo-1518611012118-696072aa579a?q=80&w=1200&auto=format&fit=crop",
    "https://images.unsplash.com/photo-1599058917212-d750089bc07e?q=80&w=1200&auto=format&fit=crop"
];
?>


<section class="hero-slider">

    <div class="slides">

        <?php foreach($images as $image){ ?>

            <div class="slide">
                <img src="<?php echo $image; ?>" >
            </div>

        <?php } ?>

    </div>

    <div class="hero-content">
        <h1>Transforme Ton Corps</h1>
        <p>Rejoins notre club et dépasse tes limites.</p>

        <a href="register.php" class="btn-register">
            S'inscrire
        </a>
    </div>

</section>

<?php include("footer.php"); ?>

</body>
</html>