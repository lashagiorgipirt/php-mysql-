<?php
$servername = "localhost";   
$username = "root";          
$password = "password"; 
$dbname = "students";          


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all students
$sql = "SELECT user_id, id_number, name, surname, email, date_of_birth FROM students";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Student List</h2>";
    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>User ID</th><th>ID Number</th><th>Name</th><th>Surname</th><th>Email</th><th>Date of Birth</th></tr>";
    
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["user_id"] . "</td>";
        echo "<td>" . $row["id_number"] . "</td>";
        echo "<td>" . $row["name"] . "</td>";
        echo "<td>" . $row["surname"] . "</td>";
        echo "<td>" . $row["email"] . "</td>";
        echo "<td>" . $row["date_of_birth"] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "No students found.";
}

$conn->close();
?>

