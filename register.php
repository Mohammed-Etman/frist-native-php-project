<form action="db.php" method="post" enctype="multipart/form-data">
  <label for="fname">First name:</label><br>
  <input type="text" id="fname" name="f_name" placeholder="First name" required><br>

  <label for="lname">Last name:</label><br>
  <input type="text" id="lname" name="l_name" placeholder="Last Name" required><br>

  <label for="email">Email:</label><br>
  <input type="email" id="email" name="email" placeholder="Email" required><br>
  
  <label for="pass">Password:</label><br>
  <input type="password" id="pass" name="pass" placeholder="Pass" required><br>

  <label for="image">Profile Picture:</label><br>
  <input type="file" id="image" name="image" required><br><br>

  <input type="submit" value="Register">
</form>
<?php
    // 1- Get form inputs
    if(empty($_POST['f_name'])){
      echo"frist name is requred<br>";
  }else{
      
      $f_name = $_POST['f_name'];
  }
  if(empty($_POST['l_name'])){
      echo"last name is requred<br>";
  }else{
      
      $l_name = $_POST['l_name'];
  }
  if(empty($_POST['email'])){
      echo"frist email is requred<br>";
  }else{
      
      $email = $_POST['email'];
  }
  if(empty($_POST['pass'])){
      echo"password is requred <br>";
  }else{
      
      $password = $_POST['pass'];
  }
?>