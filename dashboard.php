<?php include "db.php"; ?>

<?php

$result = $conn->query("SELECT * FROM stock");

?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-3">

        <div class="card-header bg-dark text-white">
            <h3>Stock Dashboard</h3>
        </div>

        <div class="card-body">
            <table class="table table-bordered">

                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Brand</th>
                    <th>Model</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Country</th>
                    <th>Action</th>
                </tr>

                <?php while ($row = $result->fetch_assoc()) { ?>
                <form method="POST" enctype="multipart/form-data">

                    <tr>
                        <td><?= $row['id']; ?></td>
                        <td>
                            <?= $row['image']; ?>
                            <img src="uploads/<?= $row['image']; ?>" width="100">
                        </td>
                        <td><?= $row['brand']; ?></td>
                        <td><?= $row['model']; ?></td>
                        <td>$<?= $row['price']; ?></td>
                        <td><?= $row['qty']; ?></td>
                        <td><?= $row['country']; ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>

                            <a href="delete.php?id=<?= $row['id'] ?>"
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('Juii mix ban Jong lub Vea?')">
                                Delete
                            </a>

                        </td>
                    </tr>



                <?php } ?>

            </table>

        </div>

    </div>

    </div>
</body>

</html>