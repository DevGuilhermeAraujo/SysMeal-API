# SysMeal API

Esta é a documentação da API do projeto **SysMeal**.  
Todas as rotas estão disponíveis localmente em:  
http://localhost/sysmeal/

1️⃣ Rotas de Doadores

| Método | Rota               | Descrição                        | Body (JSON)                                            |
| ------ | ------------------ | -------------------------------- | ------------------------------------------------------ |
| GET    | /doador            | Lista todos os doadores          | -                                                      |
| GET    | /doador/id?id={id} | Busca um doador pelo ID          | -                                                      |
| POST   | /doador            | Cria um novo doador              | `{"nome":"Carlos Mendes","email":"carlos@gmail.com"}`  |
| PUT    | /doador?id={id}    | Atualiza completamente um doador | `{"nome":"Novo Nome","email":"novo@gmail.com"}`        |
| PATCH  | /doador?id={id}    | Atualiza parcialmente um doador  | `{"nome":"Novo Nome"}` ou `{"email":"novo@gmail.com"}` |
| DELETE | /doador?id={id}    | Exclui um doador                 | -                                                      |


2️⃣ Rotas de Instituições

| Método | Rota                    | Descrição                              | Body (JSON)                                         |
| ------ | ----------------------- | -------------------------------------- | --------------------------------------------------- |
| GET    | /instituicao            | Lista todas as instituições            | -                                                   |
| GET    | /instituicao/id?id={id} | Busca uma instituição pelo ID          | -                                                   |
| POST   | /instituicao            | Cria uma nova instituição              | `{"nome":"Hospital ABC","email":"contato@abc.com"}` |
| PUT    | /instituicao?id={id}    | Atualiza completamente uma instituição | `{"nome":"Novo Nome","email":"novo@abc.com"}`       |
| PATCH  | /instituicao?id={id}    | Atualiza parcialmente uma instituição  | `{"nome":"Novo Nome"}`                              |
| DELETE | /instituicao?id={id}    | Exclui uma instituição                 | -                                                   |


3️⃣ Rotas de Doações

| Método | Rota               | Descrição                         | Body (JSON)                                           |
| ------ | ------------------ | --------------------------------- | ----------------------------------------------------- |
| GET    | /doacao            | Lista todas as doações            | -                                                     |
| GET    | /doacao/id?id={id} | Busca uma doação pelo ID          | -                                                     |
| POST   | /doacao            | Cria uma nova doação              | `{"doador_id":15,"instituicao_id":3,"quantidade":5}`  |
| PUT    | /doacao?id={id}    | Atualiza completamente uma doação | `{"doador_id":15,"instituicao_id":3,"quantidade":10}` |
| PATCH  | /doacao?id={id}    | Atualiza parcialmente uma doação  | `{"quantidade":10}`                                   |
| DELETE | /doacao?id={id}    | Exclui uma doação                 | -                                                     |


4️⃣ Observações Gerais

Todas as requisições devem usar Content-Type: application/json no header.

IDs devem ser enviados como query params, por exemplo: /doador?id=15.

Para POST, PUT e PATCH, o corpo da requisição deve ser enviado em JSON.

O retorno das rotas segue sempre este padrão:
{
  "status": true,
  "mensagem": "Descrição da ação realizada",
  "dados": { ... }
}
Rotas PATCH permitem atualizar apenas os campos enviados, sem sobrescrever o restante do objeto.

Rotas PUT exigem envio de todos os campos do recurso.