<!DOCTYPE  html>
<html>
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	 <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
	<title>Student Learning Resource Platform</title>
	<link rel="stylesheet" href="style.css">
</head>

<body>
	
<?php

require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

		// Get all courses
		$sql = "SELECT
		            course_id AS id,
		            title,
		            description,
		            image_path AS image,
		            level,
		            duration_weeks AS duration,
		            rating
		        FROM wp_course
		        ORDER BY course_id ASC";

		$stmt = $pdo->prepare($sql);
		$stmt->execute();
		$allCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);


		// Search value
		$search = $_GET['q'] ?? '';

		if (!is_string($search)) {
		    $search = '';
		}

		$search = trim($search);


		// Selected course level
		$level = $_GET['level'] ?? '';

		$allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];

		if (!in_array($level, $allowedLevels, true)) {
		    $level = '';
		}


		// Pagination
		$page = max(1, (int)($_GET['page'] ?? 1));
		$perPage = 6;


		// Build conditions
		$where = [];
		$params = [];

		if ($search !== '') {
		    $where[] = '(title LIKE :title_search OR description LIKE :description_search)';

		    $params['title_search'] = '%' . $search . '%';
		    $params['description_search'] = '%' . $search . '%';
		}

		if ($level !== '') {
		    $where[] = 'level = :level';
		    $params['level'] = $level;
		}

		$whereSql = $where
		    ? ' WHERE ' . implode(' AND ', $where)
		    : '';


		// Count matching courses
		$countSql = "SELECT COUNT(*) FROM wp_course" . $whereSql;

		$count = $pdo->prepare($countSql);
		$count->execute($params);

		$totalRecords = (int)$count->fetchColumn();


		// Calculate pagination
		$totalPages = max(1, (int)ceil($totalRecords / $perPage));

		$page = min($page, $totalPages);

		$offset = ($page - 1) * $perPage;


		// Fetch filtered courses
		$sql = "
		    SELECT
		        course_id AS id,
		        title,
		        description,
		        image_path AS image,
		        level,
		        duration_weeks AS duration,
		        rating
		    FROM wp_course
		    " . $whereSql . "
		    ORDER BY course_id ASC
		    LIMIT :limit OFFSET :offset
		";

		$stmt = $pdo->prepare($sql);

		foreach ($params as $key => $value) {
		    $stmt->bindValue(':' . $key, $value);
		}

		$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
		$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

		$stmt->execute();

		$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
		

	// Get AI resources with their related course names
	// Get AI resources from the database
			$sql = "SELECT
			            ai_id AS id,
			            course_id,
			            title,
			            image_path AS image,
			            rating,
			            review_count,
			            plan_type AS type
			        FROM wp_ai_resource
			        ORDER BY ai_id ASC";

			$stmt = $pdo->prepare($sql);
			$stmt->execute();

			$aiResources = $stmt->fetchAll(PDO::FETCH_ASSOC);




		// Get course resources with course and resource type details
		$sql = "SELECT
		            cr.resource_id AS id,
		            cr.course_id,
		            cr.title AS resource_title,
		            cr.minutes,
		            cr.image_path AS image,
		            c.title AS course_title,
		            c.level AS course_level,
		            c.rating AS course_rating,
		            rt.type_name AS type_name,
		            rt.icon AS type_icon
		        FROM wp_course_resource cr
		        INNER JOIN wp_course c
		            ON cr.course_id = c.course_id
		        INNER JOIN wp_resource_type rt
		            ON cr.type_id = rt.type_id
		        ORDER BY cr.resource_id ASC";

		$stmt = $pdo->prepare($sql);
		$stmt->execute();

		$courseResources = $stmt->fetchAll(PDO::FETCH_ASSOC);
		$resourceCourseIds = array_unique(
	    array_column($courseResources, 'course_id'));

		$courseNames = array_column($allCourses, "title", "id");
		$courseLevels = array_column($allCourses, "level", "id");

		$beginnerCourses = getCourseByLevel($allCourses, "Beginner");
		$coursesSummaries = getCourseSummaries($allCourses);
		$totalWeeks = getTotalWeeks($allCourses);


	

	?>




	<header class="site-header">
		<nav class="navigation">
			<a href="#" class="logo"><b>Lumen Learn</b></a>

		<form class="search" method="GET" action="index.php">

		    <input
		        type="search"
		        name="q"
		        placeholder="Search courses..."
		        class="search-input"
		        value="<?= htmlspecialchars($search) ?>"
		    >

		    <select name="level" class="search-filter">
		        <option value="">All Levels</option>

		        <option value="Beginner" <?= $level === 'Beginner' ? 'selected' : '' ?>>
		            Beginner
		        </option>

		        <option value="Intermediate" <?= $level === 'Intermediate' ? 'selected' : '' ?>>
		            Intermediate
		        </option>

		        <option value="Advanced" <?= $level === 'Advanced' ? 'selected' : '' ?>>
		            Advanced
		        </option>
		    </select>

		    <button type="submit" class="search-btn">Search</button>

		</form>

			<span class="register">
				<b class="login">Login</b>
				<button  class="signup-btn"><b>Signup</b></button>
			</span>
			
		</nav>

			<ul class="nav-links">
				<li><a href="#home" class="home">Home</a></li>
				<li><a href="#courses" class="course">Courses</a></li>
				<li><a href="#course-resources" class="course">Resources</a></li>
				<li><a href="#resources" class="ai">AI resources</a></li>
				<li><a href="#tutorials" class="tutorials">Tutorials</a></li>
				<li><a href="#about" class="about">About Us</a></li>
			</ul>



	</header>

	<main class="hero">


	<section class="hero-content">


		<div class="hero-figure">
        	<h1>Learn the skills behind modern software and AI.</h1>
			<p>Courses, step-by-step tutorials, videos and study guides in one place.</p>

			<button class="browse-btn">Browse courses</button> 
	    	<button class="video-btn">Watch a 10-second intro</button>
      	</div>



	    <figure class="hero-figure">
	    	<img src="Images/learn.png"
	    		alt="code_image">
	    </figure>

	</section>

			<!-- courses -->
	<section class="courses-container" id="courses">

		<div class="courses-head">
			<h5 class="featured">Featured courses</h5>
			<figcaption class="des">Explore our range of courses, designed to help you develop new skills, gain practical knowledge, and enhance your learning experience.</figcaption>
		</div>

		<?php if (!$courses): ?>
			<p>No records found.</p>
		<?php else: ?>

			<?php
				// first course = wide featured card, the rest go in the 3-column grid
				$featuredCourse = $courses[0];
				$otherCourses   = array_slice($courses, 1);
			?>

		<div class="courses-grid">

			<!-- featured course -->
			<article class="html-card">
				<img src="<?= htmlspecialchars($featuredCourse['image']) ?>"
					 alt="<?= htmlspecialchars($featuredCourse['title']) ?>"
					 class="html-img">

				<div class="card-body">
					<h1><?= htmlspecialchars($featuredCourse['title']) ?></h1>
					<p><?= htmlspecialchars($featuredCourse['description']) ?></p>

					<ul class="course-meta">
						<li><i class="fa-solid fa-signal"></i> <?= htmlspecialchars($featuredCourse['level']) ?></li>
						<li><i class="fa-regular fa-clock"></i> <?= htmlspecialchars(formatDuration((int) $featuredCourse['duration'])) ?></li>
						<li><i class="fa-solid fa-star"></i> <?= htmlspecialchars((string) $featuredCourse['rating']) ?> rating</li>
					</ul>

					<button class="start-course-btn">Start course</button>
				</div>
			</article>

			<!-- other courses -->
			<div class="other-card-container">

				<?php foreach ($otherCourses as $course): ?>

					<article class="other-card">

						<img src="<?= htmlspecialchars($course['image']) ?>"
							 alt="<?= htmlspecialchars($course['title']) ?>">

						<div class="card-body">

							<h2><?= htmlspecialchars($course['title']) ?></h2>

							<p><?= htmlspecialchars($course['description']) ?></p>

							<ul class="course-meta">
								<li>
									<i class="fa-solid fa-signal"></i>
									<?= htmlspecialchars($course['level']) ?>
								</li>

								<li>
									<i class="fa-solid fa-clock"></i>
									<?= htmlspecialchars(formatDuration((int) $course['duration'])) ?>
								</li>

								<li>
									<i class="fa-solid fa-star"></i>
									<?= htmlspecialchars((string) $course['rating']) ?>
								</li>
							</ul>

							<button class="start-course-btn">View course</button>

						</div>

					</article>

				<?php endforeach; ?>

			</div>

		</div>

		<!-- Course Pagination -->
			<?php if ($totalPages > 1): ?>

			    <div class="pagination">

			        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

			            <?php
			                $linkParams = ['page' => $i];

			                if ($search !== '') {
			                    $linkParams['q'] = $search;
			                }

			                if ($level !== '') {
			                    $linkParams['level'] = $level;
			                }

			                $url = 'index.php?' . http_build_query($linkParams);
			            ?>

			            <a href="<?= htmlspecialchars($url) ?>"
			               class="<?= $i === $page ? 'active' : '' ?>">
			                <?= $i ?>
			            </a>

			        <?php endfor; ?>

			    </div>

			<?php endif; ?>


		<?php endif; ?>

			<!-- course sumamries -->
			<div class="course-overview">

				<section class="beginner">
					<h2 class="hd"><i class="fa-solid fa-signal"></i> Beginner Courses</h2>
					<ul>
						<?php foreach ($beginnerCourses as $course): ?>
							<li><?= $course["title"] ?></li>
						<?php endforeach; ?>
					</ul>
				</section>

				<section class="summaries">
					<h2 class="hd"><i class="fa-solid fa-list"></i> Course Summaries</h2>
					<ul>
						<?php foreach ($coursesSummaries as $summary): ?>
							<li><?= $summary; ?></li>
						<?php endforeach; ?>
					</ul>
				</section>

				<section class="total">
					<h2 class="hd"><i class="fa-regular fa-clock"></i> Total Course Duration</h2>
					<span>
						<p><?= $totalWeeks; ?></p>
						<small class="weeks">weeks</small>
					</span>


				</section>

			</div>
		
	</section>


<!-- Course resources -->

<section class="cr-section" id="course-resources">

    <div class="cr-head">
        <p class="cr-eyebrow">Learn by doing</p>
        <h2>Resources for every course</h2>
        <p class="cr-sub">
            Cheat sheets, labs, videos and AI tutors linked to the course you are studying.
        </p>
    </div>


    <!-- Course tabs -->

    <div class="cr-tabs" role="tablist">

        <button class="cr-tab active" data-filter="all" role="tab">
            All
        </button>

        <?php foreach ($resourceCourseIds as $cid): ?>

            <button
                class="cr-tab"
                data-filter="<?= htmlspecialchars((string)$cid) ?>"
                role="tab"
            >
                <?= htmlspecialchars($courseNames[$cid] ?? '') ?>
            </button>

        <?php endforeach; ?>

		 <a href="add.php" class="add-btn">
		    <i class="fa-solid fa-add"></i> Add
		</a>

    </div>


    <!-- Resource cards -->

    <div class="cr-grid">

        <?php if (empty($courseResources)): ?>

            <p>No records found.</p>

        <?php endif; ?>


        <?php foreach ($courseResources as $res): ?>

		<div class="cr-card"
		     data-course="<?= htmlspecialchars((string)$res['course_id']) ?>">

                <div class="cr-thumb">

                    <img
                        src="<?= htmlspecialchars($res['image'] ?? '') ?>"
                        alt="<?= htmlspecialchars($res['resource_title']) ?>"
                    >

                </div>


                <div class="cr-body">

                    <div class="cr-top">

                        <span class="cr-course">

                            <i class="fa-solid fa-book-open" aria-hidden="true"></i>

                            <?= htmlspecialchars($res['course_title']) ?>

                        </span>


                        <span class="cr-rating">

                            <i class="fa-solid fa-star" aria-hidden="true"></i>

                            <span class="cr-sr">Course rating </span>

                            <?= htmlspecialchars((string)$res['course_rating']) ?>

                        </span>

                    </div>


                    <h3>
                        <?= htmlspecialchars($res['resource_title']) ?>
                    </h3>


                    <div class="cr-meta">

                        <span class="cr-chips">

                            <span>
                                <i class="fa-solid <?= htmlspecialchars($res['type_icon']) ?>"
                                   aria-hidden="true"></i>

                                <?= htmlspecialchars($res['type_name']) ?>
                            </span>


                            <span>
                                <i class="fa-solid fa-signal" aria-hidden="true"></i>

                                <?= htmlspecialchars($res['course_level']) ?>
                            </span>


                            <span>
                                <i class="fa-regular fa-clock" aria-hidden="true"></i>

                                <?= htmlspecialchars((string)$res['minutes']) ?> min
                            </span>

                        </span>

                    </div>

                    <div class="resource-actions">

			    <!-- Edit -->
			    <a href="edit.php?id=<?= $res['id'] ?>" class="edit-btn">
			        <i class="fa-solid fa-pen"></i> Edit
			    </a>

			    <!-- Delete -->
			    <a href="delete.php?id=<?= $res['id'] ?>"
			       class="delete-btn"
			       onclick="return confirm('Are you sure you want to delete this resource?')">
			        <i class="fa-solid fa-trash"></i> Delete
			    </a>

			</div>

                </div>

            </div>


        <?php endforeach; ?>

    </div>

</section>


<!-- AI Resources Section -->

<section class="AI-container" id="resources">

    <!-- Left introduction -->
    <div class="AI-intro">

        <h2>Introducing AI skills your changing role demands</h2>

        <p>Build the AI skills your changing role demands.</p>

        <h4>Find your AI series <i class="fa-solid fa-arrow-right"></i></h4>

    </div>


    <!-- Right AI cards -->
    <div class="AI-cards">

        <?php if (!$aiResources): ?>
            <p>No AI resources found.</p>
        <?php endif; ?>

        <?php foreach ($aiResources as $resource): ?>

            <figure class="card-AI">

                <img
                    src="<?= htmlspecialchars($resource['image']) ?>"
                    alt="<?= htmlspecialchars($resource['title']) ?>"
                    class="AI_img"
                >

                <h4><?= htmlspecialchars($resource['title']) ?></h4>

                <span>
                    <i class="fa-solid fa-star"></i>
                    <p>
                        <?= htmlspecialchars((string) $resource['rating']) ?>
                        (<?= number_format((int) $resource['review_count']) ?>)
                        <?= htmlspecialchars($resource['type']) ?>
                    </p>
                </span>



            </figure>

        <?php endforeach; ?>

    </div>

</section>







	<!-- Tutorial Video and Audio -->

	<section class="video-tutorial" id="tutorials">

	    <div class="video-content">
	        <h1>Tutorial</h1>
	        <p>
	            Watch this HTML tutorial to learn the basics of HTML,
	            including how to structure web pages using elements and tags.
	        </p>
	    </div>

	    <!-- Video Player -->
	    <video controls>
	        <source src="Images/vd.mp4" type="video/mp4">
	        	Your browser does not support video tag.
	    </video>

	    <p class="caption">
	        A short animation showing how code on the left becomes a page on the right.
	    </p>

	    <!-- Audio Player -->
	    <div class="audio-content">
	        <h3>Listen to the Audio Tutorial</h3>

	        <audio controls>
	            <source src="Images/sound.mp3" type="audio/mpeg">
	            	Your browser does not support audio tag.
	        </audio>
	    </div>

	</section>



 


	</main>




<footer id="about" >
	

	<p class="f_logo">Lumen Learn</p>

	<p class="f-text">Lumen Learn is a student learning resource platform that provides accessible learning materials, courses, and resources to help students gain knowledge, develop skills, and grow academically.</p>

	<p class="copy">&copy; 2026 	Lumen Learn. All right reserved.</p>

</footer>


	
	
	<script>
		// Course resources: filter cards by course tab
		const tabs = document.querySelectorAll(".cr-tab");
		const cards = document.querySelectorAll(".cr-card");

		tabs.forEach(tab => {
			tab.addEventListener("click", () => {
				tabs.forEach(t => t.classList.remove("active"));
				tab.classList.add("active");
				cards.forEach(card => {
					const show = tab.dataset.filter === "all" || card.dataset.course === tab.dataset.filter;
					card.hidden = !show;
				});
			});
		});
	</script>

</body>

</html>