{{-- ═══ PAGE: HISTORY ═══ --}}
{{-- API: GET /api/history, GET /api/history/{id}, DELETE /api/history/{id}, DELETE /api/history/all --}}
<div x-show="page==='history'" class="page-content fade-in">
    <div
        style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
        <div>
            <h5 style="font-weight:800;margin:0 0 2px;color:var(--text);">Riwayat Generate</h5>
            <div style="font-size:.75rem;color:var(--text2);">Semua sesi generate soal Anda · <span
                    x-text="historyList.length"></span> sesi</div>
        </div>
        {{-- DELETE /api/history/all --}}
        <button x-show="historyList.length>0" class="btn-export" @click="clearHistory()"
            style="font-size:.78rem;color:var(--accent);border-color:rgba(200,64,26,.3);">
            <i class="bi bi-trash3"></i> Hapus Semua
        </button>
    </div>
    <div class="card-main" style="overflow:hidden;">
        <template x-for="h in historyList" :key="h.id">
            <div class="hist-row">
                <div style="width:38px;height:38px;border-radius:9px;background:var(--surface2);display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;border:1px solid var(--border-s);"
                    x-text="h.icon"></div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:.87rem;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:var(--text);"
                        x-text="h.judul"></div>
                    <div style="font-size:.7rem;color:var(--text2);" x-text="h.meta"></div>
                </div>
                <div style="display:flex;gap:7px;align-items:center;flex-shrink:0;">
                    <span class="badge-red" x-text="(h.jml||h.jml_soal||0)+' soal'"></span>
                    <span class="badge-teal" x-text="h.level||'Sedang'"></span>
                    {{-- GET /api/history/{id} --}}
                    <button class="btn-export" style="font-size:.72rem;padding:5px 11px;" @click="bukaHistory(h)">
                        <i class="bi bi-folder2-open"></i> Buka
                    </button>
                    {{-- DELETE /api/history/{id} --}}
                    <button class="btn-export" style="font-size:.72rem;padding:5px 9px;color:var(--accent);"
                        @click="hapusHistory(h.id)">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            </div>
        </template>
        <div x-show="historyList.length===0" style="text-align:center;padding:48px 0;color:var(--text2);">
            <div style="font-size:2.5rem;margin-bottom:10px;">🕐</div>
            <div style="font-size:.9rem;">Belum ada riwayat generate</div>
        </div>
    </div>
</div>
