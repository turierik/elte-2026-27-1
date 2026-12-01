<?php
    session_start();
    $_SESSION["counter"] = $_SESSION["counter"] ?? 0;
    $_SESSION["counter"]++;
    echo $_SESSION["counter"];
?>