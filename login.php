<?php
session_start();
$connetion = pg_connect("host=localhost dbname=vote user=postgres password='velocity 9'");
if ($connetion) {
    // echo"uuu";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $pass = $_POST['password'];
    $select = "SELECT * FROM admin WHERE center_id=$1 AND password=$2";
    $result = pg_query_params($connetion, $select, array($id, $pass));
    if (pg_num_rows($result) > 0) {
        $t = pg_fetch_assoc($result);
        $_SESSION["state"] = $t["state"];
        // print_r($t);

        header("Location: registerpage.php");
    }
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container " style="height: 100vh;">
        <div class="nav" style="position:fixed;top:0px;">
            <div class="logo" style="justify-content: center; ">
                <h5>Login</h5>
            </div>
        </div>
        <div class="reg">
            <img src="download.jpg" alt=""style=" height: 150px; object-fit: cover;">
            <form action="login.php" method="post" enctype="multipart/form-data" class="form" style="height: 260px; width:60%;">
                <h6 style="margin:0px;">register</h6>
                <input type="text" name="id" class="in" placeholder="center_id">
                <input type="text" name="password" class="in" placeholder="password">
                <input type="submit" value="submit" class="but1">
            </form>
        </div>
    </div>
</body>

</html>