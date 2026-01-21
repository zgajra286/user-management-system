
<?php
include 'db.php';


if($_SERVER['REQUEST_METHOD'] == "POST"){

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $department = $_POST['department'];
    $email = $_POST['email'];
    $city = $_POST['city'];

    $sql = "INSERT INTO add_users 
           (Firstname, Lastname, Department, Email, City)
           VALUES 
           ('$fname','$lname','$department','$email','$city')";

    if($conn->query($sql) === TRUE){
        header("Location: index.php");
        exit;
    }else{
        echo "Error: " . $conn->error;
    }

}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="style.css">
    <title>New User Registration</title>
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow">
<div class="card-header bg-primary text-white text-center">
    <h4>New User Registration</h4>
</div>

<div class="card-body">

<form action="add_user.php" method="POST">


<!-- Name -->
<div class="mb-3">
<label class="form-label">Firstname</label>
<input type="text" name="fname" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Lastname</label>
<input type="text" name="lname" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Department</label>
<input type="text" name="department" class="form-control" required>
</div>

<!-- Email -->
<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<!-- Address -->
<div class="mb-3">
<label class="form-label"> City</label>
<textarea name="city" class="form-control" required></textarea>
</div>

<div class="col-md-6">
<input type="submit" class="btn btn-primary" value="Save">
</div>







</body>
</html>