// Obtener elementos
const modal = document.getElementById("modal");
const openModal = document.getElementById("openModal");
const closeModal = document.getElementById("closeModal");

// Abrir modal
openModal.addEventListener("click", (e) => {
  e.preventDefault();
  modal.style.display = "flex";
});

// Cerrar modal al dar clic en la X
closeModal.addEventListener("click", () => {
  modal.style.display = "none";
});

// Cerrar modal si se hace clic fuera del contenido
window.addEventListener("click", (e) => {
  if (e.target === modal) {
    modal.style.display = "none";
  }
});