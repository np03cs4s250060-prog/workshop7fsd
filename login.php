<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $student_id = $_POST['student_id'];
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT name, password FROM students WHERE student_id = ?"
    );
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($name, $storedhash);
        $stmt->fetch();

        if (password_verify($password, $storedhash)) {
            $_SESSION['logged_in'] = true;
            $_SESSION['name'] = $name;
            header("Location: dashboard.php");
            exit();
        } else {
            echo "Wrong password";
        }
    } else {
        echo "Student not found";
    }
}
?>

<form method="POST">
    Student ID: <input type="text" name="student_id" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit">Login</button>
</form>
