<html>
    <head>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow border-0">
                        <div class="card-header bg-success text-white fw-bold py-3">
                            <i class="bi bi-person-plus-fill"></i> Adicionar Novo Contato
                        </div>
                        <div class="card-body p-4">
                            <form action="{{ route('contatos.store') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="nome" class="form-label fw-semibold">Nome Completo</label>
                                    <input type="text" name="nome" class="form-control @error('nome') is-invalid @enderror" 
                                        id="nome" value="{{ old('nome') }}" placeholder="Ex: João da Silva">
                                    @error('nome')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">O nome deve ter mais de 5 caracteres.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="contato" class="form-label fw-semibold">Contato (9 dígitos)</label>
                                    <input type="text" name="contato" class="form-control @error('contato') is-invalid @enderror" 
                                        id="contato" value="{{ old('contato') }}" placeholder="999999999" maxlength="9">
                                    @error('contato')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold">Endereço de E-mail</label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                        id="email" value="{{ old('email') }}" placeholder="exemplo@email.com">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                    <a href="{{ route('contatos.index') }}" class="btn btn-light border px-4">Voltar</a>
                                    <button type="submit" class="btn btn-success px-4">Cadastrar Contato</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>