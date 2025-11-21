<?php

namespace generic;

use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JWTAuth
{
    private string $key = "WL2APmv31BUQ3G4cLO1+GMoolPsexAdAte1lLVchXFiDZQVzCvLx7PbgpSc6WIikE0JeU7kubZ0dTay1ak+ZWw==";

    public function criarChave($dados)
    {
        $hora = time();
        $payload = [
            'iat' => $hora,
            'exp' => $hora + 180000,
            'uid' => $dados
        ];

        $jwt = JWT::encode($payload, $this->key, 'HS256');
        return $jwt;
    }

    public function verificar()
    {
        try {

            // 🔥 Lê headers de forma universal
            $headers = getallheaders();

            $authHeader =
                $headers['Authorization'] ??
                $headers['authorization'] ??
                $_SERVER['HTTP_AUTHORIZATION'] ??
                $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ??
                null;

            if (!$authHeader) {
                http_response_code(406);
                return false;
            }

            $token = str_replace('Bearer ', '', $authHeader);
            $decodificar = JWT::decode($token, new Key($this->key, 'HS256'));

            if (time() > $decodificar->exp) {
                http_response_code(408);
                return false;
            }

            return $decodificar;
        } catch (Exception $e) {
            http_response_code(401);
            return false;
        }
    }
}
