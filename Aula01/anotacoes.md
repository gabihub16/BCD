## Configuração do servidor educacional

O objetivo é simular um ambiente real de produção

```mermaid
graph LR 
A[Cliente] <--<b>Dados--> B[Servidor]
```
---
**Objetivo**:
- Experiencia real de mercado,
- Administração de recursos,
- Experiencia em servidores Linux.

## Servidor de arquivos 
SErvidor educacional para arquivos, assim não dependendo da rede externa.

```mermaid
graph TD
A[Servidor Senai \\10.87.36.10] --Arquivos--> B[Computador]
```

---
## Servidor de Desenvolvimento
- Cada aluno recebe o seu próprio acesso.
- Cada maquina recebe um endereço de IP diferente.

>**IP**: 192.168.10.22

|Recurso|Configuração|
|-------|------------|
|CPU|2 cores|
|RAM| 512 MB|
|DISCO|6 GB|
|SISTEMA OPERACIONAL| Ubuntu 26.04 LTS|
|ACESSO| SSH (Secure Shell)|


Dados de acesso
|Campo|Valor|
|-----|-----|
|IP do container| 192.168.10.22|
|Usuario|Root|
|Senha inicial:| aluno01|


Comando para visualizar recursos:
```bash
htop
```

Comando para alterar a senha:
```bash 
passwd
```
---

## Banco de Dados
- **Dados:** isoladas que não dizem muita coisa. 
Ex: Gabi, formula 1, volei.
- **Informação:** Dados estruturados. Ex: EU jogo volei e assisto formula 1.
- **Conhecimento:** O que podemos extrair a partir das informações. Ex: A Gabi gosta de formula 1 e volei.

```mermaid 
graph LR
A[Dado: Celular] --> B[Processamento] --> C[informação: O cliente precisa de um celular]
```
---

O fluxo normal de um banco de dados está representado a seguir:
```mermaid
graph LR
A[Usuario] --requisição--> B[Aplicação] --> C[(Banco de dados)] --> B --> A
```
>por qual razão, as empresas não salvam os dados em arquivos comuns?

```mermaid
graph TD 
A[Guardar dados] --> B[(Banco de dados)]
A[Guardar dados] --> C[Arquivos/planilhas]
B --> B1[Varios usuários ao mesmo tempo]
B --> B2[Backup e sincronização]
B --> B3[Consultas otimizadas e rápidas]
C --> C1[Um arquivo por vez]
C --> C2[Backup ineficiente]
```
---

## SGBD
Sistema Gerenciador de Banco de Dados 

> POSTGRESQL: SGBD OpenSource e muito completo 

Primeiro começamos a atualizando os pacotes:
```bash 
sudo apt update && upgrade 
``` 
para instalação do postgresql:
```bash
sudo apt install -y postgresql
```