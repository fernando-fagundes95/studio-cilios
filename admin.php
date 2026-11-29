<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'studio_cilios', 3307);
$conn->set_charset("utf8mb4");

if (isset($_POST['entrar'])) {
    if ($_POST['usuario'] === 'admin' && $_POST['senha'] === '1234') {
        $_SESSION['logado_cilios'] = true;
    } else {
        $erro = "Usuário ou senha incorretos!";
    }
}

if (isset($_GET['sair'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

$agendamentos = null;
$bloqueios = null;
$procedimentos = null;
$fat_concluido = 0;
$qtd_concluido = 0;
$fat_previsto = 0;
$qtd_previsto = 0;
$fat_mes = 0;
$ticket_medio = 0;
$total_atendimentos = 0;
$fat_hoje = 0;
$qtd_hoje = 0;


if (isset($_SESSION['logado_cilios'])) {
    if (isset($_GET['status']) && isset($_GET['id'])) {
        $id = (int) $_GET['id'];
        $status = $conn->real_escape_string($_GET['status']);
        $conn->query("UPDATE agendamentos SET status = '$status' WHERE id = $id");
        header("Location: admin.php");
        exit;
    }

    if (isset($_GET['excluir_ag'])) {
        $id = (int) $_GET['excluir_ag'];
        $conn->query("DELETE FROM agendamentos WHERE id = $id");
        header("Location: admin.php");
        exit;
    }

    if (isset($_POST['bloquear'])) {
        $data_b = $conn->real_escape_string($_POST['data_bloqueio']);
        $hora_b = $conn->real_escape_string($_POST['hora_bloqueio']);
        $motivo = $conn->real_escape_string($_POST['motivo']);
        $conn->query("INSERT INTO bloqueios (data_bloqueio, hora_bloqueio, motivo) VALUES ('$data_b', '$hora_b', '$motivo')");
        header("Location: admin.php");
        exit;
    }

    if (isset($_GET['desbloquear'])) {
        $id_b = (int) $_GET['desbloquear'];
        $conn->query("DELETE FROM bloqueios WHERE id = $id_b");
        header("Location: admin.php");
        exit;
    }

    if (isset($_POST['novo_procedimento'])) {
        $nome = $conn->real_escape_string($_POST['nome']);
        $descricao = $conn->real_escape_string($_POST['descricao']);
        $valor = (float) $_POST['valor'];
        $duracao = $conn->real_escape_string($_POST['duracao']);
        $caminho_img = '';

        if (!empty($_FILES['foto']['name'])) {
            if (!is_dir('img')) mkdir('img', 0777, true);
            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $nome_arquivo = 'img/proc_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $nome_arquivo)) {
                $caminho_img = $nome_arquivo;
            }
        }

        $conn->query("INSERT INTO procedimentos (nome, descricao, valor, duracao, imagem) VALUES ('$nome', '$descricao', '$valor', '$duracao', '$caminho_img')");
        header("Location: admin.php");
        exit;
    }

        if (isset($_POST['editar_procedimento'])) {
        $id_p = (int) $_POST['id_proc'];
        $nome = $conn->real_escape_string($_POST['nome']);
        $descricao = $conn->real_escape_string($_POST['descricao']);
        $valor = (float) $_POST['valor'];
        $duracao = $conn->real_escape_string($_POST['duracao']);

        if (!empty($_FILES['foto']['name'])) {
            if (!is_dir('img')) mkdir('img', 0777, true);
            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $nome_arquivo = 'img/proc_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $nome_arquivo)) {
                $conn->query("UPDATE procedimentos SET nome='$nome', descricao='$descricao', valor='$valor', duracao='$duracao', imagem='$nome_arquivo' WHERE id=$id_p");
            }
        } else {
            $conn->query("UPDATE procedimentos SET nome='$nome', descricao='$descricao', valor='$valor', duracao='$duracao' WHERE id=$id_p");
        }
        header("Location: admin.php");
        exit;
    }


    if (isset($_GET['excluir_proc'])) {
        $id_p = (int) $_GET['excluir_proc'];
        $conn->query("DELETE FROM procedimentos WHERE id = $id_p");
        header("Location: admin.php");
        exit;
    }

    $agendamentos = $conn->query("SELECT * FROM agendamentos ORDER BY data_servico ASC, hora_servico ASC");
    $bloqueios = $conn->query("SELECT * FROM bloqueios ORDER BY data_bloqueio ASC");
    $procedimentos = $conn->query("SELECT * FROM procedimentos ORDER BY id ASC");

    $res_conc = $conn->query("SELECT SUM(valor) as total, COUNT(*) as qtd FROM agendamentos WHERE status = 'Concluido'");
    $row_conc = $res_conc ? $res_conc->fetch_assoc() : [];
    $fat_concluido = $row_conc['total'] ?? 0;
    $qtd_concluido = $row_conc['qtd'] ?? 0;

    $res_prev = $conn->query("SELECT SUM(valor) as total, COUNT(*) as qtd FROM agendamentos WHERE status = 'Confirmado'");
    $row_prev = $res_prev ? $res_prev->fetch_assoc() : [];
    $fat_previsto = $row_prev['total'] ?? 0;
    $qtd_previsto = $row_prev['qtd'] ?? 0;

    $mes_atual = date('m');
    $ano_atual = date('Y');
    $res_mes = $conn->query("SELECT SUM(valor) as total FROM agendamentos WHERE status != 'Cancelado' AND MONTH(data_servico) = '$mes_atual' AND YEAR(data_servico) = '$ano_atual'");
    $fat_mes = ($res_mes && $r_m = $res_mes->fetch_assoc()) ? ($r_m['total'] ?? 0) : 0;

    $total_geral = $fat_concluido + $fat_previsto;
    $total_atendimentos = $qtd_concluido + $qtd_previsto;
    $ticket_medio = $total_atendimentos > 0 ? ($total_geral / $total_atendimentos) : 0;
        $hoje_sql = date('Y-m-d');
    $res_hoje = $conn->query("SELECT SUM(valor) as total, COUNT(*) as qtd FROM agendamentos WHERE status != 'Cancelado' AND data_servico = '$hoje_sql'");
    $row_hoje = $res_hoje ? $res_hoje->fetch_assoc() : [];
    $fat_hoje = $row_hoje['total'] ?? 0;
    $qtd_hoje = $row_hoje['qtd'] ?? 0;

}
?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo | Lumina Lashes Studio</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #FAF7F4; color: #3A2E2B; margin: 0; padding: 24px; }
        .login-wrap { display: flex; justify-content: center; align-items: center; height: 90vh; }
        .login-box { background: #fff; padding: 36px; border-radius: 16px; border: 1px solid #EAE0DC; width: 340px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .top { max-width: 1120px; margin: 0 auto 22px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .stats-grid { max-width: 1120px; margin: 0 auto 24px; display: grid; grid-template-columns: repeat(5, 1fr); gap: 16px; }
        .stat-card { background: #fff; padding: 18px 20px; border-radius: 14px; border: 1px solid #EAE0DC; box-shadow: 0 4px 12px rgba(58,46,43,0.03); }
        .stat-card span { font-size: 12px; color: #7D6D68; font-weight: 600; display: block; margin-bottom: 6px; }
        .stat-card strong { font-size: 22px; color: #3A2E2B; display: block; }
        .stat-card small { font-size: 11px; color: #9A6156; margin-top: 4px; display: block; }
        .card { max-width: 1120px; margin: 0 auto 24px; background: #fff; padding: 24px; border-radius: 16px; border: 1px solid #EAE0DC; overflow-x: auto; }
        h2 { color: #B87D72; margin-top: 0; font-size: 20px; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { padding: 11px; text-align: left; border-bottom: 1px solid #EAE0DC; }
        th { background: #F3E8E5; color: #3A2E2B; }
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; }
        .Confirmado { background: #E3F2FD; color: #1565C0; }
        .Concluido { background: #E8F5E9; color: #2E7D32; }
        .Cancelado { background: #FFEBEE; color: #C62828; }
        .btn { padding: 6px 10px; border-radius: 6px; text-decoration: none; font-size: 11px; font-weight: bold; color: #fff; display: inline-block; border: none; cursor: pointer; margin-bottom: 2px; }
        input, select { padding: 9px; border: 1px solid #EAE0DC; border-radius: 8px; margin-right: 6px; margin-bottom: 8px; }
        .login-box input { width: 100%; margin-bottom: 12px; box-sizing: border-box; }
        .login-box button { width: 100%; padding: 12px; background: #B87D72; color: #fff; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; }
        @media (max-width: 860px) { .stats-grid { grid-template-columns: 1fr 1fr; } }
    </style>
</head>
<body>

<?php if (!isset($_SESSION['logado_cilios'])): ?>
    <div class="login-wrap">
        <form method="POST" class="login-box">
            <h2>✨ Painel Lumina Lashes</h2>
            <?php if (isset($erro)) echo "<p style='color:red;font-size:13px;'>$erro</p>"; ?>
            <input type="text" name="usuario" placeholder="Usuário (admin)" required>
            <input type="password" name="senha" placeholder="Senha (1234)" required>
            <button type="submit" name="entrar">Acessar Agenda</button>
        </form>
    </div>
<?php else: ?>
    <div class="top">
        <div>
            <h1 style="margin:0; color:#B87D72; font-size: 26px;">✨ Lumina Lashes — Painel da Especialista</h1>
            <small style="color:#7D6D68;">Gestão completa de agendamentos, caixa e catálogo de serviços</small>
        </div>
        <div>
            <a href="index.php" class="btn" style="background:#7D6D68; padding:9px 14px;">Ver Site</a>
            <a href="admin.php?sair=1" class="btn" style="background:#C62828; padding:9px 14px;">Sair</a>
        </div>
    </div>

        <div class="stats-grid">
        <div class="stat-card" style="border-left: 4px solid #E67E22;">
            <span>☀️ Faturamento Diário</span>
            <strong style="color: #E67E22;">R$ <?= number_format($fat_hoje, 2, ',', '.') ?></strong>
            <small>Hoje (<?= date('d/m') ?>) • <?= $qtd_hoje ?> atendimento(s)</small>
        </div>

        <div class="stat-card" style="border-left: 4px solid #2E7D32;">
            <span>✅ Faturamento Concluído</span>
            <strong style="color: #2E7D32;">R$ <?= number_format($fat_concluido, 2, ',', '.') ?></strong>
            <small><?= $qtd_concluido ?> atendimento(s) finalizado(s)</small>
        </div>

        <div class="stat-card" style="border-left: 4px solid #1565C0;">
            <span>📅 Previsto (Agendados)</span>
            <strong style="color: #1565C0;">R$ <?= number_format($fat_previsto, 2, ',', '.') ?></strong>
            <small><?= $qtd_previsto ?> horário(s) confirmado(s)</small>
        </div>

        <div class="stat-card" style="border-left: 4px solid #B87D72;">
            <span>📆 Total do Mês (<?= date('m/Y') ?>)</span>
            <strong style="color: #B87D72;">R$ <?= number_format($fat_mes, 2, ',', '.') ?></strong>
            <small>Concluídos + agendados do mês</small>
        </div>

        <div class="stat-card" style="border-left: 4px solid #8E6C88;">
            <span>💎 Ticket Médio</span>
            <strong>R$ <?= number_format($ticket_medio, 2, ',', '.') ?></strong>
            <small>Média por cliente (<?= $total_atendimentos ?> ativo(s))</small>
        </div>
    </div>


    <div class="card">
        <h2>📅 Agendamentos das Clientes</h2>
        <table>
            <thead>
                <tr>
                    <th>Data / Hora</th>
                    <th>Cliente</th>
                    <th>Procedimento</th>
                    <th>Observações</th>
                    <th>Valor</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($agendamentos): while ($row = $agendamentos->fetch_assoc()): 
                    $tel_limpo = preg_replace('/\D/', '', $row['whatsapp']);
                    $msg_lembrete = urlencode("Olá {$row['nome_cliente']}! Tudo bem? Passando para confirmar seu horário de {$row['servico']} no dia " . date('d/m', strtotime($row['data_servico'])) . " às {$row['hora_servico']} ✨");
                ?>
                <tr>
                    <td><strong><?= date('d/m/Y', strtotime($row['data_servico'])) ?></strong> às <?= $row['hora_servico'] ?></td>
                    <td><?= htmlspecialchars($row['nome_cliente']) ?><br><small><?= htmlspecialchars($row['whatsapp']) ?></small></td>
                    <td><?= htmlspecialchars($row['servico']) ?> <small>(<?= $row['duracao'] ?>)</small></td>
                    <td><small><?= $row['observacoes'] ? htmlspecialchars($row['observacoes']) : '-' ?></small></td>
                    <td>R$ <?= number_format($row['valor'], 2, ',', '.') ?></td>
                    <td><span class="badge <?= $row['status'] ?>"><?= $row['status'] ?></span></td>
                
                    <td>
                        <a href="https://wa.me<?= $tel_limpo ?>?text=<?= $msg_lembrete ?>" target="_blank" class="btn" style="background:#25D366;">WhatsApp</a>
                        <?php if ($row['status'] === 'Cancelado'): ?>
                            <a href="admin.php?status=Confirmado&id=<?= $row['id'] ?>" class="btn" style="background:#1565C0;">Reativar</a>
                        <?php else: ?>
                            <a href="admin.php?status=Concluido&id=<?= $row['id'] ?>" class="btn" style="background:#2E7D32;">Concluir</a>
                            <a href="admin.php?status=Cancelado&id=<?= $row['id'] ?>" class="btn" style="background:#E65100;">Cancelar</a>
                        <?php endif; ?>
                        <a href="admin.php?excluir_ag=<?= $row['id'] ?>" onclick="return confirm('Apagar este registro definitivamente?')" class="btn" style="background:#C62828;">Excluir</a>
                    </td>


                </tr>
                <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2>✨ Gerenciar Procedimentos & Preços</h2>
        <form method="POST" enctype="multipart/form-data" style="margin-bottom: 18px;">
            <input type="text" name="nome" placeholder="Nome (Ex: Mega Volume)" required>
            <input type="text" name="descricao" placeholder="Descrição curta" required style="width:240px;">
            <input type="number" step="0.01" name="valor" placeholder="Valor (Ex: 190.00)" required style="width:130px;">
            <input type="text" name="duracao" placeholder="Duração (Ex: 2h00)" required style="width:130px;">
            <input type="file" name="foto" accept="image/*">
            <button type="submit" name="novo_procedimento" class="btn" style="background:#B87D72; padding:10px 16px;">+ Adicionar</button>
        </form>

        <table>
            <thead>
                <tr><th>Procedimento</th><th>Descrição</th><th>Duração</th><th>Valor</th><th>Ação</th></tr>
            </thead>
                       <tbody>
                <?php if ($procedimentos): while ($p = $procedimentos->fetch_assoc()): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($p['nome']) ?></strong></td>
                    <td><?= htmlspecialchars($p['descricao']) ?></td>
                    <td><?= htmlspecialchars($p['duracao']) ?></td>
                    <td>R$ <?= number_format($p['valor'], 2, ',', '.') ?></td>
                    <td>
                        <button type="button" onclick="document.getElementById('edit-proc-<?= $p['id'] ?>').style.display = document.getElementById('edit-proc-<?= $p['id'] ?>').style.display === 'none' ? 'table-row' : 'none'" class="btn" style="background:#1565C0;">Editar</button>
                        <a href="admin.php?excluir_proc=<?= $p['id'] ?>" onclick="return confirm('Remover procedimento?')" class="btn" style="background:#C62828;">Remover</a>
                    </td>
                </tr>
                <tr id="edit-proc-<?= $p['id'] ?>" style="display:none; background:#FAF7F4;">
                    <td colspan="5">
                        <form method="POST" enctype="multipart/form-data" style="margin:0; display:flex; flex-wrap:wrap; gap:6px; align-items:center;">
                            <input type="hidden" name="id_proc" value="<?= $p['id'] ?>">
                            <input type="text" name="nome" value="<?= htmlspecialchars($p['nome']) ?>" required style="width:170px;">
                            <input type="text" name="descricao" value="<?= htmlspecialchars($p['descricao']) ?>" required style="width:240px;">
                            <input type="number" step="0.01" name="valor" value="<?= $p['valor'] ?>" required style="width:100px;">
                            <input type="text" name="duracao" value="<?= htmlspecialchars($p['duracao']) ?>" required style="width:90px;">
                            <input type="file" name="foto" accept="image/*" title="Trocar foto (opcional)" style="width:190px;">
                            <button type="submit" name="editar_procedimento" class="btn" style="background:#2E7D32; padding:9px 14px;">Salvar</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; endif; ?>
            </tbody>

        </table>
    </div>

    <div class="card">
        <h2>🚫 Bloquear Dia Inteiro ou Horário Específico</h2>
        <form method="POST" style="margin-bottom: 18px;">
            <input type="date" name="data_bloqueio" required>
            <select name="hora_bloqueio">
                <option value="DIA_INTEIRO">Dia Inteiro</option>
                <option value="09:00">09:00</option>
                <option value="11:00">11:00</option>
                <option value="13:30">13:30</option>
                <option value="15:30">15:30</option>
                <option value="17:30">17:30</option>
                <option value="19:00">19:00</option>
            </select>
            <input type="text" name="motivo" placeholder="Motivo (Ex: Curso, Feriado, Folga)" required>

                        <button type="submit" name="bloquear" class="btn" style="background:#B87D72; padding:10px 18px;">Bloquear</button>
        </form>

        <table>
            <thead>
                <tr><th>Data</th><th>Horário</th><th>Motivo</th><th>Ação</th></tr>
            </thead>
            <tbody>
                <?php if ($bloqueios): while ($b = $bloqueios->fetch_assoc()): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($b['data_bloqueio'])) ?></td>
                    <td><?= $b['hora_bloqueio'] === 'DIA_INTEIRO' ? 'Dia Inteiro' : $b['hora_bloqueio'] ?></td>
                    <td><?= htmlspecialchars($b['motivo']) ?></td>
                    <td><a href="admin.php?desbloquear=<?= $b['id'] ?>" class="btn" style="background:#7D6D68;">Desbloquear</a></td>
                </tr>
                <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

</body>
</html>
