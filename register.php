<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $password = $_POST['password'];
    $gender = $_POST['gender'];
    $course = $_POST['course'];
    $address = trim($_POST['address']);

    if (!preg_match("/^[0-9]{10}$/", $mobile)) {
        die("Please enter a valid 10-digit mobile number.");
    }

    if (strlen($password) < 6) {
        die("Password must contain at least 6 characters.");
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO students
    (fullname, email, mobile, password, gender, course, address)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssssss",
        $fullname,
        $email,
        $mobile,
        $hashedPassword,
        $gender,
        $course,
        $address
    );

    if ($stmt->execute()) {
        echo "<h2>Registration Successful!</h2>";
        echo "<p>Student details saved successfully.</p>";
        echo '<a href="index.html">Register Another Student</a>';
    } else {
        echo "Error: " . htmlspecialchars($stmt->error);
    }

    $stmt->close();
    $conn->close();

} else {
    echo "Please submit the registration form.";
}
?>