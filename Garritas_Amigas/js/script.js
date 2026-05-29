/* Sidebar script */

// Almacena la última posición de scroll
let lastScrollTop = 0; 
const sidebar = document.getElementById('sidebar');
const content = document.getElementById('content');

function toggleSidebar() {
    sidebar.classList.toggle('active'); // Cambia la clase para mostrar u ocultar el sidebar

    // Desplazar el contenido principal
    if (sidebar.classList.contains('active')) {
        sidebar.style.left = '0'; // Mostrar el sidebar
        content.style.marginLeft = '250px'; // Desplaza el contenido principal
    } else {
        sidebar.style.left = '-250px'; // Ocultar el sidebar
        content.style.marginLeft = '0'; // Restablece el margen
    }
}

// Agregar un evento de scroll
window.addEventListener('scroll', function() {
    const scrollTop = window.pageYOffset || document.documentElement.scrollTop; // Posición actual de scroll

    if (scrollTop > lastScrollTop) {
        // Si se hace scroll hacia abajo
        sidebar.style.transform = 'translateX(-100%)'; // Oculta el sidebar
        content.style.marginLeft = '0'; // Asegúrate de que el contenido no esté desplazado
    } else {
        // Si se hace scroll hacia arriba
        if (sidebar.classList.contains('active')) {
            sidebar.style.transform = 'translateX(0)'; // Muestra el sidebar si está activo
            content.style.marginLeft = '250px'; // Mantiene el desplazamiento del contenido
        }
    }

    lastScrollTop = scrollTop; // Actualiza la última posición de scroll
});


    function changeImage(button, direction) {
        const slider = button.parentElement.querySelector('.image-container');
        const images = slider.querySelectorAll('.slide');

        // Obtener el índice de la imagen activa
        let currentIndex = Array.from(images).findIndex(img => img.classList.contains('active'));

        // Calcular el nuevo índice
        let newIndex = (currentIndex + direction + images.length) % images.length; // Rollover

        // Actualizar las clases de las imágenes
        if (currentIndex !== -1) {
            images[currentIndex].classList.remove('active');
        }
        images[newIndex].classList.add('active');

        // Desplazar el contenedor de imágenes
        const translateX = -newIndex * 100; // Mueve el contenedor de imágenes
        slider.style.transform = `translateX(${translateX}%)`;
    }

    // Inicializa la primera imagen como activa
    document.querySelectorAll('.image-slider').forEach(slider => {
        const images = slider.querySelectorAll('.slide');
        if (images.length > 0) {
            images[0].classList.add('active');
        }
    });
   /* carrusel */

   document.addEventListener('DOMContentLoaded', () => {
    const images = document.querySelector('.carousel-images');
    const prevButton = document.querySelector('.carousel-button.prev');
    const nextButton = document.querySelector('.carousel-button.next');
    const totalImages = document.querySelectorAll('.carousel-images img').length;
  
    let currentIndex = 0;
  
    function showImage(index) {
      const height = images.querySelector('img').clientHeight;
      images.style.transform = `translateY(${-height * index}px)`;
    }
  
    prevButton.addEventListener('click', () => {
      currentIndex = (currentIndex === 0) ? totalImages - 1 : currentIndex - 1;
      showImage(currentIndex);
    });
  
    nextButton.addEventListener('click', () => {
      currentIndex = (currentIndex === totalImages - 1) ? 0 : currentIndex + 1;
      showImage(currentIndex);
    });
  });
  

  /* COnocer Historia */
/* mostrar publicacion */
   // Función para manejar el clic en el botón "Conoce su historia"
  


 /* loginyregister */

 document.getElementById("btn__iniciar-sesion").addEventListener("click", iniciarSesion);
document.getElementById("btn__registrarse").addEventListener("click", register);
window.addEventListener("resize", anchoPage);

//Declarando variables
var formulario_login = document.querySelector(".formulario__login");
var formulario_register = document.querySelector(".formulario__register");
var contenedor_login_register = document.querySelector(".contenedor__login-register");
var caja_trasera_login = document.querySelector(".caja__trasera-login");
var caja_trasera_register = document.querySelector(".caja__trasera-register");

    //FUNCIONES

function anchoPage(){

    if (window.innerWidth > 850){
        caja_trasera_register.style.display = "block";
        caja_trasera_login.style.display = "block";
    }else{
        caja_trasera_register.style.display = "block";
        caja_trasera_register.style.opacity = "1";
        caja_trasera_login.style.display = "none";
        formulario_login.style.display = "block";
        contenedor_login_register.style.left = "0px";
        formulario_register.style.display = "none";   
    }
}

anchoPage();

    function iniciarSesion(){
        if (window.innerWidth > 850){
            formulario_login.style.display = "block";
            contenedor_login_register.style.left = "10px";
            formulario_register.style.display = "none";
            caja_trasera_register.style.opacity = "1";
            caja_trasera_login.style.opacity = "0";
        }else{
            formulario_login.style.display = "block";
            contenedor_login_register.style.left = "0px";
            formulario_register.style.display = "none";
            caja_trasera_register.style.display = "block";
            caja_trasera_login.style.display = "none";
        }
    }

    function register(){
        if (window.innerWidth > 850){
            formulario_register.style.display = "block";
            contenedor_login_register.style.left = "410px";
            formulario_login.style.display = "none";
            caja_trasera_register.style.opacity = "0";
            caja_trasera_login.style.opacity = "1";
        }else{
            formulario_register.style.display = "block";
            contenedor_login_register.style.left = "0px";
            formulario_login.style.display = "none";
            caja_trasera_register.style.display = "none";
            caja_trasera_login.style.display = "block";
            caja_trasera_login.style.opacity = "1";
        }
}
document.getElementById('register_form').addEventListener('submit', function(event) {
    const selectedValue = document.getElementById('tipoRol').value;
    console.log('Valor seleccionado:', selectedValue); // Muestra el valor en la consola
});