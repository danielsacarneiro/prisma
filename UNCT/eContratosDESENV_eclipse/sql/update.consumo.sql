select * from contrato_item_consumo
where ctcons_vlpercglosa > 0


update contrato_item_consumo
set ctcons_vlpercglosa = 20
where ctcons_vlpercglosa > 0


order by ct_exercicio, ct_numero, ct_tipo, ct_cd_especie, ctcons_sq
group by 

-- ctcons_sq =1 
  ctevent_sqlote = 1
and ctevent_cditem = 5220467
and ctevent_sq = 1
and ctevent_tp = 6
and ct_exercicio = 2022
and  ct_numero = 27
and ct_tipo = 'P'
and ct_cd_especie = 'CM'
and ct_sq_especie = 1

and ctcons_inarea <> ctevent_sqlote

group by ctcons_inarea



update contrato_item_consumo
set ctevent_sqlote = ctcons_inarea
, ctevent_sq =1 
, ctevent_tp = 6
, ct_cd_especie = 'CM'
, ct_sq_especie = 1
and ctcons_inarea <> ctevent_sqlote




