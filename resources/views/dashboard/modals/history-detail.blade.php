{{-- ═══ MODAL: DETAIL RIWAYAT ═══ --}}
{{-- API: GET /api/history/{id} --}}
<div x-show="showHistoryDetail" x-cloak class="modal-overlay" @click.self="showHistoryDetail=false">
    <div
        style="background:var(--surface);border-radius:var(--r-xl);max-width:600px;width:100%;padding:26px;box-shadow:0 24px 80px rgba(0,0,0,.2);animation:slideUp .25s ease;max-height:90vh;overflow-y:auto;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px;">
            <div>
                <div style="font-weight:800;font-size:.98rem;color:var(--text);"
                    x-text="historyDetail?.judul||'Detail Riwayat'"></div>
                <div style="font-size:.72rem;color:var(--text2);margin-top:2px;" x-text="historyDetail?.meta||''"></div>
            </div>
            <button @click="showHistoryDetail=false"
                style="background:none;border:none;font-size:1.4rem;cursor:pointer;color:var(--text2);padding:0;line-height:1;">×</button>
        </div>
        <div
            style="padding:14px;background:var(--surface2);border-radius:var(--r-md);border:1px solid var(--border-s);margin-bottom:16px;">
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <span class="badge-teal" x-text="historyDetail?.mapel||'—'"></span>
                <span class="badge-red" x-text="(historyDetail?.jml_soal||historyDetail?.jml||0)+' soal'"></span>
                <span class="badge-gold" x-text="historyDetail?.level||'Sedang'"></span>
                <span style="font-size:.7rem;color:var(--text2);" x-text="historyDetail?.kurikulum||''"></span>
            </div>
        </div>

        {{-- Tampilkan soal dari history jika ada --}}
        <template x-if="historyDetail?.soalData?.length">
            <div
                style="display:flex;flex-direction:column;gap:10px;max-height:380px;overflow-y:auto;padding-right:4px;">
                <template x-for="(s,idx) in (historyDetail.soalData||[])" :key="idx">
                    <div
                        style="padding:12px 14px;background:var(--surface2);border-radius:var(--r-md);border:1px solid var(--border-s);">
                        <div style="display:flex;gap:8px;margin-bottom:6px;">
                            <span
                                style="font-size:.7rem;font-weight:700;padding:1px 8px;border-radius:4px;background:rgba(200,64,26,.1);color:var(--accent);"
                                x-text="idx+1"></span>
                            <span class="badge-gold" x-text="s.jenis"></span>
                        </div>
                        <div style="font-size:.85rem;color:var(--text);line-height:1.5;" x-text="s.pertanyaan"></div>
                        <div x-show="s.jawaban"
                            style="font-size:.73rem;color:var(--teal);margin-top:6px;font-weight:600;"
                            x-text="'Jawaban: '+s.jawaban"></div>
                    </div>
                </template>
            </div>
        </template>
        <template x-if="!historyDetail?.soalData?.length">
            <div style="font-size:.84rem;color:var(--text2);text-align:center;padding:20px 0;">
                <div style="font-size:2rem;margin-bottom:8px;">📋</div>
                Detail soal tersimpan di Bank Soal Anda.
            </div>
        </template>

        <div style="display:flex;gap:9px;margin-top:16px;">
            <button class="btn-generate" style="flex:1;padding:10px;font-size:.875rem;justify-content:center;"
                @click="loadHistoryToGenerator(historyDetail)">
                <i class="bi bi-arrow-left-right"></i> Muat ke Generator
            </button>
            <button class="btn-export" @click="goPage('bank');showHistoryDetail=false"><i class="bi bi-collection"></i>
                Lihat Bank</button>
            <button class="btn-export" @click="showHistoryDetail=false">Tutup</button>
        </div>
    </div>
</div>
