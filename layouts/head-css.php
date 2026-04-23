<?php 
// Use base_path if defined, otherwise use current directory
$asset_path = isset($base_path) ? $base_path : '';
?>
<!-- Theme Config Js -->
<script src="<?php echo $asset_path; ?>assets/js/config.js"></script>

<!-- App css -->
<link href="<?php echo $asset_path; ?>assets/css/app.min.css" rel="stylesheet" type="text/css" id="app-style" />

<!-- Icons css -->
<link href="<?php echo $asset_path; ?>assets/css/icons.min.css" rel="stylesheet" type="text/css" />

<!-- Select2 css -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- <link href="<?php echo $asset_path; ?>assets/css/select2-custom.css" rel="stylesheet" type="text/css" /> -->

<!-- DataTables css
<link href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" rel="stylesheet" />
<link href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css" rel="stylesheet" />
<link href="https://cdn.datatables.net/fixedcolumns/4.2.2/css/fixedColumns.dataTables.min.css" rel="stylesheet" /> -->
