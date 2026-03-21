@extends('layouts.login')

@section('content')

<style>
    :root {
        --primary-ong: #0056b3;
        --secondary: #ff6b35;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --error-color: #ef4444;
        --border-color: #e2e8f0;
        --bg-section: #f8fafc;
    }

    @keyframes cardEntrance {
        from { opacity: 0; transform: translateY(-15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .cadastro-ong-container {
        max-width: 600px;
        width: 100%;
        background: white;
        padding: 35px;
        border-radius: 28px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.06);
        position: relative;
        animation: cardEntrance 0.6s ease-out;
        margin: 20px auto;
    }

    .btn-voltar-topo {
        position: absolute; top: 20px; left: 20px; color: #94a3b8;
        width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;
        border-radius: 50%; background: #f1f5f9; text-decoration: none; transition: 0.3s;
    }

    .cadastro-ong-container h2 { color: var(--primary-ong); font-size: 24px; text-align: center; margin-bottom: 5px; font-weight: 800; }
    .subtitle { text-align: center; color: var(--text-muted); margin-bottom: 25px; font-size: 14px; }

    .section-title {
        font-size: 13px; text-transform: uppercase; letter-spacing: 1px; color: var(--primary-ong);
        font-weight: 700; margin: 25px 0 15px 5px; display: flex; align-items: center; gap: 8px;
    }

    .section-title::after { content: ""; flex: 1; height: 1px; background: #f1f5f9; }

    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

    .input-group { position: relative; width: 100%; margin-bottom: 5px; }
    
    .input-group i {
        position: absolute; left: 15px; top: 50%; transform: translateY(-50%);
        color: #94a3b8; font-size: 14px; z-index: 5; pointer-events: none;
    }

    .input-group.textarea-group i { top: 20px; transform: none; }

    input, textarea, select {
        width: 100%;
        padding: 12px 12px 12px 42px !important;
        border: 2px solid var(--border-color);
        border-radius: 12px;
        font-size: 14px;
        color: #000;
        font-weight: 600;
        background: #fcfcfc;
        transition: 0.3s;
        display: block;
    }

    select {
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 15px center;
        background-size: 12px;
    }

    textarea { height: 90px; resize: none; padding-top: 12px !important; }

    input:focus, textarea:focus, select:focus { outline: none; border-color: var(--primary-ong); background: #fff; }

    .error-msg { color: var(--error-color); font-size: 11px; margin-bottom: 10px; display: block; font-weight: 600; margin-left: 5px; }

    .btn-cadastrar {
        width: 100%; background: var(--primary-ong); color: white; padding: 16px;
        border: none; border-radius: 12px; font-size: 16px; font-weight: 700;
        cursor: pointer; margin-top: 20px; box-shadow: 0 8px 15px rgba(0, 86, 179, 0.2);
        transition: 0.3s;
    }
    .btn-cadastrar:hover { filter: brightness(1.1); transform: translateY(-1px); }
</style>

<div class="cadastro-ong-container">
    <a href="/acesso" class="btn-voltar-topo"><i class="fa-solid fa-chevron-left"></i></a>

    <h2>Cadastre sua ONG</h2>
    <p class="subtitle">Conecte sua causa a doadores no Elo.</p>

    <form method="POST" action="/cadastro/ong">
        @csrf
        
        <div class="section-title"><i class="fa-solid fa-user-shield"></i> Responsável</div>

        <div class="input-group">
            <i class="fa-solid fa-user"></i>
            <input type="text" name="nome_usuario" placeholder="Nome do Responsável" value="{{ old('nome_usuario') }}" required>
        </div>

        <div class="form-row">
            <div class="input-group">
                <i class="fa-solid fa-id-card"></i>
                <input type="text" name="cpf" placeholder="CPF" maxlength="11" required>
            </div>
            <div class="input-group">
                <i class="fa-solid fa-phone"></i>
                <input type="text" name="telefone" placeholder="Telefone" required>
            </div>
        </div>

        <div class="section-title"><i class="fa-solid fa-location-dot"></i> Localização da ONG</div>

        <div class="input-group">
            <i class="fa-solid fa-envelope-open-text"></i>
            <input type="text" name="cep" id="cep" placeholder="CEP" maxlength="8" required>
        </div>

        <div class="form-row">
            <div>
                <div class="input-group">
                    <i class="fa-solid fa-map"></i>
                    <select name="estado" id="estado" required>
                        <option value="" disabled selected>UF (Estado)</option>
                        @foreach(['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'] as $uf)
                            <option value="{{ $uf }}" {{ old('estado') == $uf ? 'selected' : '' }}>{{ $uf }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <div class="input-group">
                    <i class="fa-solid fa-city"></i>
                    <select name="cidade" id="cidade" required>
                        <option value="" disabled selected>Cidade</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="section-title"><i class="fa-solid fa-house-heart"></i> Detalhes da ONG</div>

        <div class="input-group">
            <i class="fa-solid fa-building"></i>
            <input type="text" name="nome_ong" placeholder="Nome da Instituição" value="{{ old('nome_ong') }}" required>
        </div>

        <div class="form-row">
            <div class="input-group">
                <i class="fa-solid fa-file-invoice"></i>
                <input type="text" name="cnpj" placeholder="CNPJ" maxlength="14" required>
            </div>
            <div class="input-group">
                <i class="fa-solid fa-hand-holding-heart"></i>
                <input type="text" name="area_atuacao" placeholder="Área de Atuação" required>
            </div>
        </div>

        <div class="input-group textarea-group">
            <i class="fa-solid fa-comment-dots"></i>
            <textarea name="descricao" placeholder="Missão da ONG..." required>{{ old('descricao') }}</textarea>
        </div>

        <div class="section-title"><i class="fa-solid fa-key"></i> Acesso</div>

        <div class="input-group">
            <i class="fa-solid fa-envelope"></i>
            <input type="email" name="email" placeholder="E-mail oficial" required>
        </div>

        <div class="form-row">
            <div class="input-group">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" placeholder="Senha" required>
            </div>
            <div class="input-group">
                <i class="fa-solid fa-shield-halved"></i>
                <input type="password" name="password_confirmation" placeholder="Confirmar" required>
            </div>
        </div>

        <button type="submit" class="btn-cadastrar">Finalizar Cadastro</button>
    </form>
</div>

<script>
    // Lógica para carregar TODAS as cidades do Brasil via API do IBGE
    document.getElementById('estado').addEventListener('change', function() {
        const uf = this.value;
        const cidadeSelect = document.getElementById('cidade');
        
        cidadeSelect.innerHTML = '<option value="" disabled selected>Carregando...</option>';

        fetch(`https://servicodados.ibge.gov.br/api/v1/localidades/estados/${uf}/municipios`)
            .then(response => response.json())
            .then(data => {
                cidadeSelect.innerHTML = '<option value="" disabled selected>Escolha a Cidade</option>';
                // Ordena por nome
                data.sort((a, b) => a.nome.localeCompare(b.nome));
                
                data.forEach(cidade => {
                    const option = document.createElement('option');
                    option.value = cidade.nome;
                    option.textContent = cidade.nome;
                    cidadeSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Erro ao buscar cidades:', error);
                cidadeSelect.innerHTML = '<option value="" disabled selected>Erro ao carregar</option>';
            });
    });
</script>

@endsection