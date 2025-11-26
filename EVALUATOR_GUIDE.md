# Guide de l'Évaluateur - Test Technique Frontend

> 📋 **Guide complet pour évaluer le candidat sur la migration jQuery/Alpine → Vue.js**

## 🎯 Objectif du test

Évaluer la capacité du candidat à :
- Migrer du code legacy (jQuery/AlpineJS) vers du code moderne (Vue.js 3)
- Architecturer des composants Vue.js réutilisables
- Gérer le state et la réactivité proprement
- Intégrer des librairies tierces (Chart.js)
- Respecter les bonnes pratiques Vue.js

## ⏱️ Déroulement du test

### Avant le test

1. **Préparation de l'environnement**
   ```bash
   # Vérifier que tout est installé
   php -v    # PHP 8.2+
   composer --version
   node -v   # Node 18+
   npm -v
   ```

2. **Installation du projet** (faire avec le candidat)
   ```bash
   composer install
   npm install
   php artisan key:generate
   php artisan migrate:fresh --seed
   ```

3. **Démonstration** (5-10 minutes)
   - Lancer `npm run dev` et `php artisan serve`
   - Montrer le dashboard fonctionnel
   - Expliquer les 3 sections à migrer
   - Montrer `resources/js/vue/README.md`

### Pendant le test (3-4 heures)

- ✅ Le candidat travaille en autonomie
- ✅ Accès à internet autorisé (conditions réelles)
- ✅ Documentation Vue.js accessible
- ✅ Peut poser des questions de clarification (pas de solution)
- ✅ Peut utiliser l'IDE de son choix
- ❌ Pas d'aide sur la résolution des problèmes

### Après le test (30-45 minutes)

1. **Code review** ensemble
2. **Questions techniques**
3. **Débriefing**

## 📊 Grille d'évaluation détaillée

### 1. Architecture et Organisation (35 points)

#### Composants créés (15 pts)

- [ ] **5 pts** - Composants Vue créés et fonctionnels
  - Tous les composants nécessaires existent
  - Fichiers bien nommés (`.vue`)
  - Imports corrects

- [ ] **5 pts** - Structure claire et logique
  - Séparation template/script/style
  - Props bien définies
  - Events émis proprement

- [ ] **5 pts** - Réutilisabilité
  - Composants génériques (pas hardcodés)
  - Props permettent la personnalisation
  - Slots utilisés si pertinent

#### Qualité du code (20 pts)

- [ ] **5 pts** - Lisibilité
  - Code bien formaté
  - Nommage explicite (variables, fonctions)
  - Commentaires pertinents

- [ ] **5 pts** - Maintenabilité
  - Fonctions courtes et ciblées
  - Pas de duplication de code
  - Constantes extraites

- [ ] **5 pts** - Respect des conventions Vue
  - Composition API utilisée (bonus si bien fait)
  - Lifecycle hooks appropriés
  - Computed vs methods utilisés correctement

- [ ] **5 pts** - Gestion d'erreurs
  - Try/catch sur les appels API
  - États de chargement gérés
  - Messages d'erreur affichés

### 2. Fonctionnalités (30 points)

#### Stats Cards (10 pts)

- [ ] **3 pts** - Animation flip au clic fonctionne
- [ ] **3 pts** - Compteur animé de 0 à la valeur
- [ ] **2 pts** - Formatage conditionnel (€, %, nombre)
- [ ] **2 pts** - Plusieurs cartes peuvent être montées

#### Graphique (10 pts)

- [ ] **4 pts** - Chart.js correctement intégré
- [ ] **3 pts** - Changement de type fonctionne (bar/line/pie/doughnut)
- [ ] **2 pts** - Graphique se détruit proprement (onUnmounted)
- [ ] **1 pt** - Pas de memory leaks

#### DataTable (10 pts) - BONUS

- [ ] **3 pts** - Données chargées via API
- [ ] **2 pts** - Recherche fonctionne
- [ ] **2 pts** - Tri fonctionne
- [ ] **2 pts** - Pagination fonctionne
- [ ] **1 pt** - États loading/error gérés

### 3. Réactivité et State Management (20 points)

#### Réactivité (12 pts)

- [ ] **4 pts** - `ref`/`reactive` utilisés correctement
  - Pas de variables non-réactives quand nécessaire
  - Pas de sur-utilisation

- [ ] **4 pts** - `computed` utilisés pour les valeurs dérivées
  - Pas de calculs dans le template
  - Pas de methods quand computed suffit

- [ ] **4 pts** - `watch` utilisés à bon escient
  - Pas de watchers inutiles
  - Cleanup si nécessaire

#### Props et Events (8 pts)

- [ ] **4 pts** - Props bien typées et validées
  - Type défini
  - Required/default appropriés
  - Validator si pertinent

- [ ] **4 pts** - Events émis proprement
  - Nommage kebab-case
  - Payload clair
  - $emit ou defineEmits utilisé

### 4. Intégration Chart.js (10 points)

- [ ] **3 pts** - Chart initialisé correctement
- [ ] **3 pts** - Chart mis à jour lors des changements de données
- [ ] **2 pts** - Chart détruit dans onUnmounted
- [ ] **2 pts** - Configuration Chart propre et lisible

### 5. Bonus (5 points)

- [ ] **2 pts** - TypeScript utilisé
- [ ] **1 pt** - Tests unitaires
- [ ] **1 pt** - Accessibilité (aria, keyboard)
- [ ] **1 pt** - Performances optimisées (v-once, v-memo)

## 🔍 Points à vérifier

### Tests manuels

1. **Stats Cards**
   ```
   [ ] Cliquer sur une carte → animation flip
   [ ] Recharger la page → compteur anime de 0
   [ ] Vérifier formatage : € pour montant, % pour taux
   ```

2. **Graphique**
   ```
   [ ] Cliquer "Barres" → graphique en barres
   [ ] Cliquer "Ligne" → graphique en ligne
   [ ] Cliquer "Camembert" → graphique circulaire
   [ ] Cliquer "Donut" → graphique donut
   [ ] Changer plusieurs fois → pas de memory leak visible
   ```

3. **DataTable** (si migré)
   ```
   [ ] Table affiche les données
   [ ] Recherche "Ordinateur" → résultats filtrés
   [ ] Cliquer en-tête colonne → tri fonctionne
   [ ] Pagination → navigation entre pages
   ```

### Vérifications techniques

1. **Console navigateur**
   ```
   [ ] Pas d'erreurs JavaScript
   [ ] Pas de warnings Vue
   [ ] Vue DevTools détecte les composants
   ```

2. **Performance**
   ```
   [ ] Pas de re-renders excessifs (Vue DevTools)
   [ ] Animations fluides
   [ ] Réactivité instantanée
   ```

3. **Code**
   ```bash
   # Vérifier la structure
   ls resources/js/vue/components/
   
   # Chercher des anti-patterns
   grep -r "document.querySelector" resources/js/vue/  # Should be empty
   grep -r "getElementById" resources/js/vue/          # Should be empty
   ```

## ❓ Questions à poser au candidat

### Questions techniques

1. **Architecture**
   - "Pourquoi avez-vous choisi cette structure de composants ?"
   - "Comment avez-vous décidé quelles valeurs mettre en props ?"

2. **Réactivité**
   - "Quelle est la différence entre `ref` et `reactive` ?"
   - "Quand utiliser `computed` vs `methods` ?"
   - "Pourquoi utiliser `watch` ici ?"

3. **Chart.js**
   - "Comment gérez-vous le cycle de vie du Chart ?"
   - "Pourquoi détruire le chart dans `onUnmounted` ?"

4. **Optimisation**
   - "Avez-vous identifié des possibilités d'optimisation ?"
   - "Comment éviter les re-renders inutiles ?"

### Questions de réflexion

5. **Amélioration**
   - "Si vous aviez plus de temps, quelles améliorations feriez-vous ?"
   - "Quelles difficultés avez-vous rencontrées ?"

6. **Production**
   - "Que faudrait-il ajouter pour mettre ce code en production ?"
   - "Comment testeriez-vous ces composants ?"

## 🚩 Red Flags

### Éliminatoires

- ❌ Code ne fonctionne pas du tout
- ❌ Composants Vue non créés
- ❌ Nombreuses erreurs console non corrigées
- ❌ Plagiat évident (copié-collé sans compréhension)

### Sérieux

- ⚠️ Memory leaks (Chart non détruit)
- ⚠️ Aucune gestion d'erreur
- ⚠️ Code illisible (pas de formatage)
- ⚠️ Anti-patterns Vue (manipulation DOM directe)

### Mineurs

- ⚠️ Nommage incohérent
- ⚠️ Commentaires manquants
- ⚠️ Quelques warnings Vue
- ⚠️ Pas d'optimisation

## ✅ Exemples de bonnes réponses

### StatsCard.vue minimal

```vue
<template>
  <div class="stat-card" @click="flip">
    <div class="stat-value">{{ formattedValue }}</div>
    <div class="stat-label">{{ label }}</div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';

const props = defineProps({
  value: Number,
  label: String,
  format: { type: String, default: 'number' }
});

const displayValue = ref(0);
const isFlipped = ref(false);

const formattedValue = computed(() => {
  // Format logic
});

const flip = () => { isFlipped.value = !isFlipped.value };

onMounted(() => {
  // Animate counter
});
</script>
```

## 📈 Barème final

| Note | Interprétation | Action |
|------|----------------|--------|
| 85-100 | Excellent | ✅ Embauche forte recommandation |
| 70-84 | Bien | ✅ Embauche recommandée |
| 60-69 | Passable | 🤔 Entretien supplémentaire |
| 40-59 | Insuffisant | ❌ Refus avec feedback |
| 0-39 | Très insuffisant | ❌ Refus |

## 📝 Template de feedback

```markdown
# Feedback - Test Technique Frontend

## Résumé
- Note globale : __/100
- Durée : __ heures
- Composants migrés : [x] Stats [x] Chart [ ] DataTable

## Points forts
- 

## Points d'amélioration
- 

## Décision
[ ] Recommandé pour embauche
[ ] Entretien supplémentaire
[ ] Non recommandé

## Notes complémentaires
- 
```

---

**Bon courage pour l'évaluation ! 🎯**
