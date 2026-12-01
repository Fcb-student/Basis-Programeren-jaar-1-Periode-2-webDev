<?php include "includes/db.php";
// Haal alle producten uit de database
$producten = $pdo->query("SELECT * FROM producten")-> fetchALL();
 ?>
 <?php include "includes/header.php"; ?>
            <h2>Hier komen de sneakers</h2>
            <div class="producten">
                <?php foreach ($producten as $product) { ?>
                <div class="product">
                    <img src="images/<?php echo $product['afbeelding'] ?>" alt="<?php echo $product['omschrijving']; ?>">
                    <h3><?php echo ['naam']; ?></h3>
                    <p class="prijs">&euro; <?php echo number_format($product['prijs'],2, ',', '.'); ?></p>
                    <a href="detail.php?id=<?php echo $product["id"]; ?>" class="knop">bekijk</a>

                </div>
        <?php } ?>
          </div>
<?php include "includes/footer.php"; ?>
