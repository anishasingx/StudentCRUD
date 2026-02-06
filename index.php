<?php
  require './db.php';

  try
  {
    $sql = "SELECT * FROM students";
    $result = $conn->query($sql);
  }
  catch(PDOException $e)
  {
    echo $e->getMessage();
  }
  
  $conn = null;
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>sTUDENT crud pROJECT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <h1 class="text-center bg-primary text-white p-3 display-2">All Student</h1>
    <a href="insert.php" class="btn btn-primary m-3" >Add Student</a>click here to add students
    <table class="table">
      <thead>
        <tr class="table-dark">
          <th>Full Name</th>
          <th>Email</th>
          <th>City</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
          // Process the result set
          if ($result->rowCount() > 0)
          {
            // Output data of each row
            while($row = $result->fetch()) {
              echo "<tr>";
              echo "<td>" . $row['name'] . "</td>";
              echo "<td>" . $row['email'] . "</td>";
              echo "<td>" . $row['city'] . "</td>";
              echo "<td>";
                echo "<a href='./update.php?id=" . $row['id'] . "' class='btn btn-warning btn-sm me-2'>Update</a>";
                echo "<a href='./delete.php?id=" . $row['id'] . "' class='btn btn-danger btn-sm me-2'>Delete</a>";
              echo "</td>";
              echo "</tr>";
            }
            unset($result);
          }  
          else {
            echo "No records found.";
          }
        ?>
      </tbody>
    </table>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>