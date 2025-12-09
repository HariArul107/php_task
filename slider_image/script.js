const images = document.querySelectorAll('.carousel img');
const leftArrow = document.querySelector('.arrow.left');
const rightArrow = document.querySelector('.arrow.right');
let order = ['left', 'center', 'right'];
function updateClasses() {
  images.forEach((img, i) => {
    img.className = order[i];
  });
}

leftArrow.addEventListener('click', () => {
  order.unshift(order.pop());
  updateClasses();
});

rightArrow.addEventListener('click', () => {
  order.push(order.shift());
  updateClasses();
});

setInterval(() => {
  order.push(order.shift());
  updateClasses();
}, 3000);