## Aula 02
Para verificar o status e as demais informações do banco de dados, utilizamos o comando:

```bash
pg_lsclusters
```

![alt text](image.png)

---

Para acesso via root sem senha (SOCKET LOCAL) utilizamos o comando:

```bash 
sudo -u postgre psql
```
>Com esse comando, não preciso mostrar quem o meu usuário é, o Linux já faz a autenticação 

>`\q` retorna ao usuário anterior (\quit)

```sql
ALTER USER postgres PASSWORD 'senha';
```
 
 Apo´s a alteração da senha, o acesso, via localhost (Socket Externo), é feito através do comando:

```bash
sudo psql -h 127.0.0.1 -U postgres
``` 

---

Configurações iniciais do POSTGRES:
- Para habilitar conexões externas, de outros IPs, foi necessario as seguintes etapas:
1. Navegar até a pasta do POSTGRESQL (`/etc/postgres/18/main`).

2. Editar o arquivo `postgresql.conf` atraves do comando:
```bash
sudo nano postegresql.conf
```

3. Editar a linha listen_andresses = '*';

4. Editar o arquivo pg_hba.conf.

5. Nas ultimas, linhas adicionais as seguintes configurações:

![alt text](image-1.png)

---
**Criação do Banco De Dados**
```mermaid
graph TD 
A[(Banco de dados)]
```
Para criar o Banco de Dados, utilizamos o comando:

```sql
CREATE DATABASE cidades;
```

Para verificar os bancos existentes:
```sql
\l
```

Para conectar o DATABASE no VScode:

1. Utilizar o comando:
```sql 
sudo systemctl restart postgresql
```
2. Instalar a extensão POSTGRESQL;
 
3. Entrar na extensão POSTGRESQL;

4. Add connection;

5. Digita o IP do servidor;

6. Colocar o usuário (postgres);

7. Digite a senha;

8. Colocar a porta (5432);

9. Usar conexão Standard;

10. Escolher o Banco de Dados.