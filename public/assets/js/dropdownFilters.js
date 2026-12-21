const filterToggle = document.getElementById('filterToggle')
const filterPanel = document.getElementById('filterPanel')
const filterArrow = document.getElementById('filterArrow')

filterToggle.addEventListener('click', () => {
    const isOpen = filterToggle.getAttribute('aria-expanded') !== 'true'

    filterToggle.setAttribute('aria-expanded', isOpen)
    filterPanel.classList.toggle('grid-rows-[1fr]', isOpen)
    filterPanel.classList.toggle('grid-rows-[0fr]', !isOpen)
    filterArrow.classList.toggle('rotate-180', isOpen)
    filterPanel.inert = !isOpen
})