drop table if exists solic_compra;    
CREATE TABLE solic_compra (
    solic_ex INT NOT NULL, 
	solic_cd INT NOT NULL,
    
    solic_ug INT NOT NULL,
    		
    solic_tp VARCHAR(150) NOT NULL,	
    solic_objeto TEXT,
	solic_observacao TEXT,
    
    solic_cd_efisco_aquisicao VARCHAR(21) NULL,
    solic_cd_peintegrado VARCHAR(21) NULL,
    solic_cdcotacao_peintegrado VARCHAR(21) NULL,
    
	solic_ex_soliccotacao INT NULL, 
	solic_cd_soliccotacao INT NULL,
        
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    cd_usuario_ultalt INT,    
    in_desativado CHAR(1) NOT NULL DEFAULT 'N',
    
    CONSTRAINT pk PRIMARY KEY (solic_ex, solic_cd),
	
    CONSTRAINT fk_soliccompra_cotacao FOREIGN KEY (solic_ex_soliccotacao, solic_cd_soliccotacao)
		REFERENCES solic_compra (solic_ex, solic_cd)
			ON DELETE RESTRICT
			ON UPDATE RESTRICT
);
alter table solic_compra modify solic_tp VARCHAR(150) NOT NULL;
ALTER TABLE solic_compra ADD COLUMN solic_cdcotacao_peintegrado VARCHAR(21) NULL AFTER solic_cd_peintegrado;

drop table if exists solic_compra_hist;
CREATE TABLE solic_compra_hist (
    hist INT NOT NULL AUTO_INCREMENT,

    solic_ex INT NOT NULL, 
	solic_cd INT NOT NULL,
    solic_ug INT NOT NULL,
    		
    solic_tp VARCHAR(150) NOT NULL,	
    solic_objeto TEXT,
	solic_observacao TEXT,
    
    solic_cd_efisco_aquisicao VARCHAR(21) NULL,
    solic_cd_peintegrado VARCHAR(21) NULL,
    solic_cdcotacao_peintegrado VARCHAR(21) NULL,
    
	solic_ex_soliccotacao INT NULL, 
	solic_cd_soliccotacao INT NULL,
        
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    cd_usuario_ultalt INT,    
    in_desativado CHAR(1) NOT NULL DEFAULT 'N',
    
  	dh_operacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_operacao INT,

    CONSTRAINT pk PRIMARY KEY (hist),
    CONSTRAINT desativacao_solic_compra CHECK (in_desativado NOT IN ('S'))
); 
alter table solic_compra_hist modify solic_tp VARCHAR(150) NOT NULL;
ALTER TABLE solic_compra_hist ADD COLUMN solic_cdcotacao_peintegrado VARCHAR(21) NULL AFTER solic_cd_peintegrado;
