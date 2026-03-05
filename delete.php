<?php
require_once("connexion.php");
require_once("Cycle.php");

$cycle = new Cycle($db);

if (isset($_GET['id'])) {
    $cycle->delete($_GET['id']);
}

header("Location: index.php");
exit;
