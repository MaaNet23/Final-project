<?php

include "db.php";

$id = (int)$_GET['id'];

$sql = "DELETE FROM stock WHERE id=$id";

if ($conn->query($sql)) {
    header("Location: index.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>