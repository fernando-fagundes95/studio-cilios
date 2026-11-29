<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'studio_cilios', 3307);
$conn->set_charset("utf8mb4");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar_agendamento'])) {
    $servico = $conn->real_escape_string($_POST['servico']);
    $valor = (float) $_POST['valor'];
    $duracao = $conn->real_escape_string($_POST['duracao']);
    $data_servico = $conn->real_escape_string($_POST['data_servico']);
    $hora_servico = $conn->real_escape_string($_POST['hora_servico']);
    $nome_cliente = $conn->real_escape_string($_POST['nome_cliente']);
    $whatsapp = $conn->real_escape_string($_POST['whatsapp']);
    $observacoes = $conn->real_escape_string($_POST['observacoes']);

    $sql = "INSERT INTO agendamentos (servico, valor, duracao, data_servico, hora_servico, nome_cliente, whatsapp, observacoes) 
            VALUES ('$servico', '$valor', '$duracao', '$data_servico', '$hora_servico', '$nome_cliente', '$whatsapp', '$observacoes')";

    if ($conn->query($sql)) {
        $data_formatada = date('d/m/Y', strtotime($data_servico));
        $valor_formatado = number_format($valor, 2, ',', '.');

        $_SESSION['msg_sucesso'] = "Agendamento confirmado com sucesso para <strong>$nome_cliente</strong> no dia <strong>$data_formatada às $hora_servico</strong>!";
        $texto_zap = urlencode("Olá! Acabei de agendar pelo site:\n✨ *Procedimento:* $servico (R$ $valor_formatado)\n📅 *Data:* $data_formatada às $hora_servico\n👩 *Cliente:* $nome_cliente");
        $_SESSION['link_zap'] = "https://wa.me";

        header("Location: index.php?agendado=1#agendar");
        exit;
    }
}

$mensagem_sucesso = $_SESSION['msg_sucesso'] ?? "";
$link_whatsapp = $_SESSION['link_zap'] ?? "";
unset($_SESSION['msg_sucesso'], $_SESSION['link_zap']);

$procedimentos = [];
$res_proc = $conn->query("SELECT * FROM procedimentos WHERE ativo = 1 ORDER BY id ASC");
while ($p = $res_proc->fetch_assoc()) {
    $procedimentos[] = $p;
}
$primeiro = !empty($procedimentos) ? $procedimentos[0] : ['nome' => 'Volume Brasileiro', 'valor' => 160.00, 'duracao' => '2h00'];

$ocupados = [];
$res_ag = $conn->query("SELECT data_servico, hora_servico FROM agendamentos WHERE status != 'Cancelado'");
while ($row = $res_ag->fetch_assoc()) {
    $ocupados[] = ['data' => $row['data_servico'], 'hora' => $row['hora_servico']];
}

$bloqueados = [];
$res_bl = $conn->query("SELECT data_bloqueio, hora_bloqueio FROM bloqueios");
while ($row = $res_bl->fetch_assoc()) {
    $bloqueados[] = ['data' => $row['data_bloqueio'], 'hora' => $row['hora_bloqueio']];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumina Lashes Studio | Extensão de Cílios & Estética</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="top-bar">✨ Atendimento exclusivo com hora marcada em Londrina & Região ✨</div>

    <header>
        <div class="nav-container">
            <a href="#" class="logo">Lumina Lashes <span>Studio & Estética</span></a>
            <nav>
                <a href="#inicio">Início</a>
                <a href="#agendar">Agendar</a>
                <a href="#galeria">Resultados</a>
                <a href="#duvidas">Dúvidas</a>
                <a href="admin.php" style="color: var(--rose-principal);">Área Restrita</a>
            </nav>
            <a href="#agendar" class="btn-nav">Agendar Horário</a>
        </div>
    </header>

    <section class="hero" id="inicio">
        <div>
            <span class="hero-tag">Realce sua beleza natural</span>
            <h1>Agende Seu Olhar Perfeito.</h1>
            <p>Extensão de cílios personalizada com técnicas modernas, fios de seda ultra leves e mapeamento exclusivo para valorizar o formato dos seus olhos sem danificar os fios naturais.</p>
            <a href="#agendar" class="btn-nav" style="padding: 14px 32px; font-size: 14px; display: inline-block;">Escolher Procedimento</a>

            <div class="hero-badges">
                <div class="badge-item"><strong>100% Personalizado</strong>Visagismo & Mapeamento</div>
                <div class="badge-item"><strong>Alta Retenção</strong>Produtos hipoalergênicos</div>
                <div class="badge-item"><strong>Conforto Total</strong>Ambiente climatizado</div>
            </div>
        </div>
        <div class="hero-img-box" style="background: linear-gradient(135deg, #F3E8E5 0%, #E3C7C0 100%); display:flex; align-items:center; justify-content:center;">
            <?php if (file_exists('img/capa.jpg')): ?>
                <img src="img/capa.jpg" alt="Lumina Lashes Studio">
            <?php else: ?>
                <div style="text-align:center; padding:30px; color:#8A564C;">
                    <div style="font-size:48px; margin-bottom:10px;">✨👁️✨</div>
                    <h3 class="serif" style="font-size:32px;">Lumina Lashes Studio</h3>
                    <p style="font-size:13px; margin:0 auto;">Salve sua foto favorita como <strong>img/capa.jpg</strong> para exibi-la aqui</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="booking-section" id="agendar">
        <div class="booking-wrapper">
            <div class="section-header">
                <h2>Agendamento Online</h2>
                <p>Selecione o procedimento desejado, escolha o melhor dia e horário e garanta sua vaga em poucos segundos.</p>
            </div>

            <?php if ($mensagem_sucesso): ?>
                <div class="alert-success">
                    <p style="font-size: 16px;">✅ <?= $mensagem_sucesso ?></p>
                    <a href="<?= $link_whatsapp ?>" target="_blank" class="btn-zap">Enviar Comprovante no WhatsApp</a>
                </div>
            <?php endif; ?>

            <form method="POST" class="booking-grid">
                <div class="step-box">
                    <div class="step-title"><span class="step-num">1</span> Escolha o Procedimento</div>
                    <p class="step-sub">Clique na técnica desejada para selecionar:</p>

                    <?php foreach ($procedimentos as $index => $proc): ?>
                        <div class="service-card <?= $index === 0 ? 'active' : '' ?>" onclick="selecionarServico(this, '<?= htmlspecialchars($proc['nome'], ENT_QUOTES) ?>', <?= $proc['valor'] ?>, '<?= htmlspecialchars($proc['duracao'], ENT_QUOTES) ?>')">
                            <?php if (!empty($proc['imagem']) && file_exists($proc['imagem'])): ?>
                                <img src="<?= htmlspecialchars($proc['imagem']) ?>" alt="<?= htmlspecialchars($proc['nome']) ?>">
                            <?php else: ?>
                                <div style="width:64px; height:64px; border-radius:10px; background:linear-gradient(135deg,#F3E8E5,#E2C6BF); display:flex; align-items:center; justify-content:center; font-size:22px;">✨</div>
                            <?php endif; ?>
                            <div class="service-info">
                                <h4><?= htmlspecialchars($proc['nome']) ?></h4>
                                <span><?= htmlspecialchars($proc['duracao']) ?> • <?= htmlspecialchars($proc['descricao']) ?></span>
                            </div>
                            <div class="service-price">R$ <?= number_format($proc['valor'], 0, ',', '.') ?></div>
                            <div class="radio-circle"></div>
                        </div>
                    <?php endforeach; ?>

                    <input type="hidden" name="servico" id="inputServico" value="<?= htmlspecialchars($primeiro['nome']) ?>">
                    <input type="hidden" name="valor" id="inputValor" value="<?= $primeiro['valor'] ?>">
                    <input type="hidden" name="duracao" id="inputDuracao" value="<?= htmlspecialchars($primeiro['duracao']) ?>">
                    <div class="studio-note-card">
                        <div class="studio-note-img">
                            <?php if (file_exists('img/estudio.jpg')): ?>
                                <img src="img/estudio.jpg" alt="Ambiente do Estúdio">
                            <?php elseif (file_exists('img/capa.jpg')): ?>
                                <img src="img/capa.jpg" alt="Ambiente do Estúdio">
                            <?php else: ?>
                                <span>✨ Ambiente Climatizado & Biossegurança</span>
                            <?php endif; ?>
                        </div>
                        <div class="studio-note-text">
                            <h4>Experiência Exclusiva</h4>
                            <p>Atendimento individualizado com análise de visagismo, materiais 100% esterilizados e higienização completa antes de cada aplicação.</p>
                            <div class="studio-tags">
                                <span>✓ Sem danos aos fios</span>
                                <span>✓ Alta retenção</span>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="step-box">
                    <div class="step-title"><span class="step-num">2</span> Selecione Data e Horário</div>
                    <p class="step-sub">Horários já reservados ou bloqueados ficam indisponíveis automaticamente:</p>

                    <div class="calendar-card">
                        <div class="cal-header">
                            <button type="button" onclick="mudarMes(-1)">‹</button>
                            <strong id="mesAnoLabel" style="font-size: 15px; text-transform: capitalize;"></strong>
                            <button type="button" onclick="mudarMes(1)">›</button>
                        </div>
                        <div class="cal-grid" id="calendarioGrid"></div>
                    </div>

                    <div>
                        <strong style="font-size: 13px;">Horários disponíveis para <span id="dataSelecionadaTexto" style="color: var(--rose-principal);">selecione um dia</span>:</strong>
                        <div class="slots-grid" id="horariosGrid"></div>
                    </div>

                    <input type="hidden" name="data_servico" id="inputData" required>
                    <input type="hidden" name="hora_servico" id="inputHora" required>

                    <div class="client-form">
                        <div class="booking-summary">
                            📋 <strong>Resumo:</strong> <span id="resumoServico"><?= htmlspecialchars($primeiro['nome']) ?></span> • <span id="resumoDataHora">Escolha um horário</span> • <strong id="resumoValor">R$ <?= number_format($primeiro['valor'], 2, ',', '.') ?></strong>
                        </div>

                        <div class="form-group">
                            <label>Seu Nome Completo *</label>
                            <input type="text" name="nome_cliente" placeholder="Ex: Maria Fernanda Silva" required>
                        </div>
                        <div class="form-group">
                            <label>Seu WhatsApp *</label>
                            <input type="text" name="whatsapp" placeholder="(43) 99999-9999" required>
                        </div>
                        <div class="form-group">
                            <label>Observações (Opcional)</label>
                            <input type="text" name="observacoes" placeholder="Ex: Primeira vez fazendo extensão, alergia, etc.">
                        </div>

                        <button type="submit" name="confirmar_agendamento" class="btn-submit" onclick="return validarAgendamento()">
                            Confirmar Agendamento ✨
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <section class="gallery-section" id="galeria">
        <div class="section-header">
            <h2>Técnicas & Resultados</h2>
            <p>Conheça o acabamento de cada estilo antes de escolher o seu.</p>
        </div>
        <div class="gallery-grid">
            <div class="gallery-card">
                <div class="gallery-thumb">
                    <?php if (file_exists('img/brasileiro.jpg')): ?><img src="img/brasileiro.jpg" alt="Volume Brasileiro"><?php else: ?>✨ Volume Brasileiro<?php endif; ?>
                </div>
                <div class="gallery-info">
                    <h4 class="serif">Volume Brasileiro</h4>
                    <p>Fios em formato Y que entregam preenchimento marcante com leveza e ótima retenção.</p>
                </div>
            </div>
            <div class="gallery-card">
                <div class="gallery-thumb">
                    <?php if (file_exists('img/fioafio.jpg')): ?><img src="img/fioafio.jpg" alt="Fio a Fio"><?php else: ?>👁️ Fio a Fio Clássico<?php endif; ?>
                </div>
                <div class="gallery-info">
                    <h4 class="serif">Fio a Fio Clássico</h4>
                    <p>Ideal para quem busca naturalidade sofisticada no dia a dia, simulando cílios alongados.</p>
                </div>
            </div>
            <div class="gallery-card">
                <div class="gallery-thumb">
                    <?php if (file_exists('img/russo.jpg')): ?><img src="img/russo.jpg" alt="Volume Russo"><?php else: ?>💎 Volume Russo & Egípcio<?php endif; ?>
                </div>
                <div class="gallery-info">
                    <h4 class="serif">Volume Russo & Egípcio</h4>
                    <p>Olhar poderoso e definido com fans artesanais ultra macios e personalizados para o seu rosto.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="faq-section" id="duvidas">
        <div class="section-header">
            <h2>Dúvidas Frequentes</h2>
            <p>Clique na pergunta para ver as orientações do estúdio.</p>
        </div>
        <div class="faq-item" onclick="this.classList.toggle('open')">
            <div class="faq-question">Quanto tempo dura a extensão de cílios? <span>+</span></div>
            <div class="faq-answer">Com os cuidados diários recomendados, a extensão dura em média de 25 a 35 dias, acompanhando o ciclo natural de crescimento dos seus fios. Recomendamos a manutenção entre 15 e 20 dias.</div>
        </div>
        <div class="faq-item" onclick="this.classList.toggle('open')">
            <div class="faq-question">A extensão estraga os cílios naturais? <span>+</span></div>
            <div class="faq-answer">Não! Quando aplicada com isolamento correto fio a fio e peso adequado para cada estrutura, seus cílios naturais crescem normalmente e permanecem 100% saudáveis.</div>
        </div>
        <div class="faq-item" onclick="this.classList.toggle('open')">
            <div class="faq-question">Como devo me preparar para o dia do atendimento? <span>+</span></div>
            <div class="faq-answer">Compareça sem maquiagem na região dos olhos (sem rímel ou delineador) e evite produtos oleosos no rosto nas 24h anteriores para garantir máxima retenção.</div>
        </div>
    </section>

    <footer>
        <p><strong>Lumina Lashes Studio</strong> • Londrina - PR</p>
        <p style="margin-top: 6px;">Desenvolvido por <strong>Fernando Fagundes</strong> | Full Stack Web Developer</p>
    </footer>

    <script>
        const agendamentosOcupados = <?= json_encode($ocupados) ?>;
        const bloqueiosAdmin = <?= json_encode($bloqueados) ?>;
        const horariosPadrao = ['09:00', '11:00', '13:30', '15:30', '17:30', '19:00'];

        let dataAtual = new Date();
        let mesExibido = dataAtual.getMonth();
        let anoExibido = dataAtual.getFullYear();
        let dataEscolhidaISO = '';
        let horaEscolhida = '';

        function atualizarResumo() {
            const serv = document.getElementById('inputServico').value;
            const val = parseFloat(document.getElementById('inputValor').value).toLocaleString('pt-BR', {
                style: 'currency',
                currency: 'BRL'
            });
            document.getElementById('resumoServico').innerText = serv;
            document.getElementById('resumoValor').innerText = val;
            if (dataEscolhidaISO && horaEscolhida) {
                const p = dataEscolhidaISO.split('-');
                document.getElementById('resumoDataHora').innerText = `${p[2]}/${p[1]}/${p[0]} às ${horaEscolhida}`;
            } else {
                document.getElementById('resumoDataHora').innerText = 'Escolha um horário';
            }
        }

        function selecionarServico(elemento, nome, valor, duracao) {
            document.querySelectorAll('.service-card').forEach(c => c.classList.remove('active'));
            elemento.classList.add('active');
            document.getElementById('inputServico').value = nome;
            document.getElementById('inputValor').value = valor;
            document.getElementById('inputDuracao').value = duracao;
            atualizarResumo();
        }

        function renderizarCalendario() {
            const grid = document.getElementById('calendarioGrid');
            const label = document.getElementById('mesAnoLabel');
            grid.innerHTML = '';

            const meses = ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
            label.innerText = `${meses[mesExibido]} ${anoExibido}`;

            const diasSemana = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
            diasSemana.forEach(d => {
                grid.innerHTML += `<div class="cal-day-name">${d}</div>`;
            });

            const primeiroDia = new Date(anoExibido, mesExibido, 1).getDay();
            const totalDias = new Date(anoExibido, mesExibido + 1, 0).getDate();
            const hoje = new Date();
            hoje.setHours(0, 0, 0, 0);

            for (let i = 0; i < primeiroDia; i++) {
                grid.innerHTML += `<div></div>`;
            }

            for (let dia = 1; dia <= totalDias; dia++) {
                const dataObj = new Date(anoExibido, mesExibido, dia);
                const iso = `${anoExibido}-${String(mesExibido + 1).padStart(2, '0')}-${String(dia).padStart(2, '0')}`;

                const diaBloqueado = bloqueiosAdmin.some(b => b.data === iso && b.hora === 'DIA_INTEIRO');
                const passado = dataObj < hoje || dataObj.getDay() === 0;

                let classes = 'cal-day';
                if (passado || diaBloqueado) classes += ' disabled';
                if (iso === dataEscolhidaISO) classes += ' selected';

                if (passado || diaBloqueado) {
                    grid.innerHTML += `<div class="${classes}">${dia}</div>`;
                } else {
                    grid.innerHTML += `<div class="${classes}" onclick="escolherDia('${iso}', ${dia})">${dia}</div>`;
                }
            }
        }

        function mudarMes(delta) {
            mesExibido += delta;
            if (mesExibido > 11) {
                mesExibido = 0;
                anoExibido++;
            }
            if (mesExibido < 0) {
                mesExibido = 11;
                anoExibido--;
            }
            renderizarCalendario();
        }

        function escolherDia(iso, dia) {
            dataEscolhidaISO = iso;
            horaEscolhida = '';
            document.getElementById('inputData').value = iso;
            document.getElementById('inputHora').value = '';

            const partes = iso.split('-');
            document.getElementById('dataSelecionadaTexto').innerText = `${partes[2]}/${partes[1]}/${partes[0]}`;
            renderizarCalendario();
            renderizarHorarios(iso);
            atualizarResumo();
        }

        function renderizarHorarios(iso) {
            const container = document.getElementById('horariosGrid');
            container.innerHTML = '';

            horariosPadrao.forEach(hora => {
                const ocupado = agendamentosOcupados.some(a => a.data === iso && a.hora === hora);
                const bloqueado = bloqueiosAdmin.some(b => b.data === iso && b.hora === hora);

                if (ocupado || bloqueado) {
                    container.innerHTML += `<div class="time-slot disabled">${hora}</div>`;
                } else {
                    container.innerHTML += `<div class="time-slot" onclick="escolherHora(this, '${hora}')">${hora}</div>`;
                }
            });
        }

        function escolherHora(el, hora) {
            document.querySelectorAll('.time-slot').forEach(s => s.classList.remove('selected'));
            el.classList.add('selected');
            horaEscolhida = hora;
            document.getElementById('inputHora').value = hora;
            atualizarResumo();
        }

        function validarAgendamento() {
            if (!document.getElementById('inputData').value || !document.getElementById('inputHora').value) {
                alert('Por favor, selecione uma data e um horário disponível antes de confirmar!');
                return false;
            }
            return true;
        }

        renderizarCalendario();
        const amanha = new Date();
        amanha.setDate(amanha.getDate() + 1);
        if (amanha.getDay() === 0) amanha.setDate(amanha.getDate() + 1);
        const isoInicial = `${amanha.getFullYear()}-${String(amanha.getMonth() + 1).padStart(2, '0')}-${String(amanha.getDate()).padStart(2, '0')}`;
        escolherDia(isoInicial, amanha.getDate());
    </script>

</body>

</html>