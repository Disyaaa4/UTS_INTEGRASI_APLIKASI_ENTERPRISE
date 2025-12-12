<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - Perpustakaan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            font-size: 32px;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        
        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        
        input[type="text"]:focus,
        input[type="number"]:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn {
            padding: 14px 28px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.3s ease;
            flex: 1;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>✏️ Edit Buku</h1>
        
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error">
                ✗ <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>
        
        <form action="/books/update/<?= esc($book['id']) ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="form-group">
                <label for="Judul">Judul Buku *</label>
                <input type="text" id="Judul" name="Judul" value="<?= esc($book['Judul']) ?>" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="Pengarang">Pengarang *</label>
                    <input type="text" id="Pengarang" name="Pengarang" value="<?= esc($book['Pengarang']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="Penerbit">Penerbit *</label>
                    <input type="text" id="Penerbit" name="Penerbit" value="<?= esc($book['Penerbit']) ?>" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="Tahun_terbit">Tahun Terbit *</label>
                    <input type="number" id="Tahun_terbit" name="Tahun_terbit" value="<?= esc($book['Tahun_terbit']) ?>" min="1900" max="2099" required>
                </div>
                
                <div class="form-group">
                    <label for="Jumlah_halaman">Jumlah Halaman *</label>
                    <input type="number" id="Jumlah_halaman" name="Jumlah_halaman" value="<?= esc($book['Jumlah_halaman']) ?>" min="1" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="Kategori">Kategori *</label>
                    <select id="Kategori" name="Kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Fiksi" <?= $book['Kategori'] == 'Fiksi' ? 'selected' : '' ?>>Fiksi</option>
                        <option value="Non-Fiksi" <?= $book['Kategori'] == 'Non-Fiksi' ? 'selected' : '' ?>>Non-Fiksi</option>
                        <option value="Pendidikan" <?= $book['Kategori'] == 'Pendidikan' ? 'selected' : '' ?>>Pendidikan</option>
                        <option value="Sains" <?= $book['Kategori'] == 'Sains' ? 'selected' : '' ?>>Sains</option>
                        <option value="Teknologi" <?= $book['Kategori'] == 'Teknologi' ? 'selected' : '' ?>>Teknologi</option>
                        <option value="Sejarah" <?= $book['Kategori'] == 'Sejarah' ? 'selected' : '' ?>>Sejarah</option>
                        <option value="Biografi" <?= $book['Kategori'] == 'Biografi' ? 'selected' : '' ?>>Biografi</option>
                        <option value="Agama" <?= $book['Kategori'] == 'Agama' ? 'selected' : '' ?>>Agama</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="ISBN">ISBN *</label>
                    <input type="text" id="ISBN" name="ISBN" value="<?= esc($book['ISBN']) ?>" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="Status">Status *</label>
                <select id="Status" name="Status" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="Tersedia" <?= $book['Status'] == 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                    <option value="Dipinjam" <?= $book['Status'] == 'Dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
                </select>
            </div>
            
            <div class="btn-group">
                <a href="/books" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Update Buku</button>
            </div>
        </form>
    </div>
</body>
</html>