INSERT INTO `hospitals` (`id`, `name`, `address`, `phone`, `email`) VALUES
(1, 'RS Hasan Sadikin', 'Jl. Pasteur No. 38, Pasteur, Kec. Sukajadi, Kota Bandung, Jawa Barat 40161', '0222551111', 'rshs@example.com'),
(2, 'RS Santo Borromeus', 'Jl. Ir. H. Juanda No. 100, Lebakgede, Kecamatan Coblong, Kota Bandung, Jawa Barat 40132', '0222552000', 'santoborromeus@example.com'),
(3, 'Santosa Hospital Bandung Central', 'Jl. Kebon Jati No. 38, Kebon Jeruk, Kec. Andir, Kota Bandung, Jawa Barat 40181', '0224248555', 'shbc@example.com'),
(4, 'Rumah Sakit Immanuel', 'Jl. Kopo No. 161, Situsaeur, Kec. Bojongloa Kidul, Kota Bandung, Jawa Barat 40233', '0225201656', 'immanuel@example.com');

INSERT INTO `patients` (`id`, `name`, `address`, `phone`, `hospital_id`) VALUES
(1, 'Aldi Wijaya', 'Jl. A.H. Nasution No. 66, Cicaheum, Kec. Kiaracondong, Kota Bandung, Jawa Barat 40285', '0229111111', 1),
(2, 'Ariana Grande', 'Jl. Kebon Jati No. 38, Kebon Jeruk, Kec. Andir, Kota Bandung, Jawa Barat 40181', '0224248555', 1),
(3, 'Budi Hartono', 'Jl. Dr. Setiabudi No. 144, Isola, Kec. Sukasari, Kota Bandung, Jawa Barat 40164', '0222551111', 2),
(4, 'Cici Pujianti', 'Jl. Raya Cileunyi No. 33, Cileunyi, Kec. Cileunyi, Kabupaten Bandung, Jawa Barat 40624', '0222552000', 3),
(5, 'Dewi Wulandari', 'Jl. Ciumbuleuit No. 116, Ciumbuleuit, Kec. Cidadap, Kota Bandung, Jawa Barat 40142', '0225201656', 4),
(6, 'Eko Prasetyo', 'Jl. Kebon Jati No. 38, Kebon Jeruk, Kec. Andir, Kota Bandung, Jawa Barat 40181', '0224248555', 4),
(7, 'Fajar Satria', 'Jl. Dr. Setiabudi No. 144, Isola, Kec. Sukasari, Kota Bandung, Jawa Barat 40164', '0222551111', 3),
(8, 'Galuh Kurniawan', 'Jl. Raya Cileunyi No. 33, Cileunyi, Kec. Cileunyi, Kabupaten Bandung, Jawa Barat 40624', '0222552000', 1),
(9, 'Hana Permata', 'Jl. Ciumbuleuit No. 116, Ciumbuleuit, Kec. Cidadap, Kota Bandung, Jawa Barat 40142', '0225201656', 4),
(10, 'Indra Widyatama', 'Jl. A.H. Nasution No. 66, Cicaheum, Kec. Kiaracondong, Kota Bandung, Jawa Barat 40285', '0229111111', 3);

