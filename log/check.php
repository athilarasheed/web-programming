<?php

session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Check username
    $sql = "SELECT * FROM users WHERE username = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        // Existing user
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {

            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];

            echo "Login Successful! Welcome " .
                 htmlspecialchars($username);

        } else {

            echo "Incorrect Password!";

        }

    } else {

        // New user - automatically insert
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $insert = "INSERT INTO users (username, password) VALUES (?, ?)";

        $stmt2 = $conn->prepare($insert);
        $stmt2->bind_param("ss", $username, $hashed_password);

        if ($stmt2->execute()) {

            $_SESSION['user_id'] = $stmt2->insert_id;
            $_SESSION['username'] = $username;

            echo "New User Created Successfully! Welcome " .
                 htmlspecialchars($username);

        } else {

            echo "Registration Failed!";

        }

        $stmt2->close();
    }

    $stmt->close();
    $conn->close();

} else {

    echo "Invalid Request!";

}

?>

