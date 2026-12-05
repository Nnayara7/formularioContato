@extends('layouts.app')

@section('title', 'Fale conosco')

@section('content')
    <h1>Fale conosco</h1>

    @if (session('success'))
        <p class="alert" role="status">{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('contact.store') }}" enctype="multipart/form-data" novalidate>
        @csrf

        @foreach ([
            ['name', 'Nome', 'text', 'name'],
            ['email', 'E-mail', 'email', 'email'],
            ['phone', 'Telefone com DDD', 'tel', 'tel'],
        ] as [$field, $label, $type, $autocomplete])
            <label for="{{ $field }}">{{ $label }}</label>
            <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}"
                   value="{{ old($field) }}" required
                   @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
            @error($field) <p class="error" id="{{ $field }}-error">{{ $message }}</p> @enderror
        @endforeach

        <label for="message">Mensagem</label>
        <textarea id="message" name="message" required
                  @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
        @error('message') <p class="error" id="message-error">{{ $message }}</p> @enderror

        <label for="attachment">Arquivo</label>
        <input id="attachment" name="attachment" type="file" required
               accept="{{ collect(config('contact.attachment.mimes'))->map(fn ($ext) => ".$ext")->join(',') }}"
               aria-describedby="attachment-hint @error('attachment') attachment-error @enderror"
               @error('attachment') aria-invalid="true" @enderror>
        <p class="hint" id="attachment-hint">PDF, DOC, DOCX, TXT ou ODT, até 500 KB.</p>
        @error('attachment') <p class="error" id="attachment-error">{{ $message }}</p> @enderror

        <button type="submit">Enviar</button>
    </form>
@endsection
