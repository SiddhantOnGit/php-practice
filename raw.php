<?php
$con = mysqli_connect("localhost","root","","test");

if($con){
   echo "Connected Successfully \n";
    $result = mysqli_query($con, "Select * from books;");
    
    while($row = mysqli_fetch_assoc($result)){
        echo $row['title']."\n";
    }
}

?>