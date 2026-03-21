<footer class="rodape-principal">
    <div class="container conteudo-rodape">

        <div class="rodape-coluna logo-info">
            <a href="/" class="logo-rodape">
                <img src="{{ asset('img/EloLogo.png') }}" alt="Logotipo ELO" class="logo-img">
                <span class="logo-texto">ELO</span>
            </a>
            <p class="descricao-rodape">
                A ponte segura entre doadores e organizações com impacto social real. Conectando quem quer ajudar com quem sabe fazer.
            </p>
            <address class="contato-info">
                <p><i class="fas fa-map-marker-alt"></i> Av. das Nações Unidas, 1234 - SP</p>
                <p><i class="fas fa-envelope"></i> <a href="mailto:contato@elo.org">contato@elo.org</a></p>
                <p><i class="fas fa-phone"></i> +55 11 99999-9999</p>
            </address>
        </div>

        <div class="rodape-coluna links-grid">
            <h3>Navegação</h3>
            <ul>
                <li><a href="/cadastro/ong">Para ONGs</a></li>
                <li><a href="/login/usuario">Área do Doador</a></li>
            </ul>
        </div>

        <div class="rodape-coluna links-grid">
            <h3>Institucional</h3>
            <ul>
                <li><a href="#">Sobre Nós</a></li>
                <li><a href="#">Governança</a></li>
                <li><a href="#">Transparência</a></li>
                <li><a href="#">FAQ</a></li>
            </ul>
        </div>

        <div class="rodape-coluna">
            <h3>Redes Sociais</h3>
            <p class="descricao-rodape" style="margin-bottom: 10px;">Siga-nos para acompanhar o impacto:</p>
            <div class="redes-sociais">
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" aria-label="Youtube"><i class="fab fa-youtube"></i></a>
            </div>
            <div style="margin-top: 20px;">
                <a href="/login/admin" style="font-size: 11px; color: #4b5563; text-decoration: none;">Acesso Administrativo</a>
            </div>
        </div>

    </div>

    <div class="rodape-inferior">
        <div class="container">
            <p>&copy; {{ date('Y') }} ELO - Conexão Solidária. Todos os direitos reservados.</p>
        </div>
    </div>
</footer>