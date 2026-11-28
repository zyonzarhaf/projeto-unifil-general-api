<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjetoSeeder extends Seeder
{
    // 'membros' são [início, quantidade] sobre os usuários da organização, na ordem de criação
    private const PROJETOS_POR_ORGANIZACAO = [
        'nexa-software' => [
            [
                'titulo' => 'Sistema de Gestão Acadêmica',
                'descricao' => 'Plataforma web para gerenciamento de cursos, matrículas, notas e frequência. Inclui painel administrativo para coordenadores e portal do aluno.',
                'metodologia' => 'Scrum',
                'status' => 'Em Andamento',
                'data_inicio' => '2026-03-01',
                'data_vencimento' => '2026-12-18',
                'membros' => [0, 6],
            ],
            [
                'titulo' => 'App de Controle Financeiro Pessoal',
                'descricao' => 'Aplicativo mobile para registro de receitas e despesas, categorização automática, metas de economia e relatórios mensais.',
                'metodologia' => 'Kanban',
                'status' => 'Em Andamento',
                'data_inicio' => '2026-04-01',
                'data_vencimento' => '2026-12-15',
                'membros' => [1, 4],
            ],
            [
                'titulo' => 'Chatbot de Atendimento ao Cliente',
                'descricao' => 'Chatbot integrado ao WhatsApp para dúvidas sobre pedidos, boletos e horários de atendimento. Utiliza NLP para compreensão de linguagem natural.',
                'metodologia' => 'Scrum',
                'status' => 'Concluído',
                'data_inicio' => '2025-09-01',
                'data_fim' => '2026-02-28',
                'data_vencimento' => '2026-03-15',
                'membros' => [0, 4],
            ],
        ],
        'atlas-logistica' => [
            [
                'titulo' => 'Migração de Infraestrutura para Cloud',
                'descricao' => 'Migração dos servidores on-premise para AWS. Containerização, CI/CD, monitoramento com CloudWatch e documentação de runbooks.',
                'metodologia' => 'Waterfall',
                'status' => 'Em Andamento',
                'data_inicio' => '2026-07-01',
                'data_vencimento' => '2027-01-31',
                'membros' => [0, 4],
            ],
            [
                'titulo' => 'Rastreamento de Frota em Tempo Real',
                'descricao' => 'Monitoramento da frota com rastreadores GPS, mapa ao vivo dos veículos e alertas de desvio de rota para a central de despacho.',
                'metodologia' => 'Agile',
                'status' => 'Em Andamento',
                'data_inicio' => '2026-05-04',
                'data_vencimento' => '2026-12-20',
                'membros' => [2, 4],
            ],
            [
                'titulo' => 'Portal do Cliente para Rastreio de Entregas',
                'descricao' => 'Portal onde os clientes consultam o andamento dos pedidos, comprovantes de entrega e recebem notificações de status.',
                'metodologia' => 'Kanban',
                'status' => 'Em Andamento',
                'data_inicio' => '2026-09-01',
                'data_vencimento' => '2027-03-31',
                'membros' => [1, 3],
            ],
        ],
        'vertice-marketing' => [
            [
                'titulo' => 'Redesign do Site Institucional',
                'descricao' => 'Reformulação completa do site institucional com foco em acessibilidade, SEO, performance e responsividade. Novo design system e CMS headless.',
                'metodologia' => 'Kanban',
                'status' => 'Em Andamento',
                'data_inicio' => '2026-02-15',
                'data_vencimento' => '2026-12-30',
                'membros' => [0, 5],
            ],
            [
                'titulo' => 'Portal de Vagas e Estágios',
                'descricao' => 'Portal para conectar candidatos a empresas clientes. Cadastro de empresas, publicação de vagas, candidatura online e acompanhamento de processos seletivos.',
                'metodologia' => 'Agile',
                'status' => 'Em Andamento',
                'data_inicio' => '2026-06-01',
                'data_vencimento' => '2027-02-26',
                'membros' => [2, 4],
            ],
            [
                'titulo' => 'Campanha de Lançamento de Produto',
                'descricao' => 'Campanha digital de lançamento com definição de posicionamento, calendário de conteúdo, peças para redes sociais e mídia paga.',
                'metodologia' => 'Scrum',
                'status' => 'Em Andamento',
                'data_inicio' => '2026-08-03',
                'data_vencimento' => '2026-12-11',
                'membros' => [1, 4],
            ],
        ],
    ];

    public function run(int $organizacao_id): void
    {
        $now = now();
        $slug = DB::table('organizacoes')->where('id', $organizacao_id)->value('slug');
        $metodologias = DB::table('metodologias')->where('organizacao_id', $organizacao_id)->pluck('id', 'descricao');
        $statuses = DB::table('status')->where('organizacao_id', $organizacao_id)->pluck('id', 'descricao');
        $usuarios = DB::table('organizacoes_usuarios')
            ->where('organizacao_id', $organizacao_id)
            ->orderBy('usuario_id')
            ->pluck('usuario_id')
            ->toArray();

        foreach (self::PROJETOS_POR_ORGANIZACAO[$slug] ?? [] as $p) {
            $projetoId = DB::table('projetos')->insertGetId([
                'titulo' => $p['titulo'],
                'descricao' => $p['descricao'],
                'metodologia_id' => $metodologias[$p['metodologia']],
                'status_id' => $statuses[$p['status']],
                'data_inicio' => $p['data_inicio'] ?? null,
                'data_fim' => $p['data_fim'] ?? null,
                'data_vencimento' => $p['data_vencimento'],
                'organizacao_id' => $organizacao_id,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach (array_slice($usuarios, ...$p['membros']) as $usuarioId) {
                DB::table('projetos_usuarios')->insert([
                    'projeto_id' => $projetoId,
                    'usuario_id' => $usuarioId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
