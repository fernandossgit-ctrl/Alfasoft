<html>
    <head>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary">Lista de Contatos</h2>
            <a href="{{ route('contatos.create') }}" class="btn btn-success shadow-sm">
                + Novo Contato
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Nome</th>
                            <th>E-mail</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contatos as $contato)
                        <tr>
                            <td class="ps-4 align-middle">{{ $contato->nome }}</td>
                            <td class="align-middle">{{ $contato->email }}</td>
                            <td class="text-center">
                                <div class="btn-group" role="group" >
                                    <a href="{{ route('contatos.show', $contato->id) }}" style="height: 20% !important;" class="btn btn-outline-info btn-sm">Ver</a>
                                    <a href="{{ route('contatos.edit', $contato->id) }}" style="height: 20% !important;" class="btn btn-outline-warning btn-sm">Editar</a>
                                    
                                    <form action="{{ route('contatos.destroy', $contato->id) }}"  method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Mover para lixeira?')">Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>