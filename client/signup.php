<div class="container mx-auto w-fu">
    <form action="./server/request.php" method="post">
        <h1 class="text-center">Signup </h1>
        
        <div class="col-6 offset-sm-3 mb-3">
            <label for="username" class="form-label">User Name</label>
            <input type="text" class="form-control" id="username" name="username" placeholder="enter your username">
        </div>

        <div class="col-6 offset-sm-3 mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="enter your email">
        </div>
       
        <div class="col-6 offset-sm-3 mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="enter your password">
        </div>
        
        <div class="col-6 offset-sm-3 mb-3 ">
            <label for="address" class="form-label">Address</label>
            <input type="text" class="form-control" id="address" name="address" placeholder="enter your address">
        </div>
        
        <button type="submit" class="btn btn-primary mt-3 offset-sm-3" name="signup">signup</button>
    </form>
</div>