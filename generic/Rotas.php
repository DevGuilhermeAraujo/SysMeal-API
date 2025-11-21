<?php

namespace generic;

class Rotas
{
    private $endpoints = [];

    public function __construct()
    {
        $this->endpoints = [

            "login" => new Acao([
                Acao::POST => new Endpoint("AuthController", "login"),
            ]),

            "doador" => new Acao([
                Acao::GET => new Endpoint("DoadorController", "listar", true), // GET - http://localhost/sysmeal/doador 
                Acao::POST => new Endpoint("DoadorController", "criar", true), // POST - http://localhost/sysmeal/doador 
                Acao::PUT => new Endpoint("DoadorController", "atualizar", true),
                Acao::PATCH => new Endpoint("DoadorController", "patch", true),
                Acao::DELETE => new Endpoint("DoadorController", "excluir", true),
            ]),

            "doador/id" => new Acao([
                Acao::GET => new Endpoint("DoadorController", "ver", true), // GET - http://localhost/sysmeal/doador/id?id=?
            ]),

            "instituicao" => new Acao([
                Acao::GET => new Endpoint("InstituicaoController", "listar", true),
                Acao::POST => new Endpoint("InstituicaoController", "criar", true),
                Acao::PUT => new Endpoint("InstituicaoController", "atualizar", true),
                Acao::PATCH => new Endpoint("InstituicaoController", "patch", true),
                Acao::DELETE => new Endpoint("InstituicaoController", "excluir", true),
            ]),

            "instituicao/id" => new Acao([
                Acao::GET => new Endpoint("InstituicaoController", "ver", true),
            ]),

            "doacao" => new Acao([
                Acao::GET => new Endpoint("DoacaoController", "listar", true),
                Acao::POST => new Endpoint("DoacaoController", "criar", true),
                Acao::PUT => new Endpoint("DoacaoController", "atualizar", true),
                Acao::PATCH => new Endpoint("DoacaoController", "patch", true),
                Acao::DELETE => new Endpoint("DoacaoController", "excluir", true),
            ]),

            "doacao/id" => new Acao([
                Acao::GET => new Endpoint("DoacaoController", "buscarPorId", true),
            ]),

            "doacao/doador" => new Acao([
                Acao::GET => new Endpoint("DoacaoController", "listarPorDoador", true),
            ]),

            "doacao/instituicao" => new Acao([
                Acao::GET => new Endpoint("DoacaoController", "listarPorInstituicao", true),
            ]),
        ];
    }

    public function executar($rota)
    {
        if (isset($this->endpoints[$rota])) {
            $endpoint = $this->endpoints[$rota];
            $dados = $endpoint->executar();
            $retorno = new Retorno();
            $retorno->dados = $dados;
            return $retorno;
        }

        return null;
    }
}
