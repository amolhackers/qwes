CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120),
  email VARCHAR(190) UNIQUE,
  password VARCHAR(255),
  role VARCHAR(20) DEFAULT 'user',
  created_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT,
  title VARCHAR(200) NOT NULL,
  description TEXT,
  price INT DEFAULT 0,
  status TINYINT(1) DEFAULT 1,
  image VARCHAR(255),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX(category_id),
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  product_id INT,
  amount INT,
  status VARCHAR(30) DEFAULT 'pending',
  tracking_code VARCHAR(60),
  created_at DATETIME,
  INDEX(user_id), INDEX(product_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(220),
  content MEDIUMTEXT,
  type ENUM('news','tutorial') DEFAULT 'news',
  image VARCHAR(255),
  views INT DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS sliders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  image VARCHAR(255),
  link VARCHAR(255),
  title VARCHAR(220),
  status TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS pages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(120) UNIQUE,
  title VARCHAR(200),
  content MEDIUMTEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Admin seed
INSERT INTO users (name,email,password,role,created_at) VALUES
('مدیر','admin@example.com', '$2y$10$oxn7T4tM4YV0n9EoNPS/6uN1zVwq3V8m1j2rB7xJ8V2N0zH3U8b4i', 'admin', NOW());
-- پسورد: 123456

-- Advanced features
ALTER TABLE products ADD COLUMN sku VARCHAR(80) NULL;
ALTER TABLE products ADD COLUMN stock INT DEFAULT 0;

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT,
  product_id INT,
  price INT,
  qty INT DEFAULT 1,
  title VARCHAR(220),
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS coupons (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(60) UNIQUE,
  type ENUM('percent','amount') DEFAULT 'percent',
  value INT NOT NULL,
  min_amount INT DEFAULT 0,
  max_uses INT DEFAULT 0,
  used INT DEFAULT 0,
  expires_at DATETIME NULL,
  active TINYINT(1) DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS activity_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  action VARCHAR(120),
  data TEXT,
  ip VARCHAR(64),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX(user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Variants
CREATE TABLE IF NOT EXISTS product_variants (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  title VARCHAR(160) NOT NULL, -- مثال: رنگ قرمز / گارانتی 12 ماهه
  sku VARCHAR(80) NULL,
  price_delta INT DEFAULT 0, -- تغییر قیمت نسبت به محصول
  stock INT DEFAULT 0,
  active TINYINT(1) DEFAULT 1,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Coupons scope (product/category/user specific)
ALTER TABLE coupons
  ADD COLUMN scope_type ENUM('global','product','category','user') DEFAULT 'global',
  ADD COLUMN scope_id INT NULL,
  ADD COLUMN user_id INT NULL;
CREATE INDEX IF NOT EXISTS idx_coupon_scope ON coupons(scope_type, scope_id);

ALTER TABLE order_items ADD COLUMN IF NOT EXISTS variant_id INT NULL; ALTER TABLE order_items ADD COLUMN IF NOT EXISTS variant_title VARCHAR(160) NULL;

-- Attributes and variant combinations for complex variants
CREATE TABLE IF NOT EXISTS attributes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS attribute_values (
  id INT AUTO_INCREMENT PRIMARY KEY,
  attribute_id INT NOT NULL,
  value VARCHAR(160) NOT NULL,
  FOREIGN KEY (attribute_id) REFERENCES attributes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS variant_combinations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  sku VARCHAR(120) NULL,
  price INT DEFAULT 0,
  stock INT DEFAULT 0,
  data JSON NULL, -- {"attribute_id":value_id,...}
  active TINYINT(1) DEFAULT 1,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS api_tokens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120),
  token VARCHAR(255) UNIQUE,
  permissions TEXT,
  active TINYINT(1) DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

