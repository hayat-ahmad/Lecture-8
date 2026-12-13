<?php
$directory=__DIR__."/directory";
if (is_dir($directory)){
    rmdir($directory);
};

?>