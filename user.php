<?php

class User
{
    public $email = "";
    public $password = "";
    public $password_hash = "";
    public $token = "";
    public $authenticated = false;

    public $id = null;
    public $is_active = 0;

    private $connection;


    public function __construct($connection, $email, $password)
    {
        $this->email = mysqli_real_escape_string($connection, $email);

        $this->password = $password;

        $this->token = bin2hex(random_bytes(32));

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
            (email, password, token, is_active)

            VALUES
            ('{$this->email}',
             '{$this->password_hash}',
             '{$this->token}', 0)
        ";

        $sqlQuery = $this->connection->query($sql);

        if (!$sqlQuery)
        {
            die(
                'MySQL query failed: ' .
                mysqli_error($this->connection)
            );
        }
    }


    public function authenticate()
    {
        $this->authenticated = false;

        $sql = "
            SELECT id, email, password, token, is_active
            FROM users
            WHERE email = '{$this->email}'
        ";

        $result = $this->connection->query($sql);

        if (!$result)
        {
            die(
                'MySQL query failed: ' .
                mysqli_error($this->connection)
            );
        }

        if ($result->num_rows === 1)
        {
            $row = $result->fetch_assoc();

            if (
                password_verify(
                    $this->password,
                    $row['password']
                )
            )
            {
                $this->authenticated = true;

                $this->id = $row['id'];

                $this->email = $row['email'];

                $this->token = $row['token'];

                $this->is_active = $row['is_active'];
            }
        }
    }


    public function is_logged_in()
    {
        return $this->authenticated;
    }
}