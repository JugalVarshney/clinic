<!--clinic/app/config/database.php-->
<?php
require_once 'config.php';

class Database extends PDO
{
    public function __construct()
    {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        parent::__construct($dsn, DB_USER, DB_PASS, $options);
    }
    public function getConnection()
    {
        return $this;
    }

    public function escape($value)
    {
        return $this->quote($value);
    }
}
?>
