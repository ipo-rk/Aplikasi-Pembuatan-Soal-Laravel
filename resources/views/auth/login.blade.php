@extends('layouts.guest')
@section('title', 'Masuk')
@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
@endsection

@section('content')
    <div class="layout" x-data="loginApp()">

        {{-- ═══ LEFT PANEL ═══ --}}
        <div class="left-panel">
            <div class="lp-grid"></div>
            <div class="lp-glow-1"></div>
            <div class="lp-glow-2"></div>
            <div class="brand-mark">
                <div class="brand-icon"><i class="bi bi-mortarboard-fill" style="color:#fff;"></i></div>
                <div>
                    <div class="brand-name">SoalAI</div>
                    <div class="brand-sub">{{ config('soalai.school.name', 'SMP YPPGI Bethani Bomou') }}</div>
                </div>
            </div>
            <div class="lp-hero">
                <h1>Generator Soal<br /><em>Cerdas &amp; Otomatis</em></h1>
                <p>Buat soal berkualitas untuk siswa SMP YPPGI Bethani Bomou dalam hitungan detik. Didukung AI dengan
                    Kurikulum Merdeka &amp; K13.</p>
                <div class="features">
                    <div class="feat-card">
                        <div class="feat-icon" style="background:rgba(200,64,26,.15);">🎯</div>
                        <div>
                            <div class="feat-title">Generate Otomatis</div>
                            <div class="feat-desc">MCQ, Benar/Salah, Isian Singkat — lengkap kunci &amp; penjelasan</div>
                        </div>
                    </div>
                    <div class="feat-card">
                        <div class="feat-icon" style="background:rgba(30,122,110,.15);">📚</div>
                        <div>
                            <div class="feat-title">Sesuai Kurikulum</div>
                            <div class="feat-desc">Kurikulum Merdeka &amp; K13, kelas VII–IX semua mata pelajaran</div>
                        </div>
                    </div>
                    <div class="feat-card">
                        <div class="feat-icon" style="background:rgba(201,162,39,.15);">📄</div>
                        <div>
                            <div class="feat-title">Export Siap Cetak</div>
                            <div class="feat-desc">Download PDF / Word langsung, rapi dan siap dibagikan</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="lp-footer">© {{ date('Y') }} SoalAI ·
                {{ config('soalai.school.name', 'SMP YPPGI Bethani Bomou') }} ·
                {{ config('soalai.school.address', 'Deiyai, Papua Tengah') }}</div>
        </div>

        {{-- ═══ RIGHT PANEL ═══ --}}
        <div class="right-panel">
            <div class="rp-inner">
                <div class="logo-badge"><i class="bi bi-mortarboard-fill" style="color:var(--accent);"></i></div>
                <h2 class="rp-title">Masuk ke SoalAI</h2>
                <p class="rp-sub">Selamat datang kembali, Guru! Silakan login untuk melanjutkan.</p>

                <div x-show="alertMsg" class="alert-box" :class="alertType">
                    <i class="bi"
                        :class="alertType === 'error' ? 'bi-exclamation-circle-fill' : 'bi-check-circle-fill'"></i>
                    <span x-text="alertMsg"></span>
                </div>

                <div>
                    <div class="fg">
                        <label class="flabel">Email</label>
                        <div class="iw">
                            <i class="bi bi-envelope ico"></i>
                            <input type="email" class="finput" :class="{ err: errors.email }"
                                placeholder="guru@smpbethani.sch.id" x-model="form.email" @input="errors.email=''"
                                @keydown.enter="doLogin()" />
                        </div>
                        <div class="errmsg" x-show="errors.email">
                            <i class="bi bi-exclamation-circle"></i><span x-text="errors.email"></span>
                        </div>
                    </div>

                    <div class="fg">
                        <label class="flabel">Password</label>
                        <div class="iw">
                            <i class="bi bi-lock ico"></i>
                            <input :type="showPw ? 'text' : 'password'" class="finput" :class="{ err: errors.password }"
                                placeholder="Masukkan password…" x-model="form.password" @input="errors.password=''"
                                @keydown.enter="doLogin()" />
                            <i class="bi ico-r" :class="showPw ? 'bi-eye-slash' : 'bi-eye'" @click="showPw=!showPw"></i>
                        </div>
                        <div class="errmsg" x-show="errors.password">
                            <i class="bi bi-exclamation-circle"></i><span x-text="errors.password"></span>
                        </div>
                    </div>

                    <div class="row-remember">
                        <label class="cb-label">
                            <input type="checkbox" x-model="form.remember" style="display:none;" />
                            <div class="cb-box"
                                :style="form.remember ? 'background:var(--accent);border-color:var(--accent)' : ''">
                                <i class="bi bi-check" style="font-size:.68rem;color:#fff;" x-show="form.remember"></i>
                            </div>
                            Ingat saya
                        </label>
                        <a href="#" style="font-size:.8rem;color:var(--accent);font-weight:700;text-decoration:none;"
                            @click.prevent="showForgot=true">Lupa password?</a>
                    </div>

                    {{-- POST /api/auth/login --}}
                    <button class="btn-primary" @click="doLogin()" :disabled="isLoading">
                        <i class="bi bi-arrow-repeat spin" x-show="isLoading"></i>
                        <i class="bi bi-box-arrow-in-right" x-show="!isLoading"></i>
                        <span x-text="isLoading ? 'Memverifikasi…' : 'Masuk Sekarang'"></span>
                    </button>
                </div>

                <div class="divider"><span>atau gunakan akun demo</span></div>
                <div class="demo-list">
                    <template x-for="demo in demoAccounts" :key="demo.email">
                        <button class="btn-ghost" @click="loginDemo(demo)">
                            <span x-text="demo.icon"></span>
                            <span x-text="demo.label"></span>
                            <span class="demo-email" x-text="demo.email"></span>
                        </button>
                    </template>
                </div>

                <div class="reg-prompt">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini →</a></div>

                <div class="school-tag">
                    <div class="st-label">🏫 Institusi</div>
                    <div class="st-name">{{ config('soalai.school.name', 'SMP YPPGI Bethani Bomou') }}</div>
                    <div class="st-addr">{{ config('soalai.school.address', 'Kabupaten Deiyai, Papua Tengah') }}</div>
                </div>
            </div>
        </div>

        {{-- ═══ MODAL: Lupa Password ═══ --}}
        {{-- POST /api/auth/forgot-password --}}
        <div x-show="showForgot" x-cloak class="modal-bg" @click.self="showForgot=false">
            <div class="modal-card">
                <div class="modal-head">
                    <div>
                        <div style="font-weight:800;font-size:1rem;margin-bottom:3px;color:var(--text);">Reset Password
                        </div>
                        <div style="font-size:.72rem;color:var(--text2);">Link reset akan dikirim ke email Anda</div>
                    </div>
                    <button class="modal-close" @click="showForgot=false">×</button>
                </div>
                <div class="fg" style="margin-bottom:18px;">
                    <label class="flabel">Email Terdaftar</label>
                    <div class="iw">
                        <i class="bi bi-envelope ico"></i>
                        <input type="email" class="finput" placeholder="guru@smpbethani.sch.id"
                            x-model="forgotEmail" />
                    </div>
                </div>
                <button class="btn-primary" @click="sendReset()" :disabled="isSendingReset">
                    <i class="bi bi-send"></i>
                    <span x-text="isSendingReset?'Mengirim…':'Kirim Link Reset'"></span>
                </button>
            </div>
        </div>

    </div>
@endsection

@section('scripts')
    <script>
        /**
         * loginApp() — Alpine component untuk halaman login
         *
         * API calls:
         *   POST /api/auth/login          → doLogin()
         *   POST /api/auth/forgot-password → sendReset()
         */
        function loginApp() {
            return {
                form: {
                    email: '',
                    password: '',
                    remember: false
                },
                errors: {
                    email: '',
                    password: ''
                },
                isLoading: false,
                isSendingReset: false,
                showPw: false,
                showForgot: false,
                forgotEmail: '',
                alertMsg: '',
                alertType: 'error',

                demoAccounts: [{
                        label: 'Demo Guru Matematika',
                        email: 'math@bethani.sch.id',
                        pw: 'demo123',
                        icon: '📐'
                    },
                    {
                        label: 'Demo Guru IPA',
                        email: 'ipa@bethani.sch.id',
                        pw: 'demo123',
                        icon: '🔬'
                    },
                ],

                validate() {
                    let ok = true;
                    if (!this.form.email) {
                        this.errors.email = 'Email wajib diisi';
                        ok = false;
                    } else if (!/\S+@\S+\.\S+/.test(this.form.email)) {
                        this.errors.email = 'Format email tidak valid';
                        ok = false;
                    }
                    if (!this.form.password) {
                        this.errors.password = 'Password wajib diisi';
                        ok = false;
                    } else if (this.form.password.length < 6) {
                        this.errors.password = 'Password minimal 6 karakter';
                        ok = false;
                    }
                    return ok;
                },

                // POST /api/auth/login
                async doLogin() {
                    this.alertMsg = '';
                    if (!this.validate()) return;
                    this.isLoading = true;
                    try {
                        const res = await fetch('/api/auth/login', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify({
                                email: this.form.email,
                                password: this.form.password,
                                remember: this.form.remember,
                            }),
                        });
                        const data = await res.json();
                        if (!res.ok) {
                            this.alertType = 'error';
                            this.alertMsg = data.message || 'Email atau password salah.';
                            if (data.errors?.email) this.errors.email = data.errors.email[0];
                            if (data.errors?.password) this.errors.password = data.errors.password[0];
                            return;
                        }
                        // Simpan Bearer token
                        sessionStorage.setItem('soalai_token', data.token || data.data?.token);
                        this.alertType = 'success';
                        this.alertMsg = `Selamat datang, ${data.data?.user?.nama || 'Guru'}! Mengalihkan…`;
                        setTimeout(() => {
                            window.location.href = '{{ route('dashboard') }}';
                        }, 700);
                    } catch (err) {
                        this.alertType = 'error';
                        this.alertMsg = 'Terjadi kesalahan koneksi. Coba lagi.';
                    } finally {
                        this.isLoading = false;
                    }
                },

                loginDemo(demo) {
                    this.form.email = demo.email;
                    this.form.password = demo.pw;
                    this.doLogin();
                },

                // POST /api/auth/forgot-password
                async sendReset() {
                    if (!this.forgotEmail) return;
                    this.isSendingReset = true;
                    try {
                        await fetch('/api/auth/forgot-password', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify({
                                email: this.forgotEmail
                            }),
                        });
                        this.showForgot = false;
                        this.alertType = 'success';
                        this.alertMsg = `Jika email terdaftar, link reset telah dikirim ke ${this.forgotEmail}`;
                        this.forgotEmail = '';
                    } finally {
                        this.isSendingReset = false;
                    }
                },
            };
        }
    </script>
@endsection
