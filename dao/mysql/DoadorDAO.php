<?php
namespace dao\mysql;

use dao\IDoadorDAO;
use generic\MysqlSingleton;
use model\Doador;
use PDOException;
use Exception;

class DoadorDAO implements IDoadorDAO
{
    private $db;

    public function __construct()
    {
        $this->db = MysqlSingleton::getInstance();
    }

    public function create(Doador $doador)
    {
        $sql = 'INSERT INTO doadores (nome, email) VALUES (?, ?)';
        try {
            return $this->db->executar($sql, [
                $doador->getNome(),
                $doador->getEmail()
            ]);
        } catch (PDOException $e) {
            throw new Exception("Erro ao criar doador.");
        }
    }

    public function findById($id)
    {
        $sql = "SELECT * FROM doadores WHERE id = ?";
        try {
            $result = $this->db->executar($sql, [$id]);

            if (empty($result)) {
                return null;
            }

            return Doador::fromArray($result[0]);
        } catch (PDOException $e) {
            throw new Exception("Erro ao buscar doador.");
        }
    }

    public function findAll()
    {
        $sql = "SELECT * FROM doadores";
        try {
            $result = $this->db->executar($sql);

            if (empty($result)) {
                return [];
            }

            return array_map(fn($row) => Doador::fromArray($row), $result);
        } catch (PDOException $e) {
            throw new Exception("Erro ao listar doadores.");
        }
    }

    public function delete($id)
    {
        $sql = "DELETE FROM doadores WHERE id = ?";
        try {
            return $this->db->executar($sql, [$id]);
        } catch (PDOException $e) {
            throw new Exception("Erro ao deletar doador.");
        }
    }

    public function update(Doador $doador)
    {
        $sql = "UPDATE doadores SET nome = ?, email = ? WHERE id = ?";
        try {
            return $this->db->executar($sql, [
                $doador->getNome(),
                $doador->getEmail(),
                $doador->getId()
            ]);
        } catch (PDOException $e) {
            throw new Exception("Erro ao atualizar doador.");
        }
    }

    public function findByEmail($email)
    {
        $sql = "SELECT * FROM doadores WHERE email = ?";
        try {
            $result = $this->db->executar($sql, [$email]);

            if (empty($result)) {
                return null;
            }

            return Doador::fromArray($result[0]);
        } catch (PDOException $e) {
            throw new Exception("Erro ao buscar doador por e-mail.");
        }
    }
}
