<?php
$message="";
if ($_SERVER['REQUEST_METHOD']==="POST" && isset($_FILES['upload'])){
    $upload_dir=__DIR__."/directory";
    if (!is_dir($upload_dir)){
        mkdir($upload_dir);
    }
    $file=$_FILES['upload'];
    if ($file["error"] !== UPLOAD_ERR_OK){
        $message="Upload error exist with code ". $file['error'];
    }
    
    else{
        $filesize=2*1024*1024;
        if ($filesize>$file['size']){
            $message="uploaded file is to large mazimum allowed size is $filesize";
        }
        else{
        $fileinfo=new finfo(FILEINFO_MIME_TYPE);
        $mimeType=$fileinfo->file($file["tmp_name"]);
        $allowedType=[
            "image/jpeg" => "jpeg",
            "image/png" => "png",
            "application/pdf"=>"pdf"
        ];
        if (!array_key_exists($mimeType,$allowedType)){
            $message="not allowed type only allow jpeg, png and pdf";

        }
        else{
            $extension=$allowedType[$mimeType];
            $safeName=uniqid($file,true). ".". $extension;
            $distination=$upload_dir . $safeName;
            if (move_uploaded_file($file["tmp_name"], $distination)){
                $message="successfuly file uploaded as ". htmlspecialchars($safeName);
            }
            else{
                $message="failed to save the uploaded file ";
            }
        }
        

    }

    }
    
}





?>



<!DOCTYPE html>
<html>
    <body>
        <?php if ($message !==""): ?>
            <p><strong><?php echo $message; ?></strong></p>
        <form action="" method="post" enctype="multipart/form-data">
        <?php endif; ?>
            <label for="upload">Upload an image</label>
            <input type="file" name="upload" id="upload" required>
            <br>
            <button type="submit">Upload File</button>
        </form>
    </body>
</html>