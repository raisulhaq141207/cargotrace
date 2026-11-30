<section id="currency-converter" class="grid gap-5 xl:grid-cols-[minmax(0,1.5fr)_minmax(280px,.7fr)]">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-lg text-blue-700"><i class="fa-solid fa-money-bill-transfer"></i></span>
                <div>
                    <h2 class="text-base font-extrabold text-[#172f50]">Currency Converter</h2>
                    <p class="mt-0.5 text-[11px] text-slate-500">Convert with the latest available international exchange rates.</p>
                </div>
            </div>
            <button id="currency-refresh" type="button" class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-slate-500 transition hover:bg-blue-50 hover:text-blue-700" aria-label="Refresh exchange rates">
                <i class="fa-solid fa-rotate text-xs"></i>
            </button>
        </div>

        <div class="mt-6 grid items-end gap-3 md:grid-cols-[1fr_auto_1fr]">
            <label class="block">
                <span class="mb-2 block text-[10px] font-bold uppercase tracking-wider text-slate-500">You send</span>
                <span class="mb-2 block text-[10px] text-slate-400">Amount</span>
                <input id="currency-amount" type="number" min="0.000001" step="any" value="1000" inputmode="decimal" class="h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-base font-bold text-slate-800 focus:border-blue-400 focus:ring-4 focus:ring-blue-50" aria-label="Amount to convert">
                <span class="relative mt-2 block">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm" id="currency-from-flag" aria-hidden="true">🌐</span>
                    <input id="currency-from" type="text" list="currency-options" value="USD" autocomplete="off" spellcheck="false" class="h-11 w-full rounded-xl border border-slate-200 bg-white pl-10 pr-3 text-sm font-bold uppercase text-slate-800 focus:border-blue-400 focus:ring-4 focus:ring-blue-50" aria-label="From currency" aria-describedby="currency-from-help">
                    <span id="currency-from-help" class="sr-only">Search by currency code, name, or country.</span>
                </span>
            </label>

            <button id="currency-swap" type="button" class="mx-auto mb-1 flex h-10 w-10 items-center justify-center rounded-full border border-blue-100 bg-blue-50 text-blue-700 transition hover:rotate-180 hover:bg-blue-100 focus:outline-none focus:ring-4 focus:ring-blue-100" aria-label="Swap currencies">
                <i class="fa-solid fa-arrow-right-arrow-left text-sm"></i>
            </button>

            <label class="block">
                <span class="mb-2 block text-[10px] font-bold uppercase tracking-wider text-slate-500">Recipient gets</span>
                <span class="mb-2 block text-[10px] text-slate-400">Converted amount</span>
                <output id="currency-result" class="flex h-12 w-full items-center overflow-hidden rounded-xl border border-blue-100 bg-blue-50 px-3 text-lg font-extrabold text-[#17345d]" aria-live="polite">Loading rates…</output>
                <span class="relative mt-2 block">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm" id="currency-to-flag" aria-hidden="true">🌐</span>
                    <input id="currency-to" type="text" list="currency-options" value="EUR" autocomplete="off" spellcheck="false" class="h-11 w-full rounded-xl border border-slate-200 bg-white pl-10 pr-3 text-sm font-bold uppercase text-slate-800 focus:border-blue-400 focus:ring-4 focus:ring-blue-50" aria-label="To currency" aria-describedby="currency-to-help">
                    <span id="currency-to-help" class="sr-only">Search by currency code, name, or country.</span>
                </span>
            </label>
        </div>

        <datalist id="currency-options"></datalist>
        <p id="currency-error" class="mt-3 hidden rounded-lg border border-rose-100 bg-rose-50 px-3 py-2 text-[11px] text-rose-700" role="alert"></p>

        <div class="mt-5 flex flex-col gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p id="currency-rate" class="text-xs font-bold text-slate-700">Fetching live rate…</p>
                <p id="currency-status" class="mt-1 text-[10px] text-slate-400" aria-live="polite">Connecting to exchange-rate service…</p>
            </div>
            <button id="currency-convert" type="button" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#1769db] px-4 py-2.5 text-[11px] font-bold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-100">
                Convert Currency <i class="fa-solid fa-arrow-right text-[9px]"></i>
            </button>
        </div>

        <div class="mt-5">
            <p class="mb-2 text-[9px] font-bold uppercase tracking-wider text-slate-400">Popular currencies</p>
            <div id="currency-popular" class="flex flex-wrap gap-2">
                @foreach(['USD', 'EUR', 'GBP', 'JPY', 'IDR', 'SGD', 'AED', 'CNY'] as $currency)
                <button type="button" data-currency="{{ $currency }}" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-[10px] font-bold text-slate-600 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700">{{ $currency }}</button>
                @endforeach
            </div>
        </div>
    </div>

    <aside class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="currency-history-title">
        <div class="flex items-center justify-between gap-2">
            <div>
                <h3 id="currency-history-title" class="text-sm font-extrabold text-[#172f50]">Recent conversions</h3>
                <p class="mt-1 text-[10px] text-slate-400">Saved only in this browser.</p>
            </div>
            <button id="currency-history-clear" type="button" class="text-[10px] font-bold text-slate-400 transition hover:text-rose-600">Clear</button>
        </div>
        <div id="currency-history" class="mt-4 divide-y divide-slate-100">
            <p class="py-5 text-center text-xs text-slate-400">Your recent conversions will appear here.</p>
        </div>
        <p class="mt-5 rounded-xl bg-slate-50 p-3 text-[10px] leading-relaxed text-slate-500">
            <i class="fa-solid fa-circle-info mr-1 text-blue-500"></i>
            Rates are indicative reference rates and may differ from rates offered by financial institutions.
        </p>
    </aside>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ratesUrl = @json(route('realtime.currency-rates'));
    const historyKey = @json('cargotrace.currency.history.v1.' . auth()->id());
    const amountInput = document.getElementById('currency-amount');
    const fromInput = document.getElementById('currency-from');
    const toInput = document.getElementById('currency-to');
    const result = document.getElementById('currency-result');
    const status = document.getElementById('currency-status');
    const rateLabel = document.getElementById('currency-rate');
    const error = document.getElementById('currency-error');
    const refresh = document.getElementById('currency-refresh');
    const names = new Intl.DisplayNames(['en'], { type: 'currency' });
    const rateTables = new Map();
    const countryByCurrency = {
        USD: ['United States', 'US'], EUR: ['European Union', 'EU'], GBP: ['United Kingdom', 'GB'],
        JPY: ['Japan', 'JP'], CNY: ['China', 'CN'], CHF: ['Switzerland', 'CH'], CAD: ['Canada', 'CA'],
        AUD: ['Australia', 'AU'], NZD: ['New Zealand', 'NZ'], IDR: ['Indonesia', 'ID'],
        SGD: ['Singapore', 'SG'], MYR: ['Malaysia', 'MY'], THB: ['Thailand', 'TH'],
        KRW: ['South Korea', 'KR'], INR: ['India', 'IN'], PHP: ['Philippines', 'PH'],
        VND: ['Vietnam', 'VN'], HKD: ['Hong Kong', 'HK'], AED: ['United Arab Emirates', 'AE'],
        SAR: ['Saudi Arabia', 'SA'], QAR: ['Qatar', 'QA'], KWD: ['Kuwait', 'KW'],
        BHD: ['Bahrain', 'BH'], OMR: ['Oman', 'OM'], BRL: ['Brazil', 'BR'],
        MXN: ['Mexico', 'MX'], ZAR: ['South Africa', 'ZA'], TRY: ['Türkiye', 'TR'],
        SEK: ['Sweden', 'SE'], NOK: ['Norway', 'NO'], DKK: ['Denmark', 'DK'],
        PLN: ['Poland', 'PL'], CZK: ['Czechia', 'CZ'], HUF: ['Hungary', 'HU'],
        ILS: ['Israel', 'IL'], RUB: ['Russia', 'RU'], TWD: ['Taiwan', 'TW'],
    };

    function flag(countryCode) {
        if (!countryCode || countryCode.length !== 2) return '🌐';
        return String.fromCodePoint(...countryCode.toUpperCase().split('').map(char => 127397 + char.charCodeAt(0)));
    }

    function currencyName(code) {
        try { return names.of(code) || code; } catch { return code; }
    }

    function setError(message) {
        error.textContent = message || '';
        error.classList.toggle('hidden', !message);
    }

    function selectedCode(input) {
        const match = input.value.trim().toUpperCase().match(/^([A-Z]{3})\b/);
        return match ? match[1] : '';
    }

    function updateFlag(input, target) {
        const code = selectedCode(input);
        target.textContent = flag(countryByCurrency[code]?.[1]);
    }

    function populateCurrencies(codes) {
        const options = document.getElementById('currency-options');
        if (options.childElementCount) return;
        const preferred = ['USD', 'EUR', 'GBP', 'JPY', 'CNY', 'CHF', 'CAD', 'AUD', 'NZD', 'IDR', 'SGD', 'MYR', 'THB', 'KRW', 'INR', 'PHP', 'VND', 'HKD', 'AED', 'SAR', 'QAR', 'KWD', 'BHD', 'OMR', 'BRL', 'MXN', 'ZAR', 'TRY', 'SEK', 'NOK', 'DKK', 'PLN'];
        const sorted = [...new Set([...preferred, ...codes])].filter(code => codes.includes(code)).sort((a, b) => {
            const ai = preferred.indexOf(a), bi = preferred.indexOf(b);
            return (ai < 0 ? 1000 : ai) - (bi < 0 ? 1000 : bi) || a.localeCompare(b);
        });
        for (const code of sorted) {
            const option = document.createElement('option');
            const [country] = countryByCurrency[code] || ['', ''];
            option.value = code;
            option.label = `${currencyName(code)}${country ? ` — ${country}` : ''}`;
            options.append(option);
        }
    }

    async function fetchRates(base, force = false) {
        if (!force && rateTables.has(base)) return rateTables.get(base);
        const url = new URL(ratesUrl, window.location.origin);
        url.searchParams.set('base', base);
        if (force) url.searchParams.set('refresh', '1');
        const response = await fetch(url, {
            cache: 'no-store',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await response.json();
        if (!response.ok) throw new Error(data.message || 'Exchange rates are temporarily unavailable.');
        if (data.base !== base || !data.rates || typeof data.rates !== 'object') {
            throw new Error('The exchange-rate service returned invalid data.');
        }
        for (const [code, rate] of Object.entries(data.rates)) {
            if (!/^[A-Z]{3}$/.test(code) || !Number.isFinite(Number(rate)) || Number(rate) <= 0) {
                throw new Error('The exchange-rate service returned invalid data.');
            }
        }
        const table = { ...data, rates: data.rates };
        rateTables.set(base, table);
        populateCurrencies(Object.keys(data.rates));
        return table;
    }

    function formatCurrency(value, code) {
        try {
            return new Intl.NumberFormat(undefined, { style: 'currency', currency: code, maximumFractionDigits: 2 }).format(value);
        } catch {
            return `${new Intl.NumberFormat(undefined, { maximumFractionDigits: 2 }).format(value)} ${code}`;
        }
    }

    async function convert(force = false, saveHistory = false) {
        const amount = Number(amountInput.value);
        const from = selectedCode(fromInput);
        const to = selectedCode(toInput);
        updateFlag(fromInput, document.getElementById('currency-from-flag'));
        updateFlag(toInput, document.getElementById('currency-to-flag'));

        if (!Number.isFinite(amount) || amount <= 0) {
            setError('Enter an amount greater than zero.');
            result.textContent = 'Enter a valid amount';
            return;
        }
        if (!from || !to) {
            setError('Choose a valid three-letter currency code from the list.');
            return;
        }

        setError('');
        result.classList.add('is-updating');
        status.textContent = 'Loading the latest available rate…';
        refresh.classList.add('animate-spin');
        try {
            const data = await fetchRates(from, force);
            if (!Object.hasOwn(data.rates, to)) {
                throw new Error(`${to} is not available from the current exchange-rate provider.`);
            }
            const rate = Number(data.rates[to]);
            const converted = amount * rate;
            result.textContent = formatCurrency(converted, to);
            rateLabel.textContent = `1 ${from} = ${new Intl.NumberFormat(undefined, { maximumSignificantDigits: 7 }).format(rate)} ${to}`;
            const updated = data.updatedAt ? new Date(data.updatedAt) : new Date(`${data.date}T00:00:00Z`);
            const relative = new Intl.RelativeTimeFormat(undefined, { numeric: 'auto' });
            const minutes = Math.round((updated.getTime() - Date.now()) / 60000);
            const age = Math.abs(minutes) < 60 ? relative.format(minutes, 'minute') : relative.format(Math.round(minutes / 60), 'hour');
            status.textContent = `${data.stale ? 'Showing cached rates · ' : 'Latest rate · '}${age} · ${data.source}`;
            if (saveHistory) addHistory({ amount, from, to, result: converted, at: Date.now() });
        } catch (exception) {
            setError(exception.message || 'Could not load exchange rates. Check your connection and try again.');
            result.textContent = 'Rate unavailable';
            status.textContent = 'Exchange-rate service unavailable.';
        } finally {
            refresh.classList.remove('animate-spin');
            result.classList.remove('is-updating');
        }
    }

    function readHistory() {
        try {
            const history = JSON.parse(localStorage.getItem(historyKey) || '[]');
            return Array.isArray(history) ? history.filter(item =>
                item && Number.isFinite(item.amount) && item.amount > 0 && Number.isFinite(item.result)
                && /^[A-Z]{3}$/.test(item.from) && /^[A-Z]{3}$/.test(item.to)
            ).slice(0, 8) : [];
        } catch {
            return [];
        }
    }

    function renderHistory() {
        const container = document.getElementById('currency-history');
        const history = readHistory();
        container.replaceChildren();
        if (!history.length) {
            const empty = document.createElement('p');
            empty.className = 'py-5 text-center text-xs text-slate-400';
            empty.textContent = 'Your recent conversions will appear here.';
            container.append(empty);
            return;
        }
        for (const item of history) {
            const row = document.createElement('button');
            row.type = 'button';
            row.className = 'flex w-full items-center justify-between gap-2 py-3 text-left transition hover:bg-blue-50/60';
            const pair = document.createElement('span');
            pair.className = 'text-[11px] font-bold text-slate-700';
            pair.textContent = `${formatCurrency(item.amount, item.from)} → ${item.to}`;
            const value = document.createElement('span');
            value.className = 'text-[11px] font-extrabold text-blue-700';
            value.textContent = formatCurrency(item.result, item.to);
            row.append(pair, value);
            row.addEventListener('click', () => {
                amountInput.value = item.amount;
                fromInput.value = item.from;
                toInput.value = item.to;
                convert();
            });
            container.append(row);
        }
    }

    function addHistory(item) {
        try {
            localStorage.setItem(historyKey, JSON.stringify([item, ...readHistory()].slice(0, 8)));
            renderHistory();
        } catch {
            setError('The conversion worked, but browser storage is unavailable for saving history.');
        }
    }

    amountInput.addEventListener('input', () => convert());
    fromInput.addEventListener('change', () => {
        fromInput.value = selectedCode(fromInput);
        rateTables.delete(selectedCode(fromInput));
        convert();
    });
    toInput.addEventListener('change', () => {
        toInput.value = selectedCode(toInput);
        convert();
    });
    document.getElementById('currency-swap').addEventListener('click', () => {
        const from = fromInput.value;
        fromInput.value = toInput.value;
        toInput.value = from;
        rateTables.delete(selectedCode(fromInput));
        convert();
    });
    document.getElementById('currency-convert').addEventListener('click', () => convert(false, true));
    refresh.addEventListener('click', () => {
        rateTables.delete(selectedCode(fromInput));
        convert(true);
    });
    document.getElementById('currency-popular').addEventListener('click', event => {
        const button = event.target.closest('[data-currency]');
        if (!button) return;
        toInput.value = button.dataset.currency;
        convert();
    });
    document.getElementById('currency-history-clear').addEventListener('click', () => {
        try {
            localStorage.removeItem(historyKey);
            renderHistory();
        } catch {
            setError('Browser storage is unavailable, so the conversion history could not be cleared.');
        }
    });
    renderHistory();
    convert();
    window.setInterval(() => {
        rateTables.clear();
        if (!document.hidden) convert();
    }, 60 * 60 * 1000);
});
</script>
@endpush
