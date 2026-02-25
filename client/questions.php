<div class="d-flex flex-row align-items-start gap-5 container">

    <div class="col-7">
        <h1 class="heading offset-sm-3">Questions</h1>
        <?php
        include("./common/db.php");
         if(isset($_GET["c-id"])){
            $category_id = (int) $_GET["c-id"];
            $query = $conn->prepare("SELECT * FROM questions WHERE id = ?");
            $query->bind_param("i", $category_id);
        } else if(isset($_GET["u-id"])){
            $user_id = (int) $_GET["u-id"];
            $query = $conn->prepare("SELECT * FROM questions WHERE user_id = ?");
            $query->bind_param("i", $user_id);
        } else if(isset($_GET["latest"])){
            $query = $conn->prepare("SELECT * FROM questions ORDER BY id desc");
        } else {
            $query = $conn->prepare("SELECT * FROM questions");
        }

        $query->execute();
        $result = $query->get_result();

         if($result->num_rows > 0){
            foreach($result as $question){
                $id = $question["id"];
                echo "<div class='card mb-3 flex-row align-items-center px-3'>
                <div class='card-body'>
                <h5 class='card-title text-primary'>{$question['title']}</h5>
                <p class='card-text'>{$question['description']}</p>  
                </div>  
                <a class='btn btn-primary' href='?q-id=$id'>View Answers</a>
                </div>";
                
                
                }
        }
        
        ?>

</div>

<div class="col-4">
    <?php include("./client/categorylist.php") ?>
</div>
</div>