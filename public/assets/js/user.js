let message = document.getElementById('message')
let element = document.createElement('div')
element.classList = "text-sm font-bold flex flex-row items-center justify-center py-3 gap-2 lg:gap-3"


let pendingUserIsApproved = document.getElementById('pendingUserIsApproved')
let pendingUserRoles = document.getElementById('pendingUserRoles')
let pendingUserIsActive = document.getElementById('pendingUserIsActive')
let pendingUserSendNotif = document.getElementById('pendingUserSendNotif')


function showMessage(state) {
    if (state == 'open') {
        message.classList.remove('top-0')
        message.classList.remove('opacity-0')
        message.classList.remove('invisible')
        message.classList.add('top-2/10')
    }
    if (state == 'close') {
        message.classList.remove('top-2/10')
        message.classList.add('top-0')
        message.classList.add('opacity-0')
        message.classList.add('invisible')
    }
}

function createUser(state) {
    let userCreatePopup = document.getElementById('userCreatePopup')
    if (state == 'open') {
        userCreatePopup.classList.remove('invisible', 'opacity-0')
    }
    if (state == 'close') {
        userCreatePopup.classList.add('invisible', 'opacity-0')
    }
}

function wallet(el, state, userId) {
    let wallet = el.closest('td').querySelector('.popup-wallet')
    if (state == 'open') {
        loader('open')

        $.ajax({
            url: api + "popupWalletData",
            type: "POST",
            dataType: "json",
            data: {
                'userId': userId,
            },
            success: function (data) {
                console.log(data)
                loader('close')
                wallet.classList.remove('invisible', 'opacity-0')
                wallet.querySelector('.fullName').textContent = data.name + ' ' + data.family
                wallet.querySelector('.phoneNumber').textContent = data.phoneNumber
                wallet.querySelector('.moneyAsset').textContent = data.wallet ? data.wallet.asset.toLocaleString('fa-IR') : 0
                wallet.querySelector('.takebleMoneyAsset').textContent = data.wallet ? data.wallet.asset.toLocaleString('fa-IR') : 0
                wallet.querySelector('.goldAsset').textContent = data.wallet ? data.wallet.goldWeight.toLocaleString('fa-IR') : 0
                wallet.querySelector('.takebleGoldAsset').textContent = data.wallet ? data.wallet.goldWeight.toLocaleString('fa-IR') : 0
            },
            error: function () {
                loader('close')
                showMessage('open')
                element.innerHTML = `
                            <span>❌</span>
                            <span class="text-shadow-lg">خطا در دریافت اطلاعات!</span>
                        `
                message.children[0].appendChild(element)
                setTimeout(() => {
                    showMessage('close')
                }, 2500)
            }
        })

    }
    if (state == 'close') {
        wallet.classList.add('invisible', 'opacity-0')
    }
}

function submitWallet(el, userId) {
    let deposit = el.closest('.popup-wallet').querySelector('.deposit')
    let withdraw = el.closest('.popup-wallet').querySelector('.withdraw')
    let receipt = el.closest('.popup-wallet').querySelector('.receipt')
    let fee = el.closest('.popup-wallet').querySelector('.fee')
    let description = el.closest('.popup-wallet').querySelector('.description')
    if (!fee) {
        alert('لطفا یکی از گزینه هارا انتخاب کنید')
        return
    }
    if (fee.value == '') {
        alert('لطفا مبلغ را وارد کنید')
    }
    else if (!receipt && receipt.value == '') {
        alert('آپلود رسید الزامی است')
    } else {
        let transactionType
        if (deposit.checked) {
            transactionType = 'deposit'
        } else if (withdraw.checked) {
            transactionType = 'withdraw'
        }
        let formData = new FormData()
        formData.append('transactionType', transactionType)
        if (receipt.value != '') {
            formData.append('receipt', receipt.files[0])
        }
        formData.append('description', description.value)
        formData.append('fee', fee.value)
        formData.append('userId', userId)
        loader('open')
        $.ajax({
            url: api + 'transactionRequestApi',
            type: "POST",
            dataType: "json",
            contentType: false,
            processData: false,
            data: formData,
            success: function (data) {
                console.log(data)
                loader('close')
                el.closest('.popup-wallet').classList.add('invisible', 'opacity-0')
            },
            error: function () {
                alert('failed to load data')
            }
        })
    }
}

function closeWalletBtn(el) {
    el.closest('.popup-wallet').classList.add('invisible', 'opacity-0')
}

function openEditPopup(el) {
    loader('open')
    $.ajax({
        url: api + 'userDetail/' + el.closest('.approvedUsers').dataset.userId,
        type: "GET",
        success: function (data) {
            console.log(data)
            loader('close')
            console.log(data)
            el.closest('tr').querySelector('.popup-edit').classList.remove("invisible")
            el.closest('tr').querySelector('.popup-edit').classList.remove("opacity-0")
            el.closest('.approvedUsers').querySelector('.detailBox').classList.remove("invisible", 'opacity-0')

            el.closest('.approvedUsers').querySelector('.name').value = data.name
            el.closest('.approvedUsers').querySelector('.family').value = data.family
            el.closest('.approvedUsers').querySelector('.phoneNumberEd').value = data.phoneNumber
            el.closest('.approvedUsers').querySelector('.accountingCodeEd').value = data.accountingCode ?? ""
            el.closest('.approvedUsers').querySelector('.nationalCode').value = data.nationalCode
            let isApprovedOptions = el.closest('.approvedUsers').querySelector('.isApproved').children
            for (let option of isApprovedOptions) {
                if (option.value == data.isApproved) {
                    option.selected = true
                }
            }
            // if (data.isActive == 1) {
            //     el.closest('.approvedUsers').querySelector('#AisActive' + data.id).checked = true
            // } else {
            //     el.closest('.approvedUsers').querySelector('#AisActive' + data.id).checked = false
            // }
            // if (data.sendNotif == 1) {
            //     el.closest('.approvedUsers').querySelector('#AsendNotif' + data.id).checked = true
            // } else {
            //     el.closest('.approvedUsers').querySelector('#AsendNotif' + data.id).checked = false
            // }

            data.isActive == 1 ? el.closest('.approvedUsers').querySelector('#AisActive' + data.id).checked = true : el.closest('.approvedUsers').querySelector('#AisActive' + data.id).checked = false
            data.sendNotif == 1 ? el.closest('.approvedUsers').querySelector('#AsendNotif' + data.id).checked = true : el.closest('.approvedUsers').querySelector('#AsendNotif' + data.id).checked = false
        },
        error: function () {
            console.log('failed to load data')
        }
    })
}

function submitEditUser(el) {
    let children = el.closest('.approvedUsers').querySelector('.roles').children
    let roles = []
    for (let child of children) {
        if (child.selected) {
            roles.push(child.value)
        }
    }
    $.ajax({
        url: api + 'updateUser',
        type: "POST",
        dataType: "json",
        data: {
            'user_id': el.closest('.approvedUsers').dataset.userId,
            'popupName': el.closest('.approvedUsers').querySelector('.name').value,
            'popupFamily': el.closest('.approvedUsers').querySelector('.family').value,
            'popupPhoneNumber': el.closest('.approvedUsers').querySelector('.phoneNumberEd').value,
            'accountingCode': el.closest('.approvedUsers').querySelector('.accountingCodeEd').value,
            'popupNationalCode': el.closest('.approvedUsers').querySelector('.nationalCode').value,
            'approvingStatus': el.closest('.approvedUsers').querySelector('.isApproved').value,
            'isActive': el.closest('.approvedUsers').querySelector('#AisActive' + el.closest('.approvedUsers').dataset.userId).checked ? 1 : 0,
            'sendNotif': el.closest('.approvedUsers').querySelector('#AsendNotif' + el.closest('.approvedUsers').dataset.userId).checked ? 1 : 0,
            'roles': roles,
            'flag': true,
        },
        success: function (data) {
            location.reload()
            // console.log(data)
            // console.log('data.user.roles.length :')
            // console.log(data.user.roles.length)
            // el.closest('.approvedUsers').querySelector('.popup-edit').classList.add("invisible")
            // el.closest('.approvedUsers').querySelector('.popup-edit').classList.add("opacity-0")
            // el.closest('.approvedUsers').querySelector('.detailBox').classList.remove("invisible", 'opacity-0')

            // document.querySelectorAll('.approvedUsers').forEach(el => {
            //     if (el.dataset.userId == data.user.id) {
            //         el.closest('.approvedUsers').querySelector('.fullNameList').textContent = data.user.name + ' ' + data.user.family
            //         el.closest('.approvedUsers').querySelector('.phoneNumberList').textContent = data.user.phoneNumber
            //         el.closest('.approvedUsers').querySelector('.roleList').textContent = data.user.roles.length > 0 ? data.user.roles[0].name : 'کاربر عمومی'
            //         el.closest('.approvedUsers').querySelector('.nationalCodeList').textContent = data.user.nationalCode
            //         el.closest('.approvedUsers').querySelector('.isActiveList').querySelector('span').classList = `px-3 py-1.5 border-1 ` + (data.user.isActive == 1 ? ` bg-(--primary-dashboard)/20 text-(--primary-dashboard) border-(--primary-dashboard)` : `bg-(--danger-dashboard)/20 text-(--danger-dashboard) border-(--danger-dashboard)`) + ` rounded-md p-1 cursor-default`
            //         el.closest('.approvedUsers').querySelector('.isActiveList').querySelector('span').textContent = data.user.isActive == 1 ? 'فعال' : 'غیرفعال'
            //     }
            // })
        },
        error: function () {
            console.log('failed to load data')
        }
    })
}

function closeEditUser(el) {
    el.closest('.popup-edit').classList.add("invisible")
    el.closest('.popup-edit').classList.add("opacity-0")
    el.closest('.approvedUsers').querySelector('.detailBox').classList.add("invisible", 'opacity-0')
}

function submitBtn(el) {
    console.log(el.closest('.item_2').querySelector('.accountingCode'))
    loader('open')
    let children = el.closest('.item_2').querySelector('.roles').children
    let roles = []
    for (let child of children) {
        if (child.selected) {
            roles.push(child.value)
        }
    }
    $.ajax({
        url: api + 'updateUser',
        type: "POST",
        dataType: "json",
        data: {
            'user_id': el.closest('.item_2').dataset.userId,
            'popupName': el.closest('.item_2').querySelector('.name').value,
            'popupFamily': el.closest('.item_2').querySelector('.family').value,
            'popupPhoneNumber': el.closest('.item_2').querySelector('.phoneNumber').value,
            'accountingCode': el.closest('.item_2').querySelector('.accountingCode').value,
            'popupNationalCode': el.closest('.item_2').querySelector('.nationalCode').value,
            'approvingStatus': el.closest('.item_2').querySelector('.isApproved').value,
            'isActive': el.closest('.item_2').querySelector('#isActive' + el.closest('.item_2').dataset.userId).checked ? 1 : 0,
            'sendNotif': el.closest('.item_2').querySelector('#sendNotif' + el.closest('.item_2').dataset.userId).checked ? 1 : 0,
            'roles': roles,
            'flag': false,
        },
        success: function (data) {
            loader('close')
            location.reload()
        },
        error: function () {
            alert('failed to load data')
            loader('close')
        }
    })

}

let confirmed = document.getElementById("confirmed");
let pending = document.getElementById("pending");
let confirmed_pending = document.getElementById("confirmed_pending");

function conpen(state, el) {
    document.querySelectorAll('.customers').forEach(customer => {
        customer.classList.remove('bg-white')
        customer.classList.add('bg-zinc-200')
    })
    if (state == 'pending') {
        el.classList.add('bg-white')
        el.classList.remove('bg-zinc-200')
        confirmed.classList.add("hidden")
        pending.classList.remove("hidden")
        // 
        // $.ajaxSetup({
        //     headers: {
        //         'X-CSRF-TOKEN': token
        //     }
        // })
        // $.ajax({
        //     url: route,
        //     type: "POST",
        //     dataType: "json",
        //     data: {},
        //     success: function (users) {
        //         console.log(users);
        //         return
        //         let tbody = pending.querySelector('tbody')
        //         tbody.innerHTML = ''
        //         let div = document.createElement('div')
        //         let j = 0
        //         let element
        //         users.forEach(user => {
        //             j++
        //             element += `اینجا ردیف های کاربران قرار میگیره.`
        //             div.innerHTML = element
        //             tbody.append(div)
        //         });
        //     },
        //     error: function () {
        //         showMessage('open')
        //         element.innerHTML = `
        //                     <span>❌</span>
        //                     <span class="text-shadow-lg">خطا در دریافت اطلاعات!</span>
        //                 `
        //         message.children[0].appendChild(element)
        //         setTimeout(() => {
        //             showMessage('close')
        //         }, 5000)
        //     }
        // })
        // 
    }
    if (state == 'confirmed') {
        el.classList.add('bg-white')
        el.classList.remove('bg-zinc-200')
        confirmed.classList.remove("hidden")
        pending.classList.add("hidden")
    }
}

// const selectAll = document.querySelector("#selectAll")
// const rowCheckboxes = document.querySelectorAll(".row-checkbox")

// selectAll.addEventListener("change", () => {
//     rowCheckboxes.forEach((checkbox) => {
//         checkbox.checked = selectAll.checked
//     })
// })

// rowCheckboxes.forEach((checkbox) => {
//     checkbox.addEventListener("change", () => {
//         const allSelected = [...rowCheckboxes].every((checkbox) => checkbox.checked)
//         selectAll.checked = allSelected
//     })
// })

// const selectAllPending = document.querySelector("#selectAllPending")
// const pendingRowCheckboxes = document.querySelectorAll(".row-checkbox-pending")

// selectAllPending.addEventListener("change", () => {
//     pendingRowCheckboxes.forEach((checkbox) => {
//         checkbox.checked = selectAllPending.checked
//     })
// })

// rowCheckboxes.forEach((checkbox) => {
//     checkbox.addEventListener("change", () => {
//         const allSelected = [...rowCheckboxes].every((checkbox) => checkbox.checked)
//         selectAll.checked = allSelected
//     })
// })

const item_list = document.querySelectorAll(".item_list")

item_list.forEach((item_list) => {
    const popup_edit = item_list.querySelector(".popup-edit")
    const closeBtn_edit2 = item_list.querySelector(".close-popup-edit2")
    const popup_look = item_list.querySelector(".popup-look")
    closeBtn_edit2.addEventListener("click", () => {
        popup_edit.classList.add("invisible")
        popup_edit.classList.add("opacity-0")
    })
})

const items_2 = document.querySelectorAll(".item_2")

items_2.forEach((item_2) => {
    const openBtn_look_cont = item_2.querySelector(".open-look-cont")
    const popup_look_cont = item_2.querySelector(".popup-look-cont")
    const closeBtn_look_cont = item_2.querySelector(".close-popup-look-cont")
    const closeBtn_look_cont2 = item_2.querySelector(".close-popup-look-cont2")
    let closeBtn = item_2.querySelector(".closeBtn")
    closeBtn.addEventListener('click', () => {
        popup_look_cont.classList.add("invisible")
        popup_look_cont.classList.add("opacity-0")
        popup_look_cont.classList.remove("opacity-100")
        popup_look_cont.classList.remove("visible")
    })


    closeBtn_look_cont.addEventListener("click", () => {
        popup_look_cont.classList.add("invisible")
        popup_look_cont.classList.add("opacity-0")
        document.querySelectorAll('.detailBox').forEach(box => {
            box.classList.add('invisible', 'opacity-0')
        })
    })

})


function deleteUser(el) {
    loader('open')
    let item_2 = el.closest('.item_2')
    $.ajax({
        url: api + 'deleteUser/' + item_2.dataset.userId,
        type: "GET",
        success: function (response) {
            console.log(response)
            loader('close')
            item_2.remove()
        },
        error: function () {
            alert('failed to load data')
        }
    })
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

function sendReceipt(el, state, userId) {
    let receipt = el.closest('.popup-wallet').querySelector('#receipt' + userId).parentElement
    if (state == 'deposit') {
        receipt.classList.remove('hidden')
    }
    if (state == 'withdraw') {
        receipt.classList.add('hidden')
    }
}

function popupLookCont(el) {
    let item_2 = el.closest('.item_2')
    let popup_look_cont = item_2.querySelector(".popup-look-cont")
    loader('open')
    $.ajax({
        url: api + 'userDetail/' + item_2.dataset.userId,
        type: "GET",
        success: function (data) {
            popup_look_cont.classList.remove("invisible")
            popup_look_cont.classList.remove("opacity-0")
            loader('close')
            item_2.querySelector('.detailBox').classList.remove('invisible', 'opacity-0')
            item_2.querySelector('.name').value = data.name
            item_2.querySelector('.family').value = data.family
            item_2.querySelector('.phoneNumber').value = data.phoneNumber
            item_2.querySelector('.nationalCode').value = data.nationalCode
            let isApprovedOptions = item_2.querySelector('.isApproved').children
            for (let option of isApprovedOptions) {
                if (option.value == data.isApproved) {
                    option.selected = true
                }
            }
            if (data.isActive == 1) {
                item_2.querySelector('#isActive' + data.id).checked = true
            } else {
                item_2.querySelector('#isActive' + data.id).checked = false
            }
            if (data.sendNotif == 1) {
                item_2.querySelector('#sendNotif' + data.id).checked = true
            } else {
                item_2.querySelector('#sendNotif' + data.id).checked = false
            }
        },
        error: function () {
            console.log('error')
        }
    })
}

function closePopupLookCont2(el) {
    let item_2 = el.closest('.item_2')
    let popup_look_cont = item_2.querySelector(".popup-look-cont")
    popup_look_cont.classList.add("invisible")
    popup_look_cont.classList.add("opacity-0")
    document.querySelectorAll('.detailBox').forEach(box => {
        box.classList.add('invisible', 'opacity-0')
    })
}

function closePopupLookCont(el) {
    let item_2 = el.closest('.item_2')
    let popup_look_cont = item_2.querySelector(".popup-look-cont")
    popup_look_cont.classList.add("invisible")
    popup_look_cont.classList.add("opacity-0")
    document.querySelectorAll('.detailBox').forEach(box => {
        box.classList.add('invisible', 'opacity-0')
    })
}


function initBulkSelect({ selectAllId, rowSelector, countId, applyBtnId }) {
    const selectAll = document.getElementById(selectAllId)
    if (!selectAll) return

    const countEl = countId ? document.getElementById(countId) : null
    const applyBtn = applyBtnId ? document.getElementById(applyBtnId) : null

    const getRows = () => [...document.querySelectorAll(rowSelector)]

    const sync = () => {
        const rows = getRows()
        const checked = rows.filter((c) => c.checked).length

        selectAll.checked = rows.length > 0 && checked === rows.length
        selectAll.indeterminate = checked > 0 && checked < rows.length

        if (countEl) countEl.textContent = checked.toLocaleString("fa-IR")
        if (applyBtn) applyBtn.disabled = checked === 0
    }

    // انتخاب همه
    selectAll.addEventListener("change", () => {
        getRows().forEach((c) => (c.checked = selectAll.checked))
        sync()
    })

    // تغییر تک‌تک ردیف‌ها (delegation، برای ردیف‌های داینامیک هم کار می‌کنه)
    document.addEventListener("change", (e) => {
        if (e.target.matches(rowSelector)) sync()
    })

    sync()

    return {
        sync,
        getSelectedIds: () => getRows().filter((c) => c.checked).map((c) => c.value),
        reset: () => {
            getRows().forEach((c) => (c.checked = false))
            sync()
        },
    }
}

function setupBulk(prefix, rowSelector) {
    const cap = prefix.charAt(0).toUpperCase() + prefix.slice(1)

    const bulk = initBulkSelect({
        selectAllId: `selectAll${cap}`,
        rowSelector,
        countId: `${prefix}SelectedCount`,
        applyBtnId: `apply${cap}Bulk`,
    })

    const applyBtn = document.getElementById(`apply${cap}Bulk`)
    if (!bulk || !applyBtn) return bulk

    applyBtn.addEventListener('click', () => {
        const userIds = bulk.getSelectedIds()
        if (userIds.length === 0) return

        loader('open')
        $.ajax({
            url: api + 'applyBulk',
            type: 'POST',
            dataType: 'json',
            data: {
                status: applyBtn.dataset.status,
                isApproved: document.getElementById(`${prefix}UserIsApproved`).value,
                role: document.getElementById(`${prefix}UserRoles`).value,
                isActive: document.getElementById(`${prefix}UserIsActive`).value,
                sendNotif: document.getElementById(`${prefix}UserSendNotif`).value,
                userIds: userIds,
            },
            success: function (data) {
                console.log(data)
                loader('close')
                // چون ممکنه کاربر بین دو تب جابه‌جا بشه، ساده‌ترین راه رفرشه
                location.reload()
            },
            error: function () {
                loader('close')
                console.log('error')
            },
        })
    })

    return bulk
}

const pendingBulk = setupBulk('pending', '.row-checkbox-pending')
const confirmedBulk = setupBulk('confirmed', '.row-checkbox-confirmed')

