CREATE TABLE status_cadastro(
	id INTEGER AUTO_INCREMENT NOT NULL,
	descricao VARCHAR(10) NOT NULL,
	PRIMARY KEY(id)
);

INSERT INTO status_cadastro(id, descricao)
	VALUES(1, 'Ativo'),(2, 'Inativo'),(3, 'Excluido');
	
CREATE TABLE niveis(
	id INTEGER AUTO_INCREMENT NOT NULL,
	descricao VARCHAR(20) NOT NULL,
	data_criacao DATETIME NOT NULL,
	data_atualizacao DATETIME,
	PRIMARY KEY(id)
);

INSERT INTO niveis(id, descricao, data_criacao)
	VALUES(1, 'Administrador', NOW());

CREATE TABLE usuarios(
	id INTEGER AUTO_INCREMENT NOT NULL,
	nome VARCHAR(100),
	username VARCHAR(20),
	senha VARCHAR(60),
	email VARCHAR(50),
	celular VARCHAR(20),
	nivel_id INTEGER NOT NULL,
	usuario_criacao_id INTEGER,
	status_cadastro_id INTEGER NOT NULL,
	data_criacao DATETIME NOT NULL,
	data_atualizacao DATETIME,
	PRIMARY KEY(id)
);

ALTER TABLE usuarios ADD CONSTRAINT FK_USUARIO_NIVEL FOREIGN KEY(nivel_id) REFERENCES niveis(id);
ALTER TABLE usuarios ADD CONSTRAINT FK_USUARIO_STATUS_CADASTRO FOREIGN KEY(status_cadastro_id) REFERENCES status_cadastro(id);
ALTER TABLE usuarios ADD CONSTRAINT FK_USUARIO_CRIACAO FOREIGN KEY(usuario_criacao_id) REFERENCES usuarios(id);

/*senha: 12345*/
INSERT INTO usuarios(id, nome, username, senha, email, celular, nivel_id, status_cadastro_id, data_criacao)
	VALUES(1, 'Renato Rodrigues', 'admin', '$2y$10$hNlQlMHqkcHwveCgYl4rweNdcsrOv9UHe64jeQfjEyYnLJt6CLZA2', 'rrodrigues.dev01@gmail.com', '(98) 9898595-5549', 1, 1, NOW());

UPDATE usuarios SET usuario_criacao_id = 1 WHERE id = 1;

CREATE VIEW vw_usuarios AS SELECT u.id, u.nome, u.username, u.email, u.celular, u.nivel_id, n.descricao nivel, u.usuario_criacao_id, uu.nome usuario_criacao, 
u.status_cadastro_id, sc.descricao status_cadastro, u.data_criacao, DATE_FORMAT(u.data_criacao, '%d/%m/%Y %H:%i:%s') data_criacao_br, u.data_atualizacao, DATE_FORMAT(u.data_atualizacao, '%d/%m/%Y %H:%i:%s') data_atualizacao_br 
FROM usuarios u
INNER JOIN niveis n ON u.nivel_id = n.id
LEFT JOIN usuarios uu ON u.usuario_criacao_id = uu.id
INNER JOIN status_cadastro sc ON u.status_cadastro_id = sc.id;

CREATE TABLE mercado_pago_credenciais(
	id INTEGER AUTO_INCREMENT NOT NULL,
	public_key VARCHAR(100),
	access_token VARCHAR(100),
	ambiente VARCHAR(5),
    usuario_id INTEGER,
	data_criacao DATETIME,
	data_atualizacao DATETIME,
	PRIMARY KEY(id)
);

ALTER TABLE mercado_pago_credenciais ADD CONSTRAINT FK_MERCADO_PAGO_CREDENCIAL_USUARIO FOREIGN KEY(usuario_id) REFERENCES usuarios(id);


CREATE TABLE provedores_pagamento(
	id INTEGER AUTO_INCREMENT NOT NULL,
	nome VARCHAR(50),
	status_cadastro_id INTEGER,
	data_criacao DATETIME NOT NULL,
	data_atualizacao DATETIME,
	PRIMARY KEY(id)
);

ALTER TABLE provedores_pagamento ADD CONSTRAINT FK_PROVEDOR_PAGAMENTO_STATUS_CADASTRO FOREIGN KEY(status_cadastro_id) REFERENCES status_cadastro(id);

INSERT INTO provedores_pagamento(id, nome, data_criacao)
	VALUES(1, 'Mercado Pago', NOW());

CREATE TABLE logs_webhook_pagamento(
	id INTEGER AUTO_INCREMENT NOT NULL,
	provedor_pagamento_id INTEGER,
	conteudo LONGTEXT,
	codigo_identificacao VARCHAR(50),
	data_criacao DATETIME,
	data_atualizacao DATETIME,
	PRIMARY KEY(id)
);

ALTER TABLE logs_webhook_pagamento ADD CONSTRAINT FK_LOG_WEBHOOK_PAGAMENTO_PROVEDOR_PAGAMENTO FOREIGN KEY(provedor_pagamento_id) REFERENCES provedores_pagamento(id);

CREATE TABLE status_pagamento(
	id INTEGER AUTO_INCREMENT NOT NULL,
	descricao VARCHAR(50) NOT NULL,
	PRIMARY KEY(id)
);

INSERT INTO status_pagamento(id, descricao)
	VALUES(1, 'Aguardando pagamento'),(2, 'Pago'),(3, 'Em processamento'),
	(4, 'Devolvido'),(5, 'Cancelado'),(6, 'Rejeitado'),(7, 'Cobrado de volta');

CREATE TABLE produtos(
    id INTEGER AUTO_INCREMENT NOT NULL,
    nome VARCHAR(100),
    valor DOUBLE,
    usuario_id INTEGER,
    status_cadastro_id INTEGER,
    data_criacao DATETIME,
    data_atualizacao DATETIME,
    PRIMARY KEY(id)
);

ALTER TABLE produtos ADD CONSTRAINT FK_PRODUTO_USUARIO FOREIGN KEY(usuario_id) REFERENCES usuarios(id);
ALTER TABLE produtos ADD CONSTRAINT FK_PRODUTO_STATUS_CADASTRO FOREIGN KEY(status_cadastro_id) REFERENCES status_cadastro(id);

CREATE VIEW vw_produtos AS SELECT p.id, p.nome, p.valor, p.usuario_id, u.nome usuario_criacao, p.status_cadastro_id, sc.descricao status_cadastro,
p.data_criacao, DATE_FORMAT(p.data_criacao, '%d/%m/%Y %H:%i:%s') data_criacao_br, p.data_atualizacao, DATE_FORMAT(p.data_atualizacao, '%d/%m/%Y %H:%i:%s') data_atualizacao_br
FROM produtos p
INNER JOIN usuarios u ON p.usuario_id = u.id
INNER JOIN status_cadastro sc ON p.status_cadastro_id = sc.id;

CREATE TABLE produto_pagamentos(
    id INTEGER AUTO_INCREMENT NOT NULL,
    produto_id INTEGER,
    produto_nome VARCHAR(100),
    comprador VARCHAR(150),
	email VARCHAR(50),
	phone VARCHAR(20),
    valor DOUBLE,
	provedor_pagamento_id INTEGER,
    status_pagamento_id INTEGER,
	arquivo_transacao VARCHAR(50),
	payment_id VARCHAR(30),
	preference_id VARCHAR(100),
    usuario_id INTEGER,
	status_cadastro_id INTEGER,
	codigo_insercao VARCHAR(20),
	data_criacao DATETIME NOT NULL,
	data_atualizacao DATETIME,
	PRIMARY KEY(id)
);

ALTER TABLE produto_pagamentos ADD CONSTRAINT FK_PRODUTO_PAGAMENTO_PROVEDOR_PAGAMENTO FOREIGN KEY(provedor_pagamento_id) REFERENCES provedores_pagamento(id);
ALTER TABLE produto_pagamentos ADD CONSTRAINT FK_PRODUTO_PAGAMENTO_STATUS_PAGAMENTO FOREIGN KEY(status_pagamento_id) REFERENCES status_pagamento(id);
ALTER TABLE produto_pagamentos ADD CONSTRAINT FK_PRODUTO_PAGAMENTO_USUARIO FOREIGN KEY(usuario_id) REFERENCES usuarios(id);
ALTER TABLE produto_pagamentos ADD CONSTRAINT FK_PRODUTO_PAGAMENTO_STATUS_CADASTRO FOREIGN KEY(status_cadastro_id) REFERENCES status_cadastro(id);

CREATE VIEW vw_produto_pagamentos AS SELECT pp.id, pp.produto_id, pp.produto_nome, pp.comprador, pp.email, pp.phone, pp.valor, pp.provedor_pagamento_id, ppg.nome provedor_pagamento, pp.status_pagamento_id, sp.descricao status_pagamento,
pp.arquivo_transacao, pp.payment_id, pp.preference_id, pp.usuario_id, u.nome usuario_criacao, pp.codigo_insercao, pp.status_cadastro_id, sc.descricao status_cadastro, pp.data_criacao, DATE_FORMAT(pp.data_criacao, '%d/%m/%Y %H:%i:%s') data_criacao_br, pp.data_atualizacao, DATE_FORMAT(pp.data_atualizacao, '%d/%m/%Y %H:%i:%s') data_atualizacao_br
FROM produto_pagamentos pp
INNER JOIN provedores_pagamento ppg ON pp.provedor_pagamento_id = ppg.id
INNER JOIN status_pagamento sp ON pp.status_pagamento_id = sp.id
INNER JOIN usuarios u ON pp.usuario_id = u.id
INNER JOIN status_cadastro sc ON pp.status_cadastro_id = sc.id;

CREATE TABLE tipos_entidade(
	id INTEGER AUTO_INCREMENT NOT NULL,
	nome VARCHAR(50) NOT NULL,
	PRIMARY KEY(id)
);

INSERT INTO tipos_entidade(id, nome)
	VALUES(1, 'Produto');

CREATE TABLE transacoes(
	id INTEGER AUTO_INCREMENT NOT NULL,
	tipo_entidade_id INTEGER,
	entidade_pagamento_id INTEGER,
	provedor_pagamento_id INTEGER,
	codigo_identificacao VARCHAR(50),
	status_transacao VARCHAR(50),
	status_cadastro_id INTEGER,
	data_criacao DATETIME NOT NULL,
	data_atualizacao DATETIME,
	PRIMARY KEY(id)
);

ALTER TABLE transacoes ADD CONSTRAINT FK_TRANSACAO_TIPO_ENTIDADE FOREIGN KEY(tipo_entidade_id) REFERENCES tipos_entidade(id);
ALTER TABLE transacoes ADD CONSTRAINT FK_TRANSACAO_PROVEDOR_PAGAMENTO FOREIGN KEY(provedor_pagamento_id) REFERENCES provedores_pagamento(id);
ALTER TABLE transacoes ADD CONSTRAINT FK_TRANSACAO_STATUS_CADASTRO FOREIGN KEY(status_cadastro_id) REFERENCES status_cadastro(id);
