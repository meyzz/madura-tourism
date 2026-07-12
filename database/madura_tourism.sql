CREATE DATABASE madura_tourism;
USE madura_tourism;


CREATE TABLE admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    nama_admin VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admin
(nama_admin, username, password, email)
VALUES
(
'Administrator',
'admin',
MD5('admin123'),
'admin@maduratourism.com'
);


CREATE TABLE kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL
);

INSERT INTO kategori(nama_kategori)
VALUES
('Pantai'),
('Alam'),
('Religi'),
('Budaya'),
('Sejarah'),
('Pulau');


CREATE TABLE wisata (
    id_wisata INT AUTO_INCREMENT PRIMARY KEY,

    id_kategori INT NOT NULL,

    nama_wisata VARCHAR(100) NOT NULL,

    kabupaten ENUM(
        'Bangkalan',
        'Sampang',
        'Pamekasan',
        'Sumenep'
    ) NOT NULL,

    alamat TEXT,

    deskripsi TEXT,

    latitude DECIMAL(10,8),

    longitude DECIMAL(11,8),

    foto_utama VARCHAR(255),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_kategori)
    REFERENCES kategori(id_kategori)
    ON UPDATE CASCADE
    ON DELETE CASCADE
);


CREATE TABLE galeri (
    id_galeri INT AUTO_INCREMENT PRIMARY KEY,

    id_wisata INT NOT NULL,

    nama_file VARCHAR(255),

    keterangan VARCHAR(255),

    FOREIGN KEY (id_wisata)
    REFERENCES wisata(id_wisata)
    ON UPDATE CASCADE
    ON DELETE CASCADE
);


INSERT INTO wisata
(id_kategori,nama_wisata,kabupaten,alamat,deskripsi,latitude,longitude,foto_utama)
VALUES

-- Bangkalan
(2,'Bukit Jaddih','Bangkalan',
'Desa Jaddih, Kecamatan Socah',
'Wisata bukit kapur bekas tambang dengan panorama unik.',
-7.061900,
112.726700,
'jaddih.jpg'),

(2,'Bukit Kapur Arosbaya','Bangkalan',
'Arosbaya, Bangkalan',
'Bukit kapur dengan pahatan alami berwarna kemerahan.',
-6.956800,
112.792800,
'arosbaya.jpg'),

(1,'Pantai Siring Kemuning','Bangkalan',
'Tanjung Bumi, Bangkalan',
'Pantai dengan pasir putih dan pemandangan laut lepas.',
-6.864500,
113.092500,
'siring_kemuning.jpg'),

(2,'Mercusuar Sembilangan','Bangkalan',
'Sembilangan, Bangkalan',
'Mercusuar bersejarah peninggalan Belanda.',
-7.039600,
112.879900,
'mercusuar.jpg'),

-- Sampang
(1,'Pantai Camplong','Sampang',
'Camplong, Sampang',
'Pantai populer dengan fasilitas wisata lengkap.',
-7.165400,
113.239800,
'camplong.jpg'),

(2,'Air Terjun Toroan','Sampang',
'Ketapang Daya, Sampang',
'Air terjun yang langsung mengalir ke laut.',
-6.903500,
113.151600,
'toroan.jpg'),

(1,'Pantai Nepa','Sampang',
'Banyuates, Sampang',
'Pantai alami dengan kawasan hutan kera.',
-6.905800,
113.011300,
'nepa.jpg'),

-- Pamekasan
(2,'Api Tak Kunjung Padam','Pamekasan',
'Larangan Tokol, Pamekasan',
'Fenomena api alam yang terus menyala sepanjang tahun.',
-7.043700,
113.414800,
'api_tak_kunjung_padam.jpg'),

(1,'Pantai Jumiang','Pamekasan',
'Pademawu, Pamekasan',
'Pantai dengan tebing dan panorama laut yang indah.',
-7.189400,
113.528300,
'jumiang.jpg'),

(2,'Bukit Brukoh','Pamekasan',
'Pakong, Pamekasan',
'Perbukitan hijau dengan pemandangan alam.',
-7.104300,
113.487800,
'brukoh.jpg'),

-- Sumenep
(1,'Pantai Lombang','Sumenep',
'Batang-Batang, Sumenep',
'Pantai berpasir putih dengan cemara udang khas.',
-6.907700,
113.935500,
'lombang.jpg'),

(1,'Pantai Slopeng','Sumenep',
'Dasuk, Sumenep',
'Pantai dengan hamparan pasir putih dan bukit pasir.',
-6.892800,
113.807800,
'slopeng.jpg'),

(6,'Gili Labak','Sumenep',
'Talango, Sumenep',
'Pulau kecil dengan air laut jernih dan spot snorkeling.',
-7.203610,
114.046390,
'gili_labak.jpg'),

(6,'Pulau Gili Iyang','Sumenep',
'Dungkek, Sumenep',
'Pulau dengan kadar oksigen tinggi.',
-6.989800,
114.174000,
'gili_iyang.jpg'),

(4,'Keraton Sumenep','Sumenep',
'Kota Sumenep',
'Keraton bersejarah peninggalan Kerajaan Sumenep.',
-7.004500,
113.858300,
'keraton_sumenep.jpg'),

(5,'Masjid Agung Sumenep','Sumenep',
'Kota Sumenep',
'Masjid bersejarah dengan arsitektur unik.',
-7.005100,
113.858900,
'masjid_agung.jpg');


UPDATE wisata SET latitude=-7.061900, longitude=112.726700 WHERE nama_wisata='Bukit Jaddih';

UPDATE wisata SET latitude=-6.956800, longitude=112.792800 WHERE nama_wisata='Bukit Kapur Arosbaya';

UPDATE wisata SET latitude=-6.864500, longitude=113.092500 WHERE nama_wisata='Pantai Siring Kemuning';

UPDATE wisata SET latitude=-7.039600, longitude=112.879900 WHERE nama_wisata='Mercusuar Sembilangan';

UPDATE wisata SET latitude=-7.165400, longitude=113.239800 WHERE nama_wisata='Pantai Camplong';

UPDATE wisata SET latitude=-6.903500, longitude=113.151600 WHERE nama_wisata='Air Terjun Toroan';

UPDATE wisata SET latitude=-6.905800, longitude=113.011300 WHERE nama_wisata='Pantai Nepa';

UPDATE wisata SET latitude=-7.204870, longitude=113.461040 WHERE nama_wisata='Api Tak Kunjung Padam';

UPDATE wisata SET latitude=-7.189400, longitude=113.528300 WHERE nama_wisata='Pantai Jumiang';

UPDATE wisata SET latitude=-7.104300, longitude=113.487800 WHERE nama_wisata='Bukit Brukoh';

UPDATE wisata SET latitude=-6.915600, longitude=114.058600 WHERE nama_wisata='Pantai Lombang';

UPDATE wisata SET latitude=-6.892800, longitude=113.807800 WHERE nama_wisata='Pantai Slopeng';

UPDATE wisata SET latitude=-7.203610, longitude=114.046390 WHERE nama_wisata='Gili Labak';

UPDATE wisata SET latitude=-6.989800, longitude=114.174000 WHERE nama_wisata='Pulau Gili Iyang';

UPDATE wisata SET latitude=-7.004500, longitude=113.858300 WHERE nama_wisata='Keraton Sumenep';

UPDATE wisata SET latitude=-7.005100, longitude=113.858900 WHERE nama_wisata='Masjid Agung Sumenep';