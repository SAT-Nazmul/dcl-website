(() => {
  const button = document.querySelector('#more-tab')
  const sheet = document.querySelector('#more-sheet')
  if (!button || !sheet) return

  button.addEventListener('click', () => {
    const open = sheet.hasAttribute('hidden')
    sheet.toggleAttribute('hidden', !open)
    button.classList.toggle('active', open)
    button.setAttribute('aria-expanded', open ? 'true' : 'false')
  })
})()
