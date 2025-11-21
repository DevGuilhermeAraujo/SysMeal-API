<?php
namespace dao;

interface IAuthDAO {
    public function autenticar($usuario, $senha);
}
