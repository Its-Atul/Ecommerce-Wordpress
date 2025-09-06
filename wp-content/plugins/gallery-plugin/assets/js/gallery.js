document.querySelectorAll('.gallery-item').forEach(function(item) {
    item.addEventListener('click', function() {
        const imgSrc = item.querySelector('img').src;
        const modal = document.createElement('div');
        modal.classList.add('modal');
        modal.innerHTML = `<img src="${imgSrc}" alt="Full View">`;
        document.body.appendChild(modal);
        modal.addEventListener('click', function() {
            modal.remove();
        });
    });
});
