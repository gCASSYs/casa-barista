<?php
declare(strict_types=1);

$casaData = ['banners'=>[], 'categorias'=>[], 'produtos'=>[], 'galeria'=>[], 'depoimentos'=>[]];
try {
    require_once __DIR__ . '/../admin/Conexao.php';
    $casaPdo = Conexao::LigarConexao();
    $casaData['banners'] = $casaPdo->query("SELECT * FROM tbl_banner WHERE status_banner='ATIVO' ORDER BY id_banner DESC")->fetchAll();
    $casaData['categorias'] = $casaPdo->query("SELECT * FROM tbl_categoria WHERE status_categoria='ATIVO' ORDER BY nome_categoria")->fetchAll();
    $categoryId = filter_input(INPUT_GET, 'categoria', FILTER_VALIDATE_INT);
    if ($categoryId) {
        $stmt = $casaPdo->prepare("SELECT p.*, c.nome_categoria FROM tbl_produto p JOIN tbl_categoria c ON c.id_categoria=p.id_categoria WHERE p.status_produto='ATIVO' AND p.id_categoria=:categoria ORDER BY p.nome_produto");
        $stmt->execute(['categoria'=>$categoryId]);
        $casaData['produtos'] = $stmt->fetchAll();
    } else {
        $casaData['produtos'] = $casaPdo->query("SELECT p.*, c.nome_categoria FROM tbl_produto p JOIN tbl_categoria c ON c.id_categoria=p.id_categoria WHERE p.status_produto='ATIVO' ORDER BY p.nome_produto")->fetchAll();
    }
    $casaData['galeria'] = $casaPdo->query("SELECT * FROM tbl_galeria WHERE status_galeria='ATIVO' ORDER BY id_galeria DESC")->fetchAll();
    $casaData['depoimentos'] = $casaPdo->query("SELECT d.*, c.nome_cliente, c.foto_cliente FROM tbl_depoimento d JOIN tbl_cliente c ON c.id_cliente=d.id_cliente WHERE d.status_depoimento='APROVADO' ORDER BY d.id_depoimento DESC")->fetchAll();
} catch (Throwable $exception) {
    error_log('Conteúdo público Casa Barista: ' . $exception->getMessage());
}

function casa_h(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
function casa_asset(mixed $value, string $fallback): string {
    $path=trim((string)$value);
    if($path===''||str_contains($path,'..')||preg_match('/^(?:javascript|data):/i',$path)) return $fallback;
    if(!str_contains($path,'/')&&!preg_match('/^https?:/i',$path)) return 'assets/'.$path;
    return $path;
}
