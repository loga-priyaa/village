// VillageConnect client-side enhancements
document.addEventListener('DOMContentLoaded', () => {
  const search = document.getElementById('householdSearch');
  const rows = document.querySelectorAll('#householdRows tr');
  if (search && rows.length) {
    search.addEventListener('input', () => {
      const term = search.value.trim().toLocaleLowerCase();
      rows.forEach(row => { row.hidden = !row.innerText.toLocaleLowerCase().includes(term); });
    });
  }
  document.querySelectorAll('form[onsubmit]').forEach(form => {
    form.addEventListener('submit', event => {
      if (!window.confirm('Are you sure you want to delete this household record?')) event.preventDefault();
    });
  });
});
