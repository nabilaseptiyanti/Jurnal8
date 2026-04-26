<style>
body {
    font-family: Arial, sans-serif;
    background-color: #FAFAFA;
}

h2 {
    color: #6B8E6E;
}

form {
    background: #ffffff;
    padding: 20px;
    border-radius: 15px;
    width: 300px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

input, textarea {
    width: 100%;
    padding: 8px;
    border-radius: 8px;
    border: 1px solid #ddd;
}

button {
    background-color: #A8C3A0;
    color: white;
    padding: 10px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
}

button:hover {
    background-color: #8FAA87;
}

table {
    margin-top: 20px;
    border-collapse: collapse;
    width: 100%;
}

th {
    background-color: #F4C2C2;
    color: #333;
}

td, th {
    padding: 10px;
    border: 1px solid #ddd;
}

a {
    color: #A8C3A0;
    text-decoration: none;
    font-weight: bold;
}

a:hover {
    color: #F4C2C2;
}
</style>
<h2>🌿 Data Pasar Cerdas</h2>

<form method="post" action="<?php echo base_url('index.php/pasar/simpan'); ?>" enctype="multipart/form-data">
    <input type="text" name="nama_pasar" placeholder="Nama Pasar" required><br><br>
    
    <textarea name="alamat" placeholder="Alamat"></textarea><br><br>
    
    <input type="file" name="foto"><br><br>
    
    <button type="submit">Simpan</button>
</form>

<hr>

<table border="1">
<tr>
    <th>Nama</th>
    <th>Alamat</th>
    <th>Foto</th>
    <th>Aksi</th>
</tr>

<?php foreach($pasar as $p): ?>
<tr>
    <td><?php echo $p->nama_pasar; ?></td>
    <td><?php echo $p->alamat; ?></td>
    <td>
        <?php if($p->foto): ?>
            <img src="<?php echo base_url('upload/'.$p->foto); ?>" width="100">
        <?php endif; ?>
    </td>
    <td>
        <a href="<?php echo base_url('index.php/pasar/hapus/'.$p->id); ?>">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>
</table>