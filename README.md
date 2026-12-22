# 🍕 Sistema de Pedidos — SaaS Multi-tenant para Restaurantes

Sistema completo de gestão de pedidos para pequenos estabelecimentos (pizzarias, lanchonetes, hamburguerias), desenvolvido como SaaS multi-tenant — cada loja com seu próprio cardápio, painel de gestão e equipe.

## 📋 Funcionalidades

### Painel Administrativo
- Cadastro e gerenciamento de lojas
- Ativação/desativação de lojas
- Criação de logins de lojistas

### Painel do Lojista
- Gestão de categorias e produtos (com upload e recorte de imagem)
- Adicionais por produto
- Gestão de mesas com geração de QR Code
- Dashboard com métricas em tempo real (pedidos, vendas, status)
- Relatórios de vendas por período
- Gerenciamento da própria equipe (cozinha, entregadores)
- Configurações da loja: logo, horário de funcionamento, fechamento manual de emergência

### Cardápio Público
- Cardápio de delivery, acessado por link único da loja
- Cardápio via QR Code para atendimento em mesa (salão)
- Carrinho de compras com adicionais e observações
- Navegação rápida por categorias (menu fixo com scroll suave)
- Bloqueio automático de pedidos fora do horário de funcionamento

### Painel da Cozinha
- Atualização de pedidos em tempo real via WebSockets (sem precisar recarregar a página)
- Fluxo de status: recebido → em preparo → pronto → saiu para entrega/retirada
- Cronômetro por pedido, com destaque visual para pedidos atrasados
- Confirmação de pagamento
- Atribuição manual de entregador
- Cancelamento de pedido com motivo (sugestões + mensagem personalizada)
- Notificação sonora para novos pedidos
- Chat em tempo real com o cliente

### Painel do Entregador
- Lista de entregas atribuídas
- Compartilhamento de localização em tempo real (geolocalização do navegador)
- Chat em tempo real com o cliente
- Confirmação de pagamento na entrega
- Finalização da entrega

### Rastreamento do Cliente
- Página de acompanhamento do pedido em tempo real
- Mapa ao vivo com a localização do entregador (Leaflet + OpenStreetMap)
- Chat temporário com a cozinha/entregador (sem persistência permanente de dados)
- Exibição de itens, adicionais, observações e motivo de cancelamento (quando aplicável)

## 🛠️ Tecnologias

- **Back-end:** Laravel 13, PHP 8.3
- **Front-end:** Blade, Tailwind CSS, Alpine.js
- **Banco de dados:** MySQL
- **Tempo real:** Laravel Reverb (WebSockets)
- **Mapas:** Leaflet + OpenStreetMap (sem custo)
- **Upload de imagens:** Cropper.js (recorte no navegador)

## 🏗️ Arquitetura

O sistema utiliza controle de acesso por papéis (`role`), com quatro perfis de usuário:

- **Admin** — gerencia todas as lojas do sistema
- **Lojista** — gerencia sua própria loja, produtos e equipe
- **Cozinha** — gerencia o fluxo de pedidos
- **Entregador** — gerencia suas entregas

Cada loja é isolada por `store_id`, garantindo que um lojista nunca acesse dados de outra loja.

## ⚙️ Instalação local

```bash
composer install
npm install

cp .env.example .env
php artisan key:generate

# Configure o banco de dados no .env, depois:
php artisan migrate --seed

php artisan storage:link
npm run build

php artisan serve
php artisan reverb:start
```

## 📌 Status do projeto

Projeto em desenvolvimento ativo, testado com múltiplos usuários simultâneos (cliente, cozinha, entregador) em tempo real.
