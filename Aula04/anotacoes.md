## UPDATE E DELETE
O comando UPDATE e DELETE atinge todas as linhas. Logo, não pode ser realizado sem `WHERE`!
Fluxo, sempre:

```mermaid
flowchart LR
A[SELECT com o WHERE] --> B{Retornou só a linha certa?} 
B --Não -->A
B--Sim-->C["Update ou Delete com o mesmo WHERE"]
C --> D[SELECT novamente para conferir!]
```

---
Executando o comando **UPDATE**:
```sql
UPDATE produtos
SET valor = 5
WHERE id=1;
``` 

---
Executando o comando **DELETE**:
```sql
UPDATE produtos 
SET valor = 10
WHERE id = 2;
```
---
Cuidado! Não existe `CTRL+Z` caso você apague ou atualize tudo! 

---
## TABELA 
Criando o DATABASE

![alt text](image.png)

Criando a tabela
![alt text](image-1.png)


Inserindo dados a tabela
![alt text](image-2.png)

Organizando a tabela 
![alt text](image-3.png)

atualizando dados da tabela
![alt text](image-4.png)

deletando dados da tabela 
![alt text](image-5.png)