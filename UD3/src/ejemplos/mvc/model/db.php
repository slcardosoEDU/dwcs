<?php
class Db
{

    private const DSN = "mysql:host=db; dbname=desarrollo";
    private const USER = "usuario";
    private const PASS = "abc1234";
    
    function getConnection()
    {
        $pdo = new PDO(self::DSN, self::USER, self::PASS);
        return $pdo;
    }
}
