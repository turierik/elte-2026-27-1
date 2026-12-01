<?php
    session_start();
    $user_id = $_SESSION["user_id"] ?? -1;
    if ($user_id === -1){
        header("location: login.php");
        exit();
    }

    $name = $_GET["name"] ?? "";
    $pdo = new PDO("sqlite:database.sqlite");
    $stmt = $pdo -> prepare("SELECT * FROM people WHERE name LIKE :name AND user_id = :user_id");
    $stmt -> execute(["name" => "%$name%", "user_id" => $user_id]);
    $people = $stmt -> fetchAll();

    $stmt = $pdo -> prepare("SELECT * FROM users WHERE id = :id");
    $stmt -> execute(["id" => $user_id]);
    $user = $stmt -> fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Hello, <?= $user["username"] ?>!</h1>
    <a href="logout.php">Logout</a>

    <?php if ($user["is_admin"]): ?>
        <a href="admin.php">Admin (view all)</a>
    <?php endif;?>

    <form action="index.php" method="GET">
        <input type="text" name="name">
        <button type="submit">Search by name</button>
    </form>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
        <?php foreach($people as $p): ?>
            <tr>
                <td><?= $p["id"] ?></td>
                <td><?= $p["name"] ?></td>
                <td><?= $p["age"] ?></td>
                <td><a href="edit.php?id=<?= $p["id"] ?>">Edit</a></td>
                <td><a href="delete.php?id=<?= $p["id"] ?>">Delete</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <a href="new.php">Create new person</a>
</body>
</html>