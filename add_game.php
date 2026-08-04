<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มข้อมูลเกม</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f3e8ff;
        }

        .bg-purple{
            background-color:#6f42c1 !important;
        }

        .text-purple{
            color:#6f42c1 !important;
        }

        .btn-purple{
            background-color:#6f42c1;
            color:white;
            border:none;
        }

        .btn-purple:hover{
            background-color:#59359c;
            color:white;
        }

        .border-purple{
            border:2px solid #6f42c1 !important;
        }
    </style>

</head>
<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card shadow-lg border-purple">

                <div class="card-header bg-purple text-white text-center">
                    <h3>🎮 เพิ่มข้อมูลเกม</h3>
                </div>

                <div class="card-body">

                    <form action="action/insert_game.php" method="post">

                        <div class="mb-3">
                            <label class="form-label text-purple">รหัสเกม</label>
                            <input type="text" name="game_id" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-purple">ชื่อเกม</label>
                            <input type="text" name="game_name" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-purple">ราคา</label>
                            <input type="text" name="game_price" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-purple">ภาพปก</label>
                            <input type="text" name="game_cover" class="form-control">
                        </div>

                        <?php

                        include 'action/connect.php';

                        $sql = "select * from game_types";

                        $result = mysqli_query($con,$sql);

                        ?>

                        <div class="mb-4">
                            <label class="form-label text-purple">ประเภท</label>

                            <select name="type_id" class="form-select">

                                <?php
                                foreach($result as $type){
                                ?>

                                <option value="<?= $type["type_id"]?>">
                                    <?= $type["type_name"]?>
                                </option>

                                <?php
                                }
                                ?>

                            </select>

                        </div>

                        <button class="btn btn-purple w-100">
                            บันทึก
                        </button>

                    </form>

                </div>

            </div>

            <div class="text-center mt-4">

                <a href="index.php" class="btn btn-purple me-2">
                    Page 1
                </a>

                <a href="index.php" class="btn btn-purple me-2">
                    Page 2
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