<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id']);
$mysqli->query("DELETE FROM film WHERE id_film = $id");

header("Location: index.php?deleted=1"); 
exit;
?>
