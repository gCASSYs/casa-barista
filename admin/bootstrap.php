<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    $sessionPath = dirname(__DIR__) . '/storage/sessions';
    if (!is_dir($sessionPath)) {
        mkdir($sessionPath, 0775, true);
    }
    session_save_path($sessionPath);
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
    ]);
}

require_once __DIR__ . '/Conexao.php';

function db(): PDO
{
    $pdo = Conexao::LigarConexao();
    if (!$pdo instanceof PDO) {
        throw new RuntimeException('Não foi possível conectar ao banco de dados.');
    }
    return $pdo;
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $token = (string) ($_POST['csrf_token'] ?? '');
    if (!hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Sessão expirada. Atualize a página e tente novamente.');
    }
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function modules(): array
{
    return [
        'banner' => ['label' => 'Banners', 'table' => 'tbl_banner', 'pk' => 'id_banner'],
        'categoria' => ['label' => 'Categorias', 'table' => 'tbl_categoria', 'pk' => 'id_categoria'],
        'cliente' => ['label' => 'Clientes', 'table' => 'tbl_cliente', 'pk' => 'id_cliente', 'secret' => ['senha_cliente']],
        'depoimento' => ['label' => 'Depoimentos', 'table' => 'tbl_depoimento', 'pk' => 'id_depoimento'],
        'galeria' => ['label' => 'Galeria', 'table' => 'tbl_galeria', 'pk' => 'id_galeria'],
        'horario' => ['label' => 'Horários', 'table' => 'tbl_horarios', 'pk' => 'id_horarios'],
        'linha-tempo' => ['label' => 'Linha do tempo', 'table' => 'tbl_linha_tempo', 'pk' => 'id_linha_tempo'],
        'newsletter' => ['label' => 'Newsletter', 'table' => 'tbl_news', 'pk' => 'id_news'],
        'produto' => ['label' => 'Produtos', 'table' => 'tbl_produto', 'pk' => 'id_produto'],
        'usuario' => ['label' => 'Usuários', 'table' => 'tbl_usuarios', 'pk' => 'id_usuarios', 'secret' => ['senha_usuarios']],
        'venda' => ['label' => 'Vendas', 'table' => 'tbl_venda', 'pk' => 'id_venda'],
    ];
}

function current_module(): array
{
    $key = (string) ($_GET['modulo'] ?? 'banner');
    $all = modules();
    if (!isset($all[$key])) {
        $key = 'banner';
    }
    return [$key, $all[$key]];
}

function require_auth(): void
{
    if (empty($_SESSION['admin_user'])) {
        redirect('login.php');
    }
}

function table_columns(PDO $pdo, string $table): array
{
    $stmt = $pdo->query('SHOW COLUMNS FROM `' . $table . '`');
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function editable_columns(array $columns, string $pk): array
{
    return array_values(array_filter($columns, static function (array $column) use ($pk): bool {
        $name = $column['Field'];
        return $name !== $pk
            && !str_starts_with($name, 'data_criacao_')
            && !str_starts_with($name, 'data_atualizacao_');
    }));
}

function input_type(array $column, bool $secret): string
{
    $type = strtolower((string) $column['Type']);
    if ($secret) return 'password';
    if (str_contains($column['Field'], 'email')) return 'email';
    if (str_contains($type, 'date') && !str_contains($type, 'datetime')) return 'date';
    if (str_contains($type, 'time') && !str_contains($type, 'datetime')) return 'time';
    if (preg_match('/int|double|decimal|float/', $type)) return 'number';
    return 'text';
}
