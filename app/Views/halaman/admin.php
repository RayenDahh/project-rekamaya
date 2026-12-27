<?= $this->extend('layout') ?>

<?= $this->section('title') ?>Dashboard Admin – Rekamaya<?= $this->endSection() ?>

<?= $this->section('head') ?>
<?php $this->setData(['brands' => true]) ?>
<?= $this->include('komponen/head_dashboard') ?>
<?= $this->endSection() ?>

<?= $this->section('bodyAttr') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $this->setData([
    'peran' => 'Administrator',
    'menu'  => [
        ['target' => 'sec-dashboard',   'ikon' => 'fi-rr-home',       'label' => 'Dashboard'],
        ['target' => 'sec-pendaftaran', 'ikon' => 'fi-rr-list-check', 'label' => 'Pendaftaran'],
        ['target' => 'sec-pelanggan',   'ikon' => 'fi-rr-users',      'label' => 'Data Pelanggan'],
        ['target' => 'sec-pembayaran',  'ikon' => 'fi-rr-receipt',    'label' => 'Pembayaran',
         'tambahan' => ' <span class="menu-count" id="menuCountBayar" style="display:none"></span>'],
        ['target' => 'sec-paket',       'ikon' => 'fi-rr-box',        'label' => 'Paket Internet'],
        ['target' => 'sec-users',       'ikon' => 'fi-rr-key',        'label' => 'Manajemen User'],
    ],
]) ?>
<?= $this->include('komponen/sidebar') ?>

  <main class="content">

<?= $this->include('admin/sec_dashboard') ?>

<?= $this->include('admin/sec_pendaftaran') ?>

<?= $this->include('admin/sec_pelanggan') ?>

<?= $this->include('admin/sec_pembayaran') ?>

<?= $this->include('admin/sec_paket') ?>

<?= $this->include('admin/sec_users') ?>

  </main>

<?= $this->include('admin/modal_pelanggan') ?>

<?= $this->include('admin/modal_paket') ?>

<?= $this->include('admin/modal_tolak_bayar') ?>

<?= $this->include('komponen/konfirmasi') ?>

<?= $this->include('komponen/toast') ?>

<?= $this->include('komponen/skrip_inti') ?>
  <link rel="stylesheet" href="css/bukti.css">
  <script src="js/bukti.js"></script>
  <script src="js/admin.js"></script>
  <script src="js/menu.js"></script>
<?= $this->endSection() ?>
