<?php 
include 'db_config.php';

if(isset($_POST['submit'])){
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $title = trim($_POST['title'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $location = trim($_POST['location'] ?? '');
  if($name=='' || $email=='' || $title=='' || $description=='' || $location==''){
    die("Please fill all fields");
  }
  if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    die("Invalid email format");
  }
  $stmt = $conn->prepare("INSERT INTO proposals (name, email, title, description, location) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("sssss", $name, $email, $title, $description, $location);
  if($stmt->execute()){
    echo "Proposal created successfully! <a href='view.php'>View Results</a>";
  } else {
    echo "Error: " . $stmt->error;
  }
  $stmt->close();
  $conn->close();
}
?>