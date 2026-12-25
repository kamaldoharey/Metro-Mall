-- Metro Mall database
--
-- Rebuilt from the queries in the PHP code, so column types are best guesses.
-- Import with phpMyAdmin (Import tab) or:  mysql -u root < database/metro.sql
-- Safe to re-run: existing tables and their data are left as they are.
--
-- "oder" (orders) and "regis" (users) are the names the code uses.
-- Optional form values are VARCHAR because the code sends '' when a field is blank.

CREATE DATABASE IF NOT EXISTS metro
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE metro;

CREATE TABLE IF NOT EXISTS admin (
  sno   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  uname VARCHAR(100) NOT NULL,
  upass VARCHAR(255) NOT NULL,
  PRIMARY KEY (sno),
  UNIQUE KEY (uname)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS regis (
  sno      INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name     VARCHAR(100) NOT NULL DEFAULT '',
  gender   VARCHAR(10)  NOT NULL DEFAULT '',   -- 1 = male, 2 = female
  dob      DATE             NULL,
  address  TEXT             NULL,
  state    VARCHAR(100) NOT NULL DEFAULT '',
  check1   VARCHAR(10)  NOT NULL DEFAULT '',   -- qualification: 10, 12, 15
  phone    VARCHAR(20)  NOT NULL DEFAULT '',
  email    VARCHAR(150) NOT NULL DEFAULT '',
  photo    VARCHAR(255) NOT NULL DEFAULT '',   -- file in images/user/
  password VARCHAR(255) NOT NULL DEFAULT '',
  PRIMARY KEY (sno)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS cat (
  sno    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name   VARCHAR(100) NOT NULL DEFAULT '',
  image  VARCHAR(255) NOT NULL DEFAULT '',     -- file in images/cat/
  status VARCHAR(5)   NOT NULL DEFAULT '',     -- 1 = enabled, 0 = disabled
  PRIMARY KEY (sno)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS subcat (
  sno    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  cat    VARCHAR(100) NOT NULL DEFAULT '',     -- cat.name
  name   VARCHAR(100) NOT NULL DEFAULT '',
  image  VARCHAR(255) NOT NULL DEFAULT '',     -- file in images/sub cat/
  status VARCHAR(5)   NOT NULL DEFAULT '',
  PRIMARY KEY (sno),
  KEY (cat)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS product (
  sno     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name    VARCHAR(150) NOT NULL DEFAULT '',
  cat     VARCHAR(100) NOT NULL DEFAULT '',    -- cat.name
  subcat  VARCHAR(100) NOT NULL DEFAULT '',    -- subcat.name
  procode VARCHAR(50)  NOT NULL DEFAULT '',
  fo      VARCHAR(10)  NOT NULL DEFAULT '',    -- All, Man, Woman, Kids
  mrp     VARCHAR(20)  NOT NULL DEFAULT '',
  dismrp  VARCHAR(20)  NOT NULL DEFAULT '',
  i1      VARCHAR(255) NOT NULL DEFAULT '',    -- files in images/product/
  i2      VARCHAR(255) NOT NULL DEFAULT '',
  i3      VARCHAR(255) NOT NULL DEFAULT '',
  i4      VARCHAR(255) NOT NULL DEFAULT '',
  about   TEXT             NULL,
  status  VARCHAR(5)   NOT NULL DEFAULT '',
  lat     VARCHAR(5)   NOT NULL DEFAULT '',    -- 1 = latest product
  PRIMARY KEY (sno),
  KEY (subcat),
  KEY (fo)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS offer (
  sno      INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name     VARCHAR(150) NOT NULL DEFAULT '',
  offerdec TEXT             NULL,
  image    VARCHAR(255) NOT NULL DEFAULT '',   -- file in images/offer/
  status   VARCHAR(5)   NOT NULL DEFAULT '',
  PRIMARY KEY (sno)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS service (
  sno    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name   VARCHAR(150) NOT NULL DEFAULT '',
  decp   TEXT             NULL,
  image1 VARCHAR(255) NOT NULL DEFAULT '',     -- file in images/service/
  status VARCHAR(5)   NOT NULL DEFAULT '',
  PRIMARY KEY (sno)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contact (
  sno     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name    VARCHAR(150) NOT NULL DEFAULT '',    -- branch name
  address VARCHAR(255) NOT NULL DEFAULT '',
  image   VARCHAR(255) NOT NULL DEFAULT '',    -- file in images/contact/
  pno     VARCHAR(20)  NOT NULL DEFAULT '',
  eid     VARCHAR(150) NOT NULL DEFAULT '',
  status  VARCHAR(5)   NOT NULL DEFAULT '',
  PRIMARY KEY (sno)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS enquiry (
  sno     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name    VARCHAR(100) NOT NULL DEFAULT '',
  enquiry TEXT             NULL,
  phone   VARCHAR(20)  NOT NULL DEFAULT '',
  PRIMARY KEY (sno)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS oder (
  sno   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  uid   INT UNSIGNED NOT NULL,                 -- regis.sno
  name  VARCHAR(150) NOT NULL DEFAULT '',      -- product name
  price VARCHAR(20)  NOT NULL DEFAULT '',
  date  DATE             NULL,
  PRIMARY KEY (sno),
  KEY (uid)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------------
-- Starter data
-- ---------------------------------------------------------------------------

-- Admin panel login. CHANGE THIS PASSWORD before the site is reachable by others.
INSERT IGNORE INTO admin (sno, uname, upass) VALUES (1, 'admin', 'admin123');

-- Sample categories and sub-categories, matched to the images in the repo.
-- Image file names are spelled exactly as they are on disk.
INSERT IGNORE INTO cat (sno, name, image, status) VALUES
(1, 'Bathroom Collection',    'Bathroom Collection.jpg',    '1'),
(2, 'Books',                  'Book.jpg',                   '1'),
(3, 'Cosmetics Collection',   'Cosmatics Collection.jpg',   '1'),
(4, 'Electronics Collection', 'Electronics Collection.jpg', '1'),
(5, 'Fashion Collection',     'Fashion Collection.jpg',     '1'),
(6, 'Furniture Collection',   'Furniture Collection.jpg',   '1'),
(7, 'Jewellery Collection',   'Jwellary Collection.jpg',    '1'),
(8, 'Kitchen Appliances',     'Kitchen Applances.jpg',      '1');

INSERT IGNORE INTO subcat (sno, cat, name, image, status) VALUES
( 1, 'Bathroom Collection',    'Bathroom Mirror',      'Bathroom Mirror.jpg',      '1'),
( 2, 'Bathroom Collection',    'Bathroom Net',         'Bathroom Net.jpg',         '1'),
( 3, 'Bathroom Collection',    'Bathroom Taps',        'Bathroom Taps.jpg',        '1'),
( 4, 'Bathroom Collection',    'Soap Holder',          'Soap Holder.jpg',          '1'),
( 5, 'Bathroom Collection',    'Toilet Set',           'Toilet Set.jpg',           '1'),
( 6, 'Bathroom Collection',    'Washbasin',            'Washbasin.jpg',            '1'),
( 7, 'Books',                  'Comics',               'Comics.png',               '1'),
( 8, 'Books',                  'Novel',                'Novel.jpg',                '1'),
( 9, 'Books',                  'Recipe Books',         'Reciepe Books.jpg',        '1'),
(10, 'Books',                  'Science Books',        'Science Books.jpg',        '1'),
(11, 'Books',                  'Sports Books',         'Sports Books.jpg',         '1'),
(12, 'Books',                  'Story Books',          'Stories Books.jpg',        '1'),
(13, 'Electronics Collection', 'Camera',               'Camera.jpg',               '1'),
(14, 'Electronics Collection', 'Cooler',               'Cooler.jpg',               '1'),
(15, 'Electronics Collection', 'Iron',                 'Iron.jpg',                 '1'),
(16, 'Electronics Collection', 'Laptops',              'Laptops.jpg',              '1'),
(17, 'Electronics Collection', 'Mobiles',              'Mobiles.jpg',              '1'),
(18, 'Electronics Collection', 'Refrigerator',         'Refridgrator.png',         '1'),
(19, 'Electronics Collection', 'Television',           'Television.jpg',           '1'),
(20, 'Electronics Collection', 'Washing Machine',      'Washing Machine.jpg',      '1'),
(21, 'Fashion Collection',     'Kids Frock',           'Kids Frauk.jpg',           '1'),
(22, 'Fashion Collection',     'Kids Goggles',         'Kids Goggles.jpg',         '1'),
(23, 'Fashion Collection',     'Kids Wrist Watch',     'Kids Handwatch.jpg',       '1'),
(24, 'Fashion Collection',     'Kids Jeans',           'Kids Jeans.jpg',           '1'),
(25, 'Fashion Collection',     'Kids Shirts',          'Kids Shirts.jpg',          '1'),
(26, 'Fashion Collection',     'Kids Shoes',           'Kids Shoes.jpg',           '1'),
(27, 'Fashion Collection',     'Kids T-Shirts',        'Kids T-Shirts.jpg',        '1'),
(28, 'Fashion Collection',     'Kids Trousers',        'Kids Trousers.jpg',        '1'),
(29, 'Fashion Collection',     'Kids Wallet',          'Kids Wallet.jpg',          '1'),
(30, 'Fashion Collection',     'Men Goggles',          'Men Goggles.jpg',          '1'),
(31, 'Fashion Collection',     'Men Jeans',            'Men Jeans.jpg',            '1'),
(32, 'Fashion Collection',     'Men Shirts',           'Men Shirt.jpg',            '1'),
(33, 'Fashion Collection',     'Men Shoes',            'Men Shoes.jpg',            '1'),
(34, 'Fashion Collection',     'Men T-Shirts',         'Men T-Shirts.jpg',         '1'),
(35, 'Fashion Collection',     'Men Trousers',         'Men Trousers.jpg',         '1'),
(36, 'Fashion Collection',     'Men Wallet',           'Men Wallet.jpg',           '1'),
(37, 'Fashion Collection',     'Women Goggles',        'Women Goggles.jpg',        '1'),
(38, 'Fashion Collection',     'Women Wrist Watch',    'Women Handwatch.jpg',      '1'),
(39, 'Fashion Collection',     'Women Jeans',          'Women Jeans.jpg',          '1'),
(40, 'Fashion Collection',     'Women Shirts',         'Women Shirts.jpg',         '1'),
(41, 'Fashion Collection',     'Women Shoes',          'Women Shoes.jpg',          '1'),
(42, 'Fashion Collection',     'Women T-Shirts',       'Women T-Shirts.jpg',       '1'),
(43, 'Fashion Collection',     'Women Trousers',       'Women Trousers.jpg',       '1'),
(44, 'Fashion Collection',     'Women Wallet',         'Women Wallet.jpg',         '1'),
(45, 'Furniture Collection',   'Computer Table',       'Computer Table.jpg',       '1'),
(46, 'Furniture Collection',   'Dining Table Set',     'Dining Table Set.jpeg',    '1'),
(47, 'Furniture Collection',   'Plain Chairs',         'Plain Chairs.jpg',         '1'),
(48, 'Furniture Collection',   'Plain Tables',         'Plain Tables.jpg',         '1'),
(49, 'Furniture Collection',   'Tea Table Set',        'Tea Table Set.jpg',        '1'),
(50, 'Furniture Collection',   'Wooden Almirah',       'Wooden Almirah.jpg',       '1'),
(51, 'Furniture Collection',   'Wooden Bed Set',       'Wooden Bed Set.png',       '1'),
(52, 'Furniture Collection',   'Wooden Doors',         'Wooden Doors.jpg',         '1'),
(53, 'Furniture Collection',   'Wooden Sofa Set',      'Wooden Sofa Set.jpg',      '1'),
(54, 'Furniture Collection',   'Wooden Windows',       'Wooden Windows.jpg',       '1'),
(55, 'Jewellery Collection',   'Artificial Jewellery', 'Artificial Jwellary.jpg',  '1'),
(56, 'Jewellery Collection',   'Gold Jewellery',       'Gold Jwellary.jpg',        '1'),
(57, 'Jewellery Collection',   'Jewels',               'Jwells.jpg',               '1'),
(58, 'Jewellery Collection',   'Silver Jewellery',     'Silver Jwellary.jpeg',     '1'),
(59, 'Kitchen Appliances',     'Cupcake Maker',        'cupcake maker.jpg',        '1'),
(60, 'Kitchen Appliances',     'Cup-Plate Set',        'Cup-plate Set.jpg',        '1'),
(61, 'Kitchen Appliances',     'Fry Pan Set',          'Fry-pan Set.jpg',          '1'),
(62, 'Kitchen Appliances',     'Plates Set',           'Plates Set.jpg',           '1'),
(63, 'Kitchen Appliances',     'Spoons Set',           'Spoons Set.jpg',           '1'),
(64, 'Kitchen Appliances',     'Thali Set',            'Thali Set.jpg',            '1'),
(65, 'Kitchen Appliances',     'Tiffin Box',           'Tiffin Box.jpg',           '1');

INSERT IGNORE INTO service (sno, name, decp, image1, status) VALUES
(1, 'Domino''s', 'Pizza outlet', 'dominos.png', '1'),
(2, 'KFC',       'Restaurant',   'kfc.png',     '1'),
(3, 'PVR',       'Cinema',       'pvr.jpg',     '1');
