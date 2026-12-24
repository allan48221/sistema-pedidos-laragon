@php
    $user = auth()->user();
    $dias = $user?->role === 'lojista' ? $user->store?->diasAvisoPagamento() : null;
@endphp

@if ($dias)
    <dialog id="aviso-pagamento" style="margin:auto;max-width:380px;border:0;border-radius:14px;padding:24px;text-align:center">
        <h3 style="font-weight:700;font-size:18px">Aviso sobre sua assinatura</h3>
        <p style="margin:12px 0">
            Olá! Identificamos uma pendência no pagamento. Para evitar a interrupção do sistema,
            pedimos que regularize em até <strong>{{ $dias }} {{ $dias === 1 ? 'dia' : 'dias' }}</strong>.
            Se já pagou, por favor desconsidere. Obrigado!
        </p>
        <button type="button" onclick="this.closest('dialog').close()"
                style="background:#4f46e5;color:#fff;padding:8px 22px;border-radius:8px">Entendi</button>
    </dialog>
    <script>
        if (!sessionStorage.getItem('aviso-{{ now()->format('Y-m-d') }}')) {
            document.getElementById('aviso-pagamento').showModal();
            sessionStorage.setItem('aviso-{{ now()->format('Y-m-d') }}', '1');
        }
    </script>
@endif