<?php

require_once (__Dir__.'/vendor/autoload.php');

use Mrmzn\Lb9\PasswordVal;

$password = readline("Введите пароль для проверки: ");

if (PasswordVal::validate($password)) {
  echo "\nПароль соответствует требованиям.\n";
} else {
  echo "Пароль не соответствует требованиям.\n";
}