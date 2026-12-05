<p>Nova mensagem enviada pelo formulário de contato.</p>

<ul>
    <li><strong>Nome:</strong> {{ $contactMessage->name }}</li>
    <li><strong>E-mail:</strong> {{ $contactMessage->email }}</li>
    <li><strong>Telefone:</strong> {{ $contactMessage->phone }}</li>
    <li><strong>Enviada em:</strong> {{ $contactMessage->created_at?->format('d/m/Y H:i') }}</li>
</ul>

<p style="white-space: pre-line">{{ $contactMessage->message }}</p>

<p>O arquivo enviado está anexado. Responda este e-mail para falar direto com quem escreveu.</p>
