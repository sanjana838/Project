<?php
$conn = new mysqli("localhost", "root", "", "project1",3306);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch questions
$sql = "SELECT id, question, optionA, optionB, optionC, optionD FROM mcq ";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Exam</title>
</head>
<body>
    <h2>Online Exam</h2>
    <form action="submit_exam.php" method="POST">
        <?php
        $index = 1;
        while ($row = $result->fetch_assoc()) {
            echo "<p><b>{$index}. {$row['question']}</b></p>";
            echo "<input type='hidden' name='question_ids[]' value='{$row['id']}'>";
            echo "<label><input type='radio' name='answer[{$row['id']}]' value='A'> {$row['optionA']}</label><br>";
            echo "<label><input type='radio' name='answer[{$row['id']}]' value='B'> {$row['optionB']}</label><br>";
            echo "<label><input type='radio' name='answer[{$row['id']}]' value='C'> {$row['optionC']}</label><br>";
            echo "<label><input type='radio' name='answer[{$row['id']}]' value='D'> {$row['optionD']}</label><br><br>";
            $index++;
        }
        ?>
        <input type="submit" value="Submit Exam">
    </form>
</body>
</html>

<?php $conn->close(); ?>
