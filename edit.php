<?php
require_once("connexion.php");
require_once("Cycle.php");

$cycle = new Cycle($db);

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$data = $cycle->readOne($id);

if (isset($_POST['nom'])) {
    $cycle->update($id, $_POST['nom']);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Modifier un cycle</title>
</head>
<body>

<h2>Modifier le cycle</h2>

<form method="POST">
    <label>Nom :</label><br>
    <input type="text" name="nom" value="<?= htmlspecialchars($data['nom']) ?>" required><br><br>
    <button type="submit">Modifier</button>
</form>

<a href="index.php">Retour</a>

</body>
</html>