<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "college_connect";
$port = 3307;

// Create connection to MySQL database
$conn = new mysqli($servername, $username, $password, $database, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the selected data type from the form
$type = isset($_POST['infoType']) ? $_POST['infoType'] : '';

// Start HTML output
echo "<!DOCTYPE html>
<html lang='en'>
<head>
<meta charset='UTF-8'>
<meta name='viewport' content='width=device-width, initial-scale=1'>
<title>College Connect Info</title>
<link rel='stylesheet' href='info.css' type='text/css'>
<style>
table {
  border-collapse: collapse;
  width: 80%;
  margin: 30px auto;
  color: white;
}
th, td {
  border: 1px solid #333;
  padding: 10px;
  text-align: center;
}
th {
  background-color: #003366;
  color: white;
}
h2 {
  text-align: center;
  margin-top: 20px;
  color: white;
}
a.back {
  display: block;
  text-align: center;
  margin: 20px auto;
  text-decoration: none;
  background: #8000ff;
  color: white;
  padding: 10px 15px;
  border-radius: 5px;
  width: 120px;
}
</style>
</head>
<body>";

// Page main heading
echo "<h2>College Connect Information</h2>";

// If user selected "students"
if ($type == "students") {
    echo "<h3 style='text-align:center; color: white;'>All Students</h3>";
    $sql = "SELECT * FROM students";
    $result = $conn->query($sql);
    
	// Check if there are any student records
    if ($result->num_rows > 0) {
		// Create table and add headers
        echo "<table>
                <tr><th>StudentID</th><th>StudentName</th><th>ContentNum</th><th>Email</th><th>ClassID</th></tr>";
		// Loop through each record and add to table
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['StudentID']}</td>
                    <td>{$row['StudentName']}</td>
                    <td>{$row['ContentNum']}</td>
                    <td>{$row['Email']}</td>
                    <td>{$row['ClassID']}</td>
                  </tr>";
        }
        echo "</table>";
    } else {
		// Message if no student records found
        echo "<p style='text-align:center;'>No student records found.</p>";
    }
}

// If user selected "teachers"
elseif ($type == "teachers") {
    echo "<h3 style='text-align:center; color: white;'>All Teachers</h3>";
    $sql = "SELECT * FROM teachers";
    $result = $conn->query($sql);
    // Check if there are any teacher records
    if ($result->num_rows > 0) {
		// Create table and add headers
        echo "<table>
                <tr><th>TeacherID</th><th>TeacherName</th><th>Subject</th><th>Email</th></tr>";
		// Loop through each record and add to table
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['TeacherID']}</td>
                    <td>{$row['TeacherName']}</td>
                    <td>{$row['Subject']}</td>
                    <td>{$row['Email']}</td>
                  </tr>";
        }
        echo "</table>";
    } else {
		// Message if no student records found
        echo "<p style='text-align:center;'>No teacher records found.</p>";
    }
}

// If no type was selected
else {
    echo "<p style='text-align:center;'>No data type selected.</p>";
}

// Back button to go to the previous HTML page
echo "<a href='info.html' class='back'>⬅ Back</a>";
// Close HTML and connection
echo "</body></html>";

$conn->close();
?>
