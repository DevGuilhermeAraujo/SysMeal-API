<?php

namespace controller;

use Exception;
use service\DoadorService;

class DoadorController
{
    private DoadorService $doadorService;

    public function __construct()
    {
        $this->doadorService = new DoadorService();
        header('Content-Type: application/json; charset=utf-8');
    }

    // Rota padrão -> listar
    public function index()
    {
        return $this->listar();
    }

    // LISTAR TODOS
    public function listar()
    {
        try {
            $doadores = $this->doadorService->listarTodos();
            return $this->json(true, "Lista de doadores obtida com sucesso", $doadores);
        } catch (Exception $e) {
            return $this->json(false, $e->getMessage());
        }
    }

    public function criar()
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                return $this->json(false, "Método inválido. Use POST.");
            }

            $dados = json_decode(file_get_contents("php://input"), true) ?? $_POST;
            $doador = $this->doadorService->criarDoador($dados);

            // CONVERTE MODEL → ARRAY
            return $this->json(true, "Doador criado com sucesso", $doador->toArray());
        } catch (Exception $e) {
            return $this->json(false, $e->getMessage());
        }
    }

    public function ver()
    {
        try {
            $id = $this->getId();
            $doador = $this->doadorService->buscarPorId($id);

            return $this->json(true, "Doador encontrado", $doador->toArray());
        } catch (Exception $e) {
            return $this->json(false, $e->getMessage());
        }
    }

    public function atualizar()
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'PUT' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                return $this->json(false, "Método inválido. Use PUT.");
            }

            $id = $this->getId();
            $dados = json_decode(file_get_contents("php://input"), true) ?? $_POST;

            $doador = $this->doadorService->atualizarDoador($id, $dados);

            return $this->json(true, "Doador atualizado com sucesso", $doador->toArray());
        } catch (Exception $e) {
            return $this->json(false, $e->getMessage());
        }
    }

    // EXCLUIR
    public function excluir()
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
                http_response_code(405);
                return $this->json(false, "Método inválido. Use DELETE.");
            }

            $id = $this->getId();
            $this->doadorService->excluirDoador($id);

            return $this->json(true, "Doador excluído com sucesso");
        } catch (Exception $e) {
            return $this->json(false, $e->getMessage());
        }
    }

    // MÉTODO AUXILIAR PARA PEGAR ID NAS ROTAS
    private function getId()
    {
        if (isset($_GET['id']) && is_numeric($_GET['id'])) {
            return (int) $_GET['id'];
        }

        if (isset($_GET['param'])) {
            $parts = explode('/', $_GET['param']);
            if (isset($parts[2]) && is_numeric($parts[2])) {
                return (int) $parts[2];
            }
        }

        throw new Exception("ID não fornecido ou inválido");
    }

    // PATCH - Atualização parcial
    public function patch()
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'PATCH') {
                http_response_code(405);
                return $this->json(false, "Método inválido. Use PATCH.");
            }

            $id = $this->getId();
            $dados = json_decode(file_get_contents("php://input"), true) ?? $_POST;

            $doador = $this->doadorService->patchDoador($id, $dados);

            return $this->json(true, "Doador atualizado parcialmente com sucesso", $doador->toArray());
        } catch (Exception $e) {
            return $this->json(false, $e->getMessage());
        }
    }

    private function json(bool $status, string $mensagem, $dados = null)
    {
        return [
            "status" => $status,
            "mensagem" => $mensagem,
            "dados" => $dados
        ];
    }
}
