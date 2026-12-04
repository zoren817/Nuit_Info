# Nuit_Info

**Le Musée du Futur**
Projet réalisé par la team GCC pas sorcier pour la Nuit de l'Info 2026.

Un site au style **Stradew Valley** : la page d'accueil est une carte en pixel art où un pingouin se promène et peut découvrir 3 lieux : le *musée*, le *casino* et la *mine*.

Le musée expose des *oeuvres* : avancées technologiques, sociales ou culturelles apparues entre 2026 et 2046. Notre *Pingu* peut s'en approcher pour afficher les détails. 

La mine fait jouer l'utilisateur à un jeu de démineur. 

Le casino permet de jouer à des jeux.

**Auteurs**
**Team GCC Pas sorcier**

**Défis choisis**
*Sujet national :*
  - Le musée des réussites de l'Humanité.
*Défis :*
  - All in sur l'expérience utilisateur.
  - Bug dans la matrice.
  - Casse-site.
  - Description Produit Caméléon (Smart description)
  - Le pingouin prend la page !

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

**Migration des JSON vers la base de données (phpMyAdmin) :**

Les fichiers JSON fournis sont des fiches produit Decathlon complètes : stocks par magasin, SKU, catégories, etc. Nous n'en gardons que l'essentiel pour en faire des œuvres.

Correspondance JSON → table oeuvres
Colonne	Champ JSON d'origine
slug	nom du fichier (velo-gravel.json → velo-gravel)
titre	webLabel
categorie	categorie (ajouté par nous : ordinaire ou technique)
artiste	brandLabel (la marque fait office d'« artiste »)
logo	brandLogoUrl
nature	natureLabel
accroche	catchline
description	description (balises HTML retirées)
image / images	models[*].medias.images.product[0].url
couleurs	availableColors[*].values[0].label
sports	sports[*].sportLabel
avantages	productBenefits[*] (titre + texte)
prix	prix minimum parmi models[*].skus[*].price
note / nb_avis	reviews.notation / reviews.count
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

sélectionner la base dans phpMyAdmin ;
aller dans l'onglet Importer et choisir oeuvres.sql, puis cliquer sur Exécuter.

*Ajout de la catégorie :*
```
ALTER TABLE oeuvres
  ADD categorie VARCHAR(20) NOT NULL DEFAULT 'ordinaire' AFTER titre;

UPDATE oeuvres SET categorie = 'ordinaire' WHERE slug = 'chaussettes-rs100';
UPDATE oeuvres SET categorie = 'technique' WHERE slug = 'velo-gravel';
```

**Licence et crédits**
Données produit : fichiers JSON fournis dans le cadre d'un défi de la Nuit de l'Info, issus du catalogue Decathlon.
Framework : CodeIgniter 4 (licence MIT).
Pixel art : réalisé par la team GCC pas sorcier.
