(function () {
  function formatSize(bytes) {
    if (bytes < 1024) return bytes + ' B'
    if (bytes < 1024 * 1024) return Math.round(bytes / 1024) + ' KB'
    return (bytes / (1024 * 1024)).toFixed(1) + ' MB'
  }

  function bootUpload(root) {
    if (root.dataset.ready === '1') return
    root.dataset.ready = '1'

    var input = root.querySelector('input[type="file"]')
    var drop = root.querySelector('.csv-drop')
    var error = root.querySelector('.csv-upload-error')
    var card = root.querySelector('.csv-file')
    var name = card.querySelector('[data-name]')
    var size = card.querySelector('[data-size]')
    var maxBytes = Number(root.dataset.maxBytes || 0)
    var form = root.closest('form')
    var submit = form ? form.querySelector('button[type="submit"]') : null

    function showError(message) {
      error.hidden = !message
      error.textContent = message || ''
    }

    function setFile(file) {
      var transfer = new DataTransfer()
      if (file) transfer.items.add(file)
      input.files = transfer.files
      card.hidden = !file
      if (file) {
        name.textContent = file.name
        size.textContent = formatSize(file.size)
      }
      if (submit) submit.disabled = !file
    }

    function choose(list) {
      var incoming = Array.prototype.slice.call(list || [])
      if (incoming.length === 0) return
      if (incoming.length > 1) {
        showError('Upload one CSV file at a time.')
        return
      }
      var next = incoming[0]
      if (!next.name.toLowerCase().endsWith('.csv')) {
        showError('Only CSV files can be uploaded.')
        return
      }
      if (maxBytes > 0 && next.size > maxBytes) {
        showError(next.name + ' is larger than ' + Math.round(maxBytes / (1024 * 1024)) + ' MB.')
        return
      }
      showError('')
      setFile(next)
    }

    card.querySelector('[data-remove]').addEventListener('click', function () {
      setFile(null)
    })
    input.addEventListener('change', function () {
      choose(input.files)
    })
    drop.addEventListener('dragover', function (event) {
      event.preventDefault()
      drop.classList.add('is-dragging')
    })
    drop.addEventListener('dragleave', function () {
      drop.classList.remove('is-dragging')
    })
    drop.addEventListener('drop', function (event) {
      event.preventDefault()
      drop.classList.remove('is-dragging')
      choose(event.dataTransfer.files)
    })
    if (submit && !input.files.length) submit.disabled = true
  }

  function bootResults(wrap) {
    if (wrap.dataset.ready === '1') return
    wrap.dataset.ready = '1'
    var rows = Array.prototype.slice.call(wrap.querySelectorAll('tbody tr'))
    var size = Number(wrap.dataset.pageSize || 25)
    var page = 1
    var range = wrap.querySelector('[data-range]')
    var prev = wrap.querySelector('[data-prev]')
    var next = wrap.querySelector('[data-next]')
    if (!range || rows.length === 0) return

    function render() {
      var pages = Math.max(1, Math.ceil(rows.length / size))
      page = Math.min(page, pages)
      var start = (page - 1) * size
      rows.forEach(function (row, index) {
        row.hidden = index < start || index >= start + size
      })
      range.textContent = 'Showing ' + (start + 1) + '–' + Math.min(start + size, rows.length) + ' of ' + rows.length
      prev.disabled = page <= 1
      next.disabled = page >= pages
    }

    prev.addEventListener('click', function () {
      page -= 1
      render()
    })
    next.addEventListener('click', function () {
      page += 1
      render()
    })
    render()
  }

  function boot() {
    document.querySelectorAll('[data-csv-upload]').forEach(bootUpload)
    document.querySelectorAll('[data-import-results]').forEach(bootResults)
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot)
  } else {
    boot()
  }
})()
