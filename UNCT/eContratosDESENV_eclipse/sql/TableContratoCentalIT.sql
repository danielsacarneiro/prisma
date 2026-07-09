drop table IF EXISTS PROJETO_CENTRALIT; 
-- CREATE TEMPORARY 
CREATE TABLE PROJETO_CENTRALIT(
    pj_cd INT NOT NULL,
    pj_ds VARCHAR(100) NOT NULL,

	CONSTRAINT pk PRIMARY KEY (pj_cd)
); 
INSERT INTO PROJETO_CENTRALIT (pj_cd,pj_ds) VALUES(1,'Almoxarifado'); 
INSERT INTO PROJETO_CENTRALIT (pj_cd,pj_ds) VALUES(2,'Chatbot'); 
INSERT INTO PROJETO_CENTRALIT (pj_cd,pj_ds) VALUES(3,'Planej.Contratação'); 
INSERT INTO PROJETO_CENTRALIT (pj_cd,pj_ds) VALUES(4,'Contratos'); 
INSERT INTO PROJETO_CENTRALIT (pj_cd,pj_ds) VALUES(5,'Diárias.Passagens'); 
INSERT INTO PROJETO_CENTRALIT (pj_cd,pj_ds) VALUES(6,'Gerenc.Financeiro'); 
INSERT INTO PROJETO_CENTRALIT (pj_cd,pj_ds) VALUES(7,'Manut.Predial'); 
INSERT INTO PROJETO_CENTRALIT (pj_cd,pj_ds) VALUES(8,'Mercadorias.Apreend'); 
INSERT INTO PROJETO_CENTRALIT (pj_cd,pj_ds) VALUES(9,'Pagamentos'); 
INSERT INTO PROJETO_CENTRALIT (pj_cd,pj_ds) VALUES(10,'Central.Serv.Internos'); 
INSERT INTO PROJETO_CENTRALIT (pj_cd,pj_ds) VALUES(11,'Servicos.Arq'); 
INSERT INTO PROJETO_CENTRALIT (pj_cd,pj_ds) VALUES(12,'Suprimento.Indv'); 
INSERT INTO PROJETO_CENTRALIT (pj_cd,pj_ds) VALUES(13,'Sustentação'); 
INSERT INTO PROJETO_CENTRALIT (pj_cd,pj_ds) VALUES(14,'Portal.Contribuinte'); 
INSERT INTO PROJETO_CENTRALIT (pj_cd,pj_ds) VALUES(15,'Sustentação.Chatbot'); 
INSERT INTO PROJETO_CENTRALIT (pj_cd,pj_ds) VALUES(16,'Capacitação'); 
update PROJETO_CENTRALIT
set pj_ds = 'Portal de Serviços Internos'
where
pj_cd = 10;

drop table IF EXISTS QTDORIG_CTCENTRALIT; 
-- CREATE TEMPORARY 
CREATE TABLE QTDORIG_CTCENTRALIT(
    ct_exercicio INT NOT NULL,
    ct_numero INT NOT NULL,
    ct_tipo char(1) NOT NULL,
    ct_sq_especie INT DEFAULT 1 NOT NULL, -- indice do documento em questao (primeiro ou segundo apostilamento, por ex)
    ct_cd_especie CHAR(2) NOT NULL, -- especie do registro (mater, apostilamento, aditivo)

ctcentralqtd_inarea INT NOT NULL,
ctcentralqtd_cditemct INT NOT NULL,
ctcentralqtd_cditem INT NOT NULL,
ctcentralqtd_qtd DECIMAL (10,2) NOT NULL,
ctcentralqtd_vl DECIMAL (14,2) NULL,
CONSTRAINT pk PRIMARY KEY (ct_exercicio, ct_numero, ct_tipo, ct_sq_especie ,ct_cd_especie, ctcentralqtd_inarea,ctcentralqtd_cditemct)
); 

ALTER TABLE QTDORIG_CTCENTRALIT DROP PRIMARY KEY;
ALTER TABLE QTDORIG_CTCENTRALIT ADD PRIMARY KEY (ct_exercicio, ct_numero, ct_tipo, ct_sq_especie ,ct_cd_especie, ctcentralqtd_inarea,ctcentralqtd_cditemct, ctcentralqtd_tpfonte);

ALTER TABLE QTDORIG_CTCENTRALIT ADD COLUMN ct_exercicio INT NOT NULL DEFAULT 2022 AFTER ctcentralqtd_inarea;
ALTER TABLE QTDORIG_CTCENTRALIT ADD COLUMN ct_numero INT NOT NULL DEFAULT 27 AFTER ct_exercicio;
ALTER TABLE QTDORIG_CTCENTRALIT ADD COLUMN ct_tipo char(1) NOT NULL DEFAULT 'P' AFTER ct_numero;
ALTER TABLE QTDORIG_CTCENTRALIT ADD COLUMN ct_sq_especie INT NOT NULL DEFAULT 1 AFTER ct_tipo;
ALTER TABLE QTDORIG_CTCENTRALIT ADD COLUMN ct_cd_especie CHAR(2) NOT NULL DEFAULT 'CM' AFTER ct_sq_especie;


INSERT INTO QTDORIG_CTCENTRALIT (ctcentralqtd_inarea,ctcentralqtd_cditemct,ctcentralqtd_cditem,ctcentralqtd_qtd) VALUES(1,17,5220386,1500); 
INSERT INTO QTDORIG_CTCENTRALIT (ctcentralqtd_inarea,ctcentralqtd_cditemct,ctcentralqtd_cditem,ctcentralqtd_qtd) VALUES(1,18,5220394,100); 
INSERT INTO QTDORIG_CTCENTRALIT (ctcentralqtd_inarea,ctcentralqtd_cditemct,ctcentralqtd_cditem,ctcentralqtd_qtd) VALUES(1,19,5220459,360); 
INSERT INTO QTDORIG_CTCENTRALIT (ctcentralqtd_inarea,ctcentralqtd_cditemct,ctcentralqtd_cditem,ctcentralqtd_qtd) VALUES(1,20,5220467,2428); 
INSERT INTO QTDORIG_CTCENTRALIT (ctcentralqtd_inarea,ctcentralqtd_cditemct,ctcentralqtd_cditem,ctcentralqtd_qtd) VALUES(1,21,5220475,10354); 
INSERT INTO QTDORIG_CTCENTRALIT (ctcentralqtd_inarea,ctcentralqtd_cditemct,ctcentralqtd_cditem,ctcentralqtd_qtd) VALUES(1,22,5220483,20); 
INSERT INTO QTDORIG_CTCENTRALIT (ctcentralqtd_inarea,ctcentralqtd_cditemct,ctcentralqtd_cditem,ctcentralqtd_qtd) VALUES(1,23,5220491,40); 
INSERT INTO QTDORIG_CTCENTRALIT (ctcentralqtd_inarea,ctcentralqtd_cditemct,ctcentralqtd_cditem,ctcentralqtd_qtd) VALUES(1,25,5220513,20);
 INSERT INTO QTDORIG_CTCENTRALIT (ctcentralqtd_inarea,ctcentralqtd_cditemct,ctcentralqtd_cditem,ctcentralqtd_qtd) VALUES(1,26,5220521,40); 
 INSERT INTO QTDORIG_CTCENTRALIT (ctcentralqtd_inarea,ctcentralqtd_cditemct,ctcentralqtd_cditem,ctcentralqtd_qtd) VALUES(1,27,5220530,20); 
 INSERT INTO QTDORIG_CTCENTRALIT (ctcentralqtd_inarea,ctcentralqtd_cditemct,ctcentralqtd_cditem,ctcentralqtd_qtd) VALUES(1,28,5220548,40); 
 INSERT INTO QTDORIG_CTCENTRALIT (ctcentralqtd_inarea,ctcentralqtd_cditemct,ctcentralqtd_cditem,ctcentralqtd_qtd) VALUES(1,29,5220556,20); 
 INSERT INTO QTDORIG_CTCENTRALIT (ctcentralqtd_inarea,ctcentralqtd_cditemct,ctcentralqtd_cditem,ctcentralqtd_qtd) VALUES(1,30,5220564,20);
 INSERT INTO QTDORIG_CTCENTRALIT (ctcentralqtd_inarea,ctcentralqtd_cditemct,ctcentralqtd_cditem,ctcentralqtd_qtd) VALUES(1,31,5220572,64); 
 INSERT INTO QTDORIG_CTCENTRALIT (ctcentralqtd_inarea,ctcentralqtd_cditemct,ctcentralqtd_cditem,ctcentralqtd_qtd) VALUES(2,21,5220475,11780); 
 INSERT INTO QTDORIG_CTCENTRALIT (ctcentralqtd_inarea,ctcentralqtd_cditemct,ctcentralqtd_cditem,ctcentralqtd_qtd) VALUES(2,31,5220572,64);
 
 
 INSERT INTO QTDORIG_CTCENTRALIT 
(ct_exercicio, ct_numero, ct_tipo, ct_sq_especie ,ct_cd_especie, ctcentralqtd_inarea,ctcentralqtd_cditemct,ctcentralqtd_cditem,ctcentralqtd_qtd, ctcentralqtd_vl, ctcentralqtd_tpfonte) 
VALUES
(2022, 27, 'P', 3, 'TA', 2,31,5220572,16,2288,'P'),
(2022, 27, 'P', 3, 'TA', 2,21,5220475,10010,1481480,'P'),
(2022, 27, 'P', 3, 'TA', 1,18,5220394,100,54500,'P'),
(2022, 27, 'P', 3, 'TA', 1,22,5220483,20,2860,'P'),
(2022, 27, 'P', 3, 'TA', 1,23,5220491,40,5720,'P'),
(2022, 27, 'P', 3, 'TA', 1,25,5220513,20,2860,'P'),
(2022, 27, 'P', 3, 'TA', 1,27,5220530,20,2860,'P'),
(2022, 27, 'P', 3, 'TA', 1,29,5220556,20,2860,'P'),
(2022, 27, 'P', 3, 'TA', 1,30,5220564,20,2860,'P'),
(2022, 27, 'P', 3, 'TA', 1,26,5220521,40,5720,'P'),
(2022, 27, 'P', 3, 'TA', 1,28,5220548,40,5720,'P'),
(2022, 27, 'P', 3, 'TA', 1,20,5220467,1689,249972,'P'),
(2022, 27, 'P', 3, 'TA', 1,21,5220475,4879,722092,'P');


 INSERT INTO QTDORIG_CTCENTRALIT 
(ct_exercicio, ct_numero, ct_tipo, ct_sq_especie ,ct_cd_especie, ctcentralqtd_inarea,ctcentralqtd_cditemct,ctcentralqtd_cditem,ctcentralqtd_qtd, ctcentralqtd_vl, ctcentralqtd_tpfonte) 
VALUES
(2022, 27, 'P', 4, 'AP', 1,26,5220521,40,0,'P')

 INSERT INTO QTDORIG_CTCENTRALIT 
(ct_exercicio, ct_numero, ct_tipo, ct_sq_especie ,ct_cd_especie, ctcentralqtd_inarea,ctcentralqtd_cditemct,ctcentralqtd_cditem,ctcentralqtd_qtd, ctcentralqtd_vl, ctcentralqtd_tpfonte) 
VALUES
(2022, 27, 'P', 4, 'AP', 1,30,5220564,20,0,'P')




/* consulta que retorna os registros ja utilizados no termo anterior, para serem subtraidos no 3TA*/
select ctcons_inarea, ctevent_cditem, sum(ctcons_qtd), sum(ctcons_vlConsumo) from (
select ctcons_inarea, ctevent_cditem, sum(ctcons_qtd) as ctcons_qtd, sum(ctcons_vlConsumo) as ctcons_vlConsumo from contrato_item_consumo
where
ctcons_tpdoc = 'OS'
-- and ctcons_inarea = 2
and ctcons_numdoc in (100, 112, 125, 128, 129, 127, 131, 132, 133 , 138)
group by ctcons_inarea, ctevent_cditem

union 

/*select ctcons_inarea, ctevent_cditem, sum(ctcons_qtd) as ctcons_qtd, sum(ctcons_vlConsumo) as ctcons_vlConsumo from contrato_item_consumo
where
ctcons_tpdoc = 'OS'
and ctcons_inarea = 1
-- and ctcons_numdoc in (100,129)
and ctcons_numdoc = 100
group by ctcons_inarea, ctevent_cditem

union*/

select ctcons_inarea, ctevent_cditem, sum(ctcons_qtd) as ctcons_qtd, sum(ctcons_vlConsumo) as ctcons_vlConsumo from (
SELECT contrato_item_consumo.*,contratoev_item.ctitem_fator,contratoev_item.ctitem_vlunitario,contratoev_item.ctitem_qtd,contratoev_item.ctitem_vlItem,contrato.ct_in_caracteristicas FROM contrato_item_consumo 
left JOIN contratoev_item 
ON contratoev_item.ct_exercicio=contrato_item_consumo.ct_exercicio 
AND contratoev_item.ct_numero=contrato_item_consumo.ct_numero 
AND contratoev_item.ct_tipo=contrato_item_consumo.ct_tipo 
AND contratoev_item.ct_cd_especie=contrato_item_consumo.ct_cd_especie 
AND contratoev_item.ct_sq_especie=contrato_item_consumo.ct_sq_especie 
AND contratoev_item.ctevent_tp=contrato_item_consumo.ctevent_tp 
AND contratoev_item.ctevent_sq=contrato_item_consumo.ctevent_sq 
AND contratoev_item.ctevent_cditem=contrato_item_consumo.ctevent_cditem 
AND contratoev_item.ctevent_sqlote=contrato_item_consumo.ctevent_sqlote 
LEFT JOIN contrato ON contrato.ct_exercicio=contrato_item_consumo.ct_exercicio AND contrato.ct_numero=contrato_item_consumo.ct_numero AND contrato.ct_tipo=contrato_item_consumo.ct_tipo AND contrato.ct_cd_especie=contrato_item_consumo.ct_cd_especie AND contrato.ct_sq_especie=contrato_item_consumo.ct_sq_especie AND contrato.in_desativado='N' 
WHERE 
contratoev_item.ct_cd_especie = 'CM'
and contratoev_item.ct_sq_especie = 1
and contratoev_item.ct_exercicio = 2022
and contratoev_item.ct_numero = 27
and contratoev_item.ct_tipo = 'P'
and ctcons_numdoc not in (100, 112, 125, 128, 129, 127, 131, 132, 133 , 138)
and ctcons_tpdoc = 'OS'
AND ctcons_inarea = 1 
and ctcons_numdoc NOT IN (SELECT DISTINCT ctcons_numdoc FROM contrato_item_consumo WHERE ctcons_tpdoc = 'FA')
ORDER BY ctcons_numdoc DESC,contratoev_item.ctevent_sqlote DESC,contratoev_item.ctevent_cditem DESC,contratoev_item.ctevent_sq DESC 
) tab
group by ctcons_inarea, ctevent_cditem
) tab2
group by ctcons_inarea, ctevent_cditem;

-- inclusao dos registros negativos, considerando que nao existem na prorrogacao do 3TA, considerando o uso indevido no termo anterior
 INSERT INTO QTDORIG_CTCENTRALIT 
(ct_exercicio, ct_numero, ct_tipo, ct_sq_especie ,ct_cd_especie, ctcentralqtd_inarea,ctcentralqtd_cditemct,ctcentralqtd_cditem,ctcentralqtd_qtd, ctcentralqtd_vl, ctcentralqtd_tpfonte) 
VALUES
(2022, 27, 'P', 3, 'TA', 1,31,5220572,-16,null,'P'),
(2022, 27, 'P', 3, 'TA', 2,20,5220467,-190,null,'P')
-- atualizacao para o saldo livre a utilizar no 3 TA
update QTDORIG_CTCENTRALIT set ctcentralqtd_qtd = 1579 where ct_sq_especie = 3 and  ctcentralqtd_inarea = 1 and ctcentralqtd_cditem = 5220467
update QTDORIG_CTCENTRALIT set ctcentralqtd_qtd = 4088.86 where ct_sq_especie = 3 and  ctcentralqtd_inarea = 1 and ctcentralqtd_cditem = 5220475
update QTDORIG_CTCENTRALIT set ctcentralqtd_qtd = 8221.43 where ct_sq_especie = 3 and  ctcentralqtd_inarea = 2 and ctcentralqtd_cditem = 5220475
update QTDORIG_CTCENTRALIT set ctcentralqtd_qtd = -32 where ct_sq_especie = 3 and  ctcentralqtd_inarea = 1 and ctcentralqtd_cditem = 5220572

 
 ALTER TABLE QTDORIG_CTCENTRALIT ADD COLUMN ctcentralqtd_vl DECIMAL (14,2) NULL AFTER ctcentralqtd_qtd;
 ALTER TABLE QTDORIG_CTCENTRALIT ADD COLUMN ctcentralqtd_tpfonte char(1) NULL DEFAULT 'P' AFTER ctcentralqtd_vl;