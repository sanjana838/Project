<?php
session_start();
$conn = new mysqli("localhost", "root", "", "project1", 3306);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get logged-in student's username
if (!isset($_SESSION['username'])) {
    die("User not logged in.");
}

$username = $_SESSION['username'];
$score = 0;

// Check if student submitted answers
if (!empty($_POST['answer'])) {
    foreach ($_POST['answer'] as $question_id => $selected_option) {
        // Fetch correct answer from mcq table
        $stmt = $conn->prepare("SELECT answer FROM mcq WHERE id = ?");
        $stmt->bind_param("i", $question_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            if ($row['answer'] == $selected_option) { // Compare answers
                $score++; // Increase score if correct
            }
        }
        $stmt->close();
    }
}

// Update marks in the score table
$updateScore = $conn->prepare("UPDATE score SET marks = ? WHERE username = ?");
$updateScore->bind_param("is", $score, $username);
$updateScore->execute();

// Redirect to student results page
echo "<script>alert('Exam submitted successfully! Your score: $score'); window.location.href='student_result.php';</script>";

$conn->close();
?>
