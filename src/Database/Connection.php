<?php
declare(strict_types=1);

namespace Kundiama\Database;

use PDO;
use PDOException;
use RuntimeException;

final class Connection{
    private static ?PDO $instance = null;

    /**
     * Obter a ligação com a base de dados
     */

    public static function getInstance(array $config): PDO{
        if(self::$instance instanceof PDO){
            return self::$instance;
        }

        if(($config['connection'] ?? 'mysql') !== 'mysql'){
            throw new RuntimeException('Tipo de conexão não suportada');
        }

        $host = $config['host'];
        $port = $config['port'];
        $database = $config['database'];
        $charset = $config['charset'];

        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $host,
            $port,
            $database,
            $charset
        );

        try{
            self::$instance = new PDO(
                $dsn,
                $config['username'],
                $config['password'],

                [
                    PDO::ATTR_ERRMODE =>
                    PDO:: ERRMODE_EXCEPTION,

                    PDO::ATTR_DEFAULT_FETCH_MODE =>
                    PDO::FETCH_ASSOC,

                    PDO::ATTR_EMULATE_PREPARES => false,

                    PDO::ATTR_PERSISTENT => false,
                ]
            );

            return self::$instance;
        }catch(PDOException $exception){
             throw new RuntimeException('Não foi possível estabelecer a ligação com a base de dados.', 0, $exception);
        }

    }
}