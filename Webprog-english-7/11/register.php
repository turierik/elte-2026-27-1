<?php
    $username = mb_strtolower($_POST["username"] ?? "");
    $password1 = $_POST["password1"] ?? "";
    $password2 = $_POST["password2"] ?? "";

    $errors = [];
    if ($_POST){
        $pdo = new PDO("sqlite:database.sqlite");

        if ($username === "")
            $errors["username"] = "Username cannot be empty!";
        else {
            $stmt = $pdo -> prepare("SELECT * FROM users WHERE username = :username");
            $stmt -> execute(["username" => $username]);
            $result = $stmt -> fetchAll();
            if (count($result) !== 0)
                $errors["username"] = "Username is taken!";
        }

        if ($password1 === "")
            $errors["password1"] = "Password cannot be empty!";
        else if ($password1 !== $password2)
            $errors["password2"] = "Password should match!";

        if (count($errors) === 0){
            $stmt = $pdo -> prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
            $stmt -> execute([
                "username" => $username,
                "password" => password_hash($password1, PASSWORD_DEFAULT)
            ]);
            header("location: login.php");
            exit();
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="register.php" method="POST">
        Username: <input type="text" name="username" value="<?= $username ?>">
        <?= $errors["username"] ?? "" ?>
        <br>
        Password: <input type="password" name="password1">
        <?= $errors["password1"] ?? "" ?>
        <br>
        Password: <input type="password" name="password2">
        <?= $errors["password2"] ?? "" ?>
        <br>
        <button type="submit">Register</button>
</body>
</html>