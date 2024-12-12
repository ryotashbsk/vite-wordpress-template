<?php if (defined('COMPRESS_HTML') && COMPRESS_HTML) {
    ob_start('compress_output');
} ?><!DOCTYPE html>
<html lang="<?= isEN() ? 'en' : 'ja'; ?>" data-route="<?php data_route(); ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Maintenance Mode</title>
  <?php custom_head(); ?>
</head>
<body>
  <p>Message.</p>
</body>
</html>