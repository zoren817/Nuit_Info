<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h1>Bienvenue !</h1>
<p>Ici viendra la carte avec le pingouin.</p>
<a href="<?= site_url('musee') ?>">Aller au musée</a>

<?= $this->endSection() ?>