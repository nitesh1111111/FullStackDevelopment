
<?php

// Format course duration
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}


// Get courses by level
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}


// Get course summaries
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
        $courses
    );
}


// Calculate total study weeks
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}

?>
