<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 350px;
        }
        .login-container h2 {
            margin-bottom: 20px;
        }
        .login-container input {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Student Login</h2>
        <form action="" method="post">
            <input type="text" name="username" class="form-control" placeholder="Username" required>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <button type="submit" name="login" class="btn btn-dark w-100">Login</button>
        </form>
        <p class="mt-3">Don't have an account? <a href="#">Sign Up</a></p>
    </div>

    <?php
    session_start();

    if (isset($_POST['login'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $servername = "localhost";
        $db_username = "root";
        $db_password = "";
        $dbname = "project1";

        $conn = new mysqli($servername, $db_username, $db_password, $dbname, 3307);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Check if user exists in user6 table
        $stmt = $conn->prepare("SELECT * FROM user6 WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            if ($password === $user['password']) {
                $_SESSION['username'] = $username;

                // ✅ Check if the user exists in scores table
                $checkUser = $conn->prepare("SELECT * FROM score WHERE username = ?");
                $checkUser->bind_param("s", $username);
                $checkUser->execute();
                $scoreResult = $checkUser->get_result();

                if ($scoreResult->num_rows > 0) {
                    // ✅ Update attendance if user exists in scores
                    $updateAttendance = $conn->prepare("UPDATE score SET attendance = 'Present' WHERE username = ?");
                    $updateAttendance->bind_param("s", $username);
                    $updateAttendance->execute();
                } else {
                    // ✅ Insert new record if user doesn't exist in scores
                    $insertUser = $conn->prepare("INSERT INTO score (username, marks, attendance) VALUES (?, 0, 'Present')");
                    $insertUser->bind_param("s", $username);
                    $insertUser->execute();
                }

                // Redirect to student home page after successful login
                header("Location: studenthome.php");
                exit();
            } else {
                echo "<script>alert('Invalid password.');</script>";
            }
        } else {
            echo "<script>alert('Username not found.');</script>";
        }

        $stmt->close();
        $conn->close();
    }
    ?>
</body>
</html>
