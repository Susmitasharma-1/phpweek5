<?php
include 'header.php';
require 'functions.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        uploadPortfolioFile($_FILES['portfolio']);
        $msg = '✅ File uploaded successfully!';
    } catch (Exception $e) {
        $msg = '❌ ' . $e->getMessage();
    }
}
?>

<h2>Upload Portfolio File</h2>
<p style="color:blue;"> <?= $msg ?> </p>

<form method="post" enctype="multipart/form-data">
    <label>Select File:</label>
    <input type="file" name="portfolio" required><br><br>
    <button type="submit">Upload</button>
</form>

<?php include 'footer.php'; ?>
