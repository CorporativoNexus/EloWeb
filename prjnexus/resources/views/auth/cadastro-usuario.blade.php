@extends('layouts.login')

@section('content')

<style>
    :root {
        --primary: #0056b3;
        --primary-hover: #004494;
        --secondary: #ff6b35;
        --secondary-hover: #e55a2b;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --border-color: #cbd5e1;
        --error: #ef4444;
        --success: #22c55e;
    }

    /* Estilo para os alertas de erro/sucesso no topo */
    .alert {
        padding: 14px;
        border-radius: 12px;
        margin-bottom: 20px;
        font-size: 14px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        border: 1px solid transparent;
        animation: fadeInDown 0.5s ease-out;
    }
    .alert-error { background: #fef2f2; color: var(--error); border-color: #fee2e2; }
    .alert-success { background: #f0fdf4; color: var(--success); border-color: #dcfce7; }

    /* Mensagem de erro abaixo de cada input específico */
    .error-field {
        color: var(--error);
        font-size: 11px;
        font-weight: 700;
        margin-top: 4px;
        display: block;
        margin-left: 5px;
    }

    input.is-invalid, select.is-invalid { 
        border-color: var(--error) !important; 
        background-color: #fffafb;
    }
    
    @keyframes cardEntrance { from { opacity: 0; transform: translateY(-15px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes fadeInDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }

    .cadastro-container { max-width: 550px; width: 100%; background: white; padding: 30px 35px; border-radius: 28px; box-shadow: 0 20px 40px rgba(0,0,0,0.06); position: relative; animation: cardEntrance 0.6s ease-out; margin: 20px auto; }
    .btn-voltar-topo { position: absolute; top: 20px; left: 20px; color: #94a3b8; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #f1f5f9; text-decoration: none; transition: 0.3s; }
    .cadastro-container h2 { color: var(--primary); font-size: 24px; text-align: center; margin-bottom: 5px; font-weight: 800; }
    .subtitle { text-align: center; color: var(--text-muted); margin-bottom: 25px; font-size: 14px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .form-group { margin-bottom: 15px; position: relative; }
    .form-group i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 14px; z-index: 2; }
    
    input, select { width: 100%; padding: 12px 12px 12px 42px; border: 1.5px solid var(--border-color); border-radius: 12px; font-size: 14px; color: #000; font-weight: 600; background: #ffffff; transition: 0.3s; appearance: none; }
    input:focus, select:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.1); }
    
    .btn-submit { width: 100%; background: var(--secondary); color: white; padding: 16px; border: none; border-radius: 12px; font-size: 16px; font-weight: 700; cursor: pointer; margin-top: 10px; transition: 0.3s; box-shadow: 0 8px 15px rgba(255, 107, 53, 0.2); }
    .btn-submit:hover { background: var(--secondary-hover); transform: translateY(-2px); }
    .login-link { text-align: center; margin-top: 20px; font-size: 13px; color: var(--text-main); }
    .login-link a { color: var(--primary); font-weight: 700; text-decoration: none; }
</style>

<div class="cadastro-container">
    <a href="/acesso" class="btn-voltar-topo"><i class="fa-solid fa-chevron-left"></i></a>

    <h2>Criar sua Conta</h2>
    <p class="subtitle">Sua jornada de solidariedade começa aqui.</p>

    {{-- MENSAGEM DE SUCESSO --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    {{-- MENSAGEM DE ERRO GERAL --}}
    @if($errors->any())
        <div class="alert alert-error">
            <i class="fa-solid fa-circle-exclamation"></i> 
            @if($errors->has('erro'))
                {{ $errors->first('erro') }}
            @else
                Ops! Verifique os campos em vermelho abaixo.
            @endif
        </div>
    @endif

    <form method="POST" action="/cadastro/usuario">
        @csrf

        {{-- Nome Usuário --}}
        <div class="form-group">
            <i class="fa-solid fa-user"></i>
            <input type="text" name="nome_usuario" placeholder="Nome completo" value="{{ old('nome_usuario') }}" class="{{ $errors->has('nome_usuario') ? 'is-invalid' : '' }}" required>
            @error('nome_usuario') <span class="error-field">{{ $message }}</span> @enderror
        </div>

        {{-- Email --}}
        <div class="form-group">
            <i class="fa-solid fa-envelope"></i>
            <input type="email" name="email" placeholder="E-mail" value="{{ old('email') }}" class="{{ $errors->has('email') ? 'is-invalid' : '' }}" required>
            @error('email') <span class="error-field">{{ $message }}</span> @enderror
        </div>

        <div class="form-row">
            {{-- CPF --}}
            <div class="form-group">
                <i class="fa-solid fa-address-card"></i>
                <input type="text" name="cpf" placeholder="CPF" maxlength="14" value="{{ old('cpf') }}" class="{{ $errors->has('cpf') ? 'is-invalid' : '' }}" required>
                @error('cpf') <span class="error-field">{{ $message }}</span> @enderror
            </div>
            {{-- Telefone --}}
            <div class="form-group">
                <i class="fa-solid fa-phone"></i>
                <input type="text" name="telefone" placeholder="WhatsApp" value="{{ old('telefone') }}" class="{{ $errors->has('telefone') ? 'is-invalid' : '' }}" required>
                @error('telefone') <span class="error-field">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="form-row">
            {{-- ESTADO --}}
            <div class="form-group">
                <i class="fa-solid fa-map"></i>
                <select name="estado" id="estado" class="{{ $errors->has('estado') ? 'is-invalid' : '' }}" required>
                    <option value="" disabled selected>UF</option>
                    @foreach(['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'] as $uf)
                        <option value="{{ $uf }}" {{ old('estado') == $uf ? 'selected' : '' }}>{{ $uf }}</option>
                    @endforeach
                </select>
                @error('estado') <span class="error-field">{{ $message }}</span> @enderror
            </div>

            {{-- CIDADE --}}
            <div class="form-group">
                <i class="fa-solid fa-location-dot"></i>
                <select name="cidade" id="cidade" class="{{ $errors->has('cidade') ? 'is-invalid' : '' }}" required>
                    <option value="" disabled selected>Cidade</option>
                    @if(old('cidade'))
                        <option value="{{ old('cidade') }}" selected>{{ old('cidade') }}</option>
                    @endif
                </select>
                @error('cidade') <span class="error-field">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="form-row">
            {{-- Senha --}}
            <div class="form-group">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" placeholder="Senha" class="{{ $errors->has('password') ? 'is-invalid' : '' }}" required>
                @error('password') <span class="error-field">{{ $message }}</span> @enderror
            </div>
            {{-- Confirmar Senha --}}
            <div class="form-group">
                <i class="fa-solid fa-shield-halved"></i>
                <input type="password" name="password_confirmation" placeholder="Confirmar" required>
            </div>
        </div>

        <button type="submit" class="btn-submit">Finalizar Cadastro</button>

        <div class="login-link">
            Já possui cadastro? <a href="/login/usuario">Fazer Login</a>
        </div>
    </form>
</div>

<script>
    // Lógica para carregar cidades via API IBGE
    document.getElementById('estado').addEventListener('change', function() {
        const uf = this.value;
        const cidadeSelect = document.getElementById('cidade');
        
        cidadeSelect.innerHTML = '<option value="" disabled selected>Carregando...</option>';

        fetch(`https://servicodados.ibge.gov.br/api/v1/localidades/estados/${uf}/municipios`)
            .then(response => response.json())
            .then(data => {
                cidadeSelect.innerHTML = '<option value="" disabled selected>Selecione a Cidade</option>';
                data.sort((a, b) => a.nome.localeCompare(b.nome)).forEach(cidade => {
                    const option = document.createElement('option');
                    option.value = cidade.nome;
                    option.textContent = cidade.nome;
                    cidadeSelect.appendChild(option);
                });
            })
            .catch(error => {
                cidadeSelect.innerHTML = '<option value="" disabled selected>Erro ao carregar</option>';
            });
    });
</script>

@endsection