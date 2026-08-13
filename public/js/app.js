document.addEventListener('DOMContentLoaded', function () {
    console.log('Sistema Mercado de Abastos cargado');

    // Animación simple en tarjetas
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        card.addEventListener('mouseover', () => {
            card.style.transform = 'scale(1.03)';
            card.style.transition = '0.3s';
        });
        card.addEventListener('mouseout', () => {
            card.style.transform = 'scale(1)';
        });
    });
});
