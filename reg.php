<?php
$nigerians = ["abia","adamawa","akwa lbom","bauchi","bayelsa","benue","borno","cross river","delta","ebonyi","edo","ekiti","enugu","gombe","imo","jigawa","kaduna","kano","katsina","kebbi","kogi","kwara","lagos","nassarawa","niger","ogun","ondo","oyo","osun","plateau","river","sokoto","taraba","yobe","zamfara","abuja"];
$pol=["PDP","APC","labour","NCLC","AG","SDP","APGA","NPC"];
$connetion = pg_connect("host=localhost dbname=vote user=postgres password='velocity 9'");
// if($connetion){
//     foreach($nigerians as $key => $sole){
//         // echo  $sole."<br>";
//         $enter='INSERT INTO admin(center_id,state,password) VALUES($1,$2,$3) ';
//         $quer=pg_query_params($connetion,$enter,array("1234567$sole",$sole,"password12$sole"));
//     }
// }
if($connetion){
    foreach($pol as $key => $sole){
        // echo  $sole."<br>";
        // $enter='INSERT INTO party(name,number) VALUES($1,$2) ';
        // $quer=pg_query_params($connetion,$enter,array($sole,0));
    }
}
if (pg_num_rows($vin2) > 0) {
    echo "ioooiui";
    $_SESSION["error1"] = "you are not allow to vote two time";
    $_SESSION["more"] = "";
} else {
    echo "iiiii";
    $update = "UPDATE party SET number=number+1 WHERE name=$1";
    $update1 = pg_query_params($connetion, $update, array($selected));
    // $vin3 = "INSERT INTO vin (vin) VALUES($1)";
    // $vin4 = pg_query_params($connetion, $vin3,array($vin));

}