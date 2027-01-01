document.querySelectorAll('.btn-delete').forEach((button) => {
  button.addEventListener('click', function (event) {
    event.preventDefault()

    if (confirm('Are you sure?')) {
      const form = document.getElementById('form-delete')
      form.setAttribute('action', this.getAttribute('href'))
      form.submit()
    }
  })
})