<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';

$pdo = db();
$count = (int) $pdo->query('SELECT COUNT(*) FROM tbl_usuarios')->fetchColumn();
if ($count > 0) redirect('login.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = 'Informe nome, e-mail válido e uma senha com pelo menos 8 caracteres.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO tbl_usuarios (nome_usuarios,email_usuarios,senha_usuarios,foto_usuarios,nivel_usuarios,status_usuarios) VALUES (:nome,:email,:senha,'usuarios/sem-foto.png','ADMIN','ATIVO')");
        $stmt->execute(['nome' => $name, 'email' => $email, 'senha' => password_hash($password, PASSWORD_DEFAULT)]);
        redirect('login.php');
    }
}
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Configurar administração | Casa Barista</title><link rel="stylesheet" href="style.css"></head><body class="login-page"><main class="login-card"><span class="brand">Casa Barista</span><h1>Primeiro acesso</h1><p>Crie o administrador inicial. Esta página será bloqueada depois do cadastro.</p><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><label>Nome<input name="name" required maxlength="50" autocomplete="name"></label><label>E-mail<input type="email" name="email" required maxlength="80" autocomplete="email"></label><label>Senha<input type="password" name="password" required minlength="8" autocomplete="new-password"></label><button type="submit">Criar administrador</button></form></main></body></html>
