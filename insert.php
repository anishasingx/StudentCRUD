<?php
  require './db.php';

 if ($_SERVER["REQUEST_METHOD"] == "POST")
  {
    $name= test_input($_POST["name"]);
    $email = test_input($_POST["email"]);
    $city = test_input($_POST["city"]);

    try
    {
      $sql = "INSERT INTO students (name, email, city)
      VALUES ('$name', '$email' , '$city')";

      $conn->exec($sql);

      $success = "Student Inserted successfully...";
    }
    catch(PDOException $e)
    {
    echo $sql . "<br>" . $e->getMessage();
    }

  }    
  function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
  }
  
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Insert Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body >
    <h1 class="bg-primary text-center text-white p-3">Insert Student</h1>
    <?php
    if(isset($success))
    {
      echo "<div class='alert alert-success'>" . $success . "</div>";
    }
    ?>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" class="bg-secondary m-3 p-3 text-white fw-bold">
      <label class="form-label">Name</label>
      <input type="text" name="name" class="form-control mb-3" placeholder="eg.anisha" required>
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control mb-3" placeholder="eg.anisha@gmail.com" required >
      <label class="form-label">City</label>
      <input type="text" name="city" class="form-control mb-3" placeholder="eg.Ranchi" required>
      <button type="submit" class="btn btn-primary w-100">Update</button>
    </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>