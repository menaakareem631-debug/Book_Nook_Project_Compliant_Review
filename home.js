const dateElement = document.getElementById('year');
 if (dateElement) dateElement.textContent = new Date().getFullYear();

const currentDate = document.getElementById('currentDate');
 if (currentDate) currentDate.textContent = new Date().toLocaleDateString(undefined, {weekday:'long', year:'numeric', month:'long', day:'numeric'});
// The Home page bookmark links jump to the Featured Books and Quote sections.
