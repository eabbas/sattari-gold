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
            
            tBody.innerHTML = ''
            datas.forEach((data)=>{
                let tr = document.createElement('tr')
                tr.classList = 'item whitespace-nowrap font-bold text-[#29251F] transition-colors hover:bg-[#F8F5EF]/70'
                tr.innerHTML = `
               
                    <td class="px-4 py-4 text-center font-bold">
                        ${data.name}
                    </td>

                    <td class="px-4 py-4 in-fa text-center font-bold tracking-wider text-[#B88A3B]" dir="ltr">
                        ${data.card_number}
                    </td>

                    <td class="px-4 py-4 in-fa text-center text-[#57534E]" dir="ltr">
                        ${data.shaba_number}
                    </td>

                    <td class="px-4 py-4 in-fa text-center text-[#57534E]" dir="ltr">
                        ${data.account_number}
                    </td>

                    <td class="px-4 py-4">
                        <label for="default${data.id}"
                            class="relative mx-auto flex h-7 w-[50px] cursor-pointer items-center">
                            <input
                                onchange="updateCard(${data.id}, ${data.user_id}, this, 'default')"
                                type="radio" id="default${data.id}" hidden
                                name="default${data.user_id}" class="peer"
                                ${data.default ? 'checked' : ''}>
                            <span
                                class="absolute inset-0 rounded-full bg-[#E7E2D9] transition-all duration-300 peer-checked:bg-[#B88A3B]"></span>
                            <span
                                class="absolute right-1 size-5 rounded-full bg-white shadow-sm transition-all duration-300 peer-checked:-translate-x-[22px]"></span>
                        </label>
                    </td>

                    ${canManageCard ? `
                        <td class="px-4 py-4">
                            <label for="active${data.id}"
                                class="relative mx-auto flex h-7 w-[50px] cursor-pointer items-center">
                                <input
                                    onchange="updateCard(${data.id}, ${data.user_id}, this, 'active')"
                                    type="checkbox" id="active${data.id}" hidden
                                    name="active${data.id}" class="peer"
                                    ${data.active ? 'checked' : ''}>
                                <span
                                    class="absolute inset-0 rounded-full bg-[#E7E2D9] transition-all duration-300 peer-checked:bg-[#B88A3B]"></span>
                                <span
                                    class="absolute right-1 size-5 rounded-full bg-white shadow-sm transition-all duration-300 peer-checked:-translate-x-[22px]"></span>
                            </label>
                        </td>` : ''
                    }

                    <td class="px-4 py-4">
                        <div class="flex justify-center">
                            <a href="${url+'creditCard/delete/'+data.id}"
                                class="open-popup-edit flex size-9 items-center justify-center rounded-lg border border-red-200 bg-red-50 text-red-500 transition-all hover:border-red-300 hover:bg-red-100"
                                title="حذف کارت">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8" class="size-4">
                                    <path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6" />
                                </svg>
                            </a>
                        </div>
                    </td>`
                    tBody.append(tr)
            })
        },
        error: function(){
            console.log('error')
        }
    })
}