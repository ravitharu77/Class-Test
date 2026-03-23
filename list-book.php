<?php
// Database connection details
$host = "mi-linux.wlv.ac.uk";
$dbname = "db2429470";
$username = "2429470";
$password = "z0nz1u";

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL query to fetch books
$sql = "SELECT book_name, genre, price, date_of_release FROM books";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        table {
            border-collapse: collapse;
            width: 70%;
        }
        th, td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h2>Books Available</h2>

<table>
    <tr>
        <th>Book Name</th>
        <th>Genre</th>
        <th>Price</th>
        <th>Date of Release</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['book_name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['genre']) . "</td>";
            echo "<td>£" . number_format($row['price'], 2) . "</td>";
            echo "<td>" . date("d/m/Y", strtotime($row['date_of_release'])) . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No books found</td></tr>";
    }

    $conn->close();
    ?>
</table>

</body>
</html>
