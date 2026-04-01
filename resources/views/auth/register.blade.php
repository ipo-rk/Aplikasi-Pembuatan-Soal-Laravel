@extends('layouts.guest')
@section('title', 'Daftar')
@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/register.css') }}">
@endsection

@section('content')
    <div class="page-wrapper" x-data="registerApp()">
        <div class="reg-card">

            {{-- HEADER --}}
            <div class="card-header">
                <div class="ch-brand">
                    <div class="ch-icon"><i class="bi bi-mortarboard-fill" style="color:#fff;"></i></div>
                    <div>
                        <div style="display:flex;align-items:center;gap:8px;"><span class="ch-name">SoalAI</span></div>
                        <div class="ch-title">Buat Akun Guru</div>
                        <div class="ch-sub">{{ config('soalai.school.name', 'SMP YPPGI Bethani Bomou') }} · Daftarkan diri
                            Anda sekarang</div>
                    </div>
                </div>
                <div class="ch-login">
                    <div class="ch-login-label">Sudah punya akun?</div>
                    <a href="{{ route('login') }}">Masuk di sini →</a>
                </div>
            </div>

            {{-- Alert --}}
            <div x-show="alertMsg" class="alert-box" style="margin:0 28px 0;" :class="alertType">
                <i class="bi"
                    :class="alertType === 'error' ? 'bi-exclamation-circle-fill' : 'bi-check-circle-fill'"></i>
                <span x-text="alertMsg"></span>
            </div>

            {{-- STEPS --}}
            <div class="steps-bar">
                <template x-for="(s,i) in steps" :key="i">
                    <div class="step-item">
                        <div class="step-num" :class="step > i + 1 ? 'done' : (step === i + 1 ? 'active' : 'pending')">
                            <i class="bi bi-check" x-show="step>i+1"></i>
                            <span x-show="step<=i+1" x-text="i+1"></span>
                        </div>
                        <div>
                            <div class="step-label" :style="step === i + 1 ? 'color:var(--accent)' : ''" x-text="s.title">
                            </div>
                            <div class="step-sublabel" x-text="s.sub"></div>
                        </div>
                    </div>
                </template>
            </div>

            {{-- ═══ STEP 1: Data Pribadi ═══ --}}
            <div class="form-body fade-in" x-show="step===1">
                <div class="section-title">Data Pribadi</div>
                <div class="section-sub">Isi identitas Anda sebagai guru
                    {{ config('soalai.school.name', 'SMP YPPGI Bethani Bomou') }}</div>
                <div style="margin-bottom:22px;">
                    <div class="flabel">Pilih Avatar</div>
                    <div class="avatar-grid">
                        <template x-for="(av,i) in avatars" :key="i">
                            <div class="av-pick" :class="{ selected: form.avatar === av.bg }" :style="`background:${av.bg}`"
                                @click="form.avatar=av.bg;form.avatarEmoji=av.emoji">
                                <span x-text="av.emoji"></span>
                            </div>
                        </template>
                    </div>
                </div>
                <div class="row">
                    <div class="col-half fg">
                        <label class="flabel">Nama Lengkap *</label>
                        <div class="iw">
                            <i class="bi bi-person ico"></i>
                            <input type="text" class="finput" :class="{ err: errors.nama }"
                                placeholder="Contoh: Ibu Maria Yuliana" x-model="form.nama" @input="errors.nama=''" />
                            <i class="bi bi-check-circle-fill ok-mark" x-show="form.nama.length>3"></i>
                        </div>
                        <div class="errmsg" x-show="errors.nama"><i class="bi bi-exclamation-circle"></i><span
                                x-text="errors.nama"></span></div>
                    </div>
                    <div class="col-half fg">
                        <label class="flabel">NIP / NUPTK</label>
                        <div class="iw"><i class="bi bi-card-text ico"></i>
                            <input type="text" class="finput" placeholder="198501012010012001 (opsional)"
                                x-model="form.nip" />
                        </div>
                    </div>
                    <div class="col-half fg">
                        <label class="flabel">Email *</label>
                        <div class="iw">
                            <i class="bi bi-envelope ico"></i>
                            <input type="email" class="finput" :class="{ err: errors.email }"
                                placeholder="guru@smpbethani.sch.id" x-model="form.email" @input="errors.email=''" />
                            <i class="bi bi-check-circle-fill ok-mark" x-show="isValidEmail(form.email)"></i>
                        </div>
                        <div class="errmsg" x-show="errors.email"><i class="bi bi-exclamation-circle"></i><span
                                x-text="errors.email"></span></div>
                    </div>
                    <div class="col-half fg">
                        <label class="flabel">No. HP / WA *</label>
                        <div class="iw"><i class="bi bi-phone ico"></i>
                            <input type="tel" class="finput" :class="{ err: errors.hp }" placeholder="08123456789"
                                x-model="form.hp" @input="errors.hp=''" />
                        </div>
                        <div class="errmsg" x-show="errors.hp"><i class="bi bi-exclamation-circle"></i><span
                                x-text="errors.hp"></span></div>
                    </div>
                    <div class="col-half fg">
                        <label class="flabel">Jabatan</label>
                        <div class="iw"><i class="bi bi-briefcase ico"></i>
                            <select class="finput" style="padding-right:14px;" x-model="form.jabatan">
                                <option>Guru Tetap (PNS/PPPK)</option>
                                <option>Guru Honorer</option>
                                <option>Guru GTT</option>
                                <option>Kepala Sekolah</option>
                                <option>Waka Kurikulum</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-half fg">
                        <label class="flabel">Jenis Kelamin</label>
                        <div class="iw"><i class="bi bi-gender-ambiguous ico"></i>
                            <select class="finput" style="padding-right:14px;" x-model="form.gender">
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="action-row">
                    <a href="{{ route('login') }}" class="link-muted">← Kembali ke Login</a>
                    <button class="btn-primary" @click="nextStep(1)">Lanjut ke Akun <i
                            class="bi bi-arrow-right"></i></button>
                </div>
            </div>

            {{-- ═══ STEP 2: Akun ═══ --}}
            <div class="form-body fade-in" x-show="step===2">
                <div class="section-title">Data Akun &amp; Keamanan</div>
                <div class="section-sub">Buat password yang kuat untuk keamanan akun Anda</div>
                <div class="row">
                    <div class="col-full fg">
                        <label class="flabel">Username *</label>
                        <div class="iw">
                            <i class="bi bi-at ico"></i>
                            <input type="text" class="finput" :class="{ err: errors.username }"
                                placeholder="Contoh: bu.maria atau pak.budi" x-model="form.username"
                                @input="errors.username=''" />
                            <i class="bi bi-check-circle-fill ok-mark" x-show="form.username.length>3"></i>
                        </div>
                        <div class="hint">Huruf kecil, angka, dan titik saja.</div>
                        <div class="errmsg" x-show="errors.username"><i class="bi bi-exclamation-circle"></i><span
                                x-text="errors.username"></span></div>
                    </div>
                    <div class="col-half fg">
                        <label class="flabel">Password *</label>
                        <div class="iw">
                            <i class="bi bi-lock ico"></i>
                            <input :type="showPw ? 'text' : 'password'" class="finput" :class="{ err: errors.password }"
                                placeholder="Minimal 8 karakter…" x-model="form.password"
                                @input="errors.password='';calcStrength()" />
                            <i class="bi ico-r" :class="showPw ? 'bi-eye-slash' : 'bi-eye'" @click="showPw=!showPw"></i>
                        </div>
                        <div class="pw-bar" x-show="form.password">
                            <div class="pw-fill" :style="`width:${pwStr.pct}%;background:${pwStr.color}`"></div>
                        </div>
                        <div class="pw-label" x-show="form.password" :style="`color:${pwStr.color}`"
                            x-text="pwStr.label"></div>
                        <div class="errmsg" x-show="errors.password"><i class="bi bi-exclamation-circle"></i><span
                                x-text="errors.password"></span></div>
                    </div>
                    <div class="col-half fg">
                        <label class="flabel">Konfirmasi Password *</label>
                        <div class="iw">
                            <i class="bi bi-lock-fill ico"></i>
                            <input :type="showPw2 ? 'text' : 'password'" class="finput"
                                :class="{ err: errors.password2 }" placeholder="Ulangi password…"
                                x-model="form.password2" @input="errors.password2=''" />
                            <i class="bi ico-r" :class="showPw2 ? 'bi-eye-slash' : 'bi-eye'"
                                @click="showPw2=!showPw2"></i>
                        </div>
                        <div class="errmsg" x-show="errors.password2"><i class="bi bi-exclamation-circle"></i><span
                                x-text="errors.password2"></span></div>
                    </div>
                    <div class="col-full fg">
                        <label class="flabel">PIN Keamanan (4 digit)</label>
                        <div class="iw" style="max-width:200px;">
                            <i class="bi bi-shield-lock ico"></i>
                            <input type="password" maxlength="4" class="finput" placeholder="••••" x-model="form.pin"
                                style="letter-spacing:.3em;" />
                        </div>
                        <div class="hint">Digunakan untuk akses cepat di perangkat yang sama</div>
                    </div>
                </div>
                <div class="action-row">
                    <button class="btn-back" @click="step=1"><i class="bi bi-arrow-left"></i> Kembali</button>
                    <button class="btn-primary" @click="nextStep(2)">Lanjut ke Mengajar <i
                            class="bi bi-arrow-right"></i></button>
                </div>
            </div>

            {{-- ═══ STEP 3: Mengajar ═══ --}}
            <div class="form-body fade-in" x-show="step===3">
                <div class="section-title">Informasi Mengajar</div>
                <div class="section-sub">Ini membantu AI menghasilkan soal yang lebih relevan untuk kelas Anda</div>
                <div style="margin-bottom:20px;">
                    <label class="flabel">Mata Pelajaran yang Diajarkan *</label>
                    <div class="chip-grid3">
                        @foreach ($mapelList as $mp)
                            <div class="chip" :class="{ active: form.mapel.includes('{{ $mp }}') }"
                                @click="toggleMapel('{{ $mp }}')" x-text="'{{ $mp }}'"></div>
                        @endforeach
                    </div>
                    <div class="errmsg" x-show="errors.mapel"><i class="bi bi-exclamation-circle"></i><span
                            x-text="errors.mapel"></span></div>
                </div>
                <div class="row">
                    <div class="col-half fg">
                        <label class="flabel">Kelas yang Diajar</label>
                        <div class="chip-wrap">
                            <template x-for="k in ['VII A','VII B','VIII A','VIII B','IX A','IX B']"
                                :key="k">
                                <div class="chip" :class="{ active: form.kelas.includes(k) }" @click="toggleKelas(k)"
                                    x-text="k"></div>
                            </template>
                        </div>
                    </div>
                    <div class="col-half fg">
                        <label class="flabel">Preferensi Kurikulum</label>
                        <div style="display:flex;flex-direction:column;gap:7px;">
                            <template x-for="k in ['Kurikulum Merdeka','K13 Revisi','Keduanya']" :key="k">
                                <div class="chip chip-inline" :class="{ active: form.kurikulum === k }"
                                    @click="form.kurikulum=k" x-text="k"></div>
                            </template>
                        </div>
                    </div>
                    <div class="col-half fg">
                        <label class="flabel">Pengalaman Mengajar</label>
                        <div class="iw"><i class="bi bi-calendar3 ico"></i>
                            {{-- Nilai harus SAMA PERSIS dengan ENUM di migration --}}
                            <select class="finput" style="padding-right:14px;" x-model="form.pengalaman">
                                <option value="kurang dari 1 tahun">Kurang dari 1 tahun</option>
                                <option value="1-5 tahun">1-5 tahun</option>
                                <option value="6-10 tahun">6-10 tahun</option>
                                <option value="11-20 tahun">11-20 tahun</option>
                                <option value="lebih dari 20 tahun">Lebih dari 20 tahun</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-half fg">
                        <label class="flabel">Bio Singkat (opsional)</label>
                        <div class="iw"><i class="bi bi-chat-quote ico-top"></i>
                            <textarea class="finput" placeholder="Guru Matematika berpengalaman…" x-model="form.bio"></textarea>
                        </div>
                    </div>
                </div>
                <div class="tos-box">
                    <label class="tos-label" @click="form.tos=!form.tos">
                        <div class="tos-cb"
                            :style="form.tos ? 'background:var(--accent);border-color:var(--accent)' : ''">
                            <i class="bi bi-check" style="color:#fff;font-size:.7rem;" x-show="form.tos"></i>
                        </div>
                        <span class="tos-text">Saya menyetujui <strong>Syarat &amp; Ketentuan</strong> penggunaan SoalAI
                            dan memberikan izin penggunaan data untuk keperluan peningkatan kualitas layanan di
                            {{ config('soalai.school.name', 'SMP YPPGI Bethani Bomou') }}.</span>
                    </label>
                    <div class="errmsg" x-show="errors.tos" style="margin-top:8px;"><i
                            class="bi bi-exclamation-circle"></i><span x-text="errors.tos"></span></div>
                </div>
                <div class="action-row">
                    <button class="btn-back" @click="step=2"><i class="bi bi-arrow-left"></i> Kembali</button>
                    {{-- POST /api/auth/register --}}
                    <button class="btn-primary" @click="doRegister()" :disabled="isLoading">
                        <i class="bi bi-arrow-repeat spin" x-show="isLoading"></i>
                        <i class="bi bi-check-circle" x-show="!isLoading"></i>
                        <span x-text="isLoading?'Mendaftarkan…':'Daftar Sekarang'"></span>
                    </button>
                </div>
            </div>

            {{-- ═══ STEP 4: Sukses ═══ --}}
            <div class="success-screen fade-in" x-show="step===4">
                <div class="success-emoji">🎉</div>
                <div class="success-title">Pendaftaran Berhasil!</div>
                <p class="success-body">Selamat, <strong x-text="form.nama"></strong>! Akun Anda telah berhasil dibuat.
                    Anda kini dapat menggunakan SoalAI.</p>
                <div class="summary-card">
                    <div class="summary-head">
                        <div class="summary-av" :style="`background:${form.avatar}`"><span
                                x-text="form.avatarEmoji"></span></div>
                        <div>
                            <div class="summary-name" x-text="form.nama"></div>
                            <div class="summary-meta" x-text="form.jabatan+' · '+form.email"></div>
                        </div>
                    </div>
                    <div class="summary-grid">
                        <div class="summary-cell">
                            <div class="summary-cell-label">Mapel</div>
                            <div class="summary-cell-val"
                                x-text="form.mapel.slice(0,2).join(', ')+(form.mapel.length>2?' +'+(form.mapel.length-2):'')">
                            </div>
                        </div>
                        <div class="summary-cell">
                            <div class="summary-cell-label">Kurikulum</div>
                            <div class="summary-cell-val" x-text="form.kurikulum"></div>
                        </div>
                    </div>
                </div>
                <div class="success-actions">
                    <a href="{{ route('dashboard') }}">
                        <button class="btn-primary"><i class="bi bi-box-arrow-in-right"></i> Masuk ke Dashboard</button>
                    </a>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('scripts')
    <script>
        /**
         * registerApp() — Alpine component untuk halaman registrasi
         *
         * API calls:
         *   POST /api/auth/register → doRegister()
         */
        function registerApp() {
            return {
                step: 1,
                isLoading: false,
                showPw: false,
                showPw2: false,
                alertMsg: '',
                alertType: 'error',
                steps: [{
                        title: 'Data Pribadi',
                        sub: 'Identitas guru'
                    },
                    {
                        title: 'Akun',
                        sub: 'Email & password'
                    },
                    {
                        title: 'Mengajar',
                        sub: 'Mapel & kelas'
                    },
                    {
                        title: 'Selesai',
                        sub: 'Akun aktif'
                    },
                ],
                form: {
                    nama: '',
                    nip: '',
                    email: '',
                    hp: '',
                    jabatan: 'Guru Tetap (PNS/PPPK)',
                    gender: 'L',
                    username: '',
                    password: '',
                    password2: '',
                    pin: '',
                    mapel: [],
                    kelas: [],
                    kurikulum: 'Kurikulum Merdeka',
                    pengalaman: '1-5 tahun', // ← default value, harus cocok dengan ENUM migration
                    bio: '',
                    tos: false,
                    avatar: '#c8401a',
                    avatarEmoji: '👩‍🏫',
                },
                errors: {},
                pwStr: {
                    pct: 0,
                    color: '#e53e3e',
                    label: ''
                },
                avatars: [{
                        bg: '#c8401a',
                        emoji: '👩‍🏫'
                    }, {
                        bg: '#1e7a6e',
                        emoji: '👨‍🏫'
                    },
                    {
                        bg: '#c9a227',
                        emoji: '👩‍💻'
                    }, {
                        bg: '#5a4fcf',
                        emoji: '👨‍💻'
                    },
                    {
                        bg: '#0d1117',
                        emoji: '🎓'
                    }, {
                        bg: '#2d7dd2',
                        emoji: '📚'
                    },
                ],

                isValidEmail: e => /\S+@\S+\.\S+/.test(e),
                toggleMapel(m) {
                    const i = this.form.mapel.indexOf(m);
                    i >= 0 ? this.form.mapel.splice(i, 1) : this.form.mapel.push(m);
                },
                toggleKelas(k) {
                    const i = this.form.kelas.indexOf(k);
                    i >= 0 ? this.form.kelas.splice(i, 1) : this.form.kelas.push(k);
                },
                calcStrength() {
                    const p = this.form.password;
                    let s = 0;
                    if (p.length >= 8) s++;
                    if (/[A-Z]/.test(p)) s++;
                    if (/[0-9]/.test(p)) s++;
                    if (/[^A-Za-z0-9]/.test(p)) s++;
                    const m = [{
                        pct: 25,
                        color: '#e53e3e',
                        label: 'Sangat Lemah'
                    }, {
                        pct: 50,
                        color: '#e87d2b',
                        label: 'Lemah'
                    }, {
                        pct: 75,
                        color: '#c9a227',
                        label: 'Sedang'
                    }, {
                        pct: 100,
                        color: '#1e7a6e',
                        label: 'Kuat ✓'
                    }];
                    this.pwStr = m[Math.max(0, s - 1)] || m[0];
                },
                nextStep(from) {
                    this.errors = {};
                    if (from === 1) {
                        if (!this.form.nama) {
                            this.errors.nama = 'Nama wajib diisi';
                            return;
                        }
                        if (!this.form.email) {
                            this.errors.email = 'Email wajib diisi';
                            return;
                        }
                        if (!this.isValidEmail(this.form.email)) {
                            this.errors.email = 'Format email tidak valid';
                            return;
                        }
                        if (!this.form.hp) {
                            this.errors.hp = 'No. HP wajib diisi';
                            return;
                        }
                    }
                    if (from === 2) {
                        if (!this.form.username || this.form.username.length < 3) {
                            this.errors.username = 'Username minimal 3 karakter';
                            return;
                        }
                        if (!this.form.password || this.form.password.length < 8) {
                            this.errors.password = 'Password minimal 8 karakter';
                            return;
                        }
                        if (this.form.password !== this.form.password2) {
                            this.errors.password2 = 'Password tidak cocok';
                            return;
                        }
                    }
                    this.step++;
                },

                // POST /api/auth/register
                async doRegister() {
                    this.errors = {};
                    if (this.form.mapel.length === 0) {
                        this.errors.mapel = 'Pilih minimal 1 mata pelajaran';
                        return;
                    }
                    if (!this.form.tos) {
                        this.errors.tos = 'Anda harus menyetujui syarat & ketentuan';
                        return;
                    }
                    this.isLoading = true;
                    try {
                        const res = await fetch('/api/auth/register', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify({
                                nama: this.form.nama,
                                nip: this.form.nip,
                                email: this.form.email,
                                hp: this.form.hp,
                                jabatan: this.form.jabatan,
                                gender: this.form.gender,
                                username: this.form.username,
                                password: this.form.password,
                                password_confirmation: this.form.password2,
                                pin: this.form.pin,
                                mapel: this.form.mapel,
                                kelas: this.form.kelas,
                                kurikulum: this.form.kurikulum,
                                pengalaman: this.form.pengalaman,
                                bio: this.form.bio,
                                avatar: this.form.avatar,
                                avatar_emoji: this.form.avatarEmoji,
                            }),
                        });
                        const data = await res.json();
                        if (!res.ok) {
                            this.alertType = 'error';
                            // Tampilkan error validasi field
                            if (data.errors) {
                                Object.assign(this.errors, Object.fromEntries(
                                    Object.entries(data.errors).map(([k, v]) => [k, v[0]])
                                ));
                                // Kembali ke step yang relevan
                                if (this.errors.nama || this.errors.email || this.errors.hp) this.step = 1;
                                else if (this.errors.username || this.errors.password) this.step = 2;
                            }
                            this.alertMsg = data.message || 'Terjadi kesalahan pendaftaran.';
                            return;
                        }
                        // Simpan token
                        if (data.token || data.data?.token) {
                            sessionStorage.setItem('soalai_token', data.token || data.data.token);
                        }
                        this.step = 4;
                    } catch (e) {
                        this.alertType = 'error';
                        this.alertMsg = 'Terjadi kesalahan koneksi. Coba lagi.';
                    } finally {
                        this.isLoading = false;
                    }
                },
            };
        }
    </script>
@endsection
