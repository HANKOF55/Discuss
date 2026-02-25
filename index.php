<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discuss project</title>
    <?php include("./client/commonFiles.php") ?>
</head>
<body>

<?php 
    include("./client/header.php");
 ?>
<?php

   

    if(isset($_GET["signup"]) && !isset($_SESSION["user"])){
        include("./client/signup.php");
    } else if(isset($_GET["login"]) && !isset($_SESSION["user"])) {
        include("./client/login.php"); 
    } else if(isset($_GET["ask"]) && isset($_SESSION["user"])){ 
        include("./client/ask.php");
    } else if(isset($_GET["q-id"])){
        $qid = $_GET["q-id"];
        include("./client/question_details.php"); 
    } else if(isset($_GET["c-id"])){
        $cid = $_GET["c-id"];
        include("./client/questions.php"); 
    } else if(isset($_GET["u-id"])){
        $uid = $_GET["u-id"];
         include("./client/questions.php");
    } else if(isset($_GET["latest"])){
        include("./client/questions.php");
    }
     else  if(isset($_GET["home"])){
        include("./client/questions.php"); 
    } else {
        include("./client/questions.php");
    }

// include("./client/signup.php") ?>

</body>
</html>