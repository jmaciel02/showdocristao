# Show do Cristão

Um jogo de perguntas e respostas bíblicas em PHP. Teste seus conhecimentos sobre a Bíblia e divirta-se aprendendo!

## Tecnologias Utilizadas

- PHP 8.2+
- MySQL 8.0
- jQuery
- Docker & Docker Compose

## Requisitos

- Docker
- Docker Compose
- Git

## Instalação

1. Clone o repositório:
```bash
git clone https://github.com/jmaciel02/showdocristao.git
cd show-do-milhao
```

2. Copie o arquivo de ambiente:
```bash
cp .env.example .env
```

3. Inicie os containers:
```bash
docker-compose up -d
```

4. Instale as dependências:
```bash
docker-compose exec php composer install
```

5. Importe o banco de dados:
```bash
docker-compose exec mysql mysql -uuser -ppassword show_do_cristao < database/schema.sql
```

## Estrutura do Projeto

```
.
├── app/
│   ├── Controllers/     # Controladores da aplicação
│   │   └── Admin/      # Controladores do painel administrativo
│   └── Core/           # Classes principais do framework
├── database/           # Scripts SQL e migrations
├── public/            # Arquivos públicos (index.php, assets)
│   ├── css/          # Arquivos CSS
│   ├── js/           # Arquivos JavaScript
│   └── sounds/       # Efeitos sonoros do jogo
└── views/            # Templates das views
```

## Funcionalidades

### Jogo
- 4 fases com diferentes níveis de dificuldade
- Prêmios progressivos até 1 milhão de reais
- Sistema de ajudas:
  - Universitários
  - Cartas
  - Pulos
  - Alex (IA)
- Perguntas bíblicas de diversos níveis de dificuldade

### Painel Administrativo
- Gerenciamento de usuários
- Cadastro e edição de perguntas
- Visualização de estatísticas
- Controle de acesso

## Regras do Jogo

### Fases e Prêmios
1. Fase 1: R$ 1.000 a R$ 5.000
2. Fase 2: R$ 10.000 a R$ 50.000
3. Fase 3: R$ 100.000 a R$ 500.000
4. Fase 4: R$ 1.000.000

### Prêmios Garantidos
- Acertando até R$ 5.000: Não há prêmio garantido
- Acertando até R$ 50.000: R$ 5.000 garantidos
- Acertando até R$ 500.000: R$ 50.000 garantidos
- Acertando R$ 1.000.000: R$ 500.000 garantidos

### Sistema de Ajudas
- Universitários: 3 especialistas dão suas opiniões
- Cartas: Elimina duas alternativas incorretas
- Pulos: Pode pular até 3 perguntas
- Alex: IA que sempre sabe a resposta correta

## Desenvolvimento

### Padrões Utilizados
- PSR-12 para estilo de código
- MVC para arquitetura
- SOLID para princípios de design
- Repository Pattern para acesso a dados

### Segurança
- Proteção contra SQL Injection
- Senhas criptografadas com bcrypt
- Validação de entrada de dados
- Controle de sessão
- Proteção CSRF

## Contribuindo

1. Faça um fork do projeto
2. Crie uma branch para sua feature (`git checkout -b feature/nova-feature`)
3. Commit suas mudanças (`git commit -am 'Adiciona nova feature'`)
4. Push para a branch (`git push origin feature/nova-feature`)
5. Crie um Pull Request

## Licença

Este projeto está sob a licença MIT. Veja o arquivo [LICENSE](LICENSE) para mais detalhes.

## Créditos

- Inspiração: Show do Milhão (formato de quiz de perguntas e respostas)
- Propósito: Edificação e aprendizado bíblico 
