/* File: assets/js/script.js */

$(document).ready(function() {
    // Simpan inisialisasi DataTables ke dalam variabel 'table'
    var table = $('.datatable').DataTable({
        language: {
            // Perbaikan Bahasa: Gunakan URL lengkap dengan 'https://'
            url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
        },
        columnDefs: [
            { orderable: false, targets: -1 } 
        ],
        dom: "<'row mb-3'<'col-sm-12 col-md-4'l><'col-sm-12 col-md-4 d-flex justify-content-center'B><'col-sm-12 col-md-4 text-end'f>>" +
             "<'row'<'col-sm-12'tr>>" +
             "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
        buttons: [
            {
                extend: 'excelHtml5',
                text: '<i class="fa-solid fa-file-excel me-1"></i> Excel',
                className: 'btn btn-success btn-sm',
                exportOptions: {
                    // Selektor ajaib: Ambil semua kolom KECUALI kolom paling akhir
                    columns: ':not(:last-child)', 
                    modifier: { page: 'current' },
                    format: {
                        body: function (data, row, column, node) {
                            // Hapus semua tag HTML tersembunyi, lalu tambahkan .trim() 
                            // untuk membersihkan spasi/enter berlebih di sekitar teks
                            let cleanData = data.replace(/<[^>]*>?/gm, '').trim();
                            
                            // Tambahkan simbol minus (-) di awal regex agar laba negatif 
                            // juga ikut terdeteksi sebagai angka murni
                            if (/^-?[0-9\.]+$/.test(cleanData)) {
                                return cleanData.replace(/\./g, '');
                            }
                            return cleanData;
                        }
                    }
                }
            },
            {
                extend: 'pdfHtml5',
                text: '<i class="fa-solid fa-file-pdf me-1"></i> PDF',
                className: 'btn btn-danger btn-sm ms-2',
                exportOptions: {
                    // Selektor ajaib: Ambil semua kolom KECUALI kolom paling akhir
                    columns: ':not(:last-child)',
                    modifier: { page: 'current' }
                },
                customize: function (doc) {
                    // Memposisikan judul di tengah
                    doc.content[0].alignment = 'center';
                    
                    // Menghitung jumlah kolom yang diekspor secara dinamis dari data PDF-nya
                    let colCount = doc.content[1].table.body[0].length;
                    
                    // Membuat array dinamis berisi bintang (*) sebanyak jumlah kolom
                    // Tanda '*' akan memerintahkan PDF membagi lebar kolom secara rata dan maksimal
                    doc.content[1].table.widths = Array(colCount).fill('*');
                }
            }
        ],

        // Perbaikan Tombol 'X' Pencarian
        initComplete: function() {
            let searchInput = $('.dataTables_filter input');
            
            // Membuat elemen tombol 'X'
            let clearBtn = $('<span class="clear-search" style="position:absolute; right:15px; top:50%; transform:translateY(-50%); cursor:pointer; display:none; color:#dc3545;"><i class="fa-solid fa-xmark"></i></span>');
            
            // Membungkus input search dan menambahkan tombol 'X' di dalamnya
            searchInput.wrap('<div class="position-relative d-inline-block"></div>');
            searchInput.after(clearBtn);

            // Munculkan tombol 'X' saat pengguna mulai mengetik
            searchInput.on('input', function() {
                if ($(this).val().length > 0) {
                    clearBtn.show();
                } else {
                    clearBtn.hide();
                }
            });

            // Aksi ketika tombol 'X' diklik
            clearBtn.on('click', function() {
                searchInput.val('').trigger('input'); // Kosongkan input form
                table.search('').draw();              // Reset pencarian tabel
                searchInput.focus();                  // Kembalikan kursor ke input
            });
        }
    });

    // ================= DATATABLES SIMPLE (Tanpa Export & Tanpa Search) =================
    var tableSimple = $('.datatable-simple').DataTable({
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
        },
        columnDefs: [
            { orderable: false, targets: -1 }
        ],
        // Hapus huruf 'f' (filter) dari DOM agar form pencarian hilang
        dom: "<'row mb-3'<'col-sm-12'l>>" +
             "<'row'<'col-sm-12'tr>>" +
             "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>"
        
        // Catatan: Fungsi initComplete yang berisi script tombol 'X' pembersih 
        // sudah dihapus karena form search-nya sekarang sudah tidak ada.
    });

    // Fungsi Toggle Minimize Sidebar + Simpan Memori
    $('#toggleSidebar').on('click', function() {
        let sidebar = $('#sidebar');
        sidebar.toggleClass('collapsed');
        
        // Cek apakah sidebar sekarang memiliki class 'collapsed'
        if (sidebar.hasClass('collapsed')) {
            // Simpan status ke memori browser
            localStorage.setItem('sidebarState', 'collapsed');
        } else {
            // Hapus/ubah status di memori browser
            localStorage.setItem('sidebarState', 'expanded');
        }
    });
});

// ================= SCRIPT KALKULASI HARGA OTOMATIS =================
// Kita gunakan jQuery agar lebih rapi dan konsisten dengan script lainnya
$(document).ready(function() {
    // Jalankan fungsi ini pada setiap form yang memiliki class 'form-kalkulasi'
    $('.form-kalkulasi').each(function() {
        let form = $(this);
        let inputBeli = form.find('.calc-beli');
        let inputQty = form.find('.calc-qty');
        let inputPak = form.find('.calc-pak');

        // Saat Harga Pak diisi -> Hitung Harga Beli (Harga Pak / Qty)
        inputPak.on('input', function() {
            let pak = parseFloat($(this).val()) || 0;
            let qty = parseFloat(inputQty.val()) || 0;
            if (qty > 0) {
                inputBeli.val(Math.round(pak / qty));
            }
        });

        // Saat Harga Beli diisi -> Hitung Harga Pak (Harga Beli * Qty)
        inputBeli.on('input', function() {
            let beli = parseFloat($(this).val()) || 0;
            let qty = parseFloat(inputQty.val()) || 0;
            if (qty > 0) {
                inputPak.val(Math.round(beli * qty));
            }
        });

        // Saat Qty (Restok) diisi -> Otomatis sesuaikan Harga Pak
        inputQty.on('input', function() {
            let qty = parseFloat($(this).val()) || 0;
            let beli = parseFloat(inputBeli.val()) || 0;
            if (qty > 0 && beli > 0) {
                inputPak.val(Math.round(beli * qty));
            }
        });
    });
});

document.addEventListener('DOMContentLoaded', function() {
    // Logika untuk tombol "Terkini"
    const btnTerkini = document.querySelectorAll('.btn-terkini');
    
    btnTerkini.forEach(btn => {
        btn.addEventListener('click', function() {
            // Cari form yang menaungi tombol ini
            let row = this.closest('.row');
            let inputTanggal = row.querySelector('input[type="date"]');
            let inputWaktu = row.querySelector('input[type="time"]');
            
            // Ambil waktu dari sistem pengguna saat ini
            let now = new Date();
            
            // Format Tanggal (YYYY-MM-DD)
            let yyyy = now.getFullYear();
            let mm = String(now.getMonth() + 1).padStart(2, '0');
            let dd = String(now.getDate()).padStart(2, '0');
            
            // Format Waktu (HH:MM:SS) dengan tambahan Detik
            let hh = String(now.getHours()).padStart(2, '0');
            let min = String(now.getMinutes()).padStart(2, '0');
            let ss = String(now.getSeconds()).padStart(2, '0'); // Tambahan detik
            
            // Masukkan data ke dalam form secara otomatis
            inputTanggal.value = `${yyyy}-${mm}-${dd}`;
            inputWaktu.value = `${hh}:${min}:${ss}`; // Format disesuaikan
        });
    });
});

document.addEventListener('DOMContentLoaded', function() {
    
    // --- 1. Logika Kalkulasi Baris Dinamis ---
    const container = document.getElementById('container-produk');
    const btnTambahBaris = document.getElementById('btn-tambah-baris');
    const grandTotalElement = document.getElementById('grand-total');

    // Fungsi untuk menghitung total keseluruhan (Grand Total)
    function hitungGrandTotal() {
        let total = 0;
        document.querySelectorAll('.input-total').forEach(input => {
            total += parseFloat(input.value) || 0;
        });
        grandTotalElement.innerText = 'Rp ' + total.toLocaleString('id-ID');
    }

    // Fungsi untuk memasang event pendengar (listener) pada baris baru
    function pasangListenerBaris(baris) {
        const selectProduk = baris.querySelector('.select-produk');
        const inputStok = baris.querySelector('.input-stok'); // Ambil form stok
        const inputHarga = baris.querySelector('.input-harga');
        const inputJumlah = baris.querySelector('.input-jumlah');
        const inputTotal = baris.querySelector('.input-total');
        const btnHapus = baris.querySelector('.btn-hapus-baris');

        // Saat produk dipilih
        selectProduk.addEventListener('change', function() {
            const opsiTerpilih = this.options[this.selectedIndex];
            const harga = opsiTerpilih.getAttribute('data-harga');
            const stok = opsiTerpilih.getAttribute('data-stok'); // Baca data stok
            
            inputHarga.value = harga;
            inputStok.value = stok; // Lempar data stok ke form
            
            if (!inputJumlah.value) inputJumlah.value = 1;
            
            inputTotal.value = harga * inputJumlah.value;
            hitungGrandTotal();
        });

        // Saat jumlah diketik, hitung ulang total baris
        inputJumlah.addEventListener('input', function() {
            const harga = parseFloat(inputHarga.value) || 0;
            const jumlah = parseFloat(this.value) || 0;
            inputTotal.value = harga * jumlah;
            hitungGrandTotal();
        });

        // Saat tombol hapus baris diklik
        btnHapus.addEventListener('click', function() {
            if (document.querySelectorAll('.baris-produk').length > 1) {
                baris.remove();
                hitungGrandTotal();
            }
        });
    }

    // Pasang listener untuk baris pertama yang sudah ada
    pasangListenerBaris(document.querySelector('.baris-produk'));

    // --- 2. Logika Tambah Baris Baru ---
    btnTambahBaris.addEventListener('click', function() {
        // Kloning baris pertama
        const barisPertama = document.querySelector('.baris-produk');
        const barisBaru = barisPertama.cloneNode(true);
        
        // Kosongkan nilai input pada baris kloningan
        barisBaru.querySelector('.select-produk').selectedIndex = 0;
        barisBaru.querySelector('.input-stok').value = ''; // Kosongkan form stok
        barisBaru.querySelector('.input-harga').value = '';
        barisBaru.querySelector('.input-jumlah').value = '';
        barisBaru.querySelector('.input-total').value = '';
        
        // Aktifkan tombol silang merah di baris kloningan
        barisBaru.querySelector('.btn-hapus-baris').disabled = false;

        container.appendChild(barisBaru);
        pasangListenerBaris(barisBaru);
    });
    
    // --- 3. Logika Tombol Terkini (Global) ---
    // Logika ini sama persis dengan yang ada di halaman Restok
    const btnTerkini = document.querySelectorAll('.btn-terkini');
    btnTerkini.forEach(btn => {
        btn.addEventListener('click', function() {
            let row = this.closest('.row');
            let inputTanggal = row.querySelector('input[type="date"]');
            let inputWaktu = row.querySelector('input[type="time"]');
            
            let now = new Date();
            let yyyy = now.getFullYear();
            let mm = String(now.getMonth() + 1).padStart(2, '0');
            let dd = String(now.getDate()).padStart(2, '0');
            
            let hh = String(now.getHours()).padStart(2, '0');
            let min = String(now.getMinutes()).padStart(2, '0');
            let ss = String(now.getSeconds()).padStart(2, '0');
            
            inputTanggal.value = `${yyyy}-${mm}-${dd}`;
            inputWaktu.value = `${hh}:${min}:${ss}`;
        });
    });

    // --- 4. Logika Validasi Stok Sebelum Simpan ---
    const formPenjualan = document.querySelector('#modalTambahPenjualan form');
    
    formPenjualan.addEventListener('submit', function(event) {
        let isValid = true;
        let pesanError = '';

        // Looping (periksa) setiap baris produk yang ditambahkan
        document.querySelectorAll('.baris-produk').forEach(function(baris, index) {
            const select = baris.querySelector('.select-produk');
            const opsiTerpilih = select.options[select.selectedIndex];
            const namaProduk = opsiTerpilih.value;
            
            // Cek jika ada produk yang dipilih
            if (namaProduk !== "") {
                const stok = parseInt(opsiTerpilih.getAttribute('data-stok')) || 0;
                const jumlahBeli = parseInt(baris.querySelector('.input-jumlah').value) || 0;

                // Cek apakah stok 0
                if (stok === 0) {
                    isValid = false;
                    pesanError += `- Stok produk "${namaProduk}" sedang KOSONG.\n`;
                } 
                // Cek apakah jumlah beli melebihi stok
                else if (jumlahBeli > stok) {
                    isValid = false;
                    pesanError += `- Jumlah beli "${namaProduk}" (${jumlahBeli}) melebihi sisa stok (${stok}).\n`;
                }
            }
        });

        // Jika tidak valid, batalkan proses simpan dan tampilkan alert
        if (!isValid) {
            event.preventDefault(); // Mencegah form terkirim ke server
            alert("GAGAL MENYIMPAN!\n\n" + pesanError + "\nSilakan sesuaikan data Anda terlebih dahulu.");
        }
    });

});