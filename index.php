<?php
include 'guard.php';
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet"
 href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">

<title>Dashboard</title>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <a class="navbar-brand" href="#">Dashboard</a>

  <div class="ml-auto">
    <a href="logout.php" class="btn btn-danger">
        Logout
    </a>
  </div>
</nav>

<div class="container mt-3">

<div class="d-flex justify-content-end">
    <a href="add_user.php" class="btn btn-primary">
        Add User
    </a>
</div>

<br>

<table class="table table-hover table-bordered table-striped">
<thead>
<tr>
    <th>ID</th>
    <th>Firstname</th>
    <th>Lastname</th>
    <th>Department</th>
    <th>Email</th>
    <th>City</th>
    <th>Action</th>
</tr>
</thead>

<tbody id="userTable">
<!-- USERS WILL LOAD HERE -->
</tbody>
</table>

<div id="pagination" class="mt-3 d-flex justify-content-center"></div>



<tr>
<td><?= $row['ID'] ?></td>
<td><?= htmlspecialchars($row['Firstname']); ?></td>
<td><?= $row['Lastname'] ?></td>
<td><?= $row['Department'] ?></td>
<td><?= $row['Email'] ?></td>
<td><?= $row['City'] ?></td>

<td>
<a href="update_users.php?ID=<?= $row['ID'] ?>"
   class="btn btn-sm btn-outline-primary">
   Update
</a>

<a href="delete_users.php?ID=<?= $row['ID'] ?>"
   class="btn btn-sm btn-outline-danger"
   onclick="return confirm('Are you sure?')">
   Delete
</a>
</td>

</tr>


</table>
</div>
<script>
function loadUsers(page = 1) {
    fetch("fetch_users.php?page=" + page)
        .then(res => res.text())
        .then(data => {
            const parts = data.split("<!--SPLIT-->");
            document.getElementById("userTable").innerHTML = parts[0];
            document.getElementById("pagination").innerHTML = parts[1];
        });
}

// load first page
loadUsers();
</script>

</body>
</html>
