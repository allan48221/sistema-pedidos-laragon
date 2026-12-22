<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BackupSetting;
use App\Services\BackupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupController extends Controller
{
    public function __construct(private BackupService $backup)
    {
    }

    public function index(): View
    {
        $config  = BackupSetting::current();
        $backups = $this->backup->listar();
        $pasta   = $this->backup->pasta();
        $total   = array_sum(array_column($backups, 'tamanho'));

        return view('admin.backups.index', compact('config', 'backups', 'pasta', 'total'));
    }

    public function store(): RedirectResponse
    {
        try {
            $arquivo = $this->backup->criar('backup');
            $this->backup->limparAntigos((int) BackupSetting::current()->keep);

            return back()->with('success', 'Backup criado: ' . $arquivo);
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Falha ao criar o backup: ' . $e->getMessage());
        }
    }

    public function updateConfig(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'frequency' => ['required', 'in:off,daily,weekly,monthly'],
            'time'      => ['required', 'date_format:H:i'],
            'weekday'   => ['required', 'integer', 'between:0,6'],
            'month_day' => ['required', 'integer', 'between:1,28'],
            'keep'      => ['required', 'integer', 'between:1,60'],
        ]);

        $config = BackupSetting::current();
        $config->fill($data);

        // Ao mudar o agendamento, a contagem recomeça daqui para frente
        if ($config->isDirty(['frequency', 'time', 'weekday', 'month_day'])) {
            $config->last_run_at = now();
        }

        $config->save();

        return back()->with('success', 'Agendamento salvo.');
    }

    public function download(string $arquivo): BinaryFileResponse|RedirectResponse
    {
        try {
            return response()->download($this->backup->caminho($arquivo));
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function restore(Request $request, string $arquivo): RedirectResponse
    {
        $request->validate(
            ['confirmacao' => ['required', 'in:RESTAURAR']],
            ['confirmacao.in' => 'Para restaurar, digite RESTAURAR na confirmação.']
        );

        try {
            $this->backup->restaurar($arquivo);
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Falha ao restaurar: ' . $e->getMessage());
        }

        // Os usuários foram trocados pelos do backup: entra de novo
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Backup restaurado com sucesso. Entre novamente.');
    }

    public function destroy(string $arquivo): RedirectResponse
    {
        try {
            $this->backup->apagar($arquivo);

            return back()->with('success', 'Backup apagado.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function uploadParte(Request $request): JsonResponse
    {
        $request->validate([
            'upload_id' => ['required', 'string'],
            'indice'    => ['required', 'integer', 'min:0'],
            'total'     => ['required', 'integer', 'min:1', 'max:20000'],
            'nome'      => ['required', 'string', 'max:255'],
            'parte'     => ['required', 'file'],
        ]);

        try {
            $arquivo = $this->backup->receberParte(
                $request->input('upload_id'),
                (int) $request->input('indice'),
                (int) $request->input('total'),
                $request->file('parte')->getRealPath(),
                $request->input('nome')
            );

            return response()->json(['ok' => true, 'concluido' => $arquivo !== null, 'arquivo' => $arquivo]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json(['ok' => false, 'mensagem' => $e->getMessage()], 422);
        }
    }
}