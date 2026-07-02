$(document).ready(function () {

    $("#formTambahPengguna").submit(function (e) {

        e.preventDefault();

        $.ajax({

            url: "tambah_pengguna2.php",

            type: "POST",

            data: $(this).serialize(),

            beforeSend: function () {

                $(".btnSimpan").prop("disabled", true);

            },

            success: function (response) {

                if (response.trim() == "success") {

                    alert("Data berhasil ditambahkan");

                    $("#formTambahPengguna")[0].reset();

                    window.location = "pengguna.php";

                } else {

                    alert("Data gagal ditambahkan");

                }

            },

            complete: function () {

                $(".btnSimpan").prop("disabled", false);

            },

            error: function () {

                alert("Terjadi kesalahan.");

            }

        });

    });

});