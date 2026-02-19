<?php
namespace App\Http\Controllers;

use App\Models\Contato;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContatoController extends Controller
{
    public function index()
    {
        // return "Passou";
        $contatos = Contato::all();
        // dd($contatos); 
        return view('contatos.index', compact('contatos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome'    => 'required|min:6',
            'contato' => 'required|digits:9',
            'email'   => 'required|email',
        ], [
            'nome.required' => 'O nome é obrigatório.',
            'nome.min'      => 'O nome deve ter pelo menos 6 caracteres.',
            'contato.digits' => 'O contato deve ter exatamente 9 dígitos.',
            'email.email'   => 'Informe um endereço de e-mail válido.',
        ]);

        Contato::create($request->all());
        return redirect()->route('contatos.index')->with('success', 'Criado com sucesso!');
    }

    public function show(Contato $contato)
    {
        return view('contatos.show', compact('contato'));
    }

    public function edit(Contato $contato)
    {
        return view('contatos.edit', compact('contato'));
    }
    public function create()
    {
        return view('contatos.create');
    }

    public function update(Request $request, Contato $contato)
    {
        $request->validate([
            'nome'    => 'required|min:6',
            'contato' => [
                'required', 
                'digits:9', 
                Rule::unique('contatos')->ignore($contato->id)
            ],
            'email'   => [
                'required', 
                'email', 
                Rule::unique('contatos')->ignore($contato->id)
            ],
        ],[
            'nome.required' => 'O nome é obrigatório.',
            'nome.min'      => 'O nome deve ter pelo menos 6 caracteres.',
            'contato.digits' => 'O contato deve ter exatamente 9 dígitos.',
            'email.email'   => 'Informe um endereço de e-mail válido.',
        ]);

        $contato->update($request->all());

        return redirect()->route('contatos.index')->with('success', 'Contato atualizado!');
    }
    public function destroy(Contato $contato)
    {
        $contato->delete();
        return redirect()->route('contatos.index')->with('success', 'Contato excluído com sucesso!');
    }
}