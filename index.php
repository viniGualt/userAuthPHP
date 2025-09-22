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
