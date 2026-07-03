<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TarefaSeeder extends Seeder
{
    public function run(int $organizacao_id): void
    {
        $now = now();
        $statuses = DB::table('status')->where('organizacao_id', $organizacao_id)->pluck('id', 'descricao');
        $projetos = DB::table('projetos')->where('organizacao_id', $organizacao_id)->get();

        $tarefasPorProjeto = [
            'Sistema de Gestão Acadêmica' => [
                ['titulo' => 'Levantar requisitos com coordenadores', 'descricao' => 'Entrevistar coordenadores de curso para mapear necessidades do sistema.', 'status' => 'Concluído', 'etapa_idx' => 0],
                ['titulo' => 'Definir modelo de dados', 'descricao' => 'Modelar entidades: Aluno, Curso, Disciplina, Matrícula, Nota, Frequência.', 'status' => 'Concluído', 'etapa_idx' => 0],
                ['titulo' => 'Criar wireframes do portal do aluno', 'descricao' => 'Prototipar telas de consulta de notas, horários e histórico.', 'status' => 'Concluído', 'etapa_idx' => 1],
                ['titulo' => 'Implementar autenticação e autorização', 'descricao' => 'Login com JWT, roles (admin, coordenador, aluno) e middleware de permissões.', 'status' => 'Em Andamento', 'etapa_idx' => 2],
                ['titulo' => 'Desenvolver CRUD de disciplinas', 'descricao' => 'API e frontend para gerenciamento de disciplinas por curso.', 'status' => 'Em Andamento', 'etapa_idx' => 2],
                ['titulo' => 'Implementar lançamento de notas', 'descricao' => 'Tela para professores lançarem notas por turma e disciplina.', 'status' => 'Pendente', 'etapa_idx' => 2],
                ['titulo' => 'Desenvolver dashboard do coordenador', 'descricao' => 'Painel com indicadores: alunos matriculados, aprovação, evasão.', 'status' => 'Pendente', 'etapa_idx' => 2],
                ['titulo' => 'Testes de integração da API', 'descricao' => 'Escrever testes para fluxos de matrícula, notas e frequência.', 'status' => 'Pendente', 'etapa_idx' => 3],
            ],
            'App de Controle Financeiro Pessoal' => [
                ['titulo' => 'Configurar projeto React Native', 'descricao' => 'Setup do projeto com Expo, navegação e tema base.', 'status' => 'Concluído', 'etapa_idx' => 2],
                ['titulo' => 'Implementar registro de transações', 'descricao' => 'Tela para adicionar receitas e despesas com categoria, valor e data.', 'status' => 'Em Andamento', 'etapa_idx' => 1],
                ['titulo' => 'Criar categorização automática', 'descricao' => 'Algoritmo para sugerir categoria baseado na descrição da transação.', 'status' => 'Em Andamento', 'etapa_idx' => 1],
                ['titulo' => 'Desenvolver relatórios mensais', 'descricao' => 'Gráficos de pizza e barras com resumo de gastos por categoria.', 'status' => 'Pendente', 'etapa_idx' => 0],
                ['titulo' => 'Implementar metas de economia', 'descricao' => 'Definir metas mensais e acompanhar progresso com barra visual.', 'status' => 'Pendente', 'etapa_idx' => 0],
            ],
            'Portal de Estágios UniFil' => [
                ['titulo' => 'Pesquisa com alunos sobre necessidades', 'descricao' => 'Formulário online para entender expectativas dos alunos sobre o portal.', 'status' => 'Pendente', 'etapa_idx' => 0],
                ['titulo' => 'Definir arquitetura do sistema', 'descricao' => 'Escolher stack, definir API REST, modelar banco de dados.', 'status' => 'Pendente', 'etapa_idx' => 0],
                ['titulo' => 'Desenvolver cadastro de empresas', 'descricao' => 'CRUD de empresas parceiras com dados de contato e vagas ativas.', 'status' => 'Pendente', 'etapa_idx' => 1],
                ['titulo' => 'Implementar publicação de vagas', 'descricao' => 'Empresas publicam vagas com requisitos, benefícios e prazo.', 'status' => 'Pendente', 'etapa_idx' => 1],
                ['titulo' => 'Criar fluxo de candidatura', 'descricao' => 'Aluno se candidata, empresa avalia, feedback automático por email.', 'status' => 'Pendente', 'etapa_idx' => 1],
            ],
            'Migração de Infraestrutura para Cloud' => [
                ['titulo' => 'Inventariar servidores atuais', 'descricao' => 'Documentar todos os servidores, serviços, portas e dependências.', 'status' => 'Pendente', 'etapa_idx' => 0],
                ['titulo' => 'Definir arquitetura AWS', 'descricao' => 'Desenhar VPC, subnets, security groups, ECS/EKS e RDS.', 'status' => 'Pendente', 'etapa_idx' => 1],
                ['titulo' => 'Containerizar aplicações', 'descricao' => 'Criar Dockerfiles e docker-compose para cada serviço.', 'status' => 'Pendente', 'etapa_idx' => 2],
                ['titulo' => 'Configurar pipeline CI/CD', 'descricao' => 'GitHub Actions para build, test e deploy automático no ECS.', 'status' => 'Pendente', 'etapa_idx' => 2],
                ['titulo' => 'Migrar banco de dados para RDS', 'descricao' => 'Migrar PostgreSQL on-premise para RDS com replicação e backup.', 'status' => 'Pendente', 'etapa_idx' => 2],
                ['titulo' => 'Testes de carga e failover', 'descricao' => 'Simular tráfego real e testar recuperação de falhas.', 'status' => 'Pendente', 'etapa_idx' => 3],
                ['titulo' => 'Cutover e go-live', 'descricao' => 'Migração final com janela de manutenção e rollback plan.', 'status' => 'Pendente', 'etapa_idx' => 4],
            ],
            'Chatbot de Atendimento ao Aluno' => [
                ['titulo' => 'Mapear perguntas frequentes', 'descricao' => 'Coletar as 50 perguntas mais comuns da secretaria acadêmica.', 'status' => 'Concluído', 'etapa_idx' => 0],
                ['titulo' => 'Treinar modelo NLP', 'descricao' => 'Fine-tuning do modelo com intents e entities do domínio acadêmico.', 'status' => 'Concluído', 'etapa_idx' => 2],
                ['titulo' => 'Integrar com API do WhatsApp', 'descricao' => 'Configurar webhook e templates de mensagem na Meta Business API.', 'status' => 'Concluído', 'etapa_idx' => 2],
                ['titulo' => 'Implementar fallback para atendente', 'descricao' => 'Quando o bot não entende, transferir para atendente humano.', 'status' => 'Concluído', 'etapa_idx' => 2],
                ['titulo' => 'Testes com alunos beta', 'descricao' => 'Grupo de 30 alunos testando o bot por 2 semanas.', 'status' => 'Concluído', 'etapa_idx' => 3],
            ],
            'Redesign do Site Institucional' => [
                ['titulo' => 'Auditoria de acessibilidade do site atual', 'descricao' => 'Rodar Lighthouse e axe-core, documentar problemas WCAG 2.1.', 'status' => 'Concluído', 'etapa_idx' => 2],
                ['titulo' => 'Criar design system', 'descricao' => 'Definir tokens (cores, tipografia, espaçamento), componentes base no Figma.', 'status' => 'Em Andamento', 'etapa_idx' => 1],
                ['titulo' => 'Implementar componentes do design system', 'descricao' => 'Codificar componentes em React com Storybook para documentação.', 'status' => 'Em Andamento', 'etapa_idx' => 1],
                ['titulo' => 'Configurar CMS headless', 'descricao' => 'Setup do Strapi para gestão de conteúdo por equipe de comunicação.', 'status' => 'Pendente', 'etapa_idx' => 0],
                ['titulo' => 'Otimizar performance e SEO', 'descricao' => 'SSR/SSG com Next.js, lazy loading de imagens, meta tags dinâmicas.', 'status' => 'Pendente', 'etapa_idx' => 0],
            ],
        ];

        foreach ($projetos as $projeto) {
            $etapas = DB::table('etapas')
                ->where('metodologia_id', $projeto->metodologia_id)
                ->where('organizacao_id', $organizacao_id)
                ->orderBy('ordem')
                ->pluck('id')
                ->toArray();

            $membros = DB::table('projetos_usuarios')
                ->where('projeto_id', $projeto->id)
                ->pluck('usuario_id')
                ->toArray();

            $tarefas = $tarefasPorProjeto[$projeto->titulo] ?? [];

            foreach ($tarefas as $i => $t) {
                DB::table('tarefas')->insert([
                    'titulo' => $t['titulo'],
                    'descricao' => $t['descricao'],
                    'projeto_id' => $projeto->id,
                    'status_id' => $statuses[$t['status']],
                    'usuario_id' => $membros[$i % count($membros)],
                    'etapa_id' => $etapas[$t['etapa_idx']] ?? $etapas[0] ?? null,
                    'data_inicio' => $t['status'] !== 'Pendente' ? $projeto->data_inicio : null,
                    'data_vencimento' => $projeto->data_vencimento,
                    'organizacao_id' => $organizacao_id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
