<?php
require_once("connect.php");
$sql = "DELETE from film where film_id = ". $_GET['id'] ."";
$result = $db->query($sql);
echo "<script type='text/javascript'> document.location = 'main.php'; </script>";

?>
