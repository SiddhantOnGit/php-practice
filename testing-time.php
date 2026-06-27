<?php
date_default_timezone_set('Asia/Kolkata');

echo date("h:i:a");
echo "<br>".date("D-M-Y")."<br><br>";

$mytime = new DateTime();
echo $mytime->format("h:i:a d-M-Y");

echo "<br>". bin2hex(random_bytes(1));
?>