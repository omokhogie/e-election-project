<?php
session_start();
if (empty($_SESSION["state"])) {
    header("Location: login.php");
}
// remember the vin



// $insert = "INSERT INTO reg(vin,name,phonenumber,dob,state,lga,occupation,address,profile) VALUES($1,$2,$3,$4,$5,$6,$7,$8,$9)";
// $quer = pg_query_params($connetion, $insert, array($vin, $name, $phonenumber, $dob, $state, $lga, $occupation, $address, $image));
function image($file)
{
    switch ($file['type']) {
        case "image/png";
        case "image/jpg";
        case "image/jpeg";
        case "image/tiff";
        case "image/gif";
            if (is_uploaded_file($file["tmp_name"])) {
                $name = "profile" . $file["name"] . time();
                $ext = pathinfo($file["name"], PATHINFO_EXTENSION);
                $full = $name . "." . $ext;
                $upload = move_uploaded_file($file["tmp_name"], "profile/$full");
                if ($upload) {
                    return "profile/" . $full;
                }
            }
            break;
        default:
            return null;
    }
};


// echo $image;

$connetion = pg_connect("host=localhost dbname=vote user=postgres password='velocity 9'");
if ($connetion) {
    // echo "uuu";
};

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $phonenumber = $_POST["phonenumber"];
    $dob = $_POST["dob"];
    $state = $_POST["state"];
    $lga = $_POST["lga"];
    $occupation = $_POST["occupation"];
    $address = $_POST["address"];
    $profile = $_FILES["profile"];
    $image = image($profile);
    if (
        empty($name) || empty($phonenumber) || empty($dob)
        || empty($state) || empty($lga) || empty($occupation)
        || empty($address) || empty($profile)
    ) {
        $_SESSION["error"] = "No input ";
    } else {
        $vin = uniqid();
        $select = "SELECT * FROM reg WHERE vin=$1";
        $result = pg_query_params($connetion, $select, array($vin));
        if (pg_num_rows($result) > 0) {
            // $_SESSION["error"]="";
        } else {
            $select = "SELECT * FROM reg WHERE phone=$1";
            $result = pg_query_params($connetion, $select, array($phonenumber));
            if (pg_num_rows($result) > 0) {
                $_SESSION["error"] = "the same phone number was found";
            } else {
                $insert = "INSERT INTO reg (vin, name, phone, dob, state, lga, occupation, address, profile) VALUES($1,$2,$3,$4,$5,$6,$7,$8,$9)";
                $quer = pg_query_params($connetion, $insert, array($vin, $name, $phonenumber, $dob, $state, $lga, $occupation, $address, $image));
                if ($quer) {
                    $_SESSION["error"] = "Registration successful! Your VIN is: " . $vin;
                } else {
                    $_SESSION["error"] = "Error: Could not register.";
                }
            }
        }
    }
};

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
                <h5 style="margin-left:10px;">E-Vote</h5>
            </div>
            <div class="logout">
                <div class="but">
                    <a href="logout.php" class="link">logout</a>
                </div>
            </div>
        </div>
        <div class="reg">
            <h6 style="margin: 0px;"><?php echo $_SESSION["state"] ?> register</h6>
            <h6 style="margin: 0px;margin-top:10px;margin-bottom:10px;"><?php echo $_SESSION["error"]??"" ?></h6>
            <form action="registerpage.php" method="post" enctype="multipart/form-data" class="form" style="height: 500px;margin-bottom: 10px;">
                <input type="file" name="profile" placeholder="profile" class="in">
                <input type="text" name="name" class="in" placeholder="fullname">
                <input type="text" name="phonenumber" class="in" placeholder="phonenumber">
                <input type="date" name="dob" class="in" placeholder="date of brith">
                <input type="text" name="state" class="in" placeholder="state of orgin">
                <input type="text" name="lga" class="in" placeholder="LGA">
                <input type="text" name="occupation" class="in" placeholder="occupation">
                <input type="text" name="address" class="in" placeholder="address">
                <input type="submit" value="submit" class="but1">
            </form>
        </div>
        <div class="footer"></div>
    </div>
</body>

</html>