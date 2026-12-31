(function () {
  function emptyHtml(html) {
    var text = html.replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim()
    return text === ''
  }

  function boot(root) {
    if (root.dataset.ready === '1' || typeof Quill === 'undefined') return
    root.dataset.ready = '1'

    var field = root.querySelector('textarea')
    var surface = root.querySelector('.rich-editor-surface')
    var quill = new Quill(surface, {
      theme: 'snow',
      placeholder: root.dataset.placeholder || '',
      modules: {
        toolbar: [
          [{ header: [2, 3, false] }],
          ['bold', 'italic', 'underline'],
          [{ list: 'ordered' }, { list: 'bullet' }],
          ['link'],
          ['clean'],
        ],
      },
    })

    var current = field.value || ''
    if (/<(p|br|strong|b|em|i|u|ul|ol|li|a|h2|h3|blockquote)\b/i.test(current)) {
      quill.clipboard.dangerouslyPasteHTML(current)
    } else if (current !== '') {
      quill.setText(current)
    }

    var form = root.closest('form')
    if (!form || form.dataset.richReady === '1') return
    form.dataset.richReady = '1'
    form.addEventListener('submit', function () {
      form.querySelectorAll('[data-rich-editor]').forEach(function (editor) {
        var area = editor.querySelector('textarea')
        var html = editor.querySelector('.ql-editor').innerHTML.replace(/\uFEFF/g, '')
        area.value = emptyHtml(html) ? '' : html
      })
    })
  }

  function start() {
    document.querySelectorAll('[data-rich-editor]').forEach(boot)
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', start)
  } else {
    start()
  }
})()
