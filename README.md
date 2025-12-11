# Projeto API NCM Brasil - Busca de Códigos NCM

Este projeto é uma aplicação web em Laravel que permite buscar códigos NCM (Nomenclatura Comum do Mercosul) usando a API pública do BrasilAPI.

## Funcionalidades
- Busca de códigos NCM por código específico
- Interface moderna e responsiva com Bootstrap
- Exibição de resultados detalhados (código, descrição, datas, etc.)
- Tratamento de erros para códigos não encontrados

## Tecnologias Utilizadas
- **Laravel 11** - Framework PHP
- **Bootstrap 5** - Framework CSS para interface responsiva
- **Font Awesome** - Ícones
- **BrasilAPI** - API para dados NCM

## Passo a Passo de Desenvolvimento

### 1. Configuração Inicial do Projeto Laravel
```bash
# Criar novo projeto Laravel
composer create-project laravel/laravel API_NCM_Brasil

# Entrar no diretório do projeto
cd API_NCM_Brasil

# Instalar dependências
composer install

# Configurar arquivo .env (banco de dados, etc.)
cp .env.example .env
php artisan key:generate
```

### 2. Criação das Rotas
No arquivo `routes/web.php`:
```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SearcheController;

Route::get('/', [SearcheController::class, 'index'])->name('ncm.search');
Route::post('/search', [SearcheController::class, 'search'])->name('ncm.performSearch');
```

### 3. Criação do Controller
```bash
# Criar o controller
php artisan make:controller SearcheController
```

Conteúdo do `app/Http/Controllers/SearcheController.php`:
```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SearcheController extends Controller
{
    public function index()
    {
        return view('ncm.search');
    }

    public function search(Request $request)
    {
        $query = $request->input('query');

        $response = Http::get("https://brasilapi.com.br/api/ncm/v1/{$query}");

        if ($response->successful()) {
            $data = $response->json();
            return view('ncm.search', ['data' => $data, 'query' => $query]);
        } else {
            return view('ncm.search', ['error' => 'NCM não encontrado.', 'query' => $query]);
        }
    }
}
```

### 4. Criação da View
Criar diretório e arquivo: `resources/views/ncm/search.blade.php`

Conteúdo da view com Bootstrap:
```html
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>Busca NCM - BrasilAPI</title>
    <style>
        body { background-color: #f8f9fa; }
        .search-container { max-width: 800px; margin: 50px auto; padding: 30px; background: white; border-radius: 10px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); }
        .result-card { margin-bottom: 10px; border-left: 4px solid #007bff; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-search"></i> Busca NCM</a>
        </div>
    </nav>

    <div class="container">
        <div class="search-container">
            <h1 class="text-center mb-4"><i class="fas fa-barcode text-primary"></i> Busca de Código NCM</h1>
            <p class="text-muted text-center mb-4">Digite o código NCM para consultar informações detalhadas via BrasilAPI.</p>

            <form action="{{ route('ncm.performSearch') }}" method="POST" class="mb-4">
                @csrf
                <div class="input-group input-group-lg">
                    <input type="text" name="query" class="form-control" placeholder="Ex: 01012100" required value="{{ old('query') }}">
                    <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Buscar</button>
                </div>
            </form>

            @if(isset($error))
                <div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> {{ $error }}</div>
            @endif

            @if(isset($data) && is_array($data))
                <h3 class="mb-3"><i class="fas fa-list-ul text-success"></i> Resultados da Busca</h3>
                @foreach($data as $result)
                    <div class="card result-card">
                        <div class="card-body">
                            <h5 class="card-title text-primary"><i class="fas fa-hashtag"></i> {{ $result['codigo'] }}</h5>
                            <p class="card-text">{!! $result['descricao'] !!}</p>
                            <div class="row text-muted small">
                                <div class="col-md-4"><strong>Data Início:</strong> {{ $result['data_inicio'] }}</div>
                                <div class="col-md-4"><strong>Data Fim:</strong> {{ $result['data_fim'] }}</div>
                                <div class="col-md-4"><strong>Tipo Ato:</strong> {{ $result['tipo_ato'] }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
```

### 5. Configuração do Git
```bash
# Inicializar repositório Git
git init

# Adicionar arquivos
git add .

# Commit inicial
git commit -m "Initial commit - NCM search project"
```

### 6. Execução do Projeto
```bash
# Iniciar servidor de desenvolvimento
php artisan serve
```

Acesse `http://localhost:8000` para usar a aplicação.

## Como Usar
1. Digite um código NCM (ex: 01012100) no campo de busca
2. Clique em "Buscar"
3. Visualize os resultados com código, descrição e metadados

## API Utilizada
- **BrasilAPI NCM**: `https://brasilapi.com.br/api/ncm/v1/{codigo}`
- Retorna dados em JSON com informações detalhadas do código NCM

## Melhorias Futuras
- Implementar busca por descrição (se suportado pela API)
- Adicionar paginação para múltiplos resultados
- Implementar cache para otimizar performance
- Adicionar validação mais robusta dos códigos NCM

## Contribuição
Sinta-se à vontade para contribuir com melhorias no projeto!
