<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';

if (!empty($_SESSION['admin_user'])) redirect('index.php');

try {
    if ((int) db()->query('SELECT COUNT(*) FROM tbl_usuarios')->fetchColumn() === 0) {
        redirect('setup.php');
    }
} catch (Throwable $exception) {
    error_log($exception->getMessage());
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim((string) ($_POST['email'] ?? ''));
    $senha = (string) ($_POST['senha'] ?? '');
    try {
        $stmt = db()->prepare("SELECT id_usuarios, nome_usuarios, email_usuarios, senha_usuarios, status_usuarios FROM tbl_usuarios WHERE email_usuarios = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        $active = $user && strtoupper((string) $user['status_usuarios']) !== 'INATIVO';
        if ($active && password_verify($senha, (string) $user['senha_usuarios'])) {
            session_regenerate_id(true);
            $_SESSION['admin_user'] = ['id' => $user['id_usuarios'], 'name' => $user['nome_usuarios'], 'email' => $user['email_usuarios']];
            redirect('index.php');
        }
        $error = 'E-mail ou senha inválidos.';
    } catch (Throwable $exception) {
        error_log($exception->getMessage());
        $error = 'Não foi possível entrar. Verifique a configuração do banco.';
    }
}
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin | Casa Barista</title><link rel="stylesheet" href="style.css"></head>
<body class="login-page"><main class="login-card"><a href="../index.php" class="brand">Casa Barista</a><h1>Área administrativa</h1><p>Entre para gerenciar o conteúdo do site.</p><?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>E-mail<input type="email" name="email" required autocomplete="username"></label><label>Senha<input type="password" name="senha" required autocomplete="current-password"></label><button type="submit">Entrar</button></form></main></body></html>
