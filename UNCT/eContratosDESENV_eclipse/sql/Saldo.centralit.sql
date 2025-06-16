select sum(VALORFINAL) from
(
select QTDORIG_CTCENTRALIT.*, (CASE WHEN ctcentralqtd_cditem = 5220572 THEN 155.4000 ELSE ctitem_vlunitario END) AS VL_UNIT, ((CASE WHEN ctcentralqtd_cditem = 5220572 THEN 155.4000 ELSE ctitem_vlunitario END)*ctcentralqtd_qtd) AS VALORFINAL
-- select QTDORIG_CTCENTRALIT.*, A.ctitem_vlunitario , (A.ctitem_vlunitario*ctcentralqtd_qtd) AS VALORFINAL
from QTDORIG_CTCENTRALIT
left join (
select * from contratoev_item
where 
ct_exercicio = 2022
and ct_numero = 27
and ct_tipo = 'P'
and ct_cd_especie = 'AP'
and ct_sq_especie = 4
and ctevent_sq = 4
) A 
ON A.ctevent_cditem = QTDORIG_CTCENTRALIT.ctcentralqtd_cditem 
AND A.ctevent_sqlote = QTDORIG_CTCENTRALIT.ctcentralqtd_inarea 
AND A.ct_exercicio = QTDORIG_CTCENTRALIT.ct_exercicio 
AND A.ct_numero = QTDORIG_CTCENTRALIT.ct_numero 
AND A.ct_tipo = QTDORIG_CTCENTRALIT.ct_tipo
where 
QTDORIG_CTCENTRALIT.ct_exercicio = 2022
and QTDORIG_CTCENTRALIT.ct_numero = 27
and QTDORIG_CTCENTRALIT.ct_tipo = 'P'
and QTDORIG_CTCENTRALIT.ct_cd_especie in ('AP', 'TA')
) b



