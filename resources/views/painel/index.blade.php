<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel - SCEE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary mb-4 shadow-sm">
        <div class="container">
            <span class="navbar-brand fw-bold">SCEE - Painel de Controle</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-light btn-sm">Sair <i class="bi bi-box-arrow-right"></i></button>
            </form>
        </div>
    </nav>

    <div class="container">
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title mb-3 text-secondary">Novo Cadastro</h5>
                <form action="{{ route('equipamentos.store') }}" method="POST" class="row g-2">
                    @csrf
                    <div class="col-md-5">
                        <input type="text" name="nome" class="form-control" placeholder="Nome do Equipamento" required>
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="descricao" class="form-control" placeholder="Descrição (ex: Sala 10)">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-success w-100">Adicionar</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Equipamento</th>
                            <th>Status</th>
                            <th>Requerente</th>
                            <th class="text-end pe-4">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($equipamentos as $item)
                            <tr class="align-middle">
                                <td class="ps-4">
                                    <strong>{{ $item->nome }}</strong><br>
                                    <small class="text-muted">{{ $item->descricao }}</small>
                                </td>
                                <td>
                                    @if($item->status == 'Disponível')
                                        <span class="badge bg-success">Disponível</span>
                                    @else
                                        <span class="badge bg-danger">Emprestado</span>
                                    @endif
                                </td>
                                <td>{{ $item->requerente ?? '-' }}</td>
                                <td class="text-end pe-4">
                                    @if($item->status == 'Disponível')
                                        <form action="{{ route('equipamentos.emprestar', $item->id) }}" method="POST"
                                            class="d-inline-flex">
                                            @csrf
                                            <input type="text" name="requerente" class="form-control form-control-sm me-1"
                                                placeholder="Nome" style="width: 120px" required>
                                            <button class="btn btn-sm btn-outline-primary">Emprestar</button>
                                        </form>
                                        <form action="{{ route('equipamentos.destroy', $item->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-secondary"
                                                onclick="return confirm('Excluir?')"><i class="bi bi-trash"></i></button>
                                        </form>
                                    @else
                                        <form action="{{ route('equipamentos.devolver', $item->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            <button class="btn btn-sm btn-warning">Receber Devolução</button>
                                        </form>
                                    @endif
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