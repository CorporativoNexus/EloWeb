@extends('layouts.navbar')

@section('content')

<style>
    /* Fundo suave com leve gradiente para dar profundidade */
    body {
        background: radial-gradient(circle at top right, #fdfdfd, #f1f5f9);
    }

    .feed-container {
        max-width: 900px;
        margin: 60px auto;
        padding: 0 20px;
    }

    /* Cabeçalho Estilo "Hero Section" */
    .feed-header {
        position: relative;
        background: linear-gradient(135deg, #0056b3 0%, #003d82 100%);
        padding: 60px 40px;
        border-radius: 30px;
        color: white;
        text-align: left;
        margin-bottom: 50px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0, 86, 179, 0.15);
    }

    /* Elementos decorativos no header */
    .feed-header::after {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .feed-header h1 {
        font-size: 36px;
        font-weight: 800;
        margin: 0;
        letter-spacing: -1px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .feed-header p {
        font-size: 18px;
        opacity: 0.9;
        margin-top: 10px;
        max-width: 500px;
        line-height: 1.5;
    }

    /* Cards de Notícia Estilo Social-UI */
    .noticia-card {
        background: white;
        padding: 35px;
        border-radius: 24px;
        border: 1px solid rgba(226, 232, 240, 0.8);
        margin-bottom: 30px;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        position: relative;
        display: flex;
        flex-direction: column;
    }

    .noticia-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
        border-color: #0056b3;
    }

    /* Meta dados (Data e Tipo) */
    .noticia-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .badge-tipo {
        background: rgba(0, 86, 179, 0.1);
        color: #0056b3;
        padding: 6px 16px;
        border-radius: 100px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .noticia-date {
        font-size: 13px;
        color: #94a3b8;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .noticia-card h2 {
        color: #1e293b;
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 15px;
        line-height: 1.3;
        transition: color 0.3s;
    }

    .noticia-card:hover h2 {
        color: #0056b3;
    }

    .noticia-resumo {
        color: #475569;
        font-size: 16px;
        font-weight: 600;
        line-height: 1.6;
        margin-bottom: 15px;
        padding-left: 15px;
        border-left: 3px solid #ff6b35; /* Laranja de destaque */
    }

    .noticia-conteudo {
        color: #64748b;
        font-size: 15px;
        line-height: 1.7;
        margin-bottom: 25px;
    }

    /* Botão de Ação "Ler Mais" Customizado */
    .btn-read-more {
        align-self: flex-start;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #ff6b35;
        text-decoration: none;
        font-weight: 800;
        font-size: 15px;
        padding: 10px 0;
        position: relative;
        transition: 0.3s;
    }

    .btn-read-more:hover {
        gap: 15px;
    }

    /* Estado Vazio */
    .empty-state {
        background: white;
        border-radius: 30px;
        padding: 80px 40px;
        text-align: center;
        border: 2px dashed #cbd5e1;
    }

    .empty-state i {
        font-size: 60px;
        color: #cbd5e1;
        margin-bottom: 20px;
    }

    /* Animação de entrada dos cards */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .noticia-card {
        animation: fadeInUp 0.5s ease backwards;
    }
</style>

<div class="feed-container">
    {{-- Cabeçalho Estilizado --}}
    <header class="feed-header">
        <h1><i class="fa-solid fa-newspaper"></i> Notícias e Campanhas</h1>
        <p>Acompanhe as ações aprovadas e o impacto real das ONGs em nossa comunidade.</p>
    </header>

    {{-- Listagem com Animação --}}
    @forelse($noticias as $index => $noticia)
        <article class="noticia-card" style="animation-delay: {{ $index * 0.1 }}s">
            <div class="noticia-meta">
                <span class="badge-tipo">{{ $noticia->tipo }}</span>
                <span class="noticia-date">
                    <i class="fa-regular fa-calendar"></i> 
                    {{ $noticia->created_at ? $noticia->created_at->format('d/m/Y') : 'Recentemente' }}
                </span>
            </div>

            <h2>{{ $noticia->titulo }}</h2>
            
            <p class="noticia-resumo">{{ $noticia->resumo }}</p>
            
            <p class="noticia-conteudo">
                {{ Str::limit($noticia->conteudo, 300) }}
            </p>
            
            <a href="/noticias/{{ $noticia->id }}" class="btn-read-more">
                Continuar lendo <i class="fa-solid fa-arrow-right-long"></i>
            </a>
        </article>
    @empty
        <div class="empty-state">
            <i class="fa-solid fa-cloud-moon"></i>
            <h3>Silêncio por aqui...</h3>
            <p>Nenhuma notícia aprovada ainda. Fique atento às atualizações!</p>
        </div>
    @endforelse
</div>

@endsection