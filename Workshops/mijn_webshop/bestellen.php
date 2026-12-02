<?php
include "includes/db.php";
// Welk product wordt besteld? bestellen.php?id=1
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
?>
<?php include "includes/header.php"; ?>
       <!-- hier komen de producten met plaatje en prijs samen met een link voor extra informatie  -->
       <!-- wat er is  -->
     <div id="content">
            <a href="detail.php" class="knop">&larr; Terug naar de product</a>
            <h2>Bestellen: <?php echo $product['naam']; ?></h2>
 <form action="bedankt.php" method="post" class="formulier">                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <div class="veld">
                    <label for="voornaam">voormaan</label>
                    <input type="text" id="voornaam" name="voornaam" placeholder="Bijvoorbeeld: Chloe" required>
                </div>

                <div class="veld">
                    <label for="achternaam">achternaam</label>
                    <input type="text" id="achternaam" name="achternaam" placeholder="Bijvoorbeeld: Godet" required>
                </div>

                <div class="veld">
                    <label for="email">E-mailadress</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="veld">
                    <label for="locatie">Woonplaats</label>
                    <input type="locatie" id="locatie" name="locatie" required>
                </div>

                <div class="veld">
                    <label for="aantal">Aantal</label>
                    <input type="nummer" id="aantal" name="aantal" min="1" max="10" value="1" required>
                </div>

                <div class="veld">
                    <input type="checkbox" id="voorwaarden" name="voorwaarden" required>
                    <label for="voorwaarden">Ik ga akkoord met de voorwaarden</label>
                </div>

                <div class="veld vinkje"></div>

                <input type="submit" value="Bestelling plaatsen" class="knop" >
               
            </form>
            <!-- Onzichtbaar veld: stuurt ,ee welk product besteld wordt -->
             <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>
             </div> <!-- einde content  -->
<?php include "includes/footer.php"; ?>