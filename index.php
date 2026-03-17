<?php include 'logic.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="main.css">
    <title>Crochet Vault</title>
</head>
<body>
    <nav>
        <h1>🧶 Community Crochet Vault</h1>
        <div class="nav-links">
            <a href="index.php">Library</a>
            <a href="addpattern.php">Add New Pattern</a>
        </div>
    </nav>

    <section class="search-bar">
        <form method="GET" action="index.php">
            <input type="text" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
            <select name="category_id">
                <option value="">All Categories</option>
                <?php while($cat = $categories->fetch_assoc()): ?>
                    <option value="<?php echo $cat['ID']; ?>" <?php echo ($cat_filter == $cat['ID']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['cat_name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="btn-filter">Filter</button>
        </form>
    </section>

    <div class="gallery">
        <?php if($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="card">
                    <img src="<?php echo !empty($row['image_path']) ? $row['image_path'] : 'uploads/placeholder.jpg'; ?>">
                    <h3><?php echo htmlspecialchars($row['Title']); ?></h3>
                    <span class="badge"><?php echo htmlspecialchars($row['cat_name']); ?></span>
                    <div class="card-actions">
                        <a href="view.php?id=<?php echo $row['ID']; ?>" class="btn-view">View</a>
                        <a href="editpattern.php?id=<?php echo $row['ID']; ?>" class="btn-edit">Edit</a>
                        <a href="delete.php?id=<?php echo $row['ID']; ?>" class="btn-delete" onclick="return confirm('Delete?')">Delete</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</body>
</html>