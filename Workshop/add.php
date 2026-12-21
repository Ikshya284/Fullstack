<?php

require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
require 'auth_check.php';

//Create variables for form values
$course_id = "";
$title = "";
$type_id ="";
$minutes = "";
$image_path ="";
$errors = [];


//fetch courses
$sql = "SELECT course_id, title
		FROM wp_course
		ORDER BY title ASC
		";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$courses = $stmt->fetchALL(PDO::FETCH_ASSOC);


//fetch resource type
$sql = "SELECT type_id, type_name
		FROM wp_resource_type
		ORDER BY type_name ASC
		";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$resourceTypes = $stmt->fetchALL(PDO::FETCH_ASSOC);



if($_SERVER['REQUEST_METHOD'] === 'POST'){

	//get values submitted from the form
	$course_id = trim($_POST['course_id'] ?? '');
	$title = trim($_POST['title'] ?? '');
	$type_id = trim($_POST['type_id'] ?? '');
	$minutes = trim($_POST['minutes'] ?? '');
	$image_path = "";




	//validate the form values;

	//check required fields

	if($title === '') {
		$errors[] = "Resource title is required.";
	}

	if (mb_strlen($title) > 100) {
    $errors[] = "Title cannot exceed 100 characters.";
	}

	if($course_id === ''){
		$errors[] = "Please select a course.";
	}

	if($type_id === ''){
		$errors[] = "Please select a resource type.";
	}

	if($minutes === ''){
		$errors[] = "Duration is required";
	}


	if($minutes != '' && filter_var($minutes, FILTER_VALIDATE_INT) === false) {
		$errors[] = "Duration must be a whole number.";
	}
	elseif ($minutes != '' && (int)$minutes <= 0) {
		$errors[] = "Duration must be greater than zero.";
	}

	//check if the selected course exists
	if($course_id !== '') {
		$sql = "SELECT COUNT(*) FROM wp_course WHERE course_id =:course_id";

		$stmt = $pdo->prepare($sql);
		$stmt->execute(['course_id' => $course_id]);

		if($stmt->fetchColumn() == 0) {
			$errors[] = "Selected course does not exist.";
		}
	}

	//check if the selected resource type exists

	if($type_id !== '') {
		$sql= "SELECT COUNT(*) FROM wp_resource_type WHERE  type_id = :type_id";
		$stmt = $pdo->prepare($sql);
		$stmt->execute(['type_id' => $type_id]);


		if($stmt->fetchColumn() == 0) {
			$errors[] = "Selected resource type does not exist.";
		}
	}

	//INSERT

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

 // Secure image upload and INSER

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

// 2. Move image after validation

if (empty($errors) && $mime !== null) {

    $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

    $uploadedPath = __DIR__ . '/uploads/' . $thumbnailFile;

    if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {

        $errors[] = "Image could not be saved.";

        $thumbnailFile = null;
        $uploadedPath = null;
    }
}

// 3. Insert into database

if (empty($errors)) {

    try {

        $sql = "INSERT INTO wp_course_resource
                (course_id, type_id, title, minutes, image_path)
                VALUES
                (:course_id, :type_id, :title, :minutes, :image_path)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'course_id' => $course_id,
            'type_id' => $type_id,
            'title' => $title,
            'minutes' => $minutes,
            'image_path' => $thumbnailFile
        ]);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {

        if ($uploadedPath !== null && is_file($uploadedPath)) {
            unlink($uploadedPath);
        }

        error_log($e->getMessage());

        $errors[] = "Resource could not be saved. Please try again.";
    }
}




}

?>

<!DOCTYPE html>
<html>
<head>
	<title>Add Course Resource -Lumen Learn</title>
	<link rel="stylesheet" href="add.css">
</head>

<body>
	<h1>Add New Courses Resources</h1>
	<form method="POST" action="" enctype="multipart/form-data">


		<!-- Courses dropdown -->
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

		<!-- resource type dropdown -->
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

		<!-- Duration input -->
		<label for="minutes">Duration (in minutes):</label>

		<input
		    type="number"
		    name="minutes"
		    id="minutes"
		    value="<?= htmlspecialchars($minutes) ?>"
		    min="1"
		    placeholder="Enter duration in minutes"
		>

		<!-- Duration input -->
		<label for="title">Resource Title:</label>

		<input
		    type="text"
		    name="title"
		    id="title"
		    value="<?= htmlspecialchars($title) ?>"
		    maxlength="100"
		    placeholder="Enter resource title"
		>

		<!-- Image upload -->
		<label for="image_path">Image(JPG, PNG, or WEBP, maximum 2MB)</label>

		<input
		    type="file"
		    name="image_path"
		    id="image_path"
		    accept="image/jpeg,image/png,image/webp"
		>

		<!-- Error message and submit button -->

		<?php if (!empty($errors)): ?>

		    <ul>
		        <?php foreach ($errors as $error): ?>
		            <li><?= htmlspecialchars($error) ?></li>
		        <?php endforeach; ?>
		    </ul>

		<?php endif; ?>

		<button type="submit">Add Resource</button>

		<p class="back-link">
		    <a href="index.php">← Back to Home</a>
		</p>

	</form>

</body>

</html>