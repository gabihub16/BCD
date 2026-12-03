-- Unidades existentes no almoxarifado
SELECT SUM(quantidade) AS total_unidades
FROM pecas;

-- Valor total do estoque: quantidade de cada peça multiplicada pelo preço unitário
SELECT SUM(quantidade * preco_unitario) AS valor_total_estoque
FROM pecas;

-- Maior preço unitário
SELECT MAX(preco_unitario) AS maior_preco_unitario
FROM pecas;

-- Menor preço unitário
SELECT MIN(preco_unitario) AS menor_preco_unitario
FROM pecas;

-- Preço unitário médio arredondado para duas casas decimais
SELECT ROUND(AVG(preco_unitario), 2) AS preco_medio_unitario
FROM pecas;

-- Valor total em estoque apenas para peças elétricas
SELECT SUM(quantidade * preco_unitario) AS valor_estoque_eletrico
FROM pecas
WHERE categoria = 'eletrica';
