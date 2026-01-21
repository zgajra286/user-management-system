<?php
include 'db.php';

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$offset = ($page - 1) * $limit;

// Fetch paginated users
$result = $conn->query(
    "SELECT * FROM add_users 
     ORDER BY ID ASC 
     LIMIT $limit OFFSET $offset"
);

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['ID']}</td>
        <td>".htmlspecialchars($row['Firstname'])."</td>
        <td>{$row['Lastname']}</td>
        <td>{$row['Department']}</td>
        <td>{$row['Email']}</td>
        <td>{$row['City']}</td>
        <td>
            <a href='update_users.php?ID={$row['ID']}' class='btn btn-sm btn-outline-primary'>Update</a>
            <a href='delete_users.php?ID={$row['ID']}' 
               class='btn btn-sm btn-outline-danger'
               onclick='return confirm(\"Are you sure?\")'>Delete</a>
        </td>
    </tr>";
}

// SPLIT HTML
echo "<!--SPLIT-->";

// Pagination
$count = $conn->query("SELECT COUNT(*) AS total FROM add_users");
$totalRows = $count->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);

echo "<ul class='pagination'>";

for ($i = 1; $i <= $totalPages; $i++) {
    echo "<li class='page-item'>
            <a href='#' class='page-link' onclick='loadUsers($i)'>$i</a>
          </li>";
}

echo "</ul>";
