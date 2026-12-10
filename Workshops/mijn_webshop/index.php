<?php
// database komt erbij
include "includes/db.php";
// Haal alle producten uit de database
$producten = $pdo->query("SELECT * FROM producten")->fetchAll();
?>
<?php include "includes/header.php"; ?>
       <!-- hier komen de producten met plaatje en prijs samen met een link voor extra informatie  -->
       <!-- wat er is  -->
     <div id="content">
        <h2>Lijst van producten</h2>
        <div class="producten">
       <!-- welke producten beschikbaar zijn  -->
        <?php foreach ($producten as $product) { ?>
       <!-- plaatje -->
       <div class="product">
        <img src="images/<?php echo $product['afbeelding']; ?>" alt="<?php echo $product ['omschrijving']; ?>" />
        <!-- naam  -->
        <h3><?php echo $product['naam']; ?></h3>
        <!-- prijs -->
        <p class="prijs">&euro; <?php echo number_format($product['prijs'], 2,',', '.'); ?></p>
        <!-- voor extra info  -->
        <a href="detail.php?id=<?php echo $product['id']; ?>" class="knop">Bekijk</a>
       </div>
        <?php } ?>
 </div> <!-- einde content  -->
<?php include "includes/footer.php"; ?>