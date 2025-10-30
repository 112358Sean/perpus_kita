<?php

$db = mysqli_connect('localhost', '202410102030', 'secret', 'uas202410102030');

if($db === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
?>
