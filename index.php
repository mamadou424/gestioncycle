<?php
$db=new PDO("mysql:host=localhost;dbname=cycles","root","12345678");
require_once("connexion.php");
require_once("Cycle.php");
$cycle = new Cycle($db);
$liste =$cycle->read();       

?>
<!DOCTYPE html>
<html lang="fr">
<head>
        <meta charset="UTF-8">
        <title>Liste des cycles</title>
        <link rel="stylesheet" href="style.css">
</head>
<body>
<a href="add.php">
    <button class="btnAdd">Nouveau</button>
</a>
<table border="1"> 
    <tr>
        <th>ID</th>
        <th>NOM</th>
        <th colspan="2">ACTION</th>

    </tr>
<?php foreach($liste as $lt){?>
    <tr>
        <td><?= htmlspecialchars($lt["id"]) ?></td>
        <td><?= htmlspecialchars($lt["nom"]) ?></td>
        <td>
        
            <a href="edit.php?id=<?= $lt['id'] ?>">
               <button classe="btnEdit">modifier</button>
            </a>  
    </td>
    </td>
    <a href="delete.php?id=<?= $lt['id'] ?>"
    onclick="return confirm('supprimer ce cycle ?');">
    <button class="btnDelete">supprimer</button>
</a>
</td>
</tr>
<?php } ?>

</table>
</body>
</html>