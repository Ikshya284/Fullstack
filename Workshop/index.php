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





		$resources = [

			[
		        "title" => "AI Engineering: Using Coding Agents",
		        "image" => "Images/AI.png",
		        "alt" => "AI_image",
		        "rating" => "4.6 (1K)",
		        "type" => "Learning Plan"
			],

			[
		        "title" => "AI for Data Analytics",
		        "image" => "Images/AI_2.png",
		        "alt" => "AI_image",
		        "rating" => "4.6 (1K)",
		        "type" => "Learning Plan"
			],


			[
		        "title" => "AI for Project Management",
		        "image" => "Images/AI_2.png",
		        "alt" => "AI_image",
		        "rating" => "4.6 (1K)",
		        "type" => "Learning Plan"
			],


			[
		        "title" => "AI for Digital Marketing",
		        "image" => "Images/AI_2.png",
		        "alt" => "AI_image",
		        "rating" => "4.6 (1K)",
		        "type" => "Learning Plan"
			]

		];

	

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

<!-- 
	    <div class="hero-stats">
	        <span>
	            <b>8</b>
	            <p>Courses</p>
	        </span>

	        <span>
	            <b>40+</b>
	            <p>Tutorials</p>
	        </span>

	        <span>
	            <b>Free</b>
	            <p>For enrolled students</p>
	        </span> -->
	    <!-- </div> -->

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

	<!-- AI resources -->

	    <section class="AI-container" id="resources">

	    	<div class="AI-intro">

				<h2>Introducing AI skills your changing role demands</h2>
	    		<p>Build the AI skills your changing role demands.</p>
	    		<h4>Find your AI series <i class="fa-solid fa-arrow-right-long"></i> </h4>

	    	</div>
	    	
	    	

	    	<div class="AI-cards" >
	    		

		    	<?php foreach($resources as $resource): ?>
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


	
	
</body>

</html>



