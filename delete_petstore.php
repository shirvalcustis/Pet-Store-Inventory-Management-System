<?php
require_once "../global/connection.php";

$pst_id = filter_input(INPUT_POST, 'pst_id', FILTER_VALIDATE_INT);

if ($pst_id != null) {
    $query = "DELETE FROM petstore WHERE pst_id = :pst_id";
    $statement = $db->prepare($query);
    $statement->bindValue(':pst_id', $pst_id);
    $statement->execute();
    $statement->closeCursor();
}

header("Location: index.php");
exit();
?>
