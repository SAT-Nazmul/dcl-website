(function () {
  function boot() {
    document.querySelectorAll('[data-image-uploader]').forEach(function (root) {
      if (root.dataset.ready === '1') return
      root.dataset.ready = '1'

      var input = root.querySelector('input[type="file"]')
      var drop = root.querySelector('.image-drop')
      var list = root.querySelector('.image-previews')
      var error = root.querySelector('.image-uploader-error')
      var multiple = root.dataset.multiple === '1'
      var maxBytes = Number(root.dataset.maxBytes || 0)
      var accepted = (root.dataset.accept || '').split(',').map(function (type) { return type.trim() }).filter(Boolean)
      var files = []

      function showError(message) {
        error.hidden = !message
        error.textContent = message || ''
      }

      function sync() {
        var transfer = new DataTransfer()
        files.forEach(function (file) { transfer.items.add(file) })
        input.files = transfer.files
      }

      function markRemoved(node) {
        if (!node || node.dataset.removed === '1') return
        var hidden = document.createElement('input')
        hidden.type = 'hidden'
        hidden.name = root.dataset.removeName
        hidden.value = multiple ? node.dataset.existing : '1'
        root.appendChild(hidden)
        node.dataset.removed = '1'
        node.remove()
      }

      function preview(file) {
        var url = URL.createObjectURL(file)
        var item = document.createElement('li')
        item.dataset.new = '1'
        var image = document.createElement('img')
        image.alt = ''
        image.src = url
        var name = document.createElement('span')
        name.textContent = file.name
        var button = document.createElement('button')
        button.type = 'button'
        button.textContent = 'Remove'
        button.setAttribute('aria-label', 'Remove ' + file.name)
        button.addEventListener('click', function () {
          var index = files.indexOf(file)
          if (index >= 0) files.splice(index, 1)
          URL.revokeObjectURL(url)
          item.remove()
          sync()
        })
        item.append(image, name, button)
        list.appendChild(item)
      }

      function addFiles(incoming) {
        var next = Array.prototype.slice.call(incoming || [])
        if (next.length === 0) return
        if (!multiple) {
          files = []
          list.querySelectorAll('li[data-new]').forEach(function (node) { node.remove() })
          list.querySelectorAll('li[data-existing]').forEach(markRemoved)
        }
        var errors = []
        for (var i = 0; i < next.length; i++) {
          var file = next[i]
          if (accepted.length > 0 && accepted.indexOf(file.type) === -1) {
            errors.push(file.name + ' must be a JPEG, PNG, or WebP image.')
            continue
          }
          if (maxBytes > 0 && file.size > maxBytes) {
            errors.push(file.name + ' is larger than ' + Math.round(maxBytes / (1024 * 1024)) + ' MB.')
            continue
          }
          files.push(file)
          preview(file)
          if (!multiple) break
        }
        showError(errors[0] || '')
        sync()
      }

      list.querySelectorAll('[data-remove]').forEach(function (button) {
        button.addEventListener('click', function () {
          markRemoved(button.closest('li'))
        })
      })

      input.addEventListener('change', function () {
        addFiles(input.files)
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
        addFiles(event.dataTransfer.files)
      })
    })
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot)
  } else {
    boot()
  }
})()
