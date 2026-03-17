<?php
include 'logic.php';
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $res = $conn->query("SELECT image_path FROM patterns WHERE ID = $id");
    $row = $res->fetch_assoc();
    if ($row && $row['image_path'] != 'uploads/placeholder.jpg') {
        unlink($row['image_path']);
    }
    $conn->query("DELETE FROM patterns WHERE ID = $id");
}
header("Location: index.php");
exit();
?>