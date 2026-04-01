/**
 * SoalAI — app.js (Final)
 * Alpine.js SPA + SweetAlert2 + All API endpoints
 */

// ─── SWEETALERT2 HELPERS ──────────────────────────────────────────────────────

async function swalConfirm(title, text, confirmText = 'Ya, Lanjutkan', icon = 'warning') {
    const result = await Swal.fire({
        title, text, icon,
        showCancelButton: true,
        confirmButtonColor: '#c8401a',
        cancelButtonColor: '#6b7280',
        confirmButtonText: confirmText,
        cancelButtonText: 'Batal',
        customClass: { popup: 'swal-popup-custom' },
    });
    return result.isConfirmed;
}

// ─── HTTP CLIENT ──────────────────────────────────────────────────────────────

const _cfg = window.__SOALAI__ || {};

function _csrf() { return document.querySelector('meta[name="csrf-token"]')?.content || ''; }
function _token() { return sessionStorage.getItem('soalai_token') || ''; }

async function _api(method, path, body = null) {
    const headers = {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': _csrf(),
    };
    if (_token()) headers['Authorization'] = `Bearer ${_token()}`;

    const res = await fetch('/api' + path, { method, headers, body: body ? JSON.stringify(body) : undefined });
    const json = await res.json().catch(() => ({}));
    if (!res.ok) {
        const err = new Error(json.message || 'Terjadi kesalahan');
        err.errors = json.errors || {};
        err.status = res.status;
        throw err;
    }
    return json;
}

const GET = p => _api('GET', p);
const POST = (p, d) => _api('POST', p, d);
const PUT = (p, d) => _api('PUT', p, d);
const PATCH = (p, d) => _api('PATCH', p, d);
const DELETE = p => _api('DELETE', p);

// ─── SOAL NORMALIZATION ───────────────────────────────────────────────────────

const _JENIS_COLOR = {
    'Pilihan Ganda': '#c8401a',
    'Benar/Salah': '#1e7a6e',
    'Isian Singkat': '#c9a227',
    'Esai Pendek': '#5a4fcf',
};

let _soalIdCounter = 0;
function _uniqueId() {
    _soalIdCounter++;
    // FIX: kombinasi timestamp microsecond + counter — dijamin unik
    return (Date.now() * 10000) + (_soalIdCounter * 7) + Math.floor(Math.random() * 7);
}

function _normalizeSoal(raw) {
    if (!raw || typeof raw !== 'object') return null;
    if (!raw.pertanyaan) return null;

    return {
        ...raw,
        // FIX: jika id dari server ada dan valid, pakai. Jika tidak, buat baru.
        id: (raw.id != null && raw.id !== 0) ? raw.id : _uniqueId(),
        color: raw.color || _JENIS_COLOR[raw.jenis] || '#c8401a',
        editing: false,
        showPenjelasan: false,
        jawabanIdx: raw.jawabanIdx ?? raw.jawaban_idx ?? null,
    };
}

function _normalizeSoalList(rawArr) {
    if (!Array.isArray(rawArr)) return [];
    const seenIds = new Set();
    return rawArr
        .map(_normalizeSoal)
        .filter(s => {
            if (!s) return false;
            // FIX: paksa ID unik — jika duplikat, ganti dengan ID baru
            while (seenIds.has(s.id)) {
                s.id = _uniqueId();
            }
            seenIds.add(s.id);
            return true;
        });
}

// ─── ALPINE COMPONENT ────────────────────────────────────────────────────────

function app() {
    return {

        // ── UI State ──
        page: 'generator',
        sidebarOpen: false, userMenuOpen: false, showNotifDropdown: false,
        showPreview: false, showChangePw: false, showLogoutConfirm: false,
        showEditBank: false, showAddBank: false, showHistoryDetail: false,
        profileEditMode: false, dragOver: false,
        isGenerating: false, loadingMsg: 'Menghubungi AI…', loadingPct: 0,
        inputTab: 'topik', uploadedFile: null,
        toastMsg: '', toastIcon: '', toastColor: '', _toastTimer: null,

        // ── Data ──
        user: {}, editForm: {},
        settings: {
            theme: 'light', bahasa: 'id', bahasaSoalDefault: 'id',
            kurikulumDefault: 'Kurikulum Merdeka', defaultJumlah: 10,
            autoPenjelasan: true, autoSaveBank: false,
            notifEmail: true, notifPush: false, notifTips: true, twoFa: false,
        },
        config: {
            mapel: '', kelas: 'VII (Tujuh)', kurikulum: 'Kurikulum Merdeka',
            jenis: ['Pilihan Ganda'], level: 'Sedang',
            jumlah: 10, topik: '', materi: '', lang: 'id',
        },
        soalList: [], bankSoal: [], historyList: [], historyDetail: null,
        notifications: [], unreadNotif: 0, totalSoalDibuat: 0,
        bankSearch: '', bankFilterMapel: '', bankFilterJenis: '',
        pwForm: {}, pwError: '',
        bankForm: {
            pertanyaan: '', jenis: 'Pilihan Ganda', level: 'Sedang',
            mapel: '', kelas: 'VII (Tujuh)', kurikulum: 'Kurikulum Merdeka',
            opsi: ['', '', '', ''], jawabanIdx: 0, jawaban: '', penjelasan: '',
        },

        // ── Static Lists ──
        allMapel: _cfg.mapel || ['Matematika', 'IPA (Sains)', 'IPS', 'Bahasa Indonesia', 'Bahasa Inggris', 'PKn / PPKn', 'Seni Budaya', 'PJOK', 'Prakarya', 'TIK'],
        jenisList: [
            { val: 'Pilihan Ganda', label: 'Pilihan Ganda', icon: '🔘' },
            { val: 'Benar/Salah', label: 'Benar/Salah', icon: '✅' },
            { val: 'Isian Singkat', label: 'Isian Singkat', icon: '✏️' },
            { val: 'Esai Pendek', label: 'Esai Pendek', icon: '📝' },
        ],
        levelList: [
            { val: 'Mudah', label: 'Mudah', bloom: 'C1–C2', color: '#1e7a6e' },
            { val: 'Sedang', label: 'Sedang', bloom: 'C3–C4', color: '#c9a227' },
            { val: 'Sulit', label: 'Sulit', bloom: 'C5–C6', color: '#c8401a' },
        ],
        avatarOptions: [
            { bg: '#c8401a', emoji: '👩‍🏫' }, { bg: '#1e7a6e', emoji: '👨‍🏫' },
            { bg: '#c9a227', emoji: '👩‍💻' }, { bg: '#5a4fcf', emoji: '👨‍💻' },
            { bg: '#0d1117', emoji: '🎓' }, { bg: '#2d7dd2', emoji: '📚' },
        ],
        topikContoh: [],

        // ── INIT ────────────────────────────────────────────────────────────
        async init() {
            if (!_token()) { window.location.href = '/login'; return; }
            await Promise.all([this.loadUser(), this.loadBank(), this.loadHistory(), this.loadNotif()]);

            // Ambil nilai dari settings — hanya update field config yang relevan
            this.config.jumlah = this.settings.defaultJumlah || 10;
            this.config.kurikulum = this.settings.kurikulumDefault || 'Kurikulum Merdeka';
            this.config.lang = this.settings.bahasaSoalDefault || 'id';

            // FIX: reset topik & materi secara eksplisit — mencegah nilai 'id'
            // yang bisa masuk dari settings.bahasaSoalDefault ter-bleed ke config.topik
            this.config.topik = '';
            this.config.materi = '';

            this.updateTopikContoh();
        },

        // ── AUTH ─────────────────────────────────────────────────────────────
        async loadUser() {
            try {
                const res = await GET('/auth/me');
                const u = res.data || res.user || res;
                this.user = u;
                // FIX: hanya merge settings — TIDAK spread ke config
                this.settings = { ...this.settings, ...(u.settings || {}) };
                this.totalSoalDibuat = u.total_soal_dibuat || 0;
                this.applyTheme();
            } catch (e) {
                if (e.status === 401) { sessionStorage.removeItem('soalai_token'); window.location.href = '/login'; }
            }
        },

        doLogout() { this.showLogoutConfirm = true; },

        async confirmLogout() {
            try { await POST('/auth/logout'); } catch (_) { }
            sessionStorage.removeItem('soalai_token');
            document.getElementById('form-logout')?.submit();
        },

        async changePassword() {
            this.pwError = '';
            if (!this.pwForm.old) { this.pwError = 'Password lama wajib diisi'; return; }
            if (!this.pwForm.new || this.pwForm.new.length < 8) { this.pwError = 'Password baru minimal 8 karakter'; return; }
            if (this.pwForm.new !== this.pwForm.confirm) { this.pwError = 'Konfirmasi password tidak cocok'; return; }
            try {
                await POST('/auth/change-password', {
                    current_password: this.pwForm.old,
                    password: this.pwForm.new,
                    password_confirmation: this.pwForm.confirm,
                });
                this.showChangePw = false;
                this.pwForm = {};
                this.toast('Password berhasil diubah!', 'bi-shield-check', '#1e7a6e');
            } catch (e) { this.pwError = e.message || 'Gagal mengubah password'; }
        },

        // ── GENERATOR ────────────────────────────────────────────────────────
        async generateSoal() {
            if (this.isGenerating) return;
            if (!this.config.mapel) { this.toast('Pilih mata pelajaran terlebih dahulu', 'bi-exclamation-circle', '#c8401a'); return; }
            if (!this.config.jenis.length) { this.toast('Pilih minimal 1 jenis soal', 'bi-exclamation-circle', '#c8401a'); return; }

            this.isGenerating = true;
            this.soalList = [];
            this.loadingPct = 0;

            const steps = [
                [15, 'Menghubungi AI…', 300],
                [40, 'Menganalisis materi…', 600],
                [65, 'Menyusun soal…', 500],
                [85, 'Menambahkan penjelasan…', 400],
            ];
            for (const [pct, msg, delay] of steps) {
                await this._delay(delay);
                this.loadingPct = pct;
                this.loadingMsg = msg;
            }

            try {
                const res = await POST('/generator/generate', {
                    mapel: this.config.mapel,
                    kelas: this.config.kelas,
                    kurikulum: this.config.kurikulum,
                    jenis: this.config.jenis,
                    level: this.config.level,
                    jumlah: parseInt(this.config.jumlah) || 10,
                    topik: this.config.topik,
                    materi: this.config.materi,
                    lang: this.config.lang,
                });

                this.loadingPct = 100;
                this.loadingMsg = 'Selesai!';

                const soalRaw = res.soal || res.data?.soal || [];
                this.soalList = _normalizeSoalList(soalRaw);

                this.totalSoalDibuat += this.soalList.length;
                await Promise.all([this.loadHistory(), this.loadNotif()]);
                if (this.settings.autoSaveBank) await this.simpanSemuaKeBankSoal(true);
                this.toast(`✅ ${this.soalList.length} soal berhasil dibuat!`, 'bi-stars', '#1e7a6e');
            } catch (e) {
                // FIX: tampilkan detail field error 422 agar mudah debug
                let msg = e.message || 'Generate gagal';
                if (e.errors && typeof e.errors === 'object') {
                    const detail = Object.values(e.errors).flat().join(' | ');
                    if (detail) msg = detail;
                }
                this.toast(msg, 'bi-exclamation-circle', '#c8401a');
            } finally {
                this.isGenerating = false;
            }
        },

        async regenerateSoal(soal, idx) {
            try {
                const res = await POST('/generator/regenerate', {
                    mapel: this.config.mapel,
                    kelas: this.config.kelas,
                    kurikulum: this.config.kurikulum,
                    jenis: soal.jenis,
                    level: soal.level,
                    topik: this.config.topik,
                    lang: this.config.lang,
                });

                const raw = res.soal || res.data?.soal;
                if (raw) {
                    const normalized = _normalizeSoal(raw);
                    if (normalized) {
                        normalized.id = soal.id;
                        this.soalList[idx] = normalized;
                        this.soalList = [...this.soalList];
                    }
                }
                this.toast('Soal berhasil di-regenerate', 'bi-arrow-repeat', '#c9a227');
            } catch (e) { this.toast(e.message, 'bi-exclamation-circle', '#c8401a'); }
        },

        hapusSoal(id) { this.soalList = this.soalList.filter(s => s.id !== id); },
        resetSoal() { this.soalList = []; },
        acakSoal() { this.soalList = [...this.soalList].sort(() => Math.random() - .5); this.toast('Urutan soal diacak', 'bi-shuffle', '#c9a227'); },

        toggleJenis(v) {
            const i = this.config.jenis.indexOf(v);
            if (i >= 0) { if (this.config.jenis.length > 1) this.config.jenis.splice(i, 1); }
            else this.config.jenis.push(v);
        },

        updateTopikContoh() {
            const map = {
                'Matematika': ['Bilangan Bulat & Pecahan', 'Persamaan Linear Satu Variabel', 'Himpunan', 'Perbandingan & Skala', 'Teorema Pythagoras', 'Statistika & Peluang', 'Bangun Datar & Luas', 'Sistem Persamaan Linear'],
                'IPA (Sains)': ['Fotosintesis & Respirasi', 'Sistem Tata Surya', 'Sel & Jaringan Makhluk Hidup', 'Ekosistem & Rantai Makanan', 'Zat & Perubahannya', 'Gerak pada Makhluk Hidup', 'Tekanan Zat Padat, Cair & Gas', 'Cahaya & Alat Optik'],
                'IPS': ['Letak Wilayah Indonesia', 'Revolusi Industri', 'Perdagangan Internasional', 'Kegiatan Ekonomi Masyarakat', 'Interaksi Sosial & Lembaga Sosial', 'Perkembangan Kolonialisme di Indonesia', 'Mobilitas Sosial', 'Globalisasi & Dampaknya'],
                'Bahasa Indonesia': ['Teks Prosedur', 'Teks Laporan Hasil Observasi', 'Puisi Rakyat (Pantun, Syair, Gurindam)', 'Cerpen & Unsur Pembangunnya', 'Teks Eksposisi', 'Teks Persuasi', 'Teks Drama', 'Surat Resmi & Tidak Resmi'],
                'Bahasa Inggris': ['Simple Present Tense', 'Descriptive Text', 'Narrative Text', 'Greeting, Leave Taking & Introduction', 'Recount Text', 'Procedure Text', 'Expressing Opinion & Suggestions', 'Comparative & Superlative Adjectives'],
                'PKn / PPKn': ['Pancasila sebagai Dasar Negara', 'UUD 1945 & Amandemennya', 'Hak Asasi Manusia (HAM)', 'Bela Negara & Cinta Tanah Air', 'Lembaga Negara Indonesia', 'Kebhinnekaan & Toleransi', 'Norma & Hukum dalam Masyarakat', 'Demokrasi di Indonesia'],
                'Seni Budaya': ['Seni Rupa Nusantara', 'Ragam Tari Daerah Indonesia', 'Musik Tradisional & Modern', 'Menggambar Flora, Fauna & Alam', 'Seni Batik & Kerajinan Daerah', 'Pementasan Seni Teater', 'Apresiasi Karya Seni Rupa', 'Vokal & Paduan Suara'],
                'PJOK': ['Kebugaran Jasmani', 'Permainan Bola Besar (Sepak Bola, Voli, Basket)', 'Permainan Bola Kecil (Bulu Tangkis, Tenis Meja)', 'Atletik (Lari, Lompat, Lempar)', 'Renang Gaya Bebas & Dada', 'Senam Lantai & Irama', 'Pencak Silat & Bela Diri', 'Kesehatan & Gaya Hidup Sehat'],
                'Prakarya': ['Kerajinan dari Bahan Alam', 'Kerajinan dari Bahan Limbah', 'Budidaya Tanaman Sayuran', 'Budidaya Ternak & Ikan', 'Pengolahan Bahan Pangan Serealia', 'Pengolahan Hasil Peternakan & Perikanan', 'Rekayasa Teknologi Sederhana', 'Wirausaha Produk Kerajinan'],
                'TIK': ['Pengenalan Komputer & Perangkat', 'Microsoft Word (Pengolah Kata)', 'Microsoft Excel (Pengolah Angka)', 'Microsoft PowerPoint (Presentasi)', 'Internet & Browsing Aman', 'Email & Komunikasi Digital', 'Keamanan Data & Privasi Online', 'Literasi Digital & Hoaks'],
            };
            this.topikContoh = map[this.config.mapel] || [
                `Materi Dasar ${this.config.mapel || 'Pelajaran'}`,
                `Konsep Utama ${this.config.mapel || 'Pelajaran'}`,
                `Penerapan ${this.config.mapel || 'Pelajaran'} dalam Kehidupan`,
                `Evaluasi ${this.config.mapel || 'Pelajaran'}`,
            ];
        },

        // ── BANK SOAL ─────────────────────────────────────────────────────────
        async loadBank(params = '') {
            try {
                const res = await GET('/bank-soal' + (params ? '?' + params : ''));
                this.bankSoal = Array.isArray(res.data) ? res.data : (res.data?.data || []);
            } catch (e) { console.warn('loadBank:', e.message); }
        },

        async searchBank() {
            const q = new URLSearchParams();
            if (this.bankSearch) q.set('search', this.bankSearch);
            if (this.bankFilterMapel) q.set('mapel', this.bankFilterMapel);
            if (this.bankFilterJenis) q.set('jenis', this.bankFilterJenis);
            q.set('per_page', '200');
            await this.loadBank(q.toString());
        },

        get filteredBank() {
            return this.bankSoal.filter(b => {
                const s = this.bankSearch.toLowerCase();
                return (!s || b.pertanyaan?.toLowerCase().includes(s))
                    && (!this.bankFilterMapel || b.mapel === this.bankFilterMapel)
                    && (!this.bankFilterJenis || b.jenis === this.bankFilterJenis);
            });
        },

        async simpanKeBankSoal(soal) {
            try {
                await POST('/bank-soal', this._soalPayload(soal));
                await this.loadBank();
                this.toast('Soal disimpan ke bank!', 'bi-bookmark-check-fill', '#1e7a6e');
            } catch (e) { this.toast(e.message, 'bi-exclamation-circle', '#c8401a'); }
        },

        async simpanSemuaKeBankSoal(silent = false) {
            if (!this.soalList.length) return;
            try {
                const res = await POST('/bank-soal/bulk', {
                    soals: this.soalList.map(s => this._soalPayload(s)),
                    mapel: this.config.mapel || '',
                    kelas: this.config.kelas || 'VII (Tujuh)',
                    kurikulum: this.config.kurikulum || 'Kurikulum Merdeka',
                    topik: this.config.topik || null,
                });
                await this.loadBank();
                if (!silent) {
                    const saved = res.added ?? res.saved ?? res.data?.saved ?? this.soalList.length;
                    this.toast(`${saved} soal disimpan ke bank!`, 'bi-bookmark-star-fill', '#1e7a6e');
                }
            } catch (e) { this.toast(e.message, 'bi-exclamation-circle', '#c8401a'); }
        },

        async saveBankSoal() {
            if (!this.bankForm.pertanyaan?.trim()) { this.toast('Pertanyaan wajib diisi', 'bi-exclamation-circle', '#c8401a'); return; }
            try {
                if (this.bankForm.id) {
                    await PUT(`/bank-soal/${this.bankForm.id}`, this.bankForm);
                    this.toast('Soal berhasil diupdate!', 'bi-check-circle-fill', '#1e7a6e');
                } else {
                    await POST('/bank-soal', this.bankForm);
                    this.toast('Soal ditambahkan ke bank!', 'bi-plus-circle-fill', '#1e7a6e');
                }
                this.showEditBank = false;
                this.showAddBank = false;
                this._resetBankForm();
                await this.loadBank();
            } catch (e) { this.toast(e.message, 'bi-exclamation-circle', '#c8401a'); }
        },

        async hapusBankSoal(id) {
            const ok = await swalConfirm('Hapus Soal?', 'Soal ini akan dihapus dari bank soal.', 'Ya, Hapus');
            if (!ok) return;
            try {
                await DELETE(`/bank-soal/${id}`);
                this.bankSoal = this.bankSoal.filter(b => b.id !== id);
                this.toast('Soal dihapus dari bank', 'bi-trash', '#c8401a');
            } catch (e) { this.toast(e.message, 'bi-exclamation-circle', '#c8401a'); }
        },

        async clearBankSoal() {
            const ok = await swalConfirm('Hapus Semua Soal?', 'Semua soal di bank akan dihapus permanen dan tidak bisa dikembalikan.', 'Ya, Hapus Semua');
            if (!ok) return;
            try {
                await DELETE('/bank-soal/all');
                this.bankSoal = [];
                this.toast('Semua soal bank dihapus', 'bi-trash3', '#c8401a');
            } catch (e) { this.toast(e.message, 'bi-exclamation-circle', '#c8401a'); }
        },

        async exportBank() {
            try {
                const res = await GET('/bank-soal/export');
                if (res.data?.url) window.open(res.data.url, '_blank');
                else this.toast('Export berhasil', 'bi-download', '#1e7a6e');
            } catch (e) { this.toast(e.message, 'bi-exclamation-circle', '#c8401a'); }
        },

        editBankSoal(b) {
            this.bankForm = { ...b, opsi: b.opsi ? [...b.opsi] : ['', '', '', ''] };
            this.showEditBank = true;
        },

        gunakanSoal(b) {
            const s = _normalizeSoal({ ...b });
            if (s) {
                s.id = _uniqueId();
                this.soalList.push(s);
            }
            this.goPage('generator');
            this.toast('Soal ditambahkan ke generator', 'bi-clipboard-plus', '#1e7a6e');
        },

        _soalPayload(s) {
            return {
                pertanyaan: s.pertanyaan,
                jenis: s.jenis,
                level: s.level,
                mapel: s.mapel || this.config.mapel || '',
                kelas: s.kelas || this.config.kelas || 'VII (Tujuh)',
                kurikulum: s.kurikulum || this.config.kurikulum || 'Kurikulum Merdeka',
                opsi: s.opsi || null,
                jawaban_idx: s.jawabanIdx ?? s.jawaban_idx ?? null,
                jawaban: s.jawaban || null,
                penjelasan: s.penjelasan || null,
            };
        },

        _resetBankForm() {
            this.bankForm = {
                pertanyaan: '', jenis: 'Pilihan Ganda', level: 'Sedang',
                mapel: this.config.mapel || (this.allMapel[0] || ''),
                kelas: this.config.kelas || 'VII (Tujuh)',
                kurikulum: 'Kurikulum Merdeka',
                opsi: ['', '', '', ''], jawabanIdx: 0, jawaban: '', penjelasan: '',
            };
        },

        // ── HISTORY ───────────────────────────────────────────────────────────
        async loadHistory() {
            try {
                const res = await GET('/history');
                const list = Array.isArray(res.data) ? res.data : (res.data?.data || []);
                this.historyList = list.map(h => ({
                    ...h,
                    jml: h.jml_soal || h.soal_data?.length || 0,
                    meta: [h.mapel, h.kelas, h.level].filter(Boolean).join(' · '),
                }));
            } catch (e) { console.warn('loadHistory:', e.message); }
        },

        async bukaHistory(h) {
            try {
                const res = await GET(`/history/${h.id}`);
                // FIX: HistoryController.show() mengembalikan key 'history', bukan 'data'
                const d = res.data || res.history || res;
                this.historyDetail = {
                    ...d,
                    soalData: d.soal_data || [],
                    jml: d.jml_soal || d.soal_data?.length || 0,
                    meta: [d.mapel, d.kelas, d.level].filter(Boolean).join(' · '),
                };
                this.showHistoryDetail = true;
            } catch (e) { this.toast(e.message, 'bi-exclamation-circle', '#c8401a'); }
        },

        loadHistoryToGenerator(h) {
            if (!h?.soalData?.length) return;
            this.soalList = _normalizeSoalList(h.soalData);
            this.showHistoryDetail = false;
            this.goPage('generator');
            this.toast('Soal dari riwayat dimuat ke generator', 'bi-arrow-left-right', '#c9a227');
        },

        async hapusHistory(id) {
            const ok = await swalConfirm('Hapus Riwayat?', 'Riwayat generate ini akan dihapus.', 'Ya, Hapus');
            if (!ok) return;
            try {
                await DELETE(`/history/${id}`);
                this.historyList = this.historyList.filter(h => h.id !== id);
                this.toast('Riwayat dihapus', 'bi-trash', '#c8401a');
            } catch (e) { this.toast(e.message, 'bi-exclamation-circle', '#c8401a'); }
        },

        async clearHistory() {
            const ok = await swalConfirm('Hapus Semua Riwayat?', 'Semua riwayat generate akan dihapus permanen.', 'Ya, Hapus Semua');
            if (!ok) return;
            try {
                await DELETE('/history/all');
                this.historyList = [];
                this.toast('Semua riwayat dihapus', 'bi-trash3', '#c8401a');
            } catch (e) { this.toast(e.message, 'bi-exclamation-circle', '#c8401a'); }
        },

        // ── PROFILE ───────────────────────────────────────────────────────────
        async loadProfile() {
            try {
                const res = await GET('/profile');
                // FIX: ProfileController.show() mengembalikan key 'user', bukan 'data'
                const u = res.user || res.data || res;
                this.user = u;
                this.settings = { ...this.settings, ...(u.settings || {}) };
            } catch (e) { console.warn('loadProfile:', e.message); }
        },

        async saveProfile() {
            try {
                const res = await PUT('/profile', {
                    nama: this.editForm.nama,
                    nip: this.editForm.nip,
                    email: this.editForm.email,
                    hp: this.editForm.hp,
                    jabatan: this.editForm.jabatan,
                    gender: this.editForm.gender,
                    pengalaman: this.editForm.pengalaman,
                    bio: this.editForm.bio,
                    avatar: this.editForm.avatar || this.user.avatar,
                    avatar_emoji: this.editForm.avatarEmoji || this.user.avatarEmoji,
                    mapel: this.editForm.mapel,
                    kelas: this.editForm.kelas,
                    kurikulum: this.editForm.kurikulum,
                });
                // FIX: ProfileController.update() mengembalikan key 'user', bukan 'data'
                this.user = res.user || res.data || res;
                this.profileEditMode = false;
                this.toast('Profil berhasil disimpan!', 'bi-check-circle-fill', '#1e7a6e');
            } catch (e) { this.toast(e.message || 'Gagal menyimpan profil', 'bi-exclamation-circle', '#c8401a'); }
        },

        toggleEditMapel(m) { if (!this.editForm.mapel) this.editForm.mapel = []; const i = this.editForm.mapel.indexOf(m); i >= 0 ? this.editForm.mapel.splice(i, 1) : this.editForm.mapel.push(m); },
        toggleEditKelas(k) { if (!this.editForm.kelas) this.editForm.kelas = []; const i = this.editForm.kelas.indexOf(k); i >= 0 ? this.editForm.kelas.splice(i, 1) : this.editForm.kelas.push(k); },

        // ── SETTINGS ──────────────────────────────────────────────────────────
        async loadSettings() {
            try {
                const res = await GET('/settings');
                this.settings = { ...this.settings, ...(res.data || res) };
                this.applyTheme();
            } catch (e) { console.warn('loadSettings:', e.message); }
        },

        async saveSettings() {
            try {
                await PUT('/settings', {
                    bahasa: this.settings.bahasa,
                    theme: this.settings.theme,
                    bahasa_soal_default: this.settings.bahasaSoalDefault,
                    kurikulum_default: this.settings.kurikulumDefault,
                    auto_penjelasan: this.settings.autoPenjelasan,
                    default_jumlah: this.settings.defaultJumlah,
                    auto_save_bank: this.settings.autoSaveBank,
                    notif_email: this.settings.notifEmail,
                    notif_push: this.settings.notifPush,
                    notif_tips: this.settings.notifTips,
                    two_fa: this.settings.twoFa,
                });
                this.applyTheme();
                this.toast('Pengaturan disimpan', 'bi-check-circle-fill', '#1e7a6e');
            } catch (e) { console.warn('saveSettings:', e.message); }
        },

        async resetSettings() {
            const ok = await swalConfirm('Reset Pengaturan?', 'Semua pengaturan akan kembali ke nilai default.', 'Ya, Reset');
            if (!ok) return;
            try {
                const res = await POST('/settings/reset');
                this.settings = { ...this.settings, ...(res.data || res) };
                this.applyTheme();
                this.toast('Pengaturan direset ke default', 'bi-arrow-counterclockwise', '#c9a227');
            } catch (e) { this.toast(e.message, 'bi-exclamation-circle', '#c8401a'); }
        },

        setTheme(t) { this.settings.theme = t; this.applyTheme(); this.saveSettings(); },
        toggleTheme() { this.setTheme(this.settings.theme === 'dark' ? 'light' : 'dark'); },
        applyTheme() { document.documentElement.classList.toggle('dark', this.settings.theme === 'dark'); },

        // ── NOTIFICATIONS ─────────────────────────────────────────────────────
        async loadNotif() {
            try {
                const res = await GET('/notifications');
                // FIX: API mengembalikan key 'notifications', bukan 'data'
                // Jika pakai ResourceCollection + paginator → res.notifications.data
                // Jika pakai ResourceCollection biasa     → res.notifications (array)
                const raw = res.notifications;
                this.notifications = Array.isArray(raw)
                    ? raw
                    : (Array.isArray(raw?.data) ? raw.data : []);
                this.unreadNotif = res.unread_count ?? 0;
            } catch (e) { console.warn('loadNotif:', e.message); }
        },

        async markRead(n) {
            if (n.is_read) return;
            try {
                const res = await PATCH(`/notifications/${n.id}/read`);
                n.is_read = true;
                // FIX: pakai unread_count dari response jika ada
                this.unreadNotif = res.unread_count ?? Math.max(0, this.unreadNotif - 1);
            } catch (e) { console.warn('markRead:', e.message); }
        },

        async markAllRead() {
            try {
                const res = await POST('/notifications/mark-all-read');
                this.notifications.forEach(n => n.is_read = true);
                this.unreadNotif = res.unread_count ?? 0;
                this.toast('Semua notifikasi ditandai dibaca', 'bi-bell-slash', '#1e7a6e');
            } catch (e) { console.warn('markAllRead:', e.message); }
        },

        async clearNotif() {
            try {
                await DELETE('/notifications/clear');
                this.notifications = [];
                this.unreadNotif = 0;
                this.showNotifDropdown = false;
                this.toast('Notifikasi dibersihkan', 'bi-trash', '#c8401a');
            } catch (e) { this.toast(e.message, 'bi-exclamation-circle', '#c8401a'); }
        },

        toggleNotif() {
            this.showNotifDropdown = !this.showNotifDropdown;
            this.userMenuOpen = false;
            // FIX: refresh notif setiap buka dropdown agar selalu up-to-date
            if (this.showNotifDropdown) this.loadNotif();
        },
        toggleUserMenu() { this.userMenuOpen = !this.userMenuOpen; this.showNotifDropdown = false; },

        // ── EXPORT ────────────────────────────────────────────────────────────
        exportPDF() {
            const w = window.open('', '_blank');
            if (!w) { this.toast('Popup diblokir, izinkan popup browser', 'bi-exclamation-circle', '#c8401a'); return; }
            let html = `<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Soal Ujian</title>
            <style>body{font-family:Georgia,serif;max-width:700px;margin:40px auto;padding:20px;color:#0d1117;}
            h2{text-align:center;border-bottom:2px solid #000;padding-bottom:8px;}
            .meta{text-align:center;font-size:.85rem;color:#555;margin-bottom:4px;}
            .soal{margin:16px 0;page-break-inside:avoid;}.opts{margin:6px 0 0 20px;}
            .kunci{margin-top:28px;padding-top:12px;border-top:2px dashed #ccc;}
            .kunci span{display:inline-block;margin:3px;padding:2px 9px;background:#f5f0e8;border:1px solid #ccc;border-radius:4px;font-size:.82rem;}
            @media print{body{margin:0;padding:12px;}}</style></head><body>
            <h2>LEMBAR SOAL UJIAN</h2>
            <div class="meta">Mata Pelajaran: ${this.config.mapel || '—'} | Kelas: ${this.config.kelas || '—'}</div>
            <div class="meta">Guru: ${this.user.nama || '—'} | Kurikulum: ${this.config.kurikulum} | Level: ${this.config.level}</div><br>`;
            this.soalList.forEach((s, i) => {
                html += `<div class="soal"><strong>${i + 1}. ${s.pertanyaan}</strong>`;
                if (s.jenis === 'Pilihan Ganda') { html += '<div class="opts">'; (s.opsi || []).forEach((o, oi) => { html += `<div>${['A', 'B', 'C', 'D'][oi]}. ${o}</div>`; }); html += '</div>'; }
                else if (s.jenis === 'Benar/Salah') html += '<div class="opts">(&nbsp;) Benar &nbsp;&nbsp; (&nbsp;) Salah</div>';
                else if (s.jenis === 'Isian Singkat') html += '<div class="opts">Jawab: ___________________________</div>';
                else html += '<div class="opts">Jawab:<br><br><br></div>';
                html += '</div>';
            });
            html += '<div class="kunci"><strong>KUNCI JAWABAN</strong><br>';
            this.soalList.forEach((s, i) => {
                const j = s.jenis === 'Pilihan Ganda'
                    ? (['A', 'B', 'C', 'D'][s.jawabanIdx ?? s.jawaban_idx] || '—')
                    : (s.jawaban || '—');
                html += `<span>${i + 1}. ${j}</span>`;
            });
            html += '</div></body></html>';
            w.document.write(html);
            w.document.close();
            setTimeout(() => w.print(), 600);
        },

        exportWord() {
            let txt = `LEMBAR SOAL UJIAN\nMata Pelajaran: ${this.config.mapel || '—'} | Kelas: ${this.config.kelas || '—'}\nGuru: ${this.user.nama || '—'}\n\n`;
            this.soalList.forEach((s, i) => {
                txt += `${i + 1}. ${s.pertanyaan}\n`;
                if (s.jenis === 'Pilihan Ganda') (s.opsi || []).forEach((o, oi) => { txt += `   ${['A', 'B', 'C', 'D'][oi]}. ${o}\n`; });
                else if (s.jenis === 'Benar/Salah') txt += `   ( ) Benar   ( ) Salah\n`;
                else if (s.jenis === 'Isian Singkat') txt += `   Jawab: ___________________________\n`;
                else txt += `   Jawab:\n\n\n`;
                txt += '\n';
            });
            txt += '\nKUNCI JAWABAN\n';
            this.soalList.forEach((s, i) => {
                const j = s.jenis === 'Pilihan Ganda'
                    ? (['A', 'B', 'C', 'D'][s.jawabanIdx ?? s.jawaban_idx] || '—')
                    : (s.jawaban || '—');
                txt += `${i + 1}. ${j}   `;
            });
            const a = document.createElement('a');
            a.href = URL.createObjectURL(new Blob([txt], { type: 'application/msword' }));
            a.download = `soal_${(this.config.mapel || 'umum').replace(/\s/g, '_')}_${new Date().toISOString().slice(0, 10)}.doc`;
            a.click();
            URL.revokeObjectURL(a.href);
            this.toast('File Word berhasil diunduh', 'bi-file-earmark-word', '#1e7a6e');
        },

        copySoal() {
            const txt = this.soalList.map((s, i) => {
                let line = `${i + 1}. ${s.pertanyaan}`;
                if (s.jenis === 'Pilihan Ganda' && s.opsi) s.opsi.forEach((o, oi) => { line += `\n   ${['A', 'B', 'C', 'D'][oi]}. ${o}`; });
                const j = s.jenis === 'Pilihan Ganda'
                    ? (['A', 'B', 'C', 'D'][s.jawabanIdx ?? s.jawaban_idx] || '—')
                    : (s.jawaban || '—');
                line += `\nJawaban: ${j}`;
                return line;
            }).join('\n\n');
            navigator.clipboard.writeText(txt)
                .then(() => this.toast('Soal disalin ke clipboard', 'bi-clipboard-check', '#1e7a6e'))
                .catch(() => this.toast('Gagal menyalin', 'bi-exclamation-circle', '#c8401a'));
        },

        // ── FILE UPLOAD ───────────────────────────────────────────────────────
        handleFileInput(e) {
            const f = e.target.files[0]; if (!f) return;
            if (f.size > 10 * 1024 * 1024) { this.toast('File terlalu besar (maks 10 MB)', 'bi-exclamation-circle', '#c8401a'); return; }
            this.uploadedFile = f.name;
            this.config.materi = `[File: ${f.name}]`;
        },
        handleFileDrop(e) {
            this.dragOver = false;
            const f = e.dataTransfer.files[0]; if (!f) return;
            if (f.size > 10 * 1024 * 1024) { this.toast('File terlalu besar', 'bi-exclamation-circle', '#c8401a'); return; }
            this.uploadedFile = f.name;
            this.config.materi = `[File: ${f.name}]`;
        },

        // ── HELPERS ───────────────────────────────────────────────────────────
        goPage(p) { this.page = p; this.sidebarOpen = false; window.scrollTo(0, 0); },
        pageTitle() { return { generator: 'Generator Soal', bank: 'Bank Soal', history: 'Riwayat Generate', profile: 'Profil Saya', settings: 'Pengaturan' }[this.page] || 'SoalAI'; },

        getStats() {
            return [
                { icon: '📝', val: this.totalSoalDibuat, label: 'Total Soal Dibuat', bg: 'rgba(200,64,26,.1)' },
                { icon: '📂', val: this.bankSoal.length, label: 'Bank Soal', bg: 'rgba(30,122,110,.1)' },
                { icon: '🕐', val: this.historyList.length, label: 'Sesi Generate', bg: 'rgba(201,162,39,.1)' },
                { icon: '⭐', val: this.soalList.length, label: 'Soal Aktif', bg: 'rgba(90,79,207,.1)' },
            ];
        },

        initials() { const n = this.user?.nama || ''; return n ? n.split(' ').slice(0, 2).map(w => w[0]).join('').toUpperCase() : '?'; },
        formatDate(d) { try { return new Date(d).toLocaleString('id-ID', { day: '2-digit', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' }); } catch { return d; } },

        toast(msg, icon = 'bi-check-circle-fill', color = '#1e7a6e') {
            this.toastMsg = msg;
            this.toastIcon = icon;
            this.toastColor = color;
            clearTimeout(this._toastTimer);
            this._toastTimer = setTimeout(() => { this.toastMsg = ''; }, 3200);
        },

        _delay: ms => new Promise(r => setTimeout(r, ms)),
    };
}