# Controle de peças do almoxarifado

API REST em PHP com PDO e PostgreSQL. Os campos da peça são `nome`, `categoria`,
`fornecedor`, `quantidade` e `preco_unitario`; o banco gera o `id`.

## Banco de dados

Execute `banco.sql` conectado ao PostgreSQL. Em seguida, conecte-se ao banco
`almoxarifado` e execute `tabela.sql`.

Por padrão, a conexão usa `localhost:5432`, usuário `postgres` e senha vazia.
Configure `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` e `DB_PASSWORD` no ambiente
se as credenciais forem diferentes.

## Iniciar e testar a API

Na pasta desta atividade, inicie o servidor PHP:

```powershell
php -S localhost:8000
```

O endpoint é `http://localhost:8000/pecas.php`. Envie e receba JSON:

- `POST /pecas.php`: envia os cinco campos obrigatórios para cadastrar uma peça.
- `GET /pecas.php`: lista todas as peças.
- `PUT /pecas.php?id=1`: envia os cinco campos para atualizar a peça indicada.
- `DELETE /pecas.php?id=1`: exclui a peça indicada.

Categorias aceitas: `eletrica`, `mecanica` e `hidraulica`. A quantidade deve
ser um inteiro não negativo e o preço unitário deve ser maior que zero. A API
valida os campos e responde com JSON e códigos HTTP apropriados.

## Cadastrar dados de exemplo

Com o servidor em execução e o banco conectado, abra outro terminal nesta pasta
e rode:

```powershell
php cadastrar_pecas.php
```

O script envia 12 requisições `POST` ao endpoint da própria API (quatro peças
por categoria). Para usar outra URL, configure `ALMOXARIFADO_API_URL`.

As seis consultas de análise solicitadas estão em `consultas.sql`.
