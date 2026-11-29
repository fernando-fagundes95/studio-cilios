# ✨ Sistema de Agendamento Online & Gestão — Estúdio de Cílios

Sistema web completo desenvolvido para estúdios de extensão de cílios e estética, unindo uma landing page moderna para agendamento online das clientes e um painel administrativo com controle financeiro, gestão de serviços e bloqueio de agenda.

## 🚀 Funcionalidades

### 👩‍💼 Área da Cliente (`index.php`)
- **Agendamento Online em Tempo Real:** Escolha do procedimento, data no calendário dinâmico e horários disponíveis.
- **Trava Automática de Horários:** Horários já reservados ou bloqueados pelo estúdio ficam indisponíveis automaticamente, evitando conflitos na agenda.
- **Resumo Dinâmico & Comprovante WhatsApp:** Exibição do resumo do agendamento antes da confirmação e link direto para envio do comprovante no WhatsApp do estúdio.
- **Galeria de Técnicas & FAQ:** Apresentação visual dos procedimentos e seção interativa de dúvidas frequentes.

### 🔐 Painel Administrativo (`admin.php`)
- **Indicadores Financeiros:** Acompanhamento em tempo real de **Faturamento Concluído**, **Previsto (Agendados)**, **Total do Mês** e **Ticket Médio**.
- **Gestão de Agendamentos:** Confirmação via WhatsApp com mensagem pronta, conclusão de atendimento, cancelamento e exclusão de registros.
- **Catálogo Dinâmico de Procedimentos:** Cadastro e remoção de serviços, valores, durações e upload de fotos direto pelo painel.
- **Bloqueio de Agenda:** Bloqueio de dias inteiros (feriados, cursos, folgas) ou horários específicos.

## 🛠️ Tecnologias Utilizadas
- **Front-end:** HTML5, CSS3 (Responsivo), JavaScript (Vanilla)
- **Back-end:** PHP 8+
- **Banco de Dados:** MySQL (`studio_cilios.sql`)

## ⚙️ Como Rodar Localmente
1. Clone este repositório dentro da pasta `htdocs` do seu XAMPP (`C:\xampp\htdocs\studio-cilios`).
2. Inicie os módulos **Apache** e **MySQL** no XAMPP.
3. Acesse o **phpMyAdmin**, crie um banco chamado `studio_cilios` e importe o arquivo `studio_cilios.sql`.
4. Ajuste a porta/credenciais de conexão no topo de `index.php` e `admin.php` (padrão local: porta `3307`, usuário `root`, senha vazia).
5. Acesse `http://localhost/studio-cilios/` no navegador.

---
Desenvolvido por **Fernando Fagundes** | Full Stack Web Developer
