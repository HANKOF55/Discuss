<?php

session_start();

include("../common/db.php");

// checking request method is post 
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // check if the post value is signup
    // signup functionality         
    if (isset($_POST["signup"])) {

        $username = $_POST["username"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $address = $_POST["address"];

        // this will also work 
        // $user = $conn->prepare("INSERT INTO users (`username`, `email`, `password`, `address`)
        //                 VALUES ('$username', '$email', '$password', '$address');");

        // but the safe and professional way is this one 
        $user = $conn->prepare("
                                    INSERT INTO users (`username`, `password`, `email`, `address`)
                                    VALUES(?, ?, ?, ?)
                                    ");

        if ($user === false) {
            die($conn->error);
        }

        $user->bind_param("ssss", $username, $password, $email, $address);

        $result = $user->execute();

        if (!$result) {
            die("Execute failed: " . $user->error);
        }

        if ($result) {
            $_SESSION["user"] = ["username" => $username, "email" => $email, "user_id" => $user->insert_id];
       
            header("Location: /practice_projects/Discusss/");
        }else {
            echo "Failed to sign up. Please try again.";
        }
    }

    // check if the post value is login
    // login functionality
    else if(isset($_POST["login"])){


        $email = trim($_POST["email"]);
        $password = trim($_POST["password"]);

        $user = $conn->prepare("
                                SELECT id, username, email, password FROM users where email = ? ;
                                ");

        if ($user === false) {
            die($conn->error);
        }

        $user->bind_param("s", $email); 
        $user->execute();

        $result = $user->get_result();

        // get_result() returns an object even if zero rows
        if ($result->num_rows > 0) {

            $row = $result->fetch_assoc();
 
            if($row["password"] === $password){
                $_SESSION["user"] = ["username" => $row["username"], "email" => $email, "user_id" => $row["id"]];
            }

            header("Location: /practice_projects/Discusss/");
        }else{
            echo "Invalid email or password. Please try again.";
        }
    }


   else if(isset($_POST["ask_question"])){

        $title = $_POST["title"];
        $category_id = $_POST["category"];
        $description = $_POST["description"];  
        $user_id = $_SESSION["user"]["user_id"];

        // echo $title, $category_id, $description;

         $question = $conn->prepare("
                                    INSERT INTO questions (`title`, `description`, `category`, `user_id`)
                                    VALUES(?, ?, ?, ?);
                                    ");

        $question->bind_param("ssii", $title, $description, $category_id, $user_id);

        $result = $question->execute();

           if (!$result) {
            die("Execute failed: " . $question->error);
           }

        if($result){
            header("Location: /practice_projects/Discusss/");
        } else {
            echo "Failed to ask question. Please try again.";
        }
    }



    else if(isset($_POST["submit_answer"])){

        $answer = $_POST["answer_text"];
        $question_id = $_POST["question_id"];
        $user_id = $_SESSION["user"]["user_id"];

        $answer_query = $conn->prepare("
                        INSERT INTO answers (`answer`, `question_id`, `user_id`)
                        VALUES(?, ?, ?);
                        ");

        $answer_query->bind_param("sii", $answer, $question_id, $user_id);

        $result = $answer_query->execute();

            
        if($result){
            header("Location: /practice_projects/Discusss/?q-id=$question_id");
        } else {
            die("Execute failed: " . $answer_query->error);
            echo "Failed to submit answer. Please try again.";
        }

    }




    }
    //logout functionality
if(isset($_GET["logout"])){
    session_unset();
    session_destroy();
    header("Location: /practice_projects/Discusss/");
}    

exit;

?>