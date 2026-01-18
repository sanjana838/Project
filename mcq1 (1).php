<?php
session_start();

// Database connection
$servername = "localhost";
$db_username = "root";
$db_password = "";
$dbname = "project";
$conn = new mysqli($servername, $db_username, $db_password, $dbname, 3306);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to extract text from PDF
require 'vendor/autoload.php'; // Ensure you have installed "smalot/pdfparser" via Composer
use Smalot\PdfParser\Parser;

function extractMCQsFromPDF($filePath)
{
    $parser = new Parser();
    $pdf = $parser->parseFile($filePath);
    $text = $pdf->getText();

    $mcqs = [];
    $pattern = '/(.*?)\nA\.\s*(.*?)\nB\.\s*(.*?)\nC\.\s*(.*?)\nD\.\s*(.*?)\n/s';

    preg_match_all($pattern, $text, $matches, PREG_SET_ORDER);

    foreach ($matches as $match) {
        $mcqs[] = [
            'question' => trim($match[1]),
            'optionA'  => trim($match[2]),
            'optionB'  => trim($match[3]),
            'optionC'  => trim($match[4]),
            'optionD'  => trim($match[5]),
        ];
    }

    return $mcqs;
}

if (isset($_POST['upload'])) {
    if ($_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
        $pdf_tmp = $_FILES['pdf_file']['tmp_name'];
        $mcqs = extractMCQsFromPDF($pdf_tmp);

        if (!empty($mcqs)) {
            $stmt = $conn->prepare("INSERT INTO mcq (question, optionA, optionB, optionC, optionD) VALUES (?, ?, ?, ?, ?)");

            foreach ($mcqs as $mcq) {
                $stmt->bind_param("sssss", $mcq['question'], $mcq['optionA'], $mcq['optionB'], $mcq['optionC'], $mcq['optionD']);
                $stmt->execute();
            }

            echo "<script>alert('MCQs uploaded successfully!');</script>";
        } else {
            echo "<script>alert('No valid MCQs found in the PDF.');</script>";
        }
    } else {
        echo "<script>alert('Error uploading file.');</script>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload MCQs PDF</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Upload MCQs PDF</h2>
        <form action="" method="post" enctype="multipart/form-data" class="text-center">
            <input type="file" name="pdf_file" accept="application/pdf" class="form-control mb-3" required>
            <button type="submit" name="upload" class="btn btn-primary">Upload PDF</button>
        </form>
    </div>
</body>
</html>
