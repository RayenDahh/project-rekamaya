<?= $this->extend('layout') ?>

<?= $this->section('title') ?>Dashboard Owner – Rekamaya<?= $this->endSection() ?>

<?= $this->section('head') ?>
<?= $this->include('komponen/head_dashboard') ?>
<?= $this->endSection() ?>

<?= $this->section('bodyAttr') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $this->setData([
    'peran' => 'Owner',
    'menu'  => [
        ['target' => 'sec-dashboard',  'ikon' => 'fi-rr-home',       'label' => 'Dashboard'],
        ['target' => 'sec-pendaftar',  'ikon' => 'fi-rr-list-check', 'label' => 'Data Pendaftar'],
        ['target' => 'sec-pembayaran', 'ikon' => 'fi-rr-receipt',    'label' => 'Data Pembayaran'],
    ],
]) ?>
<?= $this->include('komponen/sidebar') ?>

  <main class="content">

<?= $this->include('owner/sec_dashboard') ?>

<?= $this->include('owner/sec_pendaftar') ?>

<?= $this->include('owner/sec_pembayaran') ?>

  </main>

<?= $this->include('owner/modal_cetak') ?>

<?= $this->include('komponen/skrip_inti') ?>
  <link rel="stylesheet" href="css/bukti.css">
  <script src="js/bukti.js"></script>
  <script src="js/owner.js"></script>
  <script src="js/menu.js"></script>
<?= $this->endSection() ?>
