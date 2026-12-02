# Agenda de Eventos – Sistema de Agendamento de Eventos

Trabalho final da disciplina **SIN 493 – Tópicos Especiais III: Introdução à Programação Web**
Universidade Federal de Viçosa – Campus Rio Paranaíba · Prof. Bernardo Teixeira de Miranda

## Objetivo

Sistema web simples para cadastro e agendamento de eventos acadêmicos (palestras, oficinas, minicursos, reuniões etc.). O usuário cria uma conta, entra no sistema, consulta os eventos, vê os detalhes, cadastra novos eventos e faz ou cancela seus agendamentos.

## Integrantes

| Nome completo | Matrícula |
|---|---|
| Luís Fernando Almeida | 8102 |
| Heitor Araujo dos Santos | 8766 |
| Barbara A. Veloso dos Santos | 8172 |

## Tecnologias utilizadas

- **HTML5**: estrutura das páginas
- **CSS3**: estilização num arquivo separado (`css/estilo.css`), com layout adaptado para telas pequenas
- **JavaScript puro**: validação de formulários e interações (`js/scripts.js`)
- **PHP puro**: processamento no servidor, sessões e leitura/gravação dos dados
- **JSON**: armazenamento dos dados (`dados/`), sempre lido e gravado pelo PHP
- **Git e GitHub**: versionamento e entrega

Não usamos frameworks, bibliotecas externas nem banco de dados.

## Funcionalidades implementadas

1. Cadastro de usuário (nome, e-mail, senha e confirmação). Não é possível cadastrar dois usuários com o mesmo e-mail.
2. Login com e-mail e senha. As senhas são guardadas com `password_hash()` e conferidas com `password_verify()`.
3. O usuário continua conectado por meio de sessão PHP (`session_start()` / `$_SESSION`).
4. A opção **Sair** encerra a sessão.
5. Cadastro de eventos (nome, descrição, data, horário e local) por qualquer usuário conectado.
6. Listagem dos eventos cadastrados, ordenados por data e horário.
7. Página de detalhes de cada evento.
8. Agendamento em um evento.
9. Página **Meus agendamentos**, que mostra só os eventos do usuário conectado.
10. Cancelamento de agendamento, com confirmação antes.
11. O mesmo usuário não consegue agendar o mesmo evento mais de uma vez.
12. Mensagens de sucesso ou erro depois de cada operação.

Outros detalhes:

- Quem não fez login não consegue abrir as páginas internas: é redirecionado para o login.
- O JavaScript confere os campos obrigatórios, o formato do e-mail e se as senhas são iguais, e bloqueia o envio quando os dados são inválidos. O PHP repete todas essas verificações no servidor.
- Há um botão para mostrar ou ocultar a senha.
- A página inicial mostra uma mensagem de boas-vindas e os próximos eventos.
- Todo texto vindo do usuário passa por `htmlspecialchars()` antes de aparecer na página.

## Estrutura do projeto

```
sistema-eventos/
├── index.php               # redireciona para o login ou para o início
├── login.php
├── cadastro.php
├── inicio.php
├── eventos.php
├── detalhes.php
├── criar-evento.php
├── meus-agendamentos.php
├── agendar.php             # processa o agendamento (POST)
├── cancelar.php            # processa o cancelamento (POST)
├── logout.php
├── includes/
│   └── funcoes.php         # sessão, leitura/gravação de JSON, cabeçalho, rodapé etc.
├── css/
│   └── estilo.css
├── js/
│   └── scripts.js
├── dados/
│   ├── usuarios.json
│   ├── eventos.json
│   └── agendamentos.json
├── imagens/                # capturas de tela usadas neste README
└── README.md
```

## Como executar

Requisito: **PHP 7.4 ou superior** (testado no PHP 8.3).

1. Clone o repositório:
   ```bash
   git clone https://github.com/luisfernalme/sistema-eventos.git
   cd sistema-eventos
   ```
2. Inicie o servidor embutido do PHP na pasta do projeto:
   ```bash
   php -S localhost:8000
   ```
3. Abra **http://localhost:8000** no navegador.

A pasta `dados/` precisa ter permissão de escrita para o PHP. Isso já vale para o servidor embutido rodando com o seu usuário. No XAMPP/WAMP, basta copiar a pasta do projeto para `htdocs` e acessar `http://localhost/sistema-eventos`.

## Usuário de teste

O repositório já traz uma conta cadastrada, alguns eventos de exemplo e dois agendamentos:

| E-mail | Senha |
|---|---|
| `teste@ufv.br` | `teste123` |

Também dá para criar uma conta nova pela tela de cadastro.

## Telas

### Login (com mensagem de e-mail ou senha incorretos)
![Tela de login](imagens/01-login.png)

### Cadastro de usuário (validação em JavaScript)
![Tela de cadastro](imagens/02-cadastro.png)

### Página inicial
![Página inicial](imagens/03-inicio.png)

### Eventos
![Lista de eventos](imagens/04-eventos.png)

### Detalhes do evento
![Detalhes do evento](imagens/05-detalhes.png)

### Cadastro de evento
![Cadastro de evento](imagens/06-criar-evento.png)

### Meus agendamentos
![Meus agendamentos](imagens/07-meus-agendamentos.png)

### Versão para celular
<img src="imagens/08-mobile.png" alt="Página inicial no celular" width="320">
