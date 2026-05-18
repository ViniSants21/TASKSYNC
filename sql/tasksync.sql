-- Script de criação do banco de dados TaskSync
CREATE DATABASE IF NOT EXISTS tasksync_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tasksync_db;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  setor VARCHAR(100) NOT NULL,
  data_criacao DATE NOT NULL DEFAULT CURRENT_DATE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS tarefas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  descricao TEXT NOT NULL,
  setor VARCHAR(100) NOT NULL,
  prioridade ENUM('baixa','média','alta') NOT NULL,
  data_cadastro DATE NOT NULL DEFAULT CURRENT_DATE,
  status ENUM('a fazer','fazendo','concluído') NOT NULL DEFAULT 'a fazer',
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO usuarios (nome, email, setor) VALUES
('Admin TaskSync', 'admin@tasksync.com', 'Administração');
