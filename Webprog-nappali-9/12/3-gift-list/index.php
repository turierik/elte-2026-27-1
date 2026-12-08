<?php
  $pdo = new PDO("sqlite:database.sqlite");
  $stmt = $pdo -> prepare("SELECT * FROM members");
  $stmt -> execute();
  $members = $stmt -> fetchAll();
  foreach($members as $member){
    $stmt = $pdo -> prepare("SELECT * FROM ideas WHERE for_member_id = :for_member_id");
    $stmt -> execute(["for_member_id" => $member["id"]]);
    $allIdeas = $stmt -> fetchAll();
    $all[$member["id"]] = count($allIdeas);

    $stmt = $pdo -> prepare("SELECT * FROM ideas WHERE for_member_id = :for_member_id AND status = :status");
    $stmt -> execute(["for_member_id" => $member["id"], "status" => "ok"]);
    $okIdeas = $stmt -> fetchAll();
    $ok[$member["id"]]  = count($okIdeas);
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gift list</title>
  <link rel="stylesheet" href="index.css">
</head>
<body>
  <h1>Gift list</h1>
  <h2>My family members</h2>
  <ul>
    <?php foreach($members as $member): ?>
    <li>
      <a href="member.php?id=<?= $member["id"] ?>"><?= $member["name"] ?></a>
      (<?= $ok[$member["id"]]  ?> / <?= $all[$member["id"]] ?>)
    </li>
    <?php endforeach; ?>
  </ul>
</body>
</html>