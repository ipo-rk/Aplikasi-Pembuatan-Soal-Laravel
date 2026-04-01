{{-- ═══ MODAL: KONFIRMASI LOGOUT ═══ --}}
{{-- API: POST /api/auth/logout --}}
<div x-show="showLogoutConfirm" x-cloak class="modal-overlay" @click.self="showLogoutConfirm=false">
    <div
        style="background:var(--surface);border-radius:var(--r-xl);max-width:360px;width:100%;padding:28px;text-align:center;box-shadow:0 24px 80px rgba(0,0,0,.2);animation:slideUp .25s ease;">
        <div style="font-size:2.8rem;margin-bottom:12px;">👋</div>
        <div style="font-weight:800;font-size:1.1rem;margin-bottom:6px;color:var(--text);">Yakin ingin keluar?</div>
        <div style="font-size:.82rem;color:var(--text2);margin-bottom:20px;line-height:1.6;">Sesi Anda akan diakhiri.
            Data yang belum tersimpan mungkin hilang.</div>
        <div style="display:flex;gap:9px;">
            <button class="btn-export" style="flex:1;justify-content:center;"
                @click="showLogoutConfirm=false">Batal</button>
            <button class="btn-generate" style="flex:1;justify-content:center;padding:11px;font-size:.875rem;"
                @click="confirmLogout()">
                <i class="bi bi-box-arrow-right"></i> Ya, Keluar
            </button>
        </div>
    </div>
</div>
