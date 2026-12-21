
<?php

require 'auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

// Get resource ID from URL
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id < 1) {
    header('Location: index.php');
    exit;
}

// Fetch the selected resource
$sql = "SELECT *
        FROM wp_course_resource
        WHERE resource_id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);

$resource = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$resource) {
    exit("Resource not found.");
}

// Store existing values
$course_id = $resource['course_id'];
$type_id = $resource['type_id'];
$title = $resource['title'];
$minutes = $resource['minutes'];


$errors = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get updated values
    $course_id = trim($_POST['course_id'] ?? '');
    $type_id = trim($_POST['type_id'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $minutes = trim($_POST['minutes'] ?? '');

    // Validate title
    if ($title === '') {
        $errors[] = "Resource title is required.";
    }

    if (mb_strlen($title) > 100) {
        $errors[] = "Title cannot exceed 100 characters.";
    }

    // Validate course
    if ($course_id === '') {
        $errors[] = "Please select a course.";
    }

    // Validate resource type
    if ($type_id === '') {
        $errors[] = "Please select a resource type.";
    }

    // Validate duration
    if ($minutes === '') {
        $errors[] = "Duration is required.";
    }

    if ($minutes !== '' && filter_var($minutes, FILTER_VALIDATE_INT) === false) {
        $errors[] = "Duration must be a whole number.";
    } elseif ($minutes !== '' && (int)$minutes <= 0) {
        $errors[] = "Duration must be greater than zero.";
    }

    // Check if course exists
    if ($course_id !== '') {
        $sql = "SELECT COUNT(*)
                FROM wp_course
                WHERE course_id = :course_id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['course_id' => $course_id]);

        if ($stmt->fetchColumn() == 0) {
            $errors[] = "Selected course does not exist.";
        }
    }

    // Check if resource type exists
    if ($type_id !== '') {
        $sql = "SELECT COUNT(*)
                FROM wp_resource_type
                WHERE type_id = :type_id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['type_id' => $type_id]);

        if ($stmt->fetchColumn() == 0) {
            $errors[] = "Selected resource type does not exist.";
        }
    }


// Secure image upload

$maxSize = 2 * 1024 * 1024; // 2 MB

$allowed = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp'
];

$thumbnailFile = null;
$uploadedPath = null;
$mime = null;

$file = $_FILES['image_path'] ?? null;

// 1. Validate the uploaded image

if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "Image upload failed. Please try again.";

    } elseif ($file['size'] > $maxSize) {
        $errors[] = "Image is too large. Maximum size is 2 MB.";

    } else {

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        if (!isset($allowed[$mime])) {
            $errors[] = "Only JPG, PNG or WEBP images are allowed.";
            $mime = null;

        } elseif (getimagesize($file['tmp_name']) === false) {
            $errors[] = "Invalid image file.";
            $mime = null;
        }
    }
}

// Move the new image after validation

if (empty($errors) && $mime !== null) {

    $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

    $uploadedPath = __DIR__ . '/uploads/' . $thumbnailFile;

    if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {

        $errors[] = "Image could not be saved.";

        $thumbnailFile = null;
        $uploadedPath = null;
    }
}

// Update the database

if (empty($errors)) {

    try {

        $sql = "UPDATE wp_course_resource
                SET course_id = :course_id,
                    type_id = :type_id,
                    title = :title,
                    minutes = :minutes,
                    image_path = COALESCE(:image_path, image_path)
                WHERE resource_id = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'course_id' => $course_id,
            'type_id' => $type_id,
            'title' => $title,
            'minutes' => $minutes,
            'image_path' => $thumbnailFile,
            'id' => $id
        ]);

        // Delete old image only after successful update

        if ($thumbnailFile !== null && !empty($resource['image_path'])) {

            $oldPath = __DIR__ . '/uploads/'
                     . basename($resource['image_path']);

            if (is_file($oldPath)) {
                unlink($oldPath);
            }
        }

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {

        // Remove new upload if database update fails

        if ($uploadedPath !== null && is_file($uploadedPath)) {
            unlink($uploadedPath);
        }

        error_log($e->getMessage());

        $errors[] = "Resource could not be updated. Please try again.";
    }
}


}

// Fetch courses for dropdown
$sql = "SELECT course_id, title
        FROM wp_course
        ORDER BY title ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch resource types for dropdown
$sql = "SELECT type_id, type_name
        FROM wp_resource_type
        ORDER BY type_name ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$resourceTypes = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<!DOCTYPE html>
<html>
<head>
    <title>Edit Course Resource - Lumen Learn</title>
    <link rel="stylesheet" href="add.css">
</head>

<body>

    <h1>Edit Course Resource</h1>

    <form method="POST" action="" enctype="multipart/form-data">

        <!-- Course dropdown -->
        <label for="course_id">Select Course:</label>

        <select name="course_id" id="course_id">
            <option value="">Choose a course</option>

            <?php foreach ($courses as $course): ?>
                <option
                    value="<?= $course['course_id'] ?>"
                    <?= $course_id == $course['course_id'] ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($course['title']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <!-- Resource type dropdown -->
        <label for="type_id">Select Resource Type:</label>

        <select name="type_id" id="type_id">
            <option value="">Choose resource type</option>

            <?php foreach ($resourceTypes as $type): ?>
                <option
                    value="<?= $type['type_id'] ?>"
                    <?= $type_id == $type['type_id'] ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($type['type_name']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <!-- Duration -->
        <label for="minutes">Duration (in minutes):</label>

        <input
            type="number"
            name="minutes"
            id="minutes"
            value="<?= htmlspecialchars((string)$minutes) ?>"
            min="1"
        >

        <!-- Resource title -->
        <label for="title">Resource Title:</label>

        <input
            type="text"
            name="title"
            id="title"
            value="<?= htmlspecialchars($title) ?>"
            maxlength="100"
        >

        <!-- Existing image -->
         <?php if (!empty($resource['image_path'])): ?>

            <p>Current Image:</p>

            <img
                src="uploads/<?= htmlspecialchars(basename($resource['image_path'])) ?>"
                alt="Current resource image"
                width="150"
            >

        <?php endif; ?>

        <!-- New image upload -->
        <label for="image_path">
            New Image (JPG, PNG or WEBP, maximum 2 MB)
        </label>

        <input
            type="file"
            name="image_path"
            id="image_path"
            accept="image/jpeg,image/png,image/webp"
        >


        <!-- Error messages -->
        <?php if (!empty($errors)): ?>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <button type="submit">Save Changes</button>
        <p class="back-link">
            <a href="index.php">← Back to Home</a>
        </p>

    </form>

</body>
</html>

