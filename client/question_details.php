<div class="container d-flex flex-row align-items-start gap-5">
    
   
<div class="col-8">
    <h1 class="heading">Questions</h1>
    <?php
        include("./common/db.php");

        // defensive casting best for production code to prevent sql injection and other security issues
        $question_id = (int) $_GET["q-id"];
        $question_query = $conn->prepare("SELECT * FROM questions WHERE id = ?");
        $question_query->bind_param("i", $question_id);
        $question_query->execute();
        $result_question = $question_query->get_result();
        $category_id = $result_question->fetch_assoc()["category"];
        
        if($result_question->num_rows > 0){
            foreach($result_question as $question){  
                echo "<div class='card mb-3'>
                        <div class='card-body'>
                            <h5 class='card-title'>{$question['title']}</h5>
                            <p class='card-text'>{$question['description']}</p>
                            <form method='post' action='/practice_projects/Discusss/server/request.php'>
                                <input type='hidden' name='question_id' value='{$question['id']}'>
                                <textarea class='form-control' rows='5' name='answer_text' placeholder='Write your answer here...'></textarea>
                                <button type='submit' class='btn btn-primary mt-3' name='submit_answer'>Submit Answer</button>
                            </form>

                        </div>
                        </div>";
            }
        }

        
        $answers_query = $conn->prepare("SELECT * FROM answers WHERE question_id = ?");
        $answers_query->bind_param("i", $question_id);
        $answers_query->execute();
        $result_answers = $answers_query->get_result();

        if($result_answers->num_rows > 0){
            echo "<h2>Answers</h2>";
            foreach($result_answers as $answer){
                $answer_text = $answer["answer"];
                echo "<div class='card mb-3'>
                             <ul class='list-group list-group-flush'>
                                <li class='list-group-item'>user: {$answer['user_id']}: {$answer['answer']}</li>
                            </ul>
                         
                        </div>";
            }
        }

    
    ?>
</div>

<div class="col-4">
    <h1 class="heading">Similar Questions</h1>
    <?php

    $cid = $category_id;
    $query = $conn->prepare("SELECT * FROM questions WHERE id = ?");
    $query->bind_param("i", $cid);
    $query->execute();
    
    $result = $query->get_result();
    $row = $result->fetch_assoc();
   
    if($result->num_rows > 0){
        $question = $result->fetch_assoc();
        foreach($result as $question){
            echo "<div class='card mb-3'>
                    <div class='card-body'>
                        <a href='?q-id={$question['id']}'><p class='card-text'>{$question['description']}</p></a>          
                    </div>
                </div>";
        }
    }
    ?>
</div>

 </div>