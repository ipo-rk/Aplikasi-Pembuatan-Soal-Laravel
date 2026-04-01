{{-- ═══ PAGE: BANK SOAL ═══ --}}
{{-- API: GET /api/bank-soal, DELETE /api/bank-soal/{id}, DELETE /api/bank-soal/all, GET /api/bank-soal/export --}}
<div x-show="page==='bank'" class="page-content fade-in">
    <div
        style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
        <div>
            <h5 style="font-weight:800;margin:0 0 2px;color:var(--text);">Bank Soal</h5>
            <div style="font-size:.75rem;color:var(--text2);">Koleksi soal tersimpan · <span
                    x-text="filteredBank.length"></span> soal</div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
            <div style="position:relative;">
                <i class="bi bi-search"
                    style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text2);font-size:.8rem;pointer-events:none;"></i>
                <input type="text" class="form-control-custom" placeholder="Cari soal…"
                    style="width:200px;padding-left:32px;" x-model="bankSearch" @input="searchBank()" />
            </div>
            <select class="form-select-custom" style="width:150px;" x-model="bankFilterMapel" @change="searchBank()">
                <option value="">Semua Mapel</option>
                <template x-for="mp in allMapel" :key="mp">
                    <option x-text="mp"></option>
                </template>
            </select>
            <select class="form-select-custom" style="width:140px;" x-model="bankFilterJenis" @change="searchBank()">
                <option value="">Semua Jenis</option>
                <option>Pilihan Ganda</option>
                <option>Benar/Salah</option>
                <option>Isian Singkat</option>
                <option>Esai Pendek</option>
            </select>
            {{-- GET /api/bank-soal/export --}}
            <button class="btn-export" style="color:var(--teal);border-color:rgba(30,122,110,.3);"
                @click="exportBank()"><i class="bi bi-download"></i> Export</button>
            {{-- POST /api/bank-soal (manual) --}}
            <button class="btn-export" style="color:var(--teal);border-color:rgba(30,122,110,.3);"
                @click="showAddBank=true"><i class="bi bi-plus-lg"></i> Tambah Manual</button>
            {{-- DELETE /api/bank-soal/all --}}
            <button x-show="bankSoal.length>0" class="btn-export"
                style="color:var(--accent);border-color:rgba(200,64,26,.3);" @click="clearBankSoal()"><i
                    class="bi bi-trash"></i> Hapus Semua</button>
        </div>
    </div>
    <div class="bank-grid">
        <template x-for="b in filteredBank" :key="b.id">
            <div class="soal-card" :style="`border-left-color:${b.color}`">
                <div style="display:flex;align-items:center;gap:6px;margin-bottom:9px;flex-wrap:wrap;">
                    <span class="badge-teal" x-text="b.mapel"></span>
                    <span class="badge-red" x-text="'Kelas '+(b.kelas||'VII')"></span>
                    <span class="badge-gold" x-text="b.jenis"></span>
                </div>
                <div style="font-size:.87rem;font-weight:500;line-height:1.5;margin-bottom:12px;color:var(--text);"
                    x-text="b.pertanyaan"></div>
                <div x-show="b.jawaban"
                    style="font-size:.75rem;color:var(--teal);margin-bottom:10px;padding:5px 9px;background:rgba(30,122,110,.06);border-radius:var(--r-sm);border:1px solid rgba(30,122,110,.15);">
                    <strong>Jawaban:</strong> <span x-text="b.jawaban||'—'"></span>
                </div>
                <div style="display:flex;gap:7px;flex-wrap:wrap;">
                    {{-- PUT /api/bank-soal/{id} --}}
                    <button class="btn-export" style="font-size:.72rem;padding:5px 11px;" @click="editBankSoal(b)"><i
                            class="bi bi-pencil"></i> Edit</button>
                    {{-- DELETE /api/bank-soal/{id} --}}
                    <button class="btn-export" style="font-size:.72rem;padding:5px 11px;"
                        @click="hapusBankSoal(b.id)"><i class="bi bi-trash"></i> Hapus</button>
                    <button class="btn-export" style="font-size:.72rem;padding:5px 11px;" @click="gunakanSoal(b)"><i
                            class="bi bi-clipboard-plus"></i> Gunakan</button>
                </div>
            </div>
        </template>
        <div x-show="filteredBank.length===0"
            style="grid-column:1/-1;text-align:center;padding:48px 0;color:var(--text2);">
            <div style="font-size:2.5rem;margin-bottom:10px;">📂</div>
            <div style="font-size:.9rem;"
                x-text="bankSearch||bankFilterMapel||bankFilterJenis?'Tidak ada soal yang cocok':'Bank soal masih kosong — generate dan simpan soal dari Generator'">
            </div>
        </div>
    </div>
</div>
