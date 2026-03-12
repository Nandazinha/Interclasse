-- Banco de Dados Interclasse ETEC 2026
-- Executar no phpMyAdmin ou MySQL

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS `interclasse_etec` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `interclasse_etec`;

-- Tabela de Usuários
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `usuario` VARCHAR(100) NOT NULL UNIQUE,
  `email` VARCHAR(150),
  `nome` VARCHAR(150) NOT NULL,
  `senha` VARCHAR(255) NOT NULL,
  `papel` ENUM('usuario', 'organizador', 'admin') DEFAULT 'usuario',
  `data_criacao` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `data_atualizacao` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de Modalidades
CREATE TABLE IF NOT EXISTS `modalidades` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nome` VARCHAR(100) NOT NULL UNIQUE,
  `descricao` TEXT,
  `icone` VARCHAR(50),
  `data_criacao` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de Times
CREATE TABLE IF NOT EXISTS `times` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nome` VARCHAR(100) NOT NULL,
  `turma` VARCHAR(50),
  `modalidade_id` INT,
  `vitórias` INT DEFAULT 0,
  `derrotas` INT DEFAULT 0,
  `pontos` INT DEFAULT 0,
  `data_criacao` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`modalidade_id`) REFERENCES `modalidades`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de Jogadores
CREATE TABLE IF NOT EXISTS `jogadores` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nome` VARCHAR(150) NOT NULL,
  `numero` INT,
  `posicao` VARCHAR(100),
  `time_id` INT NOT NULL,
  `pontos` INT DEFAULT 0,
  `jogos` INT DEFAULT 0,
  `data_criacao` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`time_id`) REFERENCES `times`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de Partidas
CREATE TABLE IF NOT EXISTS `partidas` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `time1_id` INT NOT NULL,
  `time2_id` INT NOT NULL,
  `modalidade_id` INT NOT NULL,
  `data_hora` DATETIME NOT NULL,
  `local` VARCHAR(100),
  `placar_time1` INT,
  `placar_time2` INT,
  `status` ENUM('agendado', 'em_andamento', 'finalizado') DEFAULT 'agendado',
  `data_criacao` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`time1_id`) REFERENCES `times`(`id`),
  FOREIGN KEY (`time2_id`) REFERENCES `times`(`id`),
  FOREIGN KEY (`modalidade_id`) REFERENCES `modalidades`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de Chaves
CREATE TABLE IF NOT EXISTS `chaves` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nome` VARCHAR(100) NOT NULL,
  `modalidade_id` INT NOT NULL,
  `descricao` TEXT,
  `data_criacao` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`modalidade_id`) REFERENCES `modalidades`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de Campeões
CREATE TABLE IF NOT EXISTS `campeoes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `posicao` INT NOT NULL,
  `time_id` INT NOT NULL,
  `pontos` INT DEFAULT 0,
  `data_criacao` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`time_id`) REFERENCES `times`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de Organizadores
CREATE TABLE IF NOT EXISTS `organizadores` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `usuario_id` INT NOT NULL,
  `modalidade_id` INT,
  `data_criacao` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`modalidade_id`) REFERENCES `modalidades`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserir Modalidades
INSERT INTO `modalidades` (`nome`, `descricao`, `icone`) VALUES
('VÔLEI FEMININO', 'Equipes Femininas - Quadra 1', '🏐'),
('VÔLEI MASCULINO', 'Equipes Masculinas - Quadra 1', '🏐'),
('FUTSAL FEMININO', 'Futsal Feminino - Ginásio', '⚽'),
('FUTSAL MASCULINO', 'Futsal Masculino - Ginásio', '⚽'),
('XADREZ', 'Torneio Individual', '♟️'),
('DAMAS', 'Torneio Individual', '🎯'),
('PING PONG', 'Torneio Individual', '🏓');

-- Inserir Times
INSERT INTO `times` (`nome`, `turma`, `modalidade_id`, `vitórias`, `derrotas`, `pontos`) VALUES
('3DS', '3º DS', 1, 5, 2, 15),
('3DM', '3º DM', 4, 4, 3, 12),
('3ADM', '3º ADM', 2, 6, 1, 18),
('3DI', '3º DI', 3, 3, 4, 9),
('2DS', '2º DS', 5, 5, 2, 15),
('2DM', '2º DM', 6, 4, 3, 12);

-- Inserir Jogadores (Exemplo)
INSERT INTO `jogadores` (`nome`, `numero`, `posicao`, `time_id`, `pontos`, `jogos`) VALUES
('JULIA AMARAL', 1, 'Levantadora', 1, 48, 6),
('MARIA SILVA', 2, 'Oposta', 1, 42, 6),
('PEDRO SANTOS', 3, 'Ponteiro', 2, 35, 5),
('JOÃO OLIVEIRA', 4, 'Central', 3, 50, 6),
('LUCAS COSTA', 5, 'Libero', 1, 30, 6),
('FERNANDA ALVES', 6, 'Ponteira', 1, 38, 6);

-- Inserir Partidas (Com datas futuras - Março 2026)
INSERT INTO `partidas` (`time1_id`, `time2_id`, `modalidade_id`, `data_hora`, `local`, `placar_time1`, `placar_time2`, `status`) VALUES
(1, 3, 1, '2026-03-15 08:00:00', 'Quadra 1', NULL, NULL, 'agendado'),
(2, 4, 4, '2026-03-15 09:00:00', 'Ginásio', NULL, NULL, 'agendado'),
(5, 6, 5, '2026-03-15 12:00:00', 'Sala de Aula', NULL, NULL, 'agendado'),
(1, 2, 1, '2026-03-16 08:00:00', 'Quadra 1', NULL, NULL, 'agendado'),
(3, 4, 2, '2026-03-16 09:00:00', 'Quadra 1', NULL, NULL, 'agendado'),
(1, 4, 3, '2026-03-17 10:00:00', 'Ginásio', NULL, NULL, 'agendado'),
(2, 3, 4, '2026-03-17 11:00:00', 'Ginásio', NULL, NULL, 'agendado'),
(5, 1, 5, '2026-03-18 14:00:00', 'Sala de Aula', NULL, NULL, 'agendado');

-- Inserir Campeões
INSERT INTO `campeoes` (`posicao`, `time_id`, `pontos`) VALUES
(1, 3, 21),
(2, 1, 18),
(3, 2, 15),
(4, 4, 12),
(5, 5, 9),
(6, 6, 6);

-- Inserir Usuário Admin (senha: admin123)
INSERT INTO `usuarios` (`usuario`, `email`, `nome`, `senha`, `papel`) VALUES
('admin', 'admin@etec.com', 'Administrador', '$2y$10$YOixf2XQfD5R1H8K9L2Z.eZ5Z5Z5Z5Z5Z5Z5Z5Z5Z5Z5Z5Z5Z5Z5Z', 'admin');

-- Criar índices para melhor performance
CREATE INDEX idx_time_modalidade ON times(modalidade_id);
CREATE INDEX idx_jogador_time ON jogadores(time_id);
CREATE INDEX idx_partida_data ON partidas(data_hora);
CREATE INDEX idx_partida_status ON partidas(status);
CREATE INDEX idx_usuario_papel ON usuarios(papel);
