<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <?php
            session_start();
            include "db.php";
            if (isset($_POST['register'])) {
                $username = $_POST['username'];
                $email = $_POST['email'];
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $check = $conn->query("SELECT * FROM users WHERE email='$email'");
                if ($check->num_rows > 0) {
                    echo "Email already exists!";
                } else {
                    $sql = "INSERT INTO users (username, email, password)
                            VALUES ('$username', '$email', '$password')";
                    if ($conn->query($sql)) {
                        echo "Registration successful!";
                    } else {
                        echo "Error: " . $conn->error;
                    }
                }
            }
            ?>
            <form method="POST">
                <h2>Register</h2>
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="register">Register</button>
            </form>
        </div>
    </div>
</body>
</html>
