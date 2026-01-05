<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
require_once '../includes/functions.php';
redirectIfNotLoggedIn();

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$workId = $_GET['id'];
$work = $db->query("SELECT image_url FROM works WHERE id = $workId")->fetch();

if ($work) {
    
    $imagePath = '../images/' . $work['image_url'];
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }
    
    
    $db->query("DELETE FROM works WHERE id = $workId");
}

header("Location: dashboard.php?success=1");
exit();
?>