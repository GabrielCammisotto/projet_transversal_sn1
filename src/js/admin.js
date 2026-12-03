const adminPage = document.querySelector('.admin-page');

adminPage.addEventListener('click', (event) => {
    const button = event.target.closest('button');
    if (!button) return;

    if (button.classList.contains('admin-cancel')) {
        button.closest('dialog').close();
        return;
    }
    if (!button.dataset.dialog) return;

    const dialog = document.getElementById(button.dataset.dialog);
    dialog.querySelector('form').reset();
    if (dialog.id === 'points-dialog') {
        const email = button.closest('li').querySelector('.player-email').textContent;
        dialog.querySelector('#points-player').textContent = email;
        dialog.querySelector('#player-email').value = email;
        dialog.querySelector('#player-points').value = button.dataset.points;
    }
    dialog.showModal();
});
