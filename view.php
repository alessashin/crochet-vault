<?php 
include 'logic.php'; 
$id = (int)$_GET['id'];
$res = $conn->query("SELECT patterns.*, categories.cat_name 
                    FROM patterns 
                    LEFT JOIN categories ON patterns.category_ID = categories.ID 
                    WHERE patterns.ID = $id");
$pattern = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="main.css">
    <title><?php echo htmlspecialchars($pattern['Title']); ?> | Vault</title>
</head>
<body>
    <div class="form-container">
        <div class="cute-form">
            <img src="<?php echo $pattern['image_path']; ?>" style="width:100%; border-radius:15px;">
            <h1 style="color:#ff8da1;"><?php echo htmlspecialchars($pattern['Title']); ?></h1>
            <p><strong>Category:</strong> <?php echo htmlspecialchars($pattern['cat_name']); ?> | 
               <strong>Yarn:</strong> <?php echo htmlspecialchars($pattern['Yarn_Type']); ?> | 
               <strong>Hook:</strong> <?php echo htmlspecialchars($pattern['Hook_Size']); ?></p>
            <hr>
            <h3>Instructions:</h3>
            <p style="white-space: pre-wrap;"><?php echo nl2br(htmlspecialchars($pattern['Instructions'])); ?></p>
            <div style="display:flex; gap:10px; margin-top:20px;">
                <button onclick="window.print()" class="btn-filter">Print ✨</button>
                <a href="index.php" class="btn-view" style="text-decoration:none;">Back</a>
            </div>
        </div>
    </div>
</body>
</html>