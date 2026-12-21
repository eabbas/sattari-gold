let creditCardSearch = document.getElementById('creditCardSearch')
let shebaSearch = document.getElementById('shebaSearch')
let accountSearch = document.getElementById('accountSearch')
let accountNameSearch = document.getElementById('accountNameSearch')
let defaultAccount = document.getElementById('defaultAccount')
let destinationAccount = document.getElementById('destinationAccount')
let tBody = document.querySelector('tbody')
let timeout
let creditCardFilters = {
    cardNumber: null,
    shabaNumber: null,
    accountNumber: null,
    accountName: null,
    isDefault: null,
    destination: null
}

function loader(state) {
    let loader = document.getElementById('loader')
    if (state == 'open') {
        loader.classList.remove('invisible', 'opacity-0')
    }
    if (state == 'close') {
        loader.classList.add('invisible', 'opacity-0')
    }
}

creditCardSearch.addEventListener('input', ()=>{
    clearTimeout(timeout)
    timeout = setTimeout(()=>{
        creditCardFilters.cardNumber = creditCardSearch.value.replace(/[۰-۹]/g, d => '۰۱۲۳۴۵۶۷۸۹'.indexOf(d))
        applyFilters()
    }, 300)
})
accountSearch.addEventListener('input', ()=>{
    clearTimeout(timeout)
    timeout = setTimeout(()=>{
        creditCardFilters.accountNumber = accountSearch.value.replace(/[۰-۹]/g, d => '۰۱۲۳۴۵۶۷۸۹'.indexOf(d))
        applyFilters()
    }, 300)
})
shebaSearch.addEventListener('input', ()=>{
    clearTimeout(timeout)
    timeout = setTimeout(()=>{
        creditCardFilters.shabaNumber = shebaSearch.value.replace(/[۰-۹]/g, d => '۰۱۲۳۴۵۶۷۸۹'.indexOf(d))
        applyFilters()
    }, 300)
})
accountNameSearch.addEventListener('input', ()=>{
    clearTimeout(timeout)
    timeout = setTimeout(()=>{
        creditCardFilters.accountName = accountNameSearch.value.trim()  
        applyFilters()
    }, 300)
})
destinationAccount.addEventListener('change', ()=>{
    creditCardFilters.destination = destinationAccount.checked ? 1 : null
    applyFilters()
})
defaultAccount.addEventListener('change', ()=>{
    creditCardFilters.isDefault = defaultAccount.checked ? 1 : null
    applyFilters()
})

function applyFilters(){
    $.ajax({
        url: api +'getCreditCardFilter',
        type: "POST",
        dataType: "json",
        data: {
            filters: creditCardFilters
        },
        success: function(datas){
            console.log(datas)
        },
        error: function(){
            console.log('error')
        }
    })
}