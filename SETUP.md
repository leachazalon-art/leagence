# ÆMIS — WordPress Site Setup

## Stack

| Composant | Choix |
|-----------|-------|
| CMS | WordPress 6.4+ |
| Thème | `aemis-theme` (block theme FSE custom) |
| E-commerce | WooCommerce |
| Éditeur | Gutenberg natif (aucun page builder) |
| Police | Montserrat (Google Fonts) |
| PHP | 8.1+ |

---

## 1. Installation WordPress

```bash
wp core download --locale=fr_FR
wp config create --dbname=aemis --dbuser=root --dbpass=XXX
wp core install --url=https://aemis.com --title="ÆMIS" --admin_user=admin --admin_email=contact@aemis.com
```

## 2. Plugins à installer

```bash
# Obligatoires
wp plugin install woocommerce --activate
wp plugin install advanced-custom-fields --activate   # ou ACF Pro
wp plugin install wordpress-seo --activate            # Yoast SEO
wp plugin install redirection --activate              # Redirections 301

# Recommandés
wp plugin install wp-fastest-cache --activate
wp plugin install wp-smushit --activate
```

## 3. Activer le thème

```bash
cp -r aemis-theme /var/www/html/wp-content/themes/
wp theme activate aemis-theme
```

Le **Setup Wizard** s'exécute automatiquement à l'activation et crée :
- Toutes les pages (Accueil, Solutions, Academy, Marchés, Contact, formerly AMCAD/ITEST/WUPATEC…)
- La page d'accueil statique
- La structure de permaliens

## 4. Logo

Aller dans **Apparence → Personnaliser → Identité du site** et uploader le logo ÆMIS (SVG ou PNG transparent).

## 5. Structure de navigation (Apparence → Menus)

### Menu principal
- Solutions (dropdown: RF & Microwave / DC Power / Wireless / Intégrées)
- Marchés (dropdown: Défense & Espace / Télécom / Quantum / Semiconducteurs / Recherche)
- **Academy** ← mis en avant avec dégradé violet
- À propos
- Contact

### Menus footer
- Footer Solutions, Footer Company, Footer Legal

## 6. WooCommerce — Produits physiques

Categories à créer :
- **Chassis** (BiLT 5/14 slots)
- **Pulse IV System** (AM3100, AM3200, AM3242)
- **AW Generator**
- **Heating Plates**
- **Voltage Source**
- **Current Source**
- **Acquisition Module**
- **RF Instruments**
- **SW Control** (licences logicielles)
- **EXOCIS** (distribution)

## 7. Academy — Premiers contenus

Types de ressource (créés automatiquement) :
- Guide technique
- Étude de cas
- Livre blanc
- FAQ experte
- Vidéo & démo
- Note d'application

Domaines (créés automatiquement) :
- RF & Microwave
- DC Power & Reliability
- Wireless Connectivity
- Solutions intégrées
- Semiconducteurs
- Défense & Espace
- Quantum

Pour publier une ressource : **Academy → Ajouter une ressource**

## 8. Redirections 301 (plugin Redirection)

| Source | Destination |
|--------|-------------|
| `/amcad-mw/*` | `/solutions/rf-microwave` |
| `/itest/*` | `/solutions/dc-power` |
| `/wupatec/*` | `/solutions/wireless` |

## 9. Google Fonts (offline)

Télécharger les fichiers Montserrat depuis Google Fonts et les placer dans :
```
aemis-theme/assets/fonts/
  Montserrat-Light.woff2
  Montserrat-Regular.woff2
  Montserrat-Medium.woff2
  Montserrat-SemiBold.woff2
  Montserrat-Bold.woff2
  Montserrat-ExtraBold.woff2
```

Retirer ensuite l'enqueue Google Fonts dans `functions.php` (ligne ~30) et décommenter la déclaration `fontFace` dans `theme.json`.

---

## Architecture des URLs

```
/                          → Home
/solutions                 → Hub 4 piliers
/solutions/rf-microwave    → RF & Microwave Test
/solutions/dc-power        → DC Power & Reliability
/solutions/wireless        → Wireless Connectivity
/solutions/integrated      → Solutions intégrées
/boutique                  → Catalogue WooCommerce
/boutique/[produit]        → Fiche produit
/marches/[marche]          → Page marché
/academy                   → Hub bibliothèque technique
/academy/[slug]            → Ressource individuelle
/academy/type/[type]       → Filtre par type
/academy/domaine/[domaine] → Filtre par domaine
/news                      → Blog / Actualités (≠ Academy)
/a-propos                  → Brand story ÆMIS
/amcad                     → Page transition "formerly AMCAD"
/itest                     → Page transition "formerly ITEST"
/wupatec                   → Page transition "formerly WUPATEC"
/contact                   → Contact
```

## Distinction Academy vs News/Blog

| | Academy | News |
|---|---|---|
| CPT | `resource` | `post` (natif WP) |
| URL | `/academy/[slug]` | `/news/[slug]` |
| Objectif | Apprendre · Référence permanente | Informer · Actualité |
| Classement | Par type + domaine | Par date |
| Auteur | Ingénieur ÆMIS identifié | Équipe ÆMIS |
| Durée de vie | Evergreen | Éphémère |
| SEO | Pages piliers · E-E-A-T | Signal d'activité |
