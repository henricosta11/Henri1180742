<?php use App\Core\Session; ?>
<div class="card auth wide">
  <h1><?= e($title) ?></h1>
  <form method="post" action="<?= e($action) ?>">
    <input type="hidden" name="_token" value="<?= e(Session::csrfToken()) ?>">
    <?php if ($task): ?><input type="hidden" name="id" value="<?= $task->id ?>"><?php endif; ?>

    <label>Titulo
      <input type="text" name="title" maxlength="150" required value="<?= e($task->title ?? '') ?>">
    </label>
    <label>Descricao
      <textarea name="description" rows="4"><?= e($task->description ?? '') ?></textarea>
    </label>
    <div class="row">
      <label>Prioridade
        <select name="priority">
          <?php foreach (['baixa' => 'Baixa', 'media' => 'Media', 'alta' => 'Alta'] as $v => $l): ?>
            <option value="<?= $v ?>" <?= ($task->priority ?? 'media') === $v ? 'selected' : '' ?>><?= $l ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Prazo
        <input type="date" name="due_date" value="<?= e($task->dueDate ?? '') ?>">
      </label>
    </div>
    <div class="row">
      <button class="btn" type="submit">Salvar</button>
      <a class="btn ghost" href="/dashboard">Cancelar</a>
    </div>
  </form>
</div>
