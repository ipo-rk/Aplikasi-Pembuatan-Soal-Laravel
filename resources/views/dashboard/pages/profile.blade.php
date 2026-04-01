{{-- ═══ PAGE: PROFILE ═══ --}}
{{-- API: GET /api/profile, PUT /api/profile, GET /api/profile/stats --}}
<div x-show="page==='profile'" class="page-content fade-in">
    <div class="profile-grid">
        {{-- KARTU PROFIL --}}
        <div>
            <div class="card-main" style="overflow:hidden;">
                <div class="profile-cover">
                    <div class="profile-cover-pattern"></div>
                </div>
                <div style="padding:16px 20px 20px;margin-top:-42px;">
                    <div style="display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:14px;">
                        <div class="avatar-ring"
                            :style="`background:${user.avatar||'var(--accent)'};width:68px;height:68px;font-size:1.7rem;border:3px solid var(--surface);box-shadow:0 4px 16px rgba(0,0,0,.15);`">
                            <span x-text="user.avatarEmoji||initials()"></span>
                            <div class="avatar-edit-overlay" @click="profileEditMode=true"><i class="bi bi-camera-fill"
                                    style="color:#fff;font-size:.9rem;"></i></div>
                        </div>
                        <button class="btn-export" style="font-size:.75rem;padding:6px 13px;"
                            @click="profileEditMode=!profileEditMode;if(profileEditMode)editForm={...user,mapel:[...(user.mapel||[])],kelas:[...(user.kelas||[])]}">
                            <i class="bi" :class="profileEditMode ? 'bi-x-lg' : 'bi-pencil'"></i>
                            <span x-text="profileEditMode?'Batal':'Edit Profil'"></span>
                        </button>
                    </div>
                    <h5 style="font-weight:800;margin:0 0 2px;color:var(--text);" x-text="user.nama||'Guru Bethani'">
                    </h5>
                    <div style="font-size:.78rem;color:var(--text2);margin-bottom:12px;"
                        x-text="(user.jabatan||'Guru Tetap')+' · {{ config('soalai.school.name', 'SMP Bethani Bomou') }}'">
                    </div>
                    <div x-show="user.bio"
                        style="font-size:.81rem;color:var(--text);line-height:1.55;margin-bottom:14px;padding:10px 12px;background:var(--surface2);border-radius:var(--r-md);border:1px solid var(--border-s);"
                        x-text="user.bio"></div>
                    <div style="margin-bottom:16px;">
                        <div
                            style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--text2);margin-bottom:7px;">
                            Mata Pelajaran</div>
                        <div style="display:flex;flex-wrap:wrap;gap:6px;">
                            <template x-for="m in (user.mapel||['Matematika'])" :key="m">
                                <span class="mapel-tag"><i class="bi bi-book" style="font-size:.68rem;"></i><span
                                        x-text="m"></span></span>
                            </template>
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:16px;">
                        <div class="stat-pill"><span style="font-size:1.1rem;">📝</span>
                            <div>
                                <div class="num" x-text="totalSoalDibuat"></div>
                                <div class="lbl">Soal Dibuat</div>
                            </div>
                        </div>
                        <div class="stat-pill"><span style="font-size:1.1rem;">📂</span>
                            <div>
                                <div class="num" x-text="bankSoal.length"></div>
                                <div class="lbl">Bank Soal</div>
                            </div>
                        </div>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:8px;">
                        <button class="btn-export" style="width:100%;justify-content:center;"
                            @click="showChangePw=true">
                            <i class="bi bi-shield-lock"></i> Ubah Password
                        </button>
                        <button class="btn-export"
                            style="width:100%;justify-content:center;color:var(--accent);border-color:rgba(200,64,26,.3);"
                            @click="doLogout()">
                            <i class="bi bi-box-arrow-right"></i> Keluar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- DETAIL & EDIT --}}
        <div style="display:flex;flex-direction:column;gap:16px;">

            {{-- FORM EDIT — PUT /api/profile --}}
            <div class="card-main" style="padding:20px;" x-show="profileEditMode">
                <div class="profile-section-title"><i class="bi bi-pencil-square"
                        style="color:var(--accent);"></i>&nbsp; Edit Informasi Profil</div>
                <div style="margin-bottom:18px;">
                    <div class="form-label-custom">Avatar</div>
                    <div style="display:flex;gap:9px;flex-wrap:wrap;">
                        <template x-for="(av,i) in avatarOptions" :key="i">
                            <div @click="user.avatar=av.bg;user.avatarEmoji=av.emoji"
                                style="width:42px;height:42px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.1rem;cursor:pointer;"
                                :style="`background:${av.bg};border:3px solid ${user.avatar===av.bg?'var(--accent)':'transparent'}`">
                                <span x-text="av.emoji"></span>
                            </div>
                        </template>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div>
                        <div class="form-label-custom">Nama Lengkap</div><input class="form-control-custom"
                            x-model="editForm.nama" placeholder="Nama lengkap" />
                    </div>
                    <div>
                        <div class="form-label-custom">NIP / NUPTK</div><input class="form-control-custom"
                            x-model="editForm.nip" placeholder="NIP (opsional)" />
                    </div>
                    <div>
                        <div class="form-label-custom">Email</div><input class="form-control-custom"
                            x-model="editForm.email" type="email" />
                    </div>
                    <div>
                        <div class="form-label-custom">No. HP / WA</div><input class="form-control-custom"
                            x-model="editForm.hp" placeholder="08xxx" />
                    </div>
                    <div>
                        <div class="form-label-custom">Jabatan</div>
                        <select class="form-select-custom" x-model="editForm.jabatan">
                            <option>Guru Tetap (PNS/PPPK)</option>
                            <option>Guru Honorer</option>
                            <option>Guru GTT</option>
                            <option>Kepala Sekolah</option>
                            <option>Waka Kurikulum</option>
                        </select>
                    </div>
                    <div>
                        <div class="form-label-custom">Pengalaman Mengajar</div>
                        <select class="form-select-custom" x-model="editForm.pengalaman">
                            <option>&lt; 1 tahun</option>
                            <option>1 – 5 tahun</option>
                            <option>6 – 10 tahun</option>
                            <option>11 – 20 tahun</option>
                            <option>&gt; 20 tahun</option>
                        </select>
                    </div>
                    <div style="grid-column:1/-1;">
                        <div class="form-label-custom">Bio Singkat</div>
                        <textarea class="form-control-custom" x-model="editForm.bio" style="min-height:72px;"
                            placeholder="Ceritakan sedikit tentang Anda…"></textarea>
                    </div>
                    <div style="grid-column:1/-1;">
                        <div class="form-label-custom">Mata Pelajaran yang Diajarkan</div>
                        <div style="display:flex;flex-wrap:wrap;gap:7px;">
                            <template x-for="mp in allMapel" :key="mp">
                                <div class="mp-chip" :class="{ active: editForm.mapel && editForm.mapel.includes(mp) }"
                                    @click="toggleEditMapel(mp)" x-text="mp"></div>
                            </template>
                        </div>
                    </div>
                    <div style="grid-column:1/-1;">
                        <div class="form-label-custom">Kelas yang Diajar</div>
                        <div style="display:flex;flex-wrap:wrap;gap:7px;">
                            <template x-for="kls in ['VII A','VII B','VIII A','VIII B','IX A','IX B']"
                                :key="kls">
                                <div class="mp-chip" :class="{ active: editForm.kelas && editForm.kelas.includes(kls) }"
                                    @click="toggleEditKelas(kls)" x-text="kls"></div>
                            </template>
                        </div>
                    </div>
                </div>
                <div style="display:flex;gap:9px;margin-top:18px;">
                    {{-- PUT /api/profile --}}
                    <button class="btn-generate" style="padding:10px 22px;font-size:.875rem;"
                        @click="saveProfile()"><i class="bi bi-check-circle"></i> Simpan Perubahan</button>
                    <button class="btn-export" @click="profileEditMode=false">Batal</button>
                </div>
            </div>

            {{-- INFO AKUN --}}
            <div class="card-main" style="padding:20px;">
                <div class="profile-section-title"><i class="bi bi-person-badge"></i>&nbsp; Informasi Akun</div>
                <div class="info-row">
                    <div class="lbl">Nama Lengkap</div>
                    <div class="val" style="font-weight:600;" x-text="user.nama||'—'"></div>
                </div>
                <div class="info-row">
                    <div class="lbl">Email</div>
                    <div class="val" x-text="user.email||'—'"></div>
                </div>
                <div class="info-row">
                    <div class="lbl">No. HP</div>
                    <div class="val" x-text="user.hp||'—'"></div>
                </div>
                <div class="info-row">
                    <div class="lbl">NIP / NUPTK</div>
                    <div class="val" x-text="user.nip||'—'"></div>
                </div>
                <div class="info-row">
                    <div class="lbl">Jabatan</div>
                    <div class="val"><span class="badge-teal" x-text="user.jabatan||'Guru Tetap'"></span></div>
                </div>
                <div class="info-row">
                    <div class="lbl">Pengalaman</div>
                    <div class="val" x-text="user.pengalaman||'—'"></div>
                </div>
                <div class="info-row">
                    <div class="lbl">Institusi</div>
                    <div class="val">{{ config('soalai.school.name', 'SMP YPPGI Bethani Bomou') }}</div>
                </div>
                <div class="info-row">
                    <div class="lbl">Login Terakhir</div>
                    <div class="val" x-text="formatDate(user.last_login_at||new Date().toISOString())"></div>
                </div>
            </div>

            {{-- PREFERENSI MENGAJAR --}}
            <div class="card-main" style="padding:20px;">
                <div class="profile-section-title"><i class="bi bi-mortarboard"></i>&nbsp; Preferensi Mengajar</div>
                <div class="info-row">
                    <div class="lbl">Kelas Diajar</div>
                    <div class="val" style="display:flex;flex-wrap:wrap;gap:5px;">
                        <template x-for="k in (user.kelas||['VII A'])" :key="k"><span class="mapel-tag"
                                x-text="k"></span></template>
                    </div>
                </div>
                <div class="info-row">
                    <div class="lbl">Kurikulum</div>
                    <div class="val" x-text="user.kurikulum||'Kurikulum Merdeka'"></div>
                </div>
                <div class="info-row">
                    <div class="lbl">Mapel Diajar</div>
                    <div class="val" style="display:flex;flex-wrap:wrap;gap:5px;">
                        <template x-for="m in (user.mapel||['Matematika'])" :key="m"><span
                                class="badge-teal" x-text="m"></span></template>
                    </div>
                </div>
            </div>

            {{-- AKTIVITAS TERBARU --}}
            <div class="card-main" style="padding:20px;">
                <div class="profile-section-title"><i class="bi bi-activity"></i>&nbsp; Aktivitas Terbaru</div>
                <template x-for="h in historyList.slice(0,5)" :key="h.id">
                    <div class="info-row">
                        <div class="activity-dot" style="background:var(--accent);flex-shrink:0;"></div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:.84rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:var(--text);"
                                x-text="h.judul"></div>
                            <div style="font-size:.7rem;color:var(--text2);" x-text="h.meta"></div>
                        </div>
                        <span class="badge-red" x-text="(h.jml||h.jml_soal||0)+' soal'"></span>
                    </div>
                </template>
                <div x-show="historyList.length===0"
                    style="text-align:center;padding:16px 0;color:var(--text2);font-size:.84rem;">Belum ada aktivitas
                </div>
            </div>
        </div>
    </div>
</div>
