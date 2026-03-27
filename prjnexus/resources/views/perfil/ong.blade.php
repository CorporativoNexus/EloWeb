@extends('layouts.navbar')

@section('content')

<div class="card">
    <h1>Perfil da ONG</h1>

    @if($ong)
        <p><strong>Nome:</strong> {{ $ong->nome_ong }}</p>
        <p><strong>CNPJ:</strong> {{ $ong->cnpj }}</p>
        <p><strong>Descrição:</strong> {{ $ong->descricao }}</p>
        <p><strong>Área:</strong> {{ $ong->area_atuacao }}</p>
        <p><strong>Cidade:</strong> {{ $ong->cidade }}</p>
        <p><strong>Estado:</strong> {{ $ong->estado }}</p>
        <p><strong>Meta:</strong> {{ $ong->meta_doacao }}</p>
    @else
        <p>ONG não encontrada.</p>
    @endif
</div>

@if($ong)
<div class="grid">
    <div class="card">
        <h2>Selos</h2>
        @forelse($ong->selos as $selo)
            <p>{{ $selo->nome }}</p>
        @empty
            <p>Nenhum selo encontrado.</p>
        @endforelse
    </div>

    <div class="card">
        <h2>Avaliações</h2>
        @forelse($ong->avaliacoes as $avaliacao)
            <p>Nota: {{ $avaliacao->nota }}</p>
        @empty
            <p>Nenhuma avaliação encontrada.</p>
        @endforelse
    </div>

    <div class="card">
        <h2>Notícias</h2>
        @forelse($ong->noticias as $noticia)
            <p>{{ $noticia->titulo }}</p>
        @empty
            <p>Nenhuma notícia encontrada.</p>
        @endforelse
    </div>

    <div class="card">
        <h2>Doações Físicas</h2>
        @forelse($ong->doacoesFisicas as $doacao)
            <p>{{ $doacao->tipo_item }} - Quantidade: {{ $doacao->quantidade_item }}</p>
        @empty
            <p>Nenhuma doação física encontrada.</p>
        @endforelse
    </div>

    <div class="card">
        <h2>Doações Financeiras</h2>
        @forelse($ong->doacoesFinanceiras as $doacao)
            <p>R$ {{ $doacao->valor }} - Status: {{ $doacao->status }}</p>
        @empty
            <p>Nenhuma doação financeira encontrada.</p>
        @endforelse
    </div>
</div>
@endif

@endsection