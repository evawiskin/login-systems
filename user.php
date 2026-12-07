<?php

class User
{
    public $username = "";
    public $password = "";
    public $password_hash = "";
    public $token = "";

    private $connection;

    public function __construct($connection, $username, $password)
    {
        $this->username = mysqli_real_escape_string($connection, $username);
        $this->password = mysqli_real_escape_string($connection, $password);

        $this->token = md5(rand() . time());

        $this->password_hash = password_hash(
            $password,
            PASSWORD_BCRYPT
        );

        $this->connection = $connection;
    }

    public function insert()
    {
        $sql = "
            INSERT INTO users
            (
                username,
                password,
                token,
                is_active
            )
            VALUES
            (
                '{$this->username}',
                '{$this->password_hash}',
                '{$this->token}',
                0
            )
        ";

        $sqlQuery = $this->connection->query($sql);

        if (!$sqlQuery)
        {
            die(
                "MySQL query failed: " .
                mysqli_error($this->connection)
            );
        }
    }
}