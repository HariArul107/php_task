let slides = document.querySelectorAll('.slide');
let dots = document.querySelectorAll('.dot');
let index = 0;
let slideInterval;
function showSlide(i) {
    slides.forEach(slide => slide.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));
    slides[i].classList.add('active');
    dots[i].classList.add('active');
}
function nextSlide() {
    index = (index + 1);
    if (index >= slides.length) {
        index = 0;
    }
    showSlide(index);
}
function prevSlide() {
    index = index - 1
    if (index < 0) {
        index = slides.length - 1;
    }
    showSlide(index);
}
for (let i = 0; i < dots.length; i++) {
    dots[i].onclick = () => {
        index = i;
        showSlide(i);
    };
}
function startAutoSlide(time) {
    slideInterval = setInterval(nextSlide, time);
}

function setAutoSlide() {
    let userTime = document.getElementById("timeInput").value;
    let interval = userTime * 1000;
    clearInterval(slideInterval); 
    index = 0;
    startAutoSlide(interval);
}
startAutoSlide(3000);

