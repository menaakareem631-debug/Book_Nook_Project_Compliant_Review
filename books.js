const year = document.getElementById('year');
 if (year) year.textContent = new Date().getFullYear();

const searchInput = document.getElementById('bookSearch');
 const cards = [...document.querySelectorAll('.book-card')]; 
 const noResults = document.getElementById('noResults');

if (searchInput) searchInput.addEventListener('input', () => { const query = searchInput.value.toLowerCase().trim(); 
    let shown = 0;
     cards.forEach(card => { const match = (card.dataset.search || '').includes(query);
     card.classList.toggle('hidden', !match);
     
     if (match) shown++; });
      if (noResults) noResults.classList.toggle('hidden', shown !== 0); });
