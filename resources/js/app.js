const onReady = (callback) => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback);
        return;
    }

    callback();
};

onReady(() => {
    const themeMediaQuery = window.matchMedia('(prefers-color-scheme: dark)');

    const syncThemeButtons = (theme) => {
        const isDark = theme === 'dark';

        document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
            const sunIcon = button.querySelector('[data-theme-icon="sun"]');
            const moonIcon = button.querySelector('[data-theme-icon="moon"]');

            button.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            button.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
            button.setAttribute('title', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');

            sunIcon?.classList.toggle('hidden', ! isDark);
            moonIcon?.classList.toggle('hidden', isDark);
        });
    };

    const applyTheme = (theme, persist = false) => {
        const normalized = theme === 'dark' ? 'dark' : 'light';

        document.documentElement.dataset.theme = normalized;
        syncThemeButtons(normalized);

        if (persist) {
            try {
                localStorage.setItem('sap_theme', normalized);
            } catch (e) {
                // Abaikan bila penyimpanan lokal tidak tersedia.
            }
        }
    };

    syncThemeButtons(document.documentElement.dataset.theme === 'dark' ? 'dark' : 'light');

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const current = document.documentElement.dataset.theme === 'dark' ? 'dark' : 'light';
            applyTheme(current === 'dark' ? 'light' : 'dark', true);
        });
    });

    themeMediaQuery.addEventListener?.('change', (event) => {
        try {
            const saved = localStorage.getItem('sap_theme');
            if (saved === 'light' || saved === 'dark') {
                return;
            }
        } catch (e) {
            return;
        }

        applyTheme(event.matches ? 'dark' : 'light', false);
    });

    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        const input = document.getElementById(button.dataset.passwordToggle);

        if (! input) {
            return;
        }

        const eyeIcon = button.querySelector('[data-eye-icon]');
        const eyeOffIcon = button.querySelector('[data-eye-off-icon]');

        button.addEventListener('click', () => {
            const isPassword = input.type === 'password';

            input.type = isPassword ? 'text' : 'password';
            button.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
            button.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');

            eyeIcon?.classList.toggle('hidden', isPassword);
            eyeOffIcon?.classList.toggle('hidden', ! isPassword);
        });
    });

    document.querySelectorAll('form[data-auth-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (event.defaultPrevented) {
                return;
            }

            const button = form.querySelector('[data-submit-button]');
            const label = form.querySelector('[data-submit-label]');
            const spinner = form.querySelector('[data-submit-spinner]');
            const arrow = form.querySelector('[data-submit-arrow]');

            if (! button) {
                return;
            }

            button.disabled = true;
            button.setAttribute('aria-busy', 'true');

            if (label) {
                label.textContent = 'Memproses...';
            }

            spinner?.classList.remove('hidden');
            arrow?.classList.add('hidden');
        });
    });

    const roleSelect = document.querySelector('[data-role-select]');

    const updateRoleFields = () => {
        if (! roleSelect) {
            return;
        }

        document.querySelectorAll('[data-role-field]').forEach((field) => {
            field.classList.toggle('hidden', field.dataset.roleField !== roleSelect.value);
        });
    };

    roleSelect?.addEventListener('change', updateRoleFields);
    updateRoleFields();

    const userConfirmDialog = document.getElementById('dialog-konfirmasi-pengguna');
    const userConfirmForm = document.getElementById('form-konfirmasi-pengguna');
    const userConfirmFields = {
        judul: userConfirmDialog?.querySelector('[data-user-dialog-judul]'),
        pesan: userConfirmDialog?.querySelector('[data-user-dialog-pesan]'),
        label: userConfirmDialog?.querySelector('[data-user-dialog-label]'),
        submit: userConfirmDialog?.querySelector('[data-user-dialog-submit]'),
        status: userConfirmForm?.querySelector('[data-user-status-input]'),
    };

    const closeUserConfirmDialog = () => {
        if (typeof userConfirmDialog?.close === 'function') {
            userConfirmDialog.close();
        } else {
            userConfirmDialog?.removeAttribute('open');
        }
    };

    document.querySelectorAll('[data-user-konfirmasi]').forEach((button) => {
        button.addEventListener('click', () => {
            if (! userConfirmDialog || ! userConfirmForm) {
                return;
            }

            userConfirmForm.action = button.dataset.userAction || '';
            if (userConfirmFields.status) {
                userConfirmFields.status.value = button.dataset.userStatus || '1';
            }
            if (userConfirmFields.judul) {
                userConfirmFields.judul.textContent = button.dataset.userJudul || 'Konfirmasi aksi';
            }
            if (userConfirmFields.pesan) {
                userConfirmFields.pesan.textContent = button.dataset.userPesan || 'Konfirmasi perubahan status akun.';
            }
            if (userConfirmFields.label) {
                userConfirmFields.label.textContent = button.dataset.userLabel || '';
            }
            if (userConfirmFields.submit) {
                userConfirmFields.submit.textContent = button.dataset.userSubmit || 'Konfirmasi';
            }

            if (typeof userConfirmDialog.showModal === 'function') {
                userConfirmDialog.showModal();
            } else {
                userConfirmDialog.setAttribute('open', '');
            }
        });
    });

    userConfirmDialog?.querySelectorAll('[data-user-dialog-close]').forEach((button) => {
        button.addEventListener('click', closeUserConfirmDialog);
    });

    userConfirmDialog?.addEventListener('click', (event) => {
        if (event.target === userConfirmDialog) {
            closeUserConfirmDialog();
        }
    });

    const drawer = document.getElementById('sidebar-drawer');
    const drawerOpenButton = document.querySelector('[data-sidebar-open]');

    const setDrawer = (open) => {
        if (! drawer) {
            return;
        }

        drawer.classList.toggle('hidden', ! open);
        drawer.classList.toggle('flex', open);
        drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
        drawerOpenButton?.setAttribute('aria-expanded', open ? 'true' : 'false');
    };

    drawerOpenButton?.addEventListener('click', () => setDrawer(true));

    document.querySelectorAll('[data-sidebar-close]').forEach((button) => {
        button.addEventListener('click', () => setDrawer(false));
    });

    const detailDialog = document.getElementById('agenda-detail');
    const eventsData = document.getElementById('agenda-events-data');
    let agendaEvents = {};

    if (eventsData) {
        try {
            const parsed = JSON.parse(eventsData.textContent || '{}');

            if (Array.isArray(parsed)) {
                parsed.forEach((event) => {
                    if (event && event.id) {
                        agendaEvents[event.id] = event;
                    }
                });
            } else if (parsed && typeof parsed === 'object') {
                agendaEvents = parsed;
            }
        } catch (error) {
            agendaEvents = {};
        }
    }

    const detailFields = {
        accent: document.getElementById('agenda-detail-accent'),
        badgeMonth: document.getElementById('agenda-detail-badge-month'),
        badgeDay: document.getElementById('agenda-detail-badge-day'),
        label: document.getElementById('agenda-detail-label'),
        title: document.getElementById('agenda-detail-title'),
        course: document.getElementById('agenda-detail-course'),
        date: document.getElementById('agenda-detail-date'),
        timeWrap: document.getElementById('agenda-detail-time-wrap'),
        time: document.getElementById('agenda-detail-time'),
        startLabel: document.getElementById('agenda-detail-start-label'),
        start: document.getElementById('agenda-detail-start'),
        endLabel: document.getElementById('agenda-detail-end-label'),
        end: document.getElementById('agenda-detail-end'),
        published: document.getElementById('agenda-detail-published'),
        location: document.getElementById('agenda-detail-location'),
        status: document.getElementById('agenda-detail-status'),
        description: document.getElementById('agenda-detail-description'),
    };

    const agendaAccentClasses = {
        tugas: 'bg-agenda-tugas',
        deadline: 'bg-agenda-terlambat',
        ujian: 'bg-agenda-ujian',
        uts: 'bg-agenda-uts',
        uas: 'bg-agenda-uas',
        kuliah: 'bg-agenda-kuliah',
        akademik: 'bg-agenda-akademik',
        pengumuman: 'bg-agenda-pengumuman',
        materi: 'bg-agenda-materi',
    };

    const isMeaningfulValue = (value) => {
        if (typeof value !== 'string') {
            return false;
        }
        const trimmed = value.trim();

        return trimmed !== '' && trimmed !== '-' && trimmed.toLowerCase() !== 'tidak tersedia';
    };

    const parseBadgeDate = (event) => {
        const candidates = [event.tanggal_label, event.awal_label, event.akhir_label];
        for (const text of candidates) {
            if (typeof text !== 'string') {
                continue;
            }
            const match = text.match(/(\d{1,2})\s+([A-Za-z]{3,})/);
            if (match) {
                return {
                    day: match[1].padStart(2, '0'),
                    month: match[2].slice(0, 3).toUpperCase(),
                };
            }
        }

        if (event.kind === 'recurring' && typeof event.tanggal_label === 'string') {
            const dayWord = event.tanggal_label.replace(/^Setiap\s+/i, '').trim();
            return {
                day: dayWord.slice(0, 3).toUpperCase() || 'RUT',
                month: 'RUTIN',
            };
        }

        return { day: '--', month: 'AGD' };
    };

    const setDetailRow = (key, element, value) => {
        const row = detailDialog?.querySelector(`[data-detail-row="${key}"]`);
        const hasValue = isMeaningfulValue(value);

        if (element) {
            element.textContent = hasValue ? value : 'Tidak tersedia';
        }
        if (row) {
            row.classList.toggle('hidden', ! hasValue);
        }
    };

    const openDetail = (id) => {
        const event = agendaEvents[id];

        if (! event || ! detailDialog) {
            return;
        }

        if (detailFields.accent) {
            Object.values(agendaAccentClasses).forEach((cls) => detailFields.accent.classList.remove(cls));
            detailFields.accent.classList.add(agendaAccentClasses[event.jenis] || 'bg-agenda-tugas');
        }

        const badgeDate = parseBadgeDate(event);
        if (detailFields.badgeMonth) {
            detailFields.badgeMonth.textContent = badgeDate.month;
        }
        if (detailFields.badgeDay) {
            detailFields.badgeDay.textContent = badgeDate.day;
        }

        if (detailFields.label) {
            detailFields.label.textContent = event.label || 'Agenda';
        }
        if (detailFields.title) {
            detailFields.title.textContent = event.judul || 'Detail agenda';
        }

        const hasTime = isMeaningfulValue(event.waktu_label);
        if (detailFields.time) {
            detailFields.time.textContent = hasTime ? event.waktu_label : '';
        }
        detailFields.timeWrap?.classList.toggle('hidden', ! hasTime);

        setDetailRow('course', detailFields.course, event.mata_kuliah);
        setDetailRow('date', detailFields.date, event.tanggal_label);

        if (detailFields.startLabel) {
            detailFields.startLabel.textContent = event.awal_label_name || 'Tanggal mulai';
        }
        if (detailFields.endLabel) {
            detailFields.endLabel.textContent = event.akhir_label_name || 'Tanggal selesai';
        }

        const showStartEnd = event.kind === 'range'
            || (isMeaningfulValue(event.awal_label) && event.awal_label !== event.tanggal_label)
            || (isMeaningfulValue(event.akhir_label) && event.akhir_label !== event.awal_label && event.akhir_label !== event.tanggal_label);

        setDetailRow('start', detailFields.start, showStartEnd ? event.awal_label : null);
        setDetailRow('end', detailFields.end, showStartEnd ? event.akhir_label : null);
        setDetailRow('published', detailFields.published, event.publikasi_label);
        setDetailRow('location', detailFields.location, event.lokasi);
        setDetailRow('status', detailFields.status, event.status_label);
        setDetailRow('description', detailFields.description, event.deskripsi);

        if (typeof detailDialog.showModal === 'function') {
            detailDialog.showModal();
        } else {
            detailDialog.setAttribute('open', '');
        }
    };

    const dayDialog = document.getElementById('agenda-day-dialog');
    const dayTitle = document.getElementById('agenda-day-title');
    const dayCount = document.getElementById('agenda-day-count');
    const dayItems = document.getElementById('agenda-day-items');

    const closeDayDialog = () => {
        if (typeof dayDialog?.close === 'function') {
            dayDialog.close();
        } else {
            dayDialog?.removeAttribute('open');
        }
    };

    const openDayDialog = (dateLabel, ids) => {
        if (! dayDialog || ! dayItems) {
            return;
        }

        const matched = ids
            .map((id) => agendaEvents[id])
            .filter(Boolean);

        if (dayTitle) {
            dayTitle.textContent = dateLabel || 'Agenda tanggal terpilih';
        }
        if (dayCount) {
            dayCount.textContent = `${matched.length} agenda terjadwal`;
        }

        dayItems.replaceChildren();

        matched.forEach((event) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'flex w-full items-center gap-3 rounded-control border border-border/70 bg-soft/65 p-3 text-left transition hover:border-border hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-white/10';

            const dot = document.createElement('span');
            dot.className = `size-2.5 shrink-0 rounded-full ${agendaAccentClasses[event.jenis] || 'bg-agenda-tugas'}`;
            dot.setAttribute('aria-hidden', 'true');

            const body = document.createElement('span');
            body.className = 'min-w-0 flex-1';

            const meta = document.createElement('span');
            meta.className = 'block text-[11px] font-medium text-muted';
            const metaParts = [event.label || 'Agenda'];
            if (isMeaningfulValue(event.waktu_label)) {
                metaParts.push(event.waktu_label);
            }
            meta.textContent = metaParts.join(' · ');

            const title = document.createElement('span');
            title.className = 'mt-0.5 block truncate text-sm font-semibold text-text';
            title.textContent = event.judul || 'Agenda';

            body.appendChild(meta);
            body.appendChild(title);

            if (isMeaningfulValue(event.mata_kuliah) && event.mata_kuliah !== event.judul) {
                const course = document.createElement('span');
                course.className = 'mt-0.5 block truncate text-xs text-muted';
                course.textContent = event.mata_kuliah;
                body.appendChild(course);
            }

            button.appendChild(dot);
            button.appendChild(body);
            button.addEventListener('click', () => {
                closeDayDialog();
                openDetail(event.id);
            });

            dayItems.appendChild(button);
        });

        if (typeof dayDialog.showModal === 'function') {
            dayDialog.showModal();
        } else {
            dayDialog.setAttribute('open', '');
        }
    };

    document.querySelectorAll('[data-agenda-day-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const rawIds = trigger.dataset.agendaDayIds || '';
            const ids = rawIds.split(',').map((id) => id.trim()).filter(Boolean);
            openDayDialog(trigger.dataset.agendaDayLabel || '', ids);
        });
    });

    dayDialog?.querySelectorAll('[data-agenda-day-close]').forEach((button) => {
        button.addEventListener('click', closeDayDialog);
    });

    dayDialog?.addEventListener('click', (event) => {
        if (event.target === dayDialog) {
            closeDayDialog();
        }
    });

    document.querySelectorAll('[data-agenda-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', () => openDetail(trigger.dataset.agendaTrigger));
        trigger.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                openDetail(trigger.dataset.agendaTrigger);
            }
        });
    });

    document.querySelectorAll('[data-agenda-close]').forEach((button) => {
        button.addEventListener('click', () => {
            if (typeof detailDialog?.close === 'function') {
                detailDialog.close();
            } else {
                detailDialog?.removeAttribute('open');
            }
        });
    });

    detailDialog?.addEventListener('click', (event) => {
        if (event.target === detailDialog) {
            detailDialog.close();
        }
    });

    document.querySelectorAll('[data-calendar-filter-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const targetId = button.dataset.calendarFilterToggle;
            const panel = targetId ? document.getElementById(targetId) : null;

            if (! panel) {
                return;
            }

            const willOpen = panel.classList.contains('hidden');
            panel.classList.toggle('hidden', ! willOpen);

            document.querySelectorAll(`[data-calendar-filter-toggle="${targetId}"]`).forEach((toggle) => {
                toggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            });
        });
    });

    const gabungDialog = document.getElementById('dialog-gabung');
    const gabungLabel = gabungDialog?.querySelector('[data-gabung-label]');

    const openGabungDialog = (label) => {
        if (! gabungDialog) {
            return;
        }

        if (gabungLabel && label) {
            gabungLabel.textContent = label;
        }

        if (typeof gabungDialog.showModal === 'function') {
            gabungDialog.showModal();
        } else {
            gabungDialog.setAttribute('open', '');
        }
    };

    const closeGabungDialog = () => {
        if (! gabungDialog) {
            return;
        }

        if (typeof gabungDialog.close === 'function') {
            gabungDialog.close();
        } else {
            gabungDialog.removeAttribute('open');
        }
    };

    document.querySelectorAll('[data-gabung-trigger]').forEach((button) => {
        button.addEventListener('click', () => openGabungDialog(button.dataset.gabungLabel));
    });

    gabungDialog?.querySelectorAll('[data-gabung-close]').forEach((button) => {
        button.addEventListener('click', closeGabungDialog);
    });

    gabungDialog?.addEventListener('click', (event) => {
        if (event.target === gabungDialog) {
            closeGabungDialog();
        }
    });

    // Buka kembali dialog otomatis saat validasi kunci gabung gagal.
    if (gabungDialog?.hasAttribute('data-gabung-error')) {
        openGabungDialog();
    }

    const mkConfirmDialog = document.getElementById('dialog-konfirmasi-mk');
    const mkConfirmForm = document.getElementById('form-konfirmasi-mk');
    const mkConfirmFields = {
        judul: mkConfirmDialog?.querySelector('[data-mk-dialog-judul]'),
        pesan: mkConfirmDialog?.querySelector('[data-mk-dialog-pesan]'),
        label: mkConfirmDialog?.querySelector('[data-mk-dialog-label]'),
        submit: mkConfirmDialog?.querySelector('[data-mk-dialog-submit]'),
        method: mkConfirmForm?.querySelector('[data-mk-method-input]'),
        status: mkConfirmForm?.querySelector('[data-mk-status-input]'),
    };

    const closeMkConfirmDialog = () => {
        if (typeof mkConfirmDialog?.close === 'function') {
            mkConfirmDialog.close();
        } else {
            mkConfirmDialog?.removeAttribute('open');
        }
    };

    document.querySelectorAll('[data-mk-konfirmasi]').forEach((button) => {
        button.addEventListener('click', () => {
            if (! mkConfirmDialog || ! mkConfirmForm) {
                return;
            }

            mkConfirmForm.action = button.dataset.mkAction || '';
            if (mkConfirmFields.method) {
                mkConfirmFields.method.value = button.dataset.mkMethod || 'POST';
            }
            if (mkConfirmFields.status) {
                mkConfirmFields.status.value = button.dataset.mkStatus || '1';
            }
            if (mkConfirmFields.judul) {
                mkConfirmFields.judul.textContent = button.dataset.mkJudul || 'Konfirmasi aksi';
            }
            if (mkConfirmFields.pesan) {
                mkConfirmFields.pesan.textContent = button.dataset.mkPesan || 'Konfirmasi aksi pada mata kuliah terpilih.';
            }
            if (mkConfirmFields.label) {
                mkConfirmFields.label.textContent = button.dataset.mkLabel || 'Mata kuliah terpilih';
            }
            if (mkConfirmFields.submit) {
                mkConfirmFields.submit.textContent = button.dataset.mkSubmit || 'Konfirmasi';
            }

            if (typeof mkConfirmDialog.showModal === 'function') {
                mkConfirmDialog.showModal();
            } else {
                mkConfirmDialog.setAttribute('open', '');
            }
        });
    });

    mkConfirmDialog?.querySelectorAll('[data-mk-dialog-close]').forEach((button) => {
        button.addEventListener('click', closeMkConfirmDialog);
    });

    mkConfirmDialog?.addEventListener('click', (event) => {
        if (event.target === mkConfirmDialog) {
            closeMkConfirmDialog();
        }
    });

    const taConfirmDialog = document.getElementById('dialog-konfirmasi-ta');
    const taConfirmForm = document.getElementById('form-konfirmasi-ta');
    const taConfirmFields = {
        judul: taConfirmDialog?.querySelector('[data-ta-dialog-judul]'),
        pesan: taConfirmDialog?.querySelector('[data-ta-dialog-pesan]'),
        label: taConfirmDialog?.querySelector('[data-ta-dialog-label]'),
        submit: taConfirmDialog?.querySelector('[data-ta-dialog-submit]'),
        method: taConfirmForm?.querySelector('[data-ta-method-input]'),
        status: taConfirmForm?.querySelector('[data-ta-status-input]'),
    };

    const closeTaConfirmDialog = () => {
        if (typeof taConfirmDialog?.close === 'function') {
            taConfirmDialog.close();
        } else {
            taConfirmDialog?.removeAttribute('open');
        }
    };

    document.querySelectorAll('[data-ta-konfirmasi]').forEach((button) => {
        button.addEventListener('click', () => {
            if (! taConfirmDialog || ! taConfirmForm) {
                return;
            }

            taConfirmForm.action = button.dataset.taAction || '';
            if (taConfirmFields.method) {
                taConfirmFields.method.value = button.dataset.taMethod || 'POST';
            }
            if (taConfirmFields.status) {
                taConfirmFields.status.value = button.dataset.taStatus || '1';
            }
            if (taConfirmFields.judul) {
                taConfirmFields.judul.textContent = button.dataset.taJudul || 'Konfirmasi aksi';
            }
            if (taConfirmFields.pesan) {
                taConfirmFields.pesan.textContent = button.dataset.taPesan || 'Konfirmasi aksi pada tahun akademik terpilih.';
            }
            if (taConfirmFields.label) {
                taConfirmFields.label.textContent = button.dataset.taLabel || 'Tahun akademik terpilih';
            }
            if (taConfirmFields.submit) {
                taConfirmFields.submit.textContent = button.dataset.taSubmit || 'Konfirmasi';
            }

            if (typeof taConfirmDialog.showModal === 'function') {
                taConfirmDialog.showModal();
            } else {
                taConfirmDialog.setAttribute('open', '');
            }
        });
    });

    taConfirmDialog?.querySelectorAll('[data-ta-dialog-close]').forEach((button) => {
        button.addEventListener('click', closeTaConfirmDialog);
    });

    taConfirmDialog?.addEventListener('click', (event) => {
        if (event.target === taConfirmDialog) {
            closeTaConfirmDialog();
        }
    });

    const jadwalConfirmDialog = document.getElementById('dialog-konfirmasi-jadwal');
    const jadwalConfirmForm = document.getElementById('form-konfirmasi-jadwal');
    const jadwalConfirmFields = {
        judul: jadwalConfirmDialog?.querySelector('[data-jadwal-dialog-judul]'),
        pesan: jadwalConfirmDialog?.querySelector('[data-jadwal-dialog-pesan]'),
        label: jadwalConfirmDialog?.querySelector('[data-jadwal-dialog-label]'),
        submit: jadwalConfirmDialog?.querySelector('[data-jadwal-dialog-submit]'),
        method: jadwalConfirmForm?.querySelector('[data-jadwal-method-input]'),
    };

    const closeJadwalConfirmDialog = () => {
        if (typeof jadwalConfirmDialog?.close === 'function') {
            jadwalConfirmDialog.close();
        } else {
            jadwalConfirmDialog?.removeAttribute('open');
        }
    };

    document.querySelectorAll('[data-jadwal-konfirmasi]').forEach((button) => {
        button.addEventListener('click', () => {
            if (! jadwalConfirmDialog || ! jadwalConfirmForm) {
                return;
            }

            jadwalConfirmForm.action = button.dataset.jadwalAction || '';
            if (jadwalConfirmFields.method) {
                jadwalConfirmFields.method.value = button.dataset.jadwalMethod || 'DELETE';
            }
            if (jadwalConfirmFields.judul) {
                jadwalConfirmFields.judul.textContent = button.dataset.jadwalJudul || 'Konfirmasi aksi';
            }
            if (jadwalConfirmFields.pesan) {
                jadwalConfirmFields.pesan.textContent = button.dataset.jadwalPesan || 'Konfirmasi aksi pada jadwal terpilih.';
            }
            if (jadwalConfirmFields.label) {
                jadwalConfirmFields.label.textContent = button.dataset.jadwalLabel || 'Jadwal terpilih';
            }
            if (jadwalConfirmFields.submit) {
                jadwalConfirmFields.submit.textContent = button.dataset.jadwalSubmit || 'Hapus';
            }

            if (typeof jadwalConfirmDialog.showModal === 'function') {
                jadwalConfirmDialog.showModal();
            } else {
                jadwalConfirmDialog.setAttribute('open', '');
            }
        });
    });

    jadwalConfirmDialog?.querySelectorAll('[data-jadwal-dialog-close]').forEach((button) => {
        button.addEventListener('click', closeJadwalConfirmDialog);
    });

    jadwalConfirmDialog?.addEventListener('click', (event) => {
        if (event.target === jadwalConfirmDialog) {
            closeJadwalConfirmDialog();
        }
    });

    const materiDialog = document.getElementById('dialog-detail-materi');
    const materiFields = {
        judul: materiDialog?.querySelector('[data-materi-field="judul"]'),
        deskripsi: materiDialog?.querySelector('[data-materi-field="deskripsi"]'),
        dipublikasikan: materiDialog?.querySelector('[data-materi-field="dipublikasikan_label"]'),
        fileName: materiDialog?.querySelector('[data-materi-field="file_name"]'),
        fileSize: materiDialog?.querySelector('[data-materi-field="file_size_label"]'),
        fileMime: materiDialog?.querySelector('[data-materi-field="file_mime"]'),
        dibuatOleh: materiDialog?.querySelector('[data-materi-field="dibuat_oleh"]'),
        download: materiDialog?.querySelector('[data-materi-action="download"]'),
        edit: materiDialog?.querySelector('[data-materi-action="edit"]'),
        statusDraft: materiDialog?.querySelector('[data-materi-status-wrap="draft"]'),
        statusPublik: materiDialog?.querySelector('[data-materi-status-wrap="dipublikasikan"]'),
    };

    const isiFieldMateri = (element, nilai, fallback = '-') => {
        if (element) {
            element.textContent = nilai || fallback;
        }
    };

    const tutupMateriDialog = () => {
        if (typeof materiDialog?.close === 'function') {
            materiDialog.close();
        } else {
            materiDialog?.removeAttribute('open');
        }
    };

    document.querySelectorAll('[data-materi-detail-trigger]').forEach((button) => {
        button.addEventListener('click', () => {
            if (! materiDialog) {
                return;
            }

            let materi;

            try {
                materi = JSON.parse(button.dataset.materiDetail || '{}');
            } catch (error) {
                return;
            }

            isiFieldMateri(materiFields.judul, materi.judul, 'Judul materi');
            isiFieldMateri(materiFields.deskripsi, materi.deskripsi, 'Tidak ada deskripsi.');
            isiFieldMateri(materiFields.dipublikasikan, materi.dipublikasikan_label, 'Belum dipublikasikan');
            isiFieldMateri(materiFields.fileName, materi.file_name);
            isiFieldMateri(materiFields.fileSize, materi.file_size_label);
            isiFieldMateri(materiFields.fileMime, materi.file_mime);
            isiFieldMateri(materiFields.dibuatOleh, materi.dibuat_oleh);

            materiFields.statusDraft?.classList.toggle('hidden', materi.status !== 'draft');
            materiFields.statusPublik?.classList.toggle('hidden', materi.status !== 'dipublikasikan');

            if (materiFields.download) {
                materiFields.download.href = button.dataset.materiDownload || materiFields.download.href;
            }

            if (materiFields.edit) {
                materiFields.edit.href = button.dataset.materiEdit || materiFields.edit.href;
            }

            if (typeof materiDialog.showModal === 'function') {
                materiDialog.showModal();
            } else {
                materiDialog.setAttribute('open', '');
            }
        });
    });

    materiDialog?.querySelectorAll('[data-materi-detail-close]').forEach((button) => {
        button.addEventListener('click', tutupMateriDialog);
    });

    materiDialog?.addEventListener('click', (event) => {
        if (event.target === materiDialog) {
            tutupMateriDialog();
        }
    });

    const dosenConfirmDialog = document.getElementById('dialog-konfirmasi-dosen');
    const dosenConfirmForm = document.getElementById('form-konfirmasi-dosen');
    const dosenConfirmFields = {
        judul: dosenConfirmDialog?.querySelector('[data-dosen-dialog-judul]'),
        pesan: dosenConfirmDialog?.querySelector('[data-dosen-dialog-pesan]'),
        label: dosenConfirmDialog?.querySelector('[data-dosen-dialog-label]'),
        submit: dosenConfirmDialog?.querySelector('[data-dosen-dialog-submit]'),
        status: dosenConfirmForm?.querySelector('[data-dosen-status-input]'),
        method: dosenConfirmForm?.querySelector('[data-dosen-method-input]'),
    };

    const closeDosenConfirmDialog = () => {
        if (typeof dosenConfirmDialog?.close === 'function') {
            dosenConfirmDialog.close();
        } else {
            dosenConfirmDialog?.removeAttribute('open');
        }
    };

    document.querySelectorAll('[data-dosen-konfirmasi]').forEach((button) => {
        button.addEventListener('click', () => {
            if (! dosenConfirmDialog || ! dosenConfirmForm) {
                return;
            }

            dosenConfirmForm.action = button.dataset.dosenAction || '';

            if (dosenConfirmFields.status) {
                const status = button.dataset.dosenStatus || '';

                dosenConfirmFields.status.value = status;
                dosenConfirmFields.status.disabled = status === '';
            }

            if (dosenConfirmFields.method) {
                const method = button.dataset.dosenMethod || '';

                dosenConfirmFields.method.value = method;
                dosenConfirmFields.method.disabled = method === '';
            }

            if (dosenConfirmFields.judul) {
                dosenConfirmFields.judul.textContent = button.dataset.dosenJudul || 'Konfirmasi aksi';
            }
            if (dosenConfirmFields.pesan) {
                dosenConfirmFields.pesan.textContent = button.dataset.dosenPesan || 'Konfirmasi aksi pada kelas terpilih.';
            }
            if (dosenConfirmFields.label) {
                dosenConfirmFields.label.textContent = button.dataset.dosenLabel || 'Kelas terpilih';
            }
            if (dosenConfirmFields.submit) {
                dosenConfirmFields.submit.textContent = button.dataset.dosenSubmit || 'Konfirmasi';
            }

            if (typeof dosenConfirmDialog.showModal === 'function') {
                dosenConfirmDialog.showModal();
            } else {
                dosenConfirmDialog.setAttribute('open', '');
            }
        });
    });

    dosenConfirmDialog?.querySelectorAll('[data-dosen-dialog-close]').forEach((button) => {
        button.addEventListener('click', closeDosenConfirmDialog);
    });

    dosenConfirmDialog?.addEventListener('click', (event) => {
        if (event.target === dosenConfirmDialog) {
            closeDosenConfirmDialog();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') {
            return;
        }

        setDrawer(false);
    });

    const confirmDialog = document.getElementById('dialog-konfirmasi-aksi');

    if (confirmDialog && ! confirmDialog.dataset.confirmBound) {
        confirmDialog.dataset.confirmBound = 'true';

        const confirmTitle = confirmDialog.querySelector('[data-confirm-dialog-title]');
        const confirmMessage = confirmDialog.querySelector('[data-confirm-dialog-message]');
        const confirmTarget = confirmDialog.querySelector('[data-confirm-dialog-target]');
        const confirmCancel = confirmDialog.querySelector('[data-confirm-dialog-cancel]');
        const confirmSubmit = confirmDialog.querySelector('[data-confirm-dialog-submit]');

        let pendingConfirmForm = null;
        let pendingConfirmSubmitter = null;
        let lastConfirmTrigger = null;
        let isConfirmSubmitting = false;

        const isValidSubmitter = (form, element) => {
            if (! element || ! element.isConnected || element.disabled) {
                return false;
            }

            if (element instanceof HTMLButtonElement) {
                return element.form === form && element.type === 'submit';
            }

            if (element instanceof HTMLInputElement) {
                return element.form === form && (element.type === 'submit' || element.type === 'image');
            }

            return false;
        };

        const closeConfirmDialog = () => {
            pendingConfirmForm = null;
            pendingConfirmSubmitter = null;
            isConfirmSubmitting = false;

            if (confirmSubmit) {
                confirmSubmit.disabled = false;
                confirmSubmit.removeAttribute('aria-busy');
            }

            if (typeof confirmDialog.close === 'function' && confirmDialog.open) {
                confirmDialog.close();
            } else {
                confirmDialog.removeAttribute('open');
            }

            if (lastConfirmTrigger && typeof lastConfirmTrigger.focus === 'function') {
                lastConfirmTrigger.focus();
            }
            lastConfirmTrigger = null;
        };

        document.addEventListener('submit', (event) => {
            const form = event.target;

            if (! (form instanceof HTMLFormElement) || ! form.hasAttribute('data-confirm-dialog')) {
                return;
            }

            if (form.dataset.confirmAccepted === 'true') {
                delete form.dataset.confirmAccepted;
                return;
            }

            event.preventDefault();

            pendingConfirmForm = form;
            pendingConfirmSubmitter = event.submitter instanceof HTMLElement ? event.submitter : null;
            lastConfirmTrigger = pendingConfirmSubmitter
                ?? (document.activeElement instanceof HTMLElement ? document.activeElement : null);
            isConfirmSubmitting = false;

            if (confirmTitle) {
                confirmTitle.textContent = form.dataset.confirmTitle || 'Konfirmasi tindakan?';
            }
            if (confirmMessage) {
                confirmMessage.textContent = form.dataset.confirmMessage || 'Pastikan Anda yakin sebelum melanjutkan tindakan ini.';
            }
            if (confirmTarget) {
                const targetText = (form.dataset.confirmTarget || '').trim();
                confirmTarget.textContent = targetText;
                confirmTarget.classList.toggle('hidden', targetText === '');
            }
            if (confirmSubmit) {
                confirmSubmit.textContent = form.dataset.confirmSubmit || 'Hapus';
                confirmSubmit.disabled = false;
                confirmSubmit.removeAttribute('aria-busy');
            }

            if (typeof confirmDialog.showModal === 'function') {
                if (! confirmDialog.open) {
                    confirmDialog.showModal();
                }
            } else {
                confirmDialog.setAttribute('open', '');
            }

            confirmCancel?.focus();
        });

        confirmCancel?.addEventListener('click', closeConfirmDialog);

        confirmDialog.querySelectorAll('[data-confirm-dialog-close]').forEach((button) => {
            button.addEventListener('click', closeConfirmDialog);
        });

        confirmDialog.addEventListener('cancel', () => {
            pendingConfirmForm = null;
            pendingConfirmSubmitter = null;
            isConfirmSubmitting = false;
            if (lastConfirmTrigger && typeof lastConfirmTrigger.focus === 'function') {
                queueMicrotask(() => lastConfirmTrigger?.focus());
            }
        });

        confirmSubmit?.addEventListener('click', () => {
            if (! pendingConfirmForm || isConfirmSubmitting) {
                return;
            }

            isConfirmSubmitting = true;
            confirmSubmit.disabled = true;
            confirmSubmit.setAttribute('aria-busy', 'true');

            const formToSubmit = pendingConfirmForm;
            const submitterToUse = pendingConfirmSubmitter;
            pendingConfirmForm = null;
            pendingConfirmSubmitter = null;
            formToSubmit.dataset.confirmAccepted = 'true';

            if (typeof confirmDialog.close === 'function' && confirmDialog.open) {
                confirmDialog.close();
            } else {
                confirmDialog.removeAttribute('open');
            }

            if (typeof formToSubmit.requestSubmit === 'function') {
                if (isValidSubmitter(formToSubmit, submitterToUse)) {
                    formToSubmit.requestSubmit(submitterToUse);
                } else {
                    formToSubmit.requestSubmit();
                }
            } else {
                formToSubmit.submit();
            }
        });
    }

    // Opt-in loading state untuk form (terintegrasi penuh dengan dialog konfirmasi B1.1).
    if (! document.documentElement.dataset.loadingFormBound) {
        document.documentElement.dataset.loadingFormBound = 'true';

        const createInlineSpinner = () => {
            const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            svg.setAttribute('viewBox', '0 0 24 24');
            svg.setAttribute('fill', 'none');
            svg.setAttribute('aria-hidden', 'true');
            svg.setAttribute('data-loading-dynamic-spinner', 'true');
            svg.setAttribute('class', 'size-3.5 shrink-0 motion-safe:animate-spin');

            const circle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
            circle.setAttribute('cx', '12');
            circle.setAttribute('cy', '12');
            circle.setAttribute('r', '9');
            circle.setAttribute('stroke', 'currentColor');
            circle.setAttribute('stroke-width', '3');
            circle.setAttribute('class', 'opacity-25');

            const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            path.setAttribute('fill', 'currentColor');
            path.setAttribute('d', 'M12 3a9 9 0 0 1 9 9h-3a6 6 0 0 0-6-6V3Z');
            path.setAttribute('class', 'opacity-90');

            svg.appendChild(circle);
            svg.appendChild(path);

            return svg;
        };

        document.addEventListener('submit', (event) => {
            const form = event.target;

            if (! (form instanceof HTMLFormElement) || ! form.hasAttribute('data-loading-form')) {
                return;
            }

            if (event.defaultPrevented) {
                return;
            }

            if (form.dataset.loadingActive === 'true') {
                event.preventDefault();
                return;
            }

            form.dataset.loadingActive = 'true';
            form.setAttribute('aria-busy', 'true');

            const submitter = event.submitter instanceof HTMLButtonElement && event.submitter.form === form
                ? event.submitter
                : form.querySelector('[data-loading-button], button[type="submit"]');

            if (submitter instanceof HTMLButtonElement) {
                const loadingLabel = submitter.dataset.loadingLabel
                    || form.dataset.loadingLabel
                    || 'Memproses...';

                submitter.setAttribute('aria-busy', 'true');

                const spinnerEl = submitter.querySelector('[data-loading-spinner]');
                const iconEl = submitter.querySelector('[data-loading-icon]');
                const labelEl = submitter.querySelector('[data-loading-label]');

                if (spinnerEl) {
                    spinnerEl.classList.remove('hidden');
                    iconEl?.classList.add('hidden');
                    if (labelEl) {
                        labelEl.dataset.originalLabel = labelEl.dataset.originalLabel || labelEl.textContent || '';
                        labelEl.textContent = loadingLabel;
                    }
                } else {
                    if (! submitter.dataset.originalHtml) {
                        submitter.dataset.originalHtml = submitter.innerHTML;
                    }
                    submitter.classList.add('inline-flex', 'items-center', 'justify-center', 'gap-1.5');
                    const textSpan = document.createElement('span');
                    textSpan.textContent = loadingLabel;
                    submitter.replaceChildren(createInlineSpinner(), textSpan);
                }
            }

            // Tunda disable 1 tick agar pasangan name=value tombol submitter tetap ikut terkirim.
            const buttons = Array.from(form.querySelectorAll('button[type="submit"], input[type="submit"]'));
            setTimeout(() => {
                buttons.forEach((btn) => {
                    btn.disabled = true;
                });
            }, 0);
        });

        // Reset state loading saat halaman dipulihkan dari bfcache (tombol Back browser).
        window.addEventListener('pageshow', () => {
            document.querySelectorAll('form[data-loading-form][data-loading-active="true"]').forEach((form) => {
                delete form.dataset.loadingActive;
                form.removeAttribute('aria-busy');

                form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((btn) => {
                    btn.disabled = false;
                    btn.removeAttribute('aria-busy');

                    const spinnerEl = btn.querySelector('[data-loading-spinner]');
                    const iconEl = btn.querySelector('[data-loading-icon]');
                    const labelEl = btn.querySelector('[data-loading-label]');

                    if (spinnerEl) {
                        spinnerEl.classList.add('hidden');
                        iconEl?.classList.remove('hidden');
                        if (labelEl && labelEl.dataset.originalLabel) {
                            labelEl.textContent = labelEl.dataset.originalLabel;
                        }
                    } else if (btn.dataset.originalHtml) {
                        btn.innerHTML = btn.dataset.originalHtml;
                    }
                });
            });
        });

        // Feedback sementara non-permanen untuk tautan ekspor PDF.
        document.addEventListener('click', (event) => {
            const link = event.target instanceof Element
                ? event.target.closest('a[data-pdf-export]')
                : null;

            if (! (link instanceof HTMLAnchorElement)) {
                return;
            }

            if (link.dataset.pdfBusy === 'true') {
                return;
            }

            link.dataset.pdfBusy = 'true';
            link.setAttribute('aria-busy', 'true');
            link.classList.add('opacity-80');

            const spinnerEl = link.querySelector('[data-pdf-spinner]');
            const iconEl = link.querySelector('[data-pdf-icon]');
            const labelEl = link.querySelector('[data-pdf-label-text]');
            const originalLabel = labelEl ? (labelEl.dataset.originalLabel || labelEl.textContent || '') : '';

            if (labelEl) {
                labelEl.dataset.originalLabel = originalLabel;
                labelEl.textContent = link.dataset.pdfLabel || 'Menyiapkan PDF...';
            }
            spinnerEl?.classList.remove('hidden');
            iconEl?.classList.add('hidden');

            const resetPdfLink = () => {
                delete link.dataset.pdfBusy;
                link.removeAttribute('aria-busy');
                link.classList.remove('opacity-80');
                spinnerEl?.classList.add('hidden');
                iconEl?.classList.remove('hidden');
                if (labelEl && labelEl.dataset.originalLabel) {
                    labelEl.textContent = labelEl.dataset.originalLabel;
                }
            };

            window.setTimeout(resetPdfLink, 3500);
        });
    }
});

/**
 * Sistem motion landing page.
 *
 * Berjalan hanya ketika elemen [data-landing] tersedia. Konten tetap terlihat
 * tanpa JavaScript, ketika IntersectionObserver tidak ada, dan ketika
 * prefers-reduced-motion aktif: status motion hanya diaktifkan dari sini.
 */
const initLandingMotion = () => {
    const root = document.querySelector('[data-landing]');

    if (! root || typeof window.IntersectionObserver !== 'function') {
        return;
    }

    if (window.matchMedia?.('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const revealTargets = Array.from(root.querySelectorAll('[data-reveal], [data-reveal-item]'));

    if (! revealTargets.length) {
        return;
    }

    root.querySelectorAll('[data-reveal-group]').forEach((group) => {
        const items = Array.from(group.children).filter((child) => child.matches('[data-reveal], [data-reveal-item]'));

        items.forEach((item, index) => {
            if (index > 0) {
                item.style.setProperty('--landing-delay', `${Math.min(index, 5) * 80}ms`);
            }
        });
    });

    let observer;

    const markRevealed = (element) => {
        element.classList.add('is-revealed');
        observer?.unobserve(element);
    };

    observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    markRevealed(entry.target);
                }
            });
        },
        { threshold: 0.08, rootMargin: '0px 0px -32px 0px' },
    );

    // Status motion dipasang paling akhir: bila inisialisasi gagal, tidak ada
    // konten yang disembunyikan.
    root.setAttribute('data-motion-ready', '');

    revealTargets.forEach((element) => {
        const rect = element.getBoundingClientRect();

        if (rect.top < window.innerHeight * 0.92 && rect.bottom > 0) {
            markRevealed(element);
            return;
        }

        observer.observe(element);
    });

    const progressBar = root.querySelector('[data-progress]');
    const parallaxItems = Array.from(root.querySelectorAll('[data-parallax]'));
    const canParallax = window.innerWidth >= 768 && parallaxItems.length > 0;

    if (! progressBar && ! canParallax) {
        return;
    }

    let frame = 0;

    const updateScrollMotion = () => {
        frame = 0;

        if (progressBar) {
            const scrollable = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
            const ratio = scrollable > 0 ? Math.min(1, Math.max(0, window.scrollY / scrollable)) : 0;

            progressBar.style.transform = `scaleX(${ratio.toFixed(4)})`;
        }

        if (! canParallax) {
            return;
        }

        const viewportHeight = window.innerHeight;

        parallaxItems.forEach((item) => {
            const rect = item.getBoundingClientRect();

            if (rect.bottom < -120 || rect.top > viewportHeight + 120) {
                return;
            }

            const amplitude = Number.parseFloat(item.dataset.parallax) || 10;
            const position = (rect.top + rect.height / 2 - viewportHeight / 2) / viewportHeight;
            const shift = Math.max(-1, Math.min(1, position)) * amplitude;

            item.style.setProperty('--landing-parallax-y', `${shift.toFixed(1)}px`);
        });
    };

    const requestScrollUpdate = () => {
        if (frame) {
            return;
        }

        frame = window.requestAnimationFrame(updateScrollMotion);
    };

    window.addEventListener('scroll', requestScrollUpdate, { passive: true });
    window.addEventListener('resize', requestScrollUpdate, { passive: true });
    updateScrollMotion();
};

onReady(initLandingMotion);
