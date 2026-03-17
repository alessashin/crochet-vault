<?php
include 'logic.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $image_path = 'uploads/placeholder.jpg';
    if (!empty($_FILES["pattern_img"]["name"])) {
        $image_path = "uploads/" . time() . "_" . basename($_FILES["pattern_img"]["name"]);
        move_uploaded_file($_FILES["pattern_img"]["tmp_name"], $image_path);
    }

    $stmt = $conn->prepare("INSERT INTO patterns (Title, Yarn_Type, category_ID, Instructions, image_path, Hook_Size) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssisss", $_POST['title'], $_POST['yarn_type'], $_POST['category_id'], $_POST['instructions'], $image_path, $_POST['hook_size']);
    
    if ($stmt->execute()) {
        $message = "✨ Pattern saved!";
    }
}
$categories = $conn->query("SELECT * FROM categories");
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="main.css">
    <title>Add Pattern</title>
</head>
<body>
    <div class="form-container">
        <form action="addpattern.php" method="POST" enctype="multipart/form-data" class="cute-form">
            <h2>New Pattern</h2>
            <?php if($message) echo "<div class='alert'>$message</div>"; ?>
            <input type="text" name="title" placeholder="Pattern Name" required>
            <select name="category_id">
                <?php while($cat = $categories->fetch_assoc()): ?>
                    <option value="<?php echo $cat['ID']; ?>"><?php echo $cat['cat_name']; ?></option>
                <?php endwhile; ?>
            </select>
            <input type="text" name="hook_size" placeholder="Hook Size">
            <input type="text" name="yarn_type" placeholder="Yarn Type">
            <textarea name="instructions" placeholder="Instructions..."></textarea>
            <input type="file" name="pattern_img">
            <button type="submit" class="btn-save">Save Pattern ✨</button>
        </form>
    </div>
</body>
</html>