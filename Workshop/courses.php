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

				$courses = [


			[
			
		        "title" => "CSS Fundamentals",
		        "description" => "Discover how to style websites using CSS. Learn selectors, colors, typography, box model, Flexbox, CSS Grid and responsive web design.",
		        "image" => "Images/css.jpeg",
		        "alt" => "css_image",
		        "level" => "Beginner",
		        "duration" => "4 weeks",
		        "rating" => "4.9",
		        "button" => "View course"

			],

			[
			
		        "title" => "JavaScript Programming",
		        "description" => "Learn how to make websites interactive using JavaScript. Explore variables, functions, conditions, loops, arrays, objects and DOM manipulation.",
		        "image" => "Images/js.jpeg",
		        "alt" => "js_image",
		        "level" => "Intermediate",
		        "duration" => "6 weeks",
		        "rating" => "4.2",
		        "button" => "View course"

			],



			[
			
		        "title" => "PhP Development",
		        "description" => "Learn server-side programming using PHP. Explore variables, arrays, functions, forms, validation, sessions, database connectivity and dynamic web development.",
		        "image" => "Images/php.jpeg",
		        "alt" => "php_image",
		        "level" => "Intermediate",
		        "duration" => "6 weeks",
		        "rating" => "4.4",
		        "button" => "View course"

			],


			[
			
		        "title" => "React Development",
		        "description" => "Learn frontend development using React. Explore components, props, state, hooks, events, conditional rendering and reusable user interfaces.",
		        "image" => "Images/react.jpeg",
		        "alt" => "react_image",
		        "level" => "Advanced",
		        "duration" => "8 weeks",
		        "rating" => "4.6",
		        "button" => "View course"

			],


				[
			
		        "title" => "Node.js and Express",
		        "description" => "Learn backend development using Node.js and Express. Explore servers, routing, middleware, APIs, requests, responses and application development.",
		        "image" => "Images/node.jpeg",
		        "alt" => "node_image",
		        "level" => "Advanced",
		        "duration" => "7 weeks",
		        "rating" => "4.2",
		        "button" => "View course"

			],



			[
			
		        "title" => "Database and SQL",
		        "description" => "Learn database management using SQL. Explore tables, queries, relationships, joins, filtering, sorting, data manipulation and database design.",
		        "image" => "Images/database.jpeg",
		        "alt" => "sql_image",
		        "level" => "Beginner",
		        "duration" => "4 weeks",
		        "rating" => "4.8",
		        "button" => "View course"

			]

		];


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
								<?= $course["duration"]; ?>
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


			<section class="course-summary">

				<h2>Beginner Courses</h2>

				<ul>
						<?php foreach ($beginnerCourses as $course): ?>
							<li><?= $course["title"]?></li>
					<?php endforeach; ?>

				</ul>

			</section>


			<section class="course-summary">
				
				<h2>Course Summaries</h2>

				<ul>
					<?php  foreach ($coursesSummaries as $summary): ?>
						<li> <?= $summary; ?> </li>

					<?php endforeach; ?>
				</ul>

			</section>


			<section class="course-summary">
				
				<h2>Total Course Duration</h2>
				<p><?= $totalWeeks; ?></p>

			</section>


		
	</section>




</body>

</html>