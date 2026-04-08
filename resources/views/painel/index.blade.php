<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel SCEE</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        .status-disponivel { color: green; font-weight: bold; }
        .status-emprestado { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Controle de Equipamentos</h1>
    <p>Bem-vindo ao sistema!</p>

    <fieldset>
        <legend>Novo Equipamento</legend>
        <form action="{{ route('equipamentos.store') }}" method="POST">
            @csrf
            <input type="text" name="nome" placeholder="Nome do Equipamento" required>
            <input type="text" name="descricao" placeholder="Descrição">
            <button type="submit">Cadastrar</button>
        </form>
    </fieldset>

    <br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Equipamento</th>
                <th>Status</th>
                <th>Requerente</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($equipamentos as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td><strong>{{ $item->nome }}</strong><br><small>{{ $item->descricao }}</small></td>
                <td class="{{ $item->status == 'Disponível' ? 'status-disponivel' : 'status-emprestado' }}">
                    {{ $item->status }}
                </td>
                <td>{{ $item->requerente ?? '-' }}</td>
                <td>
                    @if($item->status == 'Disponível')
                        <form action="{{ route('equipamentos.emprestar', $item->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <input type="text" name="requerente" placeholder="Nome de quem retira" required>
                            <button type="submit" style="background-color: #e1f5fe;">Emprestar</button>
                        </form>

                        <form action="{{ route('equipamentos.destroy', $item->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Excluir item?')">Excluir</button>
                        </form>
                    @else
                        <form action="{{ route('equipamentos.devolver', $item->id) }}" method="POST">
                            @csrf
                            <button type="submit" style="background-color: #ffebee;">Registrar Devolução</button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <hr>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Sair do Sitema</button>
    </form>
</body>
</html>