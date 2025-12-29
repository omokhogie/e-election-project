<?php
session_start();
$connetion = pg_connect("host=localhost dbname=vote user=postgres password='velocity 9'");
if ($connetion) {
    // echo "uuu";
};

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["phonenumber"])) {
        $error1 = "please enter your phone number";
    } else {
        $phonenumber = $_POST["phonenumber"];
        $select = "SELECT * FROM reg WHERE phone=$1";
        $result = pg_query_params($connetion, $select, array($phonenumber));
        if (pg_num_rows($result) > 0) {
            $row = pg_fetch_assoc($result);
            $name = $row;
            $error1= "";
        } else {
            $error1 = "VIN was not founded please go to the nearest center close to you";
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
            <div class="logo" style="justify-content: center;">
                <h5>E-cheacker</h5>
            </div>
        </div>
        <div class="reg">
            <h6>card checker</h6>
            <p class="p"><?php echo $error1 ?? "" ?></p>
            <form action="check.php" method="post" enctype="multipart/form-data" class="form">
                <input type="text" name="phonenumber" class="in" placeholder="phonenumber">
                <input type="submit" value="submit" class="but1">
            </form>
        </div>
        <?php
        if (empty($error1)): ?>
            <div class="check">
                <div class="top">unidel voting card</div>
                <div class="bot">
                    <div class="image">
                        <?php
                        $image = pg_unescape_bytea($name["profile"] ?? "");

                        ?>
                        <p class="p" style="color: white;">NG-22-55-00</p>
                        <img src="<?php echo  $image ?? "" ?>" alt="" class="profile1">

                    </div>
                    <div class="text">
                        
                        <div class="no1">
                            <p class="p" style="color: white;margin:0px;margin-top:5px;">VIN:<?= $name["vin"] ?? "" ?></p>
                            <p class="p" style="color: white;margin:0px;margin-top:5px;">state/lga:<?= $name["state"] ?? "" ?>/<?= $name["lga"] ?? "" ?></p>
                            <p class="p" style="color: white;margin:0px;margin-top:5px;">name:<?= $name["name"] ?? "" ?></p>
                            <p class="p" style="color: white;margin:0px;margin-top:5px;">date of brith:<?= $name["dob"] ?? "" ?></p>
                            <p class="p" style="color: white;margin:0px;margin-top:5px;">gender:<?= $name["gender"] ?? "" ?></p>
                            <p class="p" style="color: white;margin:0px;margin-top:5px;">occupation:<?= $name["occupation"] ?? "" ?></p>
                            <p class="p" style="color: white;margin:0px;margin-top:5px;">address:</p>
                            <?= $name["address"] ?? "" ?>
                        </div>
                        <div class="textimage">
                                <img src="download2.jpeg" alt="" class="chips">
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <?php 
                echo $error1;
                ?>
        <?php endif; ?>
        <div class="footer"></div>
    </div>
</body>

</html>