{{-- resources/views/admin/withdrawal/_action_buttons.blade.php --}}
{{-- Partial ini dipanggil dari tabel dan card mobile --}}
<div class="flex gap-2 flex-wrap">

  {{-- Tombol Setujui --}}
  <form method="POST" action="{{ route('admin.withdrawal.approve', $w->id) }}">
    @csrf
    @method('PATCH')
    <input type="hidden" name="admin_note" value="Disetujui admin">
    <button type="submit"
            class="px-3 py-1.5 text-white rounded-lg text-xs font-bold transition
                   hover:brightness-110 active:scale-95"
            style="background:#15803d"
            onclick="return confirm('Setujui dan cairkan penarikan ini?')">
      ✅ Setujui
    </button>
  </form>

  {{-- Tombol Tolak (buka modal) --}}
  <button type="button" onclick="openRejectModal({{ $w->id }})"
          class="px-3 py-1.5 border-2 text-red-600 rounded-lg text-xs font-bold transition
                 hover:bg-red-50 active:scale-95"
          style="border-color:#fca5a5">
    ❌ Tolak
  </button>

</div>
