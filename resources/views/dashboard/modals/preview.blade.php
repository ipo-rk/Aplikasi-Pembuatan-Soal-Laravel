{{-- ═══ MODAL: PREVIEW SOAL ═══ --}}
<div x-show="showPreview" x-cloak class="modal-overlay" @click.self="showPreview=false">
    <div class="modal-box">
        <div
            style="padding:18px 22px;border-bottom:1px solid var(--border-s);display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;background:var(--surface);border-radius:var(--r-xl) var(--r-xl) 0 0;z-index:1;">
            <div>
                <div style="font-weight:800;font-size:.98rem;color:var(--text);">👁 Preview Soal</div>
                <div style="font-size:.7rem;color:var(--text2);">Tampilan seperti yang siswa lihat</div>
            </div>
            <button @click="showPreview=false"
                style="background:none;border:none;font-size:1.5rem;cursor:pointer;color:var(--text2);line-height:1;padding:0;">×</button>
        </div>
        <div style="padding:24px;">
            <div style="text-align:center;margin-bottom:22px;padding-bottom:16px;border-bottom:2px solid var(--text);">
                <div style="font-size:1.1rem;font-weight:800;font-family:'Lora',serif;color:var(--text);">LEMBAR SOAL
                    UJIAN</div>
                <div style="font-size:.84rem;margin-top:5px;color:var(--text);"
                    x-text="'Mata Pelajaran: '+(config.mapel||'—')+' | Kelas: '+(config.kelas||'—')"></div>
                <div style="font-size:.78rem;color:var(--text2);margin-top:2px;">
                    {{ config('soalai.school.name', 'SMP YPPGI Bethani Bomou') }} | Waktu: 60 menit</div>
                <div style="font-size:.75rem;color:var(--text2);margin-top:2px;" x-text="'Guru: '+(user.nama||'—')">
                </div>
                <div style="font-size:.75rem;color:var(--text2);margin-top:2px;"
                    x-text="'Kurikulum: '+config.kurikulum+' | Level: '+config.level"></div>
            </div>

            {{--
                FIX: sama seperti generator.blade.php
                Ganti x-show → <template x-if> pada blok Pilihan Ganda
                agar x-for di dalamnya tidak dieksekusi saat s.opsi = null.
                x-show hanya menyembunyikan DOM, Alpine tetap memproses x-for di dalamnya.
                x-if benar-benar tidak merender child saat kondisi false.
            --}}
            <template x-for="(s,idx) in soalList" :key="s.id">
                <div style="margin-bottom:20px;">
                    <div style="font-size:.9rem;font-weight:600;margin-bottom:7px;color:var(--text);"
                        x-text="(idx+1)+'. '+s.pertanyaan"></div>

                    {{-- Pilihan Ganda — x-if mencegah x-for diproses saat opsi null --}}
                    <template x-if="s.jenis==='Pilihan Ganda'">
                        <div style="display:flex;flex-direction:column;gap:3px;padding-left:18px;">
                            <template x-for="(opt,oi) in (s.opsi || [])" :key="oi">
                                <div style="font-size:.84rem;color:var(--text);"
                                    x-text="['a','b','c','d'][oi]+') '+opt"></div>
                            </template>
                        </div>
                    </template>

                    <template x-if="s.jenis==='Benar/Salah'">
                        <div style="font-size:.84rem;padding-left:18px;color:var(--text);">
                            ( &nbsp;) Benar &nbsp;&nbsp;&nbsp; ( &nbsp;) Salah
                        </div>
                    </template>

                    <template x-if="s.jenis==='Isian Singkat'">
                        <div style="font-size:.84rem;padding-left:18px;color:var(--text);">
                            Jawab: ______________________
                        </div>
                    </template>

                    <template x-if="s.jenis==='Esai Pendek'">
                        <div style="font-size:.84rem;padding-left:18px;color:var(--text);">
                            Jawab:<br>
                            <span
                                style="display:block;border-bottom:1px solid var(--border);margin-top:4px;height:20px;"></span>
                            <span
                                style="display:block;border-bottom:1px solid var(--border);margin-top:4px;height:20px;"></span>
                        </div>
                    </template>
                </div>
            </template>

            <div style="margin-top:28px;padding-top:18px;border-top:2px dashed var(--border);">
                <div
                    style="font-size:.85rem;font-weight:800;margin-bottom:10px;font-family:'Lora',serif;color:var(--text);">
                    KUNCI JAWABAN</div>
                <div style="display:flex;flex-wrap:wrap;gap:6px;">
                    <template x-for="(s,idx) in soalList" :key="s.id">
                        <span
                            style="font-size:.78rem;padding:3px 10px;background:var(--surface2);border:1px solid var(--border-s);border-radius:6px;color:var(--text);">
                            <strong x-text="idx+1"></strong>.
                            <span
                                x-text="s.jenis==='Pilihan Ganda' ? (['A','B','C','D'][s.jawabanIdx] || '—') : (s.jawaban || '—')"></span>
                        </span>
                    </template>
                </div>
            </div>

            <div style="margin-top:20px;text-align:center;">
                <button class="btn-generate" style="padding:10px 28px;font-size:.875rem;" @click="exportPDF()">
                    <i class="bi bi-printer"></i> Cetak / PDF
                </button>
            </div>
        </div>
    </div>
</div>
