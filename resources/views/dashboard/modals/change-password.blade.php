{{-- ═══ MODAL: UBAH PASSWORD ═══ --}}
{{-- API: POST /api/auth/change-password --}}
<div x-show="showChangePw" x-cloak class="modal-overlay" @click.self="showChangePw=false;pwForm={}">
    <div
        style="background:var(--surface);border-radius:var(--r-xl);max-width:440px;width:100%;padding:26px;box-shadow:0 24px 80px rgba(0,0,0,.2);animation:slideUp .25s ease;">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:20px;">
            <div>
                <div style="font-weight:800;font-size:1rem;margin-bottom:2px;color:var(--text);">🔐 Ubah Password</div>
                <div style="font-size:.7rem;color:var(--text2);">Pastikan password baru kuat dan mudah diingat</div>
            </div>
            <button @click="showChangePw=false;pwForm={}"
                style="background:none;border:none;font-size:1.4rem;cursor:pointer;color:var(--text2);padding:0;line-height:1;">×</button>
        </div>
        <div x-show="pwError"
            style="background:rgba(200,64,26,.1);color:var(--accent);border-radius:var(--r-md);padding:10px 14px;font-size:.8rem;font-weight:600;margin-bottom:14px;"
            x-text="pwError"></div>
        <div style="display:flex;flex-direction:column;gap:13px;">
            <div>
                <div class="form-label-custom">Password Saat Ini</div>
                <div class="pw-input-wrap">
                    <i class="bi bi-lock pw-icon-left"></i>
                    <input :type="pwForm.showOld ? 'text' : 'password'" placeholder="Password lama…" x-model="pwForm.old"
                        class="form-control-custom" style="padding-left:36px;" />
                    <i class="bi toggle" :class="pwForm.showOld ? 'bi-eye-slash' : 'bi-eye'"
                        @click="pwForm.showOld=!pwForm.showOld"
                        style="position:absolute;right:12px;top:50%;transform:translateY(-50%);cursor:pointer;color:var(--text2);"></i>
                </div>
            </div>
            <div>
                <div class="form-label-custom">Password Baru</div>
                <div class="pw-input-wrap" style="position:relative;">
                    <i class="bi bi-lock-fill pw-icon-left"></i>
                    <input :type="pwForm.showNew ? 'text' : 'password'" placeholder="Minimal 8 karakter…"
                        x-model="pwForm.new" class="form-control-custom" style="padding-left:36px;" />
                    <i class="bi toggle" :class="pwForm.showNew ? 'bi-eye-slash' : 'bi-eye'"
                        @click="pwForm.showNew=!pwForm.showNew"
                        style="position:absolute;right:12px;top:50%;transform:translateY(-50%);cursor:pointer;color:var(--text2);"></i>
                </div>
            </div>
            <div>
                <div class="form-label-custom">Konfirmasi Password Baru</div>
                <div class="pw-input-wrap" style="position:relative;">
                    <i class="bi bi-lock-fill pw-icon-left"></i>
                    <input :type="pwForm.showConf ? 'text' : 'password'" placeholder="Ulangi password baru…"
                        x-model="pwForm.confirm" class="form-control-custom" style="padding-left:36px;" />
                    <i class="bi toggle" :class="pwForm.showConf ? 'bi-eye-slash' : 'bi-eye'"
                        @click="pwForm.showConf=!pwForm.showConf"
                        style="position:absolute;right:12px;top:50%;transform:translateY(-50%);cursor:pointer;color:var(--text2);"></i>
                </div>
                <div x-show="pwForm.confirm&&pwForm.confirm!==pwForm.new"
                    style="font-size:.7rem;color:var(--accent);margin-top:4px;font-weight:600;">⚠️ Password tidak cocok
                </div>
                <div x-show="pwForm.confirm&&pwForm.confirm===pwForm.new&&pwForm.confirm.length>0"
                    style="font-size:.7rem;color:var(--teal);margin-top:4px;font-weight:600;">✓ Password cocok</div>
            </div>
        </div>
        <div style="display:flex;gap:9px;margin-top:18px;">
            <button class="btn-generate" style="flex:1;padding:11px;font-size:.875rem;justify-content:center;"
                @click="changePassword()">
                <i class="bi bi-check-circle"></i> Simpan Password
            </button>
            <button class="btn-export" @click="showChangePw=false;pwForm={}">Batal</button>
        </div>
    </div>
</div>
