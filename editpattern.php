<?php 
include 'logic.php'; 
$id = (int)$_GET['id'];
$res = $conn->query("SELECT * FROM patterns WHERE ID = $id");
$pattern = $res->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $yarn = $_POST['yarn_type'];
    $cat_id = $_POST['category_id'];
    $inst = $_POST['instructions'];
    $hook = $_POST['hook_size'];
    
    // Image handling...
    $image_path = $pattern['image_path'];
    if(!empty($_FILES["pattern_img"]["name"])) {
        $image_path = "uploads/" . time() . "_" . basename($_FILES["pattern_img"]["name"]);
        move_uploaded_file($_FILES["pattern_img"]["tmp_name"], $image_path);
    }

    $stmt = $conn->prepare("UPDATE patterns SET Title=?, Yarn_Type=?, category_ID=?, Instructions=?, image_path=?, Hook_Size=? WHERE ID=?");
    $stmt->bind_param("ssisssi", $title, $yarn, $cat_id, $inst, $image_path, $hook, $id);
    $stmt->execute();
    header("Location: view.php?id=$id");
}
$categories = $conn->query("SELECT * FROM categories");
?>