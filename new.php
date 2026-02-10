

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basic Operations</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
   <link rel="stylesheet" href="style.css">
</head>
<body>
<h3>Performing basic Operations with PHP and MySQL</h3>
<?php

$conn = mysqli_connect("localhost", "root", "", "basic");

if (!$conn) {
    die("Connection failed");
}

mysqli_query($conn,"
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30),
    email VARCHAR(50),
    phone VARCHAR(15)
)
");

$name = "";
$email = "";
$phone = "";
$update_id = "";

if (isset($_GET['update_id'])) {
    $update_id = $_GET['update_id'];
    $res = mysqli_query($conn, "SELECT * FROM users WHERE id=$update_id");
    $row = mysqli_fetch_assoc($res);

    $name = $row['name'];
    $email = $row['email'];
    $phone = $row['phone'];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['delete_id'])) {
        $id = $_POST['delete_id'];
        mysqli_query($conn, "DELETE FROM users WHERE id=$id");
    }

    else if (!empty($_POST['update_id'])) {
        $id = $_POST['update_id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];

        mysqli_query($conn,
            "UPDATE users 
             SET name='$name', email='$email', phone='$phone'
             WHERE id=$id");
    }

    else {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];

        mysqli_query($conn,
            "INSERT INTO users(name,email,phone)
             VALUES('$name','$email','$phone')");
    }

    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM users");
?>

<form action=new.php method="post">
    <input type="hidden" name="update_id" value="<?php echo $update_id; ?>">

    <div class="form-group">
        <label>Name</label>
        <input type="text" class="form-control"
               name="name" value="<?php echo $name; ?>" required>
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" class="form-control"
               name="email" value="<?php echo $email; ?>" required>
    </div>

    <div class="form-group">
        <label>Phone</label>
        <input type="text" class="form-control"
               name="phone" value="<?php echo $phone; ?>" required>
    </div>

    <button class="btn btn-primary">
        <?php echo $update_id ? "Update" : "Submit"; ?>
    </button>
</form>

<div class="container">
<table class="table table-bordered">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Actions</th>
    </tr>

<?php
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['email']."</td>";
    echo "<td>".$row['phone']."</td>";
    echo "<td>
            <form method='post' style='display:inline'>
                <input type='hidden' name='delete_id' value='".$row['id']."'>
                <button class='btn btn-danger btn-sm'>Delete</button>
            </form>

            <a href='?update_id=".$row['id']."' 
               class='btn btn-warning btn-sm'>Update</a>
          </td>";
    echo "</tr>";
}
?>
</table>
</div>

</body>
</html>
