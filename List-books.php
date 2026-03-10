<?php
// Database connection details
$servername = "mi-linux.wlv.ac.uk;
$username = "2429470";   // CHANGE THIS
$password = "z0nz1u";   // CHANGE THIS
$dbname = "db2429470";      // CHANGE THIS

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL query
$sql = "SELECT Book_name, Genre, Price, Date_of_release FROM books";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>5CS045 Task 1 - Books</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            border-collapse: collapse;
            width: 70%;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h2>Books List</h2>

<table>
    <tr>
        <th>Book Name</th>
        <th>Genre</th>
        <th>Price</th>
        <th>Date of Release</th>
    </tr>

<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row["Book_name"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["Genre"]) . "</td>";
        echo "<td>£" . number_format($row["Price"], 2) . "</td>";
        echo "<td>" . date("d/m/Y", strtotime($row["Date_of_release"])) . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4'>No results found</td></tr>";
}
$conn->close();
?>

</table>

</body>
</html>