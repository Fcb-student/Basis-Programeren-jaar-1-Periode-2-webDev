<?php include "includes/db.php";
// Haal alle producten uit de database
$producten = $pdo->query("SELECT * FROM producten")-> fetchALL();
 ?>
 <?php include "includes/header.php"; ?>
            <h2>Hier komen de sneakers</h2>
            <div class="producten">
                <?php foreach ($producten as $producten) { ?>
                <div class="product">
                    <img src="images/<?php echo $producten["afbeelding"] ?>" alt="<?php echo $product["omschrijving"]; ?>">
                    <h3><?php echo ["naam"]; ?></h3>
                    <p class="prijs">&euro; <?php echo $product["prijs"]; ?></p>
                    <a href="detail.php?id=<?php echo $product["id"]; ?>" class="knop">bekijk</a>
                </div>
        <?php } ?>
          </div>
<?php include "includes/footer.php"; ?>
