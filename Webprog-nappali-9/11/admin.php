<?php
    session_start();
    $user_id = $_SESSION["user_id"] ?? -1;
    if ($user_id === -1){
        header("location: login.php");
        exit();
    }

    $name = $_GET["name"] ?? "";
    $pdo = new PDO("sqlite:database.sqlite");
    $stmt = $pdo -> prepare("SELECT * FROM users WHERE id = :id");
    $stmt -> execute(["id" => $user_id]);
    $user = $stmt -> fetch();

    if (!$user["is_admin"]){
        // ha nem admin, menjen el innen
        header("location: index.php");
        exit();
    }

    $stmt = $pdo -> prepare("SELECT * FROM people WHERE name LIKE :name");
    $stmt -> execute(["name" => "%$name%"]);
    $people = $stmt -> fetchAll();

    // Érdekel, hogy ki adta hozzá az embereket, de ebből a lekérdezésből csak az ID-ját tudom, a felhasználónevét nem.
    // Megoldás 1: minden emberhez további query, hogy mi a user_id-hoz tartozó username... szuboptimális, de alapművelet (lásd: N+1 probléma)
    // Megoldás 2: JOIN... optimális, de túlmutat a tárgyunk anyagán... de ha tudod, használhatod :)

    foreach($people as &$p){
        $stmt = $pdo -> prepare("SELECT username FROM users WHERE id = :user_id");
        $stmt -> execute(["user_id" => $user_id]);
        $u = $stmt -> fetch();
        $p["added_by"] = $u["username"];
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
    <h1>Admin view</h1>

    <form action="admin.php" method="GET">
        <input type="text" name="name">
        <button type="submit">Search by name</button>
    </form>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Added by</th>
        </tr>
        <?php foreach($people as $p): ?>
            <tr>
                <td><?= $p["id"] ?></td>
                <td><?= $p["name"] ?></td>
                <td><?= $p["age"] ?></td>
                <td><?= $p["added_by"] ?> (UID: <?= $p["user_id"] ?>)</td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>