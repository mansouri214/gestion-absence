<?php
require 'db.php';

if (isset($_GET['id'])) {
    $notif_id = $_GET['id'];
    $updateNotif = $pdo->prepare("UPDATE notification SET statut = 'lu' WHERE id = ?");
    $updateNotif->execute([$notif_id]);
}

header("Location: dashboard.php");
exit();
?>
