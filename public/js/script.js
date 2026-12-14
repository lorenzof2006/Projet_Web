document.querySelectorAll('form.supprimer').forEach(function (form) {
  form.addEventListener('submit', function (event) {
    if (!confirm('Supprimer cette publication ?')) {
      event.preventDefault();
    }
  });
});
