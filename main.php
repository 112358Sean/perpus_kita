<?php require_once("connect.php");
  if (isset($_GET['index'])) {
    $sql = "SELECT * FROM film order by title limit {$_GET['index']}, 40";
  }
  else {
    $sql = "SELECT * FROM film order by title limit 0, 40";
  }
  $result = $db->query($sql);
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Tabel Film </title>
    <link rel="stylesheet" href="index.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-/bQdsTh/da6pkI1MST/rWKFNjaCP5gBSY4sEBT38Q/9RBh9AH40zEOg7Hlq2THRZ" crossorigin="anonymous"> </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
  </head>
  <body>
    <div id="main2">
      <div id = "header2"><center>Welcome Aboard! Have a Look Around!</center></div>
      <div class="container my-3">
        <div class="table-responsive">
          <div class = "text-end">
            <a class="btn btn-success btn-sm" href = "form.php"> Add Data </a>
          </div>
          <br>
          <table class= "table table-striped-bordered table-dark">
            <thead>
              <tr>
                <th class="align-middle text-center">ID</th>
                <th class="align-middle text-center">Title</th>
                <th class="align-middle text-center">Description</th>
                <th class="align-middle text-center">Release Year</th>
                <th class="align-middle text-center">Rental Duration</th>
                <th class="align-middle text-center">Rental Rate</th>
                <th class="align-middle text-center">Length</th>
                <th class="align-middle text-center">Replacement Cost</th>
                <th class="align-middle text-center">Rating</th>
                <th class="align-middle text-center">Last Update</th>
                <th class="align-middle text-center">Option</th>
              </tr>
            </thead>
            <tbody>
              <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td class="text-center"><?= $row['film_id']; ?></td>
                <td class="text-center"><?= $row['title']; ?></td>
                <td class="text-center"><?= $row['description']; ?></td>
                <td class="text-center"><?= $row['release_year']; ?></td>
                <td class="text-center"><?= $row['rental_duration']; ?></td>
                <td class="text-center"><?= $row['rental_rate'] ?></td>
                <td class="text-center"><?= $row['length']; ?></td>
                <td class="text-center"><?= $row['replacement_cost']; ?></td>
                <td class="text-center"><?= $row['rating']; ?></td>
                <td class="text-center"><?= $row['last_update']; ?></td>
                <td class="text-center">
                  <a class="btn btn-primary btn-sm" href = "form.php?id=<?=$row['film_id']?>"> Update </a>
                  <br><br>
                  <a class="btn btn-danger btn-sm" href = "delete.php?id=<?=$row['film_id']?>" onclick="return confirm ('Are you sure you want to delete data with ID <?=$row['film_id']?> ?')"> Delete </a>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php
        $count = "SELECT count(*) as total from film";
        $data_count = $db->query($count);
        $total = $data_count->fetch_assoc();
      ?>
      <nav aria-label="Page navigation example">
        <ul class="pagination justify-content-center">
          <li class="page-item"><a class="page-link" href="?index=<?php if(isset($_GET['index'])) { if ($_GET['index'] > 39) echo $_GET['index'] - 40; else echo 0; } else echo 0 ?>">Previous</a></li>
          <?php for ($i = 0; $i < $total['total']; $i += 40): ?>
          <li class="page-item"><a class="page-link" href="?index=<?=$i?>"><?=($i/40)+1?></a></li>
          <?php endfor; ?>
          <li class="page-item"><a class="page-link" href="?index=<?php if(isset($_GET['index'])) { if ($_GET['index'] < $total['total']-40) echo $_GET['index']+40; else echo ($_GET['index']);} else echo ($_GET['index']); ?>">Next</a></li>
        </ul>
      </nav>
    </div>
  </body>
</html>
<?php $db->close(); ?>
