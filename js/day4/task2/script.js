let images = [
  "imgs/img1.jpeg",
  "imgs/img2.jpeg",
  "imgs/img3.jpeg",
  "imgs/img4.jpeg",
  "imgs/img5.jpeg",
  "imgs/img6.jpeg"
];

let index = 0;
let interval;

function showImage() {
  document.getElementById("slide").src = images[index];
}

function next() {
  index = (index + 1) % images.length;
  showImage();
}

function prev() {
  index = (index - 1 + images.length) % images.length;
  showImage();
}

function play() {
  interval = setInterval(next, 2000);  
}

function stop() {
  clearInterval(interval);
}
