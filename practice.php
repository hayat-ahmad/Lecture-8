<?php
if ($_SERVER['REQUEST_METHOD']=='POST'){
    $file=$_FILES['document'] ?? null;
if (!$file){
    die('no uploaded file recived');

}
if ($file['error'] !==UPLOAD_ERR_OK){
    die('upload failed');}
    echo "File uploaded successfully!<br>";
    echo "File name: " .
         htmlspecialchars($file['name'], ENT_QUOTES, 'UTF-8');

}


?>


<!DOCTYPE html>
<html>
    <body>
        <form action="" method="post">
            <input type="file" name="document"><br>
            <button type="submit">Upload</button>
        </form>
    </body>
</html>