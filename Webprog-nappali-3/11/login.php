<?php
    session_start();
    $username = mb_strtolower($_POST["username"] ?? "");
    $password1 = $_POST["password1"] ?? "";
    $errors = [];
    if ($_POST){
        $pdo = new PDO("sqlite:database.sqlite");

        if ($username === "")
            $errors["username"] = "Username cannot be empty.";

        if ($password1 === "")
            $errors["password"] = "Password cannot be empty.";
        
        if (count($errors) === 0){
            $stmt = $pdo -> prepare("SELECT * FROM users WHERE username = :username");
            $stmt -> execute(["username" => $username]);
            $user = $stmt -> fetch();
            if ($user === false || !password_verify($password1, $user["password"]))
                $errors["login"] = "Username and/or password incorrect";
            else {
                $_SESSION["user_id"] = $user["id"];
                header("location: index.php");
                exit();
            }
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
    <form action="login.php" method="POST">
        <?= $errors["login"] ?? "" ?> <br>
        Username: <input type="text" name="username" value="<?= $username ?>">
        <?= $errors["username"] ?? "" ?>
        <br>
        Password: <input type="password" name="password1">
        <?= $errors["password"] ?? "" ?>
        <br>
        <button type="submit">Login</button>
    </form>
</body>
</html>