<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjetoSeeder extends Seeder
{
    public function run(int $organizacao_id): void
    {
        $now = now();
        $metodologias = DB::table('metodologias')->where('organizacao_id', $organizacao_id)->pluck('id', 'descricao');
        $statuses = DB::table('status')->where('organizacao_id', $organizacao_id)->pluck('id', 'descricao');
        $usuarios = DB::table('organizacoes_usuarios')->where('organizacao_id', $organizacao_id)->pluck('usuario_id')->toArray();

        $projetos = [
            [
                'titulo' => 'Sistema de Gestão Acadêmica',
                'descricao' => 'Plataforma web para gerenciamento de cursos, matrículas, notas e frequência. Inclui painel administrativo para coordenadores e portal do aluno.',
                'metodologia' => 'Scrum',
                'status' => 'Em Andamento',
                'data_inicio' => '2026-03-01',
                'data_vencimento' => '2026-08-30',
                'membros' => array_slice($usuarios, 0, 6),
            ],
            [
                'titulo' => 'App de Controle Financeiro Pessoal',
                'descricao' => 'Aplicativo mobile para registro de receitas e despesas, categorização automática, metas de economia e relatórios mensais.',
                'metodologia' => 'Kanban',
                'status' => 'Em Andamento',
                'data_inicio' => '2026-04-01',
                'data_vencimento' => '2026-12-15',
                'membros' => array_slice($usuarios, 2, 5),
            ],
            [
                'titulo' => 'Portal de Estágios UniFil',
                'descricao' => 'Portal para conectar alunos a empresas parceiras. Cadastro de empresas, publicação de vagas, candidatura online e acompanhamento de processos seletivos.',
                'metodologia' => 'Agile',
                'status' => 'Pendente',
                'data_inicio' => '2026-06-01',
                'data_vencimento' => '2026-11-30',
                'membros' => array_slice($usuarios, 5, 4),
            ],
            [
                'titulo' => 'Migração de Infraestrutura para Cloud',
                'descricao' => 'Migração dos servidores on-premise para AWS. Containerização, CI/CD, monitoramento com CloudWatch e documentação de runbooks.',
                'metodologia' => 'Waterfall',
                'status' => 'Pendente',
                'data_inicio' => '2026-07-01',
                'data_vencimento' => '2027-01-31',
                'membros' => array_slice($usuarios, 8, 4),
            ],
            [
                'titulo' => 'Chatbot de Atendimento ao Aluno',
                'descricao' => 'Chatbot integrado ao WhatsApp para dúvidas sobre matrícula, calendário, boletos e horários. Utiliza NLP para compreensão de linguagem natural.',
                'metodologia' => 'Scrum',
                'status' => 'Concluído',
                'data_inicio' => '2025-09-01',
                'data_fim' => '2026-02-28',
                'data_vencimento' => '2026-03-15',
                'membros' => array_slice($usuarios, 0, 4),
            ],
            [
                'titulo' => 'Redesign do Site Institucional',
                'descricao' => 'Reformulação completa do site institucional com foco em acessibilidade, SEO, performance e responsividade. Novo design system e CMS headless.',
                'metodologia' => 'Kanban',
                'status' => 'Em Andamento',
                'data_inicio' => '2026-02-15',
                'data_vencimento' => '2026-07-30',
                'membros' => array_slice($usuarios, 10, 5),
            ],
        ];

        foreach ($projetos as $p) {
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

            foreach ($p['membros'] as $usuarioId) {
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
