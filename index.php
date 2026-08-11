
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายชื่อเกม</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f5f0ff;
            min-height:100vh;
            display:flex;
            flex-direction:column;
        }

        .card{
            border:none;
            border-radius:15px;
        }

        .table thead{
            background:#6f42c1;
            color:white;
        }

        .text-purple{
            color:#6f42c1 !important;
        }

        img{
            width:200px;
            height:250px;
            object-fit:cover;
        }

        /* Navbar */
        .navbar-game{
            width:100%;
            background:linear-gradient(90deg,#6f42c1,#9b59b6);
            padding:15px 30px;
        }

        .navbar-game .navbar-brand{
            color:white;
            font-size:24px;
            font-weight:bold;
        }

        .navbar-game .btn{
            border-radius:20px;
            margin-left:5px;
        }

        /* Footer */
        footer{
            width:100%;
            margin-top:auto;
            background:linear-gradient(90deg,#6f42c1,#9b59b6);
            color:white;
            padding:30px 20px;
            text-align:center;
        }

        footer h5{
            margin-bottom:10px;
            font-weight:bold;
        }

        footer p{
            margin:0;
        }
    </style>

</head>

<body>


<!-- ================= NAVBAR ================= -->

<nav class="navbar-game">

    <div class="d-flex justify-content-between align-items-center">

        <!-- ชื่อเว็บไซต์ -->
        <a class="navbar-brand" href="index.php">
            🎮 Game Store
        </a>

        <!-- เมนูสำหรับคอม -->
        <div>

            <a href="index.php"
               class="btn btn-light fw-bold text-purple">
                🏠 รายชื่อเกม
            </a>

            <a href="gametype.php"
               class="btn btn-outline-light">
                🎮 ประเภทเกม
            </a>

            <a href="add_game.php"
               class="btn btn-outline-light">
                ➕ เพิ่มเกม
            </a>

            <a href="manage_game.php"
               class="btn btn-outline-light">
                ⚙️ จัดการเกม
            </a>

        </div>

    </div>

</nav>


<!-- ================= CONTENT ================= -->

<div class="container mt-5 mb-5">

    <div class="card shadow-lg">

        <div class="card-body">

            <?php

            error_reporting(E_ALL);
            ini_set('display_errors',1);
            ini_set('display_startup_errors',1);

            include 'action/connect.php';

            if(!$con){
                echo "<div class='alert alert-danger'>Can not Connect DB.</div>";
            }

            $sql = "SELECT * FROM games";
            $result = mysqli_query($con,$sql);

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

                        <td>
                            <?= $game["game_id"] ?>
                        </td>

                        <td>
                            <?= $game["game_name"] ?>
                        </td>

                        <td class="fw-bold text-success">
                            <?= $game["game_price"] ?>
                        </td>

                        <td>

                            <img
                                src="<?= $game["game_cover"] ?>"
                                class="img-thumbnail"
                            >

                        </td>

                        <td>
                            <?= $game["type_id"] ?>
                        </td>

                    </tr>

                    <?php

                    }

                    ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<!-- ================= FOOTER ================= -->

<footer>

    <h5>🎮 Game Store</h5>

    <p>
        ระบบจัดการข้อมูลเกม
    </p>

    <p>
        © 2026 All Rights Reserved
    </p>

</footer>


</body>
</html>
```
