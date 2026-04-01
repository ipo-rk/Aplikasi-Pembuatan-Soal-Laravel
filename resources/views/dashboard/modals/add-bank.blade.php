{{-- ═══ MODAL: TAMBAH SOAL MANUAL ═══ --}}
{{-- API: POST /api/bank-soal --}}
<div x-show="showAddBank" x-cloak class="modal-overlay" @click.self="showAddBank=false">
    <div
        style="background:var(--surface);border-radius:var(--r-xl);max-width:560px;width:100%;padding:26px;box-shadow:0 24px 80px rgba(0,0,0,.2);animation:slideUp .25s ease;max-height:90vh;overflow-y:auto;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;">
            <div style="font-weight:800;font-size:.98rem;color:var(--text);">➕ Tambah Soal Manual</div>
            <button @click="showAddBank=false"
                style="background:none;border:none;font-size:1.4rem;cursor:pointer;color:var(--text2);padding:0;line-height:1;">×</button>
        </div>
        <div style="display:flex;flex-direction:column;gap:14px;">
            <div>
                <div class="form-label-custom">Pertanyaan *</div>
                <textarea class="form-control-custom" x-model="bankForm.pertanyaan" style="min-height:90px;"
                    placeholder="Tulis pertanyaan soal…"></textarea>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div>
                    <div class="form-label-custom">Mata Pelajaran</div>
                    <select class="form-select-custom" x-model="bankForm.mapel">
                        <template x-for="mp in allMapel" :key="mp">
                            <option x-text="mp"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <div class="form-label-custom">Kelas</div>
                    <select class="form-select-custom" x-model="bankForm.kelas">
                        <option>VII (Tujuh)</option>
                        <option>VIII (Delapan)</option>
                        <option>IX (Sembilan)</option>
                    </select>
                </div>
                <div>
                    <div class="form-label-custom">Jenis Soal</div>
                    <select class="form-select-custom" x-model="bankForm.jenis">
                        <option>Pilihan Ganda</option>
                        <option>Benar/Salah</option>
                        <option>Isian Singkat</option>
                        <option>Esai Pendek</option>
                    </select>
                </div>
                <div>
                    <div class="form-label-custom">Level</div>
                    <select class="form-select-custom" x-model="bankForm.level">
                        <option>Mudah</option>
                        <option>Sedang</option>
                        <option>Sulit</option>
                    </select>
                </div>
            </div>
            <div>
                <div class="form-label-custom">Jawaban / Kunci Jawaban</div><input class="form-control-custom"
                    x-model="bankForm.jawaban" placeholder="Jawaban benar…" />
            </div>
            <div>
                <div class="form-label-custom">Penjelasan (opsional)</div>
                <textarea class="form-control-custom" x-model="bankForm.penjelasan" style="min-height:60px;"
                    placeholder="Penjelasan jawaban…"></textarea>
            </div>
        </div>
        <div style="display:flex;gap:9px;margin-top:18px;">
            <button class="btn-generate" style="flex:1;padding:11px;font-size:.875rem;justify-content:center;"
                @click="saveBankSoal()">
                <i class="bi bi-plus-circle"></i> Tambah ke Bank
            </button>
            <button class="btn-export" @click="showAddBank=false">Batal</button>
        </div>
    </div>
</div>
