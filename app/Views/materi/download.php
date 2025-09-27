<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Mempersiapkan Unduhan...</title>
    <meta http-equiv="refresh" content="1;url=<?= base_url('uploads/materi/' . esc($file, 'url')) ?>">
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; text-align: center; padding-top: 50px; background-color: #f8f9fc; color: #5a5c69; }
        .container { max-width: 600px; margin: auto; }
        a { color: #4e73df; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Mempersiapkan unduhan...</h2>
        <p>Tab ini akan menampilkan atau mengunduh file Anda secara otomatis.</p>
        <p>Jika tidak ada yang terjadi, <a href="<?= base_url('uploads/materi/' . esc($file, 'url')) ?>">klik di sini untuk mencoba lagi</a>.</p>
    </div>
</body>
</html>