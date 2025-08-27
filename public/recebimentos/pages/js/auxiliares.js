const btnToggleMenu = document.querySelector('#btn-toggle-menu');
const btnSignout = document.querySelector('#btn-signout');

btnToggleMenu.addEventListener('click', toggleMenu);

btnSignout.addEventListener('click', (event) => {
	event.preventDefault();
	deslogar();
});
