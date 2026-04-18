<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $tenantId = app('current_tenant_id');

        $stats = [
            'projetos' => DB::table('projetos')->where('tenant_id', $tenantId)->count(),
            'tarefas' => DB::table('tarefas')->where('tenant_id', $tenantId)->count(),
            'tarefas_pendentes' => DB::table('tarefas')
                ->where('tarefas.tenant_id', $tenantId)
                ->join('status', 'tarefas.status_id', '=', 'status.id')
                ->where('status.descricao', 'Pendente')
                ->count(),
            'tarefas_em_andamento' => DB::table('tarefas')
                ->where('tarefas.tenant_id', $tenantId)
                ->join('status', 'tarefas.status_id', '=', 'status.id')
                ->where('status.descricao', 'Em Andamento')
                ->count(),
            'tarefas_concluidas' => DB::table('tarefas')
                ->where('tarefas.tenant_id', $tenantId)
                ->join('status', 'tarefas.status_id', '=', 'status.id')
                ->where('status.descricao', 'Concluído')
                ->count(),
            'comentarios' => DB::table('comentarios')->where('tenant_id', $tenantId)->whereNull('deleted_at')->count(),
            'membros' => DB::table('tenants_usuarios')->where('tenant_id', $tenantId)->count(),
        ];

        $recentTarefas = DB::table('tarefas')
            ->where('tarefas.tenant_id', $tenantId)
            ->join('status', 'tarefas.status_id', '=', 'status.id')
            ->join('projetos', 'tarefas.projeto_id', '=', 'projetos.id')
            ->select('tarefas.id', 'tarefas.titulo', 'status.descricao as status', 'projetos.titulo as projeto', 'tarefas.created_at')
            ->orderByDesc('tarefas.created_at')
            ->limit(10)
            ->get();

        return response()->json([
            'stats' => $stats,
            'recent_tarefas' => $recentTarefas,
        ]);
    }
}
