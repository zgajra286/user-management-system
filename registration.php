<?php

include 'db.php';
if($_SERVER['REQUEST_METHOD']=="POST"){

    $name     = $_POST['name'] ?? '';
    $age      = $_POST['age'] ?? '';
    $gender   = $_POST['gender'] ?? '';
    $dob      = $_POST['dob'] ?? '';
    $address  = $_POST['address'] ?? '';
    $phone    = $_POST['phone'] ?? '';
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $repeat   = $_POST['repeat'] ?? '';

    // VALIDATION
    if($password != $repeat){
        echo "Passwords do not match";
        exit;
    }

   

    
    

    // INSERT
    $sql = "INSERT INTO users 
           (name, age, gender, dob, address, phone, email, password)
           VALUES 
           ('$name','$age','$gender','$dob','$address','$phone','$email','$password')";

    if($conn->query($sql) === TRUE){
        echo "Registration Successful";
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
    <title>Registration Form</title>
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow">
<div class="card-header bg-primary text-white text-center">
    <h4>Registration Form</h4>
</div>

<div class="card-body">

<form action="registration.php" method="POST" onsubmit="return validateForm()" >

<!-- Name -->
<div class="mb-3">
<label class="form-label">Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<!-- Age -->
<div class="mb-3">
<label class="form-label">Age</label>
<input type="number" name="age" class="form-control" required>
</div>

<!-- Gender -->
<div class="mb-3">
<label class="form-label">Gender</label><br>

<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="gender" value="Male" required>
<label class="form-check-label">Male</label>
</div>

<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="gender" value="Female">
<label class="form-check-label">Female</label>
</div>

<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="gender" value="Other">
<label class="form-check-label">Other</label>
</div>
</div>

<!-- DOB -->
<div class="mb-3">
<label class="form-label">Date of Birth</label>
<input type="date" name="dob" class="form-control" required>
</div>

<!-- Address -->
<div class="mb-3">
<label class="form-label">Address</label>
<textarea name="address" class="form-control" required></textarea>
</div>

<!-- Phone -->
<div class="mb-3">
<label class="form-label">Phone</label>
<input type="text" name="phone" class="form-control" required>
</div>

<!-- Email -->
<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<!-- Password -->
<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<!-- Repeat Password -->
<div class="mb-3">
<label class="form-label">Repeat Password</label>
<input type="password" name="repeat" class="form-control" required>
</div>

<div class="col-md-6">
<input type="submit" class="btn btn-primary" value="Register">
</div>



</form>

</div>
</div>

</div>
</div>
</div>
<script>
    function validateForm(){
        let age = document.querySelector('[name="age"]').value;
        let password = document.querySelector
        let repeat =
        let genderChecked =

        if (age < 18 || age > 100){
            alert("Age must be between 18 and 100");
            return false

        }
    }


</script>




<script>
function validateForm() {

    let age = document.querySelector('[name="age"]').value;
    let phone = document.querySelector('[name="phone"]').value;
    let password = document.querySelector('[name="password"]').value;
    let repeat = document.querySelector('[name="repeat"]').value;
    let genderChecked = document.querySelector('input[name="gender"]:checked');

    // Age validation
    if (age < 18 || age > 100) {
        alert("Age must be between 18 and 100");
        return false;
    }

    // Phone validation (10 digits)
    let phonePattern = /^[0-9]{10}$/;
    if (!phonePattern.test(phone)) {
        alert("Phone number must be exactly 10 digits");
        return false;
    }

    // Password length
    if (password.length < 6) {
        alert("Password must be at least 6 characters long");
        return false;
    }

    // Password match
    if (password !== repeat) {
        alert("Passwords do not match");
        return false;
    }

    // Gender check (extra safety)
    if (!genderChecked) {
        alert("Please select a gender");
        return false;
    }

    return true; // allow form submit
}
</script>




</body>

</html>
