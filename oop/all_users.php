<?php

require "index.php";


/**
 * test oop functionality
 * test create
 *
 * */

$data=["name"=>"Abdallah", "email"=>"ex@gmail.com", "password"=>"000000"];
$data['password']=password_hash($data['password'], PASSWORD_DEFAULT);
$database->create("users", $data);
echo "user created";

/**
 * test update
 */
$data2=["name"=>"Abdallah Ehab", "email"=>"exxxw@gmail.com", "password"=>"000000"];
$database->update("users", $data2, 5);
echo "user updated";

$allUsers=$database->index("users");






?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php
    require "../style/navbar.php";
?>


<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">All Users</h2>
       <a href="create.php" class="btn btn-sm btn-success">Add New Users</a>

        </div>
    </div>
    <div class="row">
        <?php
        // require "connection.php";
        // require "AllUsers.php";
        // var_dump($connection);
        echo "<br> ******************** <br>";

            if (!empty($allUsers)) {
                foreach ($allUsers as $user) {
                    echo '
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">' . htmlspecialchars($user['name']) . '</h5>
                                <p class="card-text">
                                    <strong>Email:</strong> ' . htmlspecialchars($user['email']) . '<br>
                                </p>
                            </div>
                            <div class="card-footer bg-white border-top text-center">
                                <a href="show.php?id=' . $user['id'] . '" class="btn btn-sm btn-warning">Show</a>
                                <a href="edit.php?id=' . $user['id'] . '" class="btn btn-sm btn-primary">Edit</a>
                                <a href="delete.php?id=' . $user['id'] . '" class="btn btn-sm btn-danger">Delete</a>
                            </div>
                        </div>
                    </div>
                    ';
                }
            } else {
                echo '<div class="col-12"><p class="text-muted text-center">No users found.</p></div>';
            }
        ?>
    </div>
</div>



<?php  require "../style/bootstrap_js.php";?>

</body>
</html>