# Nuit_Info

**Le Musée du Futur**\
Projet réalisé par la team GCC pas sorcier pour la Nuit de l'Info 2026.

Accès direct via :\
<ins>URL du site :</ins> <https://nuit-info.univ-brest.fr/~team1/>

Un site au style **Stradew Valley** : la page d'accueil est une carte en pixel art où un pingouin se promène et peut découvrir 3 lieux : le *musée*, le *casino* et la *mine*. Des popups explicatives apparaissent pour expliquer le fonctionnement à chaque nouvelle page accédée par *Pingu*.

Le musée expose des *oeuvres* : avancées technologiques, sociales ou culturelles apparues entre 2026 et 2046. Notre *Pingu* peut s'en approcher pour afficher les détails. 

La mine fait jouer l'utilisateur à un jeu de démineur puis un jeu de casse-brique. 

Le casino permet de jouer à deux jeux : roulette et blackjack.

---
**Auteurs**\
**Team GCC Pas sorcier**

Bougeard Kylian\
Lelaizant--Ameno Justine\
Lepont Nathan\
Louarn Youenn\
Mahé Enzo\
Roussel Louise\
Seng Gabrielle

---
**Défis choisis**\
*Sujet national :*

  - Le musée des réussites de l'Humanité.

*Défis :*

  - All in sur l'expérience utilisateur.
  - Bug dans la matrice.
  - Casse-site.
  - Description Produit Caméléon (Smart description)
  - Le pingouin prend la page !

---
**Installation et configuration**
1. Dépendances
```
cd ~/public_html/ndl
composer install
composer require illuminate/collections
```
3. Point d'entrée dans public_html
```
cp ~/public_html/ndl/public/index.php ~/public_html/index.php
```
Dans ~/public_html/index.php, remplacer la ligne qui charge Paths.php :
```
require FCPATH . 'ndl/app/Config/Paths.php';
```
3. URL du site (app/Config/App.php
```
public string $baseURL   = 'https://nuit-info.univ-brest.fr/~team1/';
public string $indexPage = 'index.php';
```
Le serveur ignore les fichiers .htaccess, donc la réécriture d'URL ne fonctionne pas. Les pages sont accessibles avec index.php/ dans l'adresse, par exemple …/~team1/index.php/musee. Les liens générés par site_url() l'ajoutent automatiquement.

4. Base de données (app/Config/Database.php)
```
'hostname' => 'localhost',
'username' => 'VOTRE_UTILISATEUR',
'password' => 'VOTRE_MOT_DE_PASSE',
'database' => 'VOTRE_BASE',
'DBDriver' => 'MySQLi',
```
Si le .env contient des lignes database.default.*, elles remplacent les valeurs de Database.php : il faut les commenter ou les remplir correctement.

---
**Migration des JSON vers la base de données (phpMyAdmin) :**

Les fichiers JSON fournis sont des fiches produit Decathlon complètes : stocks par magasin, SKU, catégories, etc. Nous n'en gardons que l'essentiel pour en faire des œuvres.

Correspondance JSON → table oeuvres\
Colonne	Champ JSON d'origine\
slug	nom du fichier (velo-gravel.json → velo-gravel)\
titre	webLabel\
categorie	categorie (ajouté par nous : ordinaire ou technique)\
artiste	brandLabel (la marque fait office d'« artiste »)\
logo	brandLogoUrl\
nature	natureLabel\
accroche	catchline\
description	description (balises HTML retirées)\
image / images	models[*].medias.images.product[0].url\
couleurs	availableColors[*].values[0].label\
sports	sports[*].sportLabel\
avantages	productBenefits[*] (titre + texte)\
prix	prix minimum parmi models[*].skus[*].price\
note / nb_avis	reviews.notation / reviews.count\
co2	climateImpactKgCO2e.total

Les listes (images, couleurs, sports, avantages) sont stockées en JSON dans des colonnes TEXT. Le Model les décode automatiquement.

*Méthode 1 :* Migration + Seeder (avec CodeIgniter)
```
cd ~/public_html/ndl

# Crée la table "oeuvres"
php spark migrate

# Lit chaque JSON de app/Data/oeuvres/ et remplit la table
php spark db:seed OeuvreSeeder
```
Le Seeder vide la table puis la remplit à partir des fichiers présents dans app/Data/oeuvres/.

*Méthode 2 :* import SQL dans phpMyAdmin

Un fichier oeuvres.sql a été généré à partir des deux JSON. Pour l'importer :

sélectionner la base dans phpMyAdmin :\
aller dans l'onglet Importer et choisir oeuvres.sql, puis cliquer sur Exécuter.

*Ajout de la catégorie :*
```
ALTER TABLE oeuvres
  ADD categorie VARCHAR(20) NOT NULL DEFAULT 'ordinaire' AFTER titre;

UPDATE oeuvres SET categorie = 'ordinaire' WHERE slug = 'chaussettes-rs100';
UPDATE oeuvres SET categorie = 'technique' WHERE slug = 'velo-gravel';
```
---
**DEFIS**

***All in sur l'expérience utilisateur***

Défi par CGI.

<ins>*Le défi :*</ins>
*"Intégrez à votre projet de la Nuit de l'Info une fonctionnalité originale inspirée de l'univers du casino. Roulette, jetons, cartes, jackpot, bluff, probabilités... À vous de détourner ces mécaniques pour enrichir l'expérience de vos utilisateurs."*

<ins>*Implémentation :*</ins>
Le casino se trouve dans la serre en haut à gauche de la carte de l'accueil.\
À l'intérieur, on retrouve deux jeux : une roulette et un blackjack, auxquels peut jouer *Pingu*.\
Pour le blackjack : codé en partie par Claude. Les cartes sont inspirées du style Pokemon, avec les oeuvres du musée sur chaque carte.\
Pour la roulette : codé en partie par Claude. 

---
***Bug dans la matrice***

Défi par CESI.

<ins>*Le défi :*</ins>
*"Intégrez volontairement dans votre application une ou plusieurs incohérences discrètes mais identifiables."*

<ins>*Implémentation :*</ins>

  - Les buissons deviennent des arbres morts.
  - Les animaux deviennent des prédateurs / images réalistes.
  - Les animaux du casino meurent.
  - Fissures dans le sol.
  - Les bouts de code qui apparaissent par endroit.
1 bombe correspond à un bug choisi aléatoirement parmi ceux décrits au-dessus. En tout, il y a 243 bombes donc 243 bugs possibles au maximum. 1 bombe génère un chiffre aléatoire entre 0 et 4, et ce chiffre va correspondre à l'indice dans une liste de liste d'anomalies et elle sera pioché au hasard.  

---
***Casse-site***

Défi par Capgemini.

<ins>*Le défi :*</ins>
*"Créer votre propre interprétation du concept (revisiter le casse-brique). Que les briques représentent des éléments du site, des données, ou tout autre chose sortie de votre imagination, tout est permis. De même, libre à vous de rester fidèle aux codes du genre ou de les détourner complètement mais assurez-vous que votre réalisation n'intègre aucun contenu inapproprié ou offensant."*

<ins>*Implémentation :*</ins>
Un démineur a été créé en premier lieu, conçu pour forcément faire tomber l'utilisateur sur quelques bombes pour le finir. Une fois le démineur terminé, on accède au casse-brique. Le casse brique a été codé par Claude, et celui-ci a été prompté pour se creer une banque d'image à utiliser pour les briques.\
Ces deux petits jeux implémentés dans le site sont connectés au défi *"Bug dans la matrice"*, et à chaque bombe explosée dans le démineur va ajouter un petit bug dans le site.

---
***Description Produit Caméléon***

Défi par Décathlon. 

<ins>*Le défi :*</ins>\
*"En respectant le thème national de la Nuit de l'Info, intégrez de la manière la plus naturelle possible une sous-page « description de produit » qui métamorphose son interface, son discours et ses fonctionnalités selon l'article présenté : une simple paire de chaussettes et un vélo Gravel Van Rysel ultra-technique ne doivent plus partager le même moule figé !"*

<ins>Base de donnée imposée :</ins>\
Deux fichiers JSON récupérés via <https://github.com/Weamix/nuit_info_2026_decathlon_smart_description/> contenant chaussettes.json et velo.json.

<ins>*Implémentation :*</ins>\
Une migration a été nécessaire pour utiliser les JSON avec CodeIgniter4 *(voir section Migration)*. Une fois les fichiers transformés, nous les avons implémentés dans la partie musée de notre site. Nous avons décidé de les transformer en objets du futur : des chaussettes qui se rigidifient dès qu'on sort et un vélo volant, pour que ça ait du sens dans le sujet du site, dans la description et dans l'accroche. Une colonne catégorie a été ajoutée aussi afin de faire un affichage différent entre un objet du quotidien (les chaussettes) et un objet technique (le vélo). Nous avons aussi changé la date pour mettre une date de création fictive pour coller à l'idée du musée avec un objet par année.\
L'accessibilité a été gérée aussi avec un bouton audio pour activer la lecture automatique du texte des popups *oeuvres* du musée.\
L'affichage a été épuré pour une lecture plus simple : le tableau pour les détails techniques du vélo, par exemple.\
Des oeuvres sportives ont été ajoutées aussi pour coller avec l'idée de Décathlon, comme le casque intelligent qui peut s'allier au vélo pour protéger des chutes, par exemple.

---
***Le pingouin prend la page***

Défi par Kernel Panic Systems.

<ins>*Le défi :*</ins>\
*"Votre mission, si vous l’acceptez, est de faire vivre une histoire à notre pingouin via un jeu ou mini-jeu directement au sein de la page HTML du défi principal !"*

*Pingu* a été dessiné pixel par pixel par l'un des membres de l'équipe. Il possède 2 sprite par face pour pouvoir avancer avec une animation, pas par pas. Il se balade dans tout le site, dont le hub principal est la page d'accueil. Il peut accéder au musée, à un casino et à une grotte. Dans le musée, il peut aller s'approcher des oeuvres et voir en détails les informations de celles-ci, individuellement.\
Dans le casino, il peut jouer à des jeux : une roulette et un blackjack.\
Dans la grotte, il peut faire un démineur et s'il réussit il accède à un casse brique.\
C'est lui qui permet la navigation dans le site. 

<ins>*Implémentation :*</ins>\
Explication dans une popup à la première ouverture du site. Une fois fermée, cette popup peut être rouverte grâce au bouton '**?**' en haut à droite de la page.\
Les background sont des templates Stardew Valley récupérés sur Pinterest.\
Les collisions ont été ensuite ajoutées.\
Le background du musée a été ajouté avec une petite différence : Les objets en pixel ont été collés directement sur le fond puis les coordonnées ont été ajoutées sur chaque oeuvre, avec lesquelles *Pingu* peut intéragir pour ouvrir les popups explicatives, grâce à ce site : <https://www.piskelapp.com/>.\
**Problèmes rencontrés :** *Pingu* avait des soucis de taille et de vitesse entre deux pages, cela a dû être géré. Les oeuvres d'abord gérées par coordonnées, ont été gérée aussi par ID pour pouvoir avoir les bonnes fiches sur chaque oeuvre.

---
**Utilisation de l'IA**
Claude Code by Anthropic & DeepSeek.

Pourquoi cette utilisation ?
  - Aide pour la migration des fichiers JSON vers PhpMyAdmin.
  - Aide pour certaines parties du code, des algos, création de templates pour ensuite pouvoir les utiliser et implémenter ce dont on avait besoin.
  - Aide pour l'accessibilité audio des popups.
  - Débug et tests.

---
**Licence et crédits**\
Données produit : fichiers JSON fournis dans le cadre d'un défi de la Nuit de l'Info, issus du catalogue Decathlon.\
Framework : CodeIgniter 4 (licence MIT).\
Pixel art : réalisés par la team GCC pas sorcier / utilisation d'images libres de droits.
