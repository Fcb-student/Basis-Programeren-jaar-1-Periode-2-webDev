<?php
// database komt erbij
include "includes/db.php";
// Welk product wordt besteld? bestellen.php?id=1
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
?>
<?php include "includes/header.php"; ?>
       <!-- hier moet je informatie geven voordat je kunt bestellen  -->
       <!-- wat er is  -->
     <div id="content">
            <!-- terug knop -->
            <a href="detail.php" class="knop">&larr; Terug naar de product</a>
            <h2>Bestellen: <?php echo $product['naam']; ?></h2>
            <!-- naar bedankt php en onzichtbare pagina id -->
        <form action="bedankt.php" method="post" class="formulier">  <input type="hidden" name="id" value="<?php echo $id; ?>">
                <!-- je voornaam -->
                <div class="veld">
                    <label for="voornaam">voormaan</label>
                    <input type="text" id="voornaam" name="voornaam" placeholder="Bijvoorbeeld: Chloe" required>
                </div>
                <!-- je achternaam -->
                <div class="veld">
                    <label for="achternaam">achternaam</label>
                    <input type="text" id="achternaam" name="achternaam" placeholder="Bijvoorbeeld: Godet" required>
                </div>
                <!-- je e-mailadress -->
                <div class="veld">
                    <label for="email">E-mailadress</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <!-- locatie voor bezorging -->
                <div class="veld">
                    <label for="locatie">Locatie</label>
                    <select name="locatie" id="locatie">
                        <option value="hilversum">Hilversum</option>
                        <option value="bussum">Bussum</option>
                        <option value="utrecht">Utrecht</option>
                        <option value="amsterdam">Amsterdam</option>
                        <option value="hollandse rading">Hollandse Rading</option>
                    </select>
                </div>
                <!-- aantal van product -->
                <div class="veld">
                    <label for="aantal">Aantal</label>
                    <input type="nummer" id="aantal" name="aantal" min="1" max="10" value="1" required>
                </div>
                <!-- verplichte voorwaarden -->
                <div class="veld">
                    <input type="checkbox" id="voorwaarden" name="voorwaarden" required>
                    <label for="voorwaarden">Ik ga akkoord met de voorwaarden</label>
                </div>
                <!-- voorwaarden geaccepteerd -->
                <div class="veld vinkje"></div>
                <!-- bestelling plaatsen -->
                <input type="submit" value="Bestelling plaatsen" class="knop" >
               
            </form>
            </div><!-- einde content -->
            <!-- Onzichtbaar veld: stuurt ,ee welk product besteld wordt -->
             <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>
            <?php include "includes/footer.php"; ?>