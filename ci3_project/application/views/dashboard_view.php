<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #FAFAFA;
        }

        .header {
            background: linear-gradient(135deg, #F4C2C2, #A8C3A0);
            padding: 20px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h2 {
            margin: 0;
        }

        .logout {
            background: white;
            color: #6B8E6E;
            padding: 8px 15px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            padding: 30px;
        }

        .card {
            width: 250px;
            background: white;
            padding: 20px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            text-align: center;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            color: #6B8E6E;
        }

        .btn {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 15px;
            background: #A8C3A0;
            color: white;
            border-radius: 10px;
            text-decoration: none;
        }

        .btn:hover {
            background: #8FAA87;
        }

        .grid {
            display: flex;
            gap: 20px;
        }
    </style>
</head>

<body>

<div class="header">
    <h2>🌸 Dashboard Pasar Cerdas</h2>
    <a class="logout" href="<?php echo base_url('index.php/auth/logout'); ?>">Logout</a>
</div>

<div class="container">

    <h3>Selamat datang 👋</h3>

    <div class="grid">

    <div class="card">
        <h3>📊 Data Pasar</h3>
        <p>Kelola data pasar dan upload foto</p>
        <a class="btn" href="<?php echo base_url('index.php/pasar'); ?>">Masuk</a>
    </div>

    <div class="card">
        <h3>📁 Profil</h3>
        <p>Informasi pengguna</p>
        <a class="btn" href="#">Lihat</a>
    </div>

</div>

</div>

</body>
</html>