ALTER DATABASE unct CHARACTER SET utf8 COLLATE utf8_general_ci;

drop table demanda;
CREATE TABLE demanda (
	dem_ex INT NOT NULL,
    dem_cd INT NOT NULL,    
    dem_tipo INT NOT NULL,
	dem_tp_contrato VARCHAR(100),
    dem_tp_temreajustemontanteA CHAR(1) NULL, -- so valera para o tipo de demanda de reajuste
    dem_situacao INT NOT NULL,        
    dem_cd_setor INT NOT NULL,
    dem_texto MEDIUMTEXT NOT NULL,
    dem_prioridade INT DEFAULT 3 NOT NULL,
    dem_dtreferencia DATE,
    dem_cdpessoaresp_atja INT,
    dem_cdpessoaresp_unct INT,
    dem_cdpessoaresp_apoio INT,
    dem_cdpessoa_revisor INT,
    dem_cdpessoa_revisor_atj INT,
    dem_fase VARCHAR(100),
    dem_in_docs VARCHAR(100),
    dem_incaracteristicas VARCHAR(100),
    dem_inmonitorar CHAR(1) NULL,
    dem_dtmonitoramento DATE,
    dtm_prt VARCHAR(25),
    -- dem_prt VARCHAR(25),
    dem_inlegado CHAR(1) NOT NULL DEFAULT 'N',
    	
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    cd_usuario_ultalt INT,
    in_desativado CHAR(1) NOT NULL DEFAULT 'N',
    
    CONSTRAINT pk PRIMARY KEY (dem_ex, dem_cd)
);

ALTER TABLE demanda ADD COLUMN dem_in_docs VARCHAR(100) NULL AFTER dem_fase;
ALTER TABLE demanda_hist ADD COLUMN dem_in_docs VARCHAR(100) NULL  AFTER dem_fase;

-- ALTER TABLE demanda_contrato DROP COLUMN dem_tp_contrato;
-- ALTER TABLE demanda CHANGE dtm_prt dem_prt VARCHAR(25);
ALTER TABLE demanda drop COLUMN dem_prt;
ALTER TABLE demanda ADD COLUMN dem_inlegado CHAR(1) NOT NULL DEFAULT 'S' AFTER dem_dtreferencia;

ALTER TABLE demanda ADD COLUMN dem_tp_contrato VARCHAR(100) AFTER dem_tipo;
ALTER TABLE demanda ADD COLUMN dem_tp_temreajustemontanteA CHAR(1) AFTER dem_tp_contrato;
ALTER TABLE demanda ADD COLUMN in_desativado CHAR(1) NOT NULL DEFAULT 'N' AFTER cd_usuario_ultalt;
ALTER TABLE demanda ADD COLUMN dem_cdpessoaresp_atja INT AFTER dem_dtreferencia;
ALTER TABLE demanda ADD COLUMN dtm_prt VARCHAR(25) AFTER dem_cdpessoaresp_atja;
ALTER TABLE demanda ADD COLUMN dem_cdpessoaresp_unct INT AFTER dem_cdpessoaresp_atja;
ALTER TABLE demanda ADD COLUMN dem_fase VARCHAR(100) AFTER dem_cdpessoaresp_unct;
ALTER TABLE demanda ADD COLUMN dem_inmonitorar CHAR(1) NULL AFTER dem_fase;
ALTER TABLE demanda ADD COLUMN dem_dtmonitoramento DATE NULL AFTER dem_inmonitorar;
ALTER TABLE demanda ADD COLUMN dem_incaracteristicas VARCHAR(100) AFTER dem_fase;
ALTER TABLE demanda ADD COLUMN dem_cdpessoa_revisor INT AFTER dem_cdpessoaresp_unct;
ALTER TABLE demanda ADD COLUMN dem_cdpessoa_apoio INT AFTER dem_cdpessoaresp_unct;

ALTER TABLE demanda ADD COLUMN dem_cdpessoa_revisor_atj INT AFTER dem_cdpessoa_revisor;


select count(*) from demanda 
where year(dem_dtreferencia) <= 2019
and dem_situacao in (1,3)
and in_desativado = 'N'

select dem_situacao from demanda 
group by dem_situacao

-- atualizando a base para encerrar as demandas antigas
UPDATE demanda 
SET dem_situacao = 2, dh_ultima_alt = CURRENT_TIMESTAMP, cd_usuario_ultalt = 26
where year(dem_dtreferencia) <= 2019
and dem_situacao in (1,3)
and in_desativado = 'N'

UPDATE demanda SET dem_tp_contrato = dem_tipo
where  dem_tipo in (1,5,6,7,8,10);

UPDATE demanda SET dem_tp_contrato = CONCAT('0',dem_tipo)
where  dem_tipo in (1,5,6,7,8);

UPDATE demanda SET dem_tipo = 1
where  dem_tipo in (1,5,6,7,8,10);

UPDATE demanda SET dtm_prt = 
(select dtm_prt from demanda_tram
where 
demanda.dem_cd = demanda_tram.dem_cd
and demanda.dem_ex = demanda_tram.dem_ex
and dtm_prt is not null LIMIT 1)


-- ALTER TABLE demanda CHANGE dem_cd dem_cd INT AUTO_INCREMENT;
-- ALTER TABLE demanda AUTO_INCREMENT=100;
    
-- update demanda set dem_dtreferencia = DATE(dh_inclusao);

drop table demanda_hist;
CREATE TABLE demanda_hist (
    hist INT NOT NULL AUTO_INCREMENT,
	dem_ex INT NOT NULL,
    dem_cd INT NOT NULL,    
    dem_tipo INT NOT NULL,
	dem_tp_contrato VARCHAR(100),
    dem_tp_temreajustemontanteA CHAR(1) NULL, -- so valera para o tipo de demanda de reajuste
    dem_situacao INT NOT NULL,        
    dem_cd_setor INT NOT NULL,
    dem_texto MEDIUMTEXT NOT NULL,
    dem_prioridade INT DEFAULT 3 NOT NULL,
    dem_dtreferencia DATE,
    dem_cdpessoaresp_atja INT,
	dem_cdpessoaresp_unct INT,
    dem_cdpessoaresp_apoio INT,
    dem_cdpessoa_revisor INT,
    dem_cdpessoa_revisor_atj INT,
    dem_fase VARCHAR(100),
    dem_in_docs VARCHAR(100),
    dem_incaracteristicas VARCHAR(100),
    dem_inmonitorar CHAR(1) NULL,
    dem_dtmonitoramento DATE,
    dtm_prt VARCHAR(25),
    -- dem_prt VARCHAR(25),
    dem_inlegado CHAR(1) NOT NULL DEFAULT 'N',
	    
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    cd_usuario_ultalt INT,
    
    in_desativado CHAR(1),
	dh_operacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_operacao INT,
    
    CONSTRAINT pk PRIMARY KEY (hist),
    CONSTRAINT desativacao_demanda CHECK (in_desativado NOT IN ('S'))
);
ALTER TABLE demanda_hist drop COLUMN dem_prt;
ALTER TABLE demanda_hist ADD COLUMN dem_inlegado CHAR(1) NOT NULL DEFAULT 'S' AFTER dem_dtreferencia;
ALTER TABLE demanda_hist ADD COLUMN dem_tp_contrato VARCHAR(100) AFTER dem_tipo;
ALTER TABLE demanda_hist ADD COLUMN dem_tp_temreajustemontanteA CHAR(1) AFTER dem_tp_contrato;
ALTER TABLE demanda_hist ADD COLUMN in_desativado CHAR(1) NOT NULL AFTER cd_usuario_ultalt;
ALTER TABLE demanda_hist ADD CONSTRAINT desativacao_demanda CHECK (in_desativado NOT IN ('S'))
ALTER TABLE demanda_hist ADD COLUMN dem_cdpessoaresp_atja INT AFTER dem_dtreferencia;
ALTER TABLE demanda_hist ADD COLUMN dtm_prt VARCHAR(25) AFTER dem_cdpessoaresp_atja;
ALTER TABLE demanda_hist ADD COLUMN dem_cdpessoaresp_unct INT AFTER dem_cdpessoaresp_atja;
ALTER TABLE demanda_hist ADD COLUMN dem_fase VARCHAR(100) AFTER dem_cdpessoaresp_unct;
ALTER TABLE demanda_hist ADD COLUMN dem_inmonitorar CHAR(1) NULL AFTER dem_fase;
ALTER TABLE demanda_hist ADD COLUMN dem_dtmonitoramento DATE NULL AFTER dem_inmonitorar;
ALTER TABLE demanda_hist ADD COLUMN dem_incaracteristicas VARCHAR(100) AFTER dem_fase;
ALTER TABLE demanda_hist ADD COLUMN dem_cdpessoa_revisor INT AFTER dem_cdpessoaresp_unct;
ALTER TABLE demanda_hist ADD COLUMN dem_cdpessoa_apoio INT AFTER dem_cdpessoaresp_unct;
ALTER TABLE demanda_hist ADD COLUMN dem_cdpessoa_revisor_atj INT AFTER dem_cdpessoa_revisor;

drop table demanda_tram;
CREATE TABLE demanda_tram (
	dtm_sq INT NOT NULL,
    dem_ex INT NOT NULL,
    dem_cd INT NOT NULL,    
    
    dtm_cd_setor_origem INT NOT NULL,    
    dtm_cd_setor_destino INT NOT NULL,
    dtm_texto MEDIUMTEXT NOT NULL,
    dtm_incaracteristicas VARCHAR(100),
    dtm_prt VARCHAR(25),
    dtm_dtreferencia DATE,
    
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    
    CONSTRAINT pk PRIMARY KEY (dtm_sq, dem_ex, dem_cd)
);
-- update demanda_tram set dtm_dtreferencia = DATE(dh_inclusao);
ALTER TABLE demanda_tram ADD COLUMN dtm_incaracteristicas VARCHAR(100) AFTER dtm_texto;

ALTER TABLE demanda_tram ADD CONSTRAINT fk_demanda_tram FOREIGN KEY (dem_ex, dem_cd) REFERENCES demanda (dem_ex, dem_cd) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT;

-- select length(dtm_prt) from demanda_tram
-- group by length(dtm_prt)
ALTER TABLE demanda_tram ADD UNIQUE KEY chave_logica_prt (dtm_prt);
ALTER TABLE demanda_tram DROP INDEX chave_logica_prt;


UPDATE demanda_tram SET
dtm_prt = replace(replace(dtm_prt,'.',''),'-','')
-- where dem_ex = 2015 and dem_cd = 1 and dtm_sq = 1
;

drop table demanda_contrato;
CREATE TABLE demanda_contrato (	
    dem_ex INT NOT NULL,
    dem_cd INT NOT NULL,    
    ct_exercicio INT NOT NULL,
    ct_numero INT NOT NULL,
    ct_tipo char(1) NOT NULL,
    ct_sq_especie INT NOT NULL, -- indice do documento em questao (primeiro ou segundo apostilamento, por ex)
    ct_cd_especie CHAR(2) NOT NULL, -- especie do registro (mater, apostilamento, aditivo)    
    
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    
    CONSTRAINT pk PRIMARY KEY (dem_ex, dem_cd, ct_exercicio, ct_numero, ct_tipo, ct_cd_especie, ct_sq_especie)
);
ALTER TABLE demanda_contrato ADD CONSTRAINT fk_demanda_contrato FOREIGN KEY (dem_ex, dem_cd) REFERENCES demanda (dem_ex, dem_cd) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT;
    
drop table demanda_pl;
CREATE TABLE demanda_pl(	
    dem_ex INT NOT NULL,
    dem_cd INT NOT NULL,
	pl_mod_cd varchar(4) NOT NULL, -- Modalidade/identificacao do certame
    
    pl_ex INT NOT NULL, 
    pl_cd INT NOT NULL, 
    pl_cd_cpl INT NOT NULL,

    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    
    CONSTRAINT pk PRIMARY KEY (dem_ex, dem_cd, pl_ex, pl_cd, pl_mod_cd, pl_cd_cpl)/*,
    CONSTRAINT fk_demanda_pl_pl FOREIGN KEY (pl_ex, pl_cd) REFERENCES proc_licitatorio (pl_ex, pl_cd) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT*/
);
ALTER TABLE demanda_pl DROP PRIMARY KEY;
ALTER TABLE demanda_pl ADD CONSTRAINT pk PRIMARY KEY (dem_ex, dem_cd, pl_ex, pl_cd, pl_mod_cd, pl_cd_cpl);

ALTER TABLE demanda_pl ADD COLUMN pl_cd_cpl INT NOT NULL AFTER pl_cd;
ALTER TABLE demanda_pl ADD CONSTRAINT fk_demanda_pl_pl FOREIGN KEY (pl_ex, pl_cd) REFERENCES proc_licitatorio (pl_ex, pl_cd) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT;
ALTER TABLE demanda_pl MODIFY pl_mod_cd varchar(4) NOT NULL;    
-- ALTER TABLE demanda_pl ADD COLUMN pl_mod_cd char(2) NOT NULL DEFAULT 'PE' AFTER dem_cd;
-- ALTER TABLE demanda_pl DROP PRIMARY KEY;
-- ALTER TABLE demanda_pl ADD PRIMARY KEY pk (dem_ex, dem_cd, pl_ex, pl_cd, pl_mod_cd);


ALTER TABLE demanda_pl DROP FOREIGN KEY fk_demanda_pl_pl;

    
drop table demanda_doc;
CREATE TABLE demanda_doc (
	dtm_sq INT NOT NULL,
    dem_ex INT NOT NULL,
    dem_cd INT NOT NULL,
    
	doc_sq INT NOT NULL,
    doc_cd_setor INT NOT NULL, 
    doc_ex INT NOT NULL,
    doc_tp CHAR(2) NOT NULL,
        
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    
    CONSTRAINT pk PRIMARY KEY (dem_ex, dem_cd, dtm_sq, doc_ex, doc_cd_setor, doc_tp, doc_sq)
);
ALTER TABLE demanda_doc ADD CONSTRAINT fk_demanda_doc FOREIGN KEY (doc_ex, doc_cd_setor, doc_tp, doc_sq) REFERENCES documento (doc_ex, doc_cd_setor, doc_tp, sq) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT;

drop table if exists demanda_solic_compra;
CREATE TABLE demanda_solic_compra(	
    dem_ex INT NOT NULL,
    dem_cd INT NOT NULL,

    solic_ex INT NOT NULL,
    solic_cd INT NOT NULL,

    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    
    CONSTRAINT pk PRIMARY KEY (dem_ex, dem_cd, solic_ex, solic_cd),
    CONSTRAINT fk_demanda_solic FOREIGN KEY (dem_ex, dem_cd) REFERENCES demanda (dem_ex, dem_cd) 
	ON DELETE RESTRICT
	ON UPDATE RESTRICT
);
select * from demanda_solic_compra


drop table if exists fila_distribuicao;
CREATE TABLE fila_distribuicao (
	fila_sq INT NOT NULL AUTO_INCREMENT,	
    dem_ex INT,
    dem_cd INT,
    
    fila_cdsetor INT NOT NULL,
    fila_id VARCHAR(3) NOT NULL,
    fila_tp CHAR(1) NOT NULL,
    fila_idusu INT NOT NULL,
	fila_dhultdistribuicao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
	fila_obs VARCHAR(150) NULL,
    	
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    cd_usuario_ultalt INT,
    
    CONSTRAINT pk PRIMARY KEY (fila_sq)
);
ALTER TABLE fila_distribuicao ADD COLUMN dem_ex INT AFTER fila_sq;
ALTER TABLE fila_distribuicao ADD COLUMN dem_cd INT AFTER dem_ex;

/** INCLUSAO DEMANDAS */
DELIMITER $$
DROP PROCEDURE IF EXISTS recuperarDemandas $$
CREATE PROCEDURE recuperarDemandas()
BEGIN

  DECLARE done INTEGER DEFAULT 0;
  DECLARE ano_demanda INT;
  DECLARE cd_demanda INT;
  DECLARE ex_contrato INT;
  DECLARE num_contrato INT;
  DECLARE tipo_contrato CHAR(1);

  DECLARE cTabela CURSOR FOR 
		select DISTINCT dem_ex, dem_cd,ct_exercicio,ct_numero,ct_tipo from demanda_contrato
		inner join contrato
		on contrato.sq = demanda_contrato.ct_sq;
	
  DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;
  
  -- DELETE FROM pessoa_vinculo WHERE vi_cd = 2;
  
  OPEN cTabela;  
  REPEAT
  -- read_loop: LOOP
    #aqui você pega os valores do "select", para mais campos vocÇe pode fazer assim:
    #cTabela INTO c1, c2, c3, ..., cn
    FETCH cTabela INTO ano_demanda,cd_demanda,ex_contrato,num_contrato,tipo_contrato;
		IF NOT done THEN
        	
		INSERT INTO demanda_contrato_novo  (dem_ex, dem_cd,ct_exercicio,ct_numero,ct_tipo)  
        values (ano_demanda, cd_demanda,ex_contrato,num_contrato,tipo_contrato); 

		END IF;
  UNTIL done END REPEAT;
  CLOSE cTabela;
  
END $$
DELIMITER ;
call recuperarDemandas();
/** INCLUSAO DEMANDAS */


/** ALTERACAO DA SITUACAO DAS DEMANDAS */
DELIMITER $$
DROP PROCEDURE IF EXISTS manterDemandas $$
CREATE PROCEDURE manterDemandas()
BEGIN
	/*static $CD_SITUACAO_DEMANDA_ABERTA = 1;
	static $CD_SITUACAO_DEMANDA_FECHADA = 2;
	static $CD_SITUACAO_DEMANDA_EM_ANDAMENTO = 3;
	static $CD_SITUACAO_DEMANDA_SUSPENSA = 4;
	static $CD_SITUACAO_DEMANDA_A_FAZER = 99;*/
  DECLARE done INTEGER DEFAULT 0;
  DECLARE ano_demanda INT;
  DECLARE cd_demanda INT;

  DECLARE cTabela CURSOR FOR 
	-- select count(*) from (    
    select demanda.dem_ex, demanda.dem_cd from demanda    
     LEFT JOIN ( SELECT MAX(dtm_sq) AS dtm_sq,dem_cd,dem_ex FROM demanda_tram GROUP BY dem_cd,dem_ex) TABELA_MAX 
     ON demanda.dem_ex = TABELA_MAX.dem_ex 
     AND demanda.dem_cd = TABELA_MAX.dem_cd 
		 LEFT JOIN demanda_tram 
		 ON demanda.dem_ex = demanda_tram.dem_ex 
		 AND demanda.dem_cd = demanda_tram.dem_cd 
		 AND TABELA_MAX.dtm_sq = demanda_tram.dtm_sq
			 /*LEFT JOIN demanda_tram DEMANDA_SEI
			 ON demanda.dem_ex = DEMANDA_SEI.dem_ex 
			 AND demanda.dem_cd = DEMANDA_SEI.dem_cd */         
	where 
	dem_situacao in (1,3)
    and in_desativado = 'N'
    -- static $CD_SETOR_UNCT = 2;
    and (
			(demanda_tram.dem_ex is null and dem_cd_setor = 2) -- SEM TRAMITACAO E ESTA NA UNCT
			or (demanda_tram.dem_ex is not null and demanda_tram.dtm_cd_setor_destino = 2) -- COM TRAMITACAO E ESTA NA UNCT
            )
	 and (demanda.dtm_prt NOT IN (SELECT * FROM demanda_SEI) OR demanda.dtm_prt IS NULL)
	group by demanda.dem_ex, demanda.dem_cd
    -- ) teste
	;
  DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;  
  
  OPEN cTabela;  
  REPEAT
  -- read_loop: LOOP
    #aqui você pega os valores do "select", para mais campos vocÇe pode fazer assim:
    #cTabela INTO c1, c2, c3, ..., cn
    FETCH cTabela INTO ano_demanda,cd_demanda;
		IF NOT done THEN
        
        update demanda
		set dem_situacao = 2, cd_usuario_ultalt = 26 -- usuario batch
		WHERE demanda.dem_ex = ano_demanda
          AND demanda.dem_cd = cd_demanda;
        	
		END IF;
  UNTIL done END REPEAT;
  CLOSE cTabela;
  
END $$
DELIMITER ;
call manterDemandas();
/** ALTERACAO DA SITUACAO DAS DEMANDAS */

/** ALTERACAO DA cpl NA DEMANDA PL*/
DELIMITER $$
DROP PROCEDURE IF EXISTS manterDemandaPL $$
CREATE PROCEDURE manterDemandaPL()
BEGIN
  DECLARE done INTEGER DEFAULT 0;
  DECLARE cdcpl INT;
  DECLARE cdmod varchar(4);  
  DECLARE expl INT;
  DECLARE cdpl INT;

  DECLARE cTabela CURSOR FOR 
	SELECT DISTINCT PROC_LICITATORIO.pl_cd_cpl,DEMANDA_PL.pl_mod_cd, DEMANDA_PL.pl_ex, DEMANDA_PL.pl_cd FROM DEMANDA_PL
		INNER JOIN PROC_LICITATORIO
		ON DEMANDA_PL.pl_mod_cd = PROC_LICITATORIO.pl_mod_cd
		AND DEMANDA_PL.pl_ex = PROC_LICITATORIO.pl_ex
		AND DEMANDA_PL.pl_cd = PROC_LICITATORIO.pl_cd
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
        
        update DEMANDA_PL
		set pl_cd_cpl = cdcpl
        where pl_mod_cd = cdmod AND pl_ex = expl AND pl_cd = cdpl;
        	
		END IF;
  UNTIL done END REPEAT;
  CLOSE cTabela;
  
END $$
DELIMITER ;
call manterDemandaPL();
/** ALTERACAO DA cpl NA DEMANDA PL*/