<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipamento;

class EquipamentoController extends Controller
{
    // RF02 - Listar todos os equipamentos no Painel Principal
    public function index()
    {
        $equipamentos = Equipamento::all();
        return view('painel.index', compact('equipamentos'));
    }

    // RF02 - Salvar novo equipamento (Status automático "Disponível")
    public function store(Request $request)
    {
        $request->validate(['nome' => 'required']);

        Equipamento::create([
            'nome' => $request->nome,
            'descricao' => $request->descricao,
            'status' => 'Disponível' // RF02: Obrigatório e automático
        ]);

        return redirect()->route('painel')->with('success', 'Item adicionado!');
    }

    // RF03 - Registrar Empréstimo
    public function emprestar(Request $request, $id)
    {
        $request->validate(['requerente' => 'required']);
        $equipamento = Equipamento::findOrFail($id);

        // Atualiza para Emprestado e salva quem pegou e a data atual
        $equipamento->update([
            'status' => 'Emprestado',
            'requerente' => $request->requerente,
            'data_emprestimo' => now() // Data do momento da ação
        ]);

        return redirect()->route('painel')->with('success', 'Empréstimo registrado!');
    }

    // RF03 - Registrar Devolução
    public function devolver($id)
    {
        $equipamento = Equipamento::findOrFail($id);

        // Volta para Disponível e limpa os dados de quem estava com o item
        $equipamento->update([
            'status' => 'Disponível',
            'requerente' => null,
            'data_emprestimo' => null
        ]);

        return redirect()->route('painel')->with('success', 'Equipamento devolvido!');
    }

    // RF02 - Excluir (Só será permitido se o status for Disponível na View)
    public function destroy($id)
    {
        $equipamento = Equipamento::findOrFail($id);
        $equipamento->delete();
        return redirect()->route('painel');
    }
}
