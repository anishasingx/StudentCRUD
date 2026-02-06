<?php
  require './db.php';

  if($_SERVER["REQUEST_METHOD"] == "POST")
    {
      if(isset($_POST['email']))
      {
        $email = $_POST['email'];
        try
        {
          // SQL to delete a record
          $sql = "DELETE FROM students WHERE email=?";
          $stmt = $conn->prepare($sql);
         
          $stmt->execute([$email]);
          header("Location: index.php?msg=studentDeleted");
          exit;
        } catch(PDOException $e) {
          echo "Error deleting record: " .$sql . "<br>" . $e->getMessage();
        }
      }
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
    header("Location: index.php?msg=studentDeleted");
    exit;
  }
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body >
    <h1 class="bg-primary text-center text-white p-3">Delete Student</h1>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" class="bg-secondary m-3 p-3 text-white fw-bold" >
      <label class="form-label">Name</label>
      <input type="text" name="name" class="form-control mb-3" value="<?php echo $student['name']?>" placeholder="eg.Anisha" readonly >
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control mb-3" value="<?php echo $student['email']?>" placeholder="eg.anisha@gmail.com" readonly >
      <label class="form-label">City</label>
      <input type="text" name="city" class="form-control mb-3" value="<?php echo $student['city']?>" placeholder="eg.city" readonly>
      <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Are you sure you want to delete this student?');">Delete</button>
    </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>