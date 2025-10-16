<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OVERZICHT</title>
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
    <?php
    include 'includes/connection.php';
?>

<br>
OVERZICHT
<?php


        session_start();
        if ($_SESSION["login"] == "true")
        {
            
        }
        else
        {
            header('Location: index.php');
        }

  $stmt = $conn->prepare("SELECT * FROM users");
  $stmt->execute();

  // set the resulting array to associative
  $result = $stmt->setFetchMode(PDO::FETCH_ASSOC);

  //print all values in $result
    foreach($stmt->fetchAll() as $k=>$v) {
        echo "<div class='row'>user_id: " . $v['user_id']. " - email: " . $v['email']. " " . $v['password']. "</div>";
    }

  

$conn = null;

?>
test
<a href="logout.php">logout</a>  
</body>
</html>