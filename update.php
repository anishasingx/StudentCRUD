<?php
  require './db.php';

 if ($_SERVER["REQUEST_METHOD"] == "POST")
  {
    $id = test_input($_POST['id']);
    $name= test_input($_POST["name"]);
    $email = test_input($_POST["email"]);
    $city = test_input($_POST["city"]);

    try
    {
      $sql = "UPDATE students SET name=?, email=?, city=? WHERE id=?";

      $stmt = $conn->prepare($sql);

      $result = $stmt->execute([$name, $email, $city, $id]);
      if($result)
      {
        header("Location: index.php?msg=id missing");
        exit;
      }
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
  if(isset($_GET['id']))
  {
    $id = $_GET['id'];
    try
    {
      $sql = "SELECT * FROM students Where id=?";

      // Prepare the SQL query template
      $stmt = $conn->prepare($sql);

      // Execute with values
      $stmt->execute([$id]);
      $student = $stmt->fetch(PDO::FETCH_ASSOC);


    } catch(PDOException $e) 
    {
     echo "Error: " . $e->getMessage();
    }
  }
  else
  {
    header("Location: index.php?msg=studentUpdated");
    exit;
  }
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Update Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body >
    <h1 class="bg-primary text-center text-white p-3">Update Student</h1>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" class="bg-secondary m-3 p-3 text-white fw-bold">

    <input type="hidden" name="id" value="<?php echo $student['id']?>">
      <label class="form-label">Name</label>
      <input type="text" name="name" class="form-control mb-3" placeholder="eg.anisha" value="<?php echo $student['name']?>" >
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control mb-3" placeholder="eg.anisha@gmail.com" value="<?php echo $student['email']?>" >
      <label class="form-label">City</label>
      <input type="text" name="city" class="form-control mb-3" placeholder="eg.Ranchi" value="<?php echo $student['city']?>" >
      <button type="submit" class="btn btn-warning w-100">Insert</button>
    </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>