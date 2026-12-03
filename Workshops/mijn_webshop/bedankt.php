<?php
include "includes/db.php";

// gegevens uit het formulier
$voornaam = htmlspecialchars($_POST['voornaam'] ?? '');
$aantal = (int) ($_POST['aantal'] ?? 1); // maakt een geheel getaal

// zoekt bestelde product uit database
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$_POST['id'] ?? 0]);
$product = $stmt->fetch();
?>
<?php include "includes/header.php"; ?>
<div id="content">

<h2>Bedankt, <?php echo $voornaam; ?>!</h2>
<?php $totaal = $aantal * $product['prijs']; ?>
<p>
    Aantal: <?php echo htmlspecialchars($aantal); ?><br>
    Totaal: &euro; <?php echo number_format($totaal, 2, ',', '.'); ?>
</p>
<p>Je bestelling van de <strong><?php echo $product['naam']; ?></strong> is ontvangen.</p>
<a href="index.php" class="knop">&larr; Terug naar de verse producten</a>
</div>

<?php include "includes/footer.php"; ?>