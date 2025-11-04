
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Text Analyzer</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { background-color: #5a735a; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        .result { background-color: #f0f8f0; padding: 15px; border-radius: 4px; margin-top: 20px; }
        .result-item { margin-bottom: 10px; padding: 8px; background-color: white; border-radius: 3px; }
    </style>
</head>
<body>
    <h1>Text Analyzer</h1>
    <p>Analisis teks Anda dengan berbagai fungsi string PHP</p>
    
    <form method="POST" action="">
        <div class="form-group">
            <label for="text">Masukkan Teks:</label>
            <textarea id="text" name="text" rows="4" required></textarea>
        </div>
        
        <div class="form-group">
            <label for="search">Kata yang Dicari:</label>
            <input type="text" id="search" name="search" value="PHP">
        </div>
        
        <button type="submit">Analisis Teks</button>
    </form>
    
        
    </body>
</html>