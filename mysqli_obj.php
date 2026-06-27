<?php

$host = "localhost";
$db_name = "test";
$user = "root";
$pass = "";

$con = new mysqli($host,$user,$pass,$db_name);

if($con->connect_error){
    die("Connection Failed!");
}/*else{
    echo "Connection Success!";
}*/

if(isset($_GET['id'])){
    $p_id = is_numeric($_GET['id']) ? $_GET['id'] : null;
}else{
    $p_id = 1;
}
/*$random = $con->query("select * from products where p_id = 1");
$row = $random->fetch_assoc();
var_dump($row);*/

$stmt = $con->prepare("SELECT * FROM PRODUCTS WHERE p_id = ?");
$stmt->bind_param("s", $p_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    echo "<br><h1>Not Found! Enter Valid ID</h1>";
}else{
  $product = $result->fetch_object();
  //print_r($result);
  echo "<br> ID - ".$p_id;
  echo "<br> Name - ".$product->p_name."<br>";
  echo "Details - ".$product->p_details."<br>";
  echo "Price - ".$product->p_price."<br>";
}
