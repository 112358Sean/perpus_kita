<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" href="index.css">
    <title>Add Data</title>
  </head>
  <body>
    <div id="main2">
      <div id = "header2"><center>Want to Change Or Add? Cool!</center></div>
      <br>
      <form method="POST" action="input_sql.php">
        <input type="hidden" name="film_id" value="<?php if (isset($_GET['id'])) echo $_GET['id']; else echo 0 ?>"/>
        <div class="container my-3">
          <div class = "mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title">
          </div>
          <div class = "mb-3">
            <label for="description" class="form-label">Description</label>
            <input type="text" class="form-control" id="description" name="description">
          </div>
          <div class = "mb-3">
            <label for="release_year" class="form-label">Release Year</label>
            <input type="numeric" class="form-control" id="release_year" name="release_year">
          </div>
          <div class = "mb-3">
            <label for="rental_duration" class="form-label">Rental Duration</label>
            <input type="numeric" class="form-control" id="rental_duration" name="rental_duration">
          </div>
          <div class = "mb-3">
            <label for="rental_rate" class="form-label">Rental Rate</label>
            <input type="numeric" class="form-control" id="rental_rate" name="rental_rate">
          </div>
          <div class = "mb-3">
            <label for="length" class="form-label">Length</label>
            <input type="numeric" class="form-control" id="length" name="length">
          </div>
          <div class = "mb-3">
            <label for="replacement_cost" class="form-label">Replacement Cost</label>
            <input type="numeric" class="form-control" id="replacement_cost" name="replacement_cost">
          </div>
          <div class = "mb-3">
            <label for="rating" class="form-label">Rating</label>
            <input type="text" class="form-control" id="rating" name="rating">
          </div>
          <div class = "mb-3">
            <label for="special_features" class="form-label">Special Features</label>
            <input type="text" class="form-control" id="special_features" name="special_features">
          </div>
          <button type="submit" class="btn btn-primary">JUST DO IT!</button>
          <a class="btn btn-danger btn-sm" href = "main.php">Or Go Back?</a>
        </div>
      </form>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
      <br>
    </div>
  </body>
</html>
