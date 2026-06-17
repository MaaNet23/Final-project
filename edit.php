
<?php include "db.php"; ?>

<?php

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$data = $conn->query("SELECT * FROM stock WHERE id=$id")->fetch_assoc();

if (!$data) {
    die("Stock not found");
}


if (isset($_POST['update'])) {

    $brand  = $_POST['brand'];
    $model  = $_POST['model'];
    $price  = $_POST['price'];
    $qty    = $_POST['qty'];
    $country = $_POST['country'];
    $image =$_POST['image'];

    $conn->query("UPDATE stock
                  SET brand='$brand',
                      model='$model',
                      price='$price',
                      qty='$qty',
                      country='$country',
                      image='$image'
                  WHERE id=$id");

    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Update Stock</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header">
            <h3>Update Stock</h3>
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label>Brand</label>
                    <input type="text"
                           name="brand"
                           class="form-control"
                           value="<?= $data['brand']; ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label>Model</label>
                    <input type="text"
                           name="model"
                           class="form-control"
                           value="<?= $data['model']; ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label>Price</label>
                    <input type="number"
                           name="price"
                           class="form-control"
                           value="<?= $data['price']; ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label>Quantity</label>
                    <input type="number"
                           name="qty"
                           class="form-control"
                           value="<?= $data['qty']; ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label>Country</label>
                    <input type="text"
                           name="country"
                           class="form-control"
                           value="<?= $data['country']; ?>"
                           required>
                </div>

               <div class="mb-3">
                    <label>Image</label>
                    <input type="file"
                           name="image"
                           class="form-control"
                           value="<?= $data['image']; ?>"
                           required>
                </div>
               </div>

                <a href="index.php" class="btn btn-danger">
                    Back
                </a>

                <button type="submit"
                        name="update"
                        class="btn btn-success">
                    Update
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>
```
