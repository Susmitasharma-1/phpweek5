<?php
// --- Format Name ---
function formatName($name) {
    return ucwords(trim($name));
}

// --- Validate Email ---
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// --- Clean Skills (comma-separated) ---
function cleanSkills($string) {
    $skills = explode(',', $string);
    return array_map('trim', $skills);
}

// --- Save Student Details ---
function saveStudent($name, $email, $skillsArray) {
    $data = $name . '|' . $email . '|' . implode(',', $skillsArray) . "\n";
    $file = __DIR__ . '/students.txt'; // absolute path

    if (!is_writable(__DIR__)) {
        throw new Exception('Cannot write in this folder.');
    }

    file_put_contents($file, $data, FILE_APPEND);
}

// --- Upload Portfolio File ---
function uploadPortfolioFile($file) {
    $allowed = ['pdf', 'jpg', 'png'];
    $maxSize = 2 * 1024 * 1024; // 2MB

    if ($file['size'] > $maxSize) {
        throw new Exception('File size exceeds 2MB');
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        throw new Exception('Invalid file type (allowed: pdf, jpg, png)');
    }

    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if (!is_writable($uploadDir)) {
        throw new Exception('Uploads folder is not writable');
    }

    $newName = 'portfolio_' . time() . '.' . $ext;
    $targetPath = $uploadDir . '/' . $newName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        throw new Exception('Failed to move uploaded file.');
    }
}
?>
