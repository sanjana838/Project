<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Examination System</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f4f4f9;
      color: #333;
    }

    .container {
      max-width: 800px;
      margin: 0 auto;
      padding: 20px;
    }

    .navbar {
      background-color: #0056b3;
      color: white;
      padding: 10px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .main {
      text-align: center;
      background-color: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      margin: 20px auto;
    }

    .dropdown select {
      width: 100%;
      max-width: 300px;
      padding: 10px;
      margin: 20px auto;
      border-radius: 5px;
    }

    .start-button {
      background-color: #0056b3;
      color: white;
      border: none;
      padding: 10px 20px;
      font-size: 16px;
      cursor: pointer;
      border-radius: 5px;
    }

    .start-button:hover {
      background-color: #003d8f;
    }
  </style>
</head>
<body>
  <div class="navbar">
    <h1>Online Examination System</h1>
    <div class="nav-links">
      <a href="#logout">Logout</a>
    </div>
  </div>


  <form action="exam.php" method="get">
  <div class="container">
    <div class="main">
      <h2>Welcome to the Online Examination System</h2>
      <p>Select your subject to start the exam.</p>
      <div class="dropdown">
        <select>
          <option value="AJP">AJP (Advanced Java Programming)</option>
          <option value="EST">EST (Embedded Systems Technology)</option>
        </select>
      </div>
      <button class="start-button">Start Exam</button>
    </div>
  </div>
</body>
</html>

