<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
</body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('contatos.index') }}">Início</a></li>
                        <li class="breadcrumb-item active">Detalhes do Contato</li>
                    </ol>
                </nav>

                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Informações do Contato #{{ $contato->id }}</h5>
                        <span class="badge bg-light text-dark">ID: {{ $contato->id }}</span>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3 border-bottom pb-2">
                            <div class="col-sm-4 fw-bold text-muted">Nome Completo:</div>
                            <div class="col-sm-8">{{ $contato->nome }}</div>
                        </div>
                        <div class="row mb-3 border-bottom pb-2">
                            <div class="col-sm-4 fw-bold text-muted">Telefone/Contato:</div>
                            <div class="col-sm-8">{{ $contato->contato }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-bold text-muted">Endereço de E-mail:</div>
                            <div class="col-sm-8 text-primary font-monospace">{{ $contato->email }}</div>
                        </div>
                    </div>
                    <div class="card-footer bg-light d-flex justify-content-end gap-2">
                        <a href="{{ route('contatos.edit', $contato->id) }}" class="btn btn-warning px-4">Editar</a>
                        
                        <form action="{{ route('contatos.destroy', $contato->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger px-4" onclick="return confirm('Deseja realmente excluir este contato?')">Excluir</button>
                        </form>
                    </div>
                </div>
                
                <div class="mt-3">
                    <small class="text-muted italic">Criado em: {{ $contato->created_at->format('d/m/Y H:i') }}</small>
                </div>
            </div>
        </div>
    </div>
</body>
</html>