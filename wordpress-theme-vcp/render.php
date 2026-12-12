<?php
if (!defined('ABSPATH')) exit;
$vcp = vcp_current();
$k = $vcp['key'];
?><!doctype html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php echo file_get_contents(VCP_DIR . "/pages/$k.head.html"); ?>
<?php wp_head(); ?>
</head>
<body <?php echo $vcp['body_attrs']; ?>>
<?php wp_body_open(); ?>
<?php echo file_get_contents(VCP_DIR . "/pages/$k.body.html"); ?>
<?php wp_footer(); ?>
</body>
</html>
