<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
require_auth();

[$moduleKey, $module] = current_module();
$pdo = db();
$columns = table_columns($pdo, $module['table']);
$editable = editable_columns($columns, $module['pk']);
$secrets = $module['secret'] ?? [];
$message = '';
$error = '';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf();
        $action = (string) ($_POST['action'] ?? 'save');
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($action === 'delete' && $id) {
            $stmt = $pdo->prepare("DELETE FROM `{$module['table']}` WHERE `{$module['pk']}` = :id");
            $stmt->execute(['id' => $id]);
            $message = 'Registro excluído.';
        } else {
            $data = [];
            foreach ($editable as $column) {
                $field = $column['Field'];
                $value = trim((string) ($_POST[$field] ?? ''));
                if (in_array($field, $secrets, true)) {
                    if ($value === '' && $id) continue;
                    $value = password_hash($value, PASSWORD_DEFAULT);
                }
                $data[$field] = $value === '' && $column['Null'] === 'YES' ? null : $value;
            }
            if ($id) {
                $sets = implode(', ', array_map(static fn(string $field): string => "`$field` = :$field", array_keys($data)));
                $data['__id'] = $id;
                $stmt = $pdo->prepare("UPDATE `{$module['table']}` SET $sets WHERE `{$module['pk']}` = :__id");
            } else {
                $fields = array_keys($data);
                $quoted = implode(', ', array_map(static fn(string $field): string => "`$field`", $fields));
                $params = implode(', ', array_map(static fn(string $field): string => ":$field", $fields));
                $stmt = $pdo->prepare("INSERT INTO `{$module['table']}` ($quoted) VALUES ($params)");
            }
            $stmt->execute($data);
            $message = $id ? 'Registro atualizado.' : 'Registro criado.';
        }
    }
} catch (Throwable $exception) {
    error_log($exception->getMessage());
    $error = 'Não foi possível salvar. Confira os campos e os relacionamentos.';
}

$edit = null;
if (isset($_GET['editar'])) {
    $stmt = $pdo->prepare("SELECT * FROM `{$module['table']}` WHERE `{$module['pk']}` = :id");
    $stmt->execute(['id' => (int) $_GET['editar']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}
$rows = $pdo->query("SELECT * FROM `{$module['table']}` ORDER BY `{$module['pk']}` DESC LIMIT 100")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e($module['label']) ?> | Casa Barista</title><link rel="stylesheet" href="style.css"></head><body>
<header class="topbar"><a class="brand" href="index.php">Casa Barista</a><span><?= e($_SESSION['admin_user']['name']) ?></span><a href="../index.php">Ver site</a><a href="logout.php">Sair</a></header>
<div class="layout"><nav class="sidebar" aria-label="Módulos"><?php foreach (modules() as $key => $item): ?><a class="<?= $key === $moduleKey ? 'active' : '' ?>" href="?modulo=<?= e($key) ?>"><?= e($item['label']) ?></a><?php endforeach; ?></nav>
<main class="content"><div class="heading"><div><p class="eyebrow">Administração</p><h1><?= e($module['label']) ?></h1></div><a class="button secondary" href="?modulo=<?= e($moduleKey) ?>#form">Novo registro</a></div>
<?php if ($message): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?><?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<section class="panel table-wrap"><table><thead><tr><?php foreach ($columns as $column): ?><th><?= e($column['Field']) ?></th><?php endforeach; ?><th>Ações</th></tr></thead><tbody><?php if (!$rows): ?><tr><td colspan="<?= count($columns)+1 ?>">Nenhum registro encontrado.</td></tr><?php endif; ?><?php foreach ($rows as $row): ?><tr><?php foreach ($columns as $column): $field=$column['Field']; ?><td><?= in_array($field,$secrets,true) ? '••••••••' : e(mb_strimwidth((string)($row[$field] ?? ''),0,80,'…')) ?></td><?php endforeach; ?><td class="actions"><a href="?modulo=<?= e($moduleKey) ?>&editar=<?= (int)$row[$module['pk']] ?>#form">Editar</a><form method="post" onsubmit="return confirm('Excluir este registro?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$row[$module['pk']] ?>"><button class="link danger" type="submit">Excluir</button></form></td></tr><?php endforeach; ?></tbody></table></section>
<section class="panel form-panel" id="form"><h2><?= $edit ? 'Editar registro' : 'Novo registro' ?></h2><form method="post" class="grid"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="save"><?php if($edit): ?><input type="hidden" name="id" value="<?= (int)$edit[$module['pk']] ?>"><?php endif; ?><?php foreach($editable as $column): $field=$column['Field']; $secret=in_array($field,$secrets,true); $type=input_type($column,$secret); ?><label><?= e(str_replace('_',' ',$field)) ?><?php if(str_contains(strtolower($column['Type']),'text')): ?><textarea name="<?= e($field) ?>" <?= $column['Null']==='NO'&&!$secret?'required':'' ?>><?= $secret?'':e($edit[$field]??'') ?></textarea><?php else: ?><input type="<?= e($type) ?>" name="<?= e($field) ?>" value="<?= $secret?'':e($edit[$field]??'') ?>" <?= $column['Null']==='NO'&&!$secret?'required':'' ?> <?= $type==='number'?'step="any"':'' ?>><?php endif; ?></label><?php endforeach; ?><div class="form-actions"><button type="submit">Salvar</button><?php if($edit): ?><a class="button secondary" href="?modulo=<?= e($moduleKey) ?>">Cancelar</a><?php endif; ?></div></form></section></main></div></body></html>
