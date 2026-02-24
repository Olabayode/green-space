<!DOCTYPE html>
<html>
<head>
  <title>Submit Proposal</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- NAVBAR -->
  <nav class="nav">
    <a class="brand" href="index.php">Demo_Project</a>

    <div class="links" id="navLinks">
      <a href="index.php">Home</a>
      <a href="submit.php">Submit</a>
      <a href="view.php">View</a>
      <a href="about.php">About</a>
    </div>

    <button class="hamburger" id="hamburger">☰</button>
    <button class="theme-btn" id="themeToggle">🌓</button>
  </nav>

  <!-- FORM -->
  <div class="page">
    <form class="form-card" action="process.php" method="POST">
      <h2>User Registration Form</h2>

      <input class="input" type="text" name="name" placeholder="Enter Name" required>

      <input class="input" type="email" name="email" placeholder="Enter Email" required>

      <input class="input" type="text" name="title" placeholder="Enter Title" required>

      <label class="label">Description</label>
      <textarea class="input textarea" name="description" rows="5" required></textarea>

      <input class="input" type="text" name="location" placeholder="Enter Location" required>

      <button class="btn" type="submit" name="submit">Submit Proposal</button>

      <a class="link" href="view.php">View All Proposals</a>
    </form>
  </div>

  <script src="script.js"></script>
</body>
</html>