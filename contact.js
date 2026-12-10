const year = document.getElementById('year'); 
if (year) year.textContent = new Date().getFullYear();

const form = document.getElementById('contactForm'); 
if (form) form.addEventListener('submit', (event) => { const message = document.getElementById('message');
    
     if (message && message.value.trim().length < 5) {
         event.preventDefault(); alert('Please enter a message with at least 5 characters.'); 
        } });
