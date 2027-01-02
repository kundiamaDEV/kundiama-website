<?php
    declare(strict_types=1);

    namespace Kundiama\Core;

    use RuntimeException;

    final class Env{
        private static bool $loaded = false;

        /**
         * Carrega as variáveis do ficheiro .env
         */

        public static function load(string $path): void {
            if(self::$loaded){
                return;
            }

            if(!is_file($path)|| !is_readable($path)){
                throw new RuntimeException('Ficheiro .env não encontrado ou sem permissão de leitura!');
            }

            $lines = file($path, FILE_IGNORE_NEW_LINES);

            if($lines === false){
                throw new RuntimeException('Não foi possível ler o ficheiro .env');
            }

            foreach($lines as $lineNumber =>$line){
                $line = trim($line);

                if($line === '' || str_starts_with($line,'#')){
                    continue;
                }

                if(!str_contains($line,'=')){
                    throw new RuntimeException('Formato inválido no .env, linha'.($lineNumber+1));
                }

                [$key, $value] = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);

                if(!preg_match('/^[A-Z][A-Z0-9_]*$/', $key)){
                    throw new RuntimeException('NOME DA VARIÁVEL INVÁLIDO NO .ENV, linha'.($lineNumber+1));
                }

                if(strlen($value)>=2 && ($value[0]==='"' && str_ends_with($value,'"'))|| ($value[0]==="'" && str_ends_with($value,"'"))){
                    $value=substr($value, 1, -1);
                }

                $_ENV[$key] = $value;
                $_SERVER[$key] = $value;

                putenv($key .'='.$value);
            }

            self::$loaded = true;
        }

        /**
         * Obtem uma variável dee ambiente
         */
        public static function get(
            string $key,
            ?string $default=null): 
            ?string{
                return $_ENV[$key] ?? $default;
            }

            /**
         * Obtem a variável obrigatória
         */
        public static function require(string $key): string{
                $value = self::get($key);

                if($value === null || $value=== ''){
                    throw new RuntimeException('Variável obrigatória não configurada: '.$key);
                }

                return $value;
            }
    }