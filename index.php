<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';
$products = $pdo ->query('SELECT id, name, category, price FROM products ORDER BY id ASC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atelier Studio </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="#accueil">Atelier Studieo</a>
            <nav class="nav">
                <a href="#catalogue">Catalogue</a>
                <a href="#depenses">Depenses</a>
                <a href="#notes">Notes</a>
            </nav>
        </div>
    </header>

    <main>
        <section id="accuiel" class="hero">
            <div class="container hero-grid">
                <div>
                    <p class="pill">Full-Stack . php + MySQL</p>
                    <h1>Selection Skincare & Clothes + Suivi personnel.</h1>
                    <p class="lead">
                        Les produits viennent de MySQL, et chaque depense ou note est enregistree en base via PHP.
                    </p>
                    <div class="hero-actions">
                        <a class="btn primary" href="#catalogue">Explorer le Catalogue</a>
                        <a class="btn ghost" href="#depenses">Voir le total</a>
                    </div>
                </div>
                <div class="hero-card">
                    <span class="stat-label">Total depenses (MAD)</span>
                    <strong id="hero-total" class="stat-value">0.00 MAD</strong>
                    <span id="hero-count" class="stat-sub">0 operation enregistree</span>
                </div>
            </div>
        </section>
        <section id="catalogue" class="section">
            <div class="container">
                <div class="section-head">
                    <div>
                        <h2>Catalogue</h2>
                        <p class="muted">Filre par univers et ajoute un article au suivi des depenses.</p>
                    </div>
                    <div class="filters" id="catalog-filters">
                        <button type="button" class="chip active" data-cat="all">Tout</button>
                        <button type="button" class="chip" data-cat="skincare">Skincare</button>
                        <button type="button" class="chip" data-cat="clothes">Clothes</button>
                    </div>
                </div>
                <div id="catalog-grid" class="catalog-grid"></div>
            </div>
        </section>
        <section id="depenses" class="section alt">
            <div class="container">
                <div class="section-head">
                    <div>
                        <h2>Suivi des Depenses</h2>
                        <p class="muted">Stocke dans table <code>expenses</code>.</p>
                    </div>
                    <p class="total-box">Total : <strong id="expense-total">0.00</strong> MAD</p>
                </div>
                <form id="expense-form" class="card form-grid" action="">
                    <input id="exp-title" type="text" placeholder="Ex :  creme solaire, Trench..." required/>
                    <input type="number" name="" id="exp-amount" step="0.01" min="0.01" placeholder="Montant" required />
                    <select name="" id="exp-cat" aria-label="Categorie">
                        <option value="skincare">Skincare</option>
                        <option value="clothes">Clothes</option>
                        <option value="food">Food</option>
                        <option value="transport">Transport</option>
                        <option value="tools">Tools</option>
                    </select>
                    <button type="submit" class="btn primary">Ajouter</button>
                </form>
                <ul id="expense-list" class="list"></ul>
            </div>
        </section>
        <section id="notes" class="section">
            <div class="container">
                <div class="section-head">
                    <div>
                        <h2>Note rapides</h2>
                        <p class="muted"> Stockees dans  table <code>notes</code>.</p>
                    </div>
                    <input type="search" name="" id="notes-search" placeholder="Rechercher une note..."/>
                </div>
                <form action="" id="note-form" class="card note-form">
                    <input type="text" name="" id="note-title" placeholder="Titre..."required />
                    <input type="text" name="" id="note-text" placeholder="Idee, outfit, routine..." required />
                    <select name="" id="note-color" aria-label="Couleur">
                        <option value="#ffffff">Blanc</option>
                        <option value="#f3efe6">Beige</option>
                        <option value="#efedfc">Violet doux</option>
                        <option value="#eef7e3">Vert doux</option>
                    </select>
                    <button type="submit" class="btn primary">enregistrer</button>
                </form>
                <div id="notes-grid" class="notes-grid"></div>
            </div>
        </section>
    </main>
    <script>
        window.INITIAL_PRODUCTS = <?= json_encode($products, JSON_UNESCAPED_UNICODE) ?>;
    </script>
    <script src="app.js"></script>
    
</body>
</html>