<?php

namespace service;

use Exception;
use dao\mysql\DoacaoDAO;
use model\Doacao;

class DoacaoService
{
    private DoacaoDAO $doacaoDAO;

    public function __construct()
    {
        $this->doacaoDAO = new DoacaoDAO();
    }

    public function criarDoacao(array $dados)
    {
        try {
            if (empty($dados['descricao'])) {
                throw new Exception("Descrição é obrigatória");
            }

            if (empty($dados['doador_id'])) {
                throw new Exception("Doador é obrigatório");
            }

            $doacao = new Doacao(
                null,
                $dados['doador_id'],
                $dados['instituicao_id'] ?? null,
                $dados['descricao'],
                $dados['data_doacao'] ?? date('Y-m-d')
            );

            $validacao = $doacao->isValid();
            if ($validacao !== true) {
                throw new Exception("Dados inválidos: " . implode(", ", $validacao));
            }

            $idGerado = $this->doacaoDAO->create($doacao);

            return $this->buscarPorId($idGerado);

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function listarTodos()
    {
        try {
            $lista = $this->doacaoDAO->findAll();

            return array_map(fn($d) => $d->toArray(), $lista);

        } catch (Exception $e) {
            throw new Exception("Erro ao listar doações");
        }
    }

    public function buscarPorId($id)
    {
        try {
            if (empty($id) || !is_numeric($id)) {
                throw new Exception("ID inválido");
            }

            $doacao = $this->doacaoDAO->findById($id);

            if (!$doacao) {
                throw new Exception("Doação não encontrada");
            }

            return $doacao;

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function atualizarDoacao($id, array $dados)
    {
        try {
            $doacao = $this->buscarPorId($id);

            if (!empty($dados['descricao'])) {
                $doacao->setDescricao($dados['descricao']);
            }

            if (!empty($dados['data_doacao'])) {
                $doacao->setDataDoacao($dados['data_doacao']);
            }

            if (!empty($dados['instituicao_id'])) {
                $doacao->setInstituicaoId($dados['instituicao_id']);
            }

            $validacao = $doacao->isValid();
            if ($validacao !== true) {
                throw new Exception("Dados inválidos: " . implode(", ", $validacao));
            }

            $this->doacaoDAO->update($doacao);

            return $doacao;

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function patchDoacao($id, array $dados)
    {
        try {
            $doacao = $this->buscarPorId($id);

            if (isset($dados['descricao'])) {
                $doacao->setDescricao($dados['descricao']);
            }

            if (isset($dados['data_doacao'])) {
                $doacao->setDataDoacao($dados['data_doacao']);
            }

            if (isset($dados['instituicao_id'])) {
                $doacao->setInstituicaoId($dados['instituicao_id']);
            }

            $validacao = $doacao->isValid();
            if ($validacao !== true) {
                throw new Exception("Dados inválidos: " . implode(", ", $validacao));
            }

            $this->doacaoDAO->update($doacao);

            return $doacao;

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function excluirDoacao($id)
    {
        try {
            $this->buscarPorId($id); // garante que existe

            if (!$this->doacaoDAO->delete($id)) {
                throw new Exception("Erro ao excluir doação");
            }

            return true;

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function solicitarDoacao($doacaoId, $instituicaoId)
    {
        try {
            if (!is_numeric($doacaoId)) {
                throw new Exception("ID da doação inválido");
            }

            if (!is_numeric($instituicaoId)) {
                throw new Exception("ID da instituição inválido");
            }

            $doacao = $this->buscarPorId($doacaoId);
            $doacao->setInstituicaoId($instituicaoId);

            $this->doacaoDAO->update($doacao);

            return $doacao;

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
