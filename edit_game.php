<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลเกม</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg,#6f42c1,#9b59b6);
            min-height:100vh;
        }

        .card{
            border:none;
            border-radius:20px;
        }

        .card-header{
            background:#6f42c1;
            color:white;
            border-radius:20px 20px 0 0 !important;
            text-align:center;
            font-size:24px;
            font-weight:bold;
        }

        .form-control,
        .form-select{
            border-radius:10px;
        }

        .btn-purple{
            background:#6f42c1;
            color:white;
            border:none;
        }

        .btn-purple:hover{
            background:#5a32a3;
            color:white;
        }

        label{
            font-weight:bold;
            margin-bottom:5px;
        }
    </style>

</head>
<body>

<div class="container py-5">

<?php 

$id = $_GET['id'];
include 'action/connect.php';

$sql = "SELECT * FROM games WHERE game_id = '$id'";

$result = mysqli_query($con, $sql);

$game = mysqli_fetch_assoc($result);

?>

<div class="row justify-content-center">
<div class="col-md-7">

<div class="card shadow-lg">

<div class="card-header">
    🎮 แก้ไขข้อมูลเกม
</div>

<div class="card-body p-4">

<form action="action/update_game.php" method="post">

    <div class="mb-3">
        <label>รหัสเกม</label>
        <input
            type="text"
            name="game_id"
            class="form-control"
            value="<?= $game['game_id'] ?>">
    </div>

    <div class="mb-3">
        <label>ชื่อเกม</label>
        <input
            type="text"
            name="game_name"
            class="form-control"
            value="<?= $game['game_name'] ?>">
    </div>

    <div class="mb-3">
        <label>ราคา</label>
        <input
            type="text"
            name="game_price"
            class="form-control"
            value="<?= $game['game_price'] ?>">
    </div>

    <div class="mb-3">
        <label>ภาพปก</label>
        <input
            type="text"
            name="game_cover"
            class="form-control"
            value="<?= $game['game_cover'] ?>">
    </div>

<?php

include 'action/connect.php';

$sql = "select * from game_types";

$result = mysqli_query($con,$sql);

?>

    <div class="mb-4">
        <label>ประเภทเกม</label>

        <select name="type_id" class="form-select">

        <?php

        foreach($result as $type){

        ?>

        <option
        value="<?= $type["type_id"]?>"
        <?= $type["type_id"] == $game["type_id"] ? "selected" : "" ?>>

        <?= $type["type_name"]?>

        </option>

        <?php

        }

        ?>

        </select>
    </div>

    <div class="d-grid">
        <button class="btn btn-purple btn-lg">
            💾 บันทึกข้อมูล
        </button>
    </div>

</form>

</div>
</div>

</div>
</div>

</div>

</body>
</html>