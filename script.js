const state = {
  loggedIn: false,
  page: "home",
  searchQuery: "",
  selectedBookId: null,
  wishlist: [],
};

const books = [
  {
    id: "1",
    title: "Les Misérables",
    author: "Victor Hugo",
    year: 1862,
    genre: "Roman historique",
    pages: 1488,
    description:
      "Une fresque monumentale de la société française du XIXe siècle, à travers le destin de Jean Valjean, ancien forçat en quête de rédemption, et d'Inspecteur Javert, incarnation d'une justice aveugle.",
    coverColor: "#8B5E3C",
  },
  {
    id: "2",
    title: "Madame Bovary",
    author: "Gustave Flaubert",
    year: 1857,
    genre: "Roman réaliste",
    pages: 464,
    description:
      "Emma Bovary, femme d'un médecin de province, rêve d'une vie romanesque et passionnée que sa condition ne lui permet pas d'atteindre.",
    coverColor: "#4A6352",
  },
  {
    id: "3",
    title: "L'Étranger",
    author: "Albert Camus",
    year: 1942,
    genre: "Roman philosophique",
    pages: 186,
    description:
      "Meursault, employé de bureau à Alger, vit dans une indifférence absolue au monde qui l'entoure.",
    coverColor: "#C9913A",
  },
  {
    id: "4",
    title: "Le Père Goriot",
    author: "Honoré de Balzac",
    year: 1835,
    genre: "Roman réaliste",
    pages: 380,
    description:
      "Dans une pension parisienne de la Restauration, le père Goriot sacrifie tout pour ses filles ingrates.",
    coverColor: "#6B3A2A",
  },
  {
    id: "5",
    title: "Germinal",
    author: "Émile Zola",
    year: 1885,
    genre: "Roman naturaliste",
    pages: 592,
    description:
      "Étienne Lantier arrive dans une mine du Nord de la France et découvre la misère des mineurs.",
    coverColor: "#2C3E50",
  },
  {
    id: "6",
    title: "Voyage au bout de la nuit",
    author: "Louis-Ferdinand Céline",
    year: 1932,
    genre: "Roman",
    pages: 505,
    description:
      "Ferdinand Bardamu traverse la guerre, la colonisation et la misère sociale dans ce roman révolutionnaire.",
    coverColor: "#1C3124",
  },
  {
    id: "7",
    title: "La Princesse de Clèves",
    author: "Madame de La Fayette",
    year: 1678,
    genre: "Roman psychologique",
    pages: 224,
    description:
      "Considéré comme le premier roman psychologique français, cette œuvre retrace la passion inavouable d'une jeune femme mariée.",
    coverColor: "#7B6C8A",
  },
  {
    id: "8",
    title: "À la recherche du temps perdu",
    author: "Marcel Proust",
    year: 1913,
    genre: "Roman",
    pages: 3031,
    description:
      "En sept volumes, Proust déploie une méditation sur la mémoire, le temps, l'art et la société.",
    coverColor: "#3D5A6A",
  },
];

const popularSearches = [
  "Victor Hugo",
  "Gustave Flaubert",
  "Roman réaliste",
  "Émile Zola",
];

const select = (id) => document.getElementById(id);
const loginPage = select("loginPage");
const homePage = select("homePage");
const resultsPage = select("resultsPage");
const detailsPage = select("detailsPage");
const wishlistPage = select("wishlistPage");
const navbar = select("navbar");
const wishlistCount = select("wishlistCount");
const loginError = select("loginError");
const homeSearchInput = select("homeSearchInput");
const resultsSearchInput = select("resultsSearchInput");
const resultsHeading = select("resultsHeading");
const resultsGrid = select("resultsGrid");
const popularTags = select("popularTags");
const detailsCover = select("detailsCover");
const detailsGenre = select("detailsGenre");
const detailsTitle = select("detailsTitle");
const detailsAuthor = select("detailsAuthor");
const detailsMeta = select("detailsMeta");
const detailsDescription = select("detailsDescription");
const detailsWishlistButton = select("detailsWishlistButton");
const detailsBackButton = select("detailsBackButton");
const wishlistGrid = select("wishlistGrid");
const wishlistIntro = select("wishlistIntro");
const emptyWishlistActions = select("emptyWishlistActions");
const goSearchButton = select("goSearchButton");
const brandButton = select("brandButton");

const pageMap = {
  login: loginPage,
  home: homePage,
  results: resultsPage,
  details: detailsPage,
  wishlist: wishlistPage,
};

function setPage(page) {
  state.page = page;
  Object.values(pageMap).forEach((section) => section.classList.add("hidden"));
  if (pageMap[page]) {
    pageMap[page].classList.remove("hidden");
  }
  renderNavbar();
  renderCurrentPage();
}

function renderNavbar() {
  if (state.loggedIn) {
    navbar.classList.remove("hidden");
  } else {
    navbar.classList.add("hidden");
  }
  wishlistCount.textContent = state.wishlist.length.toString();
}

function searchBooks(query) {
  const q = query.trim().toLowerCase();
  if (!q) return [];
  return books.filter(
    (book) =>
      book.title.toLowerCase().includes(q) ||
      book.author.toLowerCase().includes(q) ||
      book.genre.toLowerCase().includes(q),
  );
}

function createBookCard(book) {
  const card = document.createElement("article");
  card.className = "book-card";

  const hero = document.createElement("div");
  hero.className = "book-card-hero";
  hero.style.backgroundColor = book.coverColor;
  const genre = document.createElement("p");
  genre.className = "book-card-genre";
  genre.textContent = book.genre;
  const title = document.createElement("h2");
  title.className = "book-card-title";
  title.textContent = book.title;
  hero.append(genre, title);

  const body = document.createElement("div");
  body.className = "book-card-body";
  const author = document.createElement("p");
  author.className = "book-card-author";
  author.textContent = book.author;
  const meta = document.createElement("p");
  meta.className = "book-card-meta";
  meta.textContent = `${book.year} · ${book.pages} pages`;
  const description = document.createElement("p");
  description.className = "book-card-description";
  description.textContent = book.description;
  const button = document.createElement("button");
  button.className = "card-button";
  button.textContent = "Voir les détails";
  button.addEventListener("click", () => {
    state.selectedBookId = book.id;
    setPage("details");
  });

  body.append(author, meta, description, button);
  card.append(hero, body);
  return card;
}

function renderHomeTags() {
  popularTags.innerHTML = "";
  popularSearches.forEach((tag) => {
    const button = document.createElement("button");
    button.className = "tag-pill";
    button.textContent = tag;
    button.addEventListener("click", () => {
      homeSearchInput.value = tag;
      performSearch(tag);
    });
    popularTags.append(button);
  });
}

function renderResults() {
  const query = state.searchQuery;
  resultsSearchInput.value = query;
  const results = searchBooks(query);
  resultsHeading.innerHTML = "";

  const heading = document.createElement("h1");
  if (query) {
    heading.innerHTML = `Résultats pour <em>« ${query} »</em>`;
  } else {
    heading.textContent = "Résultats de recherche";
  }
  resultsHeading.appendChild(heading);

  if (query && results.length > 0) {
    const count = document.createElement("span");
    count.textContent = `${results.length} ouvrage${results.length > 1 ? "s" : ""}`;
    resultsHeading.appendChild(count);
  }

  resultsGrid.innerHTML = "";
  if (query && results.length === 0) {
    const empty = document.createElement("div");
    empty.className = "book-card";
    empty.style.padding = "2rem";
    empty.innerHTML = `<h2>Aucun résultat trouvé</h2><p>Essayez un autre titre, auteur ou genre littéraire.</p>`;
    resultsGrid.appendChild(empty);
    return;
  }

  results.forEach((book) => resultsGrid.appendChild(createBookCard(book)));
}

function renderDetails() {
  const book = books.find((item) => item.id === state.selectedBookId);
  if (!book) return;
  detailsCover.style.backgroundColor = book.coverColor;
  detailsGenre.textContent = book.genre;
  detailsTitle.textContent = book.title;
  detailsAuthor.textContent = book.author;
  detailsDescription.textContent = book.description;
  detailsMeta.innerHTML = "";

  ["Année", "Pages", "Genre"].forEach((label) => {
    const value = document.createElement("div");
    const title = document.createElement("p");
    title.textContent = label;
    title.style.margin = "0 0 0.35rem";
    title.style.fontSize = "0.7rem";
    title.style.color = "var(--muted-foreground)";
    const content = document.createElement("p");
    content.style.margin = "0";
    if (label === "Année") content.textContent = book.year.toString();
    if (label === "Pages") content.textContent = `${book.pages}`;
    if (label === "Genre") content.textContent = book.genre;
    value.append(title, content);
    detailsMeta.appendChild(value);
  });

  const isInWishlist = state.wishlist.includes(book.id);
  detailsWishlistButton.textContent = isInWishlist
    ? "✓ Dans ma liste de lecture"
    : "+ Ajouter à ma liste de lecture";
  detailsWishlistButton.addEventListener("click", () => {
    toggleWishlist(book.id);
    renderDetails();
  });
}

function renderWishlist() {
  wishlistGrid.innerHTML = "";
  const wishlistBooks = books.filter((book) =>
    state.wishlist.includes(book.id),
  );
  wishlistIntro.textContent =
    wishlistBooks.length === 0
      ? "Votre liste est vide"
      : `${wishlistBooks.length} ouvrage${wishlistBooks.length > 1 ? "s" : ""} sélectionné${wishlistBooks.length > 1 ? "s" : ""}`;

  if (wishlistBooks.length === 0) {
    emptyWishlistActions.classList.remove("hidden");
  } else {
    emptyWishlistActions.classList.add("hidden");
    wishlistBooks.forEach((book) => {
      const card = createBookCard(book);
      const removeButton = document.createElement("button");
      removeButton.className = "secondary-button";
      removeButton.textContent = "Retirer de la liste";
      removeButton.style.marginTop = "1rem";
      removeButton.addEventListener("click", () => {
        toggleWishlist(book.id);
      });
      card.querySelector(".book-card-body").append(removeButton);
      wishlistGrid.appendChild(card);
    });
  }
}

function toggleWishlist(bookId) {
  if (state.wishlist.includes(bookId)) {
    state.wishlist = state.wishlist.filter((id) => id !== bookId);
  } else {
    state.wishlist.push(bookId);
  }
  renderNavbar();
  if (state.page === "wishlist") renderWishlist();
}

function renderCurrentPage() {
  if (state.page === "results") {
    renderResults();
  }
  if (state.page === "details") {
    renderDetails();
  }
  if (state.page === "wishlist") {
    renderWishlist();
  }
}

function performSearch(query) {
  state.searchQuery = query.trim();
  state.page = "results";
  setPage("results");
}

select("loginForm").addEventListener("submit", (event) => {
  event.preventDefault();
  const email = select("emailInput").value.trim();
  const password = select("passwordInput").value;

  loginError.classList.add("hidden");
  if (!email || !password) {
    loginError.textContent = "Veuillez remplir tous les champs.";
    loginError.classList.remove("hidden");
    return;
  }
  if (password.length < 6) {
    loginError.textContent =
      "Le mot de passe doit contenir au moins 6 caractères.";
    loginError.classList.remove("hidden");
    return;
  }

  select("loginSubmit").textContent = "Connexion en cours…";
  select("loginSubmit").disabled = true;
  setTimeout(() => {
    state.loggedIn = true;
    select("loginSubmit").textContent = "Se connecter";
    select("loginSubmit").disabled = false;
    setPage("home");
  }, 800);
});

select("homeSearchForm").addEventListener("submit", (event) => {
  event.preventDefault();
  performSearch(homeSearchInput.value);
});

select("resultsSearchForm").addEventListener("submit", (event) => {
  event.preventDefault();
  performSearch(resultsSearchInput.value);
});

Array.from(document.querySelectorAll(".nav-button")).forEach((button) => {
  button.addEventListener("click", () => {
    setPage(button.dataset.page);
  });
});

brandButton.addEventListener("click", () => setPage("home"));

detailsBackButton.addEventListener("click", () => setPage("results"));
goSearchButton.addEventListener("click", () => setPage("home"));

renderHomeTags();
setPage("login");
