<?php
ob_start();

require_once("connect.php");
if ($_POST['film_id'] == 0) {
  $sql = "INSERT into film VALUES (NULL,'" . $_POST['title'] ."', '" . $_POST['description'] ."', '" . $_POST['release_year'] ."', 1, NULL, '" . $_POST['rental_duration'] ."', '" . $_POST['rental_rate'] ."', '" . $_POST['length'] ."', '" . $_POST['replacement_cost'] ."', '" . $_POST['rating'] ."', '" . $_POST['special_features'] ."', NOW() )";
}
else {
  $sql = "UPDATE film SET title = '" . $_POST['title'] ."', description = '" . $_POST['description'] ."', release_year = '" . $_POST['release_year'] ."', rental_duration = '" . $_POST['rental_duration'] ."', rental_rate = '" . $_POST['rental_rate'] ."',  length = '" . $_POST['length'] ."', replacement_cost = '" . $_POST['replacement_cost'] ."', rating = '" . $_POST['rating'] ."', special_features = '" . $_POST['special_features'] ."', last_update = NOW() where film_id = ". $_POST['film_id'] ."";
};

$result = $db->query($sql);
echo "<script type='text/javascript'> document.location = 'main.php'; </script>";

?>
