<?php
require 'index.php';
$user_id=$_SESSION['login_id'];

if(!isset($user_id)){
    header("location:login.php?error=you must login first");
    exit();
}
else{
    require 'home.php';

    ///////////
      if (isset($_POST['delete'])) {
        $deleteQuery = $connection->prepare("DELETE FROM users WHERE id = :id");
        $deleteQuery->bindParam(':id', $user_id, PDO::PARAM_INT);

        if ($deleteQuery->execute()) {
            exit();
        }
    }////////////////



  $userData="select * from users where id=$user_id";
  $user=$connection->query($userData)->fetch(PDO::FETCH_ASSOC);

  echo "<table class='table table-bordered w-50 m-auto text-center'>";

  echo "<thead>";
  echo "<tr>";
  echo "<th>Name</th>";
  echo "<th>Email</th>";
  echo "<th>Actions</th>";
  echo "</tr>";
  echo "</thead>";
  echo "<tbody>";
  echo "<tr>";
  echo "<td>" . $user['name'] . "</td>";
  echo "<td>" . $user['email'] . "</td>";
  echo "<td>
 <a href='edit.php?id=" . $user['id'] . "' class='btn btn-warning'>Edit</a>
  <form method='POST' style='display:inline-block'>
                <button type='submit' name='delete' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this user?')\">Delete</button>
            </form>
            </td>";
  echo "</tr>";
  echo "</tbody>";
  echo "</table>";
}



?>