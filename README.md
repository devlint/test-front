# Test Technique Frontend - Laravel + jQuery/AlpineJS → Vue.js

> 🎯 **Objectif :** Évaluer la capacité du candidat à migrer du code jQuery/AlpineJS vers Vue.js 3

## 📋 Sommaire

- [Description](#description)
- [Technologies](#technologies)
- [Installation](#installation)
- [Architecture](#architecture)
- [Mission du candidat](#mission-du-candidat)
- [Critères d'évaluation](#critères-dévaluation)
- [Licence](#licence)

## Description

Ce projet est un **test technique de recrutement frontend** conçu pour évaluer les compétences d'un développeur frontend sur :

- La migration de code legacy (jQuery/AlpineJS) vers Vue.js 3
- L'architecture de composants Vue
- La gestion du state et de la réactivité
- L'intégration de librairies tierces (Chart.js, DataTables)
- Les bonnes pratiques Vue.js

Le projet contient un **dashboard commercial** fonctionnel avec :
- ✅ 4 cartes statistiques animées (jQuery)
- ✅ 1 graphique interactif avec changement de type (AlpineJS + Chart.js)
- ✅ 1 tableau de données avec recherche, tri, pagination (jQuery DataTables)
- ✅ API Laravel pour les données
- ✅ Vue.js 3 pré-configuré et prêt à l'emploi

## Technologies

### Backend
- Laravel 11
- SQLite (base de données)
- PHP 8.2+

### Frontend
- **Vite** - Build tool moderne
- **Tailwind CSS** - Framework CSS utility-first
- **jQuery** - Librairie JavaScript (legacy, à migrer)
- **AlpineJS** - Framework JavaScript léger (legacy, à migrer)
- **Vue.js 3** - Framework JavaScript progressif (cible de migration)
- **Chart.js** - Bibliothèque de graphiques
- **DataTables** - Plugin jQuery pour tableaux (à migrer)

## Installation

### 🚀 Installation rapide (recommandé)

Une seule commande pour tout installer :

```bash
bash install.sh
```

Ce script va automatiquement :
- ✅ Vérifier que tous les prérequis sont installés
- ✅ Installer les dépendances PHP (Composer)
- ✅ Installer les dépendances Node (npm)
- ✅ Configurer l'environnement (.env)
- ✅ Générer la clé d'application Laravel
- ✅ Créer et peupler la base de données (75 entrées de test)
- ✅ Compiler les assets

Ensuite, il suffit de lancer :
```bash
# Terminal 1 : Serveur de développement Vite
npm run dev

# Terminal 2 : Serveur Laravel
php artisan serve
```

Puis ouvrir [http://localhost:8000](http://localhost:8000) dans votre navigateur.

---

### Prérequis

- PHP 8.2 ou supérieur
- Composer
- Node.js 18+ et npm
- SQLite

### Installation manuelle (alternative)

```bash
# 1. Cloner le repository (ou extraire l'archive)
cd recruitment-test

# 2. Installer les dépendances PHP
composer install

# 3. Installer les dépendances Node
npm install

# 4. Copier le fichier .env
cp .env.example .env

# 5. Générer la clé d'application
php artisan key:generate

# 6. Créer la base de données et peupler
php artisan migrate:fresh --seed

# 7. Compiler les assets
npm run dev

# 8. (Dans un autre terminal) Démarrer le serveur
php artisan serve

# 9. Ouvrir le navigateur
# http://localhost:8000
```

### Commandes utiles

```bash
# Développement (hot reload)
npm run dev

# Build production
npm run build

# Rafraîchir la base de données
php artisan migrate:fresh --seed
```

## Architecture

```
recruitment-test/
├── app/
│   ├── Http/Controllers/
│   │   └── DashboardController.php      # Contrôleur du dashboard
│   └── Models/
│       └── SaleData.php                  # Modèle des ventes
├── database/
│   ├── migrations/
│   │   └── *_create_sales_data_table.php
│   └── seeders/
│       └── SalesDataSeeder.php           # 75 entrées de test
├── resources/
│   ├── css/
│   │   └── app.css                       # Styles Tailwind + customs
│   ├── js/
│   │   ├── app.js                        # Point d'entrée principal
│   │   ├── jquery/
│   │   │   └── stats-cards.js            # Cartes stats (à migrer)
│   │   ├── alpine/
│   │   │   └── chart-component.js        # Graphique (à migrer)
│   │   └── vue/
│   │       ├── app.vue.js                # Bootstrap Vue (commenté)
│   │       ├── components/
│   │       │   ├── StatsCard.vue         # Exemple composant
│   │       │   ├── Chart.vue             # Exemple composant
│   │       │   └── DataTable.vue         # Exemple composant
│   │       └── README.md                 # Guide du candidat
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php             # Layout principal
│       └── dashboard/
│           └── index.blade.php           # Page dashboard
├── routes/
│   └── web.php                           # Routes web
├── package.json                          # Dépendances npm
├── vite.config.js                        # Config Vite + Vue
├── tailwind.config.js                    # Config Tailwind
└── README.md                             # Ce fichier
```

## Mission du candidat

### 🎯 Objectif principal

**Migrer les composants jQuery et AlpineJS vers Vue.js 3**, en conservant toutes les fonctionnalités existantes.

### 📝 Composants à migrer

1. **Cartes statistiques** (Priority: HIGH)
   - Actuellement : jQuery (`resources/js/jquery/stats-cards.js`)
   - Fonctionnalités : Animation flip, compteur animé, formatage conditionnel
   - À faire : Créer un composant Vue `StatsCard.vue` réutilisable

2. **Graphique interactif** (Priority: MEDIUM)
   - Actuellement : AlpineJS (`resources/js/alpine/chart-component.js`)
   - Fonctionnalités : Changement de type (bar/line/pie/doughnut), Chart.js
   - À faire : Créer un composant Vue `Chart.vue` avec intégration Chart.js

3. **Tableau de données** (Priority: LOW, mais BONUS)
   - Actuellement : jQuery DataTables (dans `resources/js/app.js`)
   - Fonctionnalités : Recherche, tri, pagination, AJAX
   - À faire : Créer un composant Vue `DataTable.vue` ou utiliser une librairie Vue

### 📚 Ressources fournies

- ✅ Vue.js 3 déjà installé dans `package.json`
- ✅ Configuration Vite prête pour Vue
- ✅ Composants exemples (commentés) dans `resources/js/vue/components/`
- ✅ Guide détaillé dans `resources/js/vue/README.md`
- ✅ API REST fonctionnelle (`/api/sales-data`)

### ⏱️ Durée estimée

- **Minimum viable :** 2-3 heures (cartes + graphique)
- **Complet :** 4-5 heures (cartes + graphique + datatable)

## Critères d'évaluation

Le candidat sera évalué sur les points suivants :

### 1. Architecture et qualité du code (35%)

- ✅ Organisation claire des composants
- ✅ Séparation des responsabilités (props, computed, methods)
- ✅ Réutilisabilité des composants
- ✅ Code lisible et maintenable
- ✅ Respect des conventions Vue.js

### 2. Fonctionnalités (30%)

- ✅ Toutes les features existantes fonctionnent
- ✅ Pas de régressions
- ✅ Gestion des cas d'erreur
- ✅ États de chargement

### 3. Réactivité et State (20%)

- ✅ Utilisation appropriée de `ref`/`reactive`/`computed`
- ✅ Pas de re-renders inutiles
- ✅ Watchers utilisés à bon escient
- ✅ Props et events bien définis

### 4. Intégration librairies tierces (10%)

- ✅ Chart.js correctement intégré dans Vue
- ✅ Lifecycle hooks appropriés
- ✅ Nettoyage des ressources (onUnmounted)

### 5. Bonnes pratiques (5%)

- ✅ Utilisation de la Composition API (recommandé)
- ✅ TypeScript (bonus si utilisé)
- ✅ Accessibilité (bonus)
- ✅ Tests unitaires (bonus)

### Grille de notation

| Critère | Points | Description |
|---------|---------|-------------|
| **Architecture** | /35 | Qualité, organisation, réutilisabilité |
| **Fonctionnalités** | /30 | Tout fonctionne comme avant |
| **Réactivité** | /20 | State management, computed, watchers |
| **Intégration** | /10 | Chart.js et autres librairies |
| **Bonus** | /5 | TypeScript, tests, accessibilité |
| **TOTAL** | **/100** | |

**Seuil de réussite :** 60/100

## Questions fréquentes (FAQ)

### Pour le candidat

**Q: Dois-je migrer les 3 composants ?**  
R: Idéalement oui, mais si vous manquez de temps, priorisez : 1) Stats cards, 2) Graphique, 3) DataTable

**Q: Puis-je utiliser une librairie de composants Vue ?**  
R: Oui, mais ce n'est pas l'objectif principal. On évalue votre capacité à créer des composants.

**Q: Dois-je utiliser TypeScript ?**  
R: Non ce n'est pas obligatoire, mais c'est un bonus.

**Q: Puis-je modifier la structure du projet ?**  
R: Oui, tant que les fonctionnalités restent identiques.

### Pour l'évaluateur

**Q: Comment lancer le test ?**  
R: Suivez les instructions dans [Installation](#installation). Consultez `EVALUATOR_GUIDE.md` pour plus de détails.

**Q: Quelle est la durée recommandée ?**  
R: 3-4 heures pour un test complet.

**Q: Le candidat peut-il utiliser internet ?**  
R: Oui, c'est un test en conditions réelles.

## Support

Pour toute question concernant ce test :

- 📧 Consulter le guide : `resources/js/vue/README.md`
- 📊  Voir les exemples de composants dans `resources/js/vue/components/`
- 🔍 Consulter la documentation Vue.js : https://vuejs.org/

## Licence

Ce projet est un test technique de recrutement. Tous droits réservés.
