<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "donation_db";

// Establish connection
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $amount = $_POST['amount'];
    $category = $_POST['category'];
    $name = $_POST['name'];
    $email = $_POST['email'];

    $sql = "INSERT INTO donations (amount, category, name, email) VALUES ('$amount', '$category', '$name', '$email')";

    if ($conn->query($sql) === TRUE) {
        echo "Donation successful!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>
