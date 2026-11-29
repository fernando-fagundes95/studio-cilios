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

if (isset($_SESSION['logado_cilios'])) {
    if (isset($_GET['status']) && isset($_GET['id'])) {
        $id = (int) $_GET['id'];
        $status = $conn->real_escape_string($_GET['status']);
        $conn->query("UPDATE agendamentos SET status = '$status' WHERE id = $id");
        header("Location: admin.php");
        exit;
    }

    if (isset($_POST['bloquear'])) {
        $data_b = $conn->real_escape_string($_POST['data_bloqueio']);
        $hora_b = $conn->real_escape_string($_POST['hora_bloqueio']);
        $motivo = $conn->real_escape_string($_POST['motivo']);
        $conn->query("INSERT INTO bloqueios (data_bloqueio, hora_bloqueio, motivo) VALUES ('$data_b', '$hora_b', '$motivo')");
    }

    if (isset($_GET['desbloquear'])) {
        $id_b = (int) $_GET['desbloquear'];
        $conn->query("DELETE FROM bloqueios WHERE id = $id_b");
        header("Location: admin.php");
        exit;
    }

    $agendamentos = $conn->query("SELECT * FROM agendamentos ORDER BY data_servico ASC, hora_servico ASC");
    $bloqueios = $conn->query("SELECT * FROM bloqueios ORDER BY data_bloqueio ASC");
    $res_total = $conn->query("SELECT SUM(valor) as total FROM agendamentos WHERE status != 'Cancelado'");
    $total_previsto = ($res_total && $row_t = $res_total->fetch_assoc()) ? ($row_t['total'] ?? 0) : 0;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel Administrativo | Bella Lashes Studio</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #FAF7F4; color: #3A2E2B; margin: 0; padding: 24px; }
        .login-wrap { display: flex; justify-content: center; align-items: center; height: 90vh; }
        .login-box { background: #fff; padding: 36px; border-radius: 16px; border: 1px solid #EAE0DC; width: 340px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .top { max-width: 1100px; margin: 0 auto 24px; display: flex; justify-content: space-between; align-items: center; }
        .card { max-width: 1100px; margin: 0 auto 24px; background: #fff; padding: 24px; border-radius: 16px; border: 1px solid #EAE0DC; }
        h2 { color: #B87D72; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #EAE0DC; }
        th { background: #F3E8E5; color: #3A2E2B; }
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .Confirmado { background: #E3F2FD; color: #1565C0; }
        .Concluido { background: #E8F5E9; color: #2E7D32; }
        .Cancelado { background: #FFEBEE; color: #C62828; }
        .btn { padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: bold; color: #fff; display: inline-block; border: none; cursor: pointer; }
        input, select { padding: 10px; border: 1px solid #EAE0DC; border-radius: 8px; margin-right: 8px; }
        .login-box input { width: 100%; margin-bottom: 12px; box-sizing: border-box; }
        .login-box button { width: 100%; padding: 12px; background: #B87D72; color: #fff; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>

<?php if (!isset($_SESSION['logado_cilios'])): ?>
    <div class="login-wrap">
        <form method="POST" class="login-box">
            <h2>✨ Painel Bella Lashes</h2>
            <?php if (isset($erro)) echo "<p style='color:red;font-size:13px;'>$erro</p>"; ?>
            <input type="text" name="usuario" placeholder="Usuário (admin)" required>
            <input type="password" name="senha" placeholder="Senha (1234)" required>
            <button type="submit" name="entrar">Acessar Agenda</button>
        </form>
    </div>
<?php else: ?>
    <div class="top">
        <div>
            <h1 style="margin:0; color:#B87D72;">✨ Bella Lashes — Painel da Especialista</h1>
            <small>Faturamento previsto (ativos): <strong>R$ <?= number_format($total_previsto, 2, ',', '.') ?></strong></small>
        </div>
        <div>
            <a href="index.php" class="btn" style="background:#7D6D68;">Ver Site</a>
            <a href="admin.php?sair=1" class="btn" style="background:#C62828;">Sair</a>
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
                    <td>R$ <?= number_format($row['valor'], 2, ',', '.') ?></td>
                    <td><span class="badge <?= $row['status'] ?>"><?= $row['status'] ?></span></td>
                    <td>
                        <a href="https://wa.me<?= $tel_limpo ?>?text=<?= $msg_lembrete ?>" target="_blank" class="btn" style="background:#25D366;">WhatsApp</a>
                        <a href="admin.php?status=Concluido&id=<?= $row['id'] ?>" class="btn" style="background:#2E7D32;">Concluir</a>
                        <a href="admin.php?status=Cancelado&id=<?= $row['id'] ?>" class="btn" style="background:#C62828;">Cancelar</a>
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
