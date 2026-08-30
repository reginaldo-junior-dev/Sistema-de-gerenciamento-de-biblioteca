CREATE DATABASE IF NOT EXISTS `biblioteca_senai` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `biblioteca_senai`;

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `data_nasc` date DEFAULT NULL,
  `cpf` varchar(14) COLLATE utf8mb4_unicode_ci NOT NULL,
  `celular` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cep` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rua` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `complemento` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bairro` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cidade` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `senha` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_usuario` enum('usuario','bibliotecario') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'usuario',
  `data_cadastro` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cpf` (`cpf`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_email` (`email`),
  KEY `idx_cpf` (`cpf`),
  KEY `idx_tipo` (`tipo_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `usuarios` VALUES (1,'Bibliotecario',NULL,'00000000000',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'biblioteca@senai.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','bibliotecario','2026-08-08 17:40:36'),(3,'Reginaldo Junior','2002-11-16','115.842.107-96','(21) 97463-8493','25525-581','Rua Maria Gama','163','Casa','Vila Tiradentes','São João de Meriti','RJ','graziws12@gmail.com','$2y$12$WXHK.dOXaZ6Ld0ieL91A8O7Gw1XrxzLcX/oqjv.l.wXfsTFcYpR0W','usuario','2026-08-08 18:22:29');

DROP TABLE IF EXISTS `livros`;
CREATE TABLE `livros` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `autor` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isbn` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `editora` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ano` int DEFAULT NULL,
  `genero` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paginas` int DEFAULT NULL,
  `idioma` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Portugues',
  `descricao` text COLLATE utf8mb4_unicode_ci,
  `cdd` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cutter` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `edicao` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `localizacao` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `capa` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantidade_copias` int NOT NULL DEFAULT '1',
  `data_cadastro` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `isbn` (`isbn`),
  KEY `idx_titulo` (`titulo`),
  KEY `idx_autor` (`autor`),
  KEY `idx_genero` (`genero`),
  KEY `idx_isbn` (`isbn`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `livros` VALUES (1,'Fantastic Mr. Fox','Roald Dahl','975-85-333-0227-4','Random House',1999,'Tecnologia, Ciência',289,'Português','','004.678','D131f','1° Edição','Estante c - Prateleira 3 - Posição 17','uploads/capa_6a776f168db14.png',10,'2026-08-08 17:57:50');

DROP TABLE IF EXISTS `copias`;
CREATE TABLE `copias` (
  `id` int NOT NULL AUTO_INCREMENT,
  `livro_id` int NOT NULL,
  `codigo_copia` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('disponivel','emprestado','reservado','manutencao') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'disponivel',
  `data_cadastro` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo_copia` (`codigo_copia`),
  KEY `idx_livro` (`livro_id`),
  KEY `idx_status` (`status`),
  KEY `idx_codigo` (`codigo_copia`),
  CONSTRAINT `copias_ibfk_1` FOREIGN KEY (`livro_id`) REFERENCES `livros` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `copias` VALUES (4,1,'1-1','emprestado','2026-08-08 18:33:59'),(5,1,'1-2','disponivel','2026-08-08 18:33:59'),(6,1,'1-3','disponivel','2026-08-08 18:33:59'),(7,1,'1-4','disponivel','2026-08-08 18:33:59'),(8,1,'1-5','disponivel','2026-08-08 18:33:59'),(9,1,'1-6','disponivel','2026-08-08 18:33:59'),(10,1,'1-7','disponivel','2026-08-08 18:33:59'),(11,1,'1-8','disponivel','2026-08-08 18:33:59'),(12,1,'1-9','disponivel','2026-08-08 18:33:59'),(13,1,'1-10','disponivel','2026-08-08 18:33:59');

DROP TABLE IF EXISTS `emprestimos`;
CREATE TABLE `emprestimos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `usuario_id` int NOT NULL,
  `copia_id` int NOT NULL,
  `data_emprestimo` date NOT NULL,
  `data_prevista_devolucao` date NOT NULL,
  `data_devolucao` date DEFAULT NULL,
  `status` enum('ativo','atrasado','finalizado','cancelado') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ativo',
  `data_cadastro` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_usuario` (`usuario_id`),
  KEY `idx_copia` (`copia_id`),
  KEY `idx_status` (`status`),
  KEY `idx_data_prevista` (`data_prevista_devolucao`),
  CONSTRAINT `emprestimos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  CONSTRAINT `emprestimos_ibfk_2` FOREIGN KEY (`copia_id`) REFERENCES `copias` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `emprestimos` VALUES (4,3,4,'2026-08-08','2026-08-22',NULL,'ativo','2026-08-08 18:35:24');

DROP TABLE IF EXISTS `pre_reservas`;
CREATE TABLE `pre_reservas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `usuario_id` int NOT NULL,
  `livro_id` int NOT NULL,
  `data_solicitacao` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `data_expiracao` datetime DEFAULT NULL,
  `codigo` varchar(8) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pendente','confirmada','expirada','cancelada','convertida') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendente',
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo` (`codigo`),
  KEY `idx_codigo` (`codigo`),
  KEY `idx_usuario` (`usuario_id`),
  KEY `idx_livro` (`livro_id`),
  CONSTRAINT `pre_reservas_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pre_reservas_ibfk_2` FOREIGN KEY (`livro_id`) REFERENCES `livros` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `reservas`;
CREATE TABLE `reservas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `usuario_id` int NOT NULL,
  `livro_id` int NOT NULL,
  `data_reserva` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `data_expiracao` datetime DEFAULT NULL,
  `posicao_fila` int NOT NULL DEFAULT '1',
  `status` enum('pendente','confirmada','atendida','expirada','cancelada','disponivel') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendente',
  `tipo` enum('reserva','pre_reserva') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'reserva',
  PRIMARY KEY (`id`),
  KEY `idx_usuario` (`usuario_id`),
  KEY `idx_livro` (`livro_id`),
  KEY `idx_status` (`status`),
  CONSTRAINT `reservas_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reservas_ibfk_2` FOREIGN KEY (`livro_id`) REFERENCES `livros` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `tokens`;
CREATE TABLE `tokens` (
  `id` int NOT NULL AUTO_INCREMENT,
  `usuarios_id` int NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expira` datetime NOT NULL,
  `usado` tinyint(1) NOT NULL DEFAULT '0',
  `data_criacao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`),
  KEY `idx_token` (`token`),
  KEY `idx_usuario` (`usuarios_id`),
  KEY `idx_usado` (`usado`),
  CONSTRAINT `tokens_ibfk_1` FOREIGN KEY (`usuarios_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
