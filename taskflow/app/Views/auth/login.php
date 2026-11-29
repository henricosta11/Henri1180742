<?php use App\Core\Session; ?>
<div class="card auth">
  <h1>Entrar</h1>
  <form method="post" action="/login">
    <input type="hidden" name="_token" value="<?= e(Session::csrfToken()) ?>">
    <label>E-mail <input type="email" name="email" required autofocus></label>
    <label>Senha <input type="password" name="password" required></label>
    <button class="btn" type="submit">Entrar</button>
  </form>
  <p class="muted">Nao tem conta? <a href="/register">Cadastre-se</a></p>
</div>
