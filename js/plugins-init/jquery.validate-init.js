jQuery(".form-valide").validate({
    rules: {
        "Nama": {
            required: !0,
            minlength: 3
        },
        "Supplier": {
            required: !0
        },
        "ContSupplier": {
            required: !0
        },
        "TanggalPengadaan": {
            required: !0
        },
        "KodeKategori1": {
            required: !0
        },
        "Jumlah": {
            required: !0,
            number: !0,
            min: 1,
        },
        "HargaSatuan": {
            required: !0,
            // number: !0
        },
        "Harga": {
            required: !0,
            // number: !0
        },
        "NamaBarang1": {
            required: !0,
        },
        "KodeRuangan": {
            required: !0
        },
        "KodeSubKategori": {
            required: !0
        },
        "latarBelakang": {
            required: !0,
            minlength: 5
        },
        "maksud": {
            required: !0,
            minlength: 5
        },
        "tujuan": {
            required: !0,
            minlength: 5
        },
        "Kualitas": {
            required: !0
        },
        "KodeWilayah": {
            required: !0
        },
        "KodeFungsi": {
            required: !0
        },
        "Satuan": {
            required: !0
        },
        "NewBarang": {
            required: !0,
            minlength: 5
        },
        // "NamaSpek[0]": {
        //     required: !0
        // },
        // "Spek[0]": {
        //     required: !0
        // },
    },
    messages: {
        "Nama": {
            required: "Masukkan nama produk!",
            minlength: "Harus terdiri dari minimal 3 karakter"
        },
        "Supplier": {
            required: "Masukkan nama supplier!"
        },
        "ContSupplier": {
            required: "Masukkan kontak supplier yang dapat dihubungi!"
        },
        "TanggalPengadaan": "Masukkan tanggal pengadaan",
        "Jumlah": {
            required: "Masukkan jumlah stok produk",
            number: "Masukkan dalam angka!",
            min: "Jumlah stok harus lebih dari 1!",
        },
        "HargaSatuan": {
            required: "Masukkan harga satuan barang!",
            // number: "Masukkan dalam angka!"
        },
        "Harga": {
            required: "Masukkan harga seluruh produk",
            // number: "Masukkan dalam angka!"
        },
        "NamaBarang1": {
            required: "Pilih salah satu barang yang sesuai!",
        },
        "KodeRuangan": {
            required: "Pilih salah satu ruangan!"
        },
        "KodeKategori1": {
            required: "Pilih salah satu kategori!"
        },
        "KodeSubKategori": {
            required: "Pilih salah satu sub kategori!"
        },
        "latarBelakang": {
            required: "Masukkan latar belakang untuk surat pengadaan!",
            minlength: "Harus terdiri dari minimal 5 karakter"
        },
        "maksud": {
            required: "Masukkan maksud untuk surat pengadaan!",
            minlength: "Harus terdiri dari minimal 5 karakter"
        },
        "tujuan": {
            required: "Masukkan tujuan untuk surat pengadaan!",
            minlength: "Harus terdiri dari minimal 5 karakter"
        },
        "latarBelakang": {
            required: "Masukkan latar belakang untuk surat pengadaan!",
            minlength: "Harus terdiri dari minimal 5 karakter"
        },
        "Kualitas": {
            required: "Pilih salah satu kualitas barang!"
        },
        "KodeWilayah": {
            required: "Pilih salah satu Unit Esolon II!"
        },
        "KodeFungsi": {
            required: "Pilih salah satu Unit Eselon III!"
        },
        "Satuan": {
            required: "Masukkan satuan barang!"
        },
        "NewBarang": {
            required: "Masukkan nama barang dengan detail!",
            minlength: "Harus terdiri dari minimal 5 karakter"
        },
        // "NamaSpek[0]": {
        //     required: "Masukkan kategori spesifikasi!"
        // },
        // "Spek[0]": {
        //     required: "Masukkan detail spesifikasi!"
        // },
    },

    ignore: [],
    errorClass: "invalid-feedback animated fadeInUp",
    errorElement: "div",
    errorPlacement: function (e, a) {
        jQuery(a).parents(".form-group > div").append(e)
    },
    highlight: function (e) {
        jQuery(e).closest(".form-group").removeClass("is-invalid").addClass("is-invalid")
    },
    success: function (e) {
        jQuery(e).closest(".form-group").removeClass("is-invalid"), jQuery(e).remove()
    },
});

jQuery(".form-valide1").validate({
    rules: {
        "NamaBarang": {
            required: !0,
            minlength: 3
        },
        "Merk": {
            required: !0,
            minlength: 3
        },
        "KodeRuangan": {
            required: !0
        },
        "Foto": {
            extension: "png|jpe?g",
            // filesize: 1048576
        },
        "Kualitas": {
            required: !0
        },
        "TanggalRusak": {
            required: !0
        },
    },
    messages: {
        "NamaBarang": {
            required: "Masukkan nama barang!",
            minlength: "Harus terdiri dari minimal 3 karakter"
        },
        "Merk": {
            required: "Masukkan merk barang!",
            minlength: "Harus terdiri dari minimal 3 karakter"
        },
        "KodeRuangan": {
            required: "Pilih salah satu ruangan!"
        },
        "Foto": {
            extension: "File harus memiliki format PNG atau JPG",
            // filesize: "file harus kurang dari 1MB"
        },
        "Kualitas": {
            required: "Pilih salah satu kualitas barang!"
        },
        "TanggalRusak": {
            required: "Masukkan tanggal rusak barang!"
        },
    },
    ignore: [],
    errorClass: "invalid-feedback animated fadeInUp",
    errorElement: "div",
    errorPlacement: function (e, a) {
        jQuery(a).parents(".form-group > div").append(e)
    },
    highlight: function (e) {
        jQuery(e).closest(".form-group").removeClass("is-invalid").addClass("is-invalid")
    },
    success: function (e) {
        jQuery(e).closest(".form-group").removeClass("is-invalid"), jQuery(e).remove()
    },
});

jQuery(".form-valide3").validate({
    rules: {
        "TanggalMulai": {
            required: !0
        },
        "TempatPemeliharaan": {
            required: !0
        },
        "KodeBarang": {
            required: !0
        },
        "Nota": {
            extension: "pdf",
            filesize: 1048576
        },
    },
    messages: {
        "TanggalMulai": {
            required: "Masukkan tanggal mulai pemeliharaan!"
        },
        "TempatPemeliharaan": {
            required: "Masukkan tempat pemeliharaan!"
        },
        "KodeBarang": {
            required: "Pilih salah satu barang!"
        },
        "Nota": {
            extension: "File harus memiliki format PDF",
            filesize: "file harus kurang dari 1MB"
        },
    },

    ignore: [],
    errorClass: "invalid-feedback animated fadeInUp",
    errorElement: "div",
    errorPlacement: function (e, a) {
        jQuery(a).parents(".form-group > div").append(e)
    },
    highlight: function (e) {
        jQuery(e).closest(".form-group").removeClass("is-invalid").addClass("is-invalid")
    },
    success: function (e) {
        jQuery(e).closest(".form-group").removeClass("is-invalid"), jQuery(e).remove()
    },
});

jQuery(".form-valide4").validate({
    rules: {
        "TanggalMulai": {
            required: !0
        },
        "TempatPemeliharaan": {
            required: !0
        },
        "KodeBarang": {
            required: !0
        },
        "TanggalSelesai": {
            required: !0
        },
        "Harga": {
            required: !0
        },
        "Nota": {
            extension: "pdf",
            filesize: 1048576
        },

    },
    messages: {
        "TanggalMulai": {
            required: "Masukkan tanggal mulai pemeliharaan!"
        },
        "TempatPemeliharaan": {
            required: "Masukkan tempat pemeliharaan!"
        },
        "KodeBarang": {
            required: "Pilih salah satu barang!"
        },
        "TanggalSelesai": {
            required: "Masukkan tanggal selesai pemeliharaan!"
        },
        "Harga": {
            required: "Masukkan harga pemeliharaan barang!"
        },
        "Nota": {
            extension: "File harus memiliki format PDF",
            filesize: "file harus kurang dari 1MB"
        },
    },

    ignore: [],
    errorClass: "invalid-feedback animated fadeInUp",
    errorElement: "div",
    errorPlacement: function (e, a) {
        jQuery(a).parents(".form-group > div").append(e)
    },
    highlight: function (e) {
        jQuery(e).closest(".form-group").removeClass("is-invalid").addClass("is-invalid")
    },
    success: function (e) {
        jQuery(e).closest(".form-group").removeClass("is-invalid"), jQuery(e).remove()
    },
});

jQuery(".form-valide5").validate({
    rules: {
        "Username": {
            required: !0
        },
        "password": {
            required: !0
        },
    },
    messages: {
        "Username": {
            required: "Masukkan username Anda!"
        },
        "password": {
            required: "Masukkan password Anda!"
        },
    },

    ignore: [],
    errorClass: "invalid-feedback animated fadeInUp",
    errorElement: "div",
    errorPlacement: function (e, a) {
        jQuery(a).parents(".form-group > div").append(e)
    },
    highlight: function (e) {
        jQuery(e).closest(".form-group").removeClass("is-invalid").addClass("is-invalid")
    },
    success: function (e) {
        jQuery(e).closest(".form-group").removeClass("is-invalid"), jQuery(e).remove()
    },
});

jQuery(".form-valide6").validate({
    rules: {
        "KodeKategori1": {
            required: !0
        },
        "Dokumen": {
            extension: "pdf",
            filesize: 1048576
            // filesize: 10000000
        },
        "Dokumen1": {
            extension: "pdf",
            filesize: 1048576
        },
        "Alasan": {
            required: !0
        },
        "KodeFungsi": {
            required: !0
        },
        "KodeSubKategori": {
            required: !0
        },

    },
    messages: {
        "KodeKategori1": {
            required: "Pilih salah satu kategori barang!"
        },
        "Alasan": {
            required: "Masukkan detail alasan permintaan barang!"
        },
        "KodeFungsi": {
            required: "Pilih salah satu fungsi!"
        },
        "Dokumen": {
            extension: "File harus memiliki format PDF",
            filesize: "file harus kurang dari 1MB"
        },
        "Dokumen1": {
            extension: "File harus memiliki format PDF",
            filesize: "file harus kurang dari 1MB"
        },
        "KodeSubKategori": {
            required: "Pilih salah satu sub kategori barang!"
        }
    },

    ignore: [],
    errorClass: "invalid-feedback animated fadeInUp",
    errorElement: "div",
    errorPlacement: function (e, a) {
        jQuery(a).parents(".form-group > div").append(e)
    },
    highlight: function (e) {
        jQuery(e).closest(".form-group").removeClass("is-invalid").addClass("is-invalid")
    },
    success: function (e) {
        jQuery(e).closest(".form-group").removeClass("is-invalid"), jQuery(e).remove()
    },
});

jQuery(".form-valide2").validate({
    rules: {
        "KodeBarang": {
            required: !0
        },
        "Keluhan": {
            required: !0
        },
    },
    messages: {
        "KodeBarang": {
            required: "Pilih salah satu inventory!"
        },
        "Keluhan": {
            required: "Masukkan detail keluhan inventory!"
        },
    },

    ignore: [],
    errorClass: "invalid-feedback animated fadeInUp",
    errorElement: "div",
    errorPlacement: function (e, a) {
        jQuery(a).parents(".form-group > div").append(e)
    },
    highlight: function (e) {
        jQuery(e).closest(".form-group").removeClass("is-invalid").addClass("is-invalid")
    },
    success: function (e) {
        jQuery(e).closest(".form-group").removeClass("is-invalid"), jQuery(e).remove()
    },
});

jQuery(".form-valide-kategori").validate({
    rules: {
        "Kategori": {
            required: !0
        },
        "SubKategori[0]": {
            required: !0
        },
    },
    messages: {
        "Kategori": {
            required: "Masukkan nama kategori!"
        },
        "SubKategori[0]": {
            required: "Masukkan nama Subkategori!"
        },
    },

    ignore: [],
    errorClass: "invalid-feedback animated fadeInUp",
    errorElement: "div",
    errorPlacement: function (e, a) {
        jQuery(a).parents(".form-group > div").append(e)
    },
    highlight: function (e) {
        jQuery(e).closest(".form-group").removeClass("is-invalid").addClass("is-invalid")
    },
    success: function (e) {
        jQuery(e).closest(".form-group").removeClass("is-invalid"), jQuery(e).remove()
    },
});

jQuery(".form-valide-pegawai").validate({
    rules: {
        // "OldNIP": {
        //     required: !0
        // },
        "NIP": {
            required: !0,
            remote: {
                url: "/checknim",
                type: "post",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            }
        },
        "NIP1": {
            required: !0,
        },
        "Nama": {
            required: !0
        },
        "KodeWilayah": {
            required: !0
        },
        "KodeFungsi": {
            required: !0,
            remote: {
                url: "/checkchief",
                type: "post",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            }
        },
        "KodeFungsi1": {
            required: !0,
        },
        "KodeJabatan": {
            required: !0
        },
        "Pangkat": {
            required: !0
        },
        "Golongan": {
            required: !0
        },
        "email": {
            required: !0,
            email: true,
        },
        "Username": {
            required: !0,
            remote: {
                url: "/checkusername",
                type: "post",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            }
        },
        "Username1": {
            required: !0,
        },
        "password": {
            required: !0,
            minlength: 6
        },
        "passwordPE": {
            minlength: 6
        },
    },
    messages: {
        "NIP": {
            required: "Masukkan NIP pegawai!",
            remote: "NIP sudah terdaftar di sistem!"
        },
        "NIP1": {
            required: "Masukkan NIP pegawai!",
        },
        "Nama": {
            required: "Masukkan nama pegawai!"
        },
        "KodeWilayah": {
            required: "Pilih salah satu wilayah kantor BPS!"
        },
        "KodeFungsi": {
            required: "Pilih salah satu fungsi!",
            remote: "Kepala BPS wilayah ini sudah ada!"
        },
        "KodeFungsi1": {
            required: "Pilih salah satu fungsi!",
        },
        "KodeJabatan": {
            required: "Pilih salah satu jabatan!"
        },
        "Pangkat": {
            required: "Masukkan pangkat pegawai!"
        },
        "Golongan": {
            required: "Masukkan golongan pegawai!"
        },
        "NomorHP": {
            required: "Masukkan golongan pegawai!"
        },
        "email": {
            required: "Masukkan email pegawai!",
            email: "Masukkan email yang valid!",
        },
        "Username": {
            required: "Masukkan username pegawai!",
            remote: "username sudah digunakan!"
        },
        "Username1": {
            required: "Masukkan username pegawai!",
        },
        "password": {
            required: "Masukkan password pegawai!",
            minlength: "Minimal 6 karakter"
        },
        "passwordPE": {
            minlength: "Minimal 6 karakter"
        },
    },

    ignore: [],
    errorClass: "invalid-feedback animated fadeInUp",
    errorElement: "div",
    errorPlacement: function (e, a) {
        jQuery(a).parents(".form-group > div").append(e)
    },
    highlight: function (e) {
        jQuery(e).closest(".form-group").removeClass("is-invalid").addClass("is-invalid")
    },
    success: function (e) {
        jQuery(e).closest(".form-group").removeClass("is-invalid"), jQuery(e).remove()
    },
});

jQuery(".form-valide-stock").validate({
    rules: {
        "FungsiSt": {
            required: !0
        },
        "Penerima": {
            required: !0
        },
        "JumlahSt": {
            required: !0,
            number: !0,
            min: 1,
        },
    },
    messages: {
        "FungsiSt": {
            required: "Pilih salah satu fungsi!"
        },
        "Penerima": {
            required: "Pilih salah satu penerima barang!"
        },
        "JumlahSt": {
            required: "Masukkan jumlah stok barang yang di alokasi!",
            number: "Masukkan dalam angka",
            min: "Jumlah harus lebih dari 0"
        },
    },

    ignore: [],
    errorClass: "invalid-feedback animated fadeInUp",
    errorElement: "div",
    errorPlacement: function (e, a) {
        jQuery(a).parents(".form-group > div").append(e)
    },
    highlight: function (e) {
        jQuery(e).closest(".form-group").removeClass("is-invalid").addClass("is-invalid")
    },
    success: function (e) {
        jQuery(e).closest(".form-group").removeClass("is-invalid"), jQuery(e).remove()
    },
});

jQuery(".form-valide-with-icon").validate({
    rules: {
        "val-username": {
            required: !0,
            minlength: 3
        },
        "val-password": {
            required: !0,
            minlength: 5
        }
    },
    messages: {
        "val-username": {
            required: "Please enter a username",
            minlength: "Your username must consist of at least 3 characters"
        },
        "val-password": {
            required: "Please provide a password",
            minlength: "Your password must be at least 5 characters long"
        }
    },

    ignore: [],
    errorClass: "invalid-feedback animated fadeInUp",
    errorElement: "div",
    errorPlacement: function (e, a) {
        jQuery(a).parents(".form-group > div").append(e)
    },
    highlight: function (e) {
        jQuery(e).closest(".form-group").removeClass("is-invalid").addClass("is-invalid")
    },
    success: function (e) {
        jQuery(e).closest(".form-group").removeClass("is-invalid").addClass("is-valid")
    }

});
