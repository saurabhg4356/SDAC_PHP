<?php
session_start();
// if ($_SERVER["REQUEST_METHOD"]==="POST") {
//     $name = $_POST["name"];
// }

$_SESSION["task_id"] = "saurabh";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Heloo <?= $_SESSION["task_id"]?></h1>
</body>
</html>