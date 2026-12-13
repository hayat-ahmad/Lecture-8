<?php
$file=__DIR__. "/text_folder";
if (!is_dir($file)){
    $handle=mkdir($file,0777,true);
    if ($handle !==false){
        echo "The folder is created successuly";
    }
    else{
        echo "unalbe to create a folder";
    }



}
else{
    echo 'folder is already created';

}
$file2=__DIR__. "/text_folder/text_file.txt";
$handle=fopen($file2,'a');
if ($handle !==false){
    file_put_contents($file2,"Hello Ahmadullah");
}



?>

<!DOCTYPE html>
<html>
    <body>
        
    </body>
</html>