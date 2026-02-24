<?php $pageTitle = "Demo Project - About"; ?>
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

    <button class="hamburger" id="hamburger" aria-label="Menu">☰</button>
    <button class="theme-btn" id="themeToggle" aria-label="Toggle theme">🌓</button>
  </nav>

  <main class="container">
    <div class="form-card">
      <h2>About This Project</h2>

      <p>
        Demo_Project is a simple PHP + MySQL web application that demonstrates:
      </p>

      <ul>
        <li>Submitting data using an HTML form (POST)</li>
        <li>Saving proposals into MySQL using prepared statements</li>
        <li>Displaying records from the database (SELECT + table)</li>
        <li>Basic responsive layout with CSS</li>
        <li>Optional JavaScript features (hamburger menu + dark mode)</li>
      </ul>

      <p>
        This project is designed to be easy to expand — for example, adding edit/delete, filtering,
        or approving proposals into a “Projects” list.
      </p>

      <a class="link" href="index.php">← Back to Home</a>
    </div>
  </main>

  <script src="script.js"></script>
</body>
</html>