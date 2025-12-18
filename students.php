<?php
include 'header.php';

$file = __DIR__ . '/students.txt';

if (file_exists($file)) {
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    if (count($lines) > 0) {
        foreach ($lines as $line) {
            list($name, $email, $skills) = explode('|', trim($line));
            $skillsArray = explode(',', $skills);

            echo "<h3>$name</h3>";
            echo "<b>Email:</b> $email<br>";
            echo "<b>Skills:</b><ul>";
            foreach ($skillsArray as $skill) {
                echo "<li>$skill</li>";
            }
            echo "</ul><hr>";
        }
    } else {
        echo "<p>No students found.</p>";
    }
} else {
    echo "<p>No students found.</p>";
}

include 'footer.php';
?>
