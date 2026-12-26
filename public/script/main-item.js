const header = document.querySelector("header");

window.addEventListener("scroll", function () {
  header.classList.toggle("sticky", this.window.scrollY > 0);
});

let currentPage = 1;
const itemsPerPage = 9;
const rows = document.querySelectorAll(".row");
const prevPageTop = document.getElementById("prevPageTop");
const nextPageTop = document.getElementById("nextPageTop");
const prevPageBottom = document.getElementById("prevPageBottom");
const nextPageBottom = document.getElementById("nextPageBottom");

function showItems() {
  const startIndex = (currentPage - 1) * itemsPerPage;
  const endIndex = startIndex + itemsPerPage;

  for (let i = 0; i < rows.length; i++) {
    rows[i].style.display = "none";
  }
  for (let i = startIndex; i < endIndex && i < rows.length; i++) {
    rows[i].style.display = "grid";
  }
}

nextPageTop.addEventListener("click", function () {
  currentPage++;
  showItems();
  scrollToTop();
});

prevPageTop.addEventListener("click", function () {
  currentPage--;
  showItems();
  scrollToTop();
});

nextPageBottom.addEventListener("click", function () {
  currentPage++;
  showItems();
  scrollToTop();
});

prevPageBottom.addEventListener("click", function () {
  currentPage--;
  showItems();
  scrollToTop();
});

showItems();

function scrollToTop() {
  window.scrollTo({
    top: 0,
    behavior: "smooth",
  });
}
