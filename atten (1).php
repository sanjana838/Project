<?php
session_start();
$conn = new mysqli("localhost", "root", "", "project1",3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the student's username (Assuming logged in)
$username = $_SESSION['username'];

// Fetch all questions
$sql = "SELECT id, Answer FROM mcq"; // Assuming the `mcq` table has a `Answer` field
$result = $conn->query($sql);

$marks = 0;

while ($row = $result->fetch_assoc()) {
    $question_id = $row['id'];
    $Answer = $row['Answer'];

    // Check if the student selected the correct answer
    if (isset($_POST['answer'][$question_id]) && $_POST['answer'][$question_id] == $Answer) {
        $marks++;
    }
}

// Check if student already has a record in the `scores` table
$sql_check = "SELECT * FROM scores WHERE username = '$username'";
$result_check = $conn->query($sql_check);

if ($result_check->num_rows > 0) {
    // Update the existing record
    $sql_update = "UPDATE scores SET marks = $marks WHERE username = '$username'";
    $conn->query($sql_update);
} else {
    // Insert a new record
    $sql_insert = "INSERT INTO scores (username, marks) VALUES ('$username', $marks)";
    $conn->query($sql_insert);
}

// Redirect to the results page
header("Location: student_results.php");
exit();
?>

