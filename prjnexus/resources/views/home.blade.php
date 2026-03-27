@php use Illuminate\Support\Str; @endphp 
@extends('layouts.navbar')

@section('content')

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #0056b3 0%, #003d80 100%);
    }

    /* Hero Section Compacta e Profissional */
    .hero {
        background: var(--primary-gradient);
        color: white;
        padding: 40px; /* Reduzido de 100px para 40px */
        border-radius: 24px;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        justify-content:间-between;
        gap: 30px;
        box-shadow: 0 10px 30px rgba(0, 86, 179, 0.1);
    }

    .hero-content {
        flex: 1;
        text-align: left;
    }

    .hero h1 {
        margin: 0;
        font-size: 32px; /* Reduzido de 54px */
        font-weight: 800;
        line-height: 1.2;
    }

    .hero p {
        margin: 10px 0 0;
        font-size: 16px; /* Reduzido de 20px */
        opacity: 0.9;
        max-width: 450px;
    }

    /* Busca Lateralizada e Compacta */
    .search-wrapper {
        flex: 1;
        max-width: 450px;
    }

    .search-container {
        position: relative;
        width: 100%;
    }

    .search-container input {
        width: 100%;
        padding: 16px 25px;
        padding-right: 65px;
        border-radius: 15px;
        border: none;
        background: rgba(255, 255, 255, 0.95);
        font-size: 15px;
        color: #1e293b;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .search-container input::placeholder {
        color: #64748b !important;
        font-weight: 500;
    }

    .search-btn {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        background: var(--secondary);
        color: white;
        border: none;
        width: 45px;
        height: 45px;
        border-radius: 12px;
        cursor: pointer;
        transition: 0.3s;
    }

    .search-btn:hover {
        background: var(--secondary-hover);
        transform: translateY(-50%) scale(1.05);
    }

    /* Feed Grid */
    .header-feed {
        margin-bottom: 25px;
        font-weight: 700;
        font-size: 24px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .feed {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 25px;
    }

    /* Card Otimizado */
    .card-ong {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #f1f5f9;
        transition: 0.3s;
        display: flex;
        flex-direction: column;
    }

    .card-ong:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.08);
    }

    .card-image-wrapper {
        height: 180px; /* Reduzido para mostrar mais cards na tela */
        position: relative;
    }

    .card-ong img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .badge-overlay {
        position: absolute;
        top: 15px;
        left: 15px;
        background: white;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        color: var(--primary);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .card-body {
        padding: 20px;
    }

    .card-body h3 {
        margin: 0 0 8px;
        font-size: 20px;
        color: #0f172a;
    }

    .local {
        font-size: 14px;
        color: #64748b;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .descricao {
        font-size: 14px;
        color: #475569;
        line-height: 1.5;
        margin-bottom: 20px;
    }

    .btn-ver {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: var(--secondary);
        color: white;
        padding: 12px;
        border-radius: 12px;
        text-decoration: none !important;
        font-weight: 700;
        transition: 0.3s;
    }

    .btn-ver:hover {
        background: var(--secondary-hover);
    }

    /* Responsividade */
    @media (max-width: 900px) {
        .hero { flex-direction: column; text-align: center; padding: 30px 20px; }
        .hero-content { text-align: center; }
        .hero p { margin: 10px auto; }
        .search-wrapper { width: 100%; }
    }
</style>

<div class="hero">
    <div class="hero-content">
        <h1><i class="fa-solid fa-hands-holding-circle"></i> Transforme o Mundo</h1>
        <p>Conectamos sua vontade de ajudar às ONGs que mudam realidades diariamente.</p>
    </div>
    
    <div class="search-wrapper">
        <div class="search-container">
            <form action="#" method="GET">
                <input type="text" name="search" placeholder="Causa, ONG ou cidade...">
                <button type="submit" class="search-btn">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<div class="header-feed">
    <i class="fa-solid fa-earth-americas" style="color: var(--primary);"></i>
    Explore Causas
</div>

<div class="feed">
    @forelse($ongs as $ong)
        <div class="card-ong">
            <div class="card-image-wrapper">
                <div class="badge-overlay">{{ $ong->area_atuacao }}</div>
                <img src="https://picsum.photos/600/400?random={{ $ong->id }}" alt="Capa da ONG">
            </div>

            <div class="card-body">
                <h3>{{ $ong->nome_ong }}</h3>
                <div class="local">
                    <i class="fa-solid fa-location-dot" style="color: var(--secondary);"></i> 
                    {{ $ong->cidade }}, {{ $ong->estado }}
                </div>
                <div class="descricao">
                    {{ Str::limit($ong->descricao, 100) }}
                </div>
                <a href="/perfil/ong/{{ $ong->id }}" class="btn-ver">
                    Apoiar Causa <i class="fa-solid fa-chevron-right" style="font-size: 10px;"></i>
                </a>
            </div>
        </div>
    @empty
        <div style="grid-column: 1/-1; text-align: center; padding: 50px; color: #94a3b8;">
            <p>Nenhuma ONG encontrada.</p>
        </div>
    @endforelse
</div>

@endsection