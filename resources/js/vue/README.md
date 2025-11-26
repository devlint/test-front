# Migration vers Vue.js - Guide du Candidat

## 🎯 Objectif

Bienvenue dans ce test technique ! Votre mission est de **migrer progressivement les composants jQuery et AlpineJS du dashboard vers Vue.js 3**.

## 📁 Architecture actuelle

Le dashboard contient trois sections principales :

### 1. Cartes statistiques (jQuery)
- **Fichier :** `resources/js/jquery/stats-cards.js`
- **Fonctionnalités :**
  - Animation flip au clic
  - Compteur animé des valeurs
  - Rafraîchissement automatique toutes les 30s
  - Formatage conditionnel (currency, percent, number)

### 2. Graphique (AlpineJS)
- **Fichier :** `resources/js/alpine/chart-component.js`
- **Fonctionnalités :**
  - Changement de type de graphique (bar, line, pie, doughnut)
  - Intégration Chart.js
  - Rafraîchissement des données
  - Réactivité Alpine

### 3. DataTable (jQuery DataTables)
- **Fichier :** `resources/js/app.js` (initialisation)
- **Fonctionnalités :**
  - Chargement via AJAX
  - Recherche, tri, pagination
  - Formatage des colonnes
  - Localisation française

## 🚀 Vue.js est prêt !

Vue 3 est déjà installé et configuré. Vous n'avez **aucune installation à faire**.

### Configuration existante

- ✅ Vue 3 installé (`package.json`)
- ✅ Plugin Vite configuré (`vite.config.js`)
- ✅ Alias de chemins définis (`@`, `@components`, etc.)
- ✅ Point d'entrée préparé (`resources/js/vue/app.vue.js`)

### Composants exemples fournis

Nous vous fournissons des **composants Vue examples déjà codés** (mais commentés) pour vous guider :

1. **`resources/js/vue/components/StatsCard.vue`**
   - Composant carte statistique
   - Props, computed, et méthodes
   - Animation avec Composition API

2. **`resources/js/vue/components/Chart.vue`**
   - Composant graphique avec Chart.js
   - Lifecycle hooks
   - Watch pour la réactivité

3. **`resources/js/vue/components/DataTable.vue`**
   - Composant tableau de données
   - Appels API
   - Gestion du state (loading, error)
   - Pagination côté client

**⚠️ Important :** Ces composants sont des exemples. Vous pouvez les utiliser comme base ou créer votre propre architecture.

## 📝 Étapes recommandées

### Étape 1 : Activer Vue.js

1. Décommentez le fichier `resources/js/vue/app.vue.js`
2. Ajoutez l'entrée Vue dans `vite.config.js` (déjà préparé, il suffit de décommenter)
3. Optionnel : Ajoutez `@vite(['resources/js/vue/app.vue.js'])` dans le layout pour monter Vue

### Étape 2 : Commencer par une carte statistique

1. Décommentez (ou recréez) le composant `StatsCard.vue`
2. Importez-le dans `app.vue.js`
3. Montez-le sur un élément du DOM ou remplacez une des cartes jQuery
4. Testez que ça fonctionne

### Étape 3 : Migrer le graphique

1. Décommentez (ou recréez) le composant `Chart.vue`
2. Assurez-vous que Chart.js est correctement intégré
3. Remplacez le composant AlpineJS
4. Testez les changements de type de graphique

### Étape 4 : Migrer le DataTable

1. Décommentez (ou recréez) le composant `DataTable.vue`
2. Implémentez les appels API avec `fetch` ou Axios
3. Gérez la recherche, le tri, et la pagination
4. Remplacez jQuery DataTables

### Étape 5 : Cleanup

1. Supprimez (ou commentez) le code jQuery/Alpine devenu inutile
2. Vérifiez que toutes les fonctionnalités marchent
3. Optimisez les performances si nécessaire

## 💡 Conseils

### À faire ✅

- Utiliser la **Composition API** (recommandé pour Vue 3)
- Créer des **composants réutilisables**
- Gérer le **state proprement** (ref, reactive)
- Documenter votre code
- Tester chaque composant individuellement
- Penser à l'**accessibilité**

### À éviter ❌

- Ne pas tout migrer d'un coup (progressif > big bang)
- Ne pas mélanger Options API et Composition API sans raison
- Ne pas dupliquer la logique existante sans réfléchir
- Ne pas oublier de tester dans le navigateur

## 🧪 Test et validation

### Commandes utiles

```bash
# Démarrer le serveur de développement
npm run dev

# Dans un autre terminal
php artisan serve

# Visiter http://localhost:8000
```

### Points de vérification

- [ ] Les cartes statistiques s'animent correctement
- [ ] Le graphique change de type au clic
- [ ] Le DataTable charge les données
- [ ] La recherche fonctionne
- [ ] Le tri fonctionne
- [ ] La pagination fonctionne
- [ ] Pas d'erreurs dans la console
- [ ] Le code est propre et lisible

## 📚 Ressources

- [Vue 3 Documentation](https://vuejs.org/)
- [Composition API](https://vuejs.org/guide/extras/composition-api-faq.html)
- [Chart.js](https://www.chartjs.org/)
- [Vite](https://vitejs.dev/)

## ❓ Questions fréquentes

### Dois-je utiliser un state manager (Pinia) ?

Non, ce n'est pas nécessaire pour ce projet. Le state local des composants suffit.

### Puis-je utiliser une librairie de composants ?

Oui, si vous le souhaitez, mais ce n'est pas requis. L'objectif est d'évaluer votre capacité à créer des composants Vue.

### Dois-je migrer les 3 sections ?

Idéalement oui, mais si vous manquez de temps, priorisez dans l'ordre :
1. Cartes statistiques (le plus simple)
2. Graphique (niveau intermédiaire)
3. DataTable (le plus complexe)

### Puis-je modifier la structure ?

Oui ! Vous êtes libre de réorganiser le code comme vous le souhaitez, tant que les fonctionnalités restent identiques.

## 🎓 Critères d'évaluation

1. **Architecture** : Organisation du code, séparation des responsabilités
2. **Qualité du code** : Lisibilité, maintenabilité, bonnes pratiques Vue
3. **Fonctionnalités** : Toutes les features existantes doivent fonctionner
4. **Réactivité** : Utilisation appropriée de la réactivité Vue
5. **Performances** : Pas de re-renders inutiles, optimisations
6. **Tests unitaires** (bonus) : Si vous avez le temps

---

**Bon courage ! 🚀**
