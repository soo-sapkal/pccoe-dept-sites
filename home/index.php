<?php
require_once __DIR__ . '/../pccoe-entc/includes/bootstrap.php';
$pageTitle = 'E&TC Department Shell Template | PCCOE Pune';
$pageDescription = 'E&TC-referenced starter shell containing head, header, navbar, spotlight, sidebar, footer, quick-access bar, and home.css.';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/head.php'; ?>

<body>
  <?php include __DIR__ . '/header.php'; ?>
  <?php include __DIR__ . '/spotlight.php'; ?>

  <div class="container my-4">
    <div class="internal-page-grid">
      <?php include __DIR__ . '/sidebar.php'; ?>

    </div>  
  </div>

  <?php include __DIR__ . '/footer.php'; ?>
</body>

</html>