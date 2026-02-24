<?php $pageTitle = "Demo Project - Home"; ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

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

  <main class="container">
    <div class="form-card">
      <h2>Welcome to Demo_Project</h2>

      <p>
        This portal allows users to submit proposals and view all submissions.
        Built with PHP, MySQL, HTML, CSS, and JavaScript.
      </p>

      <div class="button-group">
        <a class="btn btn-link" href="submit.php">Submit a Proposal</a>
        <a class="btn btn-dark btn-link" href="view.php">View Proposals</a>
      </div>

      <p>
        Learn more on the <a class="link" href="about.php">About page</a>.
      </p>
    </div>
  </main>

  <script src="script.js"></script>
</body>
</html>