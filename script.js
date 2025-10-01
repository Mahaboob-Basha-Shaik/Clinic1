
document.addEventListener('DOMContentLoaded', () => {
    const slides = document.querySelectorAll('.slide');
    const heroSection = document.querySelector('.hero-section');
    let currentSlide = 0;

    function showSlide(index) {
        if (!slides[index]) return;
        const bg = slides[index].dataset.backgroundColor;
        heroSection.style.backgroundColor = bg;

        slides[currentSlide].classList.remove('active');
        slides[currentSlide].classList.add('leaving');

        setTimeout(() => {
            slides.forEach(sl => sl.classList.remove('leaving', 'active'));
            slides[index].classList.add('active');
            currentSlide = index;
        }, 500);
    }

    setInterval(() => showSlide((currentSlide + 1) % slides.length), 5000);

    const rotatingImages = document.querySelectorAll('.image-container-circle img');
    let curImg = 0;
    setInterval(() => {
        rotatingImages[curImg].classList.remove('active');
        curImg = (curImg + 1) % rotatingImages.length;
        rotatingImages[curImg].classList.add('active');
    }, 3000);

    const hamburger = document.querySelector('.hamburger-menu');
    const mainNav = document.querySelector('.main-nav');
    hamburger.addEventListener('click', () => mainNav.classList.toggle('active'));
    document.querySelectorAll('.main-nav a').forEach(link => {
        link.addEventListener('click', () => mainNav.classList.remove('active'));
    });

    showSlide(0);
});
