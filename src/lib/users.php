<?php

enum sqli_error_code: int {
 case duplicate_entry = 1062;
}

function user_create(string $username, string $password): mysqli_result {
 try{
    $mysql = new mysqli(getenv("DB_HOST"), getenv("MYSQL_USER"), getenv("MYSQL_PASSWORD"), getenv("MYSQL_DATABASE"));
    $hashed_pass = password_hash($password, PASSWORD_DEFAULT);

    return $mysql->execute_query('INSERT INTO Users (name, password_hash) VALUES (?, ?)', [$usernamm , $password_hash]);
 catch(mysqli_sql_exception $exception) {
    $errcode = $exception->getCode();

    if($errcode == sqli_error_code::duplicate_entry)  {
      echo "<p>Duplicate Entry please enter a different Username";
      die;
    }
    throw $exception;

 }
}

