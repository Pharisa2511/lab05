<?php
require("connect_db.php");

if (isset($_GET['id'])) {
    $id_to_delete = mysqli_real_escape_string($conn, $_GET['id']);
    $sql = "DELETE FROM exam_results WHERE id = $id_to_delete";

    if (mysqli_query($conn, $sql)) {
        header("Location: exam_result_list.php");
        exit;
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    echo "No ID provided.";
}
mysqli_close($conn);
?>