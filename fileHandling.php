<?php
$file=__DIR__."/text2.txt";
$newFile=__DIR__."/text3.txt";
if (rename($file,$newFile)){
    echo "file renamed and information is below <br>";
};
$size=filesize($newFile);
$modifyDate=date("Y-M-D H-i-s",filemtime($newFile));
echo "the file size is $size and modify date is $modifyDate";


?>