<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal de Notícias - Teste Backend</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; background: #f8f9fa; font-family: Arial, sans-serif; }
        .card { margin-bottom: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; border-radius: 10px; margin-bottom: 30px; }
        .stat-card { color: white; text-align: center; padding: 20px; border-radius: 10px; }
        .api-box { background: #e9ecef; padding: 15px; border-radius: 5px; font-family: monospace; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Cabeçalho -->
        <div class="header text-center">
            <h1 class="display-4">📰 PORTAL DE NOTÍCIAS</h1>
            <p class="lead">Teste de Desenvolvimento Backend + API - Laravel</p>
        </div>

        <!-- Dashboard de Estatísticas -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stat-card bg-primary">
                    <h5>📂 CATEGORIAS</h5>
                    <h2 class="display-3">{{ $categories->count() }}</h2>
                    <p>Cadastradas no sistema</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card bg-success">
                    <h5>📝 POSTS</h5>
                    <h2 class="display-3">{{ $posts->total() }}</h2>
                    <p>Notícias publicadas</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card bg-info">
                    <h5>✅ STATUS</h5>
                    <h2 class="display-3">OK</h2>
                    <p>API Funcionando</p>
                </div>
            </div>
        </div>

        <!-- Lista de Categorias -->
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h4 class="mb-0"><i class="fas fa-folder"></i> CATEGORIAS CADASTRADAS</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($categories as $category)
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="card-body text-center">
                                <h5 class="card-title">{{ $category->name }}</h5>
                                <p class="text-muted">ID: {{ $category->id }}</p>
                                <a href="/api/categories/{{ $category->id }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    Ver API
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Lista de Posts -->
        <div class="card mt-4">
            <div class="card-header bg-secondary text-white">
                <h4 class="mb-0"><i class="fas fa-newspaper"></i> ÚLTIMAS NOTÍCIAS</h4>
            </div>
            <div class="card-body">
                @if($posts->count() > 0)
                    @foreach($posts as $post)
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">{{ $post->title }}</h5>
                            <p class="card-text text-muted">{{ $post->summary }}</p>
                            <div class="mb-2">
                                <span class="badge bg-primary">{{ $post->category->name ?? 'Sem categoria' }}</span>
                                <span class="badge bg-secondary">{{ $post->tag }}</span>
                                <small class="text-muted">Autor: {{ $post->user->name ?? 'Admin' }}</small>
                            </div>
                            <a href="#" class="btn btn-sm btn-outline-success">Ler mais</a>
                        </div>
                    </div>
                    @endforeach

                    <!-- Paginação -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $posts->links() }}
                    </div>
                @else
                    <div class="alert alert-warning text-center">
                        <h5>📭 Nenhuma notícia cadastrada</h5>
                        <p>Use os comandos abaixo para criar dados de teste:</p>
                        <div class="api-box">
                            php artisan tinker<br>
                            \App\Models\Post::create(['title' => 'Título', 'tag' => 'tag', ...])
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- API Endpoints -->
        <div class="card mt-4">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="fas fa-code"></i> ENDPOINTS DA API</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5>🔗 Links para teste:</h5>
                        <ul class="list-group">
                            <li class="list-group-item">
                                <a href="/api/categories" target="_blank" class="text-decoration-none">
                                    <strong>GET /api/categories</strong> - Listar categorias
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="/api/posts" target="_blank" class="text-decoration-none">
                                    <strong>GET /api/posts</strong> - Listar posts
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5>📋 Dados da API (JSON):</h5>
                        <div class="api-box">
                            <strong>Exemplo de retorno:</strong>
                            <pre style="margin: 10px 0; max-height: 200px; overflow: auto;">[
  {
    "id": 1,
    "name": "Tecnologia",
    "created_at": "2026-02-11T00:11:06.000