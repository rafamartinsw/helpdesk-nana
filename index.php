<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'])) {
    if ($_POST['acao'] === 'criar') {
        $titulo = trim($_POST['titulo'] ?? '');
        $setor = trim($_POST['setor'] ?? '');
        $equipamento = trim($_POST['equipamento'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');

        if ($titulo !== '' && $setor !== '' && $equipamento !== '' && $descricao !== '') {
            $stmt = $conn->prepare("INSERT INTO chamados (titulo, setor_ou_personagem, equipamento, descricao) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $titulo, $setor, $equipamento, $descricao);
            $stmt->execute();
            $stmt->close();
        }
    } elseif ($_POST['acao'] === 'status') {
        $id = (int)($_POST['id'] ?? 0);
        $novoStatus = $_POST['status'] ?? 'Aberto';
        $permitidos = ['Aberto', 'Em andamento', 'Resolvido'];

        if ($id > 0 && in_array($novoStatus, $permitidos, true)) {
            $stmt = $conn->prepare("UPDATE chamados SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $novoStatus, $id);
            $stmt->execute();
            $stmt->close();
        }
    }
    header("Location: index.php");
    exit;
}

$resultado = $conn->query("SELECT * FROM chamados ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NANA HELPDESK v2 // Apto 707 &amp; Jackson Hole</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background:
                radial-gradient(circle at top left, rgba(225, 29, 72, 0.28), transparent 45%),
                radial-gradient(circle at bottom right, rgba(244, 114, 182, 0.16), transparent 45%),
                #0d090d;
            color: #fdf2f6;
            min-height: 100vh;
            padding: 32px 18px;
        }
        .container { max-width: 960px; margin: 0 auto; }
        .faixa-xadres {
            height: 12px;
            border-radius: 6px;
            margin-bottom: 16px;
            background-image:
                linear-gradient(45deg, #f43f5e 25%, transparent 25%),
                linear-gradient(-45deg, #f43f5e 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, #f43f5e 75%),
                linear-gradient(-45deg, transparent 75%, #f43f5e 75%);
            background-size: 16px 16px;
            background-position: 0 0, 0 8px, 8px -8px, -8px 0;
            background-color: #181018;
        }
        header {
            border-left: 6px solid #fb7185;
            background: rgba(24, 15, 22, 0.94);
            padding: 20px 24px;
            border-radius: 10px;
            margin-bottom: 24px;
            border-top: 1px solid rgba(251, 113, 133, 0.25);
            border-right: 1px solid rgba(251, 113, 133, 0.25);
            border-bottom: 1px solid rgba(251, 113, 133, 0.25);
        }
        .badges { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 10px; }
        .tag {
            display: inline-block;
            background: #e11d48;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 4px;
        }
        .tag-hachi {
            display: inline-block;
            background: #fbcfe8;
            color: #4c0519;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 4px;
        }
        h1 { font-size: 28px; color: #fff; }
        .sub { color: #f9a8d4; margin-top: 6px; font-size: 14px; }
        .card {
            background: rgba(22, 14, 20, 0.95);
            border: 1px solid rgba(251, 113, 133, 0.25);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 24px;
        }
        h2 { font-size: 18px; margin-bottom: 14px; color: #fda4af; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; }
        input, select, textarea {
            width: 100%;
            padding: 10px 12px;
            border-radius: 6px;
            border: 1px solid #5c283d;
            background: #12090e;
            color: #fff;
            font-size: 14px;
        }
        textarea { min-height: 80px; margin-top: 12px; resize: vertical; }
        button {
            margin-top: 12px;
            background: #e11d48;
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            font-weight: 700;
            cursor: pointer;
        }
        button:hover { background: #be123c; }
        .chamado {
            background: #130a10;
            border-left: 4px solid #f43f5e;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 12px;
        }
        .topo { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; }
        .titulo { font-weight: 700; font-size: 16px; color: #fff; }
        .meta { font-size: 13px; color: #f5c2d7; margin: 6px 0; }
        .desc { font-size: 14px; color: #fdf2f6; margin-bottom: 10px; }
        .status-form { display: inline-flex; align-items: center; gap: 8px; margin: 0; }
        .status-form select, .status-form button { margin-top: 0; padding: 6px 10px; font-size: 12px; }
    </style>
</head>
<body>
<div class="container">
    <div class="faixa-xadres"></div>
    <header>
        <div class="badges">
            <span class="tag">Blast &amp; Trap Tech // Apto 707</span>
            <span class="tag-hachi">Strawberry &amp; Rose Edition</span>
        </div>
        <h1>Nana Helpdesk — Suporte Técnico</h1>
        <p class="sub">Central de chamados para ensaios, palco e Apto 707 — pipeline CI/CD ativo no GitHub Actions.</p>
    </header>

    <section class="card">
        <h2>Abrir Novo Chamado</h2>
        <form method="POST">
            <input type="hidden" name="acao" value="criar">
            <div class="grid">
                <input type="text" name="titulo" placeholder="Título do problema" required>
                <input type="text" name="setor" placeholder="Solicitante / Setor (ex: Hachi - Apto 707)" required>
                <input type="text" name="equipamento" placeholder="Equipamento (ex: Amplificador, PC, Mixer)" required>
            </div>
            <textarea name="descricao" placeholder="Descreva o defeito do equipamento..." required></textarea>
            <button type="submit">Registrar Chamado</button>
        </form>
    </section>

    <section class="card">
        <h2>Chamados Registrados</h2>
        <?php while ($row = $resultado->fetch_assoc()): ?>
            <div class="chamado">
                <div class="topo">
                    <span class="titulo">#<?= (int)$row['id'] ?> — <?= htmlspecialchars($row['titulo']) ?></span>
                    <form method="POST" class="status-form">
                        <input type="hidden" name="acao" value="status">
                        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                        <select name="status">
                            <option value="Aberto" <?= $row['status'] === 'Aberto' ? 'selected' : '' ?>>Aberto</option>
                            <option value="Em andamento" <?= $row['status'] === 'Em andamento' ? 'selected' : '' ?>>Em andamento</option>
                            <option value="Resolvido" <?= $row['status'] === 'Resolvido' ? 'selected' : '' ?>>Resolvido</option>
                        </select>
                        <button type="submit">Atualizar</button>
                    </form>
                </div>
                <div class="meta">
                    <strong>Solicitante/Setor:</strong> <?= htmlspecialchars($row['setor_ou_personagem']) ?> |
                    <strong>Equipamento:</strong> <?= htmlspecialchars($row['equipamento']) ?> |
                    <strong>Data:</strong> <?= htmlspecialchars($row['criado_em']) ?>
                </div>
                <p class="desc"><?= htmlspecialchars($row['descricao']) ?></p>
            </div>
        <?php endwhile; ?>
    </section>
</div>
</body>
</html>