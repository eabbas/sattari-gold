const dealBlock = document.getElementById('dealBlock');
const mainBlock = document.getElementById('mainBlock');

const amountInput = document.getElementById('amountInput');
const weightInput = document.getElementById('weightInput');

const hiddenUserInput = document.getElementById('userInput');
const hiddenResultOutput = document.getElementById('resultOutput');
const calcBy = document.getElementById('calcBy');
const actionInp = document.getElementById('actionInp');
const goldPrice = document.getElementById('goldPrice');

const popupPricePerGram = document.getElementById('popupPricePerGram');
const balanceTitle = document.getElementById('balanceTitle');
const balanceValue = document.getElementById('balanceValue');
const tomanEquivalent = document.getElementById('tomanEquivalent');
const inputError = document.getElementById('inputError');
const submitBtn = document.getElementById('submitBtn');
const dealRangeText = document.getElementById('dealRangeText');

const percentButtons = document.querySelectorAll('.percent-btn');

const currentRange = window.dealRange;

let currentAction = 'buy';
let selectedPercent = null;
let isFormattingAmount = false;
let isFormattingWeight = false;

const numberFormat = new Intl.NumberFormat('en-US', {
    maximumFractionDigits: 0
});

const weightFormat = new Intl.NumberFormat('en-US', {
    minimumFractionDigits: 0,
    maximumFractionDigits: 5
});

function getNumber(value) {
    if (!value) return 0;

    const normalized = String(value)
        .replace(/[۰-۹]/g, digit => '۰۱۲۳۴۵۶۷۸۹'.indexOf(digit))
        .replace(/[٠-٩]/g, digit => '٠١٢٣٤٥٦٧٨٩'.indexOf(digit))
        .replace(/,/g, '')
        .trim();

    const number = parseFloat(normalized);

    return Number.isFinite(number) ? number : 0;
}

function formatAmount(value) {
    return numberFormat.format(Math.round(value));
}

function formatWeight(value) {
    return weightFormat.format(value);
}

function formatToman(value) {
    const toman = Math.floor(value / 10);

    if (!toman) return '';

    if (typeof num2persian === 'function') {
        return `معادل ${num2persian(toman)} تومان`;
    }

    return 'معادل تومان';
}

function getCurrentPrice() {
    return currentAction === 'buy'
        ? buyPricePerGram
        : sellPricePerGram;
}

function getCurrentBalance() {
    return currentAction === 'buy'
        ? userWalletBalance
        : userGoldBalance;
}

function getCurrentRange() {
    const minValue = currentAction === 'buy'
        ? currentRange.minBuyAmount
        : currentRange.minSellAmount;

    const maxValue = currentAction === 'buy'
        ? currentRange.maxBuyAmount
        : currentRange.maxSellAmount;

    function parseLimit(value) {
        if (value === null || value === undefined || String(value).trim() === '') {
            return null;
        }

        const number = Number(value);

        return Number.isFinite(number) ? number : null;
    }

    return {
        min: parseLimit(minValue),
        max: parseLimit(maxValue)
    };
}

function isActionActive(action) {
    return action === 'buy'
        ? currentRange.buyIsActive
        : currentRange.sellIsActive;
}

function updateBalance() {
    if (currentAction === 'buy') {
        balanceTitle.textContent = 'موجودی کیف پول شما';
        balanceValue.textContent = `${formatAmount(userWalletBalance)} ریال`;
    } else {
        balanceTitle.textContent = 'موجودی طلای شما';
        balanceValue.textContent = `${formatWeight(userGoldBalance)} گرم`;
    }
}

function updateRangeInfo() {
    if (!dealRangeText) return;

    const range = getCurrentRange();
    const price = getCurrentPrice();

    if (!price || price <= 0) {
        dealRangeText.textContent = '';
        return;
    }

    if (range.min === null && range.max === null) {
        dealRangeText.textContent = 'برای این معامله محدودیت مبلغی تعیین نشده است.';
        return;
    }

    const minWeight = range.min !== null
        ? formatWeight(range.min / price)
        : null;

    const maxWeight = range.max !== null
        ? formatWeight(range.max / price)
        : null;

    if (range.min !== null && range.max !== null) {
        dealRangeText.textContent =
            `محدوده مجاز معامله: از ${formatAmount(range.min)} تا ${formatAmount(range.max)} ریال` +
            ` (معادل ${minWeight} تا ${maxWeight} گرم)`;
    } else if (range.min !== null) {
        dealRangeText.textContent =
            `حداقل مبلغ معامله: ${formatAmount(range.min)} ریال` +
            ` (معادل ${minWeight} گرم)`;
    } else {
        dealRangeText.textContent =
            `حداکثر مبلغ معامله: ${formatAmount(range.max)} ریال` +
            ` (معادل ${maxWeight} گرم)`;
    }
}

function updatePrice() {
    pricePerGram = getCurrentPrice();

    popupPricePerGram.textContent = formatAmount(pricePerGram);
    goldPrice.value = pricePerGram;

    updateRangeInfo();
}

function clearPercentSelection() {
    selectedPercent = null;

    percentButtons.forEach(button => {
        button.classList.remove(
            'border-brand-red',
            'bg-red-50',
            'text-brand-red'
        );

        button.classList.add(
            'border-gray-200',
            'text-gray-600'
        );
    });
}

function selectPercent(button) {
    clearPercentSelection();

    selectedPercent = Number(button.dataset.percent);

    button.classList.remove(
        'border-gray-200',
        'text-gray-600'
    );

    button.classList.add(
        'border-brand-red',
        'bg-red-50',
        'text-brand-red'
    );

    const percentage = selectedPercent / 100;
    const balance = getCurrentBalance();

    if (currentAction === 'buy') {
        const amount = Math.floor(balance * percentage);

        amountInput.value = formatAmount(amount);
        calculateByAmount();
    } else {
        const weight = balance * percentage;

        weightInput.value = formatWeight(weight);
        calculateByWeight();
    }
}

function showError(message = '') {
    inputError.innerHTML = message;
    inputError.classList.toggle('hidden', !message);
}

function updateSubmitButton(isValid) {
    submitBtn.disabled = !isValid;

    submitBtn.classList.toggle('bg-gray-200', !isValid);
    submitBtn.classList.toggle('text-gray-400', !isValid);
    submitBtn.classList.toggle('cursor-not-allowed', !isValid);

    submitBtn.classList.toggle('bg-brand-red', isValid);
    submitBtn.classList.toggle('text-white', isValid);
    submitBtn.classList.toggle('hover:opacity-90', isValid);
    submitBtn.classList.toggle('cursor-pointer', isValid);
}

function validateDeal(amount, weight) {
    if (!amount || !weight || !Number.isFinite(amount) || !Number.isFinite(weight)) {
        showError();
        updateSubmitButton(false);
        return false;
    }

    const range = getCurrentRange();

    if (range.min !== null && amount < range.min) {
        showError(
            `حداقل مبلغ این معامله ${formatAmount(range.min)} ریال است.`
        );
        updateSubmitButton(false);
        return false;
    }

    if (range.max !== null && amount > range.max) {
        showError(
            `حداکثر مبلغ این معامله ${formatAmount(range.max)} ریال است.`
        );
        updateSubmitButton(false);
        return false;
    }

    if (currentAction === 'buy' && amount > userWalletBalance) {
        showError(`موجودی کیف پول شما برای این معامله کافی نیست. <a href="${walletRoute}" class="text-gray-800 p-1.5 bg-gray-100 shadow-sm font-bold hover:underline rounded-md">افزایش موجودی</a>`);
        updateSubmitButton(false);
        return false;
    }

    if (currentAction === 'sell' && weight > userGoldBalance) {
        showError('موجودی طلای شما برای این معامله کافی نیست.');
        updateSubmitButton(false);
        return false;
    }

    showError();
    updateSubmitButton(true);

    return true;
}

function updateHiddenInputs(amount, weight, mode) {
    hiddenUserInput.value = mode === 'price' ? amount : weight;
    hiddenResultOutput.value = mode === 'price' ? weight : amount;

    calcBy.value = mode;
    goldPrice.value = getCurrentPrice();
}

function calculateByAmount() {
    const amount = getNumber(amountInput.value);
    const price = getCurrentPrice();

    weightInput.value = '';
    tomanEquivalent.textContent = '';

    if (!amount || !price || amount <= 0) {
        updateHiddenInputs(0, 0, 'price');
        showError();
        updateSubmitButton(false);
        return;
    }

    const weight = amount / price;

    weightInput.value = formatWeight(weight);
    tomanEquivalent.textContent = formatToman(amount);

    updateHiddenInputs(amount, weight, 'price');
    validateDeal(amount, weight);
}

function calculateByWeight() {
    const weight = getNumber(weightInput.value);
    const price = getCurrentPrice();

    amountInput.value = '';
    tomanEquivalent.textContent = '';

    if (!weight || !price || weight <= 0) {
        updateHiddenInputs(0, 0, 'weight');
        showError();
        updateSubmitButton(false);
        return;
    }

    const amount = Math.round(weight * price);

    amountInput.value = formatAmount(amount);
    tomanEquivalent.textContent = formatToman(amount);

    updateHiddenInputs(amount, weight, 'weight');
    validateDeal(amount, weight);
}

function openBlock(element) {
    currentAction = element.dataset.state;

    if (
        (currentAction !== 'buy' && currentAction !== 'sell') ||
        !isActionActive(currentAction) ||
        element.disabled
    ) {
        return;
    }

    mainBlock.reset();

    amountInput.value = '';
    weightInput.value = '';
    tomanEquivalent.textContent = '';

    hiddenUserInput.value = '';
    hiddenResultOutput.value = '';
    calcBy.value = '';

    selectedPercent = null;
    clearPercentSelection();
    showError();
    updateSubmitButton(false);

    document.getElementById('dealPopupTitle').textContent =
        currentAction === 'buy'
            ? 'خرید آبشده نقدی'
            : 'فروش آبشده نقدی';

    actionInp.value = currentAction;

    updateBalance();
    updatePrice();

    dealBlock.classList.remove(
        'invisible',
        'opacity-0',
        'pointer-events-none'
    );

    dealBlock.classList.add(
        'opacity-100',
        'pointer-events-auto'
    );

    document.body.classList.add('overflow-hidden');

    setTimeout(() => {
        if (currentAction === 'buy') {
            amountInput.focus();
        } else {
            weightInput.focus();
        }
    }, 100);
}

function closeBlock() {
    dealBlock.classList.remove(
        'opacity-100',
        'pointer-events-auto'
    );

    dealBlock.classList.add(
        'opacity-0',
        'pointer-events-none'
    );

    document.body.classList.remove('overflow-hidden');

    setTimeout(() => {
        dealBlock.classList.add('invisible');
    }, 300);
}

// Amount input
amountInput.addEventListener('input', () => {
    if (isFormattingAmount) return;

    clearPercentSelection();

    const value = getNumber(amountInput.value);

    isFormattingAmount = true;
    amountInput.value = value ? formatAmount(value) : '';
    isFormattingAmount = false;

    calculateByAmount();
});

// Weight input
weightInput.addEventListener('input', () => {
    if (isFormattingWeight) return;

    clearPercentSelection();

    let value = weightInput.value
        .replace(/[۰-۹]/g, digit => '۰۱۲۳۴۵۶۷۸۹'.indexOf(digit))
        .replace(/[٠-٩]/g, digit => '٠١٢٣٤٥٦٧٨٩'.indexOf(digit))
        .replace(/٫/g, '.')
        .replace(/[^0-9.]/g, '');

    const decimalIndex = value.indexOf('.');

    if (decimalIndex !== -1) {
        value = value.slice(0, decimalIndex + 1) +
            value.slice(decimalIndex + 1).replace(/\./g, '');
    }

    isFormattingWeight = true;
    weightInput.value = value;
    isFormattingWeight = false;

    calculateByWeight();
});

// Percentage buttons
percentButtons.forEach(button => {
    button.addEventListener('click', () => {
        if (getCurrentBalance() <= 0) {
            showError('موجودی شما برای انجام معامله کافی نیست.');
            updateSubmitButton(false);
            return;
        }

        selectPercent(button);
    });
});

// Close by clicking outside the form
dealBlock.addEventListener('click', event => {
    if (!mainBlock.contains(event.target)) {
        closeBlock();
    }
});

// Close with Escape
document.addEventListener('keydown', event => {
    if (
        event.key === 'Escape' &&
        !dealBlock.classList.contains('invisible')
    ) {
        closeBlock();
    }
});

// Prevent invalid form submission
mainBlock.addEventListener('submit', event => {
    const amount = getNumber(hiddenUserInput.value);
    const result = getNumber(hiddenResultOutput.value);

    const weight = calcBy.value === 'price' ? result : amount;
    const finalAmount = calcBy.value === 'price' ? amount : result;

    if (!isActionActive(currentAction) || !validateDeal(finalAmount, weight)) {
        event.preventDefault();
        return;
    }

    if (!calcBy.value || !actionInp.value || !goldPrice.value) {
        event.preventDefault();
        showError('لطفاً اطلاعات معامله را کامل وارد کنید.');
        updateSubmitButton(false);
    }
});