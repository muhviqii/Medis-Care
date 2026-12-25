import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;

Alpine.data('patientLookup', () => ({
    patientMode: 'existing',
    searchTerm: '',
    selectedPatient: null,
    results: [],
    loading: false,
    searchError: '',
    searchTimer: null,
    requestSequence: 0,
    searchUrl: '',

    init() {
        this.searchUrl = this.$el.dataset.patientSearchUrl;
        this.patientMode = this.$el.dataset.patientMode;
        this.searchTerm = this.$el.dataset.initialSearch || '';

        const patientId = Number(this.$el.dataset.selectedPatientId);
        if (patientId) {
            this.selectedPatient = {
                id: patientId,
                name: this.$el.dataset.selectedPatientName,
                medical_record_number: this.$el.dataset.selectedPatientRecord,
            };
            this.searchTerm = `${this.selectedPatient.name} · ${this.selectedPatient.medical_record_number}`;
        } else if (this.searchTerm.trim().length >= 2) {
            this.searchPatients();
        }
    },

    setPatientMode(mode) {
        this.patientMode = mode;
        this.searchError = '';

        if (mode === 'new') {
            this.clearSelection();
        }
    },

    searchPatients() {
        window.clearTimeout(this.searchTimer);
        this.requestSequence += 1;
        this.selectedPatient = null;
        this.results = [];
        this.searchError = '';

        const query = this.searchTerm.trim();
        if (query.length < 2) {
            this.loading = false;
            return;
        }

        this.loading = true;
        this.searchTimer = window.setTimeout(() => this.fetchPatients(query), 250);
    },

    async fetchPatients(query) {
        const sequence = ++this.requestSequence;
        this.loading = true;

        try {
            const url = new URL(this.searchUrl, window.location.href);
            url.searchParams.set('q', query);
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
            });

            if (!response.ok) {
                throw new Error(`Pencarian pasien gagal dengan status ${response.status}.`);
            }

            const patients = await response.json();
            if (sequence === this.requestSequence) {
                this.results = patients;
            }
        } catch (error) {
            if (sequence === this.requestSequence) {
                this.results = [];
                this.searchError = 'Pencarian pasien gagal. Periksa koneksi lalu coba lagi.';
                console.error(error);
            }
        } finally {
            if (sequence === this.requestSequence) {
                this.loading = false;
            }
        }
    },

    selectPatient(patient) {
        window.clearTimeout(this.searchTimer);
        this.requestSequence += 1;
        this.selectedPatient = patient;
        this.searchTerm = `${patient.name} · ${patient.medical_record_number}`;
        this.results = [];
        this.loading = false;
        this.searchError = '';
    },

    clearSelection() {
        window.clearTimeout(this.searchTimer);
        this.requestSequence += 1;
        this.selectedPatient = null;
        this.searchTerm = '';
        this.results = [];
        this.loading = false;
        this.searchError = '';
    },

    validateBeforeSubmit(event) {
        if (this.patientMode === 'existing' && !this.selectedPatient) {
            event.preventDefault();
            this.searchError = 'Pilih pasien dari hasil pencarian terlebih dahulu.';
            return;
        }

        const scheduleSelect = this.$el.querySelector('[name="doctor_schedule_id"]');
        const scheduleStatus = this.$el.querySelector('[data-schedule-status]');
        if (!scheduleSelect?.value) {
            event.preventDefault();
            if (scheduleStatus) {
                scheduleStatus.textContent = 'Pilih jadwal praktik yang tersedia terlebih dahulu.';
            }
        }
    },
}));

Alpine.start();

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/service-worker.js')
            .catch((error) => console.error('Pendaftaran service worker MedisCare gagal:', error));
    });
}

document.querySelectorAll('[data-registration-form]').forEach((form) => {
    const polyclinicSelect = form.querySelector('[name="polyclinic_id"]');
    const doctorSelect = form.querySelector('[name="doctor_id"]');
    const dateSelect = form.querySelector('[name="appointment_date"]');
    const scheduleSelect = form.querySelector('[name="doctor_schedule_id"]');
    const doctorStatus = form.querySelector('[data-doctor-status]');
    const scheduleStatus = form.querySelector('[data-schedule-status]');
    const doctorUrlTemplate = form.dataset.doctorsUrlTemplate;
    const schedulesUrl = form.dataset.schedulesUrl;
    const initialDoctorId = form.dataset.selectedDoctorId;
    const initialScheduleId = form.dataset.selectedScheduleId;
    let doctorRequestSequence = 0;
    let scheduleRequestSequence = 0;

    if (!polyclinicSelect || !doctorSelect || !dateSelect || !scheduleSelect || !doctorUrlTemplate || !schedulesUrl) {
        return;
    }

    const setPlaceholder = (message) => {
        const option = document.createElement('option');
        option.value = '';
        option.textContent = message;
        doctorSelect.replaceChildren(option);
    };

    const setSchedulePlaceholder = (message) => {
        const option = document.createElement('option');
        option.value = '';
        option.textContent = message;
        scheduleSelect.replaceChildren(option);
    };

    const loadSchedules = async (selectedScheduleId = '') => {
        const sequence = ++scheduleRequestSequence;
        const polyclinicId = polyclinicSelect.value;
        const doctorId = doctorSelect.value;
        const date = dateSelect.value;

        scheduleSelect.disabled = true;
        setSchedulePlaceholder('Memuat jadwal praktik...');
        if (scheduleStatus) {
            scheduleStatus.textContent = '';
        }

        if (!polyclinicId || !doctorId || !date) {
            setSchedulePlaceholder('Pilih poli, dokter, dan tanggal terlebih dahulu');
            return;
        }

        try {
            const url = new URL(schedulesUrl, window.location.href);
            url.searchParams.set('polyclinic_id', polyclinicId);
            url.searchParams.set('doctor_id', doctorId);
            url.searchParams.set('date', date);
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
            });

            if (!response.ok) {
                throw new Error(`Jadwal praktik gagal dimuat dengan status ${response.status}.`);
            }

            const schedules = await response.json();
            if (sequence !== scheduleRequestSequence) {
                return;
            }

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = schedules.length ? '-- Pilih jadwal praktik --' : 'Tidak ada jadwal tersedia';
            scheduleSelect.replaceChildren(placeholder);

            schedules.forEach((schedule) => {
                const option = document.createElement('option');
                option.value = schedule.id;
                const room = schedule.room ? ` · ${schedule.room}` : '';
                option.textContent = `${schedule.start_time.slice(0, 5)}–${schedule.end_time.slice(0, 5)}${room}`;
                option.selected = String(schedule.id) === String(selectedScheduleId);
                scheduleSelect.append(option);
            });

            scheduleSelect.disabled = schedules.length === 0;
            if (schedules.length === 0 && scheduleStatus) {
                scheduleStatus.textContent = 'Tidak ada jadwal praktik yang tersedia untuk pilihan ini.';
            }
        } catch (error) {
            if (sequence === scheduleRequestSequence) {
                setSchedulePlaceholder('Jadwal praktik gagal dimuat.');
                if (scheduleStatus) {
                    scheduleStatus.textContent = 'Jadwal praktik tidak dapat dimuat. Coba ubah pilihan atau muat ulang halaman.';
                }
                console.error(error);
            }
        }
    };

    const loadDoctors = async (polyclinicId, selectedDoctorId = '', selectedScheduleId = '') => {
        const sequence = ++doctorRequestSequence;
        doctorSelect.disabled = true;
        scheduleSelect.disabled = true;
        if (doctorStatus) {
            doctorStatus.textContent = '';
        }

        if (!polyclinicId) {
            setPlaceholder('-- Pilih poli terlebih dahulu --');
            setSchedulePlaceholder('Pilih poli, dokter, dan tanggal terlebih dahulu');
            return;
        }

        setPlaceholder('Memuat daftar dokter...');

        try {
            const url = doctorUrlTemplate.replace('__id__', encodeURIComponent(polyclinicId));
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
            });

            if (!response.ok) {
                throw new Error(`Daftar dokter gagal dimuat dengan status ${response.status}.`);
            }

            const doctors = await response.json();
            if (sequence !== doctorRequestSequence) {
                return;
            }

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = doctors.length ? '-- Pilih dokter --' : 'Belum ada dokter aktif di poli ini';
            doctorSelect.replaceChildren(placeholder);

            doctors.forEach((doctor) => {
                const option = document.createElement('option');
                option.value = doctor.id;
                option.textContent = doctor.name;
                option.selected = String(doctor.id) === String(selectedDoctorId);
                doctorSelect.append(option);
            });

            doctorSelect.disabled = doctors.length === 0;
            await loadSchedules(selectedScheduleId);
        } catch (error) {
            if (sequence === doctorRequestSequence) {
                setPlaceholder('Daftar dokter gagal dimuat.');
                setSchedulePlaceholder('Jadwal praktik tidak dapat dimuat.');
                if (doctorStatus) {
                    doctorStatus.textContent = 'Daftar dokter tidak dapat dimuat. Ubah poli atau muat ulang halaman.';
                }
                console.error(error);
            }
        }
    };

    polyclinicSelect.addEventListener('change', () => loadDoctors(polyclinicSelect.value));
    doctorSelect.addEventListener('change', () => loadSchedules());
    dateSelect.addEventListener('change', () => loadSchedules());

    if (polyclinicSelect.value) {
        loadDoctors(polyclinicSelect.value, initialDoctorId, initialScheduleId);
    } else {
        doctorSelect.disabled = true;
        scheduleSelect.disabled = true;
    }
});

document.querySelectorAll('[data-dashboard-chart]').forEach((canvas) => {
    const report = JSON.parse(canvas.dataset.dashboardChart);
    const hasPayments = report.payments.some((amount) => amount > 0);
    const currencyFormatter = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    });
    const compactCurrencyFormatter = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        notation: 'compact',
        maximumFractionDigits: 1,
    });
    const datasets = [
        {
            label: 'Kunjungan',
            data: report.appointments,
            borderColor: '#0f766e',
            backgroundColor: 'rgba(15, 118, 110, 0.1)',
            borderWidth: 2,
            pointRadius: 2,
            pointHoverRadius: 5,
            fill: true,
            tension: 0.35,
            yAxisID: 'count',
        },
    ];

    if (hasPayments) {
        datasets.push({
            label: 'Pembayaran',
            data: report.payments,
            borderColor: '#2563eb',
            backgroundColor: 'rgba(37, 99, 235, 0.08)',
            borderWidth: 2,
            pointRadius: 2,
            pointHoverRadius: 5,
            borderDash: [5, 4],
            tension: 0.35,
            yAxisID: 'amount',
        });
    }

    new Chart(canvas, {
        type: 'line',
        data: {
            labels: report.labels,
            datasets,
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        boxWidth: 8,
                        boxHeight: 8,
                        padding: 18,
                        color: '#475569',
                        font: { size: 11 },
                    },
                },
                tooltip: {
                    backgroundColor: '#0f172a',
                    padding: 12,
                    cornerRadius: 8,
                    callbacks: {
                        label(context) {
                            const value = context.parsed.y;
                            const formattedValue = context.dataset.yAxisID === 'amount'
                                ? currencyFormatter.format(value)
                                : new Intl.NumberFormat('id-ID').format(value);

                            return `${context.dataset.label}: ${formattedValue}`;
                        },
                    },
                },
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#64748b', font: { size: 10 } },
                },
                count: {
                    beginAtZero: true,
                    position: 'left',
                    grid: { color: '#f1f5f9' },
                    ticks: { precision: 0, color: '#64748b', font: { size: 10 } },
                },
                amount: {
                    display: hasPayments,
                    beginAtZero: true,
                    position: 'right',
                    grid: { drawOnChartArea: false },
                    ticks: {
                        color: '#64748b',
                        font: { size: 10 },
                        callback: (value) => compactCurrencyFormatter.format(value),
                    },
                },
            },
        },
    });
});
