<main class="page container pl-4 pr-4">
    <header class="page__header">
        <div>
            <h1 class="page__title">Productos</h1>
            <p class="page__subtitle">Encuentra accesorios que combinan contigo.</p>
        </div>
    </header>
    <div class="layout">
        <aside class="panel filters">
            <h2 class="panel__title">Filtrar productos</h2>
            <div class="field"><label class="field__label" for="search">Buscar</label><input class="field__input" id="search" type="search" placeholder="Ej. funda" /></div>
            <div class="field">
                <label class="field__label" for="category">Categoría</label
                ><select class="field__select" id="category">
                    <option>Todas</option>
                    <option>Fundas</option>
                    <option>Cargadores</option>
                    <option>Audífonos</option>
                </select>
            </div>
            <div class="field">
                <label class="field__label" for="price">Ordenar por</label
                ><select class="field__select" id="price">
                    <option>Más relevantes</option>
                    <option>Menor precio</option>
                    <option>Mayor precio</option>
                </select>
            </div>
            <button class="btn btn-secondary" type="button">Aplicar filtros</button>
        </aside>
        <section class="products-grid">
            <article class="product-card">
                <div class="product-card__media"><img src="img/funda.webp" alt="Funda de silicona premium" /></div>
                <div class="product-card__body">
                    <h2 class="product-card__name">Funda de silicona premium</h2>
                    <p class="product-card__meta">S/ 20.00</p>
                    <a class="btn btn-compra" href="producto.html">Ver producto →</a>
                </div>
            </article>
            <article class="product-card">
                <div class="product-card__media"><img src="img/funda.webp" alt="Funda protectora azul" /></div>
                <div class="product-card__body">
                    <h2 class="product-card__name">Funda protectora azul</h2>
                    <p class="product-card__meta">S/ 25.00</p>
                    <a class="btn btn-compra" href="producto.html">Ver producto →</a>
                </div>
            </article>
            <article class="product-card">
                <div class="product-card__media"><img src="img/funda.webp" alt="Funda transparente" /></div>
                <div class="product-card__body">
                    <h2 class="product-card__name">Funda transparente</h2>
                    <p class="product-card__meta">S/ 18.00</p>
                    <a class="btn btn-compra" href="producto.html">Ver producto →</a>
                </div>
            </article>
        </section>
    </div>
</main>