# Sistema de Usuários e Autenticação em PHP

Projeto desenvolvido para a disciplina Design Patterns & Clean Code, seguindo PSR-12, KISS e DRY.  

O sistema simula cadastro, login e reset de senha de usuários utilizando PHP Orientado a Objetos.

Não utiliza banco de dados, os usuários são armazenados em arrays.


## Funcionalidades

- Cadastro de usuário
  - Valida e-mail válido
  - Valida senha forte (mín. 8 caracteres, pelo menos 1 número e 1 letra maiúscula)
  - Não permite e-mails duplicados
  - Senha armazenada com `password_hash`

- Login
  - Verifica e-mail e senha fornecidos
  - Autentica senha com `password_verify`

- Reset de senha
  - Atualiza senha de usuário existente
  - Aplica novamente as regras de senha forte
  - Substitui senha com `password_hash`

- Funções adicionais
  - Listar usuários cadastrados
  - Excluir usuário do sistema

## Estrutura de Pastas

`/index.php`<br>
`/src/User.php` <br>
`/src/UserManager.php`<br>
`/src/Validator.php`<br>

## Pré-requisitos

- PHP 8+ instalado  
- Servidor local (XAMPP ou embutido do PHP)

## Como executar

1. Clone ou baixe o projeto.
2. Coloque a pasta do projeto no diretório do servidor local (por exemplo, `htdocs` no XAMPP).
3. Inicie o servidor Apache.
4. Acesse no navegador: https://localhost/userauth/index.php

## Casos de Uso:

### Caso 1 — Cadastro válido
- **Entrada:** nome `Maria Oliveira`, email `maria@email.com`, senha `Senha123`  

- **Resultado esperado:** `Usuário cadastrado com sucesso`

### Caso 2 — Cadastro com e-mail inválido
- **Entrada:** nome `Pedro`, email `pedro@@email`, senha `Senha123`  

- **Resultado esperado:** `Insira um formato de e-mail válido`

### Caso 3 — Tentativa de login com senha errada
- **Entrada:** email `joao@unimar.br`, senha `Errada123`  

- **Resultado esperado:** `Credenciais inválidas`

### Caso 4 — Reset de senha válido
- **Entrada:** id `1`, nova senha `NovaSenha1`

- **Resultado esperado:** `Senha alterada com sucesso`

### Caso 5 — Cadastro de usuário com e-mail duplicado
- **Entrada:** email `joao@unimar.br`  

- **Resultado esperado:** `E-mail já está em uso`

### Caso 6 — Deletando usuário cadastrado
- **Entrada:** chamada na função de `deletar usuário` passando o `ID 2`

- **Resultado esperado:** mensagem `Usuário excluído com sucesso`

### Caso 7 — Retornando lista de usuários vazia
- **Entrada:** lista de usuários como um `array vazio`

- **Resultado esperado:** mensagem `Nenhum usuário encontrado`

## Limitações

- Usuários são armazenados apenas em memória (arrays).  
- Dados não persistem após reiniciar a aplicação.  
- Não há interface de login ou formulários - os testes são feitos via chamadas diretas no `index.php`.

---

<div align=center>Projeto desenvolvido por
<div align=center>Vinicius Gualtieri Moraes - RA 2002601
<div align=center>Matheus Thierry Santos da Silva - RA 1999010
