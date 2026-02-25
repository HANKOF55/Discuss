<div class="container mx-auto w-fu">
    <form method="post" action="/practice_projects/Discusss/server/request.php">
        <h1 class="text-center">Login </h1>
        
        <div class="col-6 offset-sm-3 mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="enter your email">
        </div>
       
        <div class="col-6 offset-sm-3 mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="enter your password">
        </div>
        
        <button type="submit" class="btn btn-primary mt-3 offset-sm-3" name="login">login</button>
    </form>
</div>