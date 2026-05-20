ALTER DATABASE unct CHARACTER SET utf8 COLLATE utf8_general_ci;

update proc_licitatorio
set pl_cd_cpl =  2
where pl_cd_pregoeiro = 473

update proc_licitatorio
set pl_cd_cpl =  1
where pl_cd_pregoeiro = 474

update proc_licitatorio
set pl_cd_cpl =  3
where pl_cd_pregoeiro = 451

select * from proc_licitatorio
where pl_cd_cpl is null
group by pl_cd_pregoeiro

drop table if exists proc_licitatorio;
CREATE TABLE proc_licitatorio (
    pl_ex INT NOT NULL, 
    pl_cd INT NOT NULL,     
    		
	pl_orgao_responsavel INT NOT NULL, -- orgao responsavel pelo PL (SAD ou SEFAZ)
	pl_mod_cd varchar(4) NOT NULL, -- Modalidade/identificacao do certame
	pl_mod_num INT NOT NULL, -- NUMERO DA modalidade/identificacao do certame
    pl_tp char(2) NOT NULL, -- menor preço...
	pl_cd_pregoeiro INT NULL,
    pl_cd_cpl INT NOT NULL,
    
    pl_idfundamentolegalPNCP INT,
    pl_idmodalidadePNCP INT,
    pl_idcriteriojulgamentoPNCP INT,
	
    pl_dt_abertura DATE NULL,
    pl_dh_encerramento TIMESTAMP NULL,
    pl_dt_publicacao DATE NULL,
    pl_objeto TEXT,
    pl_observacao TEXT,
    pl_si INT NOT NULL,
    pl_in_caracteristicas VARCHAR(80),
    pl_docs_licitantes VARCHAR(100),
    pl_valor DECIMAL (14,4),
    
	solic_ex INT NOT NULL,
	solic_cd INT NOT NULL,
        
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    cd_usuario_ultalt INT,    
    in_desativado CHAR(1) NOT NULL DEFAULT 'N',
    
    CONSTRAINT pk PRIMARY KEY (pl_ex, pl_cd, pl_mod_cd, pl_cd_cpl),

   	CONSTRAINT fk_pl_pregoeiro FOREIGN KEY (pl_cd_pregoeiro) REFERENCES pessoa (pe_cd) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT
    
    /*,    
    CONSTRAINT fk_soliccompra FOREIGN KEY (solic_ex, solic_cd)
	REFERENCES solic_compra (solic_ex, solic_cd)
		ON DELETE RESTRICT
		ON UPDATE RESTRICT*/
);
ALTER TABLE proc_licitatorio ADD COLUMN pl_idmodalidadePNCP INT NULL AFTER pl_idfundamentolegalPNCP;
ALTER TABLE proc_licitatorio ADD COLUMN pl_idcriteriojulgamentoPNCP INT NULL AFTER pl_idmodalidadePNCP;
ALTER TABLE proc_licitatorio_hist ADD COLUMN pl_idmodalidadePNCP INT NULL AFTER pl_idfundamentolegalPNCP;
ALTER TABLE proc_licitatorio_hist ADD COLUMN pl_idcriteriojulgamentoPNCP INT NULL AFTER pl_idmodalidadePNCP;


ALTER TABLE proc_licitatorio CHANGE pl_dt_encerramento pl_dh_encerramento TIMESTAMP;
ALTER TABLE proc_licitatorio_hist CHANGE pl_dt_encerramento pl_dh_encerramento TIMESTAMP;

ALTER TABLE proc_licitatorio ADD COLUMN pl_dt_encerramento DATE NULL AFTER pl_dt_abertura;
ALTER TABLE proc_licitatorio_hist ADD COLUMN pl_dt_encerramento DATE NULL AFTER pl_dt_abertura;

ALTER TABLE proc_licitatorio ADD COLUMN pl_idfundamentolegalPNCP INT NULL AFTER pl_cd_cpl;
ALTER TABLE proc_licitatorio_hist ADD COLUMN pl_idfundamentolegalPNCP INT NULL AFTER pl_cd_cpl;

ALTER TABLE proc_licitatorio DROP PRIMARY KEY;
ALTER TABLE proc_licitatorio ADD CONSTRAINT pk PRIMARY KEY (pl_ex, pl_cd, pl_mod_cd, pl_cd_cpl);
ALTER TABLE proc_licitatorio DROP FOREIGN KEY fk_soliccompra;
ALTER TABLE proc_licitatorio ADD COLUMN pl_in_caracteristicas VARCHAR(80) NULL AFTER pl_si;
ALTER TABLE proc_licitatorio ADD COLUMN pl_docs_licitantes VARCHAR(100) NULL AFTER pl_in_caracteristicas;
ALTER TABLE proc_licitatorio ADD COLUMN pl_cd_cpl INT NULL AFTER pl_cd_pregoeiro;

ALTER TABLE proc_licitatorio DROP pl_comissao_cd;
ALTER TABLE proc_licitatorio MODIFY pl_cd_cpl INT NOT NULL;
ALTER TABLE proc_licitatorio MODIFY pl_mod_cd varchar(4) NOT NULL;
ALTER TABLE proc_licitatorio ADD COLUMN solic_ex INT NULL AFTER pl_valor;
ALTER TABLE proc_licitatorio ADD COLUMN solic_cd INT NULL AFTER solic_ex;
ALTER TABLE proc_licitatorio ADD CONSTRAINT fk_soliccompra FOREIGN KEY (solic_ex, solic_cd)
	REFERENCES solic_compra (solic_ex, solic_cd)
		ON DELETE RESTRICT
		ON UPDATE RESTRICT


-- ALTER TABLE proc_licitatorio ADD PRIMARY KEY pk (pl_ex, pl_cd, pl_mod_cd);
-- describe demanda_pl

drop table if exists proc_licitatorio_hist;
CREATE TABLE proc_licitatorio_hist (
    hist INT NOT NULL AUTO_INCREMENT,

    pl_ex INT NOT NULL, 
    pl_cd INT NOT NULL,     
    		
	pl_orgao_responsavel INT NOT NULL, -- orgao responsavel pelo PL (SAD ou SEFAZ)
	pl_mod_cd varchar(4) NOT NULL, -- Modalidade/identificacao do certame
	pl_mod_num INT NOT NULL, -- NUMERO DA modalidade/identificacao do certame
    pl_tp char(2) NOT NULL, -- menor preço...
	pl_cd_pregoeiro INT NULL, 
	pl_cd_cpl INT NULL,    
    
	pl_idfundamentolegalPNCP INT,
    pl_idmodalidadePNCP INT,
    pl_idcriteriojulgamentoPNCP INT,
	
    pl_dt_abertura DATE NULL,
    pl_dh_encerramento TIMESTAMP NULL,
    pl_dt_publicacao DATE NULL,
    pl_objeto TEXT,
    pl_observacao TEXT,
    pl_si INT NOT NULL,
    pl_in_caracteristicas VARCHAR(80),
    pl_docs_licitantes VARCHAR(100),
    pl_valor DECIMAL (14,4),
    
	solic_ex INT,
	solic_cd INT,
    
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    cd_usuario_ultalt INT,    
	in_desativado CHAR(1) NOT NULL,
    
  	dh_operacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_operacao INT,

    CONSTRAINT pk PRIMARY KEY (hist),
    CONSTRAINT desativacao_pa CHECK (in_desativado NOT IN ('S'))
); 
ALTER TABLE proc_licitatorio_hist ADD COLUMN pl_in_caracteristicas VARCHAR(80) NULL AFTER pl_si;
ALTER TABLE proc_licitatorio_hist ADD COLUMN pl_docs_licitantes VARCHAR(100) NULL AFTER pl_in_caracteristicas;
ALTER TABLE proc_licitatorio_hist ADD COLUMN pl_cd_cpl INT NOT NULL AFTER pl_cd_pregoeiro;
ALTER TABLE proc_licitatorio_hist ADD COLUMN pl_valor DECIMAL (14,4) AFTER pl_si;
ALTER TABLE proc_licitatorio_hist DROP pl_comissao_cd;
ALTER TABLE proc_licitatorio_hist MODIFY pl_mod_cd varchar(4) NOT NULL;
ALTER TABLE proc_licitatorio_hist ADD COLUMN solic_ex INT NOT NULL AFTER pl_valor;
ALTER TABLE proc_licitatorio_hist ADD COLUMN solic_cd INT NOT NULL AFTER solic_ex;


show create table pa_hist;

