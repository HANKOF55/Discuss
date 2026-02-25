<div>
    <h1 class="heading offset-sm-3">Categories</h1>
    <?php
    // include("../common/db.php");

    $query = $conn->prepare("SELECT * FROM category");
    $query->execute();
    $result = $query->get_result();
    
    if ($result->num_rows > 0) {
        echo "<div class='card-body'>
        <div class='card mb-3 flex-row align-items-center px-3'>
        <ul class='list-group list-group-flush'>";
        foreach ($result as $categorie) {
            $id = $categorie['id'];
            echo "<li class='list-group-item'><a href='?c-id=$id'>" . ucfirst($categorie['name']) . "</a></li>";
            }
        echo "</ul>
        </div>
      </div>";
    }

    ?>
</div>