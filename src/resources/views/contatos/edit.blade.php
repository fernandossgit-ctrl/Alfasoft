<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark fw-bold">
                        Editar Contato: {{ $contato->nome }}
                    </div>
                    <div class="card-body">
                        <form action="{{ route('contatos.update', $contato->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome Completo</label>
                                <input type="text" name="nome" class="form-control @error('nome') is-invalid @enderror" 
                                    id="nome" value="{{ old('nome', $contato->nome) }}">
                                @error('nome')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Mínimo de 6 caracteres.</div>
                            </div>

                            <div class="mb-3">
                                <label for="contato" class="form-label">Contato (Telefone)</label>
                                <input type="text" name="contato" class="form-control @error('contato') is-invalid @enderror" 
                                    id="contato" value="{{ old('contato', $contato->contato) }}" maxlength="9">
                                @error('contato')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">somente número.</div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">E-mail</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                    id="email" value="{{ old('email', $contato->email) }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('contatos.index') }}" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>