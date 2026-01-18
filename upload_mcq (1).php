<?php
require 'vendor/autoload.php';
use Smalot\PdfParser\Parser;

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project1";

$conn = new mysqli($servername, $username, $password, $dbname, 3306);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle MCQ deletion
if (isset($_POST["delete_mcqs"])) {
    $deleteQuery = "DELETE FROM mcq";
    if ($conn->query($deleteQuery) === TRUE) {
        echo "<script>alert('All MCQs deleted successfully!');</script>";
    } else {
        echo "<script>alert('Error deleting MCQs: " . $conn->error . "');</script>";
    }
}

// Handle MCQ upload
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["pdf"])) {
    $file_tmp = $_FILES["pdf"]["tmp_name"];

    if (!file_exists($file_tmp)) {
        die("File upload error.");
    }

    $parser = new Parser();
    $pdf = $parser->parseFile($file_tmp);
    $text = $pdf->getText();

    // Debug: Print the text extracted from the PDF
    echo "<pre>";
    print_r($text);
    echo "</pre>";

    // Updated regex pattern to extract MCQs
    preg_match_all('/Q(\d+)\.\s*(.*?)\n\s*A\)\s*(.*?)\n\s*B\)\s*(.*?)\n\s*C\)\s*(.*?)\n\s*D\)\s*(.*?)\n\s*Answer:\s*(A|B|C|D)/s', $text, $matches, PREG_SET_ORDER);

    if (count($matches) > 0) {
        foreach ($matches as $match) {
            $question = trim($match[2]);
            $optionA = trim($match[3]);
            $optionB = trim($match[4]);
            $optionC = trim($match[5]);
            $optionD = trim($match[6]);
            $answer = trim($match[7]);

            // Insert MCQ into database
            $stmt = $conn->prepare("INSERT INTO mcq (question, optionA, optionB, optionC, optionD, answer) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $question, $optionA, $optionB, $optionC, $optionD, $answer);
            $stmt->execute();
            $stmt->close();
        }
        echo "<script>alert('MCQs uploaded successfully!');</script>";
    } else {
        echo "<script>alert('No valid MCQs found in the PDF.');</script>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload MCQ PDF</title>
</head>
<body>
    <h2>Upload MCQ PDF</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <input type="file" name="pdf" required>
        <button type="submit">Upload</button>
    </form>

    <h3>Delete All MCQs</h3>
    <form action="" method="post">
        <button type="submit" name="delete_mcqs" onclick="return confirm('Are you sure you want to delete all MCQs?');">Delete MCQs</button>
    </form>
</body>
</html>
