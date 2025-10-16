<?php
session_start();
include 'includes/connection.php';

if ((isset($_GET["email"]))&&(isset($_GET["password"])))
{
    
 // prepare sql and bind parameters
  $stmt = $conn->prepare("SELECT * FROM users WHERE email=:email AND `password`=:password");

  $stmt->bindParam(':password', $password);
  $stmt->bindParam(':email', $email);

  $password = $_GET["password"];
  $email = $_GET["email"];
  $stmt->execute();
   
    
    // set the resulting array to associative
    $result = $stmt->setFetchMode(PDO::FETCH_ASSOC);

    //print all values in $result
    foreach($stmt->fetchAll() as $k=>$v) {
        $_SESSION["login"] = "true";
        header('Location: overzichtspagina.php');
        exit();
    }

    



}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .row{
            background:red;
            display:block;
            height:30px;
            border:1px solid black;
        }
        </style>
</head>
<body>


<br>

<?php


  $stmt = $conn->prepare("SELECT * FROM users");
  $stmt->execute();

  // set the resulting array to associative
  $result = $stmt->setFetchMode(PDO::FETCH_ASSOC);

  //print all values in $result
    foreach($stmt->fetchAll() as $k=>$v) {
        //echo "<div class='row'>user_id: " . $v['user_id']. " - email: " . $v['email']. " " . $v['password']. "</div>";
    }

  

$conn = null;

?>

<form method="GET" action="index.php">
<input type="text" name="email" required placeholder="email"/>
<input type="password" required name="password"/>
<input type="submit" name="submit" value="vesturen"/>

</form>



</body>
</html>