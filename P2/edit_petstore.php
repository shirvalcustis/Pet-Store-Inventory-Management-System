<?php
require_once "../global/connection.php";

// Get the pst_id from index.php
$pst_id = filter_input(INPUT_POST, 'pst_id', FILTER_VALIDATE_INT);

if ($pst_id === null || $pst_id === false) {
    echo "Invalid pet store ID.";
    exit();
}

// Get the existing pet store record
$query = "SELECT * FROM petstore WHERE pst_id = :pst_id";
$statement = $db->prepare($query);
$statement->bindValue(':pst_id', $pst_id, PDO::PARAM_INT);
$statement->execute();
$store = $statement->fetch(PDO::FETCH_ASSOC);
$statement->closeCursor();

if (!$store) {
    echo "Record not found.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Edit Pet Store</title>
<?php include_once("../css/include_css.php"); ?>
</head>

<body>
<?php include_once("../global/nav.php"); ?>

<div class="container">
  <div class="starter-template">
    <div class="page-header">
      <?php include_once("global/header.php"); ?> 
    </div>

    <h2>Edit Pet Store</h2>

    <form id="petstoreForm" method="post" class="form-horizontal" action="edit_petstore_process.php">

      <!-- Hidden field to pass pst_id -->
      <input type="hidden" name="pst_id" value="<?php echo htmlspecialchars($store['pst_id']); ?>">

      <div class="form-group">
        <label class="col-sm-4 control-label">Name:</label>
        <div class="col-sm-4">
          <input type="text" class="form-control" name="pst_name"
            value="<?php echo htmlspecialchars($store['pst_name']); ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="col-sm-4 control-label">Street:</label>
        <div class="col-sm-4">
          <input type="text" class="form-control" name="pst_street"
            value="<?php echo htmlspecialchars($store['pst_street']); ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="col-sm-4 control-label">City:</label>
        <div class="col-sm-4">
          <input type="text" class="form-control" name="pst_city"
            value="<?php echo htmlspecialchars($store['pst_city']); ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="col-sm-4 control-label">State:</label>
        <div class="col-sm-4">
          <input type="text" class="form-control" name="pst_state"
            value="<?php echo htmlspecialchars($store['pst_state']); ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="col-sm-4 control-label">Zip:</label>
        <div class="col-sm-4">
          <input type="text" class="form-control" name="pst_zip"
            value="<?php echo htmlspecialchars($store['pst_zip']); ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="col-sm-4 control-label">Phone:</label>
        <div class="col-sm-4">
          <input type="text" class="form-control" name="pst_phone"
            value="<?php echo htmlspecialchars($store['pst_phone']); ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="col-sm-4 control-label">Email:</label>
        <div class="col-sm-4">
          <input type="email" class="form-control" name="pst_email"
            value="<?php echo htmlspecialchars($store['pst_email']); ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="col-sm-4 control-label">URL:</label>
        <div class="col-sm-4">
          <input type="url" class="form-control" name="pst_url"
            value="<?php echo htmlspecialchars($store['pst_url']); ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="col-sm-4 control-label">YTD Sales:</label>
        <div class="col-sm-4">
          <input type="text" class="form-control" name="pst_ytd_sales"
            value="<?php echo htmlspecialchars($store['pst_ytd_sales']); ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="col-sm-4 control-label">Notes:</label>
        <div class="col-sm-4">
          <textarea class="form-control" name="pst_notes" rows="3"><?php echo htmlspecialchars($store['pst_notes']); ?></textarea>
        </div>
      </div>

      <div class="form-group">
        <div class="col-sm-6 col-sm-offset-3">
          <button type="submit" class="btn btn-primary">Update</button>
        </div>
      </div>

    </form>

    <?php include_once "global/footer.php"; ?>
  </div>
</div>

<?php //include_once("../js/include_js.php"); ?>
</body>
</html>
