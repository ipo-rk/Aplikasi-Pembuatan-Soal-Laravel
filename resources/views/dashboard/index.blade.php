@extends('layouts.app')

@section('content')
    {{-- ═══ SIDEBAR ═══ --}}
    <aside class="sidebar" :class="{ open: sidebarOpen }">
        <div class="sidebar-logo">
            <div style="display:flex;align-items:center;gap:9px;margin-bottom:3px;">
                <div
                    style="width:30px;height:30px;background:var(--accent);border-radius:7px;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(200,64,26,.4);">
                    <i class="bi bi-mortarboard-fill" style="color:#fff;font-size:.9rem;"></i>
                </div>
                <span class="brand">SoalAI</span>
            </div>
            <div class="sidebar-sub">{{ config('soalai.school.name', 'SMP YPPGI Bethani Bomou') }}</div>
        </div>
        <nav style="flex:1;overflow-y:auto;padding:8px 0;">
            <div class="nav-section-title">Menu Utama</div>
            <div class="nav-item-sb" :class="{ active: page === 'generator' }" @click="goPage('generator')">
                <i class="bi bi-stars"></i> Generator Soal
            </div>
            <div class="nav-item-sb" :class="{ active: page === 'bank' }" @click="goPage('bank')">
                <i class="bi bi-collection"></i> Bank Soal
                <span x-show="bankSoal.length>0"
                    style="margin-left:auto;background:var(--accent);color:#fff;font-size:.6rem;font-weight:800;padding:1px 7px;border-radius:999px;"
                    x-text="bankSoal.length"></span>
            </div>
            <div class="nav-item-sb" :class="{ active: page === 'history' }" @click="goPage('history')">
                <i class="bi bi-clock-history"></i> Riwayat Generate
                <span x-show="historyList.length>0"
                    style="margin-left:auto;background:rgba(255,255,255,.15);color:rgba(255,255,255,.7);font-size:.6rem;font-weight:800;padding:1px 7px;border-radius:999px;"
                    x-text="historyList.length"></span>
            </div>
            <div class="nav-section-title">Akun</div>
            <div class="nav-item-sb" :class="{ active: page === 'profile' }" @click="goPage('profile')">
                <i class="bi bi-person-circle"></i> Profil Saya
            </div>
            <div class="nav-item-sb" :class="{ active: page === 'settings' }" @click="goPage('settings')">
                <i class="bi bi-gear"></i> Pengaturan
            </div>
            <div class="nav-section-title">Dukungan</div>
            <div class="nav-item-sb" style="opacity:.4;cursor:default;">
                <i class="bi bi-question-circle"></i> Bantuan
                <span style="margin-left:auto;font-size:.6rem;color:rgba(255,255,255,.3);font-weight:700;">Segera</span>
            </div>
        </nav>
        <div class="sidebar-user">
            <div class="sidebar-user-inner" @click="goPage('profile');sidebarOpen=false">
                <div class="avatar-ring"
                    :style="`background:${user.avatar||'var(--accent)'};width:34px;height:34px;font-size:.85rem;`">
                    <span x-text="user.avatarEmoji||initials()"></span>
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:.8rem;font-weight:700;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"
                        x-text="user.nama||'Guru Bethani'"></div>
                    <div style="font-size:.63rem;color:rgba(255,255,255,.35);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"
                        x-text="user.email||'guru@bethani.sch.id'"></div>
                </div>
                <i class="bi bi-chevron-right" style="color:rgba(255,255,255,.25);font-size:.7rem;flex-shrink:0;"></i>
            </div>
        </div>
    </aside>

    {{-- Sidebar overlay (mobile) --}}
    <div x-show="sidebarOpen" @click="sidebarOpen=false"
        style="position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:199;backdrop-filter:blur(2px);" x-cloak></div>

    {{-- ═══ MAIN WRAP ═══ --}}
    <div class="main-wrap">

        {{-- TOPBAR --}}
        <div class="topbar">
            <div style="display:flex;align-items:center;gap:14px;">
                <button
                    style="background:none;border:none;font-size:1.35rem;cursor:pointer;color:var(--text2);display:none;padding:4px;"
                    id="sidebar-toggle" @click="sidebarOpen=!sidebarOpen">
                    <i class="bi bi-list"></i>
                </button>
                <div>
                    <div class="topbar-title" x-text="pageTitle()"></div>
                    <div class="topbar-sub">{{ config('soalai.school.name', 'SMP YPPGI Bethani Bomou') }} · T.A.
                        {{ config('soalai.school.year', '2024/2025') }}</div>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:8px;">

                {{-- Dark mode toggle --}}
                <button @click="toggleTheme()"
                    style="background:none;border:1.5px solid var(--border);border-radius:999px;padding:5px 12px;cursor:pointer;font-size:.74rem;font-weight:700;display:flex;align-items:center;gap:6px;color:var(--text2);">
                    <i class="bi" :class="settings.theme === 'dark' ? 'bi-sun-fill' : 'bi-moon-fill'"></i>
                    <span x-text="settings.theme==='dark'?'Terang':'Gelap'"></span>
                </button>

                {{-- Notifikasi --}}
                <div style="position:relative;">

                    {{-- Bell button --}}
                    <button
                        style="background:none;border:none;cursor:pointer;position:relative;padding:6px;border-radius:8px;color:var(--text2);font-size:1.1rem;"
                        @click.stop="toggleNotif()">
                        <i class="bi bi-bell"></i>
                        {{-- Badge unread — hanya muncul jika ada notif belum dibaca --}}
                        <span x-show="unreadNotif > 0"
                            style="width:8px;height:8px;background:var(--accent);border-radius:50%;position:absolute;top:3px;right:3px;border:2px solid var(--topbar-bg);"></span>
                    </button>

                    {{-- Dropdown --}}
                    <div x-show="showNotifDropdown" x-cloak @click.outside="showNotifDropdown=false" class="notif-dropdown"
                        style="position:absolute;top:calc(100% + 8px);right:0;min-width:300px;max-height:400px;display:flex;flex-direction:column;">

                        {{-- Header --}}
                        <div
                            style="padding:12px 16px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-shrink:0;">
                            <div style="font-weight:800;font-size:.88rem;color:var(--text);">
                                Notifikasi
                                <span x-show="unreadNotif > 0"
                                    style="margin-left:6px;background:var(--accent);color:#fff;font-size:.6rem;font-weight:800;padding:1px 7px;border-radius:999px;"
                                    x-text="unreadNotif"></span>
                            </div>
                            <div style="display:flex;gap:8px;align-items:center;">
                                <button x-show="unreadNotif > 0"
                                    style="background:none;border:none;font-size:.7rem;font-weight:700;color:var(--accent);cursor:pointer;font-family:inherit;"
                                    @click="markAllRead()">
                                    Tandai semua dibaca
                                </button>
                                <button x-show="notifications.length > 0"
                                    style="background:none;border:none;font-size:.7rem;font-weight:700;color:var(--text2);cursor:pointer;font-family:inherit;"
                                    @click="clearNotif()">
                                    Hapus semua
                                </button>
                            </div>
                        </div>

                        {{-- List notifikasi --}}
                        <div style="overflow-y:auto;flex:1;">

                            {{-- Empty state --}}
                            <div x-show="notifications.length === 0"
                                style="padding:32px 16px;text-align:center;color:var(--text2);">
                                <i class="bi bi-bell-slash"
                                    style="font-size:1.8rem;display:block;margin-bottom:8px;opacity:.4;"></i>
                                <div style="font-size:.84rem;">Tidak ada notifikasi</div>
                            </div>

                            {{-- Item notifikasi --}}
                            <template x-for="n in notifications" :key="n.id">
                                <div class="notif-item" :class="{ unread: !n.is_read }" @click="markRead(n)"
                                    style="display:flex;gap:10px;padding:12px 16px;border-bottom:1px solid var(--border-s);cursor:pointer;transition:background .15s;"
                                    :style="!n.is_read ? 'background:var(--surface2);' : ''">
                                    {{-- Unread dot --}}
                                    <div style="flex-shrink:0;padding-top:5px;">
                                        <div x-show="!n.is_read"
                                            style="width:7px;height:7px;background:var(--accent);border-radius:50%;"></div>
                                        <div x-show="n.is_read" style="width:7px;height:7px;"></div>
                                    </div>

                                    {{-- Konten --}}
                                    <div style="flex:1;min-width:0;">
                                        <div style="font-size:.82rem;font-weight:600;color:var(--text);margin-bottom:2px;"
                                            x-text="n.title || n.judul || '—'"></div>
                                        <div style="font-size:.72rem;color:var(--text2);line-height:1.4;white-space:normal;"
                                            x-text="n.body || n.pesan || n.message || ''"></div>
                                        <div x-show="n.created_at"
                                            style="font-size:.65rem;color:var(--text2);margin-top:4px;opacity:.6;"
                                            x-text="formatDate(n.created_at)"></div>
                                    </div>
                                </div>
                            </template>

                        </div>{{-- /overflow --}}

                    </div>{{-- /dropdown --}}

                </div>{{-- /relative --}}

                {{-- User menu --}}
                <div style="position:relative;">
                    <div class="user-trigger" :class="{ open: userMenuOpen }" @click.stop="toggleUserMenu()">
                        <div class="avatar-ring"
                            :style="`background:${user.avatar||'var(--accent)'};width:32px;height:32px;font-size:.82rem;border-width:2px;`">
                            <span x-text="user.avatarEmoji||initials()"></span>
                        </div>
                        <i class="bi bi-chevron-down"
                            style="font-size:.65rem;color:var(--text2);transition:transform .2s;"
                            :style="userMenuOpen ? 'transform:rotate(180deg)' : ''"></i>
                    </div>
                    <div x-show="userMenuOpen" x-cloak @click.outside="userMenuOpen=false" class="user-dropdown"
                        style="position:absolute;top:calc(100% + 8px);right:0;">
                        <div class="user-dropdown-header">
                            <div class="avatar-ring"
                                :style="`background:${user.avatar||'var(--accent)'};width:40px;height:40px;font-size:1rem;border-width:2px;`">
                                <span x-text="user.avatarEmoji||initials()"></span>
                            </div>
                            <div style="min-width:0;flex:1;">
                                <div class="name" x-text="user.nama||'Guru Bethani'"></div>
                                <div class="email" x-text="user.email||'guru@bethani.sch.id'"></div>
                                <div style="margin-top:6px;"><span
                                        style="background:rgba(200,64,26,.2);color:var(--accent);font-size:.62rem;font-weight:700;padding:2px 8px;border-radius:999px;"
                                        x-text="user.jabatan||'Guru Tetap'"></span></div>
                            </div>
                        </div>
                        <div style="padding:4px 0;">
                            <div class="dropdown-section-label">Akun</div>
                            <div class="dropdown-item-u" @click="goPage('profile');userMenuOpen=false"><i
                                    class="bi bi-person-circle"></i><span>Profil Saya</span></div>
                            <div class="dropdown-item-u" @click="goPage('settings');userMenuOpen=false"><i
                                    class="bi bi-gear"></i><span>Pengaturan</span></div>
                            <div class="dropdown-item-u" @click="toggleTheme();userMenuOpen=false"><i class="bi"
                                    :class="settings.theme === 'dark' ? 'bi-sun' : 'bi-moon'"></i><span
                                    x-text="settings.theme==='dark'?'Mode Terang':'Mode Gelap'"></span></div>
                            <div class="dropdown-divider"></div>
                            <div class="dropdown-item-u danger-item" @click="doLogout()"><i
                                    class="bi bi-box-arrow-right"></i><span>Keluar dari Akun</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══ PAGES ═══ --}}
        @include('dashboard.pages.generator')
        @include('dashboard.pages.bank')
        @include('dashboard.pages.history')
        @include('dashboard.pages.profile')
        @include('dashboard.pages.settings')

        {{-- ═══ MODALS ═══ --}}
        @include('dashboard.modals.preview')
        @include('dashboard.modals.change-password')
        @include('dashboard.modals.edit-bank')
        @include('dashboard.modals.add-bank')
        @include('dashboard.modals.history-detail')
        @include('dashboard.modals.logout-confirm')

        {{-- ═══ TOAST ═══ --}}
        <div x-show="toastMsg" x-cloak class="toast-wrap">
            <div class="toast-box">
                <i class="bi" :class="toastIcon" :style="`color:${toastColor}`"></i>
                <span x-text="toastMsg"></span>
            </div>
        </div>

    </div>{{-- /main-wrap --}}
@endsection
