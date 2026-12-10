const year = document.getElementById('year');
 if (year) year.textContent = new Date().getFullYear();

const description = document.getElementById('bookDescription');
 const toggle = document.getElementById('descriptionToggle');

if (description && toggle) toggle.addEventListener('click', () => { const isVisible = !description.classList.contains('hidden');
     description.classList.toggle('hidden', isVisible);
      toggle.textContent = isVisible ? 'Show Description' : 'Hide Description';
       toggle.setAttribute('aria-expanded', String(!isVisible)); });
