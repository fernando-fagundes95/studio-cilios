-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Tempo de geração: 29-Nov-2026 às 17:17
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `studio_cilios`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `agendamentos`
--

CREATE TABLE `agendamentos` (
  `id` int(11) NOT NULL,
  `servico` varchar(100) NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `duracao` varchar(30) NOT NULL,
  `data_servico` date NOT NULL,
  `hora_servico` varchar(10) NOT NULL,
  `nome_cliente` varchar(120) NOT NULL,
  `whatsapp` varchar(30) NOT NULL,
  `observacoes` text DEFAULT NULL,
  `status` varchar(30) DEFAULT 'Confirmado',
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `agendamentos`
--

INSERT INTO `agendamentos` (`id`, `servico`, `valor`, `duracao`, `data_servico`, `hora_servico`, `nome_cliente`, `whatsapp`, `observacoes`, `status`, `criado_em`) VALUES
(4, 'Volume Russo Luxo', 210.00, '2h30', '2026-11-30', '09:00', 'maria das flores ', '43984381586', 'primeira vez', 'Confirmado', '2026-11-29 15:38:01');

-- --------------------------------------------------------

--
-- Estrutura da tabela `bloqueios`
--

CREATE TABLE `bloqueios` (
  `id` int(11) NOT NULL,
  `data_bloqueio` date NOT NULL,
  `hora_bloqueio` varchar(20) DEFAULT 'DIA_INTEIRO',
  `motivo` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `procedimentos`
--

CREATE TABLE `procedimentos` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` varchar(200) NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `duracao` varchar(30) NOT NULL,
  `imagem` varchar(255) DEFAULT 'img/padrao.jpg',
  `ativo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `procedimentos`
--

INSERT INTO `procedimentos` (`id`, `nome`, `descricao`, `valor`, `duracao`, `imagem`, `ativo`) VALUES
(1, 'Volume Brasileiro', 'Efeito marcante e alinhado com fios tecnológicos em formato Y', 160.00, '2h00', 'img/brasileiro.jpg', 1),
(2, 'Fio a Fio Clássico', 'Naturalidade e elegância (efeito rímel alongado)', 140.00, '1h45', 'img/fioafio.jpg', 1),
(3, 'Volume Egípcio / Fox Eyes', 'Olhar alongado e sofisticado com fios leves', 180.00, '2h15', 'img/egipcio.jpg', 1),
(4, 'Volume Russo Luxo', 'Máximo volume e preenchimento aveludado artesanal', 210.00, '2h30', 'img/russo.jpg', 1),
(5, 'Manutenção (até 20 dias)', 'Reposição dos fios e higienização completa', 95.00, '1h15', 'img/manutencao.jpg', 1);

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `agendamentos`
--
ALTER TABLE `agendamentos`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `bloqueios`
--
ALTER TABLE `bloqueios`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `procedimentos`
--
ALTER TABLE `procedimentos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `agendamentos`
--
ALTER TABLE `agendamentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `bloqueios`
--
ALTER TABLE `bloqueios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `procedimentos`
--
ALTER TABLE `procedimentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
