<?php

session_start();
$connetion = pg_connect("host=localhost dbname=vote user=postgres password='velocity 9'");
if ($connetion) {
    // echo "uuu";
};
$listname = [];
$listscore = [];
$party = 'SELECT * FROM party ORDER BY number DESC';
$run = pg_query($connetion, $party);
while ($row = pg_fetch_assoc($run)) {
    $name = $row["name"];
    $score = $row["number"];
    array_push($listname, $name);
    array_push($listscore, $score);
}
$_SESSION["name90"] = $listname;
$_SESSION["score90"] = $listscore;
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
                <h5>Live-result</h5>
            </div>
        </div>
        <div class="count">
            <!-- <p class="countdown">0</p> -->
        </div>
        <?php foreach( $_SESSION["name90"] as $key => $list):?>
        <div class="vote">
            <form action="voter.php" method="post" class="running">
                <p><?= $list?>           </p>
                <p>----------score:<?= $_SESSION["score90"][$key]?></p>
            </form>
        </div>
        <?php endforeach;?>
        <div class="footer"></div>
    </div>
</body>
<script src="s1.js"></script>
<script>
    // Reload the page every 5 seconds (5000 milliseconds)
    setInterval(() => {
        window.location.reload();
    }, 1000);
</script>

</html>
