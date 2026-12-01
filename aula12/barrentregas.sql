-- Aula 12 - Sistema de entregas
-- Banco de dados `barrentregas`

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `barrentregas` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `barrentregas`;

-- --------------------------------------------------------
-- usuarios (nome, e-mail, senha, tipo)
-- A senha é salva com hash("sha256", $senha), que tem 64 caracteres.
-- tipo: consumidor, entregador ou gerente
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `senha` varchar(256) NOT NULL,
  `tipo` enum('consumidor','entregador','gerente') NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- entregas (id_consumidor, id_entregador, largura, altura, profundidade, peso, sensivel, status)
-- Medidas em cm e peso em kg.
-- id_entregador fica NULL até algum entregador aceitar a entrega.
-- sensivel: 1 = sim, 0 = não
-- status: disponivel -> em_rota -> entregue (ou cancelado, pelo gerente)
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `entregas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_consumidor` int(11) NOT NULL,
  `id_entregador` int(11) DEFAULT NULL,
  `largura` decimal(10,2) NOT NULL,
  `altura` decimal(10,2) NOT NULL,
  `profundidade` decimal(10,2) NOT NULL,
  `peso` decimal(10,2) NOT NULL,
  `sensivel` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('disponivel','em_rota','entregue','cancelado') NOT NULL DEFAULT 'disponivel',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Gerente cadastrado na mão (gerente não tem cadastro pelo site)
-- e-mail: gerente@entregas.com
-- senha:  123
-- --------------------------------------------------------

INSERT IGNORE INTO `usuarios` (`id`, `nome`, `email`, `senha`, `tipo`) VALUES
(NULL, 'Gerente', 'gerente@entregas.com', 'a665a45920422f9d417e4867efdc4fb8a04a1f3fff1fa07e998e86f7f7a27ae3', 'gerente');
