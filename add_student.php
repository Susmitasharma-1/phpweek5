<?php
require 'header.php';
require 'functions.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $name = formatName($_POST['name']);
        $email = $_POST['email'];
        $skills = $_POST['skills'];

        if (empty($name) || empty($email) || empty($skills)) {
            throw new Exception("All fields are required");
        }

        if (!validateEmail($email)) {
            throw new Exception("Invalid email format");
        }

        $skillsArray = cleanSkills($skills);
        saveStudent($name, $email, $skillsArray);

        $message = "✅ Student saved successfully!";
    } catch (Exception $e) {
        $message = "❌ Error: " . $e->getMessage();
    }
}
?>

<h2>Add Student</h2>

<form method="post">
    <label>Name:</label> <input type="text" name="name" required><br><br>
    <label>Email:</label> <input type="email" name="email" required><br><br>
    <label>Skills (comma-separated):</label> 
    <input type="text" name="skills" placeholder="e.g. PHP, HTML, CSS" required><br><br>
    <button type="submit">Save</button>
</form>

<p style="color:blue;"><?= $message ?></p>

<?php require 'footer.php'; ?>
