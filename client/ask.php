<div class="container mx-auto w-fu">
    <form method="post" action="/practice_projects/Discusss/server/request.php">
        <h1 class="text-center">Ask a Question</h1>
        
        <div class="col-6 offset-sm-3 mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" placeholder="your question title">
        </div>
   
        <div class="col-6 offset-sm-3 mb-3">
            <label for="category" class="form-label">Category</labe l>
            <?php include("./client/category.php") ?>
        </div>
       
        <div class="col-6 offset-sm-3 mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="5" placeholder="your question details"></textarea>   
        </div>
        
        <button type="submit" class="btn btn-primary mt-3 offset-sm-3" name="ask_question">Ask Question</button>
    </form>
</div>