<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f4f4f9;
    }

    .navbar {
      background-color: #333;
      color: white;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px 20px;
    }

    .navbar .title {
      font-size: 18px;
      font-weight: bold;
    }

    .navbar .menu {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .navbar a {
      text-decoration: none;
      color: white;
      padding: 8px 12px;
      font-size: 14px;
      position: relative;
    }

    .navbar a:hover {
      background-color: #575757;
      border-radius: 4px;
    }

    .dropdown {
      position: relative;
      display: inline-block;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      background-color: #f9f9f9;
      min-width: 160px;
      box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
      z-index: 1;
    }

    .dropdown-content a {
      color: black;
      padding: 10px 16px;
      text-decoration: none;
      display: block;
    }

    .dropdown-content a:hover {
      background-color: #f1f1f1;
    }

    .dropdown:hover .dropdown-content {
      display: block;
    }

    .container {
      padding: 20px;
      max-width: 1200px;
      margin: auto;
    }

    .welcome-section {
      text-align: center;
      margin-bottom: 30px;
    }

    .subject-selection {
      margin: 20px auto;
      max-width: 400px;
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .subject-selection select {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      font-size: 14px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .subject-selection button {
      width: 100%;
      padding: 10px;
      font-size: 16px;
      background-color: #007bff;
      border: none;
      color: white;
      border-radius: 4px;
      cursor: pointer;
    }

    .subject-selection button:hover {
      background-color: #0056b3;
    }

    .footer-section {
      display: flex;
      justify-content: space-around;
      margin-top: 40px;
      padding: 20px;
      background-color: #f1f1f1;
    }
  </style>
</head>
<body>
  <div class="navbar">
    <div class="title">ONLINE EXAMINATION SYSTEM</div>
    <div class="menu">
      <a href="adminhome.php">Home</a>
      <div class="dropdown">
        <a href="#">Set Examination &#9662;</a>
        <div class="dropdown-content">
          <a href="upload_mcq.php">Create Test</a>
          


          <a href="upload_pdf.php">Add Student Details</a> <!-- Updated Link -->
        </div>
      </div>
      <a href="student_result.php">Check Marks</a>  <!-- Redirects to student results page -->
      <a href="logout.html">Logout</a>
    </div>
  </div>
  

  <div class="container">
    <div class="welcome-section">
      <h1>Welcome Admin!</h1>
      <p>Welcome to OES, an online examination system for colleges and universities to conduct their exams.</p>
    </div>

    <div class="subject-selection">
      <p>Please select the subject you want to add questions to:</p>
      <form action="set_exam.jsp" method="POST">
        <select name="subject" required>
          <option value="" disabled selected>Select Subject</option>
          <option value="python">Python</option>
          <option value="java">Java</option>
          <option value="html">HTML</option>
          <option value="c++">C++</option>
        </select>
        <button type="submit">Select Exam</button>
      </form>
    </div>
  </div>

  <div class="footer-section">
    <div>
      <h3>Admin</h3>
      <p>OES provides Admin accounts which give the user the privilege to create, manipulate, or delete exams.</p>
    </div>
    <div>
      <h3>How does it Work?</h3>
      <p>OES makes use of JSP, Servlets, JSTL, and a MySQL database to manage and conduct exams efficiently.</p>
    </div>
    <div>
      <h3>Terms & Conditions</h3>
      <p>If your organization has any concerns regarding the system, please read our Terms and Conditions.</p>
    </div>
  </div>
</body>
</html>
