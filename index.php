<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar Form PHP</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=BBH+Sans+Hegarty&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap');

        .background {
            top: 0;
            left: 0;
            background-image: url('background-random.jpg');
            background-size: cover;
            width: 100%;
            height: 100%;
            filter: brightness(60%);
            position: fixed;
            z-index: -1;
        }

        .input {
            text-align: center;
            align-items: center;
            margin: auto;
            margin-top: 40px;
            width: 50%;
            padding:20px 0;
            border: 1px solid gray;
            backdrop-filter: blur(5px);
            border-radius: 25px;
        }

        h1 {
            font-family: "BBh Sans Hegarty", sans-serif;
            font-weight: 100;
            letter-spacing: 2px;
            color: white;
        }

        label,
        p {
            font-family: "Oswald", sans-serif;
            font-weight: bolder;
            color: white;
        }

        .Name,
        .NIS,
        .Alamat,
        .Agama {
            width: 300px;
            height: 40px;
            background: none;
            border: 1px solid gray;
            backdrop-filter: blur(10px);
            border-radius: 7px;
        }

        select {
            color: whitesmoke;
        }

        option {
            color: black;
        }

        input::placeholder,
        textarea::placeholder {
            color: whitesmoke;
        }

        .submit {
            width: 100px;
            height: 40px;
            background: #2e3d5cff;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .submit:hover {
            transform: scale(1.2);
        }

        .output {
            text-align: center;
            align-items: center;
            margin: auto;
            margin-top: 40px;
            width: 50%;
            padding:20px 0;
            border: 1px solid gray;
            backdrop-filter: blur(5px);
            border-radius: 25px;
        }

    </style>
</head>

<body>
    <div class="background"></div>

    <div class="input">
        <h1>Form Biodata</h1>
        <form action="./" method="POST">
            <div class="Form-input">
                <label for="Name">Nama Lengkap </label><br>
                <input type="text" id="name" name="nama_lengkap" placeholder="Masukkan nama lengkap anda" class="Name" required>
            </div><br>
            <div class="Form-input">
                <label for="NIS">NIS </label><br>
                <input type="number" id="NIS" name="NIS" placeholder="Masukkan NIS anda" class="NIS" required>
            </div><br>
            <div class="Form-input">
                <label>Jenis Kelamin</label><br>
                <label for="Jenis Kelamin">Laki-laki</label>
                <input type="radio" id="Jenis Kelamin" name="Jenis_Kelamin" value="Laki-laki" required>
                <br>
                <label for="Jenis Kelamin">Perempuan</label>
                <input type="radio" id="Jenis Kelamin" name="Jenis_Kelamin" value="Perempuan" required>
            </div><br>
            <div class="Form-input">
                <label for="Alamat">Alamat</label><br>
                <textarea name="Alamat" id="Alamat" placeholder="Masukkan Alamat Anda" class="Alamat" required></textarea>
            </div><br>
            <div class="Form-input">
                <label for="Agama">Agama</label><br>
                <select name="Agama" id="Agama" class="Agama" required>
                    <option value="">Pilih agama anda</option>
                    <option value="Islam">Islam</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Katholik">Katholik</option>
                    <option value="Buddha">Buddha</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Khonghucu">Khonghucu</option>
                </select>
            </div><br>
            <button type="submit" name="submit" class="submit">Simpan</button>
        </form>
    </div>

    <div class="output">
        <h1>Biodata Anda</h1>
    <?php
    if (isset($_POST["submit"])) {
        $nama = $_POST["nama_lengkap"];
        $NIS = $_POST["NIS"];
        $Jenis_Kelamin = $_POST["Jenis_Kelamin"];
        $Alamat = $_POST["Alamat"];
        $Agama = $_POST["Agama"];

        echo "<p>Nama Lengkap: " . htmlspecialchars($nama) . "</p>";
        echo "<p>NIS: " . htmlspecialchars($NIS) . "</p>";
        echo "<p>Jenis Kelamin: " . htmlspecialchars($Jenis_Kelamin) . "</p>";
        echo "<p>Alamat: " . htmlspecialchars($Alamat) . "</p>";
        echo "<p>Agama: " . htmlspecialchars($Agama) . "</p>";
    }
    ?>
    </div>
</body>

</html>