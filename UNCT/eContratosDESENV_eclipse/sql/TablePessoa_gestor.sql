ALTER DATABASE unct CHARACTER SET utf8 COLLATE utf8_general_ci;

drop table gestor;
CREATE TABLE gestor (
    gt_cd INT NOT NULL AUTO_INCREMENT, 
    gt_numdoc VARCHAR(30),
    gt_cdpai INT NOT NULL, 
    gt_sigla VARCHAR(20),
    gt_descricao VARCHAR(300),
    gt_in_caracteristicas VARCHAR(150),
    gt_telefone VARCHAR(80),
    gt_email VARCHAR(100),
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    cd_usuario_ultalt INT,    
    CONSTRAINT pk PRIMARY KEY (gt_cd)
);
ALTER TABLE gestor ADD COLUMN gt_numdoc VARCHAR(30) NULL AFTER gt_cd;
ALTER TABLE gestor ADD COLUMN gt_in_caracteristicas VARCHAR(150) NULL AFTER gt_descricao;
ALTER TABLE gestor ADD COLUMN gt_telefone VARCHAR(80) NULL AFTER gt_in_caracteristicas;
ALTER TABLE gestor ADD COLUMN gt_cdpai INT NOT NULL AFTER gt_cd;
ALTER TABLE gestor ADD COLUMN gt_sigla VARCHAR(20) NULL AFTER gt_cdpai;
ALTER TABLE gestor ADD COLUMN gt_email VARCHAR(100) NULL AFTER gt_telefone;

INSERT INTO gestor 
	SELECT (SELECT MAX(gt_sq)+1 FROM gestor), (SELECT MAX(gt_sq)+1 FROM gestor), ct_gestor, now(), null,null,null
    FROM contrato
    GROUP BY ct_gestor ;
    
call AtualizarCodigoGestorPenultimaOcorrencia();  
DELIMITER $$
DROP PROCEDURE IF EXISTS AtualizarCodigoGestorPenultimaOcorrencia $$
CREATE PROCEDURE AtualizarCodigoGestorPenultimaOcorrencia()
BEGIN
    -- Declaração de variáveis
    DECLARE v_id INT;
    DECLARE v_descricao VARCHAR(500);
    DECLARE v_novo_codigo VARCHAR(255);
    DECLARE done INT DEFAULT FALSE;
    -- Cursor para iterar sobre a tabela GESTOR
    DECLARE cur CURSOR FOR SELECT gt_cd, gt_descricao FROM GESTOR where gt_sigla is null and gt_cd > 0;
    -- Handler para sair do loop quando não houver mais linhas
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    -- Abre o cursor
    OPEN cur;
    -- Inicia o loop principal
    read_loop: LOOP
        FETCH cur INTO v_id, v_descricao;
        -- Sai do loop se o cursor terminou
        IF done THEN
            LEAVE read_loop;
        END IF;
        -- Inicializa o novo_codigo como NULL para cada iteração
        SET v_novo_codigo = NULL;
        -- Lógica para determinar o novo código
        IF v_descricao IS NOT NULL AND v_descricao != '' THEN
            -- Conta o número de hífens na descrição
            SET @hyphen_count = LENGTH(v_descricao) - LENGTH(REPLACE(v_descricao, '-', ''));
            IF @hyphen_count >= 1 THEN
                -- Se há pelo menos um hífen, tentamos extrair a penúltima ocorrência.
                -- SUBSTRING_INDEX(v_descricao, '-', -2) pega as duas últimas partes (ex: "C-D" de "A-B-C-D")
                -- SUBSTRING_INDEX(..., 1) pega a primeira parte disso (ex: "C" de "C-D")
                -- Isso efetivamente pega a penúltima parte, ou a primeira se houver apenas uma parte antes do hífen.
                SET v_novo_codigo = SUBSTRING_INDEX(SUBSTRING_INDEX(v_descricao, '-', -2), '-', 1);
                -- Se o resultado for uma string vazia (ex: "A--C", o do meio seria vazio),
                -- ou se a string original for algo como "-B-C", onde a primeira parte é vazia,
                -- podemos querer tratar como NULL.
                IF v_novo_codigo = '' THEN
                    SET v_novo_codigo = NULL;
                END IF;
            ELSE
                -- Se não há nenhum hífen, pegamos as 4 primeiras letras
                SET v_novo_codigo = LEFT(v_descricao, 4);
            END IF;
        ELSE
            -- Se a descrição for NULL ou vazia, o código permanece NULL (já inicializado assim)
            SET v_novo_codigo = NULL;
        END IF;

        -- Atualiza o registro na tabela GESTOR
        UPDATE GESTOR
        SET gt_sigla = v_novo_codigo
        WHERE gt_cd = v_id;
    END LOOP;
    -- Fecha o cursor
    CLOSE cur;
END $$
DELIMITER ;


-- ALTER TABLE pessoa DROP FOREIGN KEY fk_pessoa_usuario;
drop table pessoa_vinculo;
drop table pessoa_gestor;
drop table pessoa;
CREATE TABLE pessoa (
	pe_cd INT NOT NULL AUTO_INCREMENT,
	ID BIGINT(20) UNSIGNED,
    pe_nome VARCHAR(150),
    pe_doc VARCHAR(30),
    pe_tel VARCHAR(100),
    pe_email VARCHAR(100),
    pe_email_SEI VARCHAR(70),
	pe_endereco VARCHAR(300),
    pe_obs VARCHAR(300),
    pe_in_caracteristicas VARCHAR(150),
    pe_in_pat CHAR(1),
    
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    cd_usuario_ultalt INT,
    in_desativado CHAR(1) NOT NULL DEFAULT 'N',
        
    CONSTRAINT fk_pessoa_usuario FOREIGN KEY (ID) REFERENCES wp_users (ID)
		ON DELETE RESTRICT
		ON UPDATE RESTRICT,
    CONSTRAINT pk PRIMARY KEY (pe_cd),
    UNIQUE KEY chave_logica_pessoa (pe_doc)    
);
ALTER TABLE pessoa ADD CONSTRAINT fk_pessoa_usuario FOREIGN KEY (ID) REFERENCES wp_users (ID)
	ON DELETE RESTRICT
	ON UPDATE RESTRICT;
    
-- corrigir a linha abaixo quando PUDER
ALTER TABLE pessoa ADD UNIQUE KEY chave_logica_pessoa (pe_doc,in_desativado); 
ALTER TABLE pessoa CHANGE chave_logica_pessoa (pe_doc);
    
ALTER TABLE pessoa ADD COLUMN pe_in_pat CHAR(1) NULL AFTER pe_obs;
ALTER TABLE pessoa ADD COLUMN in_desativado CHAR(1) NOT NULL DEFAULT 'N' AFTER cd_usuario_ultalt;
ALTER TABLE pessoa ADD COLUMN pe_email_SEI VARCHAR(70) NULL AFTER pe_email;
ALTER TABLE pessoa ADD COLUMN pe_in_caracteristicas VARCHAR(150) AFTER pe_obs;

-- ALTER TABLE pessoa CHANGE COLUMN pe_tel pe_tel VARCHAR(100) NULL DEFAULT NULL ;
    
-- ALTER TABLE pessoa DROP FOREIGN KEY fk_pessoa_usuario;

drop table pessoa_hist;
CREATE TABLE pessoa_hist (
	hist INT NOT NULL AUTO_INCREMENT,
	pe_cd INT NOT NULL,
	ID BIGINT(20) UNSIGNED,
    pe_nome VARCHAR(150),
    pe_doc VARCHAR(30),
    pe_tel VARCHAR(100),
    pe_email VARCHAR(100),
    pe_email_SEI VARCHAR(70),
	pe_endereco VARCHAR(300),
    pe_obs VARCHAR(300),
    pe_in_caracteristicas VARCHAR(150),
    pe_in_pat CHAR(1),
    
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    cd_usuario_ultalt INT,
    in_desativado CHAR(1) NOT NULL,
    
	dh_operacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_operacao INT,    
        
    CONSTRAINT pk PRIMARY KEY (hist)
);

ALTER TABLE pessoa_hist ADD COLUMN pe_in_pat CHAR(1) NULL AFTER pe_obs;
ALTER TABLE pessoa_hist ADD COLUMN in_desativado CHAR(1) NOT NULL AFTER cd_usuario_ultalt; 
ALTER TABLE pessoa_hist ADD COLUMN pe_email_SEI VARCHAR(70) NULL AFTER pe_email;
ALTER TABLE pessoa_hist ADD COLUMN pe_in_caracteristicas VARCHAR(150) AFTER pe_obs;
   
    
 show create table pessoa; 
 
 select max(pe_cd) from pessoa
    
/** INCLUSAO DAS CONTRATADAS */
DELIMITER $$
DROP PROCEDURE IF EXISTS importarContratada $$
-- CREATE PROCEDURE importarContratada(IN cdPessoa INT)
CREATE PROCEDURE importarContratada()
BEGIN

  DECLARE done INTEGER DEFAULT 0;
  DECLARE nome VARCHAR(150);
  DECLARE doc VARCHAR(30);
  -- cdPessoa deve conter o cdPessoa da ultima pessoa incluida
  DECLARE cdPessoa INT DEFAULT (select max(pe_cd) from pessoa);  

  DECLARE cTabela CURSOR FOR 
	  select ct_contratada, ct_doc_contratada from contrato
		where ct_doc_contratada is not null		
        and pe_cd_contratada is null -- pega apenas as contratadas dos contratos que ainda nao tem relacao
        group by replace(replace(replace(ct_doc_contratada, ".", ""), "/", ""), "-","");
        -- retira os pontos, barras e tracos para evitar duplicacoes
	
  DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;  
  -- SELECT MAX(pe_cd)+1 INTO cdPessoa FROM pessoa; 
  
  -- DELETE FROM pessoa_vinculo WHERE vi_cd = 2;
  
  OPEN cTabela;  
  REPEAT
  -- read_loop: LOOP
    #aqui você pega os valores do "select", para mais campos vocÇe pode fazer assim:
    #cTabela INTO c1, c2, c3, ..., cn
    FETCH cTabela INTO nome,doc;
		IF NOT done THEN
		
        set cdPessoa = cdPessoa +1;
		INSERT INTO pessoa  (pe_cd, pe_nome, pe_doc)  values (cdPessoa, nome, doc); 
        INSERT INTO pessoa_vinculo (vi_cd, pe_cd)  values (2, cdPessoa); 
        

		END IF;
  UNTIL done END REPEAT;
  CLOSE cTabela;
  
END $$
DELIMITER ;
call importarContratada();
/** INCLUSAO DAS CONTRATADAS */

UPDATE pessoa SET 
pe_nome = replace(replace(replace(pe_nome,'“','"'),'”','"'),'–','-')
WHERE pe_cd = 305;
	
drop table pessoa_vinculo;
CREATE TABLE pessoa_vinculo (
	vi_cd INT NOT NULL,
    pe_cd INT NOT NULL,
    vi_inatribuicaoPAAP CHAR(1),
    vi_inatribuicaoPregoeiro CHAR(1),
    vi_cdpessoarepresentante INT NULL,
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_ultalt INT,
        
    CONSTRAINT pk PRIMARY KEY (vi_cd, pe_cd)
);
ALTER TABLE pessoa_vinculo ADD COLUMN vi_cdpessoarepresentante INT NULL AFTER vi_inatribuicaoPregoeiro;
ALTER TABLE pessoa_vinculo ADD COLUMN vi_inatribuicaoPAAP CHAR(1) NULL AFTER pe_cd;
ALTER TABLE pessoa_vinculo ADD COLUMN vi_inatribuicaoPregoeiro CHAR(1) NULL AFTER vi_inatribuicaoPAAP;

ALTER TABLE pessoa_vinculo ADD CONSTRAINT fk_pessoa_vinculo FOREIGN KEY ( pe_cd ) REFERENCES pessoa (pe_cd) 
ON DELETE RESTRICT
ON UPDATE RESTRICT;
    
-- ALTER TABLE pessoa_vinculo DROP FOREIGN KEY fk_pessoa_vinculo; 
    
drop table pessoa_gestor;
CREATE TABLE pessoa_gestor (
	pe_cd INT,
	gt_cd INT,
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_ultalt INT,
        
    CONSTRAINT pk PRIMARY KEY (pe_cd, gt_cd),
	CONSTRAINT fk_pessoa_gestor FOREIGN KEY ( gt_cd ) REFERENCES gestor (gt_cd) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT,

	CONSTRAINT fk_pessoa_gestor2 FOREIGN KEY ( pe_cd ) REFERENCES pessoa (pe_cd) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT
);
ALTER TABLE pessoa_gestor ADD CONSTRAINT fk_pessoa_gestor FOREIGN KEY ( gt_cd ) REFERENCES gestor (gt_cd) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT;

ALTER TABLE pessoa_gestor ADD CONSTRAINT fk_pessoa_gestor2 FOREIGN KEY ( pe_cd ) REFERENCES pessoa (pe_cd) 
ON DELETE RESTRICT
ON UPDATE RESTRICT;
    
-- ALTER TABLE pessoa_gestor DROP FOREIGN KEY fk_pessoa_gestor2; 

