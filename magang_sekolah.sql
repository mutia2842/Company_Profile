-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 01, 2025 at 03:07 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `magang_sekolah`
--

-- --------------------------------------------------------

--
-- Table structure for table `abouts`
--

CREATE TABLE `abouts` (
  `id` bigint NOT NULL,
  `school_name` varchar(255) NOT NULL,
  `school_logo` text NOT NULL,
  `school_banner` varchar(200) NOT NULL,
  `school_tagline` varchar(255) NOT NULL,
  `school_description` text NOT NULL,
  `since` date NOT NULL,
  `alamat` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `abouts`
--

INSERT INTO `abouts` (`id`, `school_name`, `school_logo`, `school_banner`, `school_tagline`, `school_description`, `since`, `alamat`) VALUES
(2, 'SMKN 1 SANDEN', '68ad2aba8c3d0_logo.png', '68ad2aba8b074_banner.png', 'SMKN 1 SANDEN JAYA JAYA SEPANJANG MASA', 'SMK Negeri 1 Sanden adalah salah satu sekolah menengah kejuruan negeri di Kabupaten Bantul, Daerah Istimewa Yogyakarta. Sekolah ini berdiri sebagai lembaga pendidikan yang berkomitmen untuk mencetak generasi muda yang terampil, profesional, serta siap menghadapi tantangan dunia kerja maupun melanjutkan pendidikan ke jenjang lebih tinggi', '2004-05-04', 'Jl. Samas, Ngemplak, Srigading, Sanden, Bantul, Daerah Istimewa Yogyakarta');

-- --------------------------------------------------------

--
-- Table structure for table `achievements`
--

CREATE TABLE `achievements` (
  `id` int NOT NULL,
  `image` varchar(200) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `achievements`
--

INSERT INTO `achievements` (`id`, `image`, `title`, `description`) VALUES
(3, '1756092259.png', 'Lomba Cipta Karya Puisi', 'Dalam rangka menyemarakkan, memeriahkan dan mengisi kemerdekaan Republik Indonesia ke 78, maka Perpustakaan Samudera Ilmu SMK Negeri 1 Sanden mengadakn lomba cipta karya puisi. Lomba ini diikuti oleh perwakilan siswa seluruh kelas. Dari seluruh kelas yang ada akhirnya muncul pemenang lomba, yakni juara 1 2 dan 3 antara lain sebagai berikut:\r\n\r\nJuara 1. Reni Nur Hanifah (XI TKR 1) puisi berjudul \" Tumpah Darah Indonesia\"\r\n\r\nJuara 2. Salsabila (XI APHPI) puisi berjudul \"Merah Putih Indonesiaku\"\r\n\r\nJuara 3. Syach Jehan (XI RPL) puisi berjudul \"Taruna\"\r\n\r\nSelamat kepada pemenang lomba, terus berkarya dan semoga dapat menginspirasi teman temannya.'),
(4, '1756093429.png', 'APRESIASI WIRAUSAHA BELIA MOMENKU SIAP BERKEMAS ANGKATAN 3 TAHUN 2024', 'Rabu, 30 Oktober 2024, selamat kepada taruni Bunga Fahzira (XI APHPi) menerima penghargaan sebagai Wirausaha Belia dalam Apresiasi Wirausaha Belia Momenku Siap Berkemas Angkatan 3 Tahun 2024 dari Dinas Dikpora DIY. Semoga usahanya maju dan berkembang.'),
(5, '1756094035.png', 'KEJUARAAN DAYUNG ARUNG JERAM IRF ASIA PASIFIK ARUNG PROGO FESTIVAL 2024', 'Selamat kepada taruna taruni yang meraih juara dalam Kejuaraan Dayung Arung Jeram IRF Asia Pasifik Arung Progo Festival 2024\r\n\r\nJuara 1 Local Mixed Slalom\r\n1. M. Irham Alfiandika (X TKPI)\r\n2. Febriana Dwi Rahmawati (X TBKR)\r\n3. Andini Ayu Firgarinata (X RPL 2)\r\n\r\nJuara 1 Local Mixed Head to Head\r\n1. Lazunka Awie Prihandoko (X NKPI 1)\r\n2. M. Daffa Alfarizi (X NKPI 1)\r\n3. Yusuf Dwi Purnomo (X TBKR)\r\n4. Galuh Rindiani (X RPL 2)\r\n5. Indah Dwi Saputri (X APAT)\r\n\r\nTerus semangat meraih prestasi'),
(6, '1756094265.png', 'KEJURDA SOFTBALL DIY 2024', 'Selamat, taruni Noviana Ramadhani, XII APHPi yang tergabung dalam tim softball Bantul, meraih juara 2 Putri dalam Kejurda Softball DIY 2024 pada 1 Desember 2024. Terus semangat meraih prestasi '),
(7, '1756096365.png', 'TINJU KELAS LAYANG RINGAN POP KAB BANTUL', 'Selamat atas prestasinya, taruna:\r\n1. Titan Alexandra (X TKR 2) Juara 1 Tinju Kelas Layang Ringan POP Kab Bantul\r\n2. Budi Santoso (X TKR 2) Juara 2 Tinju Kelas Layang Ringan POP Kab Bantul'),
(8, '1756096517.png', 'TAEKWONDO DALAM POP KAB BANTUL 2024', 'Selamat dan Sukses kepada taruna:\r\n1. Muhammad Rafly P (XI NKPI)\r\n2. Verdiyan Aditya P (XI NKPI)\r\natas prestasinya meraih juara 1 Taekwondo dalam POPKab Bantul 2024. ');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` bigint NOT NULL,
  `announcement_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `announcement_image` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `announcement_description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `announcement_title`, `announcement_image`, `announcement_description`) VALUES
(2, 'PENGUMUMAN KELULUSAN SISWA', '1755845614.png', '📢 Pengumuman Kelulusan SMK N 1 Sanden Tahun 2025\r\n\r\nDengan penuh rasa syukur ke hadirat Tuhan Yang Maha Esa, SMK N 1 Sanden mengumumkan bahwa hasil kelulusan peserta didik kelas XII Tahun Pelajaran 2024/2025 akan disampaikan pada:\r\n\r\n📅 Hari/Tanggal : Senin, 5 Mei 2025\r\n🕒 Waktu : Pukul 10.00 WIB\r\n📍 Tempat : SMK N 1 Sanden\r\n\r\nKelulusan ini merupakan hasil kerja keras, dedikasi, serta doa seluruh siswa, guru, dan orang tua/wali dalam mendampingi proses belajar. Diharapkan para siswa dapat menerima pengumuman ini dengan penuh kesyukuran, menjaga ketertiban, serta menghindari tindakan yang tidak sesuai dengan norma sekolah maupun masyarakat.\r\n\r\nKami mengucapkan selamat kepada seluruh peserta didik yang telah berhasil menyelesaikan pendidikan di SMK N 1 Sanden. Semoga ilmu yang diperoleh menjadi bekal berharga untuk melanjutkan ke jenjang yang lebih tinggi maupun terjun ke dunia kerja, serta senantiasa membawa nama baik sekolah.\r\n\r\n📌 Catatan:\r\nDiharapkan siswa hadir tepat waktu, menjaga ketertiban, dan menyambut kelulusan dengan penuh rasa syukur.\r\n\r\nSelamat kepada seluruh siswa yang telah menyelesaikan pendidikan di SMK N 1 Sanden. Semoga sukses di jenjang berikutnya! 🎓✨'),
(3, 'PENDAFTARAN JALUR DOMISILI RADIUS, JALUR  AFIRMASI, JALUR PRESTASI, JALUR MUTASI', '1756091327.png', 'Hallo adik-adik calon murid baru SMKN 1 Sanden, jangan lupa untuk mendaftarkan diri bagi yang berkesempatan mendaftar di Jalur Domisili Radius, Jalur Afirmasi, Jalur Prestasi, dan Jalur Mutasi pada Rabu dan Kamis, 25 dan 26 Juni 2025 secara daring di yogyaprov.spmb.id. Bagi yang Jalur Domisili Wilayah sabar dulu ya. Kami siap melayani Anda di Posko\r\n\r\nSPMB SMKN 1 Sanden.'),
(4, 'PENDAFTARAN JALUR REGULER/DOMISILI WILAYAH', '1756091415.png', 'Hallo adik-adik calon murid baru SMKN 1 Sanden, Jangan sampai terlewat ya, pendaftaran jalur reguler / Domisili Wilayah, daring di spmb.jogjaprov.id, Senin, 30 Juni 2025 pukul 08.00 WIB sampai dengan Selasa, 1 Juli 2025 pukul 16.00 WIB.\r\nSemangaat');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int NOT NULL,
  `image` varchar(200) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `image`, `title`, `content`) VALUES
(3, '1755503624.png', 'SELEKSI PT. JIAEC DALAM RANGKA SELEKSI KERJA DI PERUSAHAAN JEPANG', 'Hari ini Kamis 9 Februari 2023 telah dilaksanakan seleksi untuk kesempatan bekerja di Jepang yang dilaksanakan oleh PT. JIAEC. Kegiatan seleksi tersebut dilaksanakan di SMK Negeri 1 Sanden dan diikuti oleh siswa siswi kelas XII SMK Negeri 1 Sanden. Kegiatan ini rutin dilaksanakan guna merekrut tenaga kerja yang akan bekerja ditempatkan di perusahaan - perusahaan yang ada di Jepang. PT. JIAEC  merupakan mitra kami sejak tahun 2014 khususnya untuk membuka kesempatan para siswa dan alumni untuk bekerja di Jepang. Sampai saat ini telah banyak alumni dari kami yang telah bekerja di Jepang salah satunya melalui seleksi yang dilaksanakan oleh PT. JIAEC seperti hari ini.  Selanjutnya kami mengucapkan terimakasih kepada PT. JIAEC yang masih memberikan kepercayaan kepada kami SMK Negeri 1 Sanden serta memberikan kesempatan pada siswa siswi kami untuk meraih cita-citanya.'),
(4, '1755503305.png', 'SOSIALISASI PENERIMAAN POLRI, SIPSS DAN BINTARA OLEH TIM KAPOLDA DIY', 'Pada hari Selasa, 17 Januari 2023 di aula SMK Negeri 1 Sanden Polda DIY Irjen Pol Suwondo Nainggolan, S. I. K, M. H atau yang mewakili, bersama team didampingi Kapolres Bantul AKBP Ihsan, S.I.K atau yang mewakili melaksanakan sosialisasi penerimaan Akpol, SIP Sumber Sarjana dan Bintara Polri yang rencana akan dibuka mulai bulan Maret – April 2023.     Kegiatan yang dimaksudkan untuk meningkatkan animo masyarakat untuk bergabung menjadi anggota Polri. Menurut Irjen Pol Suwondo Nainggolan, S. I. K, M. H disamping untuk meningkatkan animo kegiatan ini juga untuk mencari calon – calon anggota Polri yang berkepribadian baik.     Peserta yang mendapatkan sosialisasi ini nampak begitu antusias hal ini tergambar dengan banyaknya pertanyaan yang dilontarkan. Pada kesempatan tersebut Irjen Pol Suwondo Nainggolan, S. I. K, M. H atau yang mewakili menyampaikan kepada peserta sosialisai apabila ingin menjadi anggota Polri agar mempersiapkan diri sejak saat ini dan tidak lupa untuk berdoa, berusaha, berikhtiar dan bertawakal. Jangan terbujuk oleh oknum yang menawarkan bisa meloloskan menjadi anggota Polri dengan imbalan tertentu. Pendaftaran online mulai 31 Maret – 11 April 2023 melalui laman resmi https://penerimaan.polri.go.id     Tim Sosialisasi tidak lupa mengucapkan banyak terimakasih kepada pihak sekolah yang sudah menyiapkan tempat dan meluangkan waktu sehingga kegiatan sosialisasi dapat terlaksana dengan baik.     Serta dalam kesempatan tersebut Kapolres Bantul AKBP Ihsan, S.I.K atau yang mewakili juga menyampaiakan himbauan kamtibmas tentang pentingnya tertib berlalulintas, dan di sarankan agar murid – murid SMK Negeri 1 Sanden dapat menjadi contoh tertib lalulintas dibanding sekolah yang lain.(ry)'),
(5, '1755503708.png', 'WEBINAR KELAS INDUSTRI GAMELAB KELAS X RPL', 'Webinar Sosialisasi Kelas Industri Gamelab Program Rekayasa Perangkat Lunak SMK Negeri 1 Sanden.  Kegiatan webinar berkelanjutan ini dilaksanakan pada hari Rabu, 11 Januari 2023 secara virtual via Zoom yang diikuti oleh peserta didik Kelas Industri Gamelab yang didampingi oleh Guru Pendamping Kelas Industri Ibu Ari Wahyu Saptarini, S. Kom.  Moderator acara adalah Ibu Evi S.Kom. selaku Admin Kelas Industri Gamelab.id dan Narasumber acara yaitu Bapak Bima Syroth Rizkiawan selaku Trainer Kelas Industri Gamelab.id. Kegiatan ini berjalan dengan tertib dan lancar sampai selesai acara.  Kelas Industri Gamelab adalah kelas khusus yang bertujuan untuk mencetak siswa-siswi lulusan SMK dengan Program intensif bernama Kelas Industri untuk mempersiapkan siswa SMK agar bisa menguasai kompetensi digital di bidangnya hingga Siap Berkarir dan Siap Wirausaha. yang profesional dan berdaya saing di dunia kerja dan dunia usaha. (ry)');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int NOT NULL,
  `contact` varchar(100) NOT NULL,
  `img` varchar(100) NOT NULL,
  `link_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `contact`, `img`, `link_url`) VALUES
(1, 'Website Sekolah', '1756108194.png', 'https://smkn1sanden.sch.id/index.php/routing/index'),
(3, 'Alamat Sekolah', '1756109826.png', 'https://share.google/Gk13Wua6Q0IL0OakZ');

-- --------------------------------------------------------

--
-- Table structure for table `cooperations`
--

CREATE TABLE `cooperations` (
  `id` bigint NOT NULL,
  `image` varchar(200) NOT NULL,
  `link` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cooperations`
--

INSERT INTO `cooperations` (`id`, `image`, `link`) VALUES
(2, '1755229240.png', 'https://www.gamelab.id/'),
(3, '1755229469.png', 'https://nissan.co.id//'),
(4, '1755229584.png', 'https://bumenredjaabadi.co.id/'),
(5, '1755229691.png', 'https://disnakertrans.bantulkab.go.id/'),
(6, '1755230273.png', 'https://jiaec.co.id/');

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` int NOT NULL,
  `image` varchar(200) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `galleries`
--

INSERT INTO `galleries` (`id`, `image`, `description`) VALUES
(2, '1756179427.png', 'Smk Negeri 1 Sanden mendapat kunjungan studi banding dari Smk Negeri 2 Klaten. Acara ini diselenggarakan di ruang tamu kepala sekolah Smk Negeri 1 Sanden. Kegiatan ini dilaksanakan pada hari Selasa, 17 Januari 2023. Tujuan dari kegiatan studi banding ini adalah untuk meningkatkan hubungan silaturahmi, menambah pengalaman, dan sharing ilmu seputar implementasi Kurikulum Merdeka, manajemen bengkel dan kelas industri gamlab pada program jurusan Rekayasa Perangkat Lunak (RPL).\r\n\r\nRombongan Smk Negeri 2 Klaten disambut dengan ramah oleh tuan rumah. Rombongan berjumlah 7 orang yang terdiri dari kepala sekolah, wakil kepala sekolah, dan guru pengampu mapel RPL. Acara dimulai dengan sambutan dari kepala sekolah Smk Negeri 1 Sanden, Kawit, S. Pd, M. T. Dilanjutkan dengan sambutan dari kepala sekolah Smk Negeri 2 Klaten, Ahmad Woro Nugroho, S. Pd, M. Eng. Sebagai pertanda bahwa Smk Negeri 2 Klaten diterima oleh tuan rumah, kepala masing-masing sekolah melakukan foto bersama.\r\n\r\nSalah satu guru dari Smk Negeri 2 Klaten menjelaskan alasan mereka melakukan studi banding ke sekolah yang berada di kota Yogyakarta ini. Alasan utama karena Smk N 1 Sanden sudah menjalankan kelas industri khususnya dalam program RPL (Rekayasa Perangkat Lunak). Sehingga mereka berharap bisa melakukan studi tiru yang nantinya dapat diterapkan di Smk Negeri 2 Klaten. Beliau juga menambahkan alasan memilih kompetensi RPL karena selaras dengan kompetensi yang ada di Smk Negeri 2 Klaten.\r\n\r\n“Harapan kami kita dapat mengambil ilmu dari Smk Negeri 1 Sanden yang nantinya semoga dapat kita aplikasikan di Smk kami. Sehingga nanti kita dapat ilmu tambahan, kita juga nambah wawasan, nambah ilmu terutama kaitannya dengan kelas industri,” ungkapnya.'),
(3, '1756179499.png', 'Staff Batalyon merupakan wadah bagi siswa untuk mengembangkan segala potensi yang ada sehingga terbentuk taruna taruni yang cerdas, kreatif, dinamis dan berprestasi. Staff Batalyon juga merupakan motor penggerak dalam kegiatan yang berkaitan dengan kepentingan siswa dan sekolah.\r\n\r\nSeperti halnya kepengurusan atau jabatan pada umumnya yang melakukan proses pergantian, Staff Batalyon pun demikian, guna terciptanya regenerasi yang berkesinambungan.\r\n\r\nPada hari Senin, 09 Januari 2023 pukul 07:30 WIB setelah upacara bendera yang diikuti seluruh pejabat sekolah, guru dan siswa Smk Negeri 1 Sanden, kemudian dilanjut dengan proses sertijab pengurus Staff Batalyon tahun 2023 dari ketua Staff Batalyon lama Danyon Putra Bayu Wijaya jurusan NKPI kepada ketua Staff Batalyon baru Danyon Abriet Syiam Ludhira jurusan RPL dengan ditandai penyerahan bendera Batalyon Smk Negeri 1 Sanden. Bapak Kawit, S. Pd, M. T selaku kepala sekolah didampingi waka ketarunaan memimpin proses pelantikan pengurus Staff Batalyon.\r\n\r\nDi atas hijaunya rumput lapangan dan di bawah cerahnya langit biru Smk Negeri 1 Sanden, seluruh rangkaian proses acara berjalan lancar dan disertai antusiasme dari seluruh warga sekolah yang hadir. Bapak Kawit, S. Pd, M. T dalam sambutannya memberikan dukungan, doa dan harapan agar kepengurusan Staff Batalyon periode 2023 dapat mengemban amanah ini dengan penuh keceriaan dan tanggung jawab, sehingga dapat menjalankan seluruh program kerja Staff Batalyon yang sudah direncanakan dengan baik.\r\n\r\nDalam penutup sambutannya Bapak Kawit, S. Pd, M. T menyampaikan, “Sekolah akan selalu hadir dan mendukung di setiap kegiatan Staff Batalyon, baik berupa finansial maupun segala fasilitas pendukung yang dibutuhkan oleh Staff Batalyon.”'),
(4, '1756179564.png', 'Peresmian kelas industri RPL Smk Negeri 1 Sanden oleh Bapak Kepala Dinas Pemuda dan Olahraga Daerah Istimewa Yogyakarta serta jajaran manajemen dari Gamelab Educa Studio di Smk Negeri 1 Sanden.'),
(5, '1756179614.png', 'Pembaretan siswa kelas XI (Angkatan 20) Smkn 1 Sanden dilaksanakan pada Rabu, 24 Juli 2024 di Desa Wisata Srikeminut Sriharjo Imogiri Bantul. Peserta melakukan long march di sekitar wilayah tersebut. Pembaretan ini dilakukan untuk menambah kebugaran, kedisiplinan, dan memupuk jiwa korsa antarsiswa Smkn 1 Sanden.');

-- --------------------------------------------------------

--
-- Table structure for table `headmasters`
--

CREATE TABLE `headmasters` (
  `id` bigint NOT NULL,
  `headmaster_name` varchar(255) NOT NULL,
  `headmaster_photo` text NOT NULL,
  `headmaster_description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `headmasters`
--

INSERT INTO `headmasters` (`id`, `headmaster_name`, `headmaster_photo`, `headmaster_description`) VALUES
(2, 'Sutapa, S.Pd', '1755766554.png', 'Puji syukur kita panjatkan ke hadirat Allah SWT, karena atas rahmat dan karunia-Nya, SMK Negeri 1 Sanden dapat terus berkembang dalam memberikan layanan pendidikan yang bermutu kepada masyarakat\r\nSebagai lembaga pendidikan kejuruan, SMK Negeri 1 Sanden berkomitmen mencetak lulusan yang kompeten, berkarakter, serta mampu bersaing di dunia industri maupun dunia usaha\r\nDengan berbagai jurusan yang ada, kami berusaha memberikan pembelajaran yang selaras dengan perkembangan teknologi dan kebutuhan dunia kerja\r\nKami percaya bahwa keberhasilan sekolah tidak lepas dari kerja sama yang baik antara peserta didik, guru, orang tua, dan seluruh stakeholder\r\nUntuk itu, mari kita bersama-sama membangun semangat kebersamaan, kedisiplinan, dan kreativitas demi mewujudkan generasi yang unggul dan berdaya saing global.');

-- --------------------------------------------------------

--
-- Table structure for table `majors`
--

CREATE TABLE `majors` (
  `id` bigint NOT NULL,
  `major_name` varchar(255) NOT NULL,
  `major_image` text NOT NULL,
  `major_description` text NOT NULL,
  `head` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `majors`
--

INSERT INTO `majors` (`id`, `major_name`, `major_image`, `major_description`, `head`) VALUES
(2, 'Agribisnis Pengolahan Hasil Perikanan (APHPI)', '1755499662.png', 'Jurusan APHPi adalah program keahlian yang membekali peserta didik dengan keterampilan dalam mengolah hasil pertanian dan perikanan menjadi produk yang lebih bernilai, higienis, dan siap dipasarkan. Peserta didik akan mempelajari teknik pengawetan, pengemasan, pengolahan pangan, hingga manajemen pemasaran produk.\r\nMelalui jurusan ini, siswa tidak hanya terampil dalam teknologi pengolahan pangan, tetapi juga mampu berwirausaha dan berinovasi menciptakan produk-produk baru yang sesuai dengan kebutuhan masyarakat dan standar industri.\r\nLulusan APHPi dapat bekerja di industri pengolahan makanan dan minuman, perusahaan perikanan, laboratorium pangan, maupun membuka usaha mandiri di bidang agribisnis.', 'WIWIK WIDYASTUTI, S.Pt'),
(3, 'Agribisnis Perikanan Air Tawar (APAT)', '1755499892.png', 'Jurusan APAT adalah program keahlian yang mempelajari teknik budidaya berbagai jenis tanaman, mulai dari tanaman pangan, hortikultura, hingga perkebunan. Peserta didik dibekali pengetahuan tentang pengolahan tanah, pembibitan, pemeliharaan, pengendalian hama penyakit, hingga panen dan pascapanen.\r\nSelain keterampilan teknis, siswa juga diajarkan manajemen agribisnis agar mampu mengelola usaha tani secara mandiri maupun bekerja di sektor pertanian modern. Lulusan APAT diharapkan menjadi tenaga terampil, inovatif, serta mampu menjawab tantangan di bidang pertanian berkelanjutan.', 'NURANA PUJI LUKMIWIYATI, S.Pi'),
(4, 'Nautika Penangkap Ikan (NKPI)', '1755500571.png', 'Jurusan NKPI adalah program keahlian yang mempersiapkan peserta didik menjadi tenaga profesional di bidang perikanan tangkap. Siswa akan dibekali pengetahuan dan keterampilan tentang teknik navigasi, pengoperasian kapal penangkap ikan, penggunaan alat tangkap modern, serta keselamatan kerja di laut.\r\nSelain itu, siswa juga dilatih memahami manajemen perikanan, pengolahan hasil tangkap, hingga pemanfaatan sumber daya perikanan secara berkelanjutan. Lulusan NKPI dapat berkarier sebagai perwira nautika, anak buah kapal (ABK) profesional, maupun melanjutkan pendidikan di bidang kemaritiman.', 'MUHAMMAD SETYAWAN, S.Pi'),
(5, 'Teknika Kapal Penangkap Ikan (TKPI)', '1755500870.png', 'Jurusan TKPI adalah program keahlian yang membekali peserta didik dengan keterampilan dalam bidang teknika dan permesinan kapal perikanan. Siswa akan mempelajari cara mengoperasikan, merawat, dan memperbaiki mesin kapal, sistem pendingin, instalasi listrik, serta peralatan pendukung lain yang ada di kapal penangkap ikan.\r\nSelain keterampilan teknis, siswa juga diajarkan tentang keselamatan kerja, manajemen permesinan, serta teknologi modern yang digunakan di dunia perkapalan. Lulusan TKPI dapat berkarier sebagai teknisi kapal, perwira teknika, mekanik mesin perikanan, maupun berwirausaha di bidang permesinan dan kelautan.', 'ANGGARA TRI HARJANTA, A,Md'),
(6, 'Rekayasa Perangkat Lunak (RPL)', '1755501165.png', 'Jurusan RPL adalah program keahlian yang berfokus pada pengembangan perangkat lunak, mulai dari analisis kebutuhan, perancangan sistem, pemrograman, pengujian, hingga pemeliharaan aplikasi. Peserta didik dibekali keterampilan dalam membuat aplikasi berbasis desktop, web, dan mobile, serta kemampuan mengelola basis data dan jaringan komputer.\r\nSelain keterampilan teknis, siswa juga dilatih dalam manajemen proyek perangkat lunak, pemecahan masalah, serta berinovasi sesuai perkembangan teknologi industri. Lulusan RPL dapat berkarier sebagai programmer, software engineer, web developer, mobile developer, database administrator, maupun technopreneur di bidang IT.', 'BUKHORI SULIATYANTO, S.KOM.M.M'),
(7, 'Teknik Kendaraan Ringan Otomotif (TKRO)', '1755501688.png', 'Jurusan TKRO adalah program keahlian yang membekali peserta didik dengan pengetahuan dan keterampilan dalam bidang perawatan, perbaikan, dan perakitan kendaraan ringan. Siswa akan mempelajari sistem mesin, sistem kelistrikan, sistem pemindah tenaga, sistem kemudi, rem, suspensi, hingga teknologi otomotif modern yang berbasis injeksi dan elektronik.\r\nSelain keterampilan teknis, siswa juga dilatih untuk memiliki kemampuan analisis kerusakan, penggunaan peralatan bengkel, serta standar keselamatan kerja. Lulusan TKRO dapat bekerja di bengkel resmi maupun umum, perusahaan otomotif, industri suku cadang, hingga berwirausaha di bidang perbengkelan.', 'SAIFUL KURNIA ADHY SETIAWAN, S. Pd'),
(8, 'Teknik Bodi Otomotif(TBO)', '1755502175.png', 'Jurusan TBO adalah program keahlian yang membekali peserta didik dengan keterampilan dalam bidang perbaikan, perawatan, dan rekayasa bodi kendaraan. Siswa akan mempelajari teknik perbaikan rangka dan bodi mobil, pengecatan otomotif, pengelasan, serta modifikasi sesuai dengan kebutuhan industri otomotif modern.\r\nSelain itu, siswa juga dilatih untuk menggunakan peralatan bengkel bodi otomotif, menerapkan standar keselamatan kerja, serta berinovasi dalam desain dan finishing kendaraan. Lulusan TBO dapat berkarier di bengkel bodi dan cat, perusahaan karoseri, industri otomotif, maupun membuka usaha mandiri di bidang perbaikan dan modifikasi kendaraan.', 'SINUNG WAHYUDI, S.Pd');

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `id` int NOT NULL,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`id`, `name`, `email`, `phone`, `message`) VALUES
(2, 'mutia', 'mutia@gmail.com', '082138262824', 'mmmmm');

-- --------------------------------------------------------

--
-- Table structure for table `social_media`
--

CREATE TABLE `social_media` (
  `id` bigint NOT NULL,
  `icon` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `link_url` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `social_media`
--

INSERT INTO `social_media` (`id`, `icon`, `title`, `link_url`) VALUES
(3, '1756171075.png', 'Tiktok', 'https://www.tiktok.com/@onesandvoscho2004?is_from_webapp=1&sender_device=pc'),
(4, '1756171240.png', 'Instragam', 'https://www.instagram.com/smknegeri1sanden/'),
(5, '1756171463.png', 'YouTube', 'https://www.youtube.com/@smknegeri1sanden167');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int NOT NULL,
  `teacher_name` varchar(255) NOT NULL,
  `teacher_photo` text NOT NULL,
  `teacher_major` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `teacher_name`, `teacher_photo`, `teacher_major`) VALUES
(4, 'EKO PRASETYO HADI, S.Pi., M.Si', '1756089579.png', 'Guru Produktif NKPI'),
(5, 'ABURIYATI, S. Pd.', '1756089679.png', 'Guru Bahasa Inggris'),
(9, 'SUKA HARIYANA', '1756089782.png', 'Guru Pendidikan Pancasila dan Kewarganegaraan'),
(10, 'FARIDA NUR RAHMAWATI, S.Pd', '1756089877.png', 'Guru Matematika'),
(12, 'SINUNG WAHYUDI, S.Pd', '1756089989.png', 'Guru Teknik Kendaraan Ringan, Teknik Perbaikan Bodi Otomotif'),
(13, 'Yunita Maharani, S.Pd.', '1755778967.png', 'Guru Bahasa Indonesia'),
(14, 'Muhammad Setyawan, S.Pi', '1755779169.png', 'Guru Produktif  Nautika Kapal Penangkap Ikan ( NKPi )'),
(15, 'Lia Rusmiyati, S.Pd.', '1755779293.png', 'Guru Bahasa Jawa'),
(16, 'Hendratmoko, SPd.Si.', '1756088491.png', 'Guru Rekayasa Perangkat Lunak - Fisika'),
(17, 'Ari Wahyu Saptarini, S. Pt, S. Kom', '1756089162.png', 'Guru Rekayasa Perangkat Lunak (RPL)'),
(18, 'Anggara Tri Haejanta, A,Md', '1756090768.png', 'Guru Produktif Teknika Kapal Penangkap Ikan ( TKPI )'),
(19, 'SAIFUL KURNIA ADHY SETIAWAN, S. Pd', '1756089520.png', 'Guru Produktif Teknik Kendaraan Ringan(TKR)');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int NOT NULL,
  `name` varchar(200) NOT NULL,
  `status` varchar(200) NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `image` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `status`, `message`, `image`) VALUES
(2, 'Dewi Anggraini', 'Alumni', '\"Jurusan APHPI memberikan saya keterampilan dalam mengolah hasil perikanan menjadi produk bernilai tambah. Saya belajar mulai dari teknik pengolahan, pengemasan, hingga pemasaran. Kini saya merintis usaha kecil olahan ikan bersama teman-teman, dan ilmu dari SMKN 1 Sanden sangat membantu saya dalam berwirausaha.\"', '1756174123.png'),
(3, 'Melati Anggun', 'Mahasiswa', '\"Jurusan RPL benar-benar membuka peluang besar untuk saya. Dari membuat aplikasi, website, hingga belajar pemrograman, semuanya sangat berguna. Sekarang saya melanjutkan kuliah di bidang teknologi informasi sambil kerja freelance sebagai web developer. Semua ini berawal dari ilmu yang saya dapatkan di SMKN 1 Sanden.\"', '1756174507.png'),
(4, 'Nabila Azzahra', 'Pelajar', '\"Meskipun perempuan, saya tidak ragu memilih jurusan TKR. Guru-guru selalu mendukung dan memberikan ilmu yang lengkap tentang otomotif. Saat ini saya bekerja di bengkel resmi dan merasa bangga bisa bersaing di bidang yang biasanya didominasi laki-laki. Terima kasih SMKN 1 Sanden, sudah membentuk saya menjadi pribadi yang mandiri dan percaya diri.\"', '1756174657.png');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`) VALUES
(4, 'mutia', 'mutiarizkikurniawati@gmail.com', '$2y$10$rLyfTDgeTXydq3L6LtE1t.AmXqJvifhkzYsVOI0Ar1umWIpXouHPm'),
(6, 'mutia', 'mutia@gmail.com', '$2y$10$0miyky33HPXdakmj2ei8bu4sVhRlTbGv7VcUXfnB75GDJClxNMq1O');

-- --------------------------------------------------------

--
-- Table structure for table `visi_missions`
--

CREATE TABLE `visi_missions` (
  `id` int NOT NULL,
  `category` enum('visi','misi') NOT NULL,
  `text` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `visi_missions`
--

INSERT INTO `visi_missions` (`id`, `category`, `text`) VALUES
(3, 'visi', 'Terwujudnya sekolah yang berkualitas menghasilkan lulusan beriman, taqwa, berakhlaq mulia, berbudaya, unggul, tangguh, professional, bersertifikat standar Nasional dan Internasional'),
(4, 'misi', 'Melaksanakan pendidikan sesuai dengan Standar Nasional Pendidikan SNP. Melaksanakan Pendidikan bidan kemaritiman sesuai standar STCW-IMO Melaksanakan pembelajaran yang berbasis sains, teknologi dan budaya. Mengimplementasikan iman, taqwa dan nilai-nilai karakter, budaya dalam kehidupan sehari-hari. Menyelenggarakan pendidikan pelatihan bersertifikasi Nasional dan Internasional, menumbuhkan sikap profesional dalam keunggulan berprestasi dan bekerja. Menerapkan pola pembinaan mental kedisiplinan untuk memiliki ketangguhan fisik dan mental untuk bekerja');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `abouts`
--
ALTER TABLE `abouts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `achievements`
--
ALTER TABLE `achievements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cooperations`
--
ALTER TABLE `cooperations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `headmasters`
--
ALTER TABLE `headmasters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `majors`
--
ALTER TABLE `majors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `social_media`
--
ALTER TABLE `social_media`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `visi_missions`
--
ALTER TABLE `visi_missions`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `abouts`
--
ALTER TABLE `abouts`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `achievements`
--
ALTER TABLE `achievements`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cooperations`
--
ALTER TABLE `cooperations`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `headmasters`
--
ALTER TABLE `headmasters`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `majors`
--
ALTER TABLE `majors`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `message`
--
ALTER TABLE `message`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `social_media`
--
ALTER TABLE `social_media`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `visi_missions`
--
ALTER TABLE `visi_missions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
