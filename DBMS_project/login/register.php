<?php
include '../config/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    $checkQuery = "SELECT 1 FROM resident WHERE username = '$username' LIMIT 1";
    $checkResult = mysqli_query($conn, $checkQuery);

    if ($checkResult && mysqli_num_rows($checkResult) > 0) 
    {
        echo "<script>alert('Account already exists.');</script>";
    }
    else 
    {
        $query = "INSERT INTO resident ( residnet_name , username , password , phone , email  , role) VALUES ('$name','$username', '$password','$phone' , '$email' ,'$role')";
        $result = mysqli_query($conn, $query);

        if ($result) 
        {
            $q = "INSERT INTO login_details (username, password, role) VALUES ('$username', '$password', '$role')";
            mysqli_query($conn, $q);
            echo "<script>alert('Account created successfully now you can login'); window.location='login.php';</script>";
        }
        else 
        {
            echo "<script>alert('Error creating account.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link rel="stylesheet" href="styles/style_3.css">
</head>
<body>
  <div class="login-box">
    <h2>Register</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="full-name" required autocomplete="off">
        <input type="text" name="phone" placeholder="phone-number" required autocomplete="off">
        <input type="text" name="email" placeholder="email" required autocomplete="off">
        <input type="text" name="username" placeholder="Username" required autocomplete="off">
        <input type="password" name="password" placeholder="Password" required autocomplete="off">

        <select name="role" required>
            <option value="">Select Role</option>
            <option value="Admin">Admin</option>
            <option value="Supervisor">Supervisor</option>
            <option value="Resident">Resident</option>
        </select>

        <button type="submit" name="submit">Register</button>

      <p>Already have an account? <a href="login.php">Login here</a></p>
    </form>
  </div>
</body>
</html>