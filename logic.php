<?php
$host = 'localhost';
$db   = 'crochet';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);

$search = $_GET['search'] ?? '';
$cat_filter = $_GET['category_id'] ?? '';

// FIXED: Using cat_name from categories table and category_ID from patterns
$query = "SELECT patterns.*, categories.cat_name 
          FROM patterns 
          LEFT JOIN categories ON patterns.category_ID = categories.ID 
          WHERE 1=1";

if (!empty($search)) {
    $query .= " AND patterns.Title LIKE '%" . $conn->real_escape_string($search) . "%'";
}

if (!empty($cat_filter)) {
    $query .= " AND patterns.category_ID = " . (int)$cat_filter;
}

$result = $conn->query($query);
$categories = $conn->query("SELECT * FROM categories");
?>