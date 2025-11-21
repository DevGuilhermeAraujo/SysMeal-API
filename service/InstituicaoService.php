<?php

namespace service;

use Exception;
use dao\mysql\InstituicaoDAO;
use model\Instituicao;

class InstituicaoService
{
    private InstituicaoDAO $instituicaoDAO;

    public function __construct()
    {
        $this->instituicaoDAO = new InstituicaoDAO();
    }

    public function criarInstituicao($dados)
    {
        try {
            if (empty($dados['nome'])) {
                throw new Exception("Nome é obrigatório");
            }

            if (empty($dados['endereco'])) {
                throw new Exception("Endereço é obrigatório");
            }

            $instituicao = new Instituicao(
                null,
                $dados['nome'],
                $dados['endereco']
            );

            $validacao = $instituicao->isValid();
            if ($validacao !== true) {
                throw new Exception("Dados inválidos: " . implode(", ", $validacao));
            }

            $id = $this->instituicaoDAO->create($instituicao);

            return [
                "success" => true,
                "message" => "Instituição criada com sucesso",
                "data" => ["id" => $id]
            ];

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function listarTodos()
    {
        try {
            $instituicoes = $this->instituicaoDAO->findAll();

            return [
                "success" => true,
                "data" => array_map(fn($i) => $i->toArray(), $instituicoes)
            ];

        } catch (Exception $e) {
            throw new Exception("Erro ao listar instituições");
        }
    }

    public function atualizarInstituicao($id, $dados)
    {
        try {
            $instituicao = $this->instituicaoDAO->findById($id);

            if (!$instituicao) {
                throw new Exception("Instituição não encontrada");
            }

            if (!empty($dados['nome'])) {
                $instituicao->setNome($dados['nome']);
            }

            if (!empty($dados['endereco'])) {
                $instituicao->setEndereco($dados['endereco']);
            }

            $validacao = $instituicao->isValid();
            if ($validacao !== true) {
                throw new Exception("Dados inválidos: " . implode(", ", $validacao));
            }

            $this->instituicaoDAO->update($instituicao);

            return [
                "success" => true,
                "message" => "Instituição atualizada",
                "data" => $instituicao->toArray()
            ];

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function excluirInstituicao($id)
    {
        try {
            $instituicao = $this->instituicaoDAO->findById($id);

            if (!$instituicao) {
                throw new Exception("Instituição não encontrada");
            }

            $this->instituicaoDAO->delete($id);

            return [
                "success" => true,
                "message" => "Instituição excluída"
            ];

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function buscarPorEndereco($endereco)
    {
        try {
            if (empty($endereco)) {
                throw new Exception("Endereço é obrigatório");
            }

            $resultado = $this->instituicaoDAO->findByEndereco($endereco);

            return [
                "success" => true,
                "data" => array_map(fn($i) => $i->toArray(), $resultado)
            ];
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function patchInstituicao($id, array $dados)
    {
        try {
            $instituicao = $this->buscarPorId($id);

            if (isset($dados['nome'])) {
                $instituicao->setNome($dados['nome']);
            }

            if (isset($dados['endereco'])) {
                $instituicao->setEndereco($dados['endereco']);
            }

            $validacao = $instituicao->isValid();
            if ($validacao !== true) {
                throw new Exception("Dados inválidos: " . implode(", ", $validacao));
            }

            $this->instituicaoDAO->update($instituicao);

            return $instituicao;

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function buscarPorId($id)
    {
        try {
            if (empty($id) || !is_numeric($id)) {
                throw new Exception("ID inválido");
            }

            $instituicao = $this->instituicaoDAO->findById($id);

            if (!$instituicao) {
                throw new Exception("Instituição não encontrada");
            }

            return $instituicao;

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
