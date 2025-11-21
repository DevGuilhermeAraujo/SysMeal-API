<?php

namespace service;

use Exception;
use dao\mysql\DoadorDAO;
use model\Doador;

class DoadorService
{
    private DoadorDAO $doadorDAO;

    public function __construct()
    {
        $this->doadorDAO = new DoadorDAO();
    }

    public function criarDoador(array $dados)
    {
        try {
            if (empty($dados['nome'])) {
                throw new Exception("Nome é obrigatório");
            }

            if (empty($dados['email'])) {
                throw new Exception("Email é obrigatório");
            }

            if ($this->doadorDAO->findByEmail($dados['email'])) {
                throw new Exception("Este email já está cadastrado");
            }

            $doador = new Doador(
                null,
                $dados['nome'],
                $dados['email']
            );

            $validacao = $doador->isValid();
            if ($validacao !== true) {
                throw new Exception("Dados inválidos: " . implode(", ", $validacao));
            }

            $idGerado = $this->doadorDAO->create($doador);

            return $this->buscarPorId($idGerado);

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function listarTodos()
    {
        try {
            $lista = $this->doadorDAO->findAll();

            return array_map(fn($d) => $d->toArray(), $lista);

        } catch (Exception $e) {
            throw new Exception("Erro ao listar doadores");
        }
    }

    public function buscarPorId($id)
    {
        try {
            if (empty($id) || !is_numeric($id)) {
                throw new Exception("ID inválido");
            }

            $doador = $this->doadorDAO->findById($id);

            if (!$doador) {
                throw new Exception("Doador não encontrado");
            }

            return $doador;

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function atualizarDoador($id, array $dados)
    {
        try {
            $doador = $this->buscarPorId($id);

            if (!empty($dados['email']) && $dados['email'] !== $doador->getEmail()) {
                $existe = $this->doadorDAO->findByEmail($dados['email']);

                if ($existe && $existe->getId() != $doador->getId()) {
                    throw new Exception("Este email já está cadastrado");
                }
            }

            if (!empty($dados['nome'])) {
                $doador->setNome($dados['nome']);
            }

            if (!empty($dados['email'])) {
                $doador->setEmail($dados['email']);
            }

            $validacao = $doador->isValid();
            if ($validacao !== true) {
                throw new Exception("Dados inválidos: " . implode(", ", $validacao));
            }

            $this->doadorDAO->update($doador);

            return $doador;

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function excluirDoador($id)
    {
        try {
            $this->buscarPorId($id);

            if (!$this->doadorDAO->delete($id)) {
                throw new Exception("Erro ao excluir doador");
            }

            return true;

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function buscarPorEmail(string $email)
    {
        try {
            if (empty($email)) {
                throw new Exception("Email é obrigatório");
            }

            return $this->doadorDAO->findByEmail($email);

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function patchDoador($id, array $dados)
    {
        try {
            $doador = $this->buscarPorId($id);

            if (isset($dados['nome'])) {
                $doador->setNome($dados['nome']);
            }

            if (isset($dados['email'])) {
                if ($dados['email'] !== $doador->getEmail()) {
                    $existe = $this->doadorDAO->findByEmail($dados['email']);
                    if ($existe && $existe->getId() !== $doador->getId()) {
                        throw new Exception("Este email já está cadastrado");
                    }
                }
                $doador->setEmail($dados['email']);
            }

            $validacao = $doador->isValid();
            if ($validacao !== true) {
                throw new Exception("Dados inválidos: " . implode(", ", $validacao));
            }

            $this->doadorDAO->update($doador);

            return $doador;

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
