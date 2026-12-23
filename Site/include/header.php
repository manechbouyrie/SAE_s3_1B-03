<?php $currentRoute = $_GET['route'] ?? 'home';

if (!empty($_SESSION['changes_ok'])){
    echo'<p class="changes-ok" role="alert">'.htmlspecialchars($_SESSION['changes_ok'], ENT_QUOTES, 'UTF-8').'</p>';
    $_SESSION['changes_ok'] = null;
}

if (!empty($_SESSION['changes_error'])){
                echo'<p class="changes-error" role="alert">'.htmlspecialchars($_SESSION['changes_error'], ENT_QUOTES, 'UTF-8').'</p>';
                $_SESSION['changes_error'] = null;
}
if (!empty($_GET['msg'])){
                echo'<p class="changes-ok" role="alert">'.htmlspecialchars($_GET['msg'], ENT_QUOTES, 'UTF-8').'</p>';
                $_GET['msg'] = null;
}
?>
<link rel="stylesheet" href="/CSS/header.css"/>
<body class="body">
    <header class="spinova-header">
        <div class="container">
            <div class="spinova-header-inner">
                <!-- Logo -->
                <a href="index.php?route=home" class="spinova-logo">
                    <img src="images/logo.png" alt="Logo Spinova" class="spinova-logo-img" width="auto" height="auto">
                </a>

                <!-- Navigation principale -->
                <nav class="spinova-nav" aria-label="Navigation principale">
                    <a href="index.php?route=home"<?= $currentRoute === 'home' ? ' class="active" aria-current="page"' : '' ?>>Accueil</a>
                    <a href="index.php?route=catalogue"<?= $currentRoute === 'catalogue' ? ' class="active" aria-current="page"' : '' ?>>Catalogue</a>
                    <a href="index.php?route=initiation"<?= $currentRoute === 'initiation' ? ' class="active" aria-current="page"' : '' ?>>Initiation</a>
                    <a href="index.php?route=competition"<?= $currentRoute === 'competition' ? ' class="active" aria-current="page"' : '' ?>>Compétition</a>
                    <a href="index.php?route=accessoire"<?= $currentRoute === 'accessoire' ? ' class="active" aria-current="page"' : '' ?>>Accessoire</a>
                </nav>

                

                <!-- Recherche + Panier + Avatar avec menu déroulant -->
                <div class="spinova-actions">

                <!-- Barre de recherche -->
                <form action="index.php" method="get" class="spinova-search" role="search">
                    <button type="submit" aria-label="Lancer la recherche" title="Rechercher">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                    <input type="hidden" name="route" value="recherche">
                    <input
                        type="search"
                        id="search-input"
                        name="recherche"
                        value="<?= htmlspecialchars($_GET['recherche'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="Rechercher un produit..."
                        aria-label="Rechercher"
                        aria-autocomplete="list"
                        aria-controls="search-suggestions"
                        aria-expanded="false"
                        required
                    >
                    <div id="search-suggestions" class="search-suggestions" role="listbox" aria-label="Suggestions de produits" aria-live="polite" hidden></div>
                </form>
                <?php   
                    if (!isset($_SESSION['acces']) || $_SESSION['acces'] !== 'yes') {
                                echo '<a class="spinova-cart-btn" href="index.php?route=connexion" title="Panier" aria-label="Panier">';
                            }
                            else {
                            
                                echo '<a href="index.php?route=panier" class="spinova-cart-btn" title="Panier" aria-label="Panier">';
                            }
                    ?>
                    
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                    </a>

                    <div class="spinova-avatar-wrapper" id="avatarMenuContainer">
                        <button
                            type="button"
                            id="avatarBtn"
                            class="spinova-avatar-btn"
                            aria-haspopup="true"
                            aria-expanded="false"
                            title="Menu du compte"
                            aria-label="Menu du compte"
                        >
                        <img src="images/avatar.jpg" alt="Compte utilisateur">
                        </button>

                        <div id="avatarDropdownMenu" class="spinova-dropdown-menu" role="menu">
                            <?php
                            if (!isset($_SESSION['acces']) || $_SESSION['acces'] !== 'yes') {
                                echo '<a class="spinova-dropdown-item" href="index.php?route=connexion" role="menuitem">Connexion</a>';
                                echo '<a class="spinova-dropdown-item" href="index.php?route=inscription" role="menuitem">Inscription</a>';
                            }
                            else {

                                echo '<a class="spinova-dropdown-item" href="index.php?route=compte" role="menuitem">Mon compte</a>';
                                echo '<a class="spinova-dropdown-item" href="index.php?route=commandes" role="menuitem">Mes commandes</a>';
                                echo '<div class="spinova-dropdown-divider"></div>';
                                if(isset($_SESSION['admin']) && $_SESSION['admin'] == 'yes'){
                                    echo '<a class="spinova-dropdown-item" href="index.php?route=control-panel" role="menuitem">Control Panel</a>';
                                }
                                echo '<a class="spinova-dropdown-item danger" href="index.php?route=deconnexion" role="menuitem">Déconnexion</a>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('avatarBtn');
    const menu = document.getElementById('avatarDropdownMenu');
    const container = document.getElementById('avatarMenuContainer');

    if (!btn || !menu || !container) return;

    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = menu.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', String(isOpen));
    });

    document.addEventListener('click', (e) => {
        if (!container.contains(e.target)) {
            menu.classList.remove('is-open');
            btn.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            menu.classList.remove('is-open');
            btn.setAttribute('aria-expanded', 'false');
        }
    });
});
</script>
<script>
(() => {
    const form = document.querySelector('.spinova-search');
    const input = document.getElementById('search-input');
    const panel = document.getElementById('search-suggestions');
    if (!form || !input || !panel) return;

    let debounceTimer;
    let latestRequest = 0;

    const closeSuggestions = () => {
        window.clearTimeout(debounceTimer);
        latestRequest++;
        panel.replaceChildren();
        panel.hidden = true;
        input.setAttribute('aria-expanded', 'false');
    };

    const showMessage = (message) => {
        panel.replaceChildren();
        const status = document.createElement('p');
        status.className = 'search-suggestion-message';
        status.textContent = message;
        panel.append(status);
        panel.hidden = false;
        input.setAttribute('aria-expanded', 'true');
    };

    const renderSuggestions = (suggestions) => {
        panel.replaceChildren();
        if (!suggestions.length) {
            showMessage('Aucun produit trouvé.');
            return;
        }

        suggestions.forEach((product) => {
            const link = document.createElement('a');
            link.className = 'search-suggestion-item';
            link.href = `index.php?route=produit&id=${encodeURIComponent(product.id)}`;
            link.setAttribute('role', 'option');

            const name = document.createElement('span');
            name.className = 'search-suggestion-name';
            name.textContent = product.name;

            const details = document.createElement('span');
            details.className = 'search-suggestion-meta';
            details.textContent = `${product.category} · ${Number(product.price).toLocaleString('fr-FR', { style: 'currency', currency: 'EUR' })}`;

            link.append(name, details);
            panel.append(link);
        });

        panel.hidden = false;
        input.setAttribute('aria-expanded', 'true');
    };

    input.addEventListener('input', () => {
        window.clearTimeout(debounceTimer);
        const query = input.value.trim();
        const requestId = ++latestRequest;

        if (query.length < 2) {
            panel.replaceChildren();
            panel.hidden = true;
            input.setAttribute('aria-expanded', 'false');
            return;
        }

        debounceTimer = window.setTimeout(async () => {
            showMessage('Recherche…');
            try {
                const url = new URL(form.action, window.location.href);
                url.searchParams.set('route', 'recherche-suggestions');
                url.searchParams.set('q', query);
                const response = await fetch(url, { headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error('La recherche a échoué.');
                const suggestions = await response.json();
                if (requestId === latestRequest) renderSuggestions(suggestions);
            } catch (error) {
                if (requestId === latestRequest) showMessage('Suggestions momentanément indisponibles.');
            }
        }, 250);
    });

    input.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeSuggestions();
        } else if (event.key === 'ArrowDown') {
            const firstSuggestion = panel.querySelector('.search-suggestion-item');
            if (firstSuggestion) {
                event.preventDefault();
                firstSuggestion.focus();
            }
        }
    });

    panel.addEventListener('keydown', (event) => {
        const options = Array.from(panel.querySelectorAll('.search-suggestion-item'));
        const currentIndex = options.indexOf(document.activeElement);
        if (event.key === 'Escape') {
            closeSuggestions();
            input.focus();
        } else if (event.key === 'ArrowDown' && currentIndex < options.length - 1) {
            event.preventDefault();
            options[currentIndex + 1].focus();
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            if (currentIndex > 0) options[currentIndex - 1].focus();
            else input.focus();
        }
    });

    document.addEventListener('click', (event) => {
        if (!form.contains(event.target)) closeSuggestions();
    });
})();
</script>