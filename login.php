<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    $student_id = $_POST['student_id'];
    $password = $_POST['password'];
try{
    $stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
}
catch(Exception $e){
    echo $e->getMessage();
}

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['logged_in'] = true;
            $_SESSION['name'] = $row['name'];
            header("Location: dashboard.php");
        } else {
            echo "Invalid Password";
        }
    } else {
        echo "User not found";
    }
}

?>

<!DOCTYPE html>
<html>
<body>
<h2>Login</h2>
<form method="POST">
    Student ID: <input type="text" name="student_id" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit" name="login">Login</button>
</form>
</body>
</html>
