
<?php
$nama_lembaga = $nama_lembaga ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> | SIP ASET PAUD-PNF</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --navy: #142d4e;
            --blue: #2563eb;
            --muted: #7a879b;
            --line: #e7edf5;
            --bg: #f5f8fd;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 30px;
            font-family: Inter, sans-serif;
            background: var(--bg);
            color: #1c2e49;
        }

        .container {
            max-width: 850px;
            margin: 35px auto;
        }

        .back {
            display: inline-flex;
            gap: 8px;
            align-items: center;
            color: #64748b;
            font-size: 12px;
            text-decoration: none;
            margin-bottom: 20px;
        }

        .back:hover { color: var(--blue); }

        .card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 15px;
            padding: 28px;
            box-shadow: 0 4px 14px #1b376408;
        }

        h1 {
            margin: 0 0 7px;
            color: var(--navy);
            font-size: 22px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 25px;
        }

        .inventory-code {
            padding: 18px;
            background: #edf4ff;
            border: 1px solid #dceaff;
            border-radius: 11px;
            margin-bottom: 25px;
        }

        .inventory-code small {
            display: block;
            color: #64748b;
            font-size: 11px;
            margin-bottom: 8px;
        }

        .inventory-code strong {
            color: #245bb4;
            font-size: 21px;
            letter-spacing: .03em;
        }

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .detail-item label {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 7px;
        }

        .detail-item strong {
            color: var(--navy);
            font-size: 13px;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .aktif {
            color: #087f5b;
            background: #e8f8f1;
        }

        .nonaktif {
            color: #bd3443;
            background: #fff1f2;
        }

        @media (max-width: 600px) {
            body { padding: 15px; }
            .details { grid-template-columns: 1fr; }
            .card { padding: 20px; }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="<?= site_url('aset') ?>" class="back">
        <i class="fas fa-arrow-left"></i>
        Kembali ke Data Aset
    </a>

    <div class="card">

        <h1>Detail Aset</h1>
        <p class="subtitle">
            Informasi lengkap nomor inventaris barang.
        </p>

        <div class="inventory-code">
            <small>Nomor Inventaris</small>
            <strong><?= esc($detail['no_inventaris']) ?></strong>
        </div>

        <div class="details">

            <div class="detail-item">
                <label>Nama Aset</label>
                <strong><?= esc($detail['nama_aset'] ?? '-') ?></strong>
            </div>

            <div class="detail-item">
                <label>Kategori</label>
                <strong><?= esc($detail['nama_kategori'] ?? '-') ?></strong>
            </div>

            <div class="detail-item">
                <label>Nama Lembaga</label>
                <strong><?= esc($detail['nama_lembaga'] ?? '-') ?></strong>
            </div>

            <div class="detail-item">
                <label>Kondisi</label>
                <strong><?= esc($detail['kondisi'] ?? '-') ?></strong>
            </div>

            <div class="detail-item">
                <label>Status Inventaris</label>
                <?php if ($detail['status'] === 'Aktif') : ?>
                    <span class="status aktif">Aktif</span>
                <?php else : ?>
                    <span class="status nonaktif">Tidak Aktif</span>
                <?php endif; ?>
            </div>

            <div class="detail-item">
                <label>Tanggal Pencatatan</label>
                <strong>
                    <?= !empty($detail['created_at'])
                        ? date('d-m-Y H:i', strtotime($detail['created_at']))
                        : '-' ?>
                </strong>
            </div>

        </div>

    </div>

</div>

</body>
</html>
