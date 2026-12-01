{{-- Tombol hapus dengan konfirmasi. Variabel: $aksi (url), $label (nama data) --}}
<form method="POST" action="{{ $aksi }}" class="inline"
      onsubmit="return confirm('Hapus {{ addslashes($label) }}? Tindakan ini tidak dapat dibatalkan.')">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn-danger btn-sm">Hapus</button>
</form>
