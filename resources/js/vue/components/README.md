# Composants Vue - Exemples

Ce dossier contient des **composants Vue exemples** pour vous guider dans la migration.

## 📁 Fichiers

### StatsCard.vue
Composant pour une carte statistique animée.

**Props:**
- `title` (String, required) - Titre de la carte
- `value` (Number, required) - Valeur numérique
- `icon` (String) - Emoji ou icône
- `color` (String) - Couleur (primary, success, warning, danger)
- `format` (String) - Format d'affichage (number, currency, percent)

**Exemple d'utilisation:**
```vue
<StatsCard
  title="Chiffre d'affaires"
  :value="127500"
  icon="💰"
  color="primary"
  format="currency"
/>
```

### Chart.vue
Composant pour un graphique Chart.js interactif.

**Props:**
- `data` (Object) - Données du graphique (labels et datasets)
- `initialType` (String) - Type initial ('bar', 'line', 'pie', 'doughnut')

**Exemple d'utilisation:**
```vue
<ChartComponent
  :data="salesData"
  initial-type="bar"
/>
```

### DataTable.vue
Composant tableau de données complet avec recherche, tri, et pagination.

**Props:**
- `title` (String) - Titre du tableau
- `description` (String) - Description
- `apiUrl` (String) - URL de l'API pour charger les données

**Exemple d'utilisation:**
```vue
<DataTable
  title="Liste des ventes"
  description="Tableau interactif"
  api-url="/api/sales-data"
/>
```

## 💡 Comment utiliser ces exemples

### Option 1: Utiliser comme référence

Lisez le code pour comprendre comment:
- Structurer un composant Vue 3
- Utiliser la Composition API
- Intégrer Chart.js
- Gérer les appels API
- Implémenter recherche, tri, pagination

### Option 2: Copier et adapter

1. Décommentez les composants qui vous intéressent
2. Adaptez-les à vos besoins
3. Importez-les dans `app.vue.js`
4. Utilisez-les dans votre template

### Option 3: Réécrire from scratch

Créez vos propres composants en vous inspirant de la structure.

## 🔑 Points clés

- ✅ **Composition API** - Script setup recommandé
- ✅ **Props validation** - Type, required, default, validator
- ✅ **Computed properties** - Pour valeurs dérivées
- ✅ **Lifecycle hooks** - onMounted, onUnmounted
- ✅ **Refs** - Pour accès DOM (Chart.js canvas)
- ✅ **Watchers** - Pour réagir aux changements
- ✅ **Events** - Communication parent/enfant

## 📚 Ressources

- [Vue 3 Docs](https://vuejs.org/)
- [Composition API](https://vuejs.org/api/composition-api-setup.html)
- [Chart.js Docs](https://www.chartjs.org/)

**Bon courage ! 🚀**
