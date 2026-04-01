{{-- ═══ PAGE: GENERATOR ═══ --}}
{{-- API: POST /api/generator/generate --}}
{{-- API: POST /api/generator/regenerate --}}
{{-- API: POST /api/bank-soal (simpan satu) --}}
{{-- API: POST /api/bank-soal/bulk (simpan semua) --}}
<div x-show="page==='generator'" class="page-content fade-in">
    <div class="stats-grid">
        <template x-for="(s,i) in getStats()" :key="i">
            <div class="card-main" style="padding:14px 16px;display:flex;align-items:center;gap:12px;">
                <div :style="`width:40px;height:40px;border-radius:10px;background:${s.bg};display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0;`"
                    x-text="s.icon"></div>
                <div>
                    <div style="font-size:1.25rem;font-weight:800;color:var(--text);" x-text="s.val"></div>
                    <div style="font-size:.68rem;color:var(--text2);font-weight:500;" x-text="s.label"></div>
                </div>
            </div>
        </template>
    </div>

    <div class="gen-grid">
        {{-- CONFIG PANEL --}}
        <div>
            <div class="card-main" style="overflow:hidden;">
                <div class="card-header-accent">
                    <div class="icon-box"><i class="bi bi-sliders"></i></div>
                    <div>
                        <div style="font-weight:700;font-size:.95rem;color:var(--text);">Konfigurasi Soal</div>
                        <div style="font-size:.7rem;color:var(--text2);">Atur parameter sebelum generate</div>
                    </div>
                </div>
                <div style="padding:20px;display:flex;flex-direction:column;gap:18px;">
                    <div>
                        <div class="form-label-custom">📚 Mata Pelajaran</div>
                        <select class="form-select-custom" x-model="config.mapel" @change="updateTopikContoh()">
                            <option value="">— Pilih Mata Pelajaran —</option>
                            <template x-for="mp in allMapel" :key="mp">
                                <option :value="mp" x-text="mp"></option>
                            </template>
                        </select>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <div>
                            <div class="form-label-custom">🎓 Kelas</div>
                            <select class="form-select-custom" x-model="config.kelas">
                                <option value="">Pilih</option>
                                <option>VII (Tujuh)</option>
                                <option>VIII (Delapan)</option>
                                <option>IX (Sembilan)</option>
                            </select>
                        </div>
                        <div>
                            <div class="form-label-custom">📋 Kurikulum</div>
                            <select class="form-select-custom" x-model="config.kurikulum">
                                <option>Kurikulum Merdeka</option>
                                <option>K13 Revisi</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <div class="form-label-custom">🗂 Jenis Soal</div>
                        <div class="pill-group">
                            <template x-for="j in jenisList" :key="j.val">
                                <div class="pill" :class="{ active: config.jenis.includes(j.val) }"
                                    @click="toggleJenis(j.val)">
                                    <span x-text="j.icon+' '+j.label"></span>
                                </div>
                            </template>
                        </div>
                    </div>
                    <div>
                        <div class="form-label-custom">⚡ Level Kesulitan</div>
                        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;">
                            <template x-for="lv in levelList" :key="lv.val">
                                <div class="level-card" :class="{ active: config.level === lv.val }"
                                    @click="config.level=lv.val">
                                    <div class="dot" :style="`background:${lv.color}`"></div>
                                    <div style="font-size:.77rem;font-weight:700;color:var(--text);" x-text="lv.label">
                                    </div>
                                    <div style="font-size:.62rem;color:var(--text2);" x-text="lv.bloom"></div>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- JUMLAH SOAL — FIX: max=100, gradient divisor 95 --}}
                    <div>
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                            <div class="form-label-custom" style="margin-bottom:0;">🔢 Jumlah Soal</div>
                            <div style="font-size:1.05rem;font-weight:800;color:var(--accent);"
                                x-text="config.jumlah+' soal'"></div>
                        </div>
                        <input type="range" min="5" max="100" step="5"
                            x-model.number="config.jumlah"
                            :style="`
                                                            background: linear-gradient(to right,
                                                                var(--accent) 0%,
                                                                var(--accent) ${((config.jumlah - 5) / 95) * 100}%,
                                                                var(--border, #e2e8f0) ${((config.jumlah - 5) / 95) * 100}%,
                                                                var(--border, #e2e8f0) 100%);
                                                            transition: background 0.2s ease;
                                                            width: 100%; appearance: none;
                                                            height: 6px; border-radius: 99px;
                                                            outline: none; cursor: pointer;
                                                        `" />
                        {{-- FIX: label disesuaikan dengan step=5 max=100 --}}
                        <div
                            style="display:flex;justify-content:space-between;margin-top:4px;font-size:.62rem;color:var(--text2);">
                            <span>5</span>
                            <span>20</span>
                            <span>35</span>
                            <span>50</span>
                            <span>65</span>
                            <span>80</span>
                            <span>100</span>
                        </div>
                    </div>

                    <div
                        style="display:flex;align-items:center;justify-content:space-between;padding:12px 14px;background:var(--surface2);border-radius:var(--r-md);border:1px solid var(--border-s);">
                        <div>
                            <div style="font-size:.82rem;font-weight:600;color:var(--text);">🌐 Bahasa Output</div>
                            <div style="font-size:.68rem;color:var(--text2);"
                                x-text="config.lang==='id'?'Bahasa Indonesia':'English'"></div>
                        </div>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <span style="font-size:.7rem;font-weight:700;"
                                :style="config.lang === 'id' ? 'color:var(--accent)' : 'color:var(--text2)'">ID</span>
                            <div class="toggle-sw" @click="config.lang = config.lang === 'id' ? 'en' : 'id'"
                                :style="config.lang === 'en' ? 'background:var(--teal)' : 'background:var(--border)'">
                                <div class="toggle-knob"
                                    :style="config.lang === 'en' ? 'transform:translateX(20px)' :
                                        'transform:translateX(3px)'">
                                </div>
                            </div>
                            <span style="font-size:.7rem;font-weight:700;"
                                :style="config.lang === 'en' ? 'color:var(--teal)' : 'color:var(--text2)'">EN</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- INPUT + OUTPUT --}}
        <div>
            <div class="card-main" style="overflow:hidden;margin-bottom:16px;">
                <div class="card-header-accent">
                    <div class="icon-box" style="background:var(--teal);"><i class="bi bi-book-half"></i></div>
                    <div>
                        <div style="font-weight:700;font-size:.95rem;color:var(--text);">Input Materi / Topik</div>
                        <div style="font-size:.7rem;color:var(--text2);">Teks, upload file, atau topik singkat</div>
                    </div>
                </div>
                <div style="padding:20px;">
                    <div
                        style="display:flex;gap:2px;padding:4px;background:var(--surface2);border-radius:9px;width:fit-content;margin-bottom:16px;border:1px solid var(--border-s);">
                        <button class="tab-btn" :class="{ active: inputTab === 'topik' }"
                            @click="inputTab='topik'">💡 Topik</button>
                        <button class="tab-btn" :class="{ active: inputTab === 'teks' }"
                            @click="inputTab='teks'">✍️ Teks Materi</button>
                        <button class="tab-btn" :class="{ active: inputTab === 'file' }"
                            @click="inputTab='file'">📎 Upload File</button>
                    </div>

                    <div x-show="inputTab==='topik'">
                        <input type="text" class="form-control-custom" style="margin-bottom:10px;"
                            placeholder="Contoh: Pecahan kelas 7, Sistem tata surya kelas 8…" x-model="config.topik" />
                        <div style="font-size:.72rem;color:var(--text2);margin-bottom:10px;">
                            💡 AI generate soal sesuai topik &amp; kurikulum yang dipilih
                        </div>
                        <div class="pill-group">
                            <template x-for="t in (topikContoh || [])" :key="t">
                                <div class="pill topik-contoh" @click="config.topik=t" x-text="t"></div>
                            </template>
                        </div>
                    </div>

                    <div x-show="inputTab==='teks'">
                        <textarea class="form-control-custom" placeholder="Copy-paste paragraf atau bab dari buku teks…"
                            x-model="config.materi" style="min-height:150px;"></textarea>
                        <div
                            style="display:flex;justify-content:space-between;margin-top:5px;font-size:.68rem;color:var(--text2);">
                            <span>Copy-paste dari buku teks atau modul</span>
                            <span x-text="(config.materi || '').length+' karakter'"></span>
                        </div>
                    </div>

                    <div x-show="inputTab==='file'">
                        <div class="upload-zone" @click="$refs.fileInput.click()" :class="{ drag: dragOver }"
                            @dragover.prevent="dragOver=true" @dragleave.prevent="dragOver=false"
                            @drop.prevent="handleFileDrop($event)">
                            <i class="bi bi-cloud-arrow-up" style="font-size:2.2rem;color:var(--text2);"></i>
                            <div style="font-size:.85rem;font-weight:600;margin-top:8px;color:var(--text);">
                                Drag &amp; drop atau klik untuk upload
                            </div>
                            <div style="font-size:.7rem;color:var(--text2);margin-top:4px;">PDF, TXT, DOC (maks. 10 MB)
                            </div>
                            <input type="file" x-ref="fileInput" style="display:none;"
                                accept=".pdf,.txt,.doc,.docx" @change="handleFileInput($event)" />
                        </div>
                        <div x-show="uploadedFile" class="file-name">
                            <i class="bi bi-file-earmark-check"></i>
                            <span x-text="uploadedFile"></span>
                            <button
                                style="margin-left:auto;background:none;border:none;cursor:pointer;color:var(--accent);font-size:.8rem;"
                                @click="uploadedFile=null">×</button>
                        </div>
                    </div>
                </div>
            </div>

            <div style="display:flex;gap:10px;align-items:center;margin-bottom:14px;flex-wrap:wrap;">
                {{-- POST /api/generator/generate --}}
                <button class="btn-generate" style="flex:1;min-width:200px;" @click="generateSoal()"
                    :disabled="isGenerating">
                    <span x-show="!isGenerating" style="display:flex;align-items:center;gap:8px;">
                        <i class="bi bi-stars"></i> Generate Soal dengan AI
                    </span>
                    <span x-show="isGenerating" style="display:flex;align-items:center;gap:8px;">
                        <div class="spinner-ring"></div> Sedang membuat soal…
                    </span>
                </button>
                <button class="btn-export" x-show="soalList.length > 0" @click="resetSoal()">
                    <i class="bi bi-arrow-clockwise"></i> Reset
                </button>
            </div>

            <div x-show="isGenerating" style="margin-bottom:14px;">
                <div
                    style="display:flex;justify-content:space-between;margin-bottom:5px;font-size:.72rem;color:var(--text2);">
                    <span x-text="loadingMsg"></span>
                    <span x-text="loadingPct+'%'"></span>
                </div>
                <div class="progress-bar-custom">
                    <div class="progress-fill" :style="`width:${loadingPct}%`"></div>
                </div>
            </div>

            <div x-show="soalList.length > 0" class="fade-in">
                <div
                    style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;flex-wrap:wrap;gap:8px;">
                    <div style="font-weight:700;font-size:.92rem;color:var(--text);">
                        📝 Hasil Generate
                        <span class="badge-red" style="margin-left:6px;" x-text="soalList.length+' soal'"></span>
                    </div>
                    <div style="display:flex;gap:7px;flex-wrap:wrap;">
                        <button class="btn-export" @click="showPreview=true"><i class="bi bi-eye"></i>
                            Preview</button>
                        <button class="btn-export" @click="exportPDF()"><i class="bi bi-filetype-pdf"></i>
                            PDF</button>
                        <button class="btn-export" @click="exportWord()"><i class="bi bi-file-earmark-word"></i>
                            Word</button>
                        <button class="btn-export" @click="copySoal()"><i class="bi bi-clipboard"></i> Copy</button>
                    </div>
                </div>

                <div style="display:flex;flex-direction:column;gap:14px;">
                    <template x-for="(s,idx) in soalList" :key="s.id">
                        <div class="soal-card" :style="`border-left-color:${s.color}`">
                            <div style="display:flex;align-items:flex-start;gap:12px;margin-bottom:12px;">
                                <div class="soal-num" :style="`background:${s.color}`" x-text="idx+1"></div>
                                <div style="flex:1;">
                                    <div
                                        style="display:flex;align-items:center;gap:7px;margin-bottom:7px;flex-wrap:wrap;">
                                        <span
                                            style="font-size:.66rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;padding:2px 8px;border-radius:4px;"
                                            :style="`background:${s.color}20;color:${s.color}`"
                                            x-text="s.jenis"></span>
                                        <span class="badge-gold" x-text="s.level"></span>
                                    </div>
                                    <div x-show="!s.editing"
                                        style="font-size:.88rem;font-weight:500;line-height:1.55;color:var(--text);cursor:text;"
                                        x-text="s.pertanyaan" @dblclick="s.editing=true"
                                        title="Klik dua kali untuk mengedit"></div>
                                    <textarea x-show="s.editing" class="form-control-custom" x-model="s.pertanyaan"
                                        style="min-height:64px;margin-top:4px;" @keydown.escape="s.editing=false" @blur="s.editing=false"></textarea>
                                </div>
                                <div style="display:flex;gap:5px;flex-shrink:0;">
                                    <button class="btn-export" style="padding:5px 9px;font-size:.72rem;"
                                        @click="s.editing=!s.editing" :title="s.editing ? 'Selesai' : 'Edit soal'">
                                        <i class="bi" :class="s.editing ? 'bi-check-lg' : 'bi-pencil'"></i>
                                    </button>
                                    {{-- POST /api/generator/regenerate --}}
                                    <button class="btn-export" style="padding:5px 9px;font-size:.72rem;"
                                        @click="regenerateSoal(s,idx)" title="Regenerate soal ini">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>
                                    <button class="btn-export"
                                        style="padding:5px 9px;font-size:.72rem;color:var(--accent);"
                                        @click="hapusSoal(s.id)" title="Hapus soal">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Pilihan Ganda --}}
                            <template x-if="s.jenis === 'Pilihan Ganda'">
                                <div style="display:flex;flex-direction:column;gap:5px;margin-left:42px;">
                                    <template x-for="(opt,oi) in (s.opsi || [])" :key="oi">
                                        <div class="option-row" :class="{ correct: oi === s.jawabanIdx }">
                                            <div class="opt-label"
                                                :style="`background:${oi===s.jawabanIdx ? 'var(--teal)' : 'var(--border)'};color:${oi===s.jawabanIdx ? '#fff' : 'var(--text2)'}`"
                                                x-text="['A','B','C','D'][oi]"></div>
                                            <span style="font-size:.84rem;color:var(--text);" x-text="opt"></span>
                                            <i x-show="oi === s.jawabanIdx" class="bi bi-check-circle-fill"
                                                style="color:var(--teal);margin-left:auto;"></i>
                                        </div>
                                    </template>
                                </div>
                            </template>

                            {{-- Benar/Salah --}}
                            <template x-if="s.jenis === 'Benar/Salah'">
                                <div style="margin-left:42px;display:flex;gap:8px;">
                                    <div class="option-row" :class="{ correct: s.jawaban === 'Benar' }"
                                        style="flex:1;">
                                        <div class="opt-label"
                                            :style="`background:${s.jawaban==='Benar' ? 'var(--teal)' : 'var(--border)'};color:${s.jawaban==='Benar' ? '#fff' : 'var(--text2)'}`">
                                            ✓
                                        </div>
                                        <span style="font-size:.84rem;">Benar</span>
                                        <i x-show="s.jawaban === 'Benar'" class="bi bi-check-circle-fill"
                                            style="color:var(--teal);margin-left:auto;"></i>
                                    </div>
                                    <div class="option-row" :class="{ correct: s.jawaban === 'Salah' }"
                                        style="flex:1;">
                                        <div class="opt-label"
                                            :style="`background:${s.jawaban==='Salah' ? 'var(--accent)' : 'var(--border)'};color:${s.jawaban==='Salah' ? '#fff' : 'var(--text2)'}`">
                                            ✗
                                        </div>
                                        <span style="font-size:.84rem;">Salah</span>
                                        <i x-show="s.jawaban === 'Salah'" class="bi bi-check-circle-fill"
                                            style="color:var(--accent);margin-left:auto;"></i>
                                    </div>
                                </div>
                            </template>

                            {{-- Isian Singkat --}}
                            <template x-if="s.jenis === 'Isian Singkat'">
                                <div style="margin-left:42px;">
                                    <div style="font-size:.72rem;color:var(--text2);margin-bottom:4px;">Kunci Jawaban:
                                    </div>
                                    <div style="border:1.5px solid var(--teal);border-radius:var(--r-sm);padding:8px 14px;font-size:.84rem;font-weight:600;color:var(--teal);"
                                        x-text="s.jawaban"></div>
                                </div>
                            </template>

                            {{-- Esai Pendek --}}
                            <template x-if="s.jenis === 'Esai Pendek'">
                                <div style="margin-left:42px;">
                                    <div style="font-size:.72rem;color:var(--text2);margin-bottom:4px;">Panduan
                                        Jawaban:</div>
                                    <div style="border:1.5px solid var(--gold);border-radius:var(--r-sm);padding:8px 14px;font-size:.83rem;line-height:1.5;color:var(--gold-dark);"
                                        x-text="s.jawaban"></div>
                                </div>
                            </template>

                            {{-- Penjelasan --}}
                            <div x-show="s.showPenjelasan === true" class="penjelasan-box">
                                <div
                                    style="font-size:.68rem;font-weight:800;text-transform:uppercase;color:var(--gold-dark);margin-bottom:5px;">
                                    💡 Penjelasan
                                </div>
                                <div style="font-size:.82rem;line-height:1.55;color:var(--text);"
                                    x-text="s.penjelasan"></div>
                            </div>

                            <div
                                style="display:flex;justify-content:space-between;align-items:center;margin-top:12px;margin-left:42px;flex-wrap:wrap;gap:6px;">
                                <button
                                    style="font-size:.72rem;color:var(--text2);background:none;border:none;cursor:pointer;display:flex;align-items:center;gap:4px;"
                                    @click="s.showPenjelasan = !s.showPenjelasan">
                                    <i class="bi"
                                        :class="s.showPenjelasan ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
                                    <span
                                        x-text="s.showPenjelasan ? 'Sembunyikan penjelasan' : 'Lihat penjelasan'"></span>
                                </button>
                                {{-- POST /api/bank-soal --}}
                                <button
                                    style="font-size:.72rem;color:var(--text2);background:none;border:none;cursor:pointer;display:flex;align-items:center;gap:4px;"
                                    @click="simpanKeBankSoal(s)">
                                    <i class="bi bi-bookmark-plus"></i> Simpan ke Bank
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                <div style="display:flex;gap:8px;margin-top:18px;justify-content:center;flex-wrap:wrap;">
                    <button class="btn-export" @click="acakSoal()">
                        <i class="bi bi-shuffle"></i> Acak Urutan
                    </button>
                    {{-- POST /api/bank-soal/bulk --}}
                    <button class="btn-export" @click="simpanSemuaKeBankSoal()">
                        <i class="bi bi-bookmark-star"></i> Simpan Semua ke Bank
                    </button>
                    <button class="btn-export" @click="generateSoal()">
                        <i class="bi bi-arrow-repeat"></i> Regenerate Semua
                    </button>
                    <button class="btn-generate" style="padding:10px 22px;font-size:.875rem;" @click="exportPDF()">
                        <i class="bi bi-download"></i> Export PDF
                    </button>
                </div>
            </div>

            <div x-show="soalList.length === 0 && !isGenerating"
                style="text-align:center;padding:48px 0;color:var(--text2);">
                <div style="font-size:3.2rem;margin-bottom:12px;">🎯</div>
                <div style="font-size:.95rem;font-weight:700;margin-bottom:6px;color:var(--text);">Siap Generate Soal!
                </div>
                <div style="font-size:.81rem;line-height:1.6;">
                    Isi konfigurasi di kiri, masukkan topik,<br>
                    lalu tekan <strong>Generate Soal dengan AI</strong>
                </div>
            </div>
        </div>
    </div>
</div>
