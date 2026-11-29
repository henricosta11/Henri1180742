<?php use App\Core\Session; ?>
<div class="head">
  <h1>Minhas tarefas</h1>
  <a class="btn" href="/tasks/create">+ Nova tarefa</a>
</div>

<div class="stats">
  <div class="stat"><strong><?= $total ?></strong><span>Total</span></div>
  <div class="stat"><strong><?= $pending ?></strong><span>Pendentes</span></div>
  <div class="stat"><strong><?= $done ?></strong><span>Concluidas</span></div>
</div>

<?php if (!$tasks): ?>
  <div class="card empty">Voce ainda nao tem tarefas. <a href="/tasks/create">Crie a primeira!</a></div>
<?php else: ?>
  <div class="card">
    <table>
      <thead><tr><th></th><th>Tarefa</th><th>Prioridade</th><th>Prazo</th><th>Acoes</th></tr></thead>
      <tbody>
      <?php foreach ($tasks as $t): ?>
        <tr class="<?= $t->status === 'concluida' ? 'done' : '' ?>">
          <td>
            <form method="post" action="/tasks/toggle">
              <input type="hidden" name="_token" value="<?= e(Session::csrfToken()) ?>">
              <input type="hidden" name="id" value="<?= $t->id ?>">
              <button class="check" title="Concluir/Reabrir"><?= $t->status === 'concluida' ? '&#9745;' : '&#9744;' ?></button>
            </form>
          </td>
          <td><strong><?= e($t->title) ?></strong>
              <?php if ($t->description): ?><br><small class="muted"><?= e($t->description) ?></small><?php endif; ?></td>
          <td><span class="badge <?= e($t->priority) ?>"><?= e(ucfirst($t->priority)) ?></span></td>
          <td><?= $t->dueDate ? e(date('d/m/Y', strtotime($t->dueDate))) : '-' ?></td>
          <td class="actions">
            <a class="link" href="/tasks/edit?id=<?= $t->id ?>">Editar</a>
            <form method="post" action="/tasks/delete" onsubmit="return confirm('Remover esta tarefa?')">
              <input type="hidden" name="_token" value="<?= e(Session::csrfToken()) ?>">
              <input type="hidden" name="id" value="<?= $t->id ?>">
              <button class="link danger">Excluir</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
