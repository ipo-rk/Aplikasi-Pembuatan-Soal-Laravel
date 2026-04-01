{{-- ═══ PAGE: SETTINGS ═══ --}}
{{-- API: GET /api/settings, PUT /api/settings, POST /api/settings/reset --}}
<div x-show="page==='settings'" class="page-content fade-in">
    <div style="max-width:680px;margin:0 auto;">
        <h5 style="font-weight:800;margin-bottom:20px;color:var(--text);">Pengaturan</h5>

        {{-- Tampilan --}}
        <div class="card-main" style="padding:20px;margin-bottom:16px;">
            <div class="settings-section-title">🌐 Bahasa &amp; Tampilan</div>
            <div class="settings-row">
                <div class="lbl-group">
                    <div class="title">Bahasa Antarmuka</div>
                    <div class="desc">Bahasa tampilan aplikasi</div>
                </div>
                <select class="form-select-custom" style="width:170px;" x-model="settings.bahasa"
                    @change="saveSettings()">
                    <option value="id">Bahasa Indonesia</option>
                    <option value="en">English</option>
                </select>
            </div>
            <div class="settings-row">
                <div class="lbl-group">
                    <div class="title">Mode Tampilan</div>
                    <div class="desc">Ubah tema antarmuka</div>
                </div>
                <div style="display:flex;gap:6px;">
                    <div class="pill" :class="{ active: settings.theme === 'light' }" @click="setTheme('light')">☀️ Terang
                    </div>
                    <div class="pill" :class="{ active: settings.theme === 'dark' }" @click="setTheme('dark')">🌙 Gelap
                    </div>
                </div>
            </div>
        </div>

        {{-- Preferensi AI --}}
        <div class="card-main" style="padding:20px;margin-bottom:16px;">
            <div class="settings-section-title">🤖 Preferensi AI Generator</div>
            <div class="settings-row">
                <div class="lbl-group">
                    <div class="title">Kurikulum Default</div>
                    <div class="desc">Otomatis dipilih saat generate</div>
                </div>
                <select class="form-select-custom" style="width:190px;" x-model="settings.kurikulumDefault"
                    @change="saveSettings()">
                    <option>Kurikulum Merdeka</option>
                    <option>K13 Revisi</option>
                </select>
            </div>
            <div class="settings-row">
                <div class="lbl-group">
                    <div class="title">Jumlah Soal Default</div>
                    <div class="desc">Jumlah soal awal di generator</div>
                </div>
                <select class="form-select-custom" style="width:120px;" x-model.number="settings.defaultJumlah"
                    @change="saveSettings();config.jumlah=settings.defaultJumlah">
                    <option :value="5">5 soal</option>
                    <option :value="10">10 soal</option>
                    <option :value="15">15 soal</option>
                    <option :value="20">20 soal</option>
                </select>
            </div>
            <div class="settings-row">
                <div class="lbl-group">
                    <div class="title">Sertakan Penjelasan Otomatis</div>
                    <div class="desc">Tambahkan penjelasan untuk setiap soal</div>
                </div>
                <div class="toggle-sw" @click="settings.autoPenjelasan=!settings.autoPenjelasan;saveSettings()"
                    :style="settings.autoPenjelasan ? 'background:var(--teal)' : 'background:var(--border)'">
                    <div class="toggle-knob"
                        :style="settings.autoPenjelasan ? 'transform:translateX(20px)' : 'transform:translateX(3px)'"></div>
                </div>
            </div>
            <div class="settings-row">
                <div class="lbl-group">
                    <div class="title">Simpan Otomatis ke Bank</div>
                    <div class="desc">Setiap soal yang di-generate otomatis tersimpan</div>
                </div>
                <div class="toggle-sw" @click="settings.autoSaveBank=!settings.autoSaveBank;saveSettings()"
                    :style="settings.autoSaveBank ? 'background:var(--teal)' : 'background:var(--border)'">
                    <div class="toggle-knob"
                        :style="settings.autoSaveBank ? 'transform:translateX(20px)' : 'transform:translateX(3px)'"></div>
                </div>
            </div>
        </div>

        {{-- Notifikasi --}}
        <div class="card-main" style="padding:20px;margin-bottom:16px;">
            <div class="settings-section-title">🔔 Notifikasi</div>
            <div class="settings-row">
                <div class="lbl-group">
                    <div class="title">Notifikasi Email</div>
                    <div class="desc">Kirim ringkasan ke email Anda</div>
                </div>
                <div class="toggle-sw" @click="settings.notifEmail=!settings.notifEmail;saveSettings()"
                    :style="settings.notifEmail ? 'background:var(--teal)' : 'background:var(--border)'">
                    <div class="toggle-knob"
                        :style="settings.notifEmail ? 'transform:translateX(20px)' : 'transform:translateX(3px)'"></div>
                </div>
            </div>
            <div class="settings-row">
                <div class="lbl-group">
                    <div class="title">Notifikasi Push</div>
                    <div class="desc">Pengingat saat soal selesai di-generate</div>
                </div>
                <div class="toggle-sw" @click="settings.notifPush=!settings.notifPush;saveSettings()"
                    :style="settings.notifPush ? 'background:var(--teal)' : 'background:var(--border)'">
                    <div class="toggle-knob"
                        :style="settings.notifPush ? 'transform:translateX(20px)' : 'transform:translateX(3px)'"></div>
                </div>
            </div>
            <div class="settings-row">
                <div class="lbl-group">
                    <div class="title">Tips &amp; Trik</div>
                    <div class="desc">Saran penggunaan fitur SoalAI</div>
                </div>
                <div class="toggle-sw" @click="settings.notifTips=!settings.notifTips;saveSettings()"
                    :style="settings.notifTips ? 'background:var(--teal)' : 'background:var(--border)'">
                    <div class="toggle-knob"
                        :style="settings.notifTips ? 'transform:translateX(20px)' : 'transform:translateX(3px)'"></div>
                </div>
            </div>
        </div>

        {{-- Keamanan --}}
        <div class="card-main" style="padding:20px;margin-bottom:16px;">
            <div class="settings-section-title">🔐 Keamanan Akun</div>
            <div class="settings-row">
                <div class="lbl-group">
                    <div class="title">Password</div>
                    <div class="desc">Ubah kata sandi akun Anda</div>
                </div>
                {{-- POST /api/auth/change-password --}}
                <button class="btn-export" @click="showChangePw=true"><i class="bi bi-shield-lock"></i> Ubah
                    Password</button>
            </div>
            <div class="settings-row">
                <div class="lbl-group">
                    <div class="title">Autentikasi Dua Faktor</div>
                    <div class="desc">Keamanan tambahan untuk akun Anda</div>
                </div>
                <div class="toggle-sw" @click="settings.twoFa=!settings.twoFa;saveSettings()"
                    :style="settings.twoFa ? 'background:var(--teal)' : 'background:var(--border)'">
                    <div class="toggle-knob"
                        :style="settings.twoFa ? 'transform:translateX(20px)' : 'transform:translateX(3px)'"></div>
                </div>
            </div>
            <div class="settings-row">
                <div class="lbl-group">
                    <div class="title">Sesi Aktif</div>
                    <div class="desc">Keluar dari semua perangkat</div>
                </div>
                {{-- POST /api/auth/logout-all --}}
                <button class="btn-export" style="color:var(--accent);border-color:rgba(200,64,26,.3);"
                    @click="doLogout()">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </div>
        </div>

        {{-- Danger Zone --}}
        <div class="card-main" style="padding:20px;margin-bottom:16px;">
            <div class="settings-section-title">⚠️ Data &amp; Privasi</div>
            <div class="settings-row">
                <div class="lbl-group">
                    <div class="title">Hapus Bank Soal</div>
                    <div class="desc">Hapus semua soal tersimpan (<span x-text="bankSoal.length"></span> soal)</div>
                </div>
                <button class="btn-export" style="color:var(--accent);border-color:rgba(200,64,26,.3);"
                    @click="clearBankSoal()"><i class="bi bi-trash"></i> Hapus</button>
            </div>
            <div class="settings-row">
                <div class="lbl-group">
                    <div class="title">Hapus Riwayat</div>
                    <div class="desc">Hapus semua riwayat generate (<span x-text="historyList.length"></span> sesi)
                    </div>
                </div>
                <button class="btn-export" style="color:var(--accent);border-color:rgba(200,64,26,.3);"
                    @click="clearHistory()"><i class="bi bi-trash"></i> Hapus</button>
            </div>
            <div class="settings-row">
                <div class="lbl-group">
                    <div class="title">Export Data</div>
                    <div class="desc">Unduh semua data bank soal Anda</div>
                </div>
                <button class="btn-export" @click="exportBank()"><i class="bi bi-download"></i> Export JSON</button>
            </div>
            {{-- POST /api/settings/reset --}}
            <div class="settings-row">
                <div class="lbl-group">
                    <div class="title">Reset Pengaturan</div>
                    <div class="desc">Kembalikan semua pengaturan ke nilai default</div>
                </div>
                <button class="btn-export" style="color:var(--accent);border-color:rgba(200,64,26,.3);"
                    @click="resetSettings()"><i class="bi bi-arrow-counterclockwise"></i> Reset</button>
            </div>
        </div>

    </div>
</div>
