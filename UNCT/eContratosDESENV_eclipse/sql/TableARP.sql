drop table if exists arp;
CREATE TABLE arp (	
    arp_exercicio INT NOT NULL,
    arp_cd INT NOT NULL,
    arp_cd_orgaogestor INT NOT NULL,
    
    pl_ex INT NOT NULL, 
    pl_cd INT NOT NULL,	
	pl_mod_cd varchar(4) NOT NULL, -- Modalidade/identificacao do certame
    pl_cd_cpl INT NOT NULL,
    
	dem_ex INT NOT NULL,
    dem_cd INT NOT NULL,

	arp_arp VARCHAR(200) NULL,
    
    arp_dt_assinatura DATE NULL,
    arp_dt_publicacao DATE NULL,
    arp_dtinicio_vigencia DATE NULL,
    arp_dtfim_vigencia DATE NULL,
    arp_dt_proposta DATE NULL,
        
	arp_docpessoacontratada VARCHAR(150) NULL,
    arp_in_caracteristicas VARCHAR(100) NULL,
	
    arp_valor DECIMAL (14,2),
    arp_obs MEDIUMTEXT NULL,
    arp_idPNCP VARCHAR(40),
    
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    cd_usuario_ultalt INT,
    in_desativado CHAR(1) NOT NULL DEFAULT 'N',
    
    CONSTRAINT pk PRIMARY KEY (arp_exercicio, arp_cd, arp_cd_orgaogestor),
	CONSTRAINT fk_demanda_arp FOREIGN KEY (dem_ex, dem_cd) REFERENCES demanda (dem_ex, dem_cd) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT,
	CONSTRAINT fk_orgao FOREIGN KEY (arp_cd_orgaogestor) REFERENCES gestor (gt_cd) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT

);

ALTER TABLE arp ADD COLUMN arp_idPNCP VARCHAR(40) NULL AFTER arp_obs;
ALTER TABLE arp_hist ADD COLUMN arp_idPNCP VARCHAR(40) NULL AFTER arp_obs;


ALTER TABLE arp modify arp_idPNCP VARCHAR(40) NULL;
ALTER TABLE arp_hist modify arp_idPNCP VARCHAR(40) NULL;

alter table arp modify arp_docpessoacontratada VARCHAR(150);

ALTER TABLE arp drop PRIMARY KEY;
ALTER TABLE arp drop PRIMARY KEY;
ALTER TABLE arp ADD CONSTRAINT pk PRIMARY KEY (arp_exercicio, arp_cd, arp_cd_orgaogestor)

ALTER TABLE arp ADD COLUMN arp_arp VARCHAR(200) NULL AFTER dem_cd;

ALTER TABLE arp ADD COLUMN arp_cd_orgaogestor INT NOT NULL AFTER arp_cd;

alter table arp modify arp_docpessoacontratada VARCHAR(150);

ALTER TABLE arp ADD CONSTRAINT fk_orgao FOREIGN KEY (arp_cd_orgaogestor) REFERENCES gestor (gt_cd) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT


drop table if exists arp_hist;
CREATE TABLE arp_hist (	
	hist INT NOT NULL AUTO_INCREMENT,
    
    arp_exercicio INT NOT NULL,
    arp_cd INT NOT NULL,
    arp_cd_orgaogestor INT NOT NULL,
    
    pl_ex INT NOT NULL, 
    pl_cd INT NOT NULL,	
	pl_mod_cd varchar(4) NOT NULL, -- Modalidade/identificacao do certame
    pl_cd_cpl INT NOT NULL,
    
	dem_ex INT NOT NULL,
    dem_cd INT NOT NULL,
    
    arp_arp VARCHAR(200) NULL,

    arp_dt_assinatura DATE NULL,
    arp_dt_publicacao DATE NULL,
    arp_dtinicio_vigencia DATE NULL,
    arp_dtfim_vigencia DATE NULL,
    arp_dt_proposta DATE NULL,    

    arp_cd_orgaogestor INT NOT NULL DEFAULT 12, -- setor sefaz
	arp_docpessoacontratada VARCHAR(150) NULL,
    arp_in_caracteristicas VARCHAR(100) NULL,
	
    arp_valor DECIMAL (14,2),
    arp_obs MEDIUMTEXT NULL,
    arp_idPNCP VARCHAR(40),
    
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    cd_usuario_ultalt INT,
    
    in_desativado CHAR(1),
	dh_operacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_operacao INT,
    
    CONSTRAINT pk PRIMARY KEY (hist),
    CONSTRAINT desativacao_arp CHECK (in_desativado NOT IN ('S'))
);

ALTER TABLE arp_hist ADD COLUMN arp_cd_orgaogestor INT NOT NULL AFTER arp_cd;
ALTER TABLE arp_hist DROP COLUMN arp_cd_orgaogestor;
ALTER TABLE arp_hist ADD COLUMN dem_ex INT NULL AFTER pl_cd_cpl;
ALTER TABLE arp_hist ADD COLUMN dem_cd INT NULL AFTER dem_ex;
ALTER TABLE arp_hist ADD COLUMN arp_cd_orgao INT NULL AFTER arp_cd;
ALTER TABLE arp_hist ADD COLUMN arp_arp VARCHAR(200) NULL AFTER dem_cd;
alter table arp_hist modify arp_docpessoacontratada VARCHAR(150);


drop table if exists arp_docpessoa;
CREATE TABLE arp_docpessoa (	
    arp_exercicio INT NOT NULL,
    arp_cd INT NOT NULL,
    arp_cd_orgaogestor INT NOT NULL,
        
	arp_docpessoacontratada VARCHAR(25) NOT NULL,
   
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT NOT NULL,
    
    CONSTRAINT pk PRIMARY KEY (arp_exercicio, arp_cd, arp_cd_orgaogestor, arp_docpessoacontratada),    
    
	CONSTRAINT fk_arp FOREIGN KEY (arp_exercicio, arp_cd, arp_cd_orgaogestor) REFERENCES arp (arp_exercicio, arp_cd, arp_cd_orgaogestor) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT
);


drop table IF EXISTS arp_item;
CREATE TABLE arp_item (
	arpitem_sqlote INT NOT NULL,-- para permitir que um item seja incluido mais de uma vez, posto que pode ter vl unitario diferente
    arpitem_cditem INT Unsigned NOT NULL,
    
	arp_exercicio INT NOT NULL,
    arp_cd INT NOT NULL,
    arp_cd_orgaogestor INT NOT NULL,
	        
    arpitem_qtd DECIMAL (10,2) NOT NULL,
    arpitem_vlunitario DECIMAL (14,4) NOT NULL,
    arpitem_fator DECIMAL (10,2) NOT NULL,
    arpitem_vlItem DECIMAL (14,4) NOT NULL,
    
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_ultalt INT,       
    
    CONSTRAINT pk PRIMARY KEY (arpitem_sqlote, arpitem_cditem, arp_exercicio, arp_cd, arp_cd_orgaogestor),
    
   	CONSTRAINT fk_arp_item FOREIGN KEY (arp_exercicio, arp_cd, arp_cd_orgaogestor)
		REFERENCES arp (arp_exercicio, arp_cd, arp_cd_orgaogestor)
			ON DELETE RESTRICT
			ON UPDATE RESTRICT
);

drop table IF EXISTS arp_item_consumo;
CREATE TABLE arp_item_consumo (	    
    arpcons_sq INT NOT NULL, -- sq do consumo

    arpitem_sqlote INT NOT NULL,-- para permitir que um item seja incluido mais de uma vez, posto que pode ter vl unitario diferente
    arpitem_cditem INT Unsigned NOT NULL,

    arp_exercicio INT NOT NULL,
    arp_cd INT NOT NULL,
    arp_cd_orgaogestor INT NOT NULL,	    
        
    arpcons_dtreferencia DATE NULL,
    arpcons_numdoc INT Unsigned NULL,
    arpcons_qtd DECIMAL (10,2) NOT NULL,
    arpcons_vlConsumo DECIMAL (14,4) NOT NULL,
    
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_ultalt INT,       
    
    CONSTRAINT pk PRIMARY KEY (arpcons_sq, arpitem_sqlote, arpitem_cditem, arp_exercicio, arp_cd, arp_cd_orgaogestor),
    
   	CONSTRAINT fk_arp_item_consumo FOREIGN KEY (arpitem_sqlote, arpitem_cditem, arp_exercicio, arp_cd, arp_cd_orgaogestor)
		REFERENCES arp_item (arpitem_sqlote, arpitem_cditem, arp_exercicio, arp_cd, arp_cd_orgaogestor)
			ON DELETE RESTRICT
			ON UPDATE RESTRICT
);


/** ALTERACAO DA cpl NA DEMANDA PL*/
DELIMITER $$
DROP PROCEDURE IF EXISTS manterARPCPL $$
CREATE PROCEDURE manterARPCPL()
BEGIN
  DECLARE done INTEGER DEFAULT 0;
  DECLARE cdcpl INT;
  DECLARE cdmod varchar(4);  
  DECLARE expl INT;
  DECLARE cdpl INT;

  DECLARE cTabela CURSOR FOR 
	SELECT DISTINCT PROC_LICITATORIO.pl_cd_cpl,PROC_LICITATORIO.pl_mod_cd, PROC_LICITATORIO.pl_ex, PROC_LICITATORIO.pl_cd FROM ARP
		INNER JOIN PROC_LICITATORIO
		ON ARP.pl_mod_cd = PROC_LICITATORIO.pl_mod_cd
		AND ARP.pl_ex = PROC_LICITATORIO.pl_ex
		AND ARP.pl_cd = PROC_LICITATORIO.pl_cd
        AND PROC_LICITATORIO.in_desativado = 'N'
	;
  DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;  
  
  OPEN cTabela;  
  REPEAT
  -- read_loop: LOOP
    #aqui você pega os valores do "select", para mais campos vocÇe pode fazer assim:
    #cTabela INTO c1, c2, c3, ..., cn
    FETCH cTabela INTO cdcpl, cdmod, expl, cdpl;
		IF NOT done THEN
        
        update ARP
		set pl_cd_cpl = cdcpl
        where pl_mod_cd = cdmod AND pl_ex = expl AND pl_cd = cdpl;
        	
		END IF;
  UNTIL done END REPEAT;
  CLOSE cTabela;
  
END $$
DELIMITER ;
call manterARPCPL();
/** ALTERACAO DA cpl NA DEMANDA PL*/