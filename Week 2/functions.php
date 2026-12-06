<?php
// functions.php - functions only (no HTML, no data, no page output)

/**
 * Format a number of weeks as text: 1 => "1 week", 6 => "6 weeks".
 */
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

/**
 * Keep only the courses at one level (e.g. "Beginner").
 */
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

/**
 * Build the "Title (Length)" list, e.g. "Web Design (6 weeks)".
 */
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . formatDuration($course["category"]["Length"]) . ")",
        $courses
    );
}

/**
 * Add up the length (in weeks) of all courses.
 */
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}

/**
 * Small helper: escape text before printing it into HTML.
 */
function e($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}
