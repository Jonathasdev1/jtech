<?php
require_once 'includes/session.php';

// DESTAQUE: somente admin pode abrir o painel.
require_admin_user();

require_once 'conection.php';

$busca = trim($_GET['busca'] ?? '');
$mensagem = trim($_GET['mensagem'] ?? '');

if ($busca !== '') {
    $stmt = $conexao->prepare('SELECT idvisitante, nome, perfil FROM visitante WHERE nome LIKE ? ORDER BY nome ASC');
    if ($stmt === false) {
        $conexao->close();
        header('Location: acessoNegado.php?mensagem=' . urlencode('Erro ao carregar lista de cadastrados.'));
        exit;
    }

    $termoBusca = '%' . $busca . '%';
    $stmt->bind_param('s', $termoBusca);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    $stmt = $conexao->prepare('SELECT idvisitante, nome, perfil FROM visitante ORDER BY nome ASC');
    if ($stmt === false) {
        $conexao->close();
        header('Location: acessoNegado.php?mensagem=' . urlencode('Erro ao carregar lista de cadastrados.'));
        exit;
    }

    $stmt->execute();
    $resultado = $stmt->get_result();
}

$visitantes = [];
while ($linha = $resultado->fetch_assoc()) {
    $visitantes[] = $linha;
}

$totalVisitantes = count($visitantes);

$stmt->close();
$conexao->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Painel Admin</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(150deg, rgba(16, 33, 78, 0.92), rgba(15, 140, 128, 0.84)), url("img/imgfundo.jpeg.png") center/cover no-repeat fixed;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        .admin-wrap {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .admin-card {
            width: 100%;
            max-width: 980px;
            border-radius: 22px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.97);
            box-shadow: 0 16px 42px rgba(0, 0, 0, 0.24);
        }

        .admin-header {
            padding: 24px 28px;
            background: linear-gradient(135deg, #10214e, #0f8c80);
            color: #ffffff;
        }

        .admin-header h1 {
            margin: 0;
            font-size: clamp(1.5rem, 3.4vw, 2.2rem);
        }

        .admin-header p {
            margin: 8px 0 0;
            opacity: 0.92;
        }

        .admin-body {
            padding: 24px 28px 30px;
        }

        .toolbar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
            margin-bottom: 18px;
        }

        .toolbar input {
            flex: 1;
            min-width: 220px;
            border: 1px solid #d1dbe5;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 0.98rem;
        }

        .btn {
            border: none;
            border-radius: 10px;
            padding: 10px 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            display: inline-block;
        }

        .btn-primary {
            background: #0f8c80;
            color: #ffffff;
        }

        .btn-primary:hover {
            background: #0b7067;
        }

        .btn-secondary {
            background: #eef3f8;
            color: #10214e;
        }

        .btn-secondary:hover {
            background: #dfe8f1;
        }

        .counter {
            margin-bottom: 14px;
            font-weight: 700;
            color: #10214e;
        }

        .message-box {
            margin-bottom: 14px;
            padding: 12px 14px;
            border-radius: 10px;
            background: #edf8f1;
            border: 1px solid #bfe7cb;
            color: #17653b;
            font-weight: 600;
        }

        .table-wrap {
            border: 1px solid #e2e8ef;
            border-radius: 14px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
        }

        thead {
            background: #10214e;
            color: #ffffff;
        }

        th,
        td {
            text-align: left;
            padding: 12px 14px;
            border-bottom: 1px solid #edf1f5;
        }

        tbody tr:hover {
            background: #f5faf9;
        }

        .empty {
            padding: 18px;
            color: #5f7387;
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/includes/top_nav.php'; ?>
    <main class="admin-wrap">
        <section class="admin-card">
            <header class="admin-header">
                <h1>Painel Admin</h1>
                <p>Lista de usuarios cadastrados no sistema.</p>
            </header>

            <div class="admin-body">
                <form class="toolbar" method="get" action="painel_admin.php">
                    <input type="text" name="busca" placeholder="Buscar por nome..." value="<?php echo htmlspecialchars($busca, ENT_QUOTES, 'UTF-8'); ?>">
                    <button class="btn btn-primary" type="submit">Buscar</button>
                    <a class="btn btn-secondary" href="painel_admin.php">Limpar</a>
                    <a class="btn btn-secondary" href="index.php">Voltar ao inicio</a>
                    <a class="btn btn-secondary" href="logout.php">Sair</a>
                </form>

                <?php if ($mensagem !== ''): ?>
                    <div class="message-box"><?php echo htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>

                <p class="counter">Total encontrado: <?php echo $totalVisitantes; ?></p>

                <div class="table-wrap">
                    <?php if ($totalVisitantes > 0): ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nome</th>
                                    <th>Perfil</th>
                                    <th>Acoes</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($visitantes as $visitante): ?>
                                    <tr>
                                        <td><?php echo (int) $visitante['idvisitante']; ?></td>
                                        <td><?php echo htmlspecialchars($visitante['nome'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars($visitante['perfil'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td>
                                            <!-- DESTAQUE: acesso para editar cadastro individual. -->
                                            <a class="btn btn-secondary" href="admin_usuario_editar.php?id=<?php echo (int) $visitante['idvisitante']; ?>">Editar</a>

                                            <!-- DESTAQUE: exclusao segura com confirmacao nativa do navegador. -->
                                            <form method="post" action="admin_usuario_excluir.php" style="display:inline;" onsubmit="return confirm('Deseja realmente excluir este usuario?');">
                                                <input type="hidden" name="idvisitante" value="<?php echo (int) $visitante['idvisitante']; ?>">
                                                <button class="btn btn-secondary" type="submit">Excluir</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="empty">Nenhum cadastro encontrado para esse filtro.</div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
