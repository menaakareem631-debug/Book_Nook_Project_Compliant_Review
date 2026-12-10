const year = document.getElementById('year');
 if (year) year.textContent = new Date().getFullYear();

const tips = ['Read for ten minutes before bed.','Keep a book in your bag for spare moments.','Try a genre you have never read before.'];
const tipButton = document.getElementById('tipButton'); 
const tipText = document.getElementById('tipText');
 let tipIndex = 0;

if (tipButton && tipText) tipButton.addEventListener('click', () => {
     tipText.textContent = tips[tipIndex];
     tipIndex = (tipIndex + 1) % tips.length; });
