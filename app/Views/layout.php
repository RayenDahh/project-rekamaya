<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?></title>
<?php if ($user): ?>
    <script>try{var u=<?= json_encode($user, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;localStorage.setItem('role',u.role);localStorage.setItem('username',u.username);localStorage.setItem('currentUser',JSON.stringify(u));}catch(e){}</script>
<?php endif ?>
    <?= $this->renderSection('head') ?>
</head>
<body<?= $this->renderSection('bodyAttr') ?>>
<?= $this->renderSection('content') ?>
</body>
</html>
