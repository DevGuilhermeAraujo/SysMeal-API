<?php

namespace controller;

use service\AuthService;
use Exception;

class AuthController
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function login()
    {
        try {
            $body = json_decode(file_get_contents('php://input'), true);

            if (!isset($body['email']) || !isset($body['senha'])) {
                http_response_code(400);
                return ["erro" => "Campos usuário e senha são obrigatórios"];
            }

            $resultado = $this->authService->autenticar(
                $body['email'],
                $body['senha']
            );

            if (!$resultado) {
                http_response_code(401);
                return ["erro" => "Usuário ou senha incorretos"];
            }

            // 🔥 Aqui NÃO damos echo — apenas retornamos
            return $resultado;

        } catch (Exception $e) {
            http_response_code(500);
            return ["erro" => $e->getMessage()];
        }
    }
}
