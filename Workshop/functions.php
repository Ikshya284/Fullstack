<?php


		//functions to format the duration

		function formatDuration($weeks) {
		    return $weeks === 1 ? "1 week" : $weeks . " weeks";
		}


		//function to get the courses by level
		function getCourseByLevel($courses, $level) {

			return array_filter(
				$courses,
				fn($course) => $course["level"] === $level
			);

		}


		//function  to get course summaries
		function getCourseSummaries($courses) {
			return array_map(

				fn($course) => $course["title"] . "(" . formatDuration((int) $course["duration"]) . ")",

				$courses
			);

		}


		//function to calculate the total course weeks
		function getTotalWeeks($courses) {

			return array_reduce(

				$courses,
				fn($total, $course) => $total + (int) $course["duration"], 0
			);

		}






?>