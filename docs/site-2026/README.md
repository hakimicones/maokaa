# Miroir statique du site FATT — contenu 2026

Copie statique du site publié sur **https://test.fatt.dz/old_site2/**, capturée le
**26 novembre 2026** par crawling HTTP (rendu serveur Yii + Smarty, aucun JavaScript
requis).

Le dossier est **autonome** : ouvrez `index.html` dans un navigateur, ou déposez
le contenu tel quel sur n'importe quel hébergement statique.

---

## Volumétrie

| Élément | Volume |
|---|---:|
| Pages HTML | **433** |
| Actualités 2026 (ids 1 → 185) | 185 |
| Compétitions | 22 |
| Articles DTN | 6 |
| Galeries | 48 |
| Fiches annuaire | 3 |
| Pages institutionnelles (La FATT, entreprise…) | 10 |
| Activités des ligues | 5 |
| Images | 1 357 (111 Mo) |
| Documents PDF | 481 (234 Mo) |
| CSS / JS | 56 fichiers |
| **Total** | **2 364 fichiers — 360 Mo** |

---

## Ce qui a été corrigé par rapport au site en ligne

Le déploiement actuel est **visuellement cassé** : l'application génère ses URL
sans le préfixe `/old_site2/` (et parfois avec un double préfixe
`/old_site2/old_site2/...`). Résultat sur le site en ligne : images en 404,
liens morts, slider vide.

Ce miroir répare tout cela :

| Problème d'origine | Traitement |
|---|---|
| Liens `/news/...` sans préfixe → 404 | reconstruits avec le préfixe, puis réécrits en **chemins relatifs** |
| Liens `/old_site2/old_site2/...` | préfixe doublé supprimé |
| Images `/uploads/...` sans préfixe → 404 | téléchargées, noms percent-encodés normalisés, liens relatifs |
| `@import` CSS (bootstrap, camera, owl, fancybox…) | téléchargés récursivement |
| **482 pages vides** (ids inexistants renvoyant HTTP 200 + gabarit nu) | supprimées |
| Liens vers ces pages vides | neutralisés en `#` |
| 102 cibles déjà en 404 sur le serveur source | neutralisées, listées ci-dessous |

**Comparaison** : sur le site en ligne, la page d'accueil n'affiche ni slider ni
photos ; dans le miroir, tout s'affiche. Le miroir est plus fidèle que la source.

---

## Structure

```
site-2026/
├── index.html                  accueil
├── news.html                   liste des actualités
├── news/
│   ├── view/id/N.html          185 articles
│   └── index/…                 pagination (47 pages)
├── competitions.html  competitions/details/id/N.html   (22)
├── dtn.html           dtn/view/id/N.html               (6)
├── galerie.html       galerie/view/id/N.html           (48)
├── annuaire.html      annuaire/view/id/N.html          (3)
├── entreprise.html    entreprise/*.html                (10)
├── tennis-de-table.html, activites-ligues.html, newsletter.html, lagence/contact.html
├── themes/website/…            CSS, JS, images du thème
├── uploads/medias/…            médiathèque (images + PDF)
├── RAPPORT-MIROIR.md           détail technique
└── _apercus/                   captures de contrôle (miroir vs site en ligne)
```

---

## Limites

- **Formulaires non fonctionnels** : contact, inscription newsletter,
  désinscription. Ils nécessitaient le serveur (envoi SMTP, écritures en base).
  Les pages s'affichent, les boutons n'ont pas de traitement.
- **Back-office absent** : `/manager`, `/gifs`, `/rights` n'ont pas été copiés
  (zones d'administration).
- **102 ressources déjà absentes du serveur** (favicons, CSS IE, quelques PDF
  arabes) : leurs liens sont neutralisés. Elles sont en 404 sur le site
  d'origine également.
- **Carte du contact** : le plugin `gmap3.js` est référencé par un chemin
  erroné dans le thème d'origine (`js/maps/…` au lieu de
  `themes/website/js/maps/…`), donc la carte ne s'affiche pas.
- **Polices Google** chargées depuis `fonts.googleapis.com` en `http://` :
  dépendance externe non copiée (le rendu reste correct avec les polices de
  repli).
- **Une seule langue activée** (français) : les contenus arabes présents en
  base s'affichent, mais il n'y a pas de version arabe du site.
- Le pied de page du site source affiche « © 2014 » — c'est le texte d'origine,
  conservé volontairement.

---

## Régénérer / mettre à jour

Les scripts de capture sont à la racine du projet :

| Script | Rôle |
|---|---|
| `mirror-2026.py` | crawl des pages + téléchargement initial des médias |
| `fix-mirror.py` | suppression des pages vides + reprise des médias échoués |
| `finalize-links.py` | téléchargement des assets du thème + réécriture des liens |
| `fix-css.py` | complément des `@import` CSS + neutralisation des liens morts |
| `repair-links.py` | réparation des derniers liens, neutralisation des 404 d'origine |

Ils s'exécutent avec le Python embarqué (OpenSSL, et non `curl`/`schannel`, qui
sont bloqués dans cet environnement) :

```bat
C:\Users\DELL\.dsh\dsh-runtimes\dsh-primary-runtime\dependencies\python\python.exe mirror-2026.py
```

La capture complète prend ~12 minutes (≈ 3 500 requêtes, 360 Mo).
