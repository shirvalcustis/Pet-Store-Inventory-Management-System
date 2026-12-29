<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Pet Store entry form for LIS 4381 Assignment 5">
<meta name="author" content="Shirval Custis">
<link rel="icon" href="favicon.ico">
<title>lis4381 - Assignment 5</title>

<?php include_once("../css/include_css.php"); ?>
</head>

<body>
<?php include_once("../global/nav.php"); ?>

<div class="container">
  <div class="starter-template">
    <div class="page-header">
      <?php include_once("global/header.php"); ?> 
    </div>

    <h2>Pet Store Form</h2>

    <form id="petstoreForm" method="post" class="form-horizontal" action="add_petstore_process.php">

      <div class="form-group">
  <label class="col-sm-4 control-label">Name:</label>
  <div class="col-sm-4">
    <input type="text" class="form-control" name="pst_name"  placeholder="(max 30 characters)">
  </div>
</div>

<div class="form-group">
  <label class="col-sm-4 control-label">Street:</label>
  <div class="col-sm-4">
    <input type="text" class="form-control" name="pst_street"  placeholder="(max 30 characters)">
  </div>
</div>

<div class="form-group">
  <label class="col-sm-4 control-label">City:</label>
  <div class="col-sm-4">
    <input type="text" class="form-control" name="pst_city" placeholder="(max 30 characters)">
  </div>
</div>

<div class="form-group">
  <label class="col-sm-4 control-label">State:</label>
  <div class="col-sm-4">
    <input type="text" class="form-control" name="pst_state"  placeholder="2 letters">
  </div>
</div>

<div class="form-group">
  <label class="col-sm-4 control-label">Zip:</label>
  <div class="col-sm-4">
    <input type="text" class="form-control" name="pst_zip" placeholder="5 to 9 digits">
  </div>
</div>

<div class="form-group">
  <label class="col-sm-4 control-label">Phone:</label>
  <div class="col-sm-4">
    <input type="text" class="form-control" name="pst_phone"  placeholder="10 digits">
  </div>
</div>

<div class="form-group">
  <label class="col-sm-4 control-label">Email:</label>
  <div class="col-sm-4">
    <input type="email" class="form-control" name="pst_email"  placeholder="email@example.com">
  </div>
</div>

<div class="form-group">
  <label class="col-sm-4 control-label">URL:</label>
  <div class="col-sm-4">
    <input type="url" class="form-control" name="pst_url"  placeholder="http://example.com">
  </div>
</div>

<div class="form-group">
  <label class="col-sm-4 control-label">YTD Sales:</label>
  <div class="col-sm-4">
    <input type="text" class="form-control" name="pst_ytd_sales"  placeholder="Numbers only">
  </div>
</div>


      <div class="form-group">
        <label class="col-sm-4 control-label">Notes:</label>
        <div class="col-sm-4">
          <textarea class="form-control" name="pst_notes" rows="3" ></textarea>
        </div>
      </div>

      <div class="form-group">
        <div class="col-sm-6 col-sm-offset-3">
          <button type="submit" class="btn btn-primary" name="add" value="Add">Add</button>
        </div>
      </div>
    </form>

    <?php include_once "global/footer.php"; ?>
  </div>
</div>

<?php //include_once("../js/include_js.php"); ?>

<script type="text/javascript">
$(document).ready(function() {
  $('#petstoreForm').formValidation({
    message: 'This value is not valid',
    icon: {
      valid: 'fa fa-check',
      invalid: 'fa fa-times',
      validating: 'fa fa-refresh'
    },
    fields: {
      pst_name: {
        validators: {
          notEmpty: { message: 'Name required' },
          stringLength: { min: 1, max: 30, message: 'No more than 30 characters' },
          regexp: {
            regexp: /^[\w\-\s]+$/,
            message: 'Only letters, numbers, hyphens, and underscores allowed'
          }
        }
      },
      pst_street: {
        validators: {
          notEmpty: { message: 'Street required' },
          stringLength: { min: 1, max: 30 },
          regexp: {
            regexp: /^[a-zA-Z0-9,\-\s\.]+$/,
            message: 'Letters, numbers, commas, hyphens, or periods only'
          }
        }
      },
      pst_city: {
        validators: {
          notEmpty: { message: 'City required' },
          stringLength: { min: 1, max: 30 },
          regexp: {
            regexp: /^[a-zA-Z0-9\-\s]+$/,
            message: 'Letters, numbers, hyphens, and spaces only'
          }
        }
      },
      pst_state: {
        validators: {
          notEmpty: { message: 'State required' },
          stringLength: { min: 2, max: 2, message: 'Must be 2 letters' },
          regexp: { regexp: /^[A-Za-z]+$/, message: 'Letters only' }
        }
      },
      pst_zip: {
        validators: {
          notEmpty: { message: 'Zip required' },
          stringLength: { min: 5, max: 9 },
          regexp: { regexp: /^[0-9]+$/, message: 'Numbers only' }
        }
      },
      pst_phone: {
        validators: {
          notEmpty: { message: 'Phone required' },
          stringLength: { min: 10, max: 10, message: 'Must be 10 digits' },
          regexp: { regexp: /^[0-9]+$/, message: 'Numbers only' }
        }
      },
      pst_email: {
        validators: {
          notEmpty: { message: 'Email required' },
          emailAddress: { message: 'Enter a valid email address' }
        }
      },
      pst_url: {
        validators: {
          notEmpty: { message: 'URL required' },
          uri: { message: 'Enter a valid URL' },
          stringLength: { max: 100, message: 'No more than 100 characters' }
        }
      },
      pst_ytd_sales: {
        validators: {
          notEmpty: { message: 'YTD Sales required' },
          stringLength: { max: 10, message: 'Max 10 digits' },
          regexp: {
            regexp: /^[0-9]*\.?[0-9]+$/,
            message: 'Numbers and optional decimal point only'
          }
        }
      }
    }
  });
});
</script>
</body>
</html>
