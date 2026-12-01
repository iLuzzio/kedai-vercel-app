{{--
    Tombol "Salin Link". Parameter: $url (wajib), $kelas (opsional, kelas tombol).
    navigator.clipboard hanya tersedia di HTTPS/localhost; saat server diakses lewat IP LAN
    (http://192.168.x.x) dipakai cara lama (textarea + execCommand) sebagai cadangan.
--}}
<button type="button"
        x-data="{
            tersalin: false,
            async salin(url) {
                let berhasil = false;
                try {
                    await navigator.clipboard.writeText(url);
                    berhasil = true;
                } catch (e) {
                    const t = document.createElement('textarea');
                    t.value = url;
                    t.setAttribute('readonly', '');
                    t.style.position = 'fixed';
                    t.style.opacity = '0';
                    document.body.appendChild(t);
                    t.select();
                    try { berhasil = document.execCommand('copy'); } catch (e2) { berhasil = false; }
                    t.remove();
                }
                if (! berhasil) {
                    // Browser menolak akses clipboard: tampilkan link agar bisa disalin manual (Ctrl+C)
                    window.prompt('Salin link berikut (Ctrl+C):', url);
                    return;
                }
                this.tersalin = true;
                setTimeout(() => this.tersalin = false, 2000);
            }
        }"
        @click="salin(@js($url))"
        class="{{ $kelas ?? 'btn-secondary btn-sm' }}"
        title="{{ $url }}">
    <x-heroicon-o-link class="h-4 w-4" x-show="!tersalin" />
    <x-heroicon-o-check class="h-4 w-4 text-green-600" x-show="tersalin" x-cloak />
    <span x-text="tersalin ? 'Tersalin!' : 'Salin Link'">Salin Link</span>
</button>
