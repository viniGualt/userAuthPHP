<?php

require_once("./src/UserManager.php");

$userManager = new UserManager();

echo "<style> body { font-family: 'Arial', sans-serif; font-size: 16px; line-height: 30px; } .color { color: #2c8996ff } </style>";

echo "<h4>Caso 1 — Cadastro válido:</h4>";
echo "<b>Entrada:</b> nome <b class=color>Maria Oliveira</b>, email <b class=color>maria@email.com</b>, senha <b class=color>Senha123</b>" . "<br>";
echo "<b>Saída: </b>" . $userManager->createUser("Maria Oliveira", "maria@email.com", "Senha123") . "<br>";

echo "<h4>Caso 2 — Cadastro com e-mail inválido</h4>";
echo "<b>Entrada:</b> nome <b class=color>Pedro</b>, email <b class=color>pedro@@email</b>, senha <b class=color>Senha123</b>" . "<br>";
echo "<b>Saída: </b>" . $userManager->createUser("Pedro", "pedro@@email", "Senha123") . "<br>";

echo "<h4>Caso 3 — Tentativa de login com senha errada</h4>";
echo "<b>Entrada:</b> Entrada: nome <b class=color>Pedro</b>, email <b class=color>pedro@@email</b>, senha <b class=color>Senha123</b>" . "<br>";
echo "<b>Saída: </b>" . $userManager->login("joao@unimar.br", "Errada123") . "<br>";

echo "<h4>Caso 4 — Reset de senha válido</h4>";
echo "<b>Entrada:</b> id <b class=color>1</b>, nova senha <b class=color>NovaSenha1</b>." . "<br>";
echo "<b>Saída: </b>" . $userManager->resetPassword(1, "NovaSenha1") . "<br>";

echo "<h4>Caso 5 — Cadastro de usuário com e-mail duplicado</h4>";
echo "<b>Entrada:</b> email já existente no array - joao@unimar.br" . "<br>"; 
echo "<b>Saída: </b>" . $userManager->createUser("Teste", "joao@unimar.br", "Senha12345") . "<br>";

echo "<h4>Caso 6 — Deletar o usuário de ID 2</h4>";
echo "<p><b>1º Lista de usuários cadastrados:</b></p>";
echo $userManager->listUsers();
echo "<p><b>Deletando usuário de ID 2:</b></p>";
echo $userManager->deleteUser(2);

echo "<p><b>2º Lista de usuários cadastrados:</b></p>";
echo $userManager->listUsers();

echo "<h4>Caso 7 — Apresentar lista de usuários vazia</h4>";

echo $userManager->deleteUser(1) . "<br>";
echo $userManager->deleteUser(3) . "<br>";
echo $userManager->deleteUser(4) . "<br>";

echo "<p><b>Lista de usuários cadastrados:</b></p>";
echo $userManager->listUsers();
