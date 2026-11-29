<?php use App\Core\Session; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'TaskFlow') ?> | TaskFlow</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="/dashboard">&#10003; TaskFlow</a>
  <?php if (Session::userId()): ?>
    <nav>
      <a href="/dashboard">Dashboard</a>
      <a href="/tasks/create">Nova tarefa</a>
      <span class="user">Ola, <?= e(Session::userName()) ?></span>
      <a class="btn-out" href="/logout">Sair</a>
    </nav>
  <?php endif; ?>
</header>
<main class="container">
  <?php if ($m = Session::flash('success')): ?><div class="alert ok"><?= e($m) ?></div><?php endif; ?>
  <?php if ($m = Session::flash('error')): ?><div class="alert err"><?= e($m) ?></div><?php endif; ?>
  <?= $content ?>
</main>
</body>
</html>
