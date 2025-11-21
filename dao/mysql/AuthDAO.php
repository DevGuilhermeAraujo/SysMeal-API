<?php

namespace dao\mysql;

use dao\IAuthDAO;
use generic\MysqlSingleton;
use PDOException;
use Exception;

class AuthDAO implements IAuthDAO
{
    private $db;

    public function __construct()
    {
        $this->db = MysqlSingleton::getInstance();
    }

    public function autenticar($email, $senha)
    {
        $sql = "SELECT * FROM usuarios WHERE email = ?";

        try {
            $result = $this->db->executar($sql, [$email]);

            if (empty($result)) {
                return null;
            }

            $user = $result[0];

            // Valida senha
            if (!password_verify($senha, $user['senha'])) {
                return null;
            }

            return $user;

        } catch (PDOException $e) {
            throw new Exception("Erro ao autenticar usuário.");
        }
    }
}
