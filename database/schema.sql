CREATE DATABASE IF NOT EXISTS db_barista CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_barista;

CREATE TABLE IF NOT EXISTS tbl_banner (
  id_banner INT AUTO_INCREMENT PRIMARY KEY,
  titulo_banner VARCHAR(50) NOT NULL,
  imagem_banner VARCHAR(255) NOT NULL,
  status_banner VARCHAR(10) NOT NULL DEFAULT 'ATIVO',
  data_criacao_banner DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  data_atualizacao_banner DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tbl_categoria (
  id_categoria INT AUTO_INCREMENT PRIMARY KEY,
  nome_categoria VARCHAR(30) NOT NULL,
  status_categoria VARCHAR(10) NOT NULL DEFAULT 'ATIVO',
  data_criacao_categoria DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  data_atualizacao_categoria DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tbl_cliente (
  id_cliente INT AUTO_INCREMENT PRIMARY KEY,
  nome_cliente VARCHAR(50) NOT NULL,
  email_cliente VARCHAR(80) NOT NULL UNIQUE,
  senha_cliente VARCHAR(255) NOT NULL,
  foto_cliente VARCHAR(255) NOT NULL DEFAULT 'cliente/sem-foto.png',
  status_cliente VARCHAR(10) NOT NULL DEFAULT 'ATIVO',
  data_criacao_cliente DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  data_atualizacao_cliente DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tbl_contato (
  id_contato INT AUTO_INCREMENT PRIMARY KEY,
  nome_contato VARCHAR(150) NOT NULL,
  email_contato VARCHAR(180) NOT NULL,
  telefone_contato VARCHAR(30) NOT NULL DEFAULT '',
  assunto_contato VARCHAR(120) NOT NULL DEFAULT '',
  mensagem_contato TEXT NOT NULL,
  status_contato VARCHAR(10) NOT NULL DEFAULT 'NOVO',
  data_criacao_contato DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  data_atualizacao_contato DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tbl_depoimento (
  id_depoimento INT AUTO_INCREMENT PRIMARY KEY,
  id_cliente INT NOT NULL,
  titulo_depoimento VARCHAR(50) NOT NULL,
  descricao_depoimento TEXT NOT NULL,
  nota_depoimento TINYINT UNSIGNED NOT NULL,
  status_depoimento VARCHAR(10) NOT NULL DEFAULT 'PENDENTE',
  data_criacao_depoimento DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  data_atualizacao_depoimento DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_depoimento_cliente FOREIGN KEY (id_cliente) REFERENCES tbl_cliente(id_cliente)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tbl_galeria (
  id_galeria INT AUTO_INCREMENT PRIMARY KEY,
  nome_galeria VARCHAR(50) NOT NULL,
  imagem_galeria VARCHAR(255) NOT NULL,
  status_galeria VARCHAR(10) NOT NULL DEFAULT 'ATIVO',
  data_criacao_galeria DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  data_atualizacao_galeria DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tbl_horarios (
  id_horarios INT AUTO_INCREMENT PRIMARY KEY,
  dia_semana_horarios VARCHAR(15) NOT NULL,
  hora_abertura_horarios TIME NOT NULL,
  hora_fechamento_horarios TIME NOT NULL,
  observacao_horarios VARCHAR(100) NOT NULL DEFAULT '',
  status_horarios VARCHAR(10) NOT NULL DEFAULT 'ATIVO',
  data_criacao_horarios DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  data_atualizacao_horarios DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tbl_linha_tempo (
  id_linha_tempo INT AUTO_INCREMENT PRIMARY KEY,
  titulo_linha_tempo VARCHAR(30) NOT NULL,
  ano_linha_tempo DATE NOT NULL,
  descricao_linha_tempo VARCHAR(255) NOT NULL,
  status_linha_tempo VARCHAR(10) NOT NULL DEFAULT 'ATIVO',
  data_criacao_linha_tempo DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  data_atualizacao_linha_tempo DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tbl_news (
  id_news INT AUTO_INCREMENT PRIMARY KEY,
  email_news VARCHAR(80) NOT NULL UNIQUE,
  aceite_news TINYINT(1) NOT NULL DEFAULT 1,
  data_criacao_news DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  data_atualizacao_news DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tbl_produto (
  id_produto INT AUTO_INCREMENT PRIMARY KEY,
  nome_produto VARCHAR(30) NOT NULL,
  id_categoria INT NOT NULL,
  descricao_curta_produto VARCHAR(100) NOT NULL,
  descricao_longa_produto TEXT NULL,
  valor_produto DECIMAL(10,2) NOT NULL,
  imagem_produto VARCHAR(255) NOT NULL,
  destaque_produto TINYINT(1) NOT NULL DEFAULT 0,
  status_produto VARCHAR(10) NOT NULL DEFAULT 'ATIVO',
  data_criacao_produto DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  data_atualizacao_produto DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_produto_categoria FOREIGN KEY (id_categoria) REFERENCES tbl_categoria(id_categoria)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tbl_usuarios (
  id_usuarios INT AUTO_INCREMENT PRIMARY KEY,
  nome_usuarios VARCHAR(50) NOT NULL,
  email_usuarios VARCHAR(80) NOT NULL UNIQUE,
  senha_usuarios VARCHAR(255) NOT NULL,
  foto_usuarios VARCHAR(255) NOT NULL DEFAULT 'usuarios/sem-foto.png',
  nivel_usuarios VARCHAR(15) NOT NULL DEFAULT 'ADMIN',
  status_usuarios VARCHAR(10) NOT NULL DEFAULT 'ATIVO',
  data_criacao_usuarios DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  data_atualizacao_usuarios DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tbl_venda (
  id_venda INT AUTO_INCREMENT PRIMARY KEY,
  data_hora_venda DATETIME NOT NULL,
  valor_total_venda DECIMAL(10,2) NOT NULL,
  forma_pagamento_venda VARCHAR(20) NOT NULL,
  id_cliente INT NOT NULL,
  observacao_venda VARCHAR(100) NOT NULL DEFAULT '',
  status_venda VARCHAR(20) NOT NULL DEFAULT 'EM ANDAMENTO',
  data_criacao_venda DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  data_atualizacao_venda DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_venda_cliente FOREIGN KEY (id_cliente) REFERENCES tbl_cliente(id_cliente)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tbl_itens_venda (
  id_itens_venda INT AUTO_INCREMENT PRIMARY KEY,
  id_venda INT NOT NULL,
  id_produto INT NOT NULL,
  qtde_itens_venda DECIMAL(10,2) NOT NULL,
  valor_unit_itens_venda DECIMAL(10,2) NOT NULL,
  subtotal_itens_venda DECIMAL(10,2) NOT NULL,
  status_itens_venda VARCHAR(10) NOT NULL DEFAULT 'CONFIRMADO',
  data_criacao_itens_venda DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  data_atualizacao_itens_venda DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_item_venda FOREIGN KEY (id_venda) REFERENCES tbl_venda(id_venda),
  CONSTRAINT fk_item_produto FOREIGN KEY (id_produto) REFERENCES tbl_produto(id_produto)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tbl_usuarios_venda (
  id_usuarios_venda INT AUTO_INCREMENT PRIMARY KEY,
  id_venda INT NOT NULL,
  id_usuarios INT NOT NULL,
  data_criacao_usuarios_venda DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  data_atualizacao_usuarios_venda DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_uv_venda FOREIGN KEY (id_venda) REFERENCES tbl_venda(id_venda),
  CONSTRAINT fk_uv_usuario FOREIGN KEY (id_usuarios) REFERENCES tbl_usuarios(id_usuarios)
) ENGINE=InnoDB;
