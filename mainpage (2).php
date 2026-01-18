<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Examination System</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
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
      font-size: 20px;
      font-weight: bold;
    }
    .navbar .menu {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .navbar a {
      text-decoration: none;
      color: white;
      padding: 8px 12px;
      font-size: 14px;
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
      box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
      min-width: 160px;
      z-index: 1;
    }
    .dropdown-content a {
      color: black;
      text-decoration: none;
      display: block;
      padding: 10px 15px;
      font-size: 14px;
    }
    .dropdown-content a:hover {
      background-color: #ddd;
    }
    .dropdown:hover .dropdown-content {
      display: block;
    }
    .dropdown:hover .dropbtn {
      background-color: #575757;
    }
    .content {
      padding: 20px;
    }
  </style>
</head>
<body>
  <div class="navbar">
    <div class="title">ONLINE EXAMINATION SYSTEM</div>
    <div class="menu">
      <a href="#home">Home</a>
      <a href="#about">About</a>
      <div class="dropdown">
        <a href="javascript:void(0)" class="dropbtn">Login</a>
        <div class="dropdown-content">
          <a href="studentlogin.php">Student</a>
          
          <a href="admin_login.php">Admin</a>
        </div>
      </div>
      <a href="signup.html">Sign Up</a>
    </div>
  </div>

  <div class="content">
    <h1>Welcome to the Online Examination System</h1>
    <p>Use the navigation bar to explore features.</p>
  </div>
</body>
</html>
