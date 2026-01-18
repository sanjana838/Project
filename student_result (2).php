<?php
// Database connection
$host = "localhost";
$username = "root";
$password = "";
$database = "project1";

$conn = new mysqli($host, $username, $password, $database,3306);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all students from user6 table
$sql = "SELECT u.username, 
               COALESCE(s.marks, 0) AS marks, 
               COALESCE(s.attendance, 'Absent') AS attendance
        FROM user6 u 
        LEFT JOIN score s ON u.username = s.username";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Results</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            margin: auto;
            padding: 20px;
            background: #fff;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            margin-top: 30px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .back-btn {
            display: block;
            width: 150px;
            text-align: center;
            padding: 10px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px auto;
        }

        .back-btn:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Student Results</h2>
    <table>
        <tr>
            <th>Sr No</th>
            <th>Username</th>
            <th>Marks</th>
            <th>Attendance</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            $sr_no = 1;
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$sr_no}</td>
                        <td>{$row['username']}</td>
                        <td>{$row['marks']}</td>
                        <td>{$row['attendance']}</td>
                      </tr>";
                $sr_no++;
            }
        } else {
            echo "<tr><td colspan='4'>No data available</td></tr>";
        }
        ?>
    </table>
    <a href="admin_dashboard.html" class="back-btn">Back to Dashboard</a>
</div>

</body>
</html>

<?php
$conn->close();
?>