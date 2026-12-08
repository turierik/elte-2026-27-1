<?php
    var_dump($_POST);
    $status = isset($_POST["function-ok"]) ? "ok" : "discarded";
    $id = $_POST["idea-id"];
    $pdo = new PDO("sqlite:database.sqlite");
    $stmt = $pdo -> prepare("UPDATE ideas SET status = :status WHERE id = :id");
    $stmt -> execute(["id" => $id, "status" => $status]);

    $stmt = $pdo -> prepare("SELECT * FROM ideas WHERE id = :id");
    $stmt -> execute(["id" => $id]);
    $idea = $stmt -> fetch();
    $for = $idea["for_member_id"];

    header("location: member.php?id=$for");
?>