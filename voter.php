<?php
// $time=date("Y-m-d H:i:s");
// echo $time;
session_start();
$connetion = pg_connect("host=localhost dbname=vote user=postgres password='velocity 9'");
if ($connetion) {
    // echo "uuu";
};
// -----------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST["vin"])) {
        $vin = $_POST["vin"];
        $_SESSION["Y"] = $vin;
        $select = "SELECT * FROM reg WHERE vin=$1";
        $result = pg_query_params($connetion, $select, array($vin));
        if (pg_num_rows($result) > 0) {
            $row = pg_fetch_assoc($result);
            $_SESSION["more"] = "more";
        } else {
            $_SESSION["more"] = "";
            $_SESSION["error1"] = "VIN was not founded please you can vote";
        }
    } else {
        $_SESSION["error1"] = "please enter your vin or password";
    }
}
// -----------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    if (!empty($_GET["selected"])) {
        $selected = $_GET["selected"];
        $vin2 = "SELECT * FROM vin WHERE vin=$1";
        $vin3 = pg_query_params($connetion, $vin2, array($_SESSION["Y"]));
        if (pg_num_rows($vin3) > 0) {
            $_SESSION["error1"] = "you are not allow to vote two time";
            $_SESSION["more"] = "";
        } else {
            $update = "UPDATE party SET number=number+1 WHERE name=$1";
            $update1 = pg_query_params($connetion, $update, array($selected));
            $vin3 = "INSERT INTO vin (vin) VALUES($1)";
            $vin4 = pg_query_params($connetion, $vin3, array($_SESSION["Y"]));
        }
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
    <div class="container">
        <div class="nav">
            <div class="logo">
                <h5>E-voting</h5>
            </div>
            <div class="logout" style="justify-content: center;">
                <p class="countdown">0</p>
            </div>
        </div>
        <div class="reg">
            <h6>voting page</h6>
            <form action="voter.php" method="post" enctype="multipart/form-data" class="form">
                <input type="text" name="vin" class="in" placeholder="vin">
                <!-- <input type="text" name="phone" class="in" placeholder="phone"> -->
                <input type="submit" value="submit" class="but1">
            </form>
        </div>
        <?php
        if (empty($_SESSION["more"])): ?>
            <?php
            echo "$_SESSION[error1]";
            ?>
        <?php else: ?>
            <?php
            $listname = [];
            $party = 'SELECT * FROM party';
            $run = pg_query($connetion, $party);
            while ($row = pg_fetch_assoc($run)) {
                $name = $row["name"];
                // $score = $row["number"];
                array_push($listname, $name);
            }
            $_SESSION["name00"] = $listname;
            ?>
            <?php foreach ($_SESSION["name00"] as $key => $name2): ?>
                <div class="vote">
                    <form action="voter.php" method="get" class="running">
                        <p><?= $name2 ?></p>
                        <a href="voter.php?selected=<?= $name2 ?>" class="link2">vote</a>
                    </form>

                </div>

            <?php endforeach; ?>
            <?php
            echo $_SESSION["error1"];
            ?>
        <?php endif; ?>
        <div class="footer"></div>
    </div>
</body>
<script  src="s1.js"></script>

</html>