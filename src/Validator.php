<?php

class Validator
{
    public static function validatePassword($password)
    {
        if (strlen($password) < 8) {
            return "Sua senha deve conter ao menos 8 digitos";
        } elseif (!preg_match("#[0-9]+#", $password)) {
            return "Sua senha deve conter ao menos um número";
        } elseif (!preg_match("#[A-Z]+#", $password)) {
            return "Sua senha deve conter ao menos uma letra maiúscula";
        }

        return 'success';
    }

    public static function validateEmail($email)
    {
        if (empty($email)) {
            return "Insira seu e-mail";
        } elseif (!preg_match("/([\w\-]+\@[\w\-]+\.[\w\-]+)/", $email)) {
            return "Insira um formato de e-mail válido";
        }

        return 'success';
    }
}
