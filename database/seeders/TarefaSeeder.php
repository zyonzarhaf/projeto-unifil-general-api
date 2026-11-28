<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class TarefaSeeder extends Seeder
{
    // 'horas' é o apontamento em horas_gastas; tarefas pendentes ainda não têm horas
    private const TAREFAS_POR_PROJETO = [
        'Sistema de Gestão Acadêmica' => [
            ['titulo' => 'Levantar requisitos com coordenadores', 'descricao' => 'Entrevistar coordenadores de curso para mapear necessidades do sistema.', 'status' => 'Concluído', 'etapa_idx' => 0, 'prioridade' => 'Alta', 'horas' => 12],
            ['titulo' => 'Definir modelo de dados', 'descricao' => 'Modelar entidades: Aluno, Curso, Disciplina, Matrícula, Nota, Frequência.', 'status' => 'Concluído', 'etapa_idx' => 0, 'prioridade' => 'Alta', 'horas' => 16],
            ['titulo' => 'Criar wireframes do portal do aluno', 'descricao' => 'Prototipar telas de consulta de notas, horários e histórico.', 'status' => 'Concluído', 'etapa_idx' => 1, 'prioridade' => 'Média', 'horas' => 10.5],
            ['titulo' => 'Implementar autenticação e autorização', 'descricao' => 'Login, papéis (admin, coordenador, aluno) e middleware de permissões.', 'status' => 'Em Andamento', 'etapa_idx' => 2, 'prioridade' => 'Alta', 'horas' => 18],
            ['titulo' => 'Desenvolver CRUD de disciplinas', 'descricao' => 'API e frontend para gerenciamento de disciplinas por curso.', 'status' => 'Em Andamento', 'etapa_idx' => 2, 'prioridade' => 'Média', 'horas' => 7.5],
            ['titulo' => 'Implementar lançamento de notas', 'descricao' => 'Tela para professores lançarem notas por turma e disciplina.', 'status' => 'Pendente', 'etapa_idx' => 2, 'prioridade' => 'Alta'],
            ['titulo' => 'Testes de integração da API', 'descricao' => 'Escrever testes para fluxos de matrícula, notas e frequência.', 'status' => 'Pendente', 'etapa_idx' => 3, 'prioridade' => 'Média'],
        ],
        'App de Controle Financeiro Pessoal' => [
            ['titulo' => 'Configurar projeto React Native', 'descricao' => 'Setup do projeto com Expo, navegação e tema base.', 'status' => 'Concluído', 'etapa_idx' => 2, 'prioridade' => 'Média', 'horas' => 6],
            ['titulo' => 'Implementar registro de transações', 'descricao' => 'Tela para adicionar receitas e despesas com categoria, valor e data.', 'status' => 'Em Andamento', 'etapa_idx' => 1, 'prioridade' => 'Alta', 'horas' => 14],
            ['titulo' => 'Criar categorização automática', 'descricao' => 'Algoritmo para sugerir categoria baseado na descrição da transação.', 'status' => 'Em Andamento', 'etapa_idx' => 1, 'prioridade' => 'Média', 'horas' => 9.25],
            ['titulo' => 'Desenvolver relatórios mensais', 'descricao' => 'Gráficos de pizza e barras com resumo de gastos por categoria.', 'status' => 'Pendente', 'etapa_idx' => 0, 'prioridade' => 'Baixa'],
            ['titulo' => 'Implementar metas de economia', 'descricao' => 'Definir metas mensais e acompanhar progresso com barra visual.', 'status' => 'Pendente', 'etapa_idx' => 0, 'prioridade' => 'Baixa'],
        ],
        'Chatbot de Atendimento ao Cliente' => [
            ['titulo' => 'Mapear perguntas frequentes', 'descricao' => 'Coletar as 50 perguntas mais comuns do atendimento.', 'status' => 'Concluído', 'etapa_idx' => 0, 'prioridade' => 'Média', 'horas' => 8],
            ['titulo' => 'Treinar modelo NLP', 'descricao' => 'Fine-tuning do modelo com intents e entities do domínio do cliente.', 'status' => 'Concluído', 'etapa_idx' => 2, 'prioridade' => 'Alta', 'horas' => 32],
            ['titulo' => 'Integrar com API do WhatsApp', 'descricao' => 'Configurar webhook e templates de mensagem na Meta Business API.', 'status' => 'Concluído', 'etapa_idx' => 2, 'prioridade' => 'Alta', 'horas' => 14.5],
            ['titulo' => 'Implementar fallback para atendente', 'descricao' => 'Quando o bot não entende, transferir para atendente humano.', 'status' => 'Concluído', 'etapa_idx' => 2, 'prioridade' => 'Média', 'horas' => 6],
            ['titulo' => 'Testes com usuários beta', 'descricao' => 'Grupo de 30 clientes testando o bot por 2 semanas.', 'status' => 'Concluído', 'etapa_idx' => 3, 'prioridade' => 'Média', 'horas' => 10],
        ],
        'Migração de Infraestrutura para Cloud' => [
            ['titulo' => 'Inventariar servidores atuais', 'descricao' => 'Documentar todos os servidores, serviços, portas e dependências.', 'status' => 'Concluído', 'etapa_idx' => 0, 'prioridade' => 'Alta', 'horas' => 8],
            ['titulo' => 'Definir arquitetura AWS', 'descricao' => 'Desenhar VPC, subnets, security groups, ECS/EKS e RDS.', 'status' => 'Concluído', 'etapa_idx' => 1, 'prioridade' => 'Alta', 'horas' => 20],
            ['titulo' => 'Containerizar aplicações', 'descricao' => 'Criar Dockerfiles e docker-compose para cada serviço.', 'status' => 'Em Andamento', 'etapa_idx' => 2, 'prioridade' => 'Média', 'horas' => 15.5],
            ['titulo' => 'Configurar pipeline CI/CD', 'descricao' => 'GitHub Actions para build, test e deploy automático no ECS.', 'status' => 'Em Andamento', 'etapa_idx' => 2, 'prioridade' => 'Média', 'horas' => 6],
            ['titulo' => 'Migrar banco de dados para RDS', 'descricao' => 'Migrar PostgreSQL on-premise para RDS com replicação e backup.', 'status' => 'Pendente', 'etapa_idx' => 2, 'prioridade' => 'Alta'],
            ['titulo' => 'Testes de carga e failover', 'descricao' => 'Simular tráfego real e testar recuperação de falhas.', 'status' => 'Pendente', 'etapa_idx' => 3, 'prioridade' => 'Média'],
            ['titulo' => 'Cutover e go-live', 'descricao' => 'Migração final com janela de manutenção e rollback plan.', 'status' => 'Pendente', 'etapa_idx' => 4, 'prioridade' => 'Alta'],
        ],
        'Rastreamento de Frota em Tempo Real' => [
            ['titulo' => 'Mapear requisitos com motoristas e despachantes', 'descricao' => 'Entrevistas com a operação para definir eventos e alertas relevantes.', 'status' => 'Concluído', 'etapa_idx' => 0, 'prioridade' => 'Alta', 'horas' => 10],
            ['titulo' => 'Integrar rastreadores GPS via MQTT', 'descricao' => 'Receber posições dos rastreadores e persistir o histórico de trajetos.', 'status' => 'Em Andamento', 'etapa_idx' => 1, 'prioridade' => 'Alta', 'horas' => 22.5],
            ['titulo' => 'Desenvolver mapa com a posição dos veículos', 'descricao' => 'Mapa ao vivo com filtro por rota, motorista e situação do veículo.', 'status' => 'Em Andamento', 'etapa_idx' => 1, 'prioridade' => 'Média', 'horas' => 12],
            ['titulo' => 'Criar alertas de desvio de rota', 'descricao' => 'Notificar a central quando o veículo sair do trajeto planejado.', 'status' => 'Pendente', 'etapa_idx' => 1, 'prioridade' => 'Média'],
            ['titulo' => 'Homologação com a operação', 'descricao' => 'Piloto com 10 veículos antes de liberar para toda a frota.', 'status' => 'Pendente', 'etapa_idx' => 2, 'prioridade' => 'Alta'],
        ],
        'Portal do Cliente para Rastreio de Entregas' => [
            ['titulo' => 'Levantar fluxos de consulta de pedidos', 'descricao' => 'Mapear as consultas mais feitas pelos clientes ao atendimento.', 'status' => 'Concluído', 'etapa_idx' => 2, 'prioridade' => 'Média', 'horas' => 5],
            ['titulo' => 'Definir integração com o ERP', 'descricao' => 'Especificar os endpoints de pedidos, notas fiscais e comprovantes.', 'status' => 'Em Andamento', 'etapa_idx' => 1, 'prioridade' => 'Alta', 'horas' => 8.5],
            ['titulo' => 'Prototipar telas do portal', 'descricao' => 'Telas de login, lista de pedidos e linha do tempo da entrega.', 'status' => 'Em Andamento', 'etapa_idx' => 1, 'prioridade' => 'Média', 'horas' => 4],
            ['titulo' => 'Enviar notificações de status por e-mail', 'descricao' => 'Avisar o cliente a cada mudança de status do pedido.', 'status' => 'Pendente', 'etapa_idx' => 0, 'prioridade' => 'Baixa'],
        ],
        'Redesign do Site Institucional' => [
            ['titulo' => 'Auditoria de acessibilidade do site atual', 'descricao' => 'Rodar Lighthouse e axe-core, documentar problemas WCAG 2.1.', 'status' => 'Concluído', 'etapa_idx' => 2, 'prioridade' => 'Alta', 'horas' => 9],
            ['titulo' => 'Criar design system', 'descricao' => 'Definir tokens (cores, tipografia, espaçamento), componentes base no Figma.', 'status' => 'Em Andamento', 'etapa_idx' => 1, 'prioridade' => 'Alta', 'horas' => 24],
            ['titulo' => 'Implementar componentes do design system', 'descricao' => 'Codificar componentes em React com Storybook para documentação.', 'status' => 'Em Andamento', 'etapa_idx' => 1, 'prioridade' => 'Média', 'horas' => 16.5],
            ['titulo' => 'Configurar CMS headless', 'descricao' => 'Setup do Strapi para gestão de conteúdo pela equipe de comunicação.', 'status' => 'Pendente', 'etapa_idx' => 0, 'prioridade' => 'Média'],
            ['titulo' => 'Otimizar performance e SEO', 'descricao' => 'SSR/SSG com Next.js, lazy loading de imagens, meta tags dinâmicas.', 'status' => 'Pendente', 'etapa_idx' => 0, 'prioridade' => 'Baixa'],
        ],
        'Portal de Vagas e Estágios' => [
            ['titulo' => 'Pesquisa com candidatos sobre necessidades', 'descricao' => 'Formulário online para entender expectativas dos candidatos sobre o portal.', 'status' => 'Concluído', 'etapa_idx' => 0, 'prioridade' => 'Média', 'horas' => 6],
            ['titulo' => 'Definir arquitetura do sistema', 'descricao' => 'Escolher stack, definir API REST, modelar banco de dados.', 'status' => 'Concluído', 'etapa_idx' => 0, 'prioridade' => 'Alta', 'horas' => 10],
            ['titulo' => 'Desenvolver cadastro de empresas', 'descricao' => 'CRUD de empresas clientes com dados de contato e vagas ativas.', 'status' => 'Em Andamento', 'etapa_idx' => 1, 'prioridade' => 'Média', 'horas' => 11.75],
            ['titulo' => 'Implementar publicação de vagas', 'descricao' => 'Empresas publicam vagas com requisitos, benefícios e prazo.', 'status' => 'Pendente', 'etapa_idx' => 1, 'prioridade' => 'Alta'],
            ['titulo' => 'Criar fluxo de candidatura', 'descricao' => 'Candidato se inscreve, empresa avalia, feedback automático por e-mail.', 'status' => 'Pendente', 'etapa_idx' => 1, 'prioridade' => 'Alta'],
        ],
        'Campanha de Lançamento de Produto' => [
            ['titulo' => 'Definir persona e posicionamento', 'descricao' => 'Workshop com o cliente para definir público-alvo e mensagem principal.', 'status' => 'Concluído', 'etapa_idx' => 0, 'prioridade' => 'Alta', 'horas' => 8],
            ['titulo' => 'Planejar calendário de conteúdo', 'descricao' => 'Cronograma de posts, e-mails e anúncios das quatro semanas de campanha.', 'status' => 'Concluído', 'etapa_idx' => 1, 'prioridade' => 'Média', 'horas' => 5.5],
            ['titulo' => 'Produzir peças para redes sociais', 'descricao' => 'Artes estáticas, carrosséis e vídeos curtos para Instagram e LinkedIn.', 'status' => 'Em Andamento', 'etapa_idx' => 2, 'prioridade' => 'Média', 'horas' => 18],
            ['titulo' => 'Configurar campanhas pagas', 'descricao' => 'Segmentação, orçamento e criativos no Meta Ads e Google Ads.', 'status' => 'Em Andamento', 'etapa_idx' => 2, 'prioridade' => 'Alta', 'horas' => 7],
            ['titulo' => 'Relatório de resultados da campanha', 'descricao' => 'Consolidar alcance, conversões e custo por lead para o cliente.', 'status' => 'Pendente', 'etapa_idx' => 3, 'prioridade' => 'Média'],
        ],
    ];

    public function run(int $organizacao_id): void
    {
        $now = now();
        $statuses = DB::table('status')->where('organizacao_id', $organizacao_id)->pluck('id', 'descricao');
        $projetos = DB::table('projetos')->where('organizacao_id', $organizacao_id)->get();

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

            foreach (self::TAREFAS_POR_PROJETO[$projeto->titulo] ?? [] as $i => $t) {
                $horas = $t['horas'] ?? null;
                $dataInicio = $t['status'] !== 'Pendente' ? $projeto->data_inicio : null;

                DB::table('tarefas')->insert([
                    'titulo' => $t['titulo'],
                    'descricao' => $t['descricao'],
                    'projeto_id' => $projeto->id,
                    'status_id' => $statuses[$t['status']],
                    'usuario_id' => $membros[$i % count($membros)],
                    'etapa_id' => $etapas[$t['etapa_idx']] ?? $etapas[0] ?? null,
                    'prioridade' => $t['prioridade'],
                    'horas_gastas' => $horas,
                    'data_inicio' => $dataInicio,
                    // Estimativa de 4h apontadas por dia
                    'data_fim' => $t['status'] === 'Concluído'
                        ? Carbon::parse($dataInicio)->addDays((int) ceil($horas / 4))->toDateString()
                        : null,
                    'organizacao_id' => $organizacao_id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
