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

require_once 'functions.php';
require_once 'functions.php';

		$courses = [


			[
			
		        "id" => 2,
		        "title" => "CSS Fundamentals",
		        "description" => "Discover how to style websites using CSS. Learn selectors, colors, typography, box model, Flexbox, CSS Grid and responsive web design.",
		        "image" => "Images/css.jpeg",
		        "alt" => "css_image",
		        "level" => "Beginner",
		        "duration" => "4",
		        "rating" => "4.9",
		        "button" => "View course"

			],

			[
			        "id" => 3,
		        "title" => "JavaScript Programming",
		        "description" => "Learn how to make websites interactive using JavaScript. Explore variables, functions, conditions, loops, arrays, objects and DOM manipulation.",
		        "image" => "Images/js.jpeg",
		        "alt" => "js_image",
		        "level" => "Intermediate",
		        "duration" => "6",
		        "rating" => "4.2",
		        "button" => "View course"

			],



			[
			
		        "id" => 4,
		        "title" => "PhP Development",
		        "description" => "Learn server-side programming using PHP. Explore variables, arrays, functions, forms, validation, sessions, database connectivity and dynamic web development.",
		        "image" => "Images/php.jpeg",
		        "alt" => "php_image",
		        "level" => "Intermediate",
		        "duration" => "6",
		        "rating" => "4.4",
		        "button" => "View course"

			],


			[
			
		        "id" => 5,
		        "title" => "React Development",
		        "description" => "Learn frontend development using React. Explore components, props, state, hooks, events, conditional rendering and reusable user interfaces.",
		        "image" => "Images/react.jpeg",
		        "alt" => "react_image",
		        "level" => "Advanced",
		        "duration" => "8",
		        "rating" => "4.6",
		        "button" => "View course"

			],


				[
			
		        "id" => 6,
		        "title" => "Node.js and Express",
		        "description" => "Learn backend development using Node.js and Express. Explore servers, routing, middleware, APIs, requests, responses and application development.",
		        "image" => "Images/node.jpeg",
		        "alt" => "node_image",
		        "level" => "Advanced",
		        "duration" => "7",
		        "rating" => "4.2",
		        "button" => "View course"

			],



			[
			
		        "id" => 7,
		        "title" => "Database and SQL",
		        "description" => "Learn database management using SQL. Explore tables, queries, relationships, joins, filtering, sorting, data manipulation and database design.",
		        "image" => "Images/database.jpeg",
		        "alt" => "sql_image",
		        "level" => "Beginner",
		        "duration" => "4",
		        "rating" => "4.8",
		        "button" => "View course"

			]

		];





		/* ---- AI series: each one can point to a course through course_id (NULL = general track) ---- */
		$aiResources = [

			[
		        "id" => 1,
		        "course_id" => 3,
		        "title" => "AI Engineering: Using Coding Agents",
		        "image" => "Images/AI.png",
		        "alt" => "AI_image",
		        "rating" => "4.6 (1K)",
		        "type" => "Learning Plan"
			],

			[
		        "id" => 2,
		        "course_id" => 7,
		        "title" => "AI for Data Analytics",
		        "image" => "Images/AI_2.png",
		        "alt" => "AI_image",
		        "rating" => "4.6 (1K)",
		        "type" => "Learning Plan"
			],

			[
		        "id" => 3,
		        "course_id" => null,
		        "title" => "AI for Project Management",
		        "image" => "Images/AI_2.png",
		        "alt" => "AI_image",
		        "rating" => "4.6 (1K)",
		        "type" => "Learning Plan"
			],

			[
		        "id" => 4,
		        "course_id" => null,
		        "title" => "AI for Digital Marketing",
		        "image" => "Images/AI_2.png",
		        "alt" => "AI_image",
		        "rating" => "4.6 (1K)",
		        "type" => "Learning Plan"
			]

		];

		$images = [
			[
			"id" => 1,
			"image" => "Images/html_cheatsheet.png"
			],

			[
			"id" => 2,
			"image" => "Images/css_fundamentals.jpg"
			],

			[
			"id" => 3,
			"image" => "Images/js_programming.jpg"
			],

			[
			"id" => 4,
			"image" => "Images/js_dom.jpg"
			],

			[
			"id" => 5,
			"image" => "Images/php_form.jpg"
			],

			[
			"id" => 6,
			"image" => "Images/react_prop.jpg"
			],

			[
			"id" => 7,
			"image" => "Images/sql_joins.jpg"
			],

			[
			"id" => 8,
			"image" => "Images/sql_query.jpg"
			]
		];


		/* Course lookup (id => title). HTML Foundations is the featured card above, id 1 */
		$courseNames = array_column($courses, "title", "id") + [1 => "HTML Foundations"];
		$courseLevels = array_column($courses, "level", "id") + [1 => "Beginner"];


		/* Resource types (kept separate so the name/icon is not repeated on every resource)*/
		$resourceTypes = [
			1 => ["name" => "Video",        "icon" => "fa-circle-play"],
			2 => ["name" => "Cheat sheet",  "icon" => "fa-file-lines"],
			3 => ["name" => "Practice lab", "icon" => "fa-flask"],
			4 => ["name" => "AI tutor",     "icon" => "fa-robot"]
		];


		/* Course resources: course_id links each resource to its course, type_id to its type */
		$courseResources = [
			["id" => 1, "course_id" => 1, "type_id" => 2, "title" => "HTML Tags Cheat Sheet",         "minutes" => 10],
			["id" => 2, "course_id" => 2, "type_id" => 3, "title" => "Style a Landing Page",          "minutes" => 45],
			["id" => 3, "course_id" => 3, "type_id" => 4, "title" => "AI Debugging Assistant",        "minutes" => 20],
			["id" => 4, "course_id" => 3, "type_id" => 3, "title" => "DOM Manipulation Practice",     "minutes" => 30],
			["id" => 5, "course_id" => 4, "type_id" => 3, "title" => "PHP Forms and Validation Lab",  "minutes" => 40],
			["id" => 6, "course_id" => 5, "type_id" => 1, "title" => "Components and Props Walkthrough", "minutes" => 25],
			["id" => 7, "course_id" => 7, "type_id" => 1, "title" => "SQL Joins Explained",           "minutes" => 15],
			["id" => 8, "course_id" => 7, "type_id" => 4, "title" => "AI SQL Query Helper",           "minutes" => 20]
		];

		/* tabs only for courses that actually have resources */
		$resourceCourseIds = array_values(array_unique(array_column($courseResources, "course_id")));

		$beginnerCourses = getCourseByLevel($courses, "Beginner");
		$coursesSummaries = getCourseSummaries($courses);
		$totalWeeks = getTotalWeeks($courses);

	

	?>




	<header class="site-header">
		<nav class="navigation">
			<a href="#" class="logo"><b>Lumen Learn</b></a>

			<form class="search">

				<input type="search" placeholder="Search courses, tutorials and topics" class="search-input">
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


				<!-- Courses -->
	   	
	<section class="courses-container" id="courses">
		<div class="courses-head">
			<h5 class="featured">Featured courses</h5>
			<figcaption class="des">Explore our range of courses, designed to help you develop new skills, gain practical knowledge, and enhance your learning experience.</figcaption>
		</div>

		<div class="courses-grid">


			<article class="html-card">
				<img src="Images/html.jpeg" alt="html_image" class="html-img">
				<div class="card-body">
					<h1>HTML Foundations</h1>
					<p>Learn how web pages are structured: headings, lists, links, images, forms and semantic elements. No experience needed.</p>
					<ul class="course-meta">
						<li><i class="fa-solid fa-signal"></i> Beginner</li>
						<li><i class="fa-regular fa-clock"></i> 3 weeks</li>
						<li><i class="fa-solid fa-star"></i> 4.8 rating</li>
					</ul>
					<button class="start-course-btn">Start course</button>
				</div>
			</article>
			
			<?php foreach($courses as $course): ?>

				<article class="other-card">

					<img src= "<?= $course["image"];  ?>"
						 alt = "<?=  $course["alt"]?>">

					<div class="card-body">
						
						<h2> <?= $course["title"]; ?> </h2>

						<p> <?= $course["description"]; ?></p>

						<ul class="course-meta">
							
							<li><i class="fa-solid fa-signal"></i>
								<?= $course["level"]; ?>
							</li>


							<li><i class="fa-solid fa-clock"></i>
								 <?= formatDuration($course["duration"]); ?>
							</li>


							<li><i class="fa-solid fa-star"></i>
								<?= $course["rating"]; ?>
							</li>


						</ul>

						<button class="start-course-btn">
							<?= $course["button"]; ?>
						</button>


					</div>


				</article>

			<?php endforeach; ?>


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

		<?php
			/* thumbnail + rating of each resource's course (same idea as $courseNames; HTML Foundations is the featured card, id 1) */
			$crImages  = array_column($images, "image",  "id") + [1 => "Images/html_cheatsheet.png"];
			$crRatings = array_column($courses, "rating", "id") + [1 => "4.8"];
		?>

		<div class="cr-head">
			<p class="cr-eyebrow">Learn by doing</p>
			<h2>Resources for every course</h2>
			<p class="cr-sub">Cheat sheets, labs, videos and AI tutors linked to the course you are studying.</p>
		</div>

		<div class="cr-tabs" role="tablist">
			<button class="cr-tab active" data-filter="all" role="tab">All</button>
			<?php foreach ($resourceCourseIds as $cid): ?>
				<button class="cr-tab" data-filter="<?= $cid ?>" role="tab"><?= $courseNames[$cid] ?></button>
			<?php endforeach; ?>
		</div>

		<div class="cr-grid">
			<?php foreach ($courseResources as $res): ?>
				<?php $type = $resourceTypes[$res["type_id"]]; ?>
				<a href="#" class="cr-card" data-course="<?= $res["course_id"] ?>">
					<div class="cr-thumb">
						<img src="<?= $crImages[$res["id"]] ?>" alt="">
					</div>
					<div class="cr-body">
						<div class="cr-top">
							<span class="cr-course"><i class="fa-solid fa-book-open" aria-hidden="true"></i> <?= $courseNames[$res["course_id"]] ?></span>
							<span class="cr-rating"><i class="fa-solid fa-star" aria-hidden="true"></i> <span class="cr-sr">Course rating </span><?= $crRatings[$res["course_id"]] ?></span>
						</div>
						<h3><?= $res["title"] ?></h3>
						<div class="cr-meta">
							<span class="cr-chips">
								<span><i class="fa-solid <?= $type["icon"] ?>" aria-hidden="true"></i> <?= $type["name"] ?></span>
								<span><i class="fa-solid fa-signal" aria-hidden="true"></i> <?= $courseLevels[$res["course_id"]] ?></span>
								<span><i class="fa-regular fa-clock" aria-hidden="true"></i> <?= $res["minutes"] ?> min</span>
							</span>
						</div>
					</div>
				</a>
			<?php endforeach; ?>
		</div>

	</section>

	<!-- AI resources -->

	    <section class="AI-container" id="resources">

	    	<div class="AI-intro">

				<h2>Introducing AI skills your changing role demands</h2>
	    		<p>Build the AI skills your changing role demands.</p>
	    		<h4>Find your AI series <i class="fa-solid fa-arrow-right-long"></i> </h4>

	    	</div>
	    	
	    	

	    	<div class="AI-cards" >
	    		

		    	<?php foreach($aiResources as $resource): ?>
		    		<figure class="card-AI">
		    			
		    			<img src="<?= $resource["image"]; ?>" 
		    				 alt="<?= $resource["alt"];?>"
		    				 class="AI_img" 
		    				 >

		    			<h4><?= $resource["title"]?></h4>

		    			<span>
		    				<i class="fa-solid fa-star"></i>
		    				<p><?= $resource["rating"] ?> <?= $resource["type"]?></p>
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



