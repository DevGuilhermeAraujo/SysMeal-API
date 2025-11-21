<?php

namespace service;

use dao\mysql\AuthDAO;
use generic\JWTAuth;
use stdClass;
use Exception;

class AuthService
{
    private AuthDAO $authDAO;

    public function __construct()
    {
        $this->authDAO = new AuthDAO();
    }
    
    public function autenticar($email, $senha)
    {
        try {
            $user = $this->authDAO->autenticar($email, $senha);

            if (!$user) {
                throw new Exception("Usuário ou senha incorretos");
            }

            // Prepara payload JWT
            $payload = new stdClass();
            $payload->id = $user['id'];
            $payload->nome = $user['nome'];
            $payload->email = $user['email'];
            $payload->permissao = $user['permissao'] ?? null;

            // Gera token
            $jwt = new JWTAuth();
            $token = $jwt->criarChave($payload);

            return [
                "token" => $token,
                "usuario" => $payload
            ];

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
