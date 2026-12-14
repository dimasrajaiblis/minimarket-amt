<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card p-4">

            <h2><?= $product ? 'Edit' : 'Tambah' ?> Barang</h2>

            <?php if (session('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach (session('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endif ?>

            <form method="post"
                  action="<?= $product ? '/products/update/'.$product['id'] : '/products/create' ?>">

                <?= csrf_field() ?>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Kode Barang</label>
                        <input type="text"
                               class="form-control"
                               name="code"
                               maxlength="50"
                               value="<?= esc(old('code', $product['code'] ?? '')) ?>"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nama Barang</label>
                        <input type="text"
                               class="form-control"
                               name="name"
                               maxlength="150"
                               value="<?= esc(old('name', $product['name'] ?? '')) ?>"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Stok</label>
                        <input type="number"
                               class="form-control"
                               name="stock"
                               min="0"
                               step="1"
                               value="<?= esc(old('stock', $product['stock'] ?? 0)) ?>"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Kedaluwarsa</label>
                        <input type="date"
                               class="form-control"
                               name="expired_at"
                               value="<?= esc(old('expired_at', $product['expired_at'] ?? '')) ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Harga Jual (Rp)</label>
                        <input type="number"
                               class="form-control"
                               name="selling_price"
                               min="1"
                               step="0.01"
                               value="<?= esc(old('selling_price', $product['selling_price'] ?? '')) ?>"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Harga Modal (Rp)</label>
                        <input type="number"
                               class="form-control"
                               name="capital_price"
                               min="0"
                               step="0.01"
                               value="<?= esc(old('capital_price', $product['capital_price'] ?? '')) ?>"
                               required>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary mt-4">
                    <?= $product ? 'Simpan Perubahan' : 'Tambah Barang' ?>
                </button>

                <a href="/products" class="btn btn-light mt-4">
                    Batal
                </a>

            </form>

        </div>
    </div>
</div>

<?= $this->endSection() ?>
