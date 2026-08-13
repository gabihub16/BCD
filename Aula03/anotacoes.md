## Aula 02
Para apagar um Banco de Dados utlizar o comando:

```sql
DROP DATABASE nome_do_database;
```
>não esquecer do ;

---

**Modelagem do Banco de Dados**

```mermaid
erDiagram
    PRODUTOS{
        int id PK "Gerado automaticamente"
        varchar nome "armazena o nome do produto"
        numeric valor "Preço do produto em R$"
        int estoque "Irá armazenar a quantidade de produtos no estoque"
    }
```

Após modelar, iremos executar as etapas de criação e inserção de dados.

--- 
Para criar a primeira tabela, usamos  os comandos:
```sql
CREATE TABLE produtos(
    id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    valor NUMERIC(10,2) NOT NULL,
    estoque INT NOT NULL DEFAULT 0 
);
```

Para consultar todos elementos da tabela usar o comando:
```sql
SELECT * FROM produtos;
```


Para rodar usar: 
**f5** ou **fn + f5** 


Para inserir os dados na tabela usar o comando:
```sql
INSERT INTO produtos(nome,valor,estoque)
VALUES('caneta','1.50','100');
```
---
>**Criação do DATABASE no servidor:**
>![alt text](image.png)


>**Criação da tabela:**
>![alt text](image-1.png)


>**Verificando os elementos da tabela:**
>![alt text](image-3.png)
>![alt text](image-4.png)



>**Inserindo dados na tabela:**
>
>**Primeira:**
>![alt text](image-6.png)
>
>**Segunda:**
>![alt text](image-7.png)
>
>**Terceira:**
>![alt text](image-8.png)
>
>**Quarta:**
>![alt text](image-10.png)
>
>**Quinta:**
>![alt text](image-11.png)
>
>**Sexta:**
>![alt text](image-12.png)
>
>**Sétima:**
>![alt text](image-13.png)
>
>**Oitava:**
>![alt text](image-14.png)
>
>**Nona:**
>![alt text](image-15.png)
>
>**Décima:**
>![alt text](image-16.png)



>**🏁 TABELA FINAL 🏁**
>![alt text](image-5.png)