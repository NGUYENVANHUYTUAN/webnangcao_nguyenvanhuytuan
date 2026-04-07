document.addEventListener('DOMContentLoaded', () => {
    const searchBtn = document.querySelector('.search-box button');
    const searchInput = document.querySelector('.search-box input');

    searchBtn.addEventListener('click', () => {
        if (searchInput.value.trim() !== '') {
            alert(`Đang tìm kiếm cho: ${searchInput.value}`);
        } else {
            alert('Vui lòng nhập từ khóa tìm kiếm');
        }
    });

    // Suble scroll reveal or hover effects can be added here
    const cards = document.querySelectorAll('.category-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.style.borderColor = '#fac400';
        });
        card.addEventListener('mouseleave', () => {
            card.style.borderColor = 'transparent';
        });
    });
});
