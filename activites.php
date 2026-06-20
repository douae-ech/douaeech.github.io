<?php

$activites = [

[
"nom"=>"💪 Musculation",
"image"=>"https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?w=500&auto=format",
"description"=>"La musculation permet de développer la force, la masse musculaire et la puissance physique. Elle est idéale pour sculpter le corps et améliorer les performances sportives."
],

[
"nom"=>"🏃 Cardio",
"image"=>"https://images.unsplash.com/photo-1538805060514-97d9cc17730c?w=500&auto=format",
"description"=>"Le cardio-training améliore l’endurance, renforce le système cardiovasculaire et aide à brûler les calories."
],

[
"nom"=>"🧘 Pilates",
"image"=>"https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=500&auto=format",
"description"=>"Le Pilates renforce les muscles profonds, améliore la posture et augmente la souplesse."
],

[
"nom"=>"🔥 Aérobic",
"image"=>"https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=500&auto=format",
"description"=>"L’aérobic combine mouvements rythmés et musique pour un entraînement dynamique."
],

[
"nom"=>"🥊 Boxe",
"image"=>"https://images.unsplash.com/photo-1549719386-74dfcbf7dbed?w=500&auto=format",
"description"=>"La boxe développe la force, la vitesse, la discipline et la confiance en soi."
],

[
"nom"=>"🏊 Natation",
"image"=>"https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?w=500&auto=format",
"description"=>"La natation sollicite tout le corps et améliore l’endurance ainsi que la respiration."
],

[
"nom"=>"🧘‍♀️ Yoga",
"image"=>"https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=500&auto=format",
"description"=>"Le yoga associe respiration, relaxation et souplesse pour le bien-être."
],

[
"nom"=>"🏋️ CrossFit",
"image"=>"https://images.unsplash.com/photo-1517838277536-f5f99be501cd?w=500&auto=format",
"description"=>"Le CrossFit développe rapidement la force, l’endurance et la puissance physique."
],

[
"nom"=>"💃 Zumba",
"image"=>"https://images.unsplash.com/photo-1605296867304-46d5465a13f1?w=500&auto=format",
"description"=>"La Zumba mélange danse et fitness dans une ambiance amusante et énergique."
],

[
"nom"=>"⚡ HIIT",
"image"=>"https://images.unsplash.com/photo-1599058917212-d750089bc07e?w=500&auto=format",
"description"=>"Le HIIT est un entraînement intense permettant de brûler les graisses rapidement."
]

];

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Activités</title>
<link rel="stylesheet" href="projet.css">
</head>
<body>

<?php include("header.php"); ?>

<section id="activities" class="services">

<h2>Nos Activités</h2>

<div class="cards">

<?php foreach($activites as $a){ ?>

<div class="card">

<img src="<?php echo $a['image']; ?>" alt="">

<h3>
<?php echo $a['nom']; ?>
</h3>

<p>
<?php echo $a['description']; ?>
</p>

</div>

<?php } ?>

</div>

</section>

<?php include("footer.php"); ?>

</body>
</html>