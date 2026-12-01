<?php

// Formats a number as "6 weeks" or "1 week".
function formatDuration($weeks) {
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Keeps only the courses at one level (e.g. "Beginner").
function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["category"]["Level"] === $level
  );
}

// Builds a list of "Title (Length)" text lines.
function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["title"] . " (" . formatDuration($course["category"]["Length"]) . ")",
    $courses
  );
}

// Adds up the length (in weeks) of every course.
function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["category"]["Length"],
    0
  );
}
