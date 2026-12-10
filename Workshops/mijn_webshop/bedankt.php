<?php
// database komt erbij
include "includes/db.php";

// gegevens uit het formulier
$voornaam = htmlspecialchars($_POST['voornaam'] ?? '');
$aantal = (int) ($_POST['aantal'] ?? 1); // maakt een geheel getaal

// zoekt bestelde product uit database
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$_POST['id'] ?? 0]);
$product = $stmt->fetch();
?> 
<!-- algeme header komt erbij -->
<?php include "includes/header.php"; ?>
<div id="content">
<!-- een bednakt voor het bestellen -->
<h2>Bedankt, <?php echo $voornaam; ?>!</h2>
<!-- aantal van het product -->
<?php $totaal = $aantal * $product['prijs']; ?>
<!-- de info over de bestelling -->
<p>
    Aantal: <?php echo htmlspecialchars($aantal); ?><br>
    Totaal: &euro; <?php echo number_format($totaal, 2, ',', '.'); ?>
</p>
<!-- bedankt voor de bestelling -->
<p>Je bestelling van de <strong><?php echo $product['naam']; ?></strong> is ontvangen.</p>
</div>
<!-- algeme footer komt erbij -->
<?php include "includes/footer.php"; ?>