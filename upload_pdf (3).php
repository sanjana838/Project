<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload PDF to Database</title>
</head>
<body>
    <h2>Upload PDF File</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <label for="file">Select PDF file:</label>
        <input type="file" name="file" accept="application/pdf" required>
        <br><br>
        <button type="submit" name="upload">Upload</button>
    </form>

    <h3>Delete All Uploaded Data</h3>
    <form action="" method="post">
        <button type="submit" name="delete_data" onclick="return confirm('Are you sure you want to delete all uploaded data?');">Delete Student Data</button>
    </form>

    <?php
    // Database connection
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "project1";
    $conn = new mysqli($servername, $username, $password, $dbname, 3306); // Change port if needed

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Handle data deletion
    if (isset($_POST['delete_data'])) {
        $deleteQuery = "DELETE FROM user6";
        if ($conn->query($deleteQuery) === TRUE) {
            echo "<script>alert('All uploaded data deleted successfully!');</script>";
        } else {
            echo "<script>alert('Error deleting data: " . $conn->error . "');</script>";
        }
    }

    // Handle PDF upload and data extraction
    if (isset($_POST['upload'])) {
        if (isset($_FILES['file']['tmp_name'])) {
            $filePath = $_FILES['file']['tmp_name'];

            // Path to pdftotext.exe (Update as per your system)
            $pdftotextPath = "C:\\Users\\prati\\Downloads\\Release-24.08.0-0\\poppler-24.08.0\\Library\\bin\\pdftotext.exe";

            if (!file_exists($pdftotextPath)) {
                echo "Error: pdftotext.exe not found.";
                exit;
            }

            // Extract text from PDF
            $outputTextFile = "output.txt";
            $command = "\"$pdftotextPath\" -layout " . escapeshellarg($filePath) . " " . escapeshellarg($outputTextFile);
            exec($command, $output, $return_var);

            if ($return_var === 0) {
                // Read extracted text
                $text = file_get_contents($outputTextFile);
                $rows = explode("\n", $text); // Split by new line

                foreach ($rows as $row) {
                    $columns = preg_split('/\s{2,}/', trim($row)); // Split by multiple spaces

                    // Ensure correct number of columns
                    if (count($columns) >= 3) {
                        $username = trim($columns[0]);
                        $password = trim($columns[1]);
                        $email = trim($columns[2]);

                        // Insert data into the database
                        $stmt = $conn->prepare("INSERT INTO user6 (username, password, email) VALUES (?, ?, ?)");
                        $stmt->bind_param("sss", $username, $password, $email);
                        if (!$stmt->execute()) {
                            echo "Error inserting data: " . $stmt->error;
                        }
                    }
                }
                echo "<script>alert('Data has been successfully uploaded.');</script>";
            } else {
                echo "<script>alert('Error extracting text from PDF.');</script>";
            }
        } else {
            echo "<script>alert('Please upload a valid PDF file.');</script>";
        }
    }

    $conn->close();
    ?>
</body>
</html>
