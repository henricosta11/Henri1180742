<?php use App\Core\Session; ?>
<div class="card auth">
  <h1>Criar conta</h1>
  <form method="post" action="/register">
    <input type="hidden" name="_token" value="<?= e(Session::csrfToken()) ?>">
    <label>Nome <input type="text" name="name" required autofocus></label>
    <label>E-mail <input type="email" name="email" required></label>
    <label>Senha (min. 6 caracteres) <input type="password" name="password" minlength="6" required></label>
    <button class="btn" type="submit">Cadastrar</button>
  </form>
  <p class="muted">Ja tem conta? <a href="/login">Entrar</a></p>
</div>
