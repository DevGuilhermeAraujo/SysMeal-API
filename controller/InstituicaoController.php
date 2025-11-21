<?php

namespace controller;

use Exception;
use service\InstituicaoService;

class InstituicaoController
{
    private InstituicaoService $instituicaoService;

    public function __construct()
    {
        $this->instituicaoService = new InstituicaoService();
        header('Content-Type: application/json; charset=utf-8');
    }

    // Rota padrão
    public function index()
    {
        return $this->listar();
    }

    // LISTAR TODAS
    public function listar()
    {
        try {
            $instituicoes = $this->instituicaoService->listarTodos();
            return $this->json(true, "Lista de instituições obtida com sucesso", $instituicoes);
        } catch (Exception $e) {
            return $this->json(false, $e->getMessage());
        }
    }

    // CRIAR
    public function criar()
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                return $this->json(false, "Método inválido. Use POST.");
            }

            $dados = json_decode(file_get_contents("php://input"), true) ?? $_POST;

            $instituicao = $this->instituicaoService->criarInstituicao($dados);

            return $this->json(true, "Instituição criada com sucesso", $instituicao);
        } catch (Exception $e) {
            return $this->json(false, $e->getMessage());
        }
    }

    // VER UMA INSTITUIÇÃO
    public function ver()
    {
        try {
            $id = $this->getId();
            $instituicao = $this->instituicaoService->buscarPorId($id);

            return $this->json(true, "Instituição encontrada", $instituicao->toArray());
        } catch (Exception $e) {
            return $this->json(false, $e->getMessage());
        }
    }

    // ATUALIZAR UMA INSTITUIÇÃO
    public function atualizar()
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'PUT' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                return $this->json(false, "Método inválido. Use PUT.");
            }

            $id = $this->getId();
            $dados = json_decode(file_get_contents("php://input"), true) ?? $_POST;

            $instituicao = $this->instituicaoService->atualizarInstituicao($id, $dados);

            return $this->json(true, "Instituição atualizada com sucesso", $instituicao);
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
            $this->instituicaoService->excluirInstituicao($id);

            return $this->json(true, "Instituição excluída com sucesso");
        } catch (Exception $e) {
            return $this->json(false, $e->getMessage());
        }
    }

    // MÉTODO PARA OBTER O ID DA ROTA
    private function getId()
    {
        // Suporta ...?id=9
        if (isset($_GET['id']) && is_numeric($_GET['id'])) {
            return (int) $_GET['id'];
        }

        // Suporta /instituicao/ver/9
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

            $instituicao = $this->instituicaoService->patchInstituicao($id, $dados);

            return $this->json(true, "Instituição atualizada parcialmente com sucesso", $instituicao->toArray());
        } catch (Exception $e) {
            return $this->json(false, $e->getMessage());
        }
    }

    // PADRÃO JSON
    private function json(bool $status, string $mensagem, $dados = null)
    {
        echo json_encode([
            "status" => $status,
            "mensagem" => $mensagem,
            "dados" => $dados
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }
}
