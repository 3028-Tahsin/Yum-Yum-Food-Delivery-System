// Strict mode for better error catching

'use strict';

const navbar = document.querySelector('.header .flex .navbar');
const profile = document.querySelector('.header .flex .profile');
const menuBtn = document.querySelector('#menu-btn');
const userBtn = document.querySelector('#user-btn');
const loaderElement = document.querySelector('.loader');

// Menu button click
menuBtn.onclick = () => {
   navbar.classList.toggle('active');
   profile.classList.remove('active');
};

// User button click
userBtn.onclick = () => {
   profile.classList.toggle('active');
   navbar.classList.remove('active');
};

// Hide menus on scroll
window.onscroll = () => {
   navbar.classList.remove('active');
   profile.classList.remove('active');
};

// Loader fadeout
function loader() {
   if (loaderElement) {
      loaderElement.style.display = 'none';
   }
}

function fadeOut() {
   setTimeout(loader, 2000); // use setTimeout instead of setInterval
}

window.onload = fadeOut;

// Limit number inputs to maxLength

document.querySelectorAll('input[type="number"]').forEach(input => {
   input.oninput = () => {
      if (input.value.length > input.maxLength) {
         input.value = input.value.slice(0, input.maxLength);
      }
   };
});
