<?php include 'db_config.php'; ?> 
<!DOCTYPE html> 
<html> 
<head> 
  <title>View Proposals</title> 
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

  <div class="container">
    <h2>Submitted Proposals</h2>

    <table>
      <tr> 
        <th>ID</th> 
        <th>Name</th> 
        <th>Email</th> 
        <th>Title</th> 
        <th>Description</th> 
        <th>Location</th> 
        <th>Date</th> 
      </tr> 

      <?php 
      $sql = "SELECT * FROM proposals ORDER BY submitted_at DESC"; 
      $result = mysqli_query($conn, $sql); 

      if($result && mysqli_num_rows($result) > 0){ 
        while($row = mysqli_fetch_assoc($result)){ 
          echo "<tr> 
                  <td>".htmlspecialchars($row['proposal_id'])."</td> 
                  <td>".htmlspecialchars($row['name'])."</td> 
                  <td>".htmlspecialchars($row['email'])."</td> 
                  <td>".htmlspecialchars($row['title'])."</td> 
                  <td>".htmlspecialchars($row['description'])."</td> 
                  <td>".htmlspecialchars($row['location'])."</td> 
                  <td>".htmlspecialchars($row['submitted_at'])."</td> 
                </tr>"; 
        } 
      } else { 
        echo "<tr><td colspan='7'>No proposal found</td></tr>"; 
      } 
      ?> 
    </table>

    <br>
    <a class="link" href="submit.php">Back to Form</a>
  </div>

  <script src="script.js"></script>
</body> 
</html>