<?php

namespace Database\Seeders;

use App\Models\Ong;
use App\Models\Usuario;
use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DashboardFakeSeeder extends Seeder
{
    // ─────────────────────────────────────────
    // Dados brasileiros reais
    // ─────────────────────────────────────────

    private array $nomesMasculinos = [
        'Gabriel',
        'Lucas',
        'Matheus',
        'Pedro',
        'Rafael',
        'Bruno',
        'Felipe',
        'Eduardo',
        'Gustavo',
        'Henrique',
        'Diego',
        'Thiago',
        'Vinícius',
        'Leonardo',
        'Rodrigo',
        'Anderson',
        'Marcelo',
        'Alexandre',
        'Leandro',
        'Fábio',
        'Caio',
        'Murilo',
        'Igor',
        'Renato',
        'Danilo',
    ];

    private array $nomesFemininos = [
        'Ana',
        'Beatriz',
        'Camila',
        'Fernanda',
        'Juliana',
        'Larissa',
        'Mariana',
        'Natália',
        'Patrícia',
        'Renata',
        'Aline',
        'Bruna',
        'Carolina',
        'Débora',
        'Érica',
        'Gabriela',
        'Helena',
        'Isabela',
        'Jéssica',
        'Karen',
        'Letícia',
        'Michelle',
        'Priscila',
        'Sabrina',
        'Tatiane',
        'Vanessa',
        'Amanda',
        'Bianca',
    ];

    private array $sobrenomes = [
        'Silva',
        'Santos',
        'Oliveira',
        'Souza',
        'Rodrigues',
        'Ferreira',
        'Alves',
        'Pereira',
        'Lima',
        'Gomes',
        'Costa',
        'Ribeiro',
        'Martins',
        'Carvalho',
        'Rocha',
        'Nascimento',
        'Barbosa',
        'Moura',
        'Cardoso',
        'Mendes',
        'Freitas',
        'Castro',
        'Araújo',
        'Vieira',
        'Pinto',
        'Teixeira',
        'Nunes',
        'Monteiro',
        'Dias',
        'Cunha',
    ];

    private array $localidades = [
        ['estado' => 'SP', 'cidades' => ['São Paulo', 'Campinas', 'Guarulhos', 'Santo André', 'Osasco', 'Ribeirão Preto', 'Sorocaba', 'São Bernardo do Campo']],
        ['estado' => 'RJ', 'cidades' => ['Rio de Janeiro', 'Niterói', 'Nova Iguaçu', 'Duque de Caxias', 'São Gonçalo', 'Petrópolis']],
        ['estado' => 'MG', 'cidades' => ['Belo Horizonte', 'Uberlândia', 'Contagem', 'Juiz de Fora', 'Montes Claros', 'Betim']],
        ['estado' => 'RS', 'cidades' => ['Porto Alegre', 'Caxias do Sul', 'Pelotas', 'Canoas', 'Santa Maria', 'Gravataí']],
        ['estado' => 'BA', 'cidades' => ['Salvador', 'Feira de Santana', 'Vitória da Conquista', 'Camaçari', 'Itabuna']],
        ['estado' => 'PR', 'cidades' => ['Curitiba', 'Londrina', 'Maringá', 'Ponta Grossa', 'Cascavel', 'São José dos Pinhais']],
        ['estado' => 'CE', 'cidades' => ['Fortaleza', 'Caucaia', 'Juazeiro do Norte', 'Maracanaú', 'Sobral']],
        ['estado' => 'PE', 'cidades' => ['Recife', 'Caruaru', 'Olinda', 'Petrolina', 'Paulista', 'Jaboatão dos Guararapes']],
        ['estado' => 'SC', 'cidades' => ['Florianópolis', 'Joinville', 'Blumenau', 'São José', 'Chapecó']],
        ['estado' => 'GO', 'cidades' => ['Goiânia', 'Aparecida de Goiânia', 'Anápolis', 'Rio Verde']],
        ['estado' => 'ES', 'cidades' => ['Vitória', 'Vila Velha', 'Serra', 'Cariacica', 'Cachoeiro de Itapemirim']],
        ['estado' => 'MT', 'cidades' => ['Cuiabá', 'Várzea Grande', 'Rondonópolis', 'Sinop']],
        ['estado' => 'PA', 'cidades' => ['Belém', 'Ananindeua', 'Santarém', 'Marabá']],
        ['estado' => 'AM', 'cidades' => ['Manaus', 'Parintins', 'Itacoatiara', 'Tefé']],
        ['estado' => 'DF', 'cidades' => ['Brasília', 'Ceilândia', 'Taguatinga', 'Samambaia']],
    ];

    private array $dominiosEmail = [
        'gmail.com',
        'hotmail.com',
        'outlook.com',
        'yahoo.com.br',
        'icloud.com',
        'uol.com.br',
        'bol.com.br',
    ];

    // ─────────────────────────────────────────
    // Dados de ONGs por categoria
    // ─────────────────────────────────────────

    private array $dadosOngs = [
        'Educação' => [
            'nomes' => [
                'Instituto Aprender Sempre',
                'Fundação Caminhos do Saber',
                'ONG Escola Viva',
                'Projeto Futuro Brilhante',
                'Associação Educar para Transformar',
                'Instituto Semente do Conhecimento',
                'Projeto Lápis e Sonhos',
                'Fundação Luz do Saber',
                'ONG Letras que Mudam Vidas',
                'Instituto Crescer com Educação',
            ],
            'descricoes' => [
                'Oferecemos reforço escolar gratuito para crianças e adolescentes em situação de vulnerabilidade social.',
                'Promovemos acesso à educação de qualidade em comunidades periféricas por meio de aulas, materiais e mentoria.',
                'Trabalhamos com jovens de 6 a 18 anos oferecendo educação complementar, arte e esporte.',
                'Desenvolvemos programas de alfabetização para adultos e jovens que não concluíram o ensino básico.',
                'Levamos tecnologia e computadores para escolas públicas em regiões de baixo IDH.',
            ],
        ],
        'Saúde' => [
            'nomes' => [
                'Instituto Vida e Saúde',
                'Fundação Cuidar Bem',
                'ONG Saúde para Todos',
                'Projeto Bem-Estar Comunitário',
                'Associação Mão que Cura',
                'Instituto Saúde Solidária',
                'ONG Cuidado sem Fronteiras',
                'Projeto Medicina Solidária',
                'Fundação Saúde é Direito',
                'Instituto Coração Saudável',
            ],
            'descricoes' => [
                'Realizamos atendimentos médicos e odontológicos gratuitos em comunidades sem acesso ao sistema público de saúde.',
                'Levamos equipes de saúde a regiões remotas para consultas, exames e distribuição de medicamentos.',
                'Promovemos campanhas de prevenção e cuidados básicos de saúde em bairros de baixa renda.',
                'Oferecemos suporte psicológico gratuito para famílias em situação de vulnerabilidade emocional.',
                'Realizamos cirurgias eletivas e tratamentos especializados para pessoas sem acesso ao sistema de saúde.',
            ],
        ],
        'Meio Ambiente' => [
            'nomes' => [
                'Instituto Terra Viva',
                'Fundação Preservar Mais',
                'ONG Verde Futuro',
                'Projeto Raízes do Brasil',
                'Associação Planeta Limpo',
                'Instituto Guardiões da Natureza',
                'ONG Amazônia Viva',
                'Projeto Reflorestamento Brasil',
                'Fundação Água Limpa',
                'Instituto Cerrado Sustentável',
            ],
            'descricoes' => [
                'Realizamos plantio de árvores nativas e reflorestamento em áreas degradadas da Mata Atlântica.',
                'Promovemos educação ambiental nas escolas públicas e coleta seletiva em comunidades.',
                'Trabalhamos com comunidades ribeirinhas para preservação dos recursos hídricos da região amazônica.',
                'Desenvolvemos projetos de energia renovável em comunidades isoladas sem acesso à rede elétrica.',
                'Monitoramos e combatemos o desmatamento ilegal em biomas brasileiros ameaçados.',
            ],
        ],
        'Animais' => [
            'nomes' => [
                'Instituto Patinhas Felizes',
                'ONG Adote um Amigo',
                'Projeto Lar Animal',
                'Associação Resgate Animal',
                'Instituto Vida Animal',
                'ONG Amigos de Patas',
                'Projeto Asas e Patas',
                'Fundação Proteção Animal Brasil',
            ],
            'descricoes' => [
                'Resgatamos animais em situação de maus-tratos, fornecemos cuidados veterinários e buscamos lares responsáveis.',
                'Mantemos um abrigo para cães e gatos abandonados, com castração gratuita e campanhas de adoção.',
                'Trabalhamos com a proteção de animais silvestres vítimas do tráfico e do desmatamento.',
                'Realizamos castrações gratuitas em comunidades de baixa renda para controle populacional de animais.',
            ],
        ],
        'Assistência Social' => [
            'nomes' => [
                'Instituto Mão Amiga',
                'Fundação Esperança Viva',
                'ONG Lar Solidário',
                'Projeto Recomeço',
                'Associação Amparo Social',
                'Instituto Abraço Fraterno',
                'ONG Dignidade para Todos',
                'Projeto Acolher',
                'Fundação Novo Caminho',
                'Instituto Cidadania Ativa',
            ],
            'descricoes' => [
                'Atendemos famílias em situação de extrema pobreza com distribuição de alimentos, roupas e apoio psicossocial.',
                'Acolhemos mulheres em situação de violência doméstica, oferecendo abrigo, suporte jurídico e reintegração social.',
                'Trabalhamos com pessoas em situação de rua, oferecendo refeições, higiene pessoal e encaminhamento para serviços sociais.',
                'Oferecemos cursos profissionalizantes gratuitos para jovens e adultos em situação de vulnerabilidade.',
                'Distribuímos cestas básicas e kits de higiene para famílias em situação de insegurança alimentar.',
            ],
        ],
        'Cultura e Arte' => [
            'nomes' => [
                'Instituto Arte sem Fronteiras',
                'ONG Cultura Viva',
                'Projeto Palco para Todos',
                'Associação Expressão Livre',
                'Instituto Música que Transforma',
                'ONG Teatro e Cidadania',
            ],
            'descricoes' => [
                'Levamos oficinas de música, teatro e artes visuais para crianças e jovens de comunidades periféricas.',
                'Promovemos festivais culturais gratuitos que valorizam a cultura popular brasileira.',
                'Oferecemos bolsas para jovens talentos artísticos de baixa renda continuarem seus estudos.',
            ],
        ],
    ];

    // ─────────────────────────────────────────
    // Execução principal
    // ─────────────────────────────────────────

    public function run(): void
    {

        $nomesOngUsados = [];
        $emailsUsados = [];
        $cnpjsUsados = [];

        // Distribuição de usuários ao longo dos últimos 24 meses
        // começa com poucos e cresce progressivamente
        $distribuicao = $this->gerarDistribuicao(totalUsuarios: 150, meses: 24);

        $this->command->info('Criando usuários e ONGs...');

        $totalOngs = 0;
        $metaOngs = 60;

        foreach ($distribuicao as $mesAtras => $qtdUsuarios) {
            $dataBase = Carbon::now()->subMonths($mesAtras);

            for ($u = 0; $u < $qtdUsuarios; $u++) {
                // Gera nome e e-mail únicos
                [$nome, $email] = $this->gerarNomeEmail($emailsUsados);
                $emailsUsados[] = $email;

                // Define se será responsável de ONG ou usuário comum
                // Força mais responsaveis_ong no início pra garantir as 60 ONGs
                $chancOng = $totalOngs < $metaOngs ? 0.45 : 0.15;
                $tipo = (mt_rand() / mt_getrandmax()) < $chancOng
                    ? 'responsavel_ong'
                    : 'usuario';

                $localidade = $this->localidades[array_rand($this->localidades)];
                $cidade = $localidade['cidades'][array_rand($localidade['cidades'])];

                $usuario = Usuario::create([
                    'nome_usuario' => $nome,
                    'email' => $email,
                    'telefone' => $this->gerarTelefone(),
                    'tipo_usuario' => $tipo,
                    'password' => Hash::make('123456'),
                    'cidade' => $cidade,
                    'estado' => $localidade['estado'],
                    'created_at' => $dataBase->copy()->addDays(rand(0, 27))->addHours(rand(6, 22)),
                    'updated_at' => now(),
                ]);

                // Cria ONG para responsáveis (respeitando o limite de 60)
                if ($tipo === 'responsavel_ong' && $totalOngs < $metaOngs) {
                    $this->criarOng($usuario, $dataBase, $cnpjsUsados, $nomesOngUsados);
                    $cnpjsUsados[] = true; // só pra contar
                    $totalOngs++;
                }
            }
        }

        $this->command->info("✅ Concluído: 150 usuários e {$totalOngs} ONGs criados com dados brasileiros reais.");
    }

    // ─────────────────────────────────────────
    // Criação de ONG
    // ─────────────────────────────────────────

    private function criarOng(Usuario $usuario, Carbon $dataBase, array &$cnpjsUsados, array &$nomesOngUsados): void
    {
        $categorias = array_keys($this->dadosOngs);
        $categoria = $categorias[array_rand($categorias)];
        $dados = $this->dadosOngs[$categoria];

        $descricao = $dados['descricoes'][array_rand($dados['descricoes'])];

        // 🔥 Gera nome único sem ficar feio
        do {
            $nomeBase = $dados['nomes'][array_rand($dados['nomes'])];
            $nomeOng = $nomeBase . ' - ' . $usuario->cidade;
        } while (in_array($nomeOng, $nomesOngUsados));

        $nomesOngUsados[] = $nomeOng;

        $dataCriacao = $dataBase->copy()->addDays(rand(1, 30))->addHours(rand(8, 18));

        $mesesAtras = Carbon::now()->diffInMonths($dataCriacao);
        $aprovacao = match (true) {
            $mesesAtras >= 6 => (rand(0, 100) < 90) ? 'aprovada' : 'pendente',
            $mesesAtras >= 2 => (rand(0, 100) < 70) ? 'aprovada' : 'pendente',
            default => (rand(0, 100) < 40) ? 'aprovada' : 'pendente',
        };

        Ong::create([
            'usuario_id' => $usuario->id,
            'nome_ong' => $nomeOng,
            'cnpj' => $this->gerarCnpj(),
            'area_atuacao' => $categoria,
            'cidade' => $usuario->cidade,
            'estado' => $usuario->estado,
            'cep' => $this->gerarCep($usuario->estado),
            'descricao' => $descricao,
            'aprovacao' => $aprovacao,
            'created_at' => $dataCriacao,
            'updated_at' => now(),
        ]);
    }

    // ─────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────

    /**
     * Gera uma distribuição crescente de usuários por mês.
     * Mês mais antigo = poucos usuários. Mês mais recente = mais usuários.
     */
    private function gerarDistribuicao(int $totalUsuarios, int $meses): array
    {
        // Pesos crescentes: mês 23 (mais antigo) tem peso 1, mês 0 (atual) tem peso $meses
        $pesos = [];
        for ($i = $meses - 1; $i >= 0; $i--) {
            $pesos[$i] = ($meses - $i);
        }

        $somaPesos = array_sum($pesos);
        $distribuicao = [];

        foreach ($pesos as $mes => $peso) {
            $distribuicao[$mes] = max(1, (int) round($totalUsuarios * $peso / $somaPesos));
        }

        // Ajuste fino para bater exatamente 150
        $diferenca = $totalUsuarios - array_sum($distribuicao);
        $distribuicao[0] += $diferenca;

        return $distribuicao;
    }

    private function gerarNomeEmail(array $emailsUsados): array
    {
        $genero = rand(0, 1) === 0 ? 'm' : 'f';

        $primeiroNome = $genero === 'm'
            ? $this->nomesMasculinos[array_rand($this->nomesMasculinos)]
            : $this->nomesFemininos[array_rand($this->nomesFemininos)];

        $sobrenome = $this->sobrenomes[array_rand($this->sobrenomes)];
        $nome = "$primeiroNome $sobrenome";

        // E-mail baseado no nome real
        $base = strtolower($this->removerAcentos($primeiroNome) . '.' . $this->removerAcentos($sobrenome));
        $dominio = $this->dominiosEmail[array_rand($this->dominiosEmail)];

        // Garante unicidade adicionando número se necessário
        $email = "$base@$dominio";
        $tentativas = 0;
        while (in_array($email, $emailsUsados)) {
            $num = rand(1, 999);
            $email = "$base$num@$dominio";
            if (++$tentativas > 20) {
                $email = $base . uniqid() . '@' . $dominio;
                break;
            }
        }

        return [$nome, $email];
    }

    private function gerarTelefone(): string
    {
        $ddds = [
            '11',
            '12',
            '13',
            '14',
            '15',
            '16',
            '17',
            '18',
            '19',
            '21',
            '22',
            '24',
            '27',
            '28',
            '31',
            '32',
            '33',
            '34',
            '35',
            '37',
            '38',
            '41',
            '42',
            '43',
            '44',
            '45',
            '46',
            '47',
            '48',
            '49',
            '51',
            '53',
            '54',
            '55',
            '61',
            '62',
            '63',
            '64',
            '65',
            '66',
            '67',
            '68',
            '69',
            '71',
            '73',
            '74',
            '75',
            '77',
            '79',
            '81',
            '82',
            '83',
            '84',
            '85',
            '86',
            '87',
            '88',
            '89',
            '91',
            '92',
            '93',
            '94',
            '95',
            '96',
            '97',
            '98',
            '99'
        ];

        $ddd = $ddds[array_rand($ddds)];
        $numero = '9' . rand(1000, 9999) . '-' . rand(1000, 9999);

        return "($ddd) $numero";
    }

    private function gerarCnpj(): string
    {
        $n = fn() => rand(0, 9);
        return sprintf(
            '%d%d.%d%d%d.%d%d%d/%d%d%d%d-%d%d',
            $n(),
            $n(),
            $n(),
            $n(),
            $n(),
            $n(),
            $n(),
            $n(),
            $n(),
            $n(),
            $n(),
            $n(),
            $n(),
            $n()
        );
    }

    private function gerarCep(string $estado): string
    {
        // Prefixos de CEP reais por estado
        $prefixos = [
            'SP' => ['01', '02', '03', '04', '05', '06', '07', '08', '09', '11', '12', '13', '14', '15', '16', '17', '18', '19'],
            'RJ' => ['20', '21', '22', '23', '24', '25', '26', '27', '28'],
            'ES' => ['29'],
            'MG' => ['30', '31', '32', '33', '34', '35', '36', '37', '38', '39'],
            'BA' => ['40', '41', '42', '43', '44', '45', '46', '47', '48'],
            'SE' => ['49'],
            'PE' => ['50', '51', '52', '53', '54', '55', '56'],
            'AL' => ['57'],
            'PB' => ['58'],
            'RN' => ['59'],
            'CE' => ['60', '61', '62', '63'],
            'PI' => ['64'],
            'MA' => ['65'],
            'PA' => ['66', '68'],
            'AP' => ['68'],
            'AM' => ['69'],
            'RR' => ['69'],
            'AC' => ['69'],
            'DF' => ['70', '71', '72', '73'],
            'GO' => ['74', '75', '76'],
            'TO' => ['77'],
            'MT' => ['78'],
            'RO' => ['78'],
            'MS' => ['79'],
            'PR' => ['80', '81', '82', '83', '84', '85', '86', '87'],
            'SC' => ['88', '89'],
            'RS' => ['90', '91', '92', '93', '94', '95', '96', '97', '98', '99'],
        ];

        $lista = $prefixos[$estado] ?? ['01'];
        $prefixo = $lista[array_rand($lista)];
        $resto = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

        return $prefixo . $resto;
    }

    private function removerAcentos(string $texto): string
    {
        return iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texto) ?? $texto;
    }
}