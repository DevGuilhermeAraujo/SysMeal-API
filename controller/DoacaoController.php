<?php

namespace controller;

use Exception;
use service\DoacaoService;

class DoacaoController
{
    private DoacaoService $doacaoService;

    public function __construct()
    {
        $this->doacaoService = new DoacaoService();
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
            $doacoes = $this->doacaoService->listarTodos();
            return $this->json(true, "Lista de doações obtida com sucesso", $doacoes);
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
            $doacao = $this->doacaoService->criarDoacao($dados);

            return $this->json(true, "Doação criada com sucesso", $doacao);
        } catch (Exception $e) {
            return $this->json(false, $e->getMessage());
        }
    }

    // BUSCAR POR ID
    public function ver()
    {
        try {
            $id = $this->getId();
            $doacao = $this->doacaoService->buscarPorId($id);

            return $this->json(true, "Doação encontrada", $doacao);
        } catch (Exception $e) {
            return $this->json(false, $e->getMessage());
        }
    }

    // ATUALIZAR
    public function atualizar()
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'PUT' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                return $this->json(false, "Método inválido. Use PUT ou POST.");
            }

            $id = $this->getId();
            $dados = json_decode(file_get_contents("php://input"), true) ?? $_POST;
            $doacao = $this->doacaoService->atualizarDoacao($id, $dados);

            return $this->json(true, "Doação atualizada com sucesso", $doacao);
        } catch (Exception $e) {
            return $this->json(false, $e->getMessage());
        }
    }

    // PATCH - atualização parcial
    public function patch()
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'PATCH') {
                http_response_code(405);
                return $this->json(false, "Método inválido. Use PATCH.");
            }

            $id = $this->getId();
            $dados = json_decode(file_get_contents("php://input"), true) ?? $_POST;
            $doacao = $this->doacaoService->patchDoacao($id, $dados);

            return $this->json(true, "Doação atualizada parcialmente com sucesso", $doacao);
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
            $this->doacaoService->excluirDoacao($id);

            return $this->json(true, "Doação excluída com sucesso");
        } catch (Exception $e) {
            return $this->json(false, $e->getMessage());
        }
    }

    // SOLICITAR DOAÇÃO PARA INSTITUIÇÃO
    public function solicitar()
    {
        try {
            $id = $this->getId();
            $instituicoes = (new \service\InstituicaoService())->listarTodos();
            $doacao = $this->doacaoService->buscarPorId($id);

            return $this->json(true, "Informações obtidas com sucesso", [
                "doacao" => $doacao,
                "instituicoes" => $instituicoes
            ]);
        } catch (Exception $e) {
            return $this->json(false, $e->getMessage());
        }
    }

    // CONFIRMAR SOLICITAÇÃO
    public function confirmarSolicitacao()
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                return $this->json(false, "Método inválido. Use POST.");
            }

            $id = $this->getId();
            $dados = json_decode(file_get_contents("php://input"), true) ?? $_POST;
            $instituicaoId = $dados['instituicao_id'] ?? null;

            if (!$instituicaoId) {
                throw new Exception("instituicao_id é obrigatório");
            }

            $this->doacaoService->solicitarDoacao($id, $instituicaoId);

            return $this->json(true, "Solicitação realizada com sucesso!");
        } catch (Exception $e) {
            return $this->json(false, $e->getMessage());
        }
    }

    // MÉTODO AUXILIAR PARA PEGAR ID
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

    // JSON padronizado
    private function json(bool $status, string $mensagem, $dados = null)
    {
        return [
            "status" => $status,
            "mensagem" => $mensagem,
            "dados" => $dados
        ];
    }
}
