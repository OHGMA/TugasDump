<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data</title>
    <style>
        h1{
            text-align: center;
        }
        .container{
            width: 400px;
            margin: auto;
        }
    </style>
</head>
<body>
    <h1>Input Data</h1>
    <div class="container">
        <form id ="form_matakuliah"action="proses_inputmatakuliah.php" method="post">
            <fieldset>
                <legend>Input Mata Kuliah</legend>
                <p>
                    <label for="namaDosen">Kode Mata Kuliah : </label>
                    <input type="text" name="kodeMapel" id="kodeMapel">
                </p>
                <p>
                    <label for="namaDosen">Nama Mata Kuliah : </label>
                    <input type="text" name="namaMapel" id="namaMapel">
                </p>
                <p>
                    <label for="noHp">SKS : </label>
                    <input type="tel" name="sks" id="sks">
                </p>
                <p>
                    <label for="noHp">Jam : </label>
                    <input type="tel" name="jam" id="jam">
                </p>
            </fieldset>
            <p>
                <input type="submit" name="input" value="Simpan ">
            </p>
        </form>
    </div>
</body>
</html>