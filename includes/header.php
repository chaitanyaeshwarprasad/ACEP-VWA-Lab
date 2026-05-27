<!DOCTYPE html>
<html lang="en" data-base="<?php echo htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8'); ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="ACEP Shop - Premium Tech Electronics Store">
  <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | ACEP Shop' : 'ACEP Shop - Premium Electronics'; ?></title>
  <link rel="stylesheet" href="<?php echo acep_asset_url('bootstrap.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo acep_asset_url('bootstrap-icons.min.css'); ?>">
  <style>
    @font-face {
      font-display: swap;
      font-family: "bootstrap-icons";
      src: url("<?php echo acep_asset_url('fonts/bootstrap-icons.woff2'); ?>") format("woff2"),
           url("<?php echo acep_asset_url('fonts/bootstrap-icons.woff'); ?>") format("woff");
    }
  </style>
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body>
<?php require_once __DIR__ . '/navbar.php'; ?>


