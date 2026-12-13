<?php
$massege="";
if ($_SERVER['REQUEST_METHOD']=='POST'){
    $name=trim($_POST['name']??'');
    $activity=trim($_POST['activity']??'');
     

    if ($name ==""|| $activity==""){
        $massege="please enter your name and activity";
    }
    else{
        $name=str_replace(["\r","\n"],"",$name);
        $activity=str_replace(["\r","\n"],"",$activity);

        $settime=date("Y-m-d H-i-s");

        $entry="$settime| name: $name| activity|$activity".PHP_EOL;
        $fileLocation=__DIR__ ."/activity.log";
        $result=file_put_contents($fileLocation,$entry,FILE_APPEND|LOCK_EX);
        if ($result!==false){
        $massege="Activity Saved Successfuly";
    }
    else{
        $massege="Error in saving Activity";
    }

        
    }
    
}

?>



<!DOCTYPE html>
<html>
    <body>
        <form action="" method="post">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" required><br>
            <label for="activity">Activity</label>
            <input type="text" name="activity" id="activity" required><br>
            <button type="submit">Submit</button>

        </form>
        <p><?php echo (htmlspecialchars($massege,ENT_QUOTES,'UTF-8'))  ?></p>
        <hr>
        <p>All submited activity</p>
        <ul>
        <?php
        $filePath = __DIR__ . "/activity.log";

        if (is_file($filePath)) {
            $file = fopen($filePath, "r");

            if ($file !== false) {
                
                while (($line = fgets($file)) !== false) {
                    echo "<li>"
                        . htmlspecialchars(
                            trim($line),
                            ENT_QUOTES,
                            "UTF-8"
                        )
                        . "</li>";
                }

                fclose($file);
            }
        }
        ?>
    </ul>
    </body>
</html>