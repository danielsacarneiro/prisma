ALTER DATABASE unct CHARACTER SET utf8 COLLATE utf8_general_ci;

drop table documento;
CREATE TABLE documento (
	sq INT NOT NULL,
    doc_cd_setor INT NOT NULL, 
    doc_ex INT NOT NULL,
    doc_tp CHAR(2) NOT NULL,
    doc_link TEXT NULL,
    doc_linkSEI VARCHAR(300) NULL,    
    doc_cd_docSEI VARCHAR(14) NULL,
        
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_ultalt INT,    
    CONSTRAINT pk PRIMARY KEY (doc_ex, doc_cd_setor, doc_tp, sq),
	UNIQUE KEY numdoc_seidocumento (doc_cd_docSEI)
);

drop table documento_pl;
CREATE TABLE documento_pl (
	sq INT NOT NULL,
    doc_cd_setor INT NOT NULL, 
    doc_ex INT NOT NULL,
    doc_tp CHAR(2) NOT NULL,

	pl_ex INT NOT NULL,
    pl_cd INT NOT NULL,
    pl_mod_cd varchar(4) NOT NULL,
    pl_cd_cpl INT NOT NULL,
    
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_ultalt INT,    
    
    CONSTRAINT PRIMARY KEY (doc_ex, doc_cd_setor, doc_tp, sq, pl_ex, pl_cd, pl_mod_cd, pl_cd_cpl)    
);


ALTER TABLE documento ADD COLUMN doc_linkSEI VARCHAR(300) NULL AFTER doc_link;
ALTER TABLE documento ADD COLUMN doc_cd_docSEI INT NULL AFTER doc_link;
alter table documento modify doc_cd_docSEI VARCHAR(14) NULL;
ALTER TABLE documento ADD UNIQUE KEY numdoc_seidocumento (doc_cd_docSEI); 
ALTER TABLE documento drop index numdoc_seidocumento;
-- criando uma coluna vitual para implementar o constraint unico do numero de documento, salvo para ARP
-- 1. Criar a coluna virtual (ela não ocupa espaço em disco, é calculada na hora)
-- 1. Limpando tentativas anteriores
ALTER TABLE documento DROP INDEX IF EXISTS numdoc_seidocumento;
ALTER TABLE documento DROP COLUMN IF EXISTS doc_controle_unicidade;
-- 2. Criando a Coluna VIRTUAL convertendo para Número
-- Ocupa ZERO espaço em disco para os dados da coluna
ALTER TABLE documento 
ADD COLUMN doc_controle_unicidade BIGINT UNSIGNED
AS (IF(UPPER(TRIM(doc_tp)) = 'AR', NULL, CAST(TRIM(doc_cd_docSEI) AS UNSIGNED))) VIRTUAL;

-- 3. Criando o Índice Único (O único que ocupará espaço, mas é necessário)
ALTER TABLE documento 
ADD UNIQUE KEY numdoc_seidocumento (doc_controle_unicidade);