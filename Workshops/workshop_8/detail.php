<?php 
include "includes/db.php";
// het id uit de link: detail.php?id=2 geeft 2
$id = $_GET['id'] ?? 0;
echo "je hebt product " . $id . " gekozen.";
?>
<?php include "includes/header.php"; ?>
           <a href="index.php" class="knop">&larr; Terug naar alle sneakers</a>

           <div class="detail">
                <img src="images/groenesneakers.jpg" alt="Adidad Groen">
                <div class="info">
                    <h2>Adidad groen</h2>
                    <p class="prijs">$ 109,99</p>
                    <p>De groene adidas is een relatieve populaire sneaker met ingebouwde air demping en lucht circulatie zodat je comfortabel zit voor de hele dag</p>
                    <a href="bestellen.php" class="knop">Bestellen</a>
                </div>
           </div>
<?php include "includes/footer.php"; ?>