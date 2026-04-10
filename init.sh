#!/bin/bash

# Cores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

# Verificar se o Docker está instalado
if ! command -v docker &> /dev/null; then
    echo -e "${RED}Docker não está instalado. Por favor, instale o Docker primeiro.${NC}"
    exit 1
fi

# Verificar se o Docker Compose está instalado
if ! command -v docker-compose &> /dev/null; then
    echo -e "${RED}Docker Compose não está instalado. Por favor, instale o Docker Compose primeiro.${NC}"
    exit 1
fi

echo -e "${YELLOW}Iniciando configuração do ambiente...${NC}"

# Criar arquivo .env se não existir
if [ ! -f .env ]; then
    echo -e "${YELLOW}Criando arquivo .env...${NC}"
    cp .env.example .env
fi

# Criar diretórios necessários
echo -e "${YELLOW}Criando diretórios...${NC}"
mkdir -p public/sounds
mkdir -p public/images

# Iniciar containers
echo -e "${YELLOW}Iniciando containers Docker...${NC}"
docker-compose up -d

# Aguardar MySQL iniciar
echo -e "${YELLOW}Aguardando MySQL iniciar...${NC}"
sleep 10

# Importar schema do banco de dados
echo -e "${YELLOW}Importando schema do banco de dados...${NC}"
docker-compose exec mysql mysql -uuser -ppassword show_do_cristao < database/schema.sql

# Importar perguntas
echo -e "${YELLOW}Importando perguntas...${NC}"
docker-compose exec mysql mysql -uuser -ppassword show_do_cristao < database/questions_cristao.sql

# Configurar permissões
echo -e "${YELLOW}Configurando permissões...${NC}"
docker-compose exec php chown -R www-data:www-data /var/www/html

echo -e "${GREEN}Ambiente configurado com sucesso!${NC}"
echo -e "${GREEN}Acesse o jogo em: http://localhost:8080${NC}"
echo -e "${GREEN}Acesse o phpMyAdmin em: http://localhost:8081${NC}"
echo -e "${GREEN}Credenciais do admin:${NC}"
echo -e "${GREEN}Email: admin@example.com${NC}"
echo -e "${GREEN}Senha: admin123${NC}" 
