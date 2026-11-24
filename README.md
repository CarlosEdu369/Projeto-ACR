# Loja de Mobiliário

Aplicação web MVC para uma loja de mobiliário, desenvolvida como projeto académico
da unidade curricular Aplicações Centradas em Redes.

## Tecnologias

- Laravel 13 e PHP 8.3+
- MySQL como base de dados da entrega
- Vite e npm para os recursos de frontend

O ambiente local começa com SQLite para permitir executar a aplicação sem
credenciais externas. A configuração para MySQL será preparada para a entrega.

## Preparar o ambiente local

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
npm install
npm run build
php artisan migrate
php artisan serve
```

Abrir `http://localhost:8000`. Para executar os testes:

```powershell
php artisan test
```

## Requisitos do projeto

- Catálogo público de produtos e categorias, com páginas de detalhe.
- Gestão CRUD reservada a administradores.
- Registo, autenticação e permissões para visitantes, clientes e administradores.
- Pesquisa, ordenação, paginação e destaque aleatório de produtos.
- Compras com acesso ao histórico do cliente, página de contactos e interface
  adaptada a dispositivos móveis.
- Deploy com MySQL, alojamento de imagens e aplicação containerizada.

O desenvolvimento será feito em etapas diárias, com commits no fim de cada dia.
