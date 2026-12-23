const products = Array.isArray(window.INITIAL_PRODUCTS) ? window.INITIAL_PRODUCTS : [];

let activeCategory = "all";
let expenses = [];
let notes = [];

const catalogGrid = document.getElementById("catalog-grid");
const catalogFilters = document.querySelectorAll("#catalog-filters .chip");

const expForm = document.getElementById("expense-form");
const expTitle = document.getElementById("exp-title");
const expAmount = document.getElementById("exp-amount");
const expCat = document.getElementById("exp-cat");
const expList = document.getElementById("expense-list");
const expTotal = document.getElementById("expense-total");
const heroTotal = document.getElementById("hero-total");
const heroCount = document.getElementById("hero-count");

const noteForm = document.getElementById("note-form");
const noteTitle = document.getElementById("note-title");
const noteText = document.getElementById("note-text");
const noteColor = document.getElementById("note-color");
const noteSearch = document.getElementById("note-search");
const notesGrid = document.getElementById("notes-grid");


if (expForm && expTitle && expAmount && expCat) {
  expForm.addEventListener("submit", async (e) => {
    e.preventDefault();
    const title = expTitle.value.trim();
    const amount = Number(expAmount.value);
    const category = expCat.value.trim().toLowerCase();

    if (!title || Number.isNaN(amount) || amount <= 0) {
      return;
    }
    console.log("POST payload:",{title, amount, category});
    const res = await fetch("api/expenses.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ title, amount, category }),
    });
    const raw = await res.text();
    console.log("POST status & raw :", res.status, raw);
    if (!res.ok) {
      let err = {};
      try{
        err= JSON.parse(raw);
      }catch{}
      console.error("Expense POST failed:", res.status, err);
      return;
    }

    expTitle.value = "";
    expAmount.value = "";
    await fetchExpenses();
});
}
async function fetchExpenses() {
  const res = await fetch("api/expenses.php");
  expenses = await res.json();
  renderExpenses();
}

async function fetchNotes() {
  const res = await fetch("api/notes.php");
  notes = await res.json();
  renderNotes();
}

async function addExpense(title, amount, category) {
  const res = await fetch("api/expenses.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ title, amount: Number(amount), category }),
  });
  if (res.ok) await fetchExpenses();
}

async function deleteExpense(id) {
  const res = await fetch(`api/expenses.php?id=${encodeURIComponent(id)}`, {
    method: "DELETE",
  });
  if (res.ok) await fetchExpenses();
}

function renderCatalog() {
  const items = products.filter(
    (p) => activeCategory === "all" || p.category === activeCategory
  );
  catalogGrid.innerHTML = "";

  items.forEach((product) => {
    const card = document.createElement("article");
    card.className = "product-card";

    const top = document.createElement("div");
    const tag = document.createElement("span");
    tag.className = "tag";
    tag.textContent = product.category;

    const title = document.createElement("h3");
    title.textContent = product.name;
    title.style.margin = "0.25rem 0";

    const price = document.createElement("div");
    price.className = "price";
    price.textContent = `${Number(product.price).toFixed(2)} MAD`;

    top.append(tag, title, price);

    const btn = document.createElement("button");
    btn.type = "button";
    btn.className = "btn ghost small";
    btn.textContent = "Ajouter aux dépenses";
    btn.addEventListener("click", () => {
      addExpense(product.name, product.price, product.category);
    });

    card.append(top, btn);
    catalogGrid.append(card);
  });
}

function renderExpenses() {
  const sum = expenses.reduce((acc, item) => acc + Number(item.amount), 0);
  expTotal.textContent = sum.toFixed(2);
  heroTotal.textContent = `${sum.toFixed(2)} MAD`;
  heroCount.textContent = `${expenses.length} opération${expenses.length > 1 ? "s" : ""} enregistrée${expenses.length > 1 ? "s" : ""}`;

  expList.innerHTML = "";
  if (expenses.length === 0) {
    expList.innerHTML = "<li>Aucune dépense enregistrée pour le moment.</li>";
    return;
  }

  expenses.forEach((item) => {
    const li = document.createElement("li");

    const info = document.createElement("span");
    info.textContent = `${item.title} (${item.category})`;

    const right = document.createElement("div");
    right.style.display = "flex";
    right.style.alignItems = "center";
    right.style.gap = "0.5rem";

    const amount = document.createElement("strong");
    amount.textContent = `${Number(item.amount).toFixed(2)} MAD`;

    const del = document.createElement("button");
    del.type = "button";
    del.className = "btn ghost small";
    del.textContent = "×";
    del.addEventListener("click", () => deleteExpense(item.id));

    right.append(amount, del);
    li.append(info, right);
    expList.append(li);
  });
}

function renderNotes() {
  const q = (noteSearch?.value ?? "").trim().toLowerCase();
  const filtered = notes.filter(
    (n) =>
      !q ||
      n.title.toLowerCase().includes(q) ||
      n.body.toLowerCase().includes(q)
  );

  notesGrid.innerHTML = "";
  if (filtered.length === 0) {
    notesGrid.innerHTML = "<p class='muted'>Aucune note trouvée.</p>";
    return;
  }

  filtered.forEach((note) => {
    const card = document.createElement("article");
    card.className = "note-card";
    card.style.background = note.color || "#ffffff";

    const top = document.createElement("div");
    top.className = "note-top";

    const h3 = document.createElement("h3");
    h3.textContent = note.title;

    const del = document.createElement("button");
    del.type = "button";
    del.className = "btn ghost small";
    del.textContent = "×";
    del.addEventListener("click", async () => {
      const res = await fetch(`api/notes.php?id=${encodeURIComponent(note.id)}`, {
        method: "DELETE",
      });
      if (res.ok) await fetchNotes();
    });

    const p = document.createElement("p");
    p.textContent = note.body;

    top.append(h3, del);
    card.append(top, p);
    notesGrid.append(card);
  });
}

catalogFilters.forEach((chip) => {
  chip.addEventListener("click", () => {
    activeCategory = chip.dataset.cat;
    catalogFilters.forEach((c) => c.classList.toggle("active", c === chip));
    renderCatalog();
  });
});

/*expForm.addEventListener("submit", async (e) => {
  e.preventDefault();
  const title = expTitle.value.trim();
  const amount = Number(expAmount.value);
  if (!title || Number.isNaN(amount) || amount <= 0) return;
  await addExpense(title, amount, expCat.value);
  expTitle.value = "";
  expAmount.value = "";
});*/

noteForm.addEventListener("submit", async (e) => {
  e.preventDefault();
  const title = noteTitle.value.trim();
  const text = noteText.value.trim();
  if (!title || !text) return;

  const res = await fetch("api/notes.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ title, body: text, color: noteColor.value }),
  });

  if (res.ok) {
    noteTitle.value = "";
    noteText.value = "";
    await fetchNotes();
  }
});

if(noteSearch){
noteSearch.addEventListener("input", renderNotes);
}
renderCatalog();
fetchExpenses();
fetchNotes();