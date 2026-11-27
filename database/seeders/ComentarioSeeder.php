<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComentarioSeeder extends Seeder
{
    public function run(int $organizacao_id): void
    {
        $now = now();
        $tarefas = DB::table('tarefas')->where('organizacao_id', $organizacao_id)->get();

        $conversas = [
            [
                ['conteudo' => 'Alguém já começou a trabalhar nisso?', 'offset' => 0],
                ['conteudo' => 'Sim, estou levantando os requisitos com o coordenador do curso de SI.', 'offset' => 30, 'reply' => true],
                ['conteudo' => 'Ótimo. Quando tiver o documento, compartilha no drive do projeto.', 'offset' => 45, 'reply' => true],
            ],
            [
                ['conteudo' => 'Precisamos definir se vamos usar REST ou GraphQL para essa API.', 'offset' => 0],
                ['conteudo' => 'REST é mais simples e a equipe já tem experiência. Sugiro manter REST.', 'offset' => 15, 'reply' => true],
                ['conteudo' => 'Concordo. GraphQL seria overkill pra esse escopo.', 'offset' => 20, 'reply' => true],
            ],
            [
                ['conteudo' => 'O protótipo no Figma está pronto para review.', 'offset' => 0],
                ['conteudo' => 'Vi algumas inconsistências no espaçamento. Vou deixar comentários no Figma.', 'offset' => 60, 'reply' => true],
            ],
            [
                ['conteudo' => 'Bloqueado: preciso de acesso ao servidor de staging para testar.', 'offset' => 0],
                ['conteudo' => 'Pedi o acesso pro time de infra. Deve sair até amanhã.', 'offset' => 120, 'reply' => true],
                ['conteudo' => 'Acesso liberado. Pode seguir com os testes.', 'offset' => 1440, 'reply' => true],
            ],
            [
                ['conteudo' => 'Essa tarefa depende da finalização do modelo de dados. Podemos priorizar?', 'offset' => 0],
            ],
            [
                ['conteudo' => 'Deploy feito no ambiente de homologação. Podem testar.', 'offset' => 0],
                ['conteudo' => 'Testei o fluxo principal, está funcionando. Só achei um bug no filtro de datas.', 'offset' => 180, 'reply' => true],
                ['conteudo' => 'Corrigido e deployado novamente. Pode retestar.', 'offset' => 240, 'reply' => true],
                ['conteudo' => 'Agora sim, tudo certo. Pode subir pra produção.', 'offset' => 300, 'reply' => true],
            ],
        ];

        foreach ($tarefas as $i => $tarefa) {
            $conversa = $conversas[$i % count($conversas)];
            $membros = DB::table('projetos_usuarios')
                ->where('projeto_id', $tarefa->projeto_id)
                ->pluck('usuario_id')
                ->toArray();

            if (empty($membros)) {
                continue;
            }

            $parentId = null;

            foreach ($conversa as $j => $msg) {
                $isReply = $msg['reply'] ?? false;
                $userId = $membros[($j) % count($membros)];

                $id = DB::table('comentarios')->insertGetId([
                    'tarefa_id' => $tarefa->id,
                    'projeto_id' => $tarefa->projeto_id,
                    'user_id' => $userId,
                    'parent_id' => $isReply ? $parentId : null,
                    'conteudo' => $msg['conteudo'],
                    'organizacao_id' => $organizacao_id,
                    'created_at' => $now->copy()->addMinutes($msg['offset']),
                    'updated_at' => $now->copy()->addMinutes($msg['offset']),
                ]);

                if (! $isReply) {
                    $parentId = $id;
                }
            }
        }
    }
}
