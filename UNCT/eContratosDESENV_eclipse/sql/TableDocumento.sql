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

ALTER TABLE documento ADD COLUMN doc_linkSEI VARCHAR(300) NULL AFTER doc_link;
ALTER TABLE documento ADD COLUMN doc_cd_docSEI INT NULL AFTER doc_link;
alter table documento modify doc_cd_docSEI VARCHAR(14) NULL;
ALTER TABLE documento ADD UNIQUE KEY numdoc_seidocumento (doc_cd_docSEI); 
