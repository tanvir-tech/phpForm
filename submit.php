<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($name) || empty($email) || empty($password)) {
        echo "All fields are required!";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format!";
        exit;
    }

    if (strlen($password) < 6) {
        echo "Password must be at least 6 characters long!";
        exit;
    }

    // Check credentials
    if ($email === "admin@gmail.com" && $password === "password") {
        echo "<h3>✅ Login successful!</h3>";
        echo "Welcome, <b>Admin</b>!";
    } else {
        echo "<h3>❌ Invalid login!</h3>";
        echo "Please try again.<br><br>";
    }

    
    echo "Name: " . htmlspecialchars($name) . "<br>";
    echo "Email: " . htmlspecialchars($email);
}
?>
