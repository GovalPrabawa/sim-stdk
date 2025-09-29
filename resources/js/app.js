// import './bootstrap';
// import 'bootstrap'
// import 'boxicons'
// function initSidebarToggle() {
//   const hamBurger = document.querySelector(".toggle-btn");
//   if (!hamBurger) return; // Cegah error jika elemen tidak ditemukan

//   hamBurger.removeEventListener("click", toggleSidebar); // Hapus listener lama agar tidak duplikat
//   hamBurger.addEventListener("click", toggleSidebar);
// }

// function toggleSidebar() {
//   document.querySelector("#sidebar").classList.toggle("collapsed");
// }

// // Pasang event listener pertama kali saat halaman dimuat
// document.addEventListener("DOMContentLoaded", initSidebarToggle);

// // Pasang ulang setiap kali navigasi Livewire terjadi
// document.addEventListener("livewire:navigated", initSidebarToggle);


import './bootstrap';
import 'bootstrap'
import 'boxicons'

function initSidebarToggle() {
  const hamBurger = document.querySelector(".toggle-btn");
  if (!hamBurger) return;

  hamBurger.removeEventListener("click", toggleSidebar);
  hamBurger.addEventListener("click", toggleSidebar);
}

function toggleSidebar() {
  const sidebar = document.querySelector("#sidebar");
  sidebar.classList.toggle("collapsed");

  // Simpan state ke localStorage
  if (sidebar.classList.contains("collapsed")) {
    localStorage.setItem("sidebar-collapsed", "true");
  } else {
    localStorage.setItem("sidebar-collapsed", "false");
  }
}

// Terapkan state saat halaman dimuat
function applySidebarState() {
  const sidebar = document.querySelector("#sidebar");
  if (!sidebar) return;

  const collapsed = localStorage.getItem("sidebar-collapsed");
  if (collapsed === "true") {
    sidebar.classList.add("collapsed");
  } else {
    sidebar.classList.remove("collapsed");
  }
}

document.addEventListener("DOMContentLoaded", () => {
  applySidebarState();
  initSidebarToggle();
});

document.addEventListener("livewire:navigated", () => {
  applySidebarState();
  initSidebarToggle();
});

