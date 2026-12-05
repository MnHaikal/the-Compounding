import Chart from 'chart.js/auto';

const chartRegistry = new Map();

const INFLATION_ANNUAL = 0.035;
const FORMAL_RETIREMENT_AGE = 56;
const LOCAL_STATE_KEY = 'the_compounding_draft_v2';

export function formatIDR(value) {
    const num = Number(value) || 0;
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(num);
}

export function formatCompactIDR(value) {
    const num = Number(value) || 0;
    const abs = Math.abs(num);
    if (abs >= 1_000_000_000_000) {
        return `Rp${(num / 1_000_000_000_000).toFixed(2)} T`;
    }
    if (abs >= 1_000_000_000) {
        return `Rp${(num / 1_000_000_000).toFixed(2)} M`;
    }
    if (abs >= 1_000_000) {
        return `Rp${(num / 1_000_000).toFixed(1)} Jt`;
    }
    if (abs >= 1_000) {
        return `Rp${(num / 1_000).toFixed(0)} Rb`;
    }
    return formatIDR(num);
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
        quizQuestions: config.quizQuestions || [],
        pojkDisclaimer: config.pojkDisclaimer || '',
        isAuthenticated: Boolean(config.isAuthenticated),
        userName: config.userName || '',
        routes: config.routes || {},

        activeStage: 'profiler',
        stages: [
            { id: 'pretest', step: '01', label: 'Diagnosis & Asesmen Awal' },
            { id: 'profiler', step: '02', label: 'Profiler Fase Kehidupan' },
            { id: 'compounding', step: '03', label: 'Simulasi Compounding' },
            { id: 'shield', step: '04', label: 'Perisai Valuasi & Krisis' },
            { id: 'commitment', step: '05', label: 'Komitmen & Blueprint A4' },
        ],

        age: 24,
        burdenCategory: 0,
        monthlyBudget: 1500000,
        blueprintLabel: 'Peta Kebebasan Finansial Pribadi',

        plannerMode: 'forward',
        horizonYears: 25,
        stepUpRatePct: 8,
        expectedReturnPct: 11.5,
        targetFutureValue: 3000000000,
        reverseYears: 20,
        reverseReturnPct: 10.5,
        dailyCoffeeSpend: 35000,

        consumptiveName: 'Gawai Flagship Terbaru',
        consumptiveAmount: 20000000,
        depreciationRatePct: 20,
        productiveReturnPct: 11.5,

        mosFairValue: 5800,
        mosBuyPrice: 3950,
        mosDownsidePrice: 3300,
        selectedCasePair: 0,

        redFlagReturnPct: 3.0,
        redFlagPeriod: 'monthly',
        redFlagGuaranteed: true,
        redFlagReferralBonus: false,

        disciplineHorizonYears: 35,
        disciplineMonthlyDca: 2000000,
        hastyLossAversionDragPct: 4.5,
        selectedCrisisIndex: 0,
        crisisStrategy: 'stay_dca',

        activeBookTab: 'graham',
        mrMarketMood: 25,
        preAnswers: { q1: '', q2: '', q3: '', q4: '', q5: '' },
        postAnswers: { q1: '', q2: '', q3: '', q4: '', q5: '' },
        preTestResult: config.preTest || null,
        postTestResult: config.postTest || null,
        quizSubmitting: false,
        quizFeedback: '',

        contractSigned: false,
        contractSignerName: config.userName || '',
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
            this.$watch('monthlyBudget', () => this.onProfileOrSimChange());
            this.$watch('horizonYears', () => this.onProfileOrSimChange());
            this.$watch('stepUpRatePct', () => this.onProfileOrSimChange());
            this.$watch('expectedReturnPct', () => this.onProfileOrSimChange());
            this.$watch('targetFutureValue', () => this.saveDraft());
            this.$watch('consumptiveAmount', () => this.renderAllVisibleCharts());
            this.$watch('depreciationRatePct', () => this.renderAllVisibleCharts());
            this.$watch('productiveReturnPct', () => this.renderAllVisibleCharts());
            this.$watch('disciplineHorizonYears', () => this.renderAllVisibleCharts());
            this.$watch('disciplineMonthlyDca', () => this.renderAllVisibleCharts());
            this.$watch('hastyLossAversionDragPct', () => this.renderAllVisibleCharts());
            this.$watch('selectedCrisisIndex', () => this.renderAllVisibleCharts());
            this.$watch('crisisStrategy', () => this.renderAllVisibleCharts());
            this.$watch('activeStage', () => {
                this.$nextTick(() => this.renderAllVisibleCharts());
            });

            this.$nextTick(() => {
                this.renderAllVisibleCharts();
                this.initSignatureCanvas();
            });
        },

        destroy() {
            destroyAllCharts();
        },

        onProfileOrSimChange() {
            this.saveDraft();
            this.renderAllVisibleCharts();
        },

        setStage(stageId) {
            this.activeStage = stageId;
            this.$nextTick(() => {
                this.renderAllVisibleCharts();
                if (stageId === 'commitment') {
                    this.initSignatureCanvas();
                }
            });
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        applyPersonaPreset(preset) {
            if (preset === 'genz') {
                this.age = 21;
                this.burdenCategory = 0;
                this.monthlyBudget = 500000;
                this.horizonYears = 35;
                this.stepUpRatePct = 10;
                this.expectedReturnPct = 11.5;
                this.targetFutureValue = 2500000000;
                this.blueprintLabel = 'Peta Gen Z — Runway 35 Tahun';
            } else if (preset === 'sandwich') {
                this.age = 32;
                this.burdenCategory = 2;
                this.monthlyBudget = 3000000;
                this.horizonYears = 24;
                this.stepUpRatePct = 6;
                this.expectedReturnPct = 8.4;
                this.targetFutureValue = 3500000000;
                this.blueprintLabel = 'Sabuk Pengaman Sandwich Generation';
            } else if (preset === 'latestarter') {
                this.age = 43;
                this.burdenCategory = 1;
                this.monthlyBudget = 6000000;
                this.horizonYears = 13;
                this.stepUpRatePct = 8;
                this.expectedReturnPct = 7.9;
                this.targetFutureValue = 2000000000;
                this.blueprintLabel = 'Strategi Catch-Up Usia 43 Tahun';
            }
            this.showToast('Preset persona berhasil dimuat ke Profiler & Simulator.');
            this.$nextTick(() => this.renderAllVisibleCharts());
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

            if (burden === 2) {
                if (catchUpMode) {
                    cash = 25;
                    fixed = 45;
                    equity = 30;
                    modeLabel = 'Sabuk Pengaman Sandwich + Catch-Up Mode';
                    rationale = 'Prioritas utama melindungi arus kas dua generasi sekaligus mengamankan modal menjelang usia pensiun 56 tahun. Porsi RDPU (25%) & SBN (45%) menjaga likuiditas, sementara 30% masuk ke ekuitas dividen stabil.';
                } else {
                    cash = 22;
                    fixed = 45;
                    equity = 33;
                    modeLabel = 'Sabuk Pengaman Finansial Sandwich Generation';
                    rationale = 'Beban tanggungan ganda (anak & orang tua) mewajibkan bantalan kas/RDPU 22% dan jangkar pendapatan tetap 45% agar keluarga tidak terpaksa mencairkan aset saham saat kebutuhan mendadak.';
                }
                emergencyMonths = 12;
                personaLabel = 'Pejuang Sandwich Generation';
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
                modeLabel = 'Catch-Up Mode (Proteksi Modal & Dividen Stabil)';
                rationale = 'Pada usia 40+ tahun, waktu pemulihan koreksi pasar lebih singkat. Fokus diarahkan ke perlindungan modal (62%–68% di RDPU & SBN) dan akselerasi melalui Step-Up DCA + emiten dividen stabil.';
                personaLabel = 'Pekerja Usia Matang / Late Starter';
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
                modeLabel = 'Eksponensial Runway Muda (Growth Compounder)';
                rationale = 'Runway waktu 30+ tahun sebelum usia pensiun 56 memberi keunggulan majemuk terbesar. Porsi ekuitas/indeks 70%–75% memaksimalkan pertumbuhan jangka panjang.';
                personaLabel = 'Gen Z Pemilik KTP Baru';
            } else {
                if (burden === 1) {
                    cash = 15;
                    fixed = 35;
                    equity = 50;
                    emergencyMonths = 8;
                    modeLabel = 'Keseimbangan Keluarga Muda (Balanced Builder)';
                    rationale = 'Menyeimbangkan kebutuhan dana pendidikan anak dan pertumbuhan kekayaan jangka panjang melalui komposisi 50% ekuitas indeks dan 50% instrumen stabil.';
                } else {
                    cash = 10;
                    fixed = 25;
                    equity = 65;
                    emergencyMonths = 6;
                    modeLabel = 'Akselerasi Karir Awal (Core Compounder)';
                    rationale = 'Fleksibilitas tanggungan tinggi dengan runway >16 tahun sebelum usia 56 memungkinkan porsi pertumbuhan 65% ekuitas indeks ditopang 35% aset defensif.';
                }
                personaLabel = 'Pekerja Produktif Usia 26–39 Tahun';
            }

            const burdenFactor = burden === 0 ? 1.0 : burden === 1 ? 0.78 : 0.60;
            const budgetScore = Math.min(1.0, Math.log10(Math.max(100000, budget) / 100000 + 1) / 2.2);
            const flexibilityRatio = Number(((burdenFactor * 60) + (budgetScore * 40)).toFixed(1));
            const weightedCagr = Number((((cash / 100) * 5.15) + ((fixed / 100) * 6.40) + ((equity / 100) * 11.50)).toFixed(2));

            return {
                cashPct: cash,
                fixedPct: fixed,
                equityPct: equity,
                cashNominal: Math.round((budget * cash) / 100),
                fixedNominal: Math.round((budget * fixed) / 100),
                equityNominal: Math.round((budget * equity) / 100),
                catchUpMode,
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
            const compoundGain = Math.max(0, finalNominal - finalPrincipal);
            const freedomAge = yearsToFinancialFreedom !== null ? currentAge + yearsToFinancialFreedom : null;

            return {
                labels,
                principalSeries,
                nominalSeries,
                realSeries,
                finalNominal,
                finalPrincipal,
                finalReal,
                compoundGain,
                yearsToFinancialFreedom,
                freedomAge,
                beatsRetirementAge: freedomAge !== null && freedomAge <= FORMAL_RETIREMENT_AGE,
                multiplier: finalPrincipal > 0 ? (finalNominal / finalPrincipal).toFixed(2) : '1.00',
            };
        },

        get reverseGoalResult() {
            const target = Math.max(1000000, Number(this.targetFutureValue) || 3000000000);
            const years = Math.max(1, Math.min(50, Number(this.reverseYears) || 20));
            const annualReturn = Math.max(0.5, Math.min(40, Number(this.reverseReturnPct) || 10.5)) / 100;
            const monthlyRate = Math.pow(1 + annualReturn, 1 / 12) - 1;
            const months = years * 12;

            const factor = (Math.pow(1 + monthlyRate, months) - 1) / monthlyRate;
            const requiredMonthly = factor > 0 ? target / factor : target / months;
            const requiredDaily = requiredMonthly / 30;
            const totalPrincipal = requiredMonthly * months;
            const totalInterest = Math.max(0, target - totalPrincipal);

            return {
                requiredMonthly: Math.round(requiredMonthly),
                requiredDaily: Math.round(requiredDaily),
                totalPrincipal: Math.round(totalPrincipal),
                totalInterest: Math.round(totalInterest),
                interestSharePct: target > 0 ? ((totalInterest / target) * 100).toFixed(1) : '0.0',
            };
        },

        get latteFactorResult() {
            const daily = Math.max(5000, Number(this.dailyCoffeeSpend) || 35000);
            const monthly = daily * 30;
            const annualRate = 0.115;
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
                    zoneLabel: 'ZONA BAHAYA (Unrealistic Expectation Alert)',
                    message: `Target imbal hasil ${r.toFixed(1)}% p.a. melampaui batas kewarasan historis indeks IHSG/IDX30 (10,5%–12,5% p.a.). Waspadai risiko spekulasi berlebih, leverage, atau jebakan skema penipuan berkedok investasi.`,
                    barPct: Math.min(100, (r / 25) * 100),
                };
            }
            if (r > 12.5) {
                return {
                    status: 'warning',
                    zoneLabel: 'ZONA AGRESIF (Perlu Ketahanan Volatilitas Ekstra)',
                    message: `Target ${r.toFixed(1)}% p.a. berada di atas rata-rata historis 20 tahun indeks saham biru. Membutuhkan disiplin rebalancing ketat dan jangka waktu >15 tahun.`,
                    barPct: (r / 25) * 100,
                };
            }
            return {
                status: 'safe',
                zoneLabel: 'ZONA RASIONAL (Selaras Data Historis 20 Tahun BEI)',
                message: `Asumsi ${r.toFixed(1)}% p.a. realistis dan selaras dengan rentang imbal hasil historis RDPU (4,8%–5,5%), SBN (6%–6,8%), Emas (7,5%–9%), atau Indeks Saham (10,5%–12,5%).`,
                barPct: Math.max(8, (r / 25) * 100),
            };
        },

        get assetVsLiability() {
            const amount = Math.max(500000, Number(this.consumptiveAmount) || 20000000);
            const dep = Math.max(0, Math.min(60, Number(this.depreciationRatePct) || 20)) / 100;
            const prod = Math.max(0, Math.min(25, Number(this.productiveReturnPct) || 11.5)) / 100;

            const labels = [];
            const liabilitySeries = [];
            const assetSeries = [];

            for (let y = 0; y <= 5; y++) {
                labels.push(`Tahun ${y}`);
                liabilitySeries.push(Math.round(amount * Math.pow(1 - dep, y)));
                assetSeries.push(Math.round(amount * Math.pow(1 + prod, y)));
            }

            const endLiability = liabilitySeries[5];
            const endAsset = assetSeries[5];

            return {
                labels,
                liabilitySeries,
                assetSeries,
                endLiability,
                endAsset,
                wealthGap: endAsset - endLiability,
            };
        },

        get marginOfSafetyResult() {
            const fair = Math.max(1, Number(this.mosFairValue) || 1);
            const buy = Math.max(1, Number(this.mosBuyPrice) || 1);
            const downside = Math.max(1, Number(this.mosDownsidePrice) || 1);

            const mosPct = ((fair - buy) / fair) * 100;
            const upsideValue = fair - buy;
            const downsideRisk = Math.max(0, buy - downside);
            const rrRatio = downsideRisk > 0 ? upsideValue / downsideRisk : (upsideValue > 0 ? 9.9 : 0);

            let verdict = 'Overvalued — Hindari Membeli Tanpa Diskon Valuasi';
            let verdictTone = 'danger';
            if (mosPct >= 30) {
                verdict = 'Margin of Safety Kuat (>=30%) — Zona Akumulasi Value Investing';
                verdictTone = 'safe';
            } else if (mosPct >= 15) {
                verdict = 'Margin of Safety Moderat (15%–29%) — Layak Pantau & Beli Bertahap';
                verdictTone = 'warning';
            }

            return {
                mosPct: Number(mosPct.toFixed(2)),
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

        loadCaseIntoMos(item) {
            if (!item) return;
            this.mosFairValue = Number(item.fair_value_estimate);
            this.mosBuyPrice = Number(item.market_price_peak);
            this.mosDownsidePrice = item.case_type === 'FCA_TRAP'
                ? Math.max(50, Math.round(Number(item.fair_value_estimate) * 0.6))
                : Math.round(Number(item.market_price_peak) * 0.85);
            this.showToast('Parameter studi kasus telah dimuat ke Lab Valuasi Benjamin Graham.');
        },

        get redFlagResult() {
            const rawPct = Math.max(0, Number(this.redFlagReturnPct) || 0);
            let monthlyEquivalent = rawPct;
            if (this.redFlagPeriod === 'daily') monthlyEquivalent = rawPct * 22;
            else if (this.redFlagPeriod === 'weekly') monthlyEquivalent = rawPct * 4.33;
            else if (this.redFlagPeriod === 'yearly') monthlyEquivalent = rawPct / 12;

            const annualCompoundPct = (Math.pow(1 + (monthlyEquivalent / 100), 12) - 1) * 100;
            const isPonziAlert = (monthlyEquivalent > 1.0 && this.redFlagGuaranteed) || monthlyEquivalent > 2.5 || this.redFlagReferralBonus;

            let level = 'Rasional / Terukur';
            let status = 'safe';
            let detail = 'Proyeksi imbal hasil masih berada dalam batas kewajaran instrumen legal terawasi OJK (RDPU/SBN/Indeks). Tetap verifikasi legalitas lembaga di situs OJK.';

            if (isPonziAlert) {
                level = 'Bahaya / Indikasi Skema Ponzi';
                status = 'danger';
                detail = `Janji imbal hasil ekuivalen ${monthlyEquivalent.toFixed(2)}% per bulan (~${annualCompoundPct.toFixed(0)}% p.a. majemuk)${this.redFlagGuaranteed ? ' dengan klaim tanpa risiko (guaranteed return)' : ''} melanggar hukum ekonomi riil. Dalam 10 tahun, Rp10 Juta harus membengkak secara matematis tidak masuk akal — ciri klasik skema gali lubang tutup lubang.`;
            } else if (monthlyEquivalent > 1.0) {
                level = 'Waspada Tinggi — Volatilitas & Risiko Kehilangan Modal';
                status = 'warning';
                detail = `Imbal hasil >1% per bulan (${monthlyEquivalent.toFixed(2)}%/bln) hanya mungkin dicapai dengan risiko fluktuasi tinggi dan tidak pernah dijamin pasti cair.`;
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

            const patientAnnualNet = 0.115;
            const patientMonthlyRate = Math.pow(1 + patientAnnualNet, 1 / 12) - 1;
            const patientBuyFee = 0.0015;

            const hastyFeeDrag = 0.004 * 12;
            const hastyAnnualNet = Math.max(-0.08, 0.115 - hastyFeeDrag - drag);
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
                hastyAnnualNetPct: (hastyAnnualNet * 100).toFixed(2),
            };
        },

        get activeCrisis() {
            return this.historicalCrises[this.selectedCrisisIndex] || this.historicalCrises[0] || null;
        },

        get crisisSimulation() {
            const crisis = this.activeCrisis;
            if (!crisis || !crisis.context_data) {
                return { labels: [], dcaPortfolio: [], panicPortfolio: [], endDca: 0, endPanic: 0, totalCost: 0 };
            }

            const labels = crisis.context_data.labels || [];
            const points = crisis.context_data.index_points || [];
            const bottomIdx = Number(crisis.context_data.bottom_index_pos ?? 3);

            const initialCapital = 20000000;
            const periodicDca = 2500000;

            const dcaPortfolio = [];
            const panicPortfolio = [];

            let dcaUnits = initialCapital / (points[0] || 100);
            let panicUnits = initialCapital / (points[0] || 100);
            let panicLockedCash = null;
            let totalCost = initialCapital;

            points.forEach((idxPrice, i) => {
                if (i > 0) {
                    totalCost += periodicDca;
                    dcaUnits += periodicDca / idxPrice;

                    if (panicLockedCash === null) {
                        if (i >= bottomIdx) {
                            panicLockedCash = (panicUnits * idxPrice) + periodicDca;
                        } else {
                            panicUnits += periodicDca / idxPrice;
                        }
                    } else {
                        panicLockedCash += periodicDca;
                    }
                }

                dcaPortfolio.push(Math.round(dcaUnits * idxPrice));
                panicPortfolio.push(
                    panicLockedCash !== null ? Math.round(panicLockedCash) : Math.round(panicUnits * idxPrice)
                );
            });

            const endDca = dcaPortfolio[dcaPortfolio.length - 1] || 0;
            const endPanic = panicPortfolio[panicPortfolio.length - 1] || 0;

            return {
                labels,
                indexPoints: points,
                dcaPortfolio,
                panicPortfolio,
                endDca,
                endPanic,
                totalCost,
                recoveryAlpha: endDca - endPanic,
            };
        },

        get mrMarketAdvice() {
            const mood = Number(this.mrMarketMood);
            if (mood <= -20) {
                return {
                    badge: 'Mr. Market Sedang Depresi & Panik',
                    tone: 'safe',
                    advice: 'Benjamin Graham: Saat Mr. Market ketakutan ekstrem, ia menawarkan bisnis bagus dengan harga diskon besar (Margin of Safety tinggi). Peluang disiplin DCA — jangan ikut panik!',
                };
            }
            if (mood >= 20) {
                return {
                    badge: 'Mr. Market Sedang Euforia Berlebihan',
                    tone: 'danger',
                    advice: 'Benjamin Graham: Saat Mr. Market euforia, ia mematok harga jauh di atas nilai wajar. Waspadai FOMO saham gorengan & lindungi modal Anda!',
                };
            }
            return {
                badge: 'Mr. Market dalam Kondisi Netral',
                tone: 'warning',
                advice: 'Tetap berpegang pada jadwal Dollar-Cost Averaging (DCA) dan evaluasi laporan arus kas fundamental, bukan rumor harian.',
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
                this.showToast('Harap jawab seluruh 5 pertanyaan sebelum mengirim evaluasi.', 'error');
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
                    throw new Error(data.message || 'Gagal menilai kuis.');
                }

                const payload = {
                    ...data.assessment,
                    breakdown: data.breakdown,
                };

                if (stage === 'PRE_TEST') {
                    this.preTestResult = payload;
                    this.showToast(`Pre-Test selesai! Skor awal: ${payload.score_correct}/5. Lanjutkan ke Life-Stage Profiler.`);
                } else {
                    this.postTestResult = payload;
                    this.showToast(`Post-Test selesai! Skor akhir: ${payload.score_correct}/5.`);
                }
            } catch (err) {
                this.showToast(err.message || 'Terjadi kesalahan saat menyimpan evaluasi.', 'error');
            } finally {
                this.quizSubmitting = false;
            }
        },

        initSignatureCanvas() {
            const canvas = this.$refs.signaturePad;
            if (!canvas || canvas.dataset.initialized === 'true') return;
            canvas.dataset.initialized = 'true';

            const ctx = canvas.getContext('2d');
            ctx.strokeStyle = '#065f46';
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
        },

        signBehavioralContract() {
            if (!this.contractSignerName || this.contractSignerName.trim().length < 2) {
                this.showToast('Masukkan nama lengkap Anda untuk mengesahkan Kontrak Perilaku.', 'error');
                return;
            }
            this.contractSigned = true;
            this.saveDraft();
            this.showToast('Behavioral Self-Contract berhasil ditandatangani secara digital!');
        },

        async saveBlueprintToServer() {
            if (!this.isAuthenticated) {
                this.showToast('Silakan masuk atau gunakan Akun Demo Juri untuk menyimpan ke database.', 'error');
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
                        monthly_budget: Number(this.monthlyBudget),
                        target_future_value: Number(this.targetFutureValue),
                        target_horizon_years: Number(this.horizonYears),
                        behavioral_contract_signed: Boolean(this.contractSigned),
                        contract_signer_name: this.contractSignerName,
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
                this.showToast(err.message || 'Terjadi kesalahan saat menyimpan blueprint.', 'error');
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
                this.showToast('Silakan masuk terlebih dahulu untuk mencatat Habit Tracker.', 'error');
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
                    throw new Error(firstErr || data.message || 'Gagal mencatat log disiplin.');
                }

                this.disciplineLogs.unshift(data.log);
                this.disciplineSummary = data.summary;
                this.newLog.reflection_note = '';
                this.showToast(data.message);
            } catch (err) {
                this.showToast(err.message || 'Terjadi kesalahan saat menyimpan log.', 'error');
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
                if (!res.ok) throw new Error('Gagal menghapus log.');
                this.disciplineLogs = this.disciplineLogs.filter((l) => l.id !== id);
                this.disciplineSummary = data.summary;
                this.showToast('Log disiplin dihapus.');
            } catch (err) {
                this.showToast(err.message, 'error');
            }
        },

        get guestPrintUrl() {
            const params = new URLSearchParams({
                age: String(this.age),
                burden: String(this.burdenCategory),
                monthly_budget: String(this.monthlyBudget),
                target_future_value: String(this.targetFutureValue),
                horizon: String(this.horizonYears),
                signed: this.contractSigned ? '1' : '0',
                signer_name: this.contractSignerName || 'Investor Mandiri',
                label: this.blueprintLabel || 'Peta Finansial 1-Halaman',
            });
            return `${this.routes.blueprintPrint}?${params.toString()}`;
        },

        renderAllVisibleCharts() {
            if (this.activeStage === 'profiler') {
                this.renderAllocationChart();
            } else if (this.activeStage === 'compounding') {
                this.renderForwardCompoundingChart();
            } else if (this.activeStage === 'shield') {
                this.renderAssetVsLiabilityChart();
                this.renderPatientVsHastyChart();
                this.renderCrisisChart();
            }
        },

        renderAllocationChart() {
            const canvas = this.$refs.allocationChart;
            if (!canvas) return;
            destroyChart('allocation');

            const prof = this.allocationProfile;
            chartRegistry.set('allocation', new Chart(canvas, {
                type: 'doughnut',
                data: {
                    labels: [
                        `Pasar Uang / Dana Darurat (${prof.cashPct}%)`,
                        `Pendapatan Tetap / SBN (${prof.fixedPct}%)`,
                        `Ekuitas / Saham Indeks (${prof.equityPct}%)`,
                    ],
                    datasets: [{
                        data: [prof.cashPct, prof.fixedPct, prof.equityPct],
                        backgroundColor: ['#0ea5e9', '#059669', '#0f172a'],
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 6,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '66%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 12, padding: 14, font: { family: 'Plus Jakarta Sans', size: 12 } },
                        },
                    },
                },
            }));
        },

        renderForwardCompoundingChart() {
            const canvas = this.$refs.forwardChart;
            if (!canvas) return;
            destroyChart('forward');

            const sim = this.forwardSimulation;
            chartRegistry.set('forward', new Chart(canvas, {
                type: 'line',
                data: {
                    labels: sim.labels,
                    datasets: [
                        {
                            label: 'Kurva B: Total Nilai Nominal (Majemuk)',
                            data: sim.nominalSeries,
                            borderColor: '#059669',
                            backgroundColor: 'rgba(5, 150, 105, 0.12)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.28,
                            pointRadius: 0,
                            pointHoverRadius: 5,
                        },
                        {
                            label: 'Kurva C: Nilai Riil Daya Beli (Inflasi 3,5% p.a.)',
                            data: sim.realSeries,
                            borderColor: '#d97706',
                            borderDash: [6, 4],
                            borderWidth: 2.5,
                            fill: false,
                            tension: 0.28,
                            pointRadius: 0,
                            pointHoverRadius: 5,
                        },
                        {
                            label: 'Kurva A: Akumulasi Pokok Disetor (Tanpa Bunga)',
                            data: sim.principalSeries,
                            borderColor: '#475569',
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
                            labels: { boxWidth: 14, padding: 14, font: { family: 'Plus Jakarta Sans', size: 12 } },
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
                                font: { family: 'JetBrains Mono', size: 11 },
                            },
                            grid: { color: 'rgba(148, 163, 184, 0.16)' },
                        },
                        x: {
                            ticks: { maxTicksLimit: 10, font: { family: 'Plus Jakarta Sans', size: 11 } },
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
                            label: 'Aset Produktif (Majemuk)',
                            data: sim.assetSeries,
                            backgroundColor: '#059669',
                            borderRadius: 6,
                        },
                        {
                            label: 'Liabilitas Konsumtif (Terdepresiasi)',
                            data: sim.liabilitySeries,
                            backgroundColor: '#e11d48',
                            borderRadius: 6,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => `${ctx.dataset.label}: ${formatIDR(ctx.parsed.y)}`,
                            },
                        },
                    },
                    scales: {
                        y: {
                            ticks: { callback: (v) => formatCompactIDR(v) },
                            grid: { color: 'rgba(148, 163, 184, 0.16)' },
                        },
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
                            label: 'Patient Compounder (DCA Disiplin, Minim Fee)',
                            data: sim.patientSeries,
                            borderColor: '#059669',
                            backgroundColor: 'rgba(5, 150, 105, 0.12)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.28,
                            pointRadius: 0,
                        },
                        {
                            label: 'Hasty Trader (Overtrading Fee 0,15%/0,25% + Loss Aversion)',
                            data: sim.hastySeries,
                            borderColor: '#dc2626',
                            borderWidth: 2.5,
                            borderDash: [5, 4],
                            fill: false,
                            tension: 0.28,
                            pointRadius: 0,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => `${ctx.dataset.label}: ${formatIDR(ctx.parsed.y)}`,
                            },
                        },
                    },
                    scales: {
                        y: {
                            ticks: { callback: (v) => formatCompactIDR(v) },
                            grid: { color: 'rgba(148, 163, 184, 0.16)' },
                        },
                        x: { ticks: { maxTicksLimit: 10 }, grid: { display: false } },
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
                    label: 'Bertahan & Konsisten DCA Saat Krisis',
                    data: sim.dcaPortfolio,
                    borderColor: '#059669',
                    backgroundColor: 'rgba(5, 150, 105, 0.14)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.25,
                },
            ];

            if (this.crisisStrategy === 'panic_sell') {
                datasets.push({
                    label: 'Panik Jual di Dasar Krisis (Terkunci Rugi)',
                    data: sim.panicPortfolio,
                    borderColor: '#e11d48',
                    borderWidth: 2.5,
                    borderDash: [6, 4],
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
                        legend: { position: 'bottom' },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => `${ctx.dataset.label}: ${formatIDR(ctx.parsed.y)}`,
                            },
                        },
                    },
                    scales: {
                        y: {
                            ticks: { callback: (v) => formatCompactIDR(v) },
                            grid: { color: 'rgba(148, 163, 184, 0.16)' },
                        },
                    },
                },
            }));
        },

        formatIDR(v) {
            return formatIDR(v);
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
                    monthlyBudget: this.monthlyBudget,
                    horizonYears: this.horizonYears,
                    stepUpRatePct: this.stepUpRatePct,
                    expectedReturnPct: this.expectedReturnPct,
                    targetFutureValue: this.targetFutureValue,
                    blueprintLabel: this.blueprintLabel,
                    contractSigned: this.contractSigned,
                    contractSignerName: this.contractSignerName,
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
                if (typeof d.monthlyBudget === 'number') this.monthlyBudget = d.monthlyBudget;
                if (typeof d.horizonYears === 'number') this.horizonYears = d.horizonYears;
                if (typeof d.stepUpRatePct === 'number') this.stepUpRatePct = d.stepUpRatePct;
                if (typeof d.expectedReturnPct === 'number') this.expectedReturnPct = d.expectedReturnPct;
                if (typeof d.targetFutureValue === 'number') this.targetFutureValue = d.targetFutureValue;
                if (typeof d.blueprintLabel === 'string') this.blueprintLabel = d.blueprintLabel;
                if (typeof d.contractSigned === 'boolean') this.contractSigned = d.contractSigned;
                if (typeof d.contractSignerName === 'string' && d.contractSignerName) this.contractSignerName = d.contractSignerName;
            } catch (_) {
            }
        },
    };
}
