<select name="category" id="category" class="form-control mt-2 w-100 ">

                <option value="">Select A Category</option>
                <?php
                    include("./common/db.php");
                    $query = "SELECT * FROM category";
                    $result = $conn->query($query);

                    foreach($result as $row){
                            $name = ucfirst(htmlspecialchars($row['name']));
                            $id = htmlspecialchars($row['id']);
                            echo "<option value=\"$id\">$name</option>";
                        }

                ?>

</select>