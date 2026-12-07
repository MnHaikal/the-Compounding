import Chart from 'chart.js/auto';

const chartRegistry = new Map();

const INFLATION_ANNUAL = 0.045; // Rata-rata historis inflasi BPS 20 tahun (2006-2025: ~4,5%)
const FORMAL_RETIREMENT_AGE = 59;
const LOCAL_STATE_KEY = 'the_compounding_draft_v3';

export function formatIDR(value) {
    const num = Number(value) || 0;
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(num);
}

export function formatThousands(value) {
    const num = Math.max(0, Math.round(Number(value) || 0));
    return new Intl.NumberFormat('id-ID', {
        maximumFractionDigits: 0,
    }).format(num);
}

export function formatCompactIDR(value) {
    const num = Number(value) || 0;
    const abs = Math.abs(num);
    if (abs >= 1_000_000_000_000) {
        return `Rp ${(num / 1_000_000_000_000).toFixed(2).replace('.', ',')} Triliun`;
    }
    if (abs >= 1_000_000_000) {
        return `Rp ${(num / 1_000_000_000).toFixed(2).replace('.', ',')} Miliar`;
    }
    if (abs >= 1_000_000) {
        return `Rp ${(num / 1_000_000).toFixed(1).replace('.', ',')} Juta`;
    }
    if (abs >= 1_000) {
        return `Rp ${(num / 1_000).toFixed(0)} Ribu`;
    }
    return formatIDR(num);
}

function parseDigits(raw) {
    const cleaned = String(raw || '').replace(/[^\d]/g, '');
    return cleaned ? parseInt(cleaned, 10) : 0;
}

function destroyChart(key) {
    const existing = chartRegistry.get(key);
    if (existing) {
        existing.destroy();
        chartRegistry.delete(key);
    }
}

function destroyAllCharts() {
    for (const [key, chart] of chartRegistry.entries()) {
        chart.destroy();
        chartRegistry.delete(key);
    }
}

function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
}

function readBootPayload() {
    const el = document.getElementById('compounding-boot-data');
    if (!el) return {};
    try {
        return JSON.parse(el.textContent || '{}');
    } catch (_) {
        return {};
    }
}

export function compoundingEngine(passedConfig) {
    const config = passedConfig && Object.keys(passedConfig).length ? passedConfig : readBootPayload();

    return {
        assetClasses: config.assetClasses || [],
        historicalCrises: config.historicalCrises || [],
        valuationCases: config.valuationCases || [],
        preQuizQuestions: config.preQuizQuestions || [],
        postQuizQuestions: config.postQuizQuestions || [],
        pojkDisclaimer: config.pojkDisclaimer || '',
        isAuthenticated: Boolean(config.isAuthenticated),
        userName: config.userName || '',
        routes: config.routes || {},

        activeModule: 'beranda',
        heroAgeTab: '21',
        cashflowEntries: [
            { id: 1, type: 'income', title: 'Gaji / Pemasukan Utama', amount: 6000000, date: new Date().toISOString().slice(0, 10) },
            { id: 2, type: 'expense', title: 'Kebutuhan Pokok & Makan', amount: 2500000, date: new Date().toISOString().slice(0, 10) },
            { id: 3, type: 'expense', title: 'Transport & Tagihan', amount: 1500000, date: new Date().toISOString().slice(0, 10) },
        ],
        cashflowType: 'expense',
        cashflowTitle: '',
        cashflowAmount: 50000,
        showCashflowAppreciation: false,
        showDisciplineAppreciation: false,
        modules: [
            { id: 'beranda', step: '0', label: 'Beranda' },
            { id: 'profil', step: '1', label: 'Cek Profil' },
            { id: 'kalkulator', step: '2', label: 'Kalkulator' },
            { id: 'antifomo', step: '3', label: 'Anti-FOMO' },
            { id: 'krisis', step: '4', label: 'Uji Krisis' },
            { id: 'komitmen', step: '5', label: 'Cetak & Simpan' },
        ],
        antiFomoTab: 'konsumtif',
        krisisTab: 'sabar',
        komitmenTab: 'kontrak',
        showPreTestDrawer: false,

        showAllocationDetail: false,
        showCaseDetail: false,
        age: 24,
        burdenCategory: 0,
        purposeGoal: 'pensiun',
        hasHighInterestDebt: false,
        highInterestDebtBalance: 15000000,
        highInterestDebtRatePct: 24,
        hasStarterEmergency: true,
        monthlyBudget: 1500000,
        blueprintLabel: 'Peta Kebebasan Finansial Pribadi',

        plannerMode: 'forward',
        compoundingStep: 1,
        horizonYears: 25,
        stepUpRatePct: 8,
        expectedReturnPct: 10.16,
        targetFutureValue: 3000000000,
        reverseYears: 20,
        reverseReturnPct: 10.16,
        dailyCoffeeSpend: 35000,

        consumptiveName: 'Gawai Flagship Terbaru',
        consumptiveAmount: 20000000,
        consumptiveYears: 20,
        depreciationRatePct: 20,
        productiveReturnPct: 11.5,

        mosFairValue: 5800,
        mosBuyPrice: 3950,
        mosDownsidePrice: 3300,
        estEps: 480,
        estFairPer: 12,
        selectedCasePair: 0,
        showHistoricalTable: false,

        redFlagReturnPct: 3.0,
        redFlagPeriod: 'monthly',
        redFlagGuaranteed: true,
        redFlagReferralBonus: false,
        redFlagTelegramGroup: false,
        redFlagNoOjkLicense: false,

        disciplineHorizonYears: 35,
        disciplineMonthlyDca: 2000000,
        hastyLossAversionDragPct: 4.5,
        selectedCrisisIndex: 0,
        crisisStrategy: 'stay_dca',
        crisisChoiceMade: false,
        crisisUseMyPortfolio: true,

        activeBookTab: 'graham',
        mrMarketMood: 25,
        quizActiveTab: 'pre',
        quizQuestionIdx: 0,
        quizShowAllReview: false,
        preAnswers: { q1: '', q2: '', q3: '', q4: '', q5: '' },
        postAnswers: { q1: '', q2: '', q3: '', q4: '', q5: '' },
        preTestResult: config.preTest || null,
        postTestResult: config.postTest || null,
        quizSubmitting: false,

        contractSigned: false,
        contractSignerName: config.userName || '',
        contractSignatureData: null,
        hasCanvasSignature: false,
        isDrawingSignature: false,

        savedBlueprints: config.savedBlueprints || [],
        disciplineLogs: config.disciplineLogs || [],
        disciplineSummary: config.disciplineSummary || {
            total_entries: 0,
            disciplined_entries: 0,
            compliance_rate_pct: 0,
            current_streak: 0,
            total_nominal_invested: 0,
            emotion_counts: { Tenang: 0, Cemas: 0, Serakah: 0, FOMO: 0 },
        },
        newLog: {
            log_date: new Date().toISOString().slice(0, 10),
            nominal_invested: 1500000,
            target_asset_class: 'INDEX_STOCK',
            disciplined_status: true,
            emotional_state: 'Tenang',
            reflection_note: '',
        },
        savingBlueprint: false,
        savingLog: false,
        toastMessage: '',
        toastType: 'success',

        init() {
            const initialCagr = this.allocationProfile.weightedCagr;
            this.expectedReturnPct = initialCagr;
            this.reverseReturnPct = initialCagr;
            this.productiveReturnPct = this.assetBenchmarks.INDEX_STOCK;

            this.restoreDraft();

            if (!this.contractSignerName && this.userName) {
                this.contractSignerName = this.userName;
            }

            if (typeof this.$cleanup === 'function') {
                this.$cleanup(() => {
                    destroyAllCharts();
                });
            }

            this.$watch('age', () => this.onProfileOrSimChange());
            this.$watch('burdenCategory', () => this.onProfileOrSimChange());
            this.$watch('purposeGoal', () => this.onProfileOrSimChange());
            this.$watch('hasHighInterestDebt', () => this.onProfileOrSimChange());
            this.$watch('hasStarterEmergency', () => this.onProfileOrSimChange());
            this.$watch('monthlyBudget', () => this.onProfileOrSimChange());
            this.$watch('horizonYears', () => this.onProfileOrSimChange());
            this.$watch('stepUpRatePct', () => this.onProfileOrSimChange());
            this.$watch('expectedReturnPct', () => this.onProfileOrSimChange());
            this.$watch('targetFutureValue', () => this.saveDraft());
            this.$watch('plannerMode', () => {
                this.$nextTick(() => this.renderForwardCompoundingChart());
            });
            this.$watch('activeModule', () => {
                this.$nextTick(() => {
                    this.renderAllCharts();
                    if (this.activeModule === 'komitmen') {
                        this.initSignatureCanvas();
                    }
                });
            });
            this.$watch('antiFomoTab', () => {
                this.$nextTick(() => this.renderAllCharts());
            });
            this.$watch('krisisTab', () => {
                this.$nextTick(() => this.renderAllCharts());
            });
            this.$watch('komitmenTab', () => {
                this.$nextTick(() => {
                    if (this.komitmenTab === 'kontrak') {
                        this.initSignatureCanvas();
                    }
                });
            });
            this.$watch('consumptiveAmount', () => this.renderAssetVsLiabilityChart());
            this.$watch('consumptiveYears', () => this.renderAssetVsLiabilityChart());
            this.$watch('depreciationRatePct', () => this.renderAssetVsLiabilityChart());
            this.$watch('productiveReturnPct', () => this.renderAssetVsLiabilityChart());
            this.$watch('disciplineHorizonYears', () => this.renderPatientVsHastyChart());
            this.$watch('disciplineMonthlyDca', () => this.renderPatientVsHastyChart());
            this.$watch('hastyLossAversionDragPct', () => this.renderPatientVsHastyChart());
            this.$watch('selectedCrisisIndex', () => this.renderCrisisChart());
            this.$watch('crisisStrategy', () => this.renderCrisisChart());
            this.$watch('crisisUseMyPortfolio', () => this.renderCrisisChart());

            this.$nextTick(() => {
                this.renderAllCharts();
                this.initSignatureCanvas();
            });
        },

        destroy() {
            destroyAllCharts();
        },

        onProfileOrSimChange() {
            this.saveDraft();
            if (this.activeModule === 'profil') {
                this.renderProfileChart();
            } else if (this.activeModule === 'kalkulator') {
                this.renderForwardCompoundingChart();
            }
        },

        setModule(moduleId) {
            this.activeModule = moduleId;
            this.$nextTick(() => {
                this.renderAllCharts();
                if (moduleId === 'komitmen') {
                    this.initSignatureCanvas();
                }
                document.getElementById('workspace-nav')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        },

        updateRawBudget(raw) {
            const parsed = parseDigits(raw);
            this.monthlyBudget = Math.min(1000000000, parsed);
        },

        normalizeBudget() {
            if (!this.monthlyBudget || this.monthlyBudget < 10000) {
                this.monthlyBudget = 100000;
            }
        },

        updateRawTarget(raw) {
            const parsed = parseDigits(raw);
            this.targetFutureValue = Math.min(1000000000000, parsed);
        },

        normalizeTarget() {
            if (!this.targetFutureValue || this.targetFutureValue < 1000000) {
                this.targetFutureValue = 100000000;
            }
        },

        updateRawConsumptive(raw) {
            const parsed = parseDigits(raw);
            this.consumptiveAmount = Math.min(500000000, parsed);
        },

        normalizeConsumptive() {
            if (!this.consumptiveAmount || this.consumptiveAmount < 500000) {
                this.consumptiveAmount = 1000000;
            }
        },

        updateRawDisciplineDca(raw) {
            const parsed = parseDigits(raw);
            this.disciplineMonthlyDca = Math.min(500000000, parsed);
        },

        normalizeDisciplineDca() {
            if (!this.disciplineMonthlyDca || this.disciplineMonthlyDca < 100000) {
                this.disciplineMonthlyDca = 500000;
            }
        },

        get heroAgePreview() {
            const presets = {
                '21': {
                    preset: 'genz',
                    badge: 'Menang Waktu • Runway 35 Tahun',
                    headline: 'Mulai Rp 500 rb/bulan sudah cukup menyalakan keajaiban bunga berbunga.',
                    equity: 75,
                    fixed: 20,
                    cash: 5,
                    cta: 'Gunakan Profil Usia 21 →',
                },
                '32': {
                    preset: 'sandwich',
                    badge: 'Sabuk Pengaman • Generasi Sandwich',
                    headline: 'Punya tanggungan keluarga? 67% aset aman menjaga arus kas tetap tenang.',
                    equity: 33,
                    fixed: 45,
                    cash: 22,
                    cta: 'Gunakan Profil Sandwich →',
                },
                '45': {
                    preset: 'latestarter',
                    badge: 'Belum Terlambat • Mode Proteksi 40+',
                    headline: 'Tidak ada kata terlambat. Porsi SBN & Step-Up menjaga modal aman & bertumbuh.',
                    equity: 32,
                    fixed: 48,
                    cash: 20,
                    cta: 'Simulasikan Usia 40+ →',
                },
            };
            return presets[this.heroAgeTab] || presets['21'];
        },

        startWithAgePreset(preset) {
            this.applyPersonaPreset(preset);
            this.setModule('profil');
        },

        get cashflowSummary() {
            const entries = Array.isArray(this.cashflowEntries) ? this.cashflowEntries : [];
            const totalIncome = entries
                .filter((e) => e.type === 'income')
                .reduce((sum, e) => sum + (Number(e.amount) || 0), 0);
            const totalExpense = entries
                .filter((e) => e.type === 'expense')
                .reduce((sum, e) => sum + (Number(e.amount) || 0), 0);
            const surplus = totalIncome - totalExpense;
            const savingRatePct = totalIncome > 0
                ? Number(Math.max(0, (surplus / totalIncome) * 100).toFixed(1))
                : 0;

            let statusTone = 'safe';
            let statusText = `Rasio tabungan sehat (${savingRatePct}%) siap dialokasikan ke aset investasi.`;
            if (entries.length === 0) {
                statusTone = 'neutral';
                statusText = 'Belum ada catatan. Mulai catat pemasukan dan pengeluaranmu di sebelah kiri.';
            } else if (surplus <= 0) {
                statusTone = 'danger';
                statusText = 'Pengeluaran melebihi atau menghabiskan pemasukan. Pangkas pos jajan sebelum berinvestasi.';
            } else if (savingRatePct < 20) {
                statusTone = 'warning';
                statusText = `Tersisa ${savingRatePct}% untuk ditabung. Coba tingkatkan bertahap menuju minimal 20%.`;
            }

            return {
                totalIncome,
                totalExpense,
                surplus,
                savingRatePct,
                statusTone,
                statusText,
            };
        },

        updateRawCashflowAmount(raw) {
            const parsed = parseDigits(raw);
            this.cashflowAmount = Math.min(1000000000, parsed);
        },

        normalizeCashflowAmount() {
            if (!this.cashflowAmount || this.cashflowAmount < 1000) {
                this.cashflowAmount = 10000;
            }
        },

        setCashflowPreset(type, title, amount) {
            this.cashflowType = type;
            this.cashflowTitle = title;
            this.cashflowAmount = amount;
        },

        addCashflowEntry() {
            const amount = Math.max(1000, Number(this.cashflowAmount) || 0);
            const fallbackTitle = this.cashflowType === 'income' ? 'Pemasukan Tambahan' : 'Pengeluaran Harian';
            const title = (this.cashflowTitle || '').trim() || fallbackTitle;

            this.cashflowEntries.unshift({
                id: Date.now() + Math.floor(Math.random() * 1000),
                type: this.cashflowType === 'income' ? 'income' : 'expense',
                title: title.slice(0, 60),
                amount,
                date: new Date().toISOString().slice(0, 10),
            });

            this.cashflowTitle = '';
            this.showCashflowAppreciation = true;
            this.saveDraft();
            this.showToast(
                this.cashflowType === 'income'
                    ? `Pemasukan ${formatIDR(amount)} dicatat.`
                    : `Pengeluaran ${formatIDR(amount)} dicatat.`
            );
        },

        removeCashflowEntry(id) {
            this.cashflowEntries = this.cashflowEntries.filter((e) => e.id !== id);
            this.saveDraft();
        },

        clearCashflowEntries() {
            this.cashflowEntries = [];
            this.saveDraft();
            this.showToast('Buku kas dikosongkan. Silakan catat dari awal.');
        },

        applyCashflowToInvestment() {
            if (this.cashflowSummary.surplus < 100000) {
                this.showToast('Pastikan sisa uang dingin minimal Rp 100.000 terlebih dahulu.', 'error');
                return;
            }
            this.monthlyBudget = Math.round(this.cashflowSummary.surplus);
            this.saveDraft();
            this.setModule('profil');
            this.showToast(`Sisa uang dingin ${formatIDR(this.monthlyBudget)} diterapkan ke Peta Investasi.`);
        },

        applyPersonaPreset(preset) {
            this.hasHighInterestDebt = false;
            this.hasStarterEmergency = true;

            if (preset === 'genz') {
                this.age = 21;
                this.burdenCategory = 0;
                this.purposeGoal = 'bebas_finansial';
                this.monthlyBudget = 500000;
                this.horizonYears = 35;
                this.stepUpRatePct = 10;
                this.targetFutureValue = 2500000000;
                this.blueprintLabel = 'Peta Gen Z — Memenangkan Waktu';
            } else if (preset === 'sandwich') {
                this.age = 32;
                this.burdenCategory = 2;
                this.purposeGoal = 'pensiun';
                this.monthlyBudget = 3000000;
                this.horizonYears = 24;
                this.stepUpRatePct = 6;
                this.targetFutureValue = 3500000000;
                this.blueprintLabel = 'Sabuk Pengaman Sandwich Generation';
            } else if (preset === 'latestarter') {
                this.age = 43;
                this.burdenCategory = 1;
                this.purposeGoal = 'pensiun';
                this.monthlyBudget = 6000000;
                this.horizonYears = 13;
                this.stepUpRatePct = 8;
                this.targetFutureValue = 2000000000;
                this.blueprintLabel = 'Strategi Catch-Up Usia 43 Tahun';
            }

            const syncedCagr = this.allocationProfile.weightedCagr;
            this.expectedReturnPct = syncedCagr;
            this.reverseReturnPct = syncedCagr;
            this.reverseYears = this.horizonYears;
            this.showToast('Profil contoh & bunga acuan profil berhasil diterapkan. Silakan ubah angka sesuai kondisimu.');
        },

        syncAllocationToCalculator() {
            const syncedCagr = this.allocationProfile.weightedCagr;
            const syncedHorizon = Math.max(5, Math.min(50, FORMAL_RETIREMENT_AGE - Math.min(50, this.age)));
            this.expectedReturnPct = syncedCagr;
            this.reverseReturnPct = syncedCagr;
            this.horizonYears = syncedHorizon;
            this.reverseYears = syncedHorizon;
            this.activeModule = 'kalkulator';
            this.showToast('Alokasi profil sudah diterapkan ke Kalkulator Masa Depan.');
            this.$nextTick(() => {
                this.renderForwardCompoundingChart();
                document.getElementById('workspace-nav')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        },

        get readinessStatus() {
            if (this.hasHighInterestDebt) {
                return {
                    tone: 'danger',
                    badge: 'Lampu Merah • Lunasi Utang Dulu',
                    message: 'Bunga utang (>15%/thn) lebih besar dari hasil saham. Fokus lunasi utang dulu.',
                };
            }
            if (!this.hasStarterEmergency) {
                return {
                    tone: 'warning',
                    badge: 'Lampu Kuning • Siapkan Dana Darurat',
                    message: 'Kumpulkan dana darurat 1–3 bulan di RDPU sebelum berinvestasi agresif.',
                };
            }
            return {
                tone: 'safe',
                badge: 'Lampu Hijau • Siap Berinvestasi',
                message: 'Pondasi keuangan aman untuk menjalankan pembagian keranjang aset berikut.',
            };
        },

        get purposeLabel() {
            const map = {
                pensiun: 'Dana Pensiun Mandiri',
                bebas_finansial: 'Kebebasan Finansial Dini',
                pendidikan: 'Dana Pendidikan Anak',
                rumah: 'Dana Rumah Pertama / Aset',
            };
            return map[this.purposeGoal] || 'Dana Pensiun Mandiri';
        },

        get assetBenchmarks() {
            const benchmarks = {
                RDPU: 5.15,
                SBN: 6.40,
                GOLD: 8.25,
                INDEX_STOCK: 11.50,
            };

            if (Array.isArray(this.assetClasses)) {
                for (const asset of this.assetClasses) {
                    if (asset && Object.prototype.hasOwnProperty.call(benchmarks, asset.code)) {
                        const parsed = Number(asset.default_benchmark_cagr);
                        if (!Number.isNaN(parsed) && parsed > 0) {
                            benchmarks[asset.code] = parsed;
                        }
                    }
                }
            }

            return benchmarks;
        },

        get debtVsInvestComparison() {
            const balance = Math.max(500000, Number(this.highInterestDebtBalance) || 15000000);
            const ratePct = Math.max(1, Math.min(100, Number(this.highInterestDebtRatePct) || 24));
            const monthlyBudget = Math.max(100000, Number(this.monthlyBudget) || 1500000);
            const sbnRate = this.assetBenchmarks.SBN || 6.4;

            const annualDebtCost = Math.round(balance * (ratePct / 100));
            const annualSafeInvest = Math.round(balance * (sbnRate / 100));
            const netGuaranteedSavings = Math.max(0, annualDebtCost - annualSafeInvest);
            const monthlyCashAlloc = Math.max(100000, Math.round(monthlyBudget * 0.8));
            const estimatedPayoffMonths = Math.max(1, Math.ceil(balance / monthlyCashAlloc));

            return {
                balance,
                ratePct,
                annualDebtCost,
                annualSafeInvest,
                netGuaranteedSavings,
                monthlyCashAlloc,
                estimatedPayoffMonths,
            };
        },

        get allocationProfile() {
            const age = Math.max(17, Math.min(65, Number(this.age) || 17));
            const burden = Number(this.burdenCategory) || 0;
            const budget = Math.max(10000, Number(this.monthlyBudget) || 10000);
            const catchUpMode = age >= 40;

            let cash = 10;
            let fixed = 25;
            let equity = 65;
            let modeLabel = '';
            let personaLabel = '';
            let emergencyMonths = 6;
            let rationale = '';

            if (this.hasHighInterestDebt) {
                cash = 80;
                fixed = 20;
                equity = 0;
                emergencyMonths = 6;
                modeLabel = 'Mode Prioritas Pelunasan Utang';
                personaLabel = 'Fokus Pemulihan Arus Kas';
                rationale = 'Karena masih ada utang konsumtif berbunga >15%/tahun, porsi saham ditahan ke 0%. Fokuskan 80% arus kas ke dana likuid untuk mempercepat pelunasan utang dan 20% cadangan aman, karena bunga utangmu lebih tinggi daripada rata-rata imbal hasil saham.';
            } else if (this.purposeGoal === 'rumah') {
                cash = this.hasStarterEmergency ? 35 : 50;
                fixed = this.hasStarterEmergency ? 45 : 35;
                equity = this.hasStarterEmergency ? 20 : 15;
                emergencyMonths = burden === 2 ? 12 : 6;
                modeLabel = 'Proteksi DP Rumah (Horison Pendek 3–5 Thn)';
                personaLabel = 'Perencana Pembelian Aset Rumah';
                rationale = 'Dana pembelian rumah dalam 3–5 tahun tidak boleh terpapar gejolak pasar saham secara dominan. Mayoritas dana (80%–85%) diamankan di RDPU dan SBN Ritel agar nilai DP tetap utuh saat dibutuhkan.';
            } else {
                if (burden === 2) {
                    if (catchUpMode) {
                        cash = 25;
                        fixed = 45;
                        equity = 30;
                        modeLabel = 'Sabuk Pengaman + Catch-Up';
                        rationale = 'Karena menopang dua generasi sekaligus menjelang pensiun, 70% uang ditempatkan di keranjang aman (RDPU & SBN) agar tidak terganggu kebutuhan mendadak keluarga, sementara 30% di saham dividen stabil.';
                    } else {
                        cash = 22;
                        fixed = 45;
                        equity = 33;
                        modeLabel = 'Sabuk Pengaman Sandwich';
                        rationale = 'Kewajiban anak dan orang tua membuatmu butuh bantalan tunai 22% dan SBN 45% supaya tidak terpaksa menjual aset saham saat ada pengeluaran darurat keluarga.';
                    }
                    emergencyMonths = 12;
                    personaLabel = 'Sandwich Generation';
                } else if (catchUpMode) {
                    if (burden === 1) {
                        cash = 20;
                        fixed = 48;
                        equity = 32;
                        emergencyMonths = 9;
                    } else {
                        cash = 15;
                        fixed = 47;
                        equity = 38;
                        emergencyMonths = 6;
                    }
                    modeLabel = 'Mode Kejar Target Aman (40+)';
                    rationale = 'Di usia 40+ tahun, waktu pemulihan jika pasar turun lebih singkat. Strategi mengutamakan perlindungan modal (62%–68% di RDPU & SBN) dan mengejar target lewat kenaikan tabungan rutin, bukan spekulasi.';
                    personaLabel = 'Pekerja Usia Matang';
                } else if (age <= 25) {
                    if (burden === 1) {
                        cash = 10;
                        fixed = 20;
                        equity = 70;
                        emergencyMonths = 6;
                    } else {
                        cash = 5;
                        fixed = 20;
                        equity = 75;
                        emergencyMonths = 4;
                    }
                    modeLabel = 'Memenangkan Waktu (Usia Muda)';
                    rationale = 'Dengan waktu 30+ tahun sebelum usia pensiun 59, kamu punya keunggulan terbesar. Porsi ekuitas 70%–75% memaksimalkan pertumbuhan jangka panjang tanpa khawatir gejolak jangka pendek.';
                    personaLabel = 'Usia Muda (17–25 Tahun)';
                } else {
                    if (burden === 1) {
                        cash = 15;
                        fixed = 35;
                        equity = 50;
                        emergencyMonths = 8;
                        modeLabel = 'Seimbang Keluarga Muda';
                        rationale = 'Porsi seimbang 50% aset pertumbuhan dan 50% aset aman membantu menjaga kebutuhan rumah tangga sambil tetap membangun dana masa depan.';
                    } else {
                        cash = 10;
                        fixed = 25;
                        equity = 65;
                        emergencyMonths = 6;
                        modeLabel = 'Pertumbuhan Terukur';
                        rationale = 'Arus kas yang masih longgar memungkinkan porsi pertumbuhan 65% pada reksa dana indeks atau saham sehat, ditopang 35% cadangan aman.';
                    }
                    personaLabel = 'Usia Produktif (26–39 Tahun)';
                }

                if (this.purposeGoal === 'pendidikan' && equity > 45) {
                    const shift = equity - 45;
                    equity = 45;
                    fixed += shift;
                    modeLabel += ' • Dana Pendidikan';
                    rationale += ' Porsi ekuitas dibatasi maksimal 45% agar dana pendidikan anak tetap terjaga oleh SBN Ritel.';
                }

                if (!this.hasStarterEmergency && cash < 25) {
                    const needed = Math.min(20, 25 - cash);
                    const fromEquity = Math.min(equity, needed);
                    cash += fromEquity;
                    equity -= fromEquity;
                    modeLabel = 'Bangun Dana Darurat Awal';
                    rationale += ' Karena dana darurat dasar 1–3 bulan belum terkumpul, porsi pasar uang (RDPU) diperbesar terlebih dahulu.';
                }
            }

            let burdenFactor = burden === 0 ? 1.0 : burden === 1 ? 0.78 : 0.60;
            if (this.hasHighInterestDebt) {
                burdenFactor *= 0.55;
            }
            const budgetScore = Math.min(1.0, Math.log10(Math.max(100000, budget) / 100000 + 1) / 2.2);
            const flexibilityRatio = Number(((burdenFactor * 60) + (budgetScore * 40)).toFixed(1));
            const bench = this.assetBenchmarks;
            const weightedCagr = Number((((cash / 100) * bench.RDPU) + ((fixed / 100) * bench.SBN) + ((equity / 100) * bench.INDEX_STOCK)).toFixed(2));

            return {
                cashPct: cash,
                fixedPct: fixed,
                equityPct: equity,
                cashNominal: Math.round((budget * cash) / 100),
                fixedNominal: Math.round((budget * fixed) / 100),
                equityNominal: Math.round((budget * equity) / 100),
                catchUpMode,
                debtPriorityMode: this.hasHighInterestDebt,
                modeLabel,
                personaLabel,
                flexibilityRatio,
                emergencyMonths,
                weightedCagr,
                rationale,
            };
        },

        get forwardSimulation() {
            const years = Math.max(1, Math.min(50, Number(this.horizonYears) || 25));
            const baseMonthly = Math.max(10000, Number(this.monthlyBudget) || 1000000);
            const stepUp = Math.max(0, Math.min(15, Number(this.stepUpRatePct) || 0)) / 100;
            const annualReturn = Math.max(0, Math.min(50, Number(this.expectedReturnPct) || 0)) / 100;
            const monthlyRate = Math.pow(1 + annualReturn, 1 / 12) - 1;
            const targetGoal = Math.max(1000000, Number(this.targetFutureValue) || 3000000000);
            const currentAge = Math.max(17, Math.min(65, Number(this.age) || 24));

            const labels = [];
            const principalSeries = [];
            const nominalSeries = [];
            const realSeries = [];

            let cumulativePrincipal = 0;
            let nominalBalance = 0;
            let yearsToFinancialFreedom = null;

            for (let y = 0; y <= years; y++) {
                labels.push(`Thn ${y}`);
                if (y === 0) {
                    principalSeries.push(0);
                    nominalSeries.push(0);
                    realSeries.push(0);
                    continue;
                }

                const yearlyMonthlyDeposit = baseMonthly * Math.pow(1 + stepUp, y - 1);
                for (let m = 0; m < 12; m++) {
                    cumulativePrincipal += yearlyMonthlyDeposit;
                    nominalBalance = (nominalBalance + yearlyMonthlyDeposit) * (1 + monthlyRate);
                }

                const realPurchasingPower = nominalBalance / Math.pow(1 + INFLATION_ANNUAL, y);

                principalSeries.push(Math.round(cumulativePrincipal));
                nominalSeries.push(Math.round(nominalBalance));
                realSeries.push(Math.round(realPurchasingPower));

                if (yearsToFinancialFreedom === null && nominalBalance >= targetGoal) {
                    yearsToFinancialFreedom = y;
                }
            }

            const finalNominal = nominalSeries[nominalSeries.length - 1] || 0;
            const finalPrincipal = principalSeries[principalSeries.length - 1] || 0;
            const finalReal = realSeries[realSeries.length - 1] || 0;
            const freedomAge = yearsToFinancialFreedom !== null ? currentAge + yearsToFinancialFreedom : null;
            const yearsEarlier = freedomAge !== null ? FORMAL_RETIREMENT_AGE - freedomAge : null;

            const delayedYears = Math.max(1, years - 5);
            let delayedBalance = 0;
            for (let y = 1; y <= delayedYears; y++) {
                const yearlyMonthlyDeposit = baseMonthly * Math.pow(1 + stepUp, y - 1);
                for (let m = 0; m < 12; m++) {
                    delayedBalance = (delayedBalance + yearlyMonthlyDeposit) * (1 + monthlyRate);
                }
            }
            const costOfWaiting5Y = years > 5 ? Math.max(0, finalNominal - Math.round(delayedBalance)) : 0;
            const safeMonthlyIncomeNominal = Math.round((finalNominal * 0.04) / 12);
            const safeMonthlyIncomeReal = Math.round((finalReal * 0.04) / 12);

            const simulateEndBalance = (pct) => {
                const r = Math.max(0.01, Math.min(0.4, pct / 100));
                const mr = Math.pow(1 + r, 1 / 12) - 1;
                let bal = 0;
                for (let y = 1; y <= years; y++) {
                    const dep = baseMonthly * Math.pow(1 + stepUp, y - 1);
                    for (let m = 0; m < 12; m++) {
                        bal = (bal + dep) * (1 + mr);
                    }
                }
                return Math.round(bal);
            };

            const conservativePct = Math.max(2.0, Number((this.expectedReturnPct - 2.0).toFixed(1)));
            const optimisticPct = Math.min(25.0, Number((this.expectedReturnPct + 1.5).toFixed(1)));
            const conservativeNominal = simulateEndBalance(conservativePct);
            const optimisticNominal = simulateEndBalance(optimisticPct);

            return {
                labels,
                principalSeries,
                nominalSeries,
                realSeries,
                finalNominal,
                finalPrincipal,
                finalReal,
                conservativePct,
                optimisticPct,
                conservativeNominal,
                optimisticNominal,
                delayedNominal5Y: years > 5 ? Math.round(delayedBalance) : finalNominal,
                costOfWaiting5Y,
                safeMonthlyIncomeNominal,
                safeMonthlyIncomeReal,
                yearsToFinancialFreedom,
                freedomAge,
                yearsEarlier,
                beatsRetirementAge: freedomAge !== null && freedomAge <= FORMAL_RETIREMENT_AGE,
                multiplier: finalPrincipal > 0 ? (finalNominal / finalPrincipal).toFixed(1).replace('.', ',') : '1,0',
            };
        },

        get forwardInsightText() {
            const sim = this.forwardSimulation;
            const targetNote = sim.freedomAge !== null
                ? (sim.yearsEarlier > 0 ? `Tercapai usia ${sim.freedomAge} thn (${sim.yearsEarlier} thn sebelum pensiun 59).` : `Tercapai di usia ${sim.freedomAge} thn.`)
                : `Target ${formatCompactIDR(this.targetFutureValue)} belum tercapai dalam ${this.horizonYears} thn.`;

            return `Modal ${formatCompactIDR(sim.finalPrincipal)} tumbuh menjadi ${formatCompactIDR(sim.finalNominal)} (daya beli ${formatCompactIDR(sim.finalReal)} hari ini). ${targetNote}`;
        },

        get reverseGoalResult() {
            const target = Math.max(1000000, Number(this.targetFutureValue) || 3000000000);
            const years = Math.max(1, Math.min(50, Number(this.reverseYears) || 20));
            const bench = this.assetBenchmarks;
            const annualReturn = Math.max(0.5, Math.min(40, Number(this.reverseReturnPct) || bench.INDEX_STOCK)) / 100;
            const monthlyRate = Math.pow(1 + annualReturn, 1 / 12) - 1;
            const months = years * 12;

            const factor = (Math.pow(1 + monthlyRate, months) - 1) / monthlyRate;
            const requiredMonthly = factor > 0 ? target / factor : target / months;
            const requiredDaily = requiredMonthly / 30;
            const totalPrincipal = requiredMonthly * months;
            const totalInterest = Math.max(0, target - totalPrincipal);

            const principalSharePct = target > 0 ? Number(((totalPrincipal / target) * 100).toFixed(1)) : 100;
            const interestShareNum = Number((100 - Math.min(100, principalSharePct)).toFixed(1));

            const delayedMonths = Math.max(12, (years - 5) * 12);
            const delayedFactor = (Math.pow(1 + monthlyRate, delayedMonths) - 1) / monthlyRate;
            const requiredMonthlyDelayed5Y = years > 5 && delayedFactor > 0 ? Math.round(target / delayedFactor) : Math.round(requiredMonthly);

            return {
                requiredMonthly: Math.round(requiredMonthly),
                requiredMonthlyDelayed5Y,
                requiredDaily: Math.round(requiredDaily),
                totalPrincipal: Math.round(totalPrincipal),
                totalInterest: Math.round(totalInterest),
                principalSharePct: Math.min(100, principalSharePct),
                interestShareNum,
                interestSharePct: target > 0 ? ((totalInterest / target) * 100).toFixed(1).replace('.', ',') : '0,0',
            };
        },

        get reverseInsightText() {
            const rev = this.reverseGoalResult;
            return `Butuh ${formatIDR(rev.requiredMonthly)}/bulan (${formatIDR(rev.requiredDaily)}/hari) selama ${this.reverseYears} tahun. ${rev.interestSharePct}% hasil akhirnya datang dari bunga berbunga.`;
        },

        get latteFactorResult() {
            const daily = Math.max(5000, Number(this.dailyCoffeeSpend) || 35000);
            const monthly = daily * 30;
            const annualRate = (this.assetBenchmarks.INDEX_STOCK || 11.5) / 100;
            const monthlyRate = Math.pow(1 + annualRate, 1 / 12) - 1;

            const calcFv = (yrs) => {
                const months = yrs * 12;
                return Math.round(monthly * ((Math.pow(1 + monthlyRate, months) - 1) / monthlyRate));
            };

            return {
                monthly,
                fv10: calcFv(10),
                fv20: calcFv(20),
                fv30: calcFv(30),
                principal30: monthly * 12 * 30,
            };
        },

        get realityCheck() {
            const r = Number(this.expectedReturnPct) || 0;
            if (r > 15) {
                return {
                    status: 'danger',
                    zoneLabel: 'Peringatan Ekspektasi Tidak Wajar (>15%/tahun)',
                    message: `Target ${r.toFixed(1).replace('.', ',')}%/tahun melampaui rata-rata historis saham unggulan Indonesia (10,5%–12,5%). Hati-hati terhadap iming-iming investasi berisiko ekstrem atau penipuan.`,
                };
            }
            if (r > 12.5) {
                return {
                    status: 'warning',
                    zoneLabel: 'Target Agresif (12,6%–15%/tahun)',
                    message: `Asumsi ${r.toFixed(1).replace('.', ',')}%/tahun cukup tinggi dan memerlukan kesabaran ekstra menghadapi naik-turun harga pasar selama belasan tahun.`,
                };
            }
            return {
                status: 'safe',
                zoneLabel: 'Zona Sehat & Realistis (Sesuai Data 20 Tahun BEI)',
                message: `Target ${r.toFixed(1).replace('.', ',')}%/tahun masuk akal dan selaras dengan rekam jejak historis Pasar Uang, SBN Ritel, Emas, atau Reksa Dana Indeks.`,
            };
        },

        get assetVsLiability() {
            const amount = Math.max(500000, Number(this.consumptiveAmount) || 20000000);
            const years = Number(this.consumptiveYears) === 5 ? 5 : 20;
            const dep = Math.max(0, Math.min(60, Number(this.depreciationRatePct) || 20)) / 100;
            const prod = Math.max(0, Math.min(25, Number(this.productiveReturnPct) || this.assetBenchmarks.INDEX_STOCK)) / 100;

            const labels = [];
            const liabilitySeries = [];
            const assetSeries = [];

            const step = years === 20 ? 4 : 1;
            for (let y = 0; y <= years; y += step) {
                labels.push(`Thn ${y}`);
                liabilitySeries.push(Math.round(amount * Math.pow(1 - dep, y)));
                assetSeries.push(Math.round(amount * Math.pow(1 + prod, y)));
            }

            const endLiability = liabilitySeries[liabilitySeries.length - 1];
            const endAsset = assetSeries[assetSeries.length - 1];

            return {
                years,
                labels,
                liabilitySeries,
                assetSeries,
                endLiability,
                endAsset,
                wealthGap: endAsset - endLiability,
            };
        },

        get assetVsLiabilityInsightText() {
            const sim = this.assetVsLiability;
            return `Nilai ${this.consumptiveName} tersisa ${formatCompactIDR(sim.endLiability)} dalam ${sim.years} tahun, sedangkan jika diinvestasikan menjadi ${formatCompactIDR(sim.endAsset)} (selisih ${formatCompactIDR(sim.wealthGap)}).`;
        },

        get marginOfSafetyResult() {
            const fair = Math.max(1, Number(this.mosFairValue) || 1);
            const buy = Math.max(1, Number(this.mosBuyPrice) || 1);
            const downside = Math.max(1, Number(this.mosDownsidePrice) || 1);

            const mosPct = ((fair - buy) / fair) * 100;
            const upsideValue = fair - buy;
            const downsideRisk = Math.max(0, buy - downside);
            const rrRatio = downsideRisk > 0 ? upsideValue / downsideRisk : (upsideValue > 0 ? 9.9 : 0);

            let verdict = 'Kemahalan (Overvalued) — Rawan Menjadi Exit Liquidity Pembeli Puncak';
            let verdictTone = 'danger';
            if (mosPct >= 30) {
                verdict = 'Zona Aman (Diskon >=30%) — Harga Beli Jauh di Bawah Nilai Asli Bisnis';
                verdictTone = 'safe';
            } else if (mosPct >= 15) {
                verdict = 'Cukup Wajar (Diskon 15%–29%) — Bisa Dicicil Bertahap Sambil Pantau Kinerja';
                verdictTone = 'warning';
            }

            return {
                mosPct: Number(mosPct.toFixed(1)),
                upsidePct: Number((((fair - buy) / buy) * 100).toFixed(1)),
                downsidePct: Number((((buy - downside) / buy) * 100).toFixed(1)),
                rrRatio: Number(rrRatio.toFixed(2)),
                verdict,
                verdictTone,
            };
        },

        get fcaTrapCases() {
            return this.valuationCases.filter((c) => c.case_type === 'FCA_TRAP');
        },

        get valueCompounderCases() {
            return this.valuationCases.filter((c) => c.case_type === 'VALUE_COMPOUNDER');
        },

        get activeCaseComparison() {
            const traps = this.fcaTrapCases;
            const compounders = this.valueCompounderCases;
            const idx = Math.max(0, Math.min(this.selectedCasePair, Math.min(traps.length, compounders.length) - 1));
            return {
                trap: traps[idx] || null,
                compounder: compounders[idx] || null,
            };
        },

        get estimatedFairValue() {
            const eps = Math.max(1, Number(this.estEps) || 0);
            const per = Math.max(1, Number(this.estFairPer) || 1);
            return Math.round(eps * per);
        },

        applyEstimatedFairValue() {
            this.mosFairValue = this.estimatedFairValue;
            this.showToast(`Estimasi nilai wajar ${formatIDR(this.estimatedFairValue)} diterapkan ke Uji Harga Wajar.`);
        },

        loadCaseIntoMos(item) {
            if (!item) return;
            this.mosFairValue = Number(item.fair_value_estimate);
            this.mosBuyPrice = Number(item.market_price_peak);
            this.mosDownsidePrice = item.case_type === 'FCA_TRAP'
                ? Math.max(50, Math.round(Number(item.fair_value_estimate) * 0.6))
                : Math.round(Number(item.market_price_peak) * 0.85);
            this.showToast('Angka studi kasus telah dimasukkan ke Uji Harga Wajar di atas.');
        },

        get redFlagResult() {
            const rawPct = Math.max(0, Number(this.redFlagReturnPct) || 0);
            let monthlyEquivalent = rawPct;
            if (this.redFlagPeriod === 'daily') monthlyEquivalent = rawPct * 22;
            else if (this.redFlagPeriod === 'weekly') monthlyEquivalent = rawPct * 4.33;
            else if (this.redFlagPeriod === 'yearly') monthlyEquivalent = rawPct / 12;

            const annualCompoundPct = (Math.pow(1 + (monthlyEquivalent / 100), 12) - 1) * 100;
            const hasScamChannelFlag = this.redFlagTelegramGroup || this.redFlagNoOjkLicense;
            const isPonziAlert = (monthlyEquivalent > 1.0 && this.redFlagGuaranteed)
                || monthlyEquivalent > 2.5
                || this.redFlagReferralBonus
                || (this.redFlagTelegramGroup && this.redFlagNoOjkLicense);

            let level = 'Wajar / Masuk Akal';
            let status = 'safe';
            let detail = 'Masih sejalan dengan instrumen resmi (Deposito, SBN, Reksa Dana). Pastikan izin OJK sebelum transaksi.';

            if (isPonziAlert) {
                level = 'Bahaya / Indikasi Kuat Penipuan';
                status = 'danger';
                detail = hasScamChannelFlag
                    ? `Tanda bahaya tinggi: tawaran tanpa izin resmi / jalur titip dana grup chat adalah ciri khas penipuan investasi (setara ${monthlyEquivalent.toFixed(1).replace('.', ',')}%/bln). Hindari transfer uang.`
                    : `Janji ${monthlyEquivalent.toFixed(1).replace('.', ',')}%/bln (~${annualCompoundPct.toFixed(0)}%/thn) tidak realistis secara ekonomi dan berisiko tinggi skema gali lubang tutup lubang.`;
            } else if (monthlyEquivalent > 1.0 || hasScamChannelFlag) {
                level = 'Waspada — Risiko Tinggi / Izin Belum Jelas';
                status = 'warning';
                detail = hasScamChannelFlag
                    ? 'Jangan pernah transfer ke rekening pribadi, grup sinyal Telegram/WA, atau platform yang izin OJK/Bappebtinya tidak dapat diverifikasi di Kontak OJK 157.'
                    : `Hasil >1%/bln (${monthlyEquivalent.toFixed(1).replace('.', ',')}%/bln) hanya mungkin dari aset berfluktuasi tinggi dan tidak pernah dijamin pasti cair.`;
            }

            return {
                monthlyEquivalent: Number(monthlyEquivalent.toFixed(2)),
                annualCompoundPct: Number(annualCompoundPct.toFixed(1)),
                isPonziAlert,
                level,
                status,
                detail,
            };
        },

        get patientVsHastyResult() {
            const years = Math.max(30, Math.min(50, Number(this.disciplineHorizonYears) || 35));
            const monthly = Math.max(100000, Number(this.disciplineMonthlyDca) || 2000000);
            const drag = Math.max(1, Math.min(10, Number(this.hastyLossAversionDragPct) || 4.5)) / 100;

            const labels = [];
            const patientSeries = [];
            const hastySeries = [];

            const patientAnnualNet = (this.assetBenchmarks.INDEX_STOCK || 11.5) / 100;
            const patientMonthlyRate = Math.pow(1 + patientAnnualNet, 1 / 12) - 1;
            const patientBuyFee = 0.0015;

            const hastyFeeDrag = 0.004 * 12;
            const hastyAnnualNet = Math.max(-0.08, patientAnnualNet - hastyFeeDrag - drag);
            const hastyMonthlyRate = Math.pow(1 + hastyAnnualNet, 1 / 12) - 1;

            let pBal = 0;
            let hBal = 0;

            for (let y = 0; y <= years; y++) {
                labels.push(`Thn ${y}`);
                if (y === 0) {
                    patientSeries.push(0);
                    hastySeries.push(0);
                    continue;
                }
                for (let m = 0; m < 12; m++) {
                    pBal = (pBal + monthly * (1 - patientBuyFee)) * (1 + patientMonthlyRate);
                    hBal = (hBal + monthly * (1 - 0.0015)) * (1 + hastyMonthlyRate);
                }
                patientSeries.push(Math.round(pBal));
                hastySeries.push(Math.round(hBal));
            }

            const endPatient = patientSeries[patientSeries.length - 1];
            const endHasty = hastySeries[hastySeries.length - 1];
            const totalDisetor = monthly * 12 * years;

            return {
                labels,
                patientSeries,
                hastySeries,
                endPatient,
                endHasty,
                totalDisetor,
                wealthDifference: Math.max(0, endPatient - endHasty),
            };
        },

        get patientVsHastyInsightText() {
            const sim = this.patientVsHastyResult;
            return `Investor sabar meraih ${formatCompactIDR(sim.endPatient)} vs. trader tergesa-gesa ${formatCompactIDR(sim.endHasty)} — selisih ${formatCompactIDR(sim.wealthDifference)} akibat fee & panik.`;
        },

        chooseCrisisReaction(strategy) {
            this.crisisStrategy = strategy;
            this.crisisChoiceMade = true;
            this.$nextTick(() => this.renderCrisisChart());
        },

        selectCrisisPeriod(idx) {
            this.selectedCrisisIndex = idx;
            this.crisisChoiceMade = false;
        },

        get emotionalAuditStats() {
            const counts = this.disciplineSummary.emotion_counts || { Tenang: 0, Cemas: 0, Serakah: 0, FOMO: 0 };
            const total = Object.values(counts).reduce((sum, v) => sum + (Number(v) || 0), 0);
            const pct = (key) => (total > 0 ? Number((((Number(counts[key]) || 0) / total) * 100).toFixed(1)) : 0);
            return {
                total,
                counts,
                tenangPct: pct('Tenang'),
                cemasPct: pct('Cemas'),
                serakahPct: pct('Serakah'),
                fomoPct: pct('FOMO'),
            };
        },

        get activeCrisis() {
            return this.historicalCrises[this.selectedCrisisIndex] || this.historicalCrises[0] || null;
        },

        get crisisSimulation() {
            const crisis = this.activeCrisis;
            if (!crisis || !crisis.context_data) {
                return {
                    labels: [],
                    dcaPortfolio: [],
                    panicPortfolio: [],
                    pureEquityDcaPortfolio: [],
                    endDca: 0,
                    endPanic: 0,
                    endPureEquity: 0,
                    totalCost: 0,
                    recoveryAlpha: 0,
                    portfolioMaxDropPct: 0,
                    ihsgMaxDropPct: 0,
                    defensivePct: 0,
                    equityPct: 100,
                };
            }

            const labels = crisis.context_data.labels || [];
            const points = crisis.context_data.index_points || [];
            const bottomIdx = Number(crisis.context_data.bottom_index_pos ?? 3);

            const periodicDca = this.crisisUseMyPortfolio
                ? Math.max(100000, Number(this.monthlyBudget) || 1500000) * 3
                : 2500000;
            const initialCapital = this.crisisUseMyPortfolio
                ? Math.max(1000000, (Number(this.monthlyBudget) || 1500000) * 12)
                : 20000000;

            const profile = this.allocationProfile;
            const equityShare = this.crisisUseMyPortfolio ? (profile.equityPct / 100) : 1.0;
            const cashShare = this.crisisUseMyPortfolio ? (profile.cashPct / 100) : 0.0;
            const fixedShare = this.crisisUseMyPortfolio ? (profile.fixedPct / 100) : 0.0;
            const defensiveShare = Math.max(0, 1 - equityShare);

            const bench = this.assetBenchmarks;
            const defensiveAnnualRate = defensiveShare > 0
                ? (((cashShare * bench.RDPU) + (fixedShare * bench.SBN)) / defensiveShare) / 100
                : 0.058;
            const defensiveStepRate = Math.pow(1 + defensiveAnnualRate, 1 / 4) - 1;

            const dcaPortfolio = [];
            const pureEquityDcaPortfolio = [];
            const panicPortfolio = [];

            let eqUnits = (initialCapital * equityShare) / (points[0] || 100);
            let defBalance = initialCapital * defensiveShare;
            let pureEqUnits = initialCapital / (points[0] || 100);

            let panicEqUnits = (initialCapital * equityShare) / (points[0] || 100);
            let panicDefBalance = initialCapital * defensiveShare;
            let panicLockedCash = null;
            let totalCost = initialCapital;

            let maxDrawdownFromCostPct = 0;

            points.forEach((idxPrice, i) => {
                if (i > 0) {
                    totalCost += periodicDca;
                    defBalance = (defBalance * (1 + defensiveStepRate)) + (periodicDca * defensiveShare);
                    eqUnits += (periodicDca * equityShare) / idxPrice;
                    pureEqUnits += periodicDca / idxPrice;

                    if (panicLockedCash === null) {
                        if (i >= bottomIdx) {
                            panicLockedCash = (panicEqUnits * idxPrice) + (panicDefBalance * (1 + defensiveStepRate)) + periodicDca;
                        } else {
                            panicDefBalance = (panicDefBalance * (1 + defensiveStepRate)) + (periodicDca * defensiveShare);
                            panicEqUnits += (periodicDca * equityShare) / idxPrice;
                        }
                    } else {
                        panicLockedCash = (panicLockedCash * (1 + (bench.RDPU / 400))) + periodicDca;
                    }
                }

                const currentVal = Math.round((eqUnits * idxPrice) + defBalance);
                dcaPortfolio.push(currentVal);
                pureEquityDcaPortfolio.push(Math.round(pureEqUnits * idxPrice));
                panicPortfolio.push(
                    panicLockedCash !== null
                        ? Math.round(panicLockedCash)
                        : Math.round((panicEqUnits * idxPrice) + panicDefBalance)
                );

                if (totalCost > 0) {
                    const drawdownVsCost = ((totalCost - currentVal) / totalCost) * 100;
                    if (drawdownVsCost > maxDrawdownFromCostPct) {
                        maxDrawdownFromCostPct = drawdownVsCost;
                    }
                }
            });

            const endDca = dcaPortfolio[dcaPortfolio.length - 1] || 0;
            const endPureEquity = pureEquityDcaPortfolio[pureEquityDcaPortfolio.length - 1] || 0;
            const endPanic = panicPortfolio[panicPortfolio.length - 1] || 0;

            return {
                labels,
                indexPoints: points,
                dcaPortfolio,
                pureEquityDcaPortfolio,
                panicPortfolio,
                endDca,
                endPureEquity,
                endPanic,
                totalCost,
                recoveryAlpha: endDca - endPanic,
                portfolioMaxDropPct: Number(maxDrawdownFromCostPct.toFixed(1)),
                ihsgMaxDropPct: Number(crisis.ihsg_max_drawdown_pct || 0),
                defensivePct: Math.round(defensiveShare * 100),
                equityPct: Math.round(equityShare * 100),
            };
        },

        get crisisInsightText() {
            const crisis = this.activeCrisis;
            const sim = this.crisisSimulation;
            if (!crisis) return '';
            if (this.crisisUseMyPortfolio && sim.defensivePct > 0) {
                return `Krisis ${crisis.period_year}: IHSG anjlok -${sim.ihsgMaxDropPct}%, tetapi karena portofoliomu punya ${sim.defensivePct}% bantalan RDPU & SBN, penurunan maksimal modalmu tertahan di ${sim.portfolioMaxDropPct > 0 ? '-' + sim.portfolioMaxDropPct + '%' : 'zona aman'} dan tumbuh menjadi ${formatIDR(sim.endDca)} vs panik jual ${formatIDR(sim.endPanic)}.`;
            }
            return `Krisis ${crisis.period_year} (-${crisis.ihsg_max_drawdown_pct}%): tetap DCA tumbuh menjadi ${formatIDR(sim.endDca)}, sedangkan panik jual hanya tersisa ${formatIDR(sim.endPanic)} (selisih ${formatIDR(sim.recoveryAlpha)}).`;
        },

        get mrMarketAdvice() {
            const mood = Number(this.mrMarketMood);
            if (mood <= -20) {
                return {
                    badge: 'Pasar Sedang Panik & Ketakutan',
                    tone: 'safe',
                    advice: 'Menurut Benjamin Graham, saat pasar panik, bisnis bagus ikut dijual dengan harga diskon. Tetap tenang, jangan ikut menjual, dan lanjutkan cicilan rutinmu.',
                };
            }
            if (mood >= 20) {
                return {
                    badge: 'Pasar Sedang Euforia Berlebihan',
                    tone: 'danger',
                    advice: 'Saat pasar terlalu optimistis, banyak saham gorengan dihargai jauh di atas nilai wajarnya. Jangan mengejar harga karena takut ketinggalan (FOMO).',
                };
            }
            return {
                badge: 'Pasar dalam Suasana Normal',
                tone: 'warning',
                advice: 'Terus jalankan rencana menabung rutin (DCA) setiap bulan sesuai keranjang alokasi profilmu tanpa terpengaruh berita harian.',
            };
        },

        get literacyDelta() {
            if (!this.preTestResult || !this.postTestResult) return null;
            return {
                scoreDiff: this.postTestResult.score_correct - this.preTestResult.score_correct,
                fomoReduction: this.preTestResult.fomo_bias_score - this.postTestResult.fomo_bias_score,
                logicGain: this.postTestResult.compounding_logic_score - this.preTestResult.compounding_logic_score,
            };
        },

        async submitQuiz(stage) {
            const answers = stage === 'PRE_TEST' ? this.preAnswers : this.postAnswers;
            const allAnswered = ['q1', 'q2', 'q3', 'q4', 'q5'].every((k) => Boolean(answers[k]));

            if (!allAnswered) {
                this.showToast('Harap pilih jawaban untuk kelima pertanyaan sebelum menilai.', 'error');
                return;
            }

            this.quizSubmitting = true;
            try {
                const res = await fetch(this.routes.literacySubmit, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                    },
                    body: JSON.stringify({ stage, answers }),
                });

                const data = await res.json();
                if (!res.ok) {
                    throw new Error(data.message || 'Gagal memproses jawaban.');
                }

                const payload = {
                    ...data.assessment,
                    breakdown: data.breakdown,
                };

                if (stage === 'PRE_TEST') {
                    this.preTestResult = payload;
                    this.showToast(`Skor awal tercatat: ${payload.score_correct} dari 5 benar.`);
                } else {
                    this.postTestResult = payload;
                    this.showToast(`Skor akhir tercatat: ${payload.score_correct} dari 5 benar.`);
                }
            } catch (err) {
                this.showToast(err.message || 'Terjadi kendala saat menyimpan evaluasi.', 'error');
            } finally {
                this.quizSubmitting = false;
            }
        },

        initSignatureCanvas() {
            const canvas = this.$refs.signaturePad;
            if (!canvas || canvas.dataset.initialized === 'true') return;
            canvas.dataset.initialized = 'true';

            const ctx = canvas.getContext('2d');
            ctx.strokeStyle = '#0F3D3E';
            ctx.lineWidth = 2.4;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';

            const getPos = (e) => {
                const rect = canvas.getBoundingClientRect();
                const touch = e.touches ? e.touches[0] : e;
                return {
                    x: ((touch.clientX - rect.left) / rect.width) * canvas.width,
                    y: ((touch.clientY - rect.top) / rect.height) * canvas.height,
                };
            };

            const startDraw = (e) => {
                this.isDrawingSignature = true;
                const pos = getPos(e);
                ctx.beginPath();
                ctx.moveTo(pos.x, pos.y);
            };

            const moveDraw = (e) => {
                if (!this.isDrawingSignature) return;
                if (e.cancelable) e.preventDefault();
                const pos = getPos(e);
                ctx.lineTo(pos.x, pos.y);
                ctx.stroke();
                this.hasCanvasSignature = true;
            };

            const endDraw = () => {
                this.isDrawingSignature = false;
            };

            canvas.addEventListener('mousedown', startDraw);
            canvas.addEventListener('mousemove', moveDraw);
            window.addEventListener('mouseup', endDraw);

            canvas.addEventListener('touchstart', startDraw, { passive: true });
            canvas.addEventListener('touchmove', moveDraw, { passive: false });
            canvas.addEventListener('touchend', endDraw);
        },

        clearSignatureCanvas() {
            const canvas = this.$refs.signaturePad;
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            this.hasCanvasSignature = false;
            this.contractSigned = false;
            this.contractSignatureData = null;
            try {
                sessionStorage.removeItem('the_compounding_signature_png');
            } catch (_) {
            }
        },

        signBehavioralContract() {
            if (!this.contractSignerName || this.contractSignerName.trim().length < 2) {
                this.showToast('Isi nama lengkapmu terlebih dahulu untuk mengesahkan komitmen.', 'error');
                return;
            }
            const canvas = this.$refs.signaturePad;
            if (canvas && this.hasCanvasSignature) {
                try {
                    const dataUrl = canvas.toDataURL('image/png');
                    if (dataUrl.startsWith('data:image/png;base64,')) {
                        this.contractSignatureData = dataUrl;
                        sessionStorage.setItem('the_compounding_signature_png', dataUrl);
                    }
                } catch (_) {
                }
            }
            this.contractSigned = true;
            this.saveDraft();
            this.showToast('Komitmen Anti-Panik berhasil disahkan dan siap dicetak di Blueprint A4.');
        },

        async saveBlueprintToServer() {
            if (!this.isAuthenticated) {
                this.showToast('Silakan masuk terlebih dahulu untuk menyimpan Peta Finansial ke akun.', 'error');
                return;
            }

            this.savingBlueprint = true;
            try {
                const res = await fetch(this.routes.blueprintsStore, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                    },
                    body: JSON.stringify({
                        blueprint_label: this.blueprintLabel,
                        profile_age: Number(this.age),
                        burden_category: Number(this.burdenCategory),
                        purpose_goal: this.purposeGoal,
                        has_high_interest_debt: Boolean(this.hasHighInterestDebt),
                        has_starter_emergency: Boolean(this.hasStarterEmergency),
                        monthly_budget: Number(this.monthlyBudget),
                        target_future_value: Number(this.targetFutureValue),
                        target_horizon_years: Number(this.horizonYears),
                        step_up_rate_pct: Number(this.stepUpRatePct),
                        expected_return_pct: Number(this.expectedReturnPct),
                        behavioral_contract_signed: Boolean(this.contractSigned),
                        contract_signer_name: this.contractSignerName,
                        contract_signature_data: this.contractSigned ? this.contractSignatureData : null,
                    }),
                });

                const data = await res.json();
                if (!res.ok) {
                    const firstErr = data.errors ? Object.values(data.errors)[0][0] : null;
                    throw new Error(firstErr || data.message || 'Gagal menyimpan blueprint.');
                }

                this.savedBlueprints.unshift(data.blueprint);
                this.showToast(data.message);
            } catch (err) {
                this.showToast(err.message || 'Terjadi kendala saat menyimpan blueprint.', 'error');
            } finally {
                this.savingBlueprint = false;
            }
        },

        async deleteBlueprint(id) {
            try {
                const url = `${this.routes.blueprintsBase}/${id}`;
                const res = await fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                    },
                });
                if (!res.ok) throw new Error('Gagal menghapus blueprint.');
                this.savedBlueprints = this.savedBlueprints.filter((b) => b.id !== id);
                this.showToast('Blueprint berhasil dihapus.');
            } catch (err) {
                this.showToast(err.message, 'error');
            }
        },

        async addDisciplineLog() {
            if (!this.isAuthenticated) {
                this.showToast('Silakan masuk terlebih dahulu untuk mencatat kebiasaan menabung.', 'error');
                return;
            }

            this.savingLog = true;
            try {
                const res = await fetch(this.routes.disciplineStore, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                    },
                    body: JSON.stringify(this.newLog),
                });

                const data = await res.json();
                if (!res.ok) {
                    const firstErr = data.errors ? Object.values(data.errors)[0][0] : null;
                    throw new Error(firstErr || data.message || 'Gagal menyimpan catatan.');
                }

                this.disciplineLogs.unshift(data.log);
                this.disciplineSummary = data.summary;
                this.newLog.reflection_note = '';
                this.showDisciplineAppreciation = true;
                this.showToast(data.message);
            } catch (err) {
                this.showToast(err.message || 'Terjadi kendala saat menyimpan catatan.', 'error');
            } finally {
                this.savingLog = false;
            }
        },

        async deleteDisciplineLog(id) {
            try {
                const url = `${this.routes.disciplineBase}/${id}`;
                const res = await fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                    },
                });
                const data = await res.json();
                if (!res.ok) throw new Error('Gagal menghapus catatan.');
                this.disciplineLogs = this.disciplineLogs.filter((l) => l.id !== id);
                this.disciplineSummary = data.summary;
                this.showToast('Catatan berhasil dihapus.');
            } catch (err) {
                this.showToast(err.message, 'error');
            }
        },

        get guestPrintUrl() {
            const params = new URLSearchParams({
                age: String(this.age),
                burden: String(this.burdenCategory),
                purpose: this.purposeGoal,
                has_debt: this.hasHighInterestDebt ? '1' : '0',
                has_emergency: this.hasStarterEmergency ? '1' : '0',
                monthly_budget: String(this.monthlyBudget),
                target_future_value: String(this.targetFutureValue),
                horizon: String(this.horizonYears),
                step_up: String(this.stepUpRatePct),
                expected_return: String(this.expectedReturnPct),
                signed: this.contractSigned ? '1' : '0',
                signer_name: this.contractSignerName || 'Investor Mandiri',
                label: this.blueprintLabel || 'Peta Finansial 1-Halaman',
            });
            return `${this.routes.blueprintPrint}?${params.toString()}`;
        },

        renderAllCharts() {
            if (this.activeModule === 'profil') {
                this.renderProfileChart();
            } else if (this.activeModule === 'kalkulator') {
                this.renderForwardCompoundingChart();
            } else if (this.activeModule === 'antifomo' && this.antiFomoTab === 'konsumtif') {
                this.renderAssetVsLiabilityChart();
            } else if (this.activeModule === 'krisis') {
                if (this.krisisTab === 'sabar') {
                    this.renderPatientVsHastyChart();
                } else if (this.krisisTab === 'mesinwaktu') {
                    this.renderCrisisChart();
                }
            }
        },

        renderProfileChart() {
            const canvas = this.$refs.profileChart;
            if (!canvas || this.activeModule !== 'profil') return;
            destroyChart('profile');

            const prof = this.allocationProfile;
            chartRegistry.set('profile', new Chart(canvas, {
                type: 'doughnut',
                data: {
                    labels: [
                        `Indeks / Saham (${prof.equityPct}%)`,
                        `SBN Ritel (${prof.fixedPct}%)`,
                        `RDPU / Kas (${prof.cashPct}%)`,
                    ],
                    datasets: [{
                        data: [prof.equityPct, prof.fixedPct, prof.cashPct],
                        backgroundColor: ['#0F3D3E', '#059669', '#94A3B8'],
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 4,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: { display: false },
                    },
                },
            }));
        },

        renderForwardCompoundingChart() {
            const canvas = this.$refs.forwardChart;
            if (!canvas || this.plannerMode !== 'forward') return;
            destroyChart('forward');

            const sim = this.forwardSimulation;
            chartRegistry.set('forward', new Chart(canvas, {
                type: 'line',
                data: {
                    labels: sim.labels,
                    datasets: [
                        {
                            label: 'Hasil Investasi (Nominal)',
                            data: sim.nominalSeries,
                            borderColor: '#059669',
                            backgroundColor: 'rgba(5, 150, 105, 0.08)',
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.25,
                            pointRadius: 0,
                            pointHoverRadius: 5,
                        },
                        {
                            label: 'Nilai Asli Setelah Inflasi (4,5%/thn)',
                            data: sim.realSeries,
                            borderColor: '#DC2626',
                            borderDash: [5, 4],
                            borderWidth: 2,
                            fill: false,
                            tension: 0.25,
                            pointRadius: 0,
                            pointHoverRadius: 5,
                        },
                        {
                            label: 'Uang Modal Sendiri',
                            data: sim.principalSeries,
                            borderColor: '#0F3D3E',
                            borderWidth: 2,
                            fill: false,
                            tension: 0.2,
                            pointRadius: 0,
                            pointHoverRadius: 5,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 12, padding: 16, font: { family: 'Plus Jakarta Sans', size: 12 } },
                        },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => `${ctx.dataset.label}: ${formatIDR(ctx.parsed.y)}`,
                            },
                        },
                    },
                    scales: {
                        y: {
                            ticks: {
                                callback: (val) => formatCompactIDR(val),
                                font: { family: 'Plus Jakarta Sans', size: 11 },
                            },
                            grid: { color: '#E2E8F0' },
                        },
                        x: {
                            ticks: { maxTicksLimit: 9, font: { family: 'Plus Jakarta Sans', size: 11 } },
                            grid: { display: false },
                        },
                    },
                },
            }));
        },

        renderAssetVsLiabilityChart() {
            const canvas = this.$refs.assetVsLiabilityChart;
            if (!canvas) return;
            destroyChart('assetVsLiability');

            const sim = this.assetVsLiability;
            chartRegistry.set('assetVsLiability', new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: sim.labels,
                    datasets: [
                        {
                            label: 'Jika Diinvestasikan (Aset Produktif)',
                            data: sim.assetSeries,
                            backgroundColor: '#059669',
                            borderRadius: 4,
                        },
                        {
                            label: 'Nilai Barang Konsumtif (Menyusut)',
                            data: sim.liabilitySeries,
                            backgroundColor: '#DC2626',
                            borderRadius: 4,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 12, padding: 16, font: { family: 'Plus Jakarta Sans', size: 12 } },
                        },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => `${ctx.dataset.label}: ${formatIDR(ctx.parsed.y)}`,
                            },
                        },
                    },
                    scales: {
                        y: {
                            ticks: { callback: (v) => formatCompactIDR(v), font: { family: 'Plus Jakarta Sans', size: 11 } },
                            grid: { color: '#E2E8F0' },
                        },
                        x: { grid: { display: false } },
                    },
                },
            }));
        },

        renderPatientVsHastyChart() {
            const canvas = this.$refs.patientVsHastyChart;
            if (!canvas) return;
            destroyChart('patientVsHasty');

            const sim = this.patientVsHastyResult;
            chartRegistry.set('patientVsHasty', new Chart(canvas, {
                type: 'line',
                data: {
                    labels: sim.labels,
                    datasets: [
                        {
                            label: 'Investor Sabar (Rutin & Minim Biaya)',
                            data: sim.patientSeries,
                            borderColor: '#059669',
                            backgroundColor: 'rgba(5, 150, 105, 0.08)',
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.25,
                            pointRadius: 0,
                        },
                        {
                            label: 'Trader Tergesa-gesa (Tergerus Fee & Panik)',
                            data: sim.hastySeries,
                            borderColor: '#DC2626',
                            borderWidth: 2,
                            borderDash: [5, 4],
                            fill: false,
                            tension: 0.25,
                            pointRadius: 0,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 12, padding: 16, font: { family: 'Plus Jakarta Sans', size: 12 } },
                        },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => `${ctx.dataset.label}: ${formatIDR(ctx.parsed.y)}`,
                            },
                        },
                    },
                    scales: {
                        y: {
                            ticks: { callback: (v) => formatCompactIDR(v), font: { family: 'Plus Jakarta Sans', size: 11 } },
                            grid: { color: '#E2E8F0' },
                        },
                        x: { ticks: { maxTicksLimit: 9 }, grid: { display: false } },
                    },
                },
            }));
        },

        renderCrisisChart() {
            const canvas = this.$refs.crisisChart;
            if (!canvas) return;
            destroyChart('crisis');

            const sim = this.crisisSimulation;
            const datasets = [
                {
                    label: this.crisisUseMyPortfolio ? `Portofolio Profilmu (${sim.equityPct}% Saham + ${sim.defensivePct}% Aman)` : 'Bertahan & Tetap Menabung (100% IHSG)',
                    data: sim.dcaPortfolio,
                    borderColor: '#059669',
                    backgroundColor: 'rgba(5, 150, 105, 0.08)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.25,
                },
            ];

            if (this.crisisUseMyPortfolio && sim.defensivePct > 0) {
                datasets.push({
                    label: 'Jika 100% Saham (Tanpa Bantalan SBN/RDPU)',
                    data: sim.pureEquityDcaPortfolio,
                    borderColor: '#64748B',
                    borderWidth: 1.75,
                    borderDash: [4, 4],
                    fill: false,
                    tension: 0.25,
                });
            }

            if (this.crisisStrategy === 'panic_sell') {
                datasets.push({
                    label: 'Panik Jual Saat Harga Jatuh',
                    data: sim.panicPortfolio,
                    borderColor: '#DC2626',
                    borderWidth: 2,
                    borderDash: [5, 4],
                    fill: false,
                    tension: 0.2,
                });
            }

            chartRegistry.set('crisis', new Chart(canvas, {
                type: 'line',
                data: {
                    labels: sim.labels,
                    datasets,
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 12, padding: 16, font: { family: 'Plus Jakarta Sans', size: 12 } },
                        },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => `${ctx.dataset.label}: ${formatIDR(ctx.parsed.y)}`,
                            },
                        },
                    },
                    scales: {
                        y: {
                            ticks: { callback: (v) => formatCompactIDR(v), font: { family: 'Plus Jakarta Sans', size: 11 } },
                            grid: { color: '#E2E8F0' },
                        },
                        x: { grid: { display: false } },
                    },
                },
            }));
        },

        get activeQuizQuestions() {
            return this.quizActiveTab === 'pre' ? this.preQuizQuestions : this.postQuizQuestions;
        },

        get activeQuizAnswers() {
            return this.quizActiveTab === 'pre' ? this.preAnswers : this.postAnswers;
        },

        get activeQuizResult() {
            return this.quizActiveTab === 'pre' ? this.preTestResult : this.postTestResult;
        },

        get currentQuizQuestion() {
            const list = this.activeQuizQuestions;
            return list[this.quizQuestionIdx] || list[0] || null;
        },

        get activeQuizAnsweredCount() {
            const ans = this.activeQuizAnswers;
            return ['q1', 'q2', 'q3', 'q4', 'q5'].filter((k) => Boolean(ans[k])).length;
        },

        switchQuizTab(tab) {
            this.quizActiveTab = tab;
            this.quizQuestionIdx = 0;
            this.quizShowAllReview = false;
        },

        selectQuizAnswer(questionId, optKey) {
            if (this.quizActiveTab === 'pre') {
                this.preAnswers[questionId] = optKey;
            } else {
                this.postAnswers[questionId] = optKey;
            }
        },

        getQuestionBreakdown(resultObj, questionId) {
            if (!resultObj || !Array.isArray(resultObj.breakdown)) return null;
            return resultObj.breakdown.find((item) => item.id === questionId) || null;
        },

        formatIDR(v) {
            return formatIDR(v);
        },

        formatThousands(v) {
            return formatThousands(v);
        },

        formatCompactIDR(v) {
            return formatCompactIDR(v);
        },

        showToast(msg, type = 'success') {
            this.toastMessage = msg;
            this.toastType = type;
            setTimeout(() => {
                if (this.toastMessage === msg) {
                    this.toastMessage = '';
                }
            }, 4500);
        },

        saveDraft() {
            try {
                const payload = {
                    age: this.age,
                    burdenCategory: this.burdenCategory,
                    purposeGoal: this.purposeGoal,
                    monthlyBudget: this.monthlyBudget,
                    horizonYears: this.horizonYears,
                    stepUpRatePct: this.stepUpRatePct,
                    expectedReturnPct: this.expectedReturnPct,
                    targetFutureValue: this.targetFutureValue,
                    blueprintLabel: this.blueprintLabel,
                    contractSigned: this.contractSigned,
                    contractSignerName: this.contractSignerName,
                    cashflowEntries: this.cashflowEntries,
                };
                localStorage.setItem(LOCAL_STATE_KEY, JSON.stringify(payload));
            } catch (_) {
            }
        },

        restoreDraft() {
            try {
                const raw = localStorage.getItem(LOCAL_STATE_KEY);
                if (!raw) return;
                const d = JSON.parse(raw);
                if (typeof d.age === 'number') this.age = d.age;
                if (typeof d.burdenCategory === 'number') this.burdenCategory = d.burdenCategory;
                if (typeof d.purposeGoal === 'string') this.purposeGoal = d.purposeGoal;
                if (typeof d.monthlyBudget === 'number') this.monthlyBudget = d.monthlyBudget;
                if (typeof d.horizonYears === 'number') this.horizonYears = d.horizonYears;
                if (typeof d.stepUpRatePct === 'number') this.stepUpRatePct = d.stepUpRatePct;
                if (typeof d.expectedReturnPct === 'number') this.expectedReturnPct = d.expectedReturnPct;
                if (typeof d.targetFutureValue === 'number') this.targetFutureValue = d.targetFutureValue;
                if (typeof d.blueprintLabel === 'string') this.blueprintLabel = d.blueprintLabel;
                if (typeof d.contractSigned === 'boolean') this.contractSigned = d.contractSigned;
                if (typeof d.contractSignerName === 'string' && d.contractSignerName) this.contractSignerName = d.contractSignerName;
                if (Array.isArray(d.cashflowEntries)) this.cashflowEntries = d.cashflowEntries;
            } catch (_) {
            }
        },
    };
}
