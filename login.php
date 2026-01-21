<?php
require_once __DIR__ . "/db.php";

if (!isset($conn)) {
    die("db.php not loaded correctly");
}

session_start();

if (isset($_POST["login"])) {

    $email = $_POST['email'];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {

        // PLAIN PASSWORD CHECK
        if ($password == $user["password"]) {

            $_SESSION["user_id"] = $user["id"];

            header("Location: index.php");
            exit;

        } else {
            $error = "Password does not match";
        }

    } else {
        $error = "Email does not match";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet"
 href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<title>Login</title>
</head>

<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">

<div class="col-md-5 border rounded p-4 shadow bg-white">

<h4 class="text-center mb-3">Login</h4>

<?php if(isset($error)): ?>
<div class="alert alert-danger">
    <?php echo $error; ?>
</div>
<?php endif; ?>

<form action="login.php" method="post">

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button type="submit" name="login" class="btn btn-primary w-100">
Login
</button>

</form>

<div class="mt-3 text-center">
Not registered? <a href="registration.php">Register Here</a>
</div>

</div>
</div>

</body>
</html>
