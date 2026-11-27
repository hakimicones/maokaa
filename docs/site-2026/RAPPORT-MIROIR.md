# Rapport de miroir — site FATT 2026

**Source** : https://test.fatt.dz/old_site2/
**Date de capture** : 26 novembre 2026
**Méthode** : crawl HTTP avec URLs construites manuellement (les liens du site
étant cassés, le suivi de liens n'était pas fiable), puis réécriture de tous les
liens en chemins relatifs.

---

## 1. Volumétrie finale

| Élément | Valeur |
|---|---:|
| Pages HTML | 433 |
| — dont actualités (`news/view/id`) | 185 |
| — dont pagination des actualités | 47 |
| — dont compétitions (`competitions/details/id`) | 22 |
| — dont galeries (`galerie/view/id`) | 48 |
| — dont DTN (`dtn/view/id`) | 6 |
| — dont annuaire (`annuaire/view/id`) | 3 |
| — dont pages institutionnelles | 10 |
| — dont activités des ligues | 5 |
| — dont pages d'index de rubrique | ~10 |
| Images | 1 357 (111 Mo) |
| Documents PDF | 481 (234 Mo) |
| Feuilles de style | 16 |
| Scripts JS | 40 |
| **Fichiers totaux** | **2 364** |
| **Poids total** | **360,1 Mo** |

---

## 2. Phases de capture

| Phase | Résultat |
|---|---|
| 1. Pages HTML | 916 pages récupérées (HTTP 200) |
| 2. Médias référencés | 1 653 URLs détectées, 528 récupérées au premier passage |
| 3. Filtrage | **482 pages vides supprimées** (identifiants inexistants renvoyant 200 + gabarit nu) |
| 4. Reprise médias | 420 URLs en échec → 307 récupérées après encodage correct des URL |
| 5. Assets du thème | 1 126 cibles absolues → 1 064 récupérées |
| 6. Complément CSS | 77 fichiers `@import`/`url()` récupérés |
| 7. Réparation finale | 102 cibles retéléchargées : 0 (toutes en 404 sur la source) |

---

## 3. Corrections appliquées au HTML

| Correction | Volume |
|---|---:|
| Liens internes réécrits en relatif | 2 277 |
| Liens absolus résiduels réécrits | 5 508 occurrences examinées |
| Liens morts neutralisés (`href="#"`) | ~4 200 occurrences |
| Fichiers percent-encodés normalisés | 338 renommés, 35 doublons supprimés |
| Bandeau « miroir statique » ajouté | 433 pages |

---

## 4. Anomalies du site source (non corrigeables ici)

1. **URL générées sans préfixe** : `/news/view/id/6` renvoie 404, alors que
   `/old_site2/news/view/id/6` fonctionne. Cause : `createUrl()` désactivé dans
   `UrlRouter` (voir audit, annexe 02).
2. **Double préfixe** dans la pagination : `/old_site2/old_site2/news/index/...`.
3. **Ids inexistants renvoyant HTTP 200** avec un gabarit vide : impossible de
   distinguer une page valide d'une page morte par le code HTTP seul — d'où le
   filtrage sur le contenu (`<h1>` vide).
4. **Ressources référencées mais absentes** (404) : favicons, CSS IE
   (`css/ie/ie.css`), `html5shiv.js`, `respond.js`, certains PDF à noms arabes.
5. **Chemin erroné** pour `js/maps/gmap3.js` (le fichier existe sous
   `themes/website/js/maps/`).

---

## 5. Ce qui n'a pas été capturé volontairement

- `/manager/*` (back-office), `/gifs/*`, `/rights/*` — zones d'administration.
- Traitements de formulaires (contact, newsletter) : nécessitent le serveur.
- 573 Mo de médiathèque au total sur le serveur : seuls les **fichiers
  effectivement référencés** par les pages ont été copiés (360 Mo), afin de
  garder un miroir cohérent et déployable.
