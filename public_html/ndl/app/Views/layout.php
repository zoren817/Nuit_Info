<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Nuit de l\'Info') ?></title>
  <style>
    body { margin: 0; background: #1a1a1a; }
  </style>
</head>
<body>
  <?= $this->renderSection('content') ?>
</body>
</html>