<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>Busca NCM - BrasilAPI</title>
    <style>
        body {
            background-color: #f8f9fa;
        }
        .search-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .result-card {
            margin-bottom: 10px;
            border-left: 4px solid #007bff;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-search"></i> Busca NCM
            </a>
        </div>
    </nav>

    <div class="container">
        <div class="search-container">
            <h1 class="text-center mb-4">
                <i class="fas fa-barcode text-primary"></i> Busca de Código NCM
            </h1>
            <p class="text-muted text-center mb-4">
                Digite o código NCM para consultar informações detalhadas via BrasilAPI.
            </p>

            <form action="{{ route('ncm.performSearch') }}" method="POST" class="mb-4">
                @csrf
                <div class="input-group input-group-lg">
                    <input type="text" 
                           name="query" 
                           class="form-control" 
                           placeholder="Ex: 01012100" 
                           required
                           value="{{ old('query') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i> Buscar
                    </button>
                </div>
            </form>

            @if(isset($error))
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-triangle"></i> {{ $error }}
                </div>
            @endif

            @if(isset($data) && is_array($data))
                <div class="results-section">
                    <h3 class="mb-3">
                        <i class="fas fa-list-ul text-success"></i> Resultados da Busca
                    </h3>
                    @foreach($data as $result)
                        <div class="card result-card">
                            <div class="card-body">
                                <h5 class="card-title text-primary">
                                    <i class="fas fa-hashtag"></i> {{ $result['codigo'] }}
                                </h5>
                                <p class="card-text">{!! $result['descricao'] !!}</p>
                                <div class="row text-muted small">
                                    <div class="col-md-4">
                                        <strong>Data Início:</strong> {{ $result['data_inicio'] }}
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Data Fim:</strong> {{ $result['data_fim'] }}
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Tipo Ato:</strong> {{ $result['tipo_ato'] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
</body>
</html>