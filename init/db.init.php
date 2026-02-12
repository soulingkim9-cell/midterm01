<?php
    $db_host = 'localhost';//127.0.0.1
    $db_name = 'g19bcsy3a';
    $db_user = 'root';
    $db_pass ='';
    $db_port = 4306;

    $db = new mysqli($db_host,$db_user,$db_pass,$db_name,$db_port);
    
    if($db->connect_error){
        echo $db->connect_error;
        die();
    }
?>