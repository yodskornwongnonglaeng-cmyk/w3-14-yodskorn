<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>รายการเกม</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:linear-gradient(135deg,#6f42c1,#9b59b6);
    min-height:100vh;
}

.card{
    border:none;
    border-radius:20px;
}

.card-header{
    background:#6f42c1;
    color:white;
    font-size:28px;
    font-weight:bold;
    text-align:center;
    border-radius:20px 20px 0 0 !important;
}

.table img{
    width:180px;
    border-radius:10px;
}

.table thead{
    background:#6f42c1;
    color:white;
}

.table tbody tr:hover{
    background:#f4edff;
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

.action-btn{
    text-decoration:none;
    padding:8px 15px;
    border-radius:8px;
    color:white;
    margin:2px;
    display:inline-block;
}

.edit-btn{
    background:#7b2cbf;
}

.edit-btn:hover{
    background:#5a189a;
}

.delete-btn{
    background:#dc3545;
}

.delete-btn:hover{
    background:#bb2d3b;
}

</style>

</head>

<body>

<div class="container py-5">

<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

include 'action/connect.php';

$sql = "SELECT * FROM games";

$result = mysqli_query($con, $sql);

?>

<div class="card shadow-lg">

<div class="card-header">
🎮 รายการข้อมูลเกม
</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle text-center">

<thead>

<tr>
<th>รหัสเกม</th>
<th>ชื่อเกม</th>
<th>ราคา</th>
<th>ภาพปก</th>
<th>ประเภท</th>
<th>จัดการ</th>
</tr>

</thead>

<tbody>

<?php

foreach($result as $game){

?>

<tr>

<td><?= $game["game_id"] ?></td>

<td><?= $game["game_name"] ?></td>

<td><?= number_format($game["game_price"],2) ?> บาท</td>

<td>

<img
src="<?= $game["game_cover"] ?>"
class="img-fluid shadow">

</td>

<td><?= $game["type_id"] ?></td>

<td>

<!-- แก้ไข -->

<a
href="edit_game.php?id=<?= $game['game_id']?>"
class="action-btn edit-btn">
แก้ไข
</a>

<!-- ลบ -->

<a
href="action/delete_game.php?id=<?= $game['game_id']?>"
class="action-btn delete-btn">
ลบ
</a>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

<div class="text-center mt-4">

<a href="index.php" class="btn btn-purple px-4 me-2">
Page 1
</a>

<a href="gametype.php" class="btn btn-purple px-4 me-2">
Page 2
</a>

<a href="add_game.php" class="btn btn-purple px-4">
Page 3
</a>

</div>

</div>

</div>

</div>

</body>

</html>