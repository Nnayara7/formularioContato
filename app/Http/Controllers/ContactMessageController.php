<?php

namespace App\Http\Controllers;

use App\Actions\SubmitContactMessage;
use App\Http\Requests\StoreContactMessageRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function create(): View
    {
        return view('contact.create');
    }

    public function store(StoreContactMessageRequest $request, SubmitContactMessage $submit): RedirectResponse
    {
        /** @var array{name: string, email: string, phone: string, message: string} $data */
        $data = $request->safe()->only(['name', 'email', 'phone', 'message']);

        $submit->handle($data, $request->file('attachment'), (string) $request->ip());

        return to_route('contact.create')->with('success', 'Mensagem enviada! Responderemos em breve.');
    }
}
