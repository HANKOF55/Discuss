<nav class="navbar navbar-expand-lg bg-body-tertiary shadow-sm mb-4">
  <div class="container-fluid">
     <img style="width: 120px;" src="./public/logo.png" alt="Logo">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <a class="nav-link active" aria-current="page" href="?home=true">Home</a>

        <?php 
          if(isset($_SESSION["user"]["username"])){
            echo '<a class="nav-link" name="logout" href="./server/request.php?logout=true">Logout</a>';
            echo '<a class="nav-link rounded text-bg-primary" name="ask" href="?ask=true">Ask Question</a>';
            echo '<a class="nav-link" name="my_questions" href="?u-id='.$_SESSION['user']['user_id'].'">My Question</a>';
          } else{
            echo '<a class="nav-link" href="?login=true">Login</a>';
            echo '<a class="nav-link" href="?signup=true">SignUp</a>';
          }
        ?>

        <a class="nav-link" href="?latest=true">Latest Question</a>
      </div>
    </div>
  </div>
</nav>