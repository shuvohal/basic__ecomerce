
CREATE DATABASE IF NOT EXISTS panjjabhi_store
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE panjjabhi_store;

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_code VARCHAR(32) NOT NULL UNIQUE,

  customer_name VARCHAR(120) NOT NULL,
  customer_phone VARCHAR(40) NOT NULL,
  customer_email VARCHAR(140) NULL,
  customer_address TEXT NOT NULL,
  delivery_note TEXT NULL,

  payment_method VARCHAR(30) NOT NULL DEFAULT 'cod',
  payment_paid_from VARCHAR(40) NULL,
  payment_trx_id VARCHAR(80) NULL,

  total DECIMAL(12,2) NOT NULL DEFAULT 0,
  amount_received DECIMAL(12,2) NOT NULL DEFAULT 0,
  due_amount DECIMAL(12,2) NOT NULL DEFAULT 0,

  items_json LONGTEXT NOT NULL,

  status VARCHAR(20) NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
