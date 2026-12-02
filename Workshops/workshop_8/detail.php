<?php 
include "includes/db.php";
// het id uit de link: detail.php?id=2 geeft 2
$id = $_GET['id'] ?? 0;
// Haal het product met dit id uit de database
$stmt =$pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
?>
<?php include "includes/header.php"; ?>
           <a href="index.php" class="knop">&larr; Terug naar alle sneakers</a>

        <?php if ($product) {?>
           <div class="detail">
                <img src="images/<?php echo $product['afbeelding']; ?>" alt="<?php echo $product['naam']; ?>">
                <div class="info">
                    <h2><?php echo $product['naam']; ?></h2>
                    <p class="prijs">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>
                    <p><?php echo $product['omschrijving']; ?></p>
                    <a href="bestellen.php?id=<?php echo $product['id']; ?>" class="knop">Bestellen</a>
                    
            <?php } else { ?>
        <P>Dit product bestaat niet.</p>
        <?php } ?>
                </div>
           </div>
<?php include "includes/footer.php"; ?>