<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
sessao();

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf  = is_string($_POST['csrf'] ?? null) ? $_POST['csrf'] : '';
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $senha = is_string($_POST['senha'] ?? null) ? $_POST['senha'] : '';

    // 5 erros por IP e e-mail bloqueiam por 15 minutos.
    $trava = sys_get_temp_dir() . '/csmcal_' . hash('sha256', __DIR__ . ($_SERVER['REMOTE_ADDR'] ?? '') . mb_strtolower($email));
    $falhas = (is_file($trava) && time() - filemtime($trava) < 900) ? (int) filesize($trava) : 0;

    if (!hash_equals($_SESSION['csrf'], $csrf)) {
        $erro = 'Recarregue a página e tente de novo.';
    } elseif ($falhas >= 5) {
        $erro = 'Muitas tentativas. Aguarde 15 minutos.';
    } else {
        $s = db()->prepare('SELECT id, senha_hash FROM usuarios WHERE email = ?');
        $s->execute([$email]);
        $u = $s->fetch();
        if ($u && password_verify($senha, $u['senha_hash'])) {
            @unlink($trava);
            session_regenerate_id(true);
            $_SESSION['uid'] = (int) $u['id'];
            header('Location: index.php');
            exit;
        }
        if ($falhas === 0) {
            @unlink($trava);
        }
        file_put_contents($trava, 'x', FILE_APPEND | LOCK_EX);
        $erro = 'E-mail ou senha incorretos.';
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>Entrar — Colégio Santa Maria</title>
  <style>
    body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #12162B; color: #FFF6E6; font: 16px system-ui, sans-serif; }
    form { width: min(360px, 90vw); display: grid; gap: 14px; padding: 28px; background: #1A1F38; border-radius: 22px; box-sizing: border-box; }
    h1 { margin: 0; font-size: 1.3rem; }
    img { max-height: 80px; max-width: 100%; }
    label { display: grid; gap: 4px; font-size: .85rem; }
    input, button { font: inherit; padding: 11px; border-radius: 12px; border: 1px solid #5a5570; }
    button { background: #C9581A; color: #fff; border: 0; font-weight: 700; cursor: pointer; }
    p { margin: 0; color: #FF9AA8; }
  </style>
</head>
<body>
  <form method="post">
    <?php if (logo()): ?><img src="<?= e(logo()) ?>" alt=""><?php endif; ?>
    <h1>Colégio Santa Maria</h1>
    <?php if ($erro): ?><p role="alert"><?= e($erro) ?></p><?php endif; ?>
    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
    <label>E-mail <input type="email" name="email" autocomplete="username" required></label>
    <label>Senha <input type="password" name="senha" autocomplete="current-password" required></label>
    <button>Entrar</button>
  </form>
</body>
</html>
