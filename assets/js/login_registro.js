document.addEventListener("DOMContentLoaded", () => {
  const inputs = document.querySelectorAll(".input-field");
  const toggleBtns = document.querySelectorAll(".toggle");
  const main = document.querySelector("main");
  const bullets = document.querySelectorAll(".bullets span");
  const images = document.querySelectorAll(".image");
  const textGroup = document.querySelector(".text-group");

  // Añadir y eliminar clase 'active' a los campos de entrada
  inputs.forEach((inp) => {
    inp.addEventListener("focus", () => {
      inp.classList.add("active");
    });
    inp.addEventListener("blur", () => {
      if (inp.value !== "") return;
      inp.classList.remove("active");
    });
  });

  // Alternar clase 'sign-up-mode' en main
  toggleBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      main.classList.toggle("sign-up-mode");
    });
  });

  // Función para mover el slider
  function moveSlider(index) {
    images.forEach((img) => img.classList.remove("show"));
    document.querySelector(`.img-${index}`).classList.add("show");

    textGroup.style.transform = `translateY(${-(index - 1) * 2.2}rem)`;

    bullets.forEach((bull) => bull.classList.remove("active"));
    bullets[index - 1].classList.add("active");
  }

  // Manejar clics en bullets
  bullets.forEach((bullet) => {
    bullet.addEventListener("click", function() {
      let index = parseInt(this.dataset.value);
      moveSlider(index);
      currentIndex = index; // Actualizar el índice actual
    });
  });

  // Auto slider functionality
  let currentIndex = 1;
  const totalSlides = bullets.length;

  function autoSlide() {
    moveSlider(currentIndex);
    currentIndex = currentIndex < totalSlides ? currentIndex + 1 : 1;
  }

  setInterval(autoSlide, 3000); // Cambiar de diapositiva cada 3 segundos

  // Iniciar el slider automáticamente al cargar la página
  moveSlider(currentIndex);
});
