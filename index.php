<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: #f5f0ff;
        }

        .card-header{
            background: linear-gradient(90deg,#6f42c1,#9b59b6);
        }

        .table thead{
            background: #6f42c1;
            color: white;
        }

        .btn-purple{
            background: #6f42c1;
            color: white;
        }

        .btn-purple:hover{
            background: #5b36a5;
            color: white;
        }

        img{
            width: 200px;
            height: 250px;
            object-fit: cover;
        }
    </style>

</head>

<body>

<div class="container mt-5">

<div class="card shadow-lg">

<div class="card-header text-center text-white">
<h2>🎮 รายชื่อเกม</h2>
</div>

<div class="card-body">

<?php

// Report all PHP errors
error_reporting(E_ALL);

// Force errors to be displayed on the s
ini_set('display_startup_errors', 1);

include 'action/connect.php';


// $con = false
// !$con = ture


// 
if(!$con){

     echo "<div class='alert alert-danger'>Can not Connect DB.</div>";

}else{

    // echo 'Connect Success.';

}
// 

// เลือก ทั้งหมด จาก ตารางเกม
$sql = "select * from games";

$result = mysqli_query($con,$sql);

// ทดสอบ
// var_dump($result);

?>

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle text-center">

<thead>

<tr>
<th>รหัสเกม</th>
<th>ชื่อเกม</th>
<th>ราคา</th>
<th>ภาพปก</th>
<th>ประเภท</th>
</tr>

</thead>

<tbody>

<?php

foreach($result as $game){

?>

<tr>

<td><?= $game["game_id"] ?></td>

<td><?= $game["game_name"] ?></td>

<td class="fw-bold text-success">
    <?= $game["game_price"] ?>
</td>

<td>
    <img src="<?= $game["game_cover"] ?>" alt="" class="img-thumbnail">
</td>

<td><?= $game["type_id"] ?></td>

</tr>

<?php

}

?>

</body>

</table>

</div>

<div class="text-center mt-4">
    <a href="gametype.php" class="btn btn-purple px-4">
        Page 2
    </a>
</div>

<div class="text-center mt-4">
    <a href="add_game.php" class="btn btn-purple px-4">
        Page 3
    </a>
</div>

<div class="text-center mt-4">
    <a href="manage_game.php" class="btn btn-purple px-4">
        Page 4
    </a>
</div>

</div>

</div>

</div>

</body>
</html>