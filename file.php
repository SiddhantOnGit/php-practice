<?php
if(isset($_POST['submit'])){
    $allowed = ["image/png","audio/mpeg"];
    $type = $_FILES["myfile"]["type"];
    $success = 0;
    
    //upload if type is allowed
    if(in_array($type, $allowed)){
        $tmp = $_FILES["myfile"]["tmp_name"];
        $name = $_FILES["myfile"]["name"];
        $destination = "C:/Users/shail/OneDrive/Desktop/php-practice/$name";
        $success = move_uploaded_file($tmp,$destination);
    }
    if($success){
        echo "Upload Success <br><br>";
    }else{
        echo "Upload Failed <br><br>";
    };
}
?>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File handling</title>
</head>
<body>
    <form action="?" method="post" enctype="multipart/form-data">
        <input type="file" name="myfile" required>
        <button type="submit" name="submit">Upload</button>
    </form>
</body>
</html>