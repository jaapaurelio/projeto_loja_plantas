<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactoController extends Controller
{
    public function create(): View
    {
        return view('contacto');
    }

    public function store(Request $request): RedirectResponse
    {
        $validado = $request->validate([
            'nome' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'assunto' => ['required', 'string', 'min:5', 'max:150'],
            'mensagem' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        Mail::raw("Nome: {$validado['nome']}\nEmail: {$validado['email']}\nAssunto: {$validado['assunto']}\n\nMensagem:\n{$validado['mensagem']}", function ($message) use ($validado) {
            $message->to('geral@lojadeplantas.pt')
                ->subject("Contacto: {$validado['assunto']}")
                ->replyTo($validado['email'], $validado['nome']);
        });

        return redirect()->route('contacto')
            ->with('sucesso', 'Mensagem enviada com sucesso. Entraremos em contacto brevemente.');
    }
}
