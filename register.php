<?php
// Database connection settings
$host = 'localhost'; // Database host (e.g., 'localhost')
$dbname = 'users_db'; // Database name
$user = 'root'; // Database username
$pass = ''; // Database password

// Create a connection
$connection = new mysqli($host, $user, $pass, $dbname);

// Check the connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// Retrieve data from the form
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];


// Hash the password for security
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Prepare the SQL statement to insert user data
$stmt = $connection->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $hashed_password);

// Execute the statement and check if successful
if ($stmt->execute()) {
    $user_id =$connection -> insert_id;
    // Output the user's input
    echo "<h3>Registration successful!</h3>";
    echo "<p>Name: $name</p>";
    echo "<p>Email: $email</p>";
    echo "<p> ID : $user_id</p>";

    //or 

    echo"<p> Thank you $name, for registering with the email address $email. </p> ";


} else {
    echo "Error: " . $stmt->error;
}

// Close the statement and connection
$stmt->close();
$connection->close();
?>
