
<?php

require 'auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

// Get resource ID from URL
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

// Check if ID is valid
if ($id === false || $id === null || $id < 1) {
    header('Location: index.php');
    exit;
}


// Fetch resource details
$sql = "SELECT image_path
        FROM wp_course_resource
        WHERE resource_id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);

$resource = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$resource) {
    exit("Resource not found.");
}

// Delete resource from database
$sql = "DELETE FROM wp_course_resource
        WHERE resource_id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);

// Delete associated image
if (!empty($resource['image_path'])) {

    $imageFile = __DIR__ . '/uploads/'
               . basename($resource['image_path']);

    if (is_file($imageFile)) {
        unlink($imageFile);
    }
}

// Return to index page
header("Location: index.php");
exit;

?>
