<?php
include 'db.php';

if(!isset($_GET['ID'])){
    die("No ID provided");
}

$ID = $_GET['ID'];

// FETCH OLD DATA
$result = $conn->query("SELECT * FROM add_users WHERE ID = $ID");
$row = $result->fetch_assoc();


// UPDATE LOGIC
if($_SERVER['REQUEST_METHOD'] == "POST"){

    $Firstname  = $_POST['fname'];
    $Lastname   = $_POST['lname'];
    $Department = $_POST['department'];
    $Email      = $_POST['email'];
    $City       = $_POST['city'];

    $sql = "UPDATE add_users SET
            Firstname='$Firstname',
            Lastname='$Lastname',
            Department='$Department',
            Email='$Email',
            City='$City'
            WHERE ID=$ID";

    $conn->query($sql);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap -->
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<!-- YOUR CSS -->
<link rel="stylesheet" href="style.css">

<title>Update Users</title>
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow">
<div class="card-header bg-primary text-white text-center">
    <h4>Update User Details</h4>
</div>

<div class="card-body">

<form action="update_users.php?ID=<?= $ID ?>" method="POST">

<!-- Firstname -->
<div class="mb-3">
<label class="form-label">Firstname</label>
<input type="text" name="fname"
value="<?= $row['Firstname'] ?>"
class="form-control" required>
</div>

<!-- Lastname -->
<div class="mb-3">
<label class="form-label">Lastname</label>
<input type="text" name="lname"
value="<?= $row['Lastname'] ?>"
class="form-control" required>
</div>

<!-- Department -->
<div class="mb-3">
<label class="form-label">Department</label>
<input type="text" name="department"
value="<?= $row['Department'] ?>"
class="form-control" required>
</div>

<!-- Email -->
<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email"
value="<?= $row['Email'] ?>"
class="form-control" required>
</div>

<!-- City -->
<div class="mb-3">
<label class="form-label">City</label>
<input type="text" name="city"
value="<?= $row['City'] ?>"
class="form-control" required>
</div>

<div class="d-grid">
<input type="submit" class="btn btn-primary" value="Save Changes">
</div>

</form>

</div>
</div>

</div>
</div>
</div>

</body>
</html>

