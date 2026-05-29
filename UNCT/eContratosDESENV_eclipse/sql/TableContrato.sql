ALTER DATABASE unct CHARACTER SET utf8 COLLATE utf8_general_ci;

-- ALTER DATABASE unct CHARACTER SET Latin1 COLLATE latin1_general_ci;
-- ALTER DATABASE `sua_base` CHARSET = Latin1 COLLATE = latin1_swedish_ci;

drop table IF EXISTS contrato;
CREATE TABLE contrato (
    sq INT NOT NULL AUTO_INCREMENT,
    ct_exercicio INT NOT NULL,
    ct_numero INT NOT NULL,
    ct_tipo char(1) NOT NULL,
	ct_especie VARCHAR(50),
    ct_sq_especie INT DEFAULT 1 NOT NULL, -- indice do documento em questao (primeiro ou segundo apostilamento, por ex)
    ct_cd_especie CHAR(2) NOT NULL, -- especie do registro (mater, apostilamento, aditivo)
	ct_cd_situacao CHAR(2),
    ct_objeto LONGTEXT,
    ct_gestor_pessoa VARCHAR(300) ,
    pe_cd_resp INT ,
    ct_gestor VARCHAR(200) ,
    gt_cd INT ,
	ct_processo_lic VARCHAR(300),
    ct_cd_processo_lic INT,
    ct_ano_processo_lic INT,
    ct_cdmod_processo_lic VARCHAR(4),
    ct_modalidade_lic VARCHAR(300),    
	ct_data_public VARCHAR(300),
    ct_dt_public DATE,
    ct_dt_assinatura DATE,
    
    ct_dt_vigencia_inicio DATE,
    ct_dt_vigencia_fim DATE,    
    ct_dt_execucao_inicio DATE,
	ct_dt_execucao_fim DATE,
    
    ct_dt_garantia_inicio DATE,
    ct_dt_garantia_fim DATE,

	ct_dt_proposta DATE NULL,
    ct_contratada VARCHAR(300),
    pe_cd_contratada INT,
    ct_doc_contratada VARCHAR(30),
    ct_num_empenho VARCHAR(450),    
    ct_tp_autorizacao VARCHAR(15), 
    ct_cd_autorizacao INT, 
    ct_in_licom CHAR(1),
	ct_in_importacao CHAR(1) DEFAULT 'N',
    ct_in_caracteristicas VARCHAR(150),
    ct_in_pge_padronizado CHAR(1) NOT NULL,
    
    ct_observacao LONGTEXT,    
    ct_valor_global DECIMAL (14,4),
    ct_valor_mensal DECIMAL (14,4),
    ct_doc_link TEXT NULL,
    ct_doc_minuta TEXT NULL,
    
    ct_tpcontagem_prazo CHAR(1) NULL,
	ct_numprazo DECIMAL (10,2) NULL,
    ct_idremessatce INT,
    ct_fundamentacaolegal VARCHAR(250),
    
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    cd_usuario_ultalt INT,    
    in_desativado CHAR(1) NOT NULL DEFAULT 'N',
    
    CONSTRAINT pk PRIMARY KEY (sq, ct_exercicio, ct_numero, ct_tipo),
    UNIQUE KEY chave_logica_contrato (ct_exercicio, ct_numero, ct_tipo, ct_cd_especie, ct_sq_especie),
    CONSTRAINT fk_ct_gestor FOREIGN KEY ( gt_cd ) REFERENCES gestor (gt_cd) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT,
	CONSTRAINT fk_ct_pessoa_resp FOREIGN KEY ( pe_cd_resp ) REFERENCES pessoa (pe_cd) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT,
	CONSTRAINT fk_ct_pessoa_contratada FOREIGN KEY ( pe_cd_contratada ) REFERENCES pessoa (pe_cd) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT
);

ALTER TABLE contrato ADD COLUMN ct_dt_garantia_inicio DATE AFTER ct_dt_execucao_fim;
ALTER TABLE contrato ADD COLUMN ct_dt_garantia_fim DATE AFTER ct_dt_garantia_inicio;
ALTER TABLE contrato_hist ADD COLUMN ct_dt_garantia_inicio DATE AFTER ct_dt_execucao_fim;
ALTER TABLE contrato_hist ADD COLUMN ct_dt_garantia_fim DATE AFTER ct_dt_garantia_inicio;

ALTER TABLE contrato ADD COLUMN in_desativado CHAR(1) NOT NULL DEFAULT 'N' AFTER cd_usuario_ultalt;
ALTER TABLE contrato ADD COLUMN ct_in_caracteristicas VARCHAR(150) AFTER ct_in_importacao;
ALTER TABLE contrato ADD COLUMN ct_in_pge_padronizado CHAR(1) NOT NULL AFTER ct_in_caracteristicas;

ALTER TABLE contrato ADD COLUMN ct_dt_execucao_inicio DATE NULL AFTER ct_dt_vigencia_fim;
ALTER TABLE contrato ADD COLUMN ct_dt_execucao_fim DATE NULL AFTER ct_dt_execucao_inicio;
ALTER TABLE contrato ADD COLUMN ct_idremessatce INT AFTER ct_numprazo;

ALTER TABLE contrato ADD COLUMN ct_fundamentacaolegal VARCHAR(250) AFTER ct_idremessatce ;
ALTER TABLE contrato_hist ADD COLUMN ct_fundamentacaolegal VARCHAR(250) AFTER ct_idremessatce ;

alter table contrato modify ct_cdmod_processo_lic VARCHAR(4) NULL;
alter table contrato modify ct_in_pge_padronizado CHAR(1) NULL;
alter table contrato modify ct_num_empenho VARCHAR(450);

ALTER TABLE contrato ADD COLUMN ct_tpcontagem_prazo CHAR(1) NULL AFTER ct_doc_minuta;
ALTER TABLE contrato ADD COLUMN ct_numprazo DECIMAL (10,2) NULL AFTER ct_tpcontagem_prazo;

-- ALTER TABLE contrato ADD COLUMN ct_doc_minuta TEXT AFTER ct_doc_link;
-- ALTER TABLE contrato ADD COLUMN gp_cd INT NULL AFTER ct_gestor_pessoa;
        
/*ALTER TABLE contrato ADD UNIQUE KEY chave_logica_contrato (ct_exercicio, ct_numero, ct_tipo, ct_cd_especie, ct_sq_especie); 

ALTER TABLE contrato ADD CONSTRAINT fk_ct_gestor FOREIGN KEY ( gt_cd ) REFERENCES gestor (gt_cd) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT;

ALTER TABLE contrato ADD CONSTRAINT fk_ct_pessoa_resp FOREIGN KEY ( pe_cd_resp ) REFERENCES pessoa (pe_cd) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT;

ALTER TABLE contrato ADD CONSTRAINT fk_ct_pessoa_contratada FOREIGN KEY ( pe_cd_contratada ) REFERENCES pessoa (pe_cd) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT;*/
    

-- show create table contrato;

        
-- ALTER TABLE contrato DROP FOREIGN KEY fk_ct_gestor_pessoa;
-- ALTER TABLE contrato DROP FOREIGN KEY fk_ct_gestor;
    
UPDATE contrato SET
ct_contratada = replace(replace(replace(replace(ct_contratada,'“','"'),'”','"'),'–','-'), '?','-'),
ct_objeto = replace(replace(replace(replace(ct_objeto,'“','"'),'”','"'),'–','-'), '?','-'),
ct_gestor = replace(replace(replace(replace(ct_gestor,'“','"'),'”','"'),'–','-'), '?','-'),
ct_processo_lic = replace(replace(replace(replace(ct_processo_lic,'“','"'),'”','"'),'–','-'), '?','-')
;
-- WHERE sq = 1751;-- ct_exercicio = 2016 and ct_numero = 13;


drop table IF EXISTS contrato_hist;
CREATE TABLE contrato_hist (
    hist INT NOT NULL AUTO_INCREMENT,
    
    sq INT NOT NULL,	
    ct_exercicio INT NOT NULL,
    ct_numero INT NOT NULL,
    ct_tipo char(1) NOT NULL,
	ct_especie VARCHAR(50),
    ct_sq_especie INT DEFAULT 1 NOT NULL, -- indice do documento em questao (primeiro ou segundo apostilamento, por ex)
    ct_cd_especie CHAR(2) NOT NULL, -- especie do registro (mater, apostilamento, aditivo)
	ct_cd_situacao CHAR(2),
    ct_objeto LONGTEXT,
    ct_gestor_pessoa VARCHAR(300) ,
    pe_cd_resp INT ,
    ct_gestor VARCHAR(200) ,
    gt_cd INT ,
	ct_processo_lic VARCHAR(300),
    ct_cd_processo_lic INT,
    ct_ano_processo_lic INT,
    ct_cdmod_processo_lic varchar(4),
    ct_modalidade_lic VARCHAR(300),    
	ct_data_public VARCHAR(300),
    ct_dt_public DATE,
    ct_dt_assinatura DATE,

    ct_dt_vigencia_inicio DATE,
    ct_dt_vigencia_fim DATE,    
    ct_dt_execucao_inicio DATE,
	ct_dt_execucao_fim DATE,
    
	ct_dt_garantia_inicio DATE,
    ct_dt_garantia_fim DATE,

	ct_dt_proposta DATE NULL,
    ct_contratada VARCHAR(300),
    pe_cd_contratada INT,
    ct_doc_contratada VARCHAR(30),
    ct_num_empenho VARCHAR(50),    
    ct_tp_autorizacao VARCHAR(15), 
    ct_cd_autorizacao INT, 
    ct_in_licom CHAR(1),
	ct_in_importacao CHAR(1) DEFAULT 'N',
    ct_in_caracteristicas VARCHAR(150),
    ct_in_pge_padronizado CHAR(1) NOT NULL,
    
    ct_observacao LONGTEXT,    
    ct_valor_global DECIMAL (14,4),
    ct_valor_mensal DECIMAL (14,4),
    ct_doc_link TEXT NULL,
    ct_doc_minuta TEXT NULL,
    
    ct_tpcontagem_prazo CHAR(1) NULL,
    ct_numprazo DECIMAL (10,2),
    ct_idremessatce INT,
    ct_fundamentacaolegal VARCHAR(250),
        
	dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    cd_usuario_ultalt INT,
    in_desativado CHAR(1) NOT NULL,
    
	dh_operacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_operacao INT,    
    
    CONSTRAINT pk PRIMARY KEY (hist)
);
ALTER TABLE contrato_hist ADD COLUMN ct_dt_execucao_inicio DATE NULL AFTER ct_dt_vigencia_fim;
ALTER TABLE contrato_hist ADD COLUMN ct_dt_execucao_fim DATE NULL AFTER ct_dt_execucao_inicio;
alter table contrato_hist modify ct_num_empenho VARCHAR(450);
ALTER TABLE contrato_hist ADD COLUMN ct_tpcontagem_prazo CHAR(1) NULL AFTER ct_doc_minuta;
ALTER TABLE contrato_hist ADD COLUMN ct_numprazo DECIMAL (10,2) NULL AFTER ct_tpcontagem_prazo;
ALTER TABLE contrato_hist ADD COLUMN ct_idremessatce INT AFTER ct_numprazo;

drop table contrato_info;
CREATE TABLE contrato_info (	
    ct_exercicio INT NOT NULL,
    ct_numero INT NOT NULL,
    ct_tipo char(1) NOT NULL,
    ctinf_cd_autorizacao INT, 
    ctinf_dt_proposta DATE NULL,
    ctinf_dtlimite_contrato DATE NULL,
    ctinf_dt_basereajuste DATE NULL,
    ctinf_indice_reajuste INT NULL,
    ctinf_obs MEDIUMTEXT NULL,
    
    ctinf_in_garantia CHAR(1) NULL,
    ctinf_tp_garantia INT NULL,
    
    ctinf_in_mao_obra CHAR(1) NULL,
    ctinf_cd_classificacao INT,
    ctinf_cd_classeobjeto INT,
	ctinf_in_credenciamento CHAR(1) NULL,
	ctinf_in_seraprorrogado CHAR(1) NOT NULL DEFAULT 'S', -- PRESUME-SE QUE TERA PRORROGACAO
    
    ctinf_cd_pegestor INT, 
    ctinf_cd_pefiscal INT, 
    ctinf_in_escopo CHAR(1) NULL,
    ctinf_invarios_itens CHAR(1) NULL,
    ctinf_in_prazoprorrogacao INT NULL,
    ctinf_in_sad_estudotec INT NULL,
    
    ctinf_pendencias VARCHAR(25) NULL,
    ctinf_in_caracteristicas VARCHAR(100),
    ctinf_SEIcontratosubstituto VARCHAR(25) NULL,
    ctinf_cd_contratoefisco INT NULL,
    ctinf_ex_contratoefisco INT NULL,
    ctinf_ug_contratoefisco INT NULL,
    
    ctinf_contratopeintegrado VARCHAR(30) NULL,
    ctinf_emails_alter VARCHAR(100) NULL,
    
    ctinf_processo_remessaTCE_cd VARCHAR(30),
    ctinf_processo_PNCP VARCHAR(30),
    ctinf_contrato_PNCP VARCHAR(30),
    ctinf_processo_PNCP_cd INT, 
    ctinf_processo_PNCP_ano INT, 
    ctinf_contrato_PNCP_cd INT, 
    ctinf_contrato_PNCP_ano INT, 

    ctinf_processo_lic VARCHAR(300),
    pl_ex INT, 
    pl_cd INT,     
	pl_mod_cd varchar(4), -- Modalidade/identificacao do certame
    pl_mod_num INT, -- numero Modalidade/identificacao do certame
    pl_cd_cpl INT,   
    pl_cddispensa_artigo INT,
    ctinf_pl_orgao_responsavel varchar(10) NULL, -- orgao responsavel pelo PL (SAD ou SEFAZ)
   	ctinf_pl_cd_orgao INT, -- orgao responsavel pelo PL (SAD ou SEFAZ)
	ctinf_plmodcdtce INT, -- VER POSSIBILIDADE FUTURA DE UNIFICAR COM O pl_mod_cd
    ctinf_plregramentocd INT, 
    
    arp_exercicio INT,
    arp_cd INT,
    arp_cd_orgaogestor INT,
    
    ctinf_cdpessoa_contratada INT NULL,
    ctinf_cd_orgao_interveniente INT, -- orgao contratante
    
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    cd_usuario_ultalt INT,
    in_desativado CHAR(1) NOT NULL DEFAULT 'N',
    
    CONSTRAINT pk PRIMARY KEY (ct_exercicio, ct_numero, ct_tipo),
    UNIQUE KEY pk_PEI (ctinf_contratopeintegrado),
    CONSTRAINT fk_interveniente FOREIGN KEY (ctinf_cd_orgao_interveniente) REFERENCES gestor (gt_cd) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT,
    CONSTRAINT fk_gestor FOREIGN KEY (ctinf_cd_pegestor) REFERENCES pessoa (pe_cd) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT,
    CONSTRAINT fk_fiscal FOREIGN KEY (ctinf_cd_pefiscal) REFERENCES pessoa (pe_cd) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT
);

ALTER TABLE contrato_info ADD CONSTRAINT pk_PEI UNIQUE (ctinf_contratopeintegrado);

ALTER TABLE contrato_info ADD CONSTRAINT fk_interveniente FOREIGN KEY (ctinf_cd_orgao_interveniente) REFERENCES gestor (gt_cd) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT; 

ALTER TABLE contrato_info ADD COLUMN ctinf_cd_classeobjeto INT AFTER ctinf_cd_classificacao ;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_cd_classeobjeto INT AFTER ctinf_cd_classificacao ;

-- PNCP    
ALTER TABLE contrato_info ADD COLUMN ctinf_contrato_PNCP VARCHAR(30) AFTER ctinf_processo_PNCP;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_contrato_PNCP VARCHAR(30) AFTER ctinf_processo_PNCP;

ALTER TABLE contrato_info ADD COLUMN ctinf_processo_remessaTCE_cd VARCHAR(30) AFTER ctinf_emails_alter;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_processo_remessaTCE_cd VARCHAR(30) AFTER ctinf_emails_alter;

ALTER TABLE contrato_info ADD COLUMN pl_mod_num INT AFTER pl_mod_cd;
ALTER TABLE contrato_info_hist ADD COLUMN pl_mod_num INT AFTER pl_mod_cd;
ALTER TABLE contrato_info DROP COLUMN ctinf_plmodnumtce;
ALTER TABLE contrato_info_hist DROP COLUMN ctinf_plmodnumtce;

ALTER TABLE contrato_info ADD COLUMN ctinf_plmodcdtce INT AFTER ctinf_pl_cd_orgao;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_plmodcdtce INT AFTER ctinf_pl_cd_orgao;
ALTER TABLE contrato_info ADD COLUMN ctinf_plregramentocd INT AFTER ctinf_plmodcdtce;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_plregramentocd INT AFTER ctinf_plmodcdtce;


ALTER TABLE contrato_info ADD COLUMN ctinf_processo_PNCP_cd INT AFTER ctinf_processo_PNCP;
ALTER TABLE contrato_info ADD COLUMN ctinf_processo_PNCP_ano INT AFTER ctinf_processo_PNCP_cd;
ALTER TABLE contrato_info ADD COLUMN ctinf_contrato_PNCP_cd INT AFTER ctinf_processo_PNCP_ano;
ALTER TABLE contrato_info ADD COLUMN ctinf_contrato_PNCP_ano INT AFTER ctinf_contrato_PNCP_cd;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_processo_PNCP_cd INT AFTER ctinf_processo_PNCP;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_processo_PNCP_ano INT AFTER ctinf_processo_PNCP_cd;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_contrato_PNCP_cd INT AFTER ctinf_processo_PNCP_ano;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_contrato_PNCP_ano INT AFTER ctinf_contrato_PNCP_cd;

ALTER TABLE contrato_info ADD COLUMN ctinf_processo_PNCP VARCHAR(30) AFTER ctinf_emails_alter;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_processo_PNCP VARCHAR(30) AFTER ctinf_emails_alter;

ALTER TABLE contrato_info ADD COLUMN arp_exercicio INT NULL AFTER ctinf_pl_cd_orgao;
ALTER TABLE contrato_info ADD COLUMN arp_cd INT NULL AFTER arp_exercicio;
ALTER TABLE contrato_info ADD COLUMN arp_cd_orgaogestor INT NULL AFTER arp_cd;


ALTER TABLE contrato_info ADD COLUMN ctinf_in_escopo CHAR(1) NULL AFTER ctinf_cd_pegestor;
ALTER TABLE contrato_info ADD COLUMN ctinf_in_prazoprorrogacao INT NULL AFTER ctinf_in_escopo;
ALTER TABLE contrato_info ADD COLUMN ctinf_in_sad_estudotec INT NULL AFTER ctinf_in_prazoprorrogacao;
ALTER TABLE contrato_info ADD COLUMN ctinf_in_credenciamento CHAR(1) NULL AFTER ctinf_cd_classificacao;
ALTER TABLE contrato_info ADD COLUMN ctinf_in_seraprorrogado CHAR(1) NULL AFTER ctinf_in_credenciamento;
alter table contrato_info modify ctinf_in_seraprorrogado CHAR(1) NOT NULL DEFAULT 'S';
ALTER TABLE contrato_info ADD COLUMN ctinf_SEIcontratosubstituto VARCHAR(25) NULL AFTER ctinf_in_sad_estudotec;
ALTER TABLE contrato_info ADD COLUMN ctinf_pendencias VARCHAR(25) NULL AFTER ctinf_in_sad_estudotec;
ALTER TABLE contrato_info ADD COLUMN ctinf_in_caracteristicas VARCHAR(100) NULL AFTER ctinf_pendencias;
ALTER TABLE contrato_info ADD COLUMN ctinf_invarios_itens CHAR(1) NULL AFTER ctinf_in_escopo;
ALTER TABLE contrato_info ADD COLUMN ctinf_contratoefisco VARCHAR(26) NULL AFTER ctinf_SEIcontratosubstituto;
alter table contrato_info modify ctinf_contratoefisco INT NULL;

alter table contrato_info modify ctinf_contratopeintegrado VARCHAR(30);


ALTER TABLE contrato_info ADD COLUMN ctinf_contratopeintegrado VARCHAR(25) NULL AFTER ctinf_ug_contratoefisco;

ALTER TABLE contrato_info DROP COLUMN ctinf_contratoefisco;
ALTER TABLE contrato_info ADD COLUMN ctinf_cd_contratoefisco INT NULL AFTER ctinf_SEIcontratosubstituto;
ALTER TABLE contrato_info ADD COLUMN ctinf_ex_contratoefisco INT NULL AFTER ctinf_cd_contratoefisco;
ALTER TABLE contrato_info ADD COLUMN ctinf_ug_contratoefisco INT NULL AFTER ctinf_ex_contratoefisco;
ALTER TABLE contrato_info ADD COLUMN ctinf_emails_alter VARCHAR(100) NULL AFTER ctinf_ex_contratoefisco;
ALTER TABLE contrato_info ADD COLUMN ctinf_indice_reajuste INT NULL AFTER ctinf_dt_basereajuste;

/********/
ALTER TABLE contrato_info ADD COLUMN ctinf_processo_lic VARCHAR(300) NULL AFTER ctinf_emails_alter;
ALTER TABLE contrato_info ADD COLUMN pl_ex INT NULL AFTER ctinf_processo_lic;
ALTER TABLE contrato_info ADD COLUMN pl_cd INT NULL AFTER pl_ex;
ALTER TABLE contrato_info ADD COLUMN pl_mod_cd varchar(4) AFTER pl_cd;
ALTER TABLE contrato_info ADD COLUMN pl_cd_cpl INT NULL AFTER pl_mod_cd;
ALTER TABLE contrato_info ADD COLUMN ctinf_pl_orgao_responsavel varchar(10) NULL AFTER pl_cd_cpl;
ALTER TABLE contrato_info ADD COLUMN ctinf_pl_cd_orgao  INT NULL AFTER ctinf_pl_orgao_responsavel;
ALTER TABLE contrato_info ADD COLUMN ctinf_cdpessoa_contratada  INT NULL AFTER ctinf_pl_cd_orgao;
ALTER TABLE contrato_info ADD COLUMN ctinf_cd_orgao_interveniente INT NULL AFTER ctinf_cdpessoa_contratada;

ALTER TABLE contrato_info ADD COLUMN ctinf_dtlimite_contrato DATE NULL AFTER ctinf_dt_proposta;
ALTER TABLE contrato_info ADD COLUMN pl_cddispensa_artigo INT NULL AFTER pl_cd_cpl;


/*ALTER TABLE contrato_info ADD CONSTRAINT fk_contrato_info FOREIGN KEY (ct_exercicio, ct_numero, ct_tipo) REFERENCES contrato (ct_exercicio, ct_numero, ct_tipo)
	ON DELETE RESTRICT
	ON UPDATE RESTRICT;
    
ALTER TABLE contrato_info ADD COLUMN ctinf_in_garantia CHAR(1) NULL AFTER ctinf_obs;
ALTER TABLE contrato_info ADD COLUMN ctinf_tp_garantia INT NULL AFTER ctinf_in_garantia;
ALTER TABLE contrato_info ADD COLUMN ctinf_in_mao_obra CHAR(1) NULL AFTER ctinf_tp_garantia;
ALTER TABLE contrato_info ADD COLUMN ctinf_cd_classificacao INT NULL AFTER ctinf_in_mao_obra;
ALTER TABLE contrato_info ADD COLUMN in_desativado CHAR(1) NOT NULL DEFAULT 'N' AFTER cd_usuario_ultalt;

-- ALTER TABLE contrato_info ADD COLUMN in_desativado CHAR(1) NOT NULL AFTER cd_usuario_ultalt;
 -- ALTER TABLE contrato_info DROP COLUMN ctinf_in_pat;
    
ALTER TABLE contrato_info DROP FOREIGN KEY fk_contrato_info;*/

-- ALTER TABLE contrato_info ADD COLUMN ctinf_dt_basereajuste DATE NULL AFTER ctinf_dt_proposta;

drop table contrato_info_hist;
CREATE TABLE contrato_info_hist (
	hist INT NOT NULL AUTO_INCREMENT,	
    ct_exercicio INT NOT NULL,
    ct_numero INT NOT NULL,
    ct_tipo char(1) NOT NULL,
    ctinf_cd_autorizacao INT, 
    ctinf_dt_proposta DATE NULL,
    ctinf_dtlimite_contrato DATE NULL,
    ctinf_dt_basereajuste DATE NULL,
    ctinf_indice_reajuste INT NULL,
    ctinf_obs MEDIUMTEXT NULL,
    
    ctinf_in_garantia CHAR(1) NULL,
    ctinf_tp_garantia INT NULL,    
    
    ctinf_in_mao_obra CHAR(1) NULL,
    ctinf_cd_classificacao INT,
    ctinf_cd_classeobjeto INT,
    
    ctinf_in_credenciamento CHAR(1) NULL,
    ctinf_in_seraprorrogado CHAR(1) NULL,  
    
    ctinf_cd_pegestor INT, 
    ctinf_cd_pefiscal INT, 
    ctinf_in_escopo CHAR(1) NULL,
    ctinf_invarios_itens CHAR(1) NULL,
    ctinf_in_prazoprorrogacao INT NULL,
    ctinf_in_sad_estudotec INT NULL,
    
    ctinf_pendencias VARCHAR(25) NULL,
    ctinf_in_caracteristicas VARCHAR(100),
    ctinf_SEIcontratosubstituto VARCHAR(25) NULL,
    ctinf_cd_contratoefisco INT NULL,
    ctinf_ex_contratoefisco INT NULL,
    ctinf_ug_contratoefisco INT NULL,
    
    ctinf_contratopeintegrado VARCHAR(30) NULL,    
    ctinf_emails_alter VARCHAR(100) NULL,
    
    ctinf_processo_remessaTCE_cd VARCHAR(30),
    ctinf_processo_PNCP VARCHAR(30),
    ctinf_contrato_PNCP VARCHAR(30),
    ctinf_processo_PNCP_cd INT, 
    ctinf_processo_PNCP_ano INT, 
    ctinf_contrato_PNCP_cd INT, 
    ctinf_contrato_PNCP_ano INT, 

    ctinf_processo_lic VARCHAR(300),
    pl_ex INT, 
    pl_cd INT,     
	pl_mod_cd varchar(4), -- Modalidade/identificacao do certame
    pl_mod_num INT, -- numero Modalidade/identificacao do certame
    pl_cd_cpl INT,
    pl_cddispensa_artigo INT,
    ctinf_pl_orgao_responsavel varchar(10) NULL, -- orgao responsavel pelo PL (SAD ou SEFAZ)
   	ctinf_pl_cd_orgao INT, -- orgao responsavel pelo PL (SAD ou SEFAZ)
	ctinf_plmodcdtce INT, -- VER POSSIBILIDADE FUTURA DE UNIFICAR COM O pl_mod_cd
    ctinf_plregramentocd INT, 
    
    arp_exercicio INT,
    arp_cd INT,
    arp_cd_orgaogestor INT,
    
    ctinf_cdpessoa_contratada INT NULL,
    ctinf_cd_orgao_interveniente INT NULL, -- orgao contratante
    
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    cd_usuario_ultalt INT,
    in_desativado CHAR(1) NOT NULL,
    
	dh_operacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_operacao INT,    
    
	CONSTRAINT pk PRIMARY KEY (hist)
);

ALTER TABLE contrato_info_hist ADD COLUMN arp_exercicio INT NULL AFTER ctinf_pl_cd_orgao;
ALTER TABLE contrato_info_hist ADD COLUMN arp_cd INT NULL AFTER arp_exercicio;
ALTER TABLE contrato_info_hist ADD COLUMN arp_cd_orgaogestor INT NULL AFTER arp_cd;


ALTER TABLE contrato_info_hist ADD COLUMN ctinf_in_escopo CHAR(1) NULL AFTER ctinf_cd_pegestor;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_in_prazoprorrogacao INT NULL AFTER ctinf_in_escopo;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_in_sad_estudotec INT NULL AFTER ctinf_in_prazoprorrogacao;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_in_credenciamento CHAR(1) NULL AFTER ctinf_cd_classificacao;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_in_seraprorrogado CHAR(1) NULL AFTER ctinf_in_credenciamento;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_SEIcontratosubstituto VARCHAR(25) NULL AFTER ctinf_in_sad_estudotec;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_in_caracteristicas VARCHAR(100) NULL AFTER ctinf_pendencias;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_invarios_itens CHAR(1) NULL AFTER ctinf_in_escopo;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_contratoefisco VARCHAR(26) NULL AFTER ctinf_SEIcontratosubstituto;
alter table contrato_info_hist modify ctinf_contratoefisco INT NULL;

alter table contrato_info_hist modify ctinf_contratopeintegrado VARCHAR(30);

ALTER TABLE contrato_info_hist ADD COLUMN ctinf_contratopeintegrado VARCHAR(25) NULL AFTER ctinf_ug_contratoefisco;

ALTER TABLE contrato_info_hist DROP COLUMN ctinf_contratoefisco;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_cd_contratoefisco INT NULL AFTER ctinf_SEIcontratosubstituto;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_ex_contratoefisco INT NULL AFTER ctinf_cd_contratoefisco;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_ug_contratoefisco INT NULL AFTER ctinf_ex_contratoefisco;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_emails_alter VARCHAR(100) NULL AFTER ctinf_ex_contratoefisco;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_indice_reajuste INT NULL AFTER ctinf_dt_basereajuste;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_cd_pefiscal INT NULL AFTER ctinf_cd_pegestor;


ALTER TABLE contrato_info_hist ADD COLUMN ctinf_processo_lic VARCHAR(300) NULL AFTER ctinf_emails_alter;
ALTER TABLE contrato_info_hist ADD COLUMN pl_ex INT NULL AFTER ctinf_processo_lic;
ALTER TABLE contrato_info_hist ADD COLUMN pl_cd INT NULL AFTER pl_ex;
ALTER TABLE contrato_info_hist ADD COLUMN pl_mod_cd varchar(4) AFTER pl_cd;
ALTER TABLE contrato_info_hist ADD COLUMN pl_cd_cpl INT NULL AFTER pl_mod_cd;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_pl_orgao_responsavel varchar(10) NULL AFTER pl_cd_cpl;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_pl_cd_orgao  INT NULL AFTER ctinf_pl_orgao_responsavel;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_cdpessoa_contratada  INT NULL AFTER ctinf_pl_cd_orgao;
ALTER TABLE contrato_info_hist ADD COLUMN ctinf_cd_orgao_interveniente INT NULL AFTER ctinf_cdpessoa_contratada;

ALTER TABLE contrato_info_hist ADD COLUMN ctinf_dtlimite_contrato DATE NULL AFTER ctinf_dt_proposta;
ALTER TABLE contrato_info_hist ADD COLUMN pl_cddispensa_artigo INT NULL AFTER pl_cd_cpl;


drop table contrato_licon;
CREATE TABLE contrato_licon (
-- CAMPOS DA DEMANDA NAO SAO MAIS NECESSARIOS
	dem_ex INT NOT NULL,
    dem_cd INT NOT NULL,    

    ct_exercicio INT NOT NULL,
    ct_numero INT NOT NULL,
    ct_tipo char(1) NOT NULL,
    ct_cd_especie CHAR(2) NOT NULL, -- especie do registro (mater, apostilamento, aditivo)
	ct_sq_especie INT DEFAULT 1 NOT NULL, -- indice do documento em questao (primeiro ou segundo apostilamento, por ex)
    
    ctl_cdsistema char(1) NOT NULL,
    ctl_situacao CHAR(1) DEFAULT 1 NOT NULL,
    ctl_in_caracteristicas VARCHAR(150),

    ctl_obs MEDIUMTEXT NULL,
            
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    cd_usuario_ultalt INT,
    in_desativado CHAR(1) NOT NULL DEFAULT 'N',
    
    CONSTRAINT pk PRIMARY KEY (dem_ex, dem_cd, ct_exercicio, ct_numero, ct_tipo, ct_cd_especie, ct_sq_especie, ctl_cdsistema)
            
    -- CONSTRAINT ck_demanda_licon_userinclusao CHECK(cd_usuario_incl > 0)            
); 
ALTER TABLE contrato_licon DROP PRIMARY KEY;
ALTER TABLE contrato_licon ADD PRIMARY KEY pk (dem_ex, dem_cd, ct_exercicio, ct_numero, ct_tipo, ct_cd_especie, ct_sq_especie, ctl_cdsistema);

ALTER TABLE contrato_licon ADD COLUMN ctl_in_caracteristicas VARCHAR(150) AFTER ctl_obs; 
ALTER TABLE contrato_licon_hist ADD COLUMN ctl_in_caracteristicas VARCHAR(150) AFTER ctl_obs; 

ALTER TABLE contrato_licon DROP COLUMN dh_ultima_alt;
ALTER TABLE contrato_licon DROP COLUMN cd_usuario_ultalt;
ALTER TABLE contrato_licon DROP FOREIGN KEY fk_demanda_licon;

ALTER TABLE contrato_licon ADD COLUMN dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL AFTER ctl_obs;
ALTER TABLE contrato_licon ADD COLUMN dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL AFTER dh_inclusao;
ALTER TABLE contrato_licon ADD COLUMN cd_usuario_incl INT DEFAULT 1 NOT NULL AFTER dh_ultima_alt;
ALTER TABLE contrato_licon ADD COLUMN cd_usuario_ultalt INT DEFAULT 1 NULL AFTER cd_usuario_incl;
ALTER TABLE contrato_licon ADD COLUMN in_desativado CHAR(1) NOT NULL DEFAULT 'N' AFTER cd_usuario_ultalt;
ALTER TABLE contrato_licon CHANGE COLUMN dem_cd dem_cd INT NOT NULL DEFAULT 99;
ALTER TABLE contrato_licon CHANGE COLUMN dem_ex dem_ex INT NOT NULL DEFAULT 99;
ALTER TABLE contrato_licon ADD COLUMN ctl_cdsistema CHAR(1) NOT NULL AFTER ct_sq_especie;


/*ALTER TABLE contrato_licon ADD UNIQUE KEY uk_contrato_licon (ct_exercicio, ct_numero, ct_tipo, ct_cd_especie, ct_sq_especie) 
ALTER TABLE contrato_licon DROP FOREIGN KEY fk_contrato_licon;*/
-- ALTER TABLE contrato_licon DROP INDEX uk_contrato_licon

drop table contrato_licon_hist;
CREATE TABLE contrato_licon_hist (
	hist INT NOT NULL AUTO_INCREMENT,	
    
	dem_ex INT NOT NULL,
    dem_cd INT NOT NULL,    

    ct_exercicio INT NOT NULL,
    ct_numero INT NOT NULL,
    ct_tipo char(1) NOT NULL,
    ct_cd_especie CHAR(2) NOT NULL, -- especie do registro (mater, apostilamento, aditivo)
	ct_sq_especie INT DEFAULT 1 NOT NULL, -- indice do documento em questao (primeiro ou segundo apostilamento, por ex)
    
    ctl_cdsistema char(1) NOT NULL,
    ctl_situacao CHAR(1) DEFAULT 1 NOT NULL,
    ctl_in_caracteristicas VARCHAR(150),

    ctl_obs MEDIUMTEXT NULL,
        
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    cd_usuario_ultalt INT,
    in_desativado CHAR(1) NOT NULL,
    
	dh_operacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_operacao INT,    
    
	CONSTRAINT pk PRIMARY KEY (hist)
);
ALTER TABLE contrato_licon_hist ADD COLUMN ctl_cdsistema CHAR(1) NOT NULL AFTER ct_sq_especie; 

DELIMITER $$
DROP PROCEDURE IF EXISTS recuperarDatasContratoLicon $$
CREATE PROCEDURE recuperarDatasContratoLicon()
BEGIN

  DECLARE done INTEGER DEFAULT 0;
  DECLARE dem_ex INT;
  DECLARE dem_cd INT;
  DECLARE dh TIMESTAMP;

  DECLARE cTabela CURSOR FOR 
	  select contrato_licon.dem_ex,contrato_licon.dem_cd,MAX(demanda_tram.dh_inclusao) from contrato_licon
      inner join demanda_tram
      on demanda_tram.dem_ex = contrato_licon.dem_ex
      and demanda_tram.dem_cd = contrato_licon.dem_cd      
      group by demanda_tram.dem_ex, demanda_tram.dem_cd;
        -- retira os pontos, barras e tracos para evitar duplicacoes
	
  DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;  
  
  OPEN cTabela;  
  REPEAT
  -- read_loop: LOOP
    #aqui você pega os valores do "select", para mais campos vocÇe pode fazer assim:
    #cTabela INTO c1, c2, c3, ..., cn
    FETCH cTabela INTO dem_ex,dem_cd,dh;
		IF NOT done THEN		
		
        UPDATE contrato_licon SET dh_inclusao = dh, dh_ultima_alt = dh
        where contrato_licon.dem_ex = dem_ex and contrato_licon.dem_cd = dem_cd;

		END IF;
  UNTIL done END REPEAT;
  CLOSE cTabela;
  
END $$
DELIMITER ;
call recuperarDatasContratoLicon();


drop table contrato_mod;
CREATE TABLE contrato_mod (
	ctmod_sq INT NOT NULL,
    ct_exercicio INT NOT NULL,
    ct_numero INT NOT NULL,
    ct_tipo char(1) NOT NULL,
    ct_cd_especie CHAR(2) NOT NULL, -- especie do registro (mater, apostilamento, aditivo)
	ct_sq_especie INT DEFAULT 1 NOT NULL, -- indice do documento em questao (primeiro ou segundo apostilamento, por ex)    
    
    ctmod_tipo INT NOT NULL,
    ctmod_dtreferencia DATE NOT NULL,
	ctmod_dtreferenciaFim DATE NOT NULL,
    
    ctmod_vlreferencial DECIMAL (14,4) NOT NULL,
    ctmod_vlreal DECIMAL (14,4) NOT NULL,
	ctmod_vlaocontrato DECIMAL (14,4) NOT NULL,

    ctmod_vlmensalatual DECIMAL (14,4) NOT NULL,
    ctmod_vlglobalatual DECIMAL (14,4) NOT NULL,
    ctmod_vlglobalreal DECIMAL (14,4) NOT NULL,

    ctmod_vlmensalanterior DECIMAL (14,4) NOT NULL,
    ctmod_vlglobalanterior DECIMAL (14,4) NOT NULL,
	
    ctmod_vlmensalmodatual DECIMAL (14,4) NOT NULL,
    ctmod_vlglobalmodatual DECIMAL (14,4) NOT NULL,

	ctmod_nummesesfimperiodo DECIMAL (4,2),
    ctmod_numpercentual DECIMAL (6,4),
    ctmod_obs MEDIUMTEXT NULL,
        
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_ultalt INT NOT NULL,
    
    CONSTRAINT pk PRIMARY KEY (ctmod_sq, ct_exercicio, ct_numero, ct_tipo, ct_cd_especie, ct_sq_especie)
            
    -- CONSTRAINT ck_demanda_licon_userinclusao CHECK(cd_usuario_incl > 0)            
); 

drop table contrato_mod_hist;
CREATE TABLE contrato_mod_hist (
	hist INT NOT NULL AUTO_INCREMENT,	

	ctmod_sq INT NOT NULL,
    ct_exercicio INT NOT NULL,
    ct_numero INT NOT NULL,
    ct_tipo char(1) NOT NULL,
    ct_cd_especie CHAR(2) NOT NULL, -- especie do registro (mater, apostilamento, aditivo)
	ct_sq_especie INT DEFAULT 1 NOT NULL, -- indice do documento em questao (primeiro ou segundo apostilamento, por ex)    
    
    ctmod_tipo INT NOT NULL,
    ctmod_dtreferencia DATE NOT NULL,
	ctmod_dtreferenciaFim DATE NOT NULL,
    
    ctmod_vlreferencial DECIMAL (14,4) NOT NULL,
    ctmod_vlreal DECIMAL (14,4) NOT NULL,
	ctmod_vlaocontrato DECIMAL (14,4) NOT NULL,

    ctmod_vlmensalatual DECIMAL (14,4) NOT NULL,
    ctmod_vlglobalatual DECIMAL (14,4) NOT NULL,
    ctmod_vlglobalreal DECIMAL (14,4) NOT NULL,

    ctmod_vlmensalanterior DECIMAL (14,4) NOT NULL,
    ctmod_vlglobalanterior DECIMAL (14,4) NOT NULL,
	
    ctmod_vlmensalmodatual DECIMAL (14,4) NOT NULL,
    ctmod_vlglobalmodatual DECIMAL (14,4) NOT NULL,

	ctmod_nummesesfimperiodo DECIMAL (4,2),
    ctmod_numpercentual DECIMAL (6,4),
    ctmod_obs MEDIUMTEXT NULL,
    
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    cd_usuario_ultalt INT,
    in_desativado CHAR(1) NOT NULL,
    
	dh_operacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_operacao INT,    
    
	CONSTRAINT pk PRIMARY KEY (hist)
); 

drop table IF EXISTS contrato_exec;
CREATE TABLE contrato_exec (
	sq INT NOT NULL,
    ct_exercicio INT NOT NULL,
    ct_numero INT NOT NULL,
    ct_tipo char(1) NOT NULL,
	ct_cd_especie CHAR(2) NOT NULL,
    ct_sq_especie INT DEFAULT 1 NOT NULL, -- indice do documento em questao (primeiro ou segundo apostilamento, por ex)
    
    ctmod_dtreferencia DATE,
    ctmod_dtreferenciaFim DATE,    

    ctmod_vlglobalatual DECIMAL (14,4),
	ctmod_vlmensalatual DECIMAL (14,4),
    
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_ultalt INT,       
   
    CONSTRAINT pk PRIMARY KEY (sq, ct_exercicio, ct_numero, ct_tipo, ct_cd_especie, ct_sq_especie)
);

drop table IF EXISTS contratoev_item;
drop table IF EXISTS contrato_evento;
CREATE TABLE contrato_evento (	
-- o sq existe para permitir mais de um tipo, em ocasioes diferentes, para o mesmo termo
-- geralmente acontece com reajuste, quando um apostilamento permite mais de um reajuste em datas diferentes
	ctevent_sq INT NOT NULL, 
	ctevent_tp INT NOT NULL,
    ct_exercicio INT NOT NULL,
    ct_numero INT NOT NULL,
    ct_tipo char(1) NOT NULL,    
    ct_cd_especie CHAR(2) NOT NULL, -- especie do registro (mater, apostilamento, aditivo)        
    ct_sq_especie INT NOT NULL, -- indice do documento em questao (primeiro ou segundo apostilamento, por ex)
    
    ctevent_in_caracteristicas VARCHAR(100),
    ctevent_dtreferencia DATE NULL,
    ctevent_in_cct CHAR(1) NOT NULL,
    ctevent_vlmensal DECIMAL (14,4) NULL DEFAULT 0,
    ctevent_vlglobal DECIMAL (14,4) NULL DEFAULT 0,
    
    ctevent_vlindice DECIMAL (8,6) NULL,
    
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_ultalt INT,       
    
    CONSTRAINT pk PRIMARY KEY (ctevent_sq, ctevent_tp, ct_exercicio, ct_numero, ct_tipo, ct_cd_especie, ct_sq_especie),
    UNIQUE KEY chave_logica_contratoev (ctevent_tp, ct_exercicio, ct_numero, ct_tipo, ct_cd_especie, ct_sq_especie,ctevent_dtreferencia)
);

ALTER TABLE contrato_evento ADD CONSTRAINT fk_contrato_evento_contrato FOREIGN KEY (ct_exercicio, ct_numero, ct_tipo, ct_cd_especie, ct_sq_especie)
		REFERENCES contrato (ct_exercicio, ct_numero, ct_tipo, ct_cd_especie, ct_sq_especie)
			ON DELETE RESTRICT
			ON UPDATE RESTRICT;
ALTER TABLE contrato_evento ADD COLUMN ctevent_in_caracteristicas VARCHAR(100) NULL AFTER ct_sq_especie;
ALTER TABLE contrato_evento ADD COLUMN ctevent_in_cct CHAR(1) NOT NULL AFTER ctevent_dtreferencia;
ALTER TABLE contrato_evento ADD COLUMN ctevent_vlmensal_acumulado DECIMAL (14,4) NULL AFTER ctevent_vlglobal;
ALTER TABLE contrato_evento ADD COLUMN ctevent_vlmensal_acumulado DECIMAL (14,4) NULL AFTER ctevent_vlglobal;
ALTER TABLE contrato_evento ADD COLUMN ctevent_vlindice DECIMAL (6,6) NULL AFTER ctevent_vlmensal_acumulado;
alter table contrato_evento modify ctevent_vlindice DECIMAL (8,6) NULL;

ALTER TABLE contrato_evento DROP COLUMN ctevent_vlmensal_acumulado;

CREATE TABLE contratoev_item (	    
    ctevent_sqlote INT NOT NULL,-- para permitir que um item seja incluido mais de uma vez, posto que pode ter vl unitario diferente
    ctevent_cditem INT Unsigned NOT NULL,
	ctevent_sq INT NOT NULL,
	ctevent_tp INT NOT NULL,	
    ct_exercicio INT NOT NULL,
    ct_numero INT NOT NULL,
    ct_tipo char(1) NOT NULL,    
    ct_cd_especie CHAR(2) NOT NULL, -- especie do registro (mater, apostilamento, aditivo)        
    ct_sq_especie INT NOT NULL, -- indice do documento em questao (primeiro ou segundo apostilamento, por ex)
    
    ctitem_qtd DECIMAL (10,2) NOT NULL,
    ctitem_vlunitario DECIMAL (14,4) NOT NULL,
    ctitem_fator DECIMAL (10,2) NOT NULL,
    ctitem_vlItem DECIMAL (14,4) NOT NULL,
    
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_ultalt INT,       
    
    CONSTRAINT pk PRIMARY KEY (ctevent_sqlote, ctevent_cditem, ctevent_sq, ctevent_tp, ct_exercicio, ct_numero, ct_tipo, ct_cd_especie, ct_sq_especie),
    
   	CONSTRAINT fk_contrato_evento FOREIGN KEY (ctevent_sq, ctevent_tp, ct_exercicio, ct_numero, ct_tipo, ct_cd_especie, ct_sq_especie)
		REFERENCES contrato_evento (ctevent_sq, ctevent_tp, ct_exercicio, ct_numero, ct_tipo, ct_cd_especie, ct_sq_especie)
			ON DELETE RESTRICT
			ON UPDATE RESTRICT
);
ALTER TABLE contratoev_item ADD COLUMN ctevent_sqlote INT NOT NULL DEFAULT 1 AFTER ctevent_cditem;
ALTER TABLE contratoev_item DROP PRIMARY KEY;
ALTER TABLE contratoev_item ADD PRIMARY KEY (ctevent_sqlote, ctevent_cditem, ctevent_sq, ctevent_tp, ct_exercicio, ct_numero, ct_tipo, ct_cd_especie, ct_sq_especie);

drop table IF EXISTS contrato_item_consumo;
CREATE TABLE contrato_item_consumo (	    
    ctcons_sq INT NOT NULL, -- sq do consumo
    -- chave contrato evento item: pegar sempre o evento com o valor atualizado
    ctevent_sqlote INT NOT NULL,-- para permitir que um item seja incluido mais de uma vez, posto que pode ter vl unitario diferente
    ctevent_cditem INT Unsigned NOT NULL,
	ctevent_sq INT NOT NULL,
	ctevent_tp INT NOT NULL,	
    ct_exercicio INT NOT NULL,
    ct_numero INT NOT NULL,
    ct_tipo char(1) NOT NULL,    
    ct_cd_especie CHAR(2) NOT NULL, -- especie do registro (mater, apostilamento, aditivo)        
    ct_sq_especie INT NOT NULL, -- indice do documento em questao (primeiro ou segundo apostilamento, por ex)
        
    ctcons_inarea INT NULL,
    ctcons_dtreferencia DATE NULL,
    ctcons_iddoc_sei INT Unsigned NULL,
    ctcons_numdoc INT Unsigned NULL,    
    ctcons_tpdoc VARCHAR(2) not null,
    ctcons_cd_pefiscal INT, 
    ctcons_cditemnivel2 INT, 
    
    ctcons_insaldoautorizado VARCHAR(1) null, 
    ctcons_incaracteristicas VARCHAR(150),
    ctcons_obs VARCHAR(300) null,
    
    ctcons_qtd DECIMAL (10,2) NOT NULL,
    ctcons_vlConsumo DECIMAL (14,4) NOT NULL,
    ctcons_vlpercglosa DECIMAL (6,4) NULL,       
    
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_ultalt INT,       
    
    CONSTRAINT pk PRIMARY KEY (ctcons_sq, ctevent_sqlote, ctevent_cditem, ctevent_sq, ctevent_tp, ct_exercicio, ct_numero, ct_tipo, ct_cd_especie, ct_sq_especie)
    /*,
    
   	CONSTRAINT fk_contratoev_item FOREIGN KEY (ctevent_sqlote, ctevent_cditem, ctevent_sq, ctevent_tp, ct_exercicio, ct_numero, ct_tipo, ct_cd_especie, ct_sq_especie)
		REFERENCES contratoev_item (ctevent_sqlote, ctevent_cditem, ctevent_sq, ctevent_tp, ct_exercicio, ct_numero, ct_tipo, ct_cd_especie, ct_sq_especie)
			ON DELETE RESTRICT
			ON UPDATE RESTRICT*/
);
ALTER TABLE contrato_item_consumo DROP FOREIGN KEY fk_contratoev_item;

ALTER TABLE contrato_item_consumo ADD UNIQUE KEY chave_logica_contra_itemconsumo (ctcons_numdoc, ctcons_tpdoc, ctevent_sqlote, ctevent_cditem, ctevent_sq, ctevent_tp, ct_exercicio, ct_numero, ct_tipo, ct_cd_especie, ct_sq_especie);
ALTER TABLE contrato_item_consumo ADD COLUMN ctcons_inarea INT NULL AFTER ct_sq_especie;
ALTER TABLE contrato_item_consumo ADD COLUMN ctcons_vlpercglosa DECIMAL (6,4) NULL AFTER ctcons_vlConsumo;
alter table contrato_item_consumo modify ctcons_vlpercglosa DECIMAL (6,4) NULL;

ALTER TABLE contrato_item_consumo ADD COLUMN ctcons_insaldoautorizado VARCHAR(1) null AFTER ctcons_cditemnivel2;
ALTER TABLE contrato_item_consumo ADD COLUMN ctcons_obs VARCHAR(300) null AFTER ctcons_insaldoautorizado;
ALTER TABLE contrato_item_consumo ADD COLUMN ctcons_incaracteristicas VARCHAR(150) AFTER ctcons_insaldoautorizado;
ALTER TABLE contrato_item_consumo ADD COLUMN ctcons_tpfonte char(1) not null DEFAULT 'P' AFTER ctcons_insaldoautorizado;
ALTER TABLE contrato_item_consumo DROP COLUMN ctcons_tpfonte;

drop table IF EXISTS contrato_empenho;
CREATE TABLE contrato_empenho(	 
	ctempenho_ano INT NOT NULL,
	ctempenho_cd INT NOT NULL,
	ctempenho_tipo CHAR(2) NOT NULL,
	ctempenho_cdug INT NOT NULL,
	
    ct_exercicio INT NOT NULL,
    ct_numero INT NOT NULL,
    ct_tipo char(1) NOT NULL,    
    ct_cd_especie CHAR(2) NOT NULL, -- especie do registro (mater, apostilamento, aditivo)        
    ct_sq_especie INT NOT NULL, -- indice do documento em questao (primeiro ou segundo apostilamento, por ex)

	ctempenho_data DATE NULL,
	ctempenho_docSEI INT NULL UNIQUE,
    ctempenho_numdoccredor VARCHAR(30) NOT NULL,

	ctempenho_valor DECIMAL (14,4) NOT NULL,
    
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_ultalt INT,       
    
    CONSTRAINT pk PRIMARY KEY (ctempenho_ano, ctempenho_cd, ctempenho_tipo, ctempenho_cdug)    
);
ALTER TABLE contrato_empenho ADD COLUMN ctempenho_numdoccredor VARCHAR(30) NOT NULL AFTER ctempenho_docSEI;
ALTER TABLE ctempenho_docSEI MODIFY ctempenho_docSEI INT NULL UNIQUE;
ALTER TABLE contrato_empenho ADD UNIQUE (ctempenho_docSEI);

select count(*) from contrato_item_consumo
where ctcons_tpdoc = 'FA'

delete from contrato_item_consumo
where ctcons_tpdoc = 'FA'


update contrato_item set ctitem_sq = 1
where ctitem_sq = 2

SELECT count(*) FROM ITEM
WHERE ct_tipo = 'C'

DELETE FROM CONTRATO
WHERE ct_tipo = 'C'
