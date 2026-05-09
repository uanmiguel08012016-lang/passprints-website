-- ============================================
-- passprints. DTF CRM · Database Schema
-- Run this once to set up your MySQL database
-- ============================================

CREATE DATABASE IF NOT EXISTS passprints CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE passprints;

-- ── USERS (login system) ──────────────────────
CREATE TABLE IF NOT EXISTS users (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  username    VARCHAR(80) NOT NULL UNIQUE,
  password    VARCHAR(255) NOT NULL,   -- bcrypt hash
  full_name   VARCHAR(120),
  created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Default admin user: admin / passprints2026
-- (Password is bcrypt of "passprints2026")
INSERT INTO users (username, password, full_name) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uZutLjMg.Q', 'Admin');

-- ── CLIENTS ──────────────────────────────────
CREATE TABLE IF NOT EXISTS clients (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(120) NOT NULL,
  phone       VARCHAR(30),
  notes       TEXT,
  color       VARCHAR(20) DEFAULT '#007AFF',
  created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ── ORDERS ───────────────────────────────────
CREATE TABLE IF NOT EXISTS orders (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  client_id   INT NOT NULL,
  order_date  DATE NOT NULL,
  qty         DECIMAL(10,2) NOT NULL DEFAULT 0,
  rate        DECIMAL(10,2) NOT NULL DEFAULT 0,
  total       DECIMAL(12,2) GENERATED ALWAYS AS (qty * rate) STORED,
  status      ENUM('paid','unpaid') NOT NULL DEFAULT 'unpaid',
  notes       TEXT,
  created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE
);

-- ── INDEXES ──────────────────────────────────
CREATE INDEX idx_orders_client  ON orders(client_id);
CREATE INDEX idx_orders_date    ON orders(order_date);
CREATE INDEX idx_orders_status  ON orders(status);

-- ── SEED DATA (your existing January 2026 orders) ──
INSERT INTO clients (name, color) VALUES
('Camille Due',     '#007AFF'),
('Robert Calma',    '#AF52DE'),
('Jhayrah',         '#34C759'),
('Grides',          '#FF9500'),
('Josan Pajermo',   '#FF3B30'),
('Rico Jay',        '#5AC8FA'),
('Jenrey',          '#1B7F3C'),
('Alvin Mercado',   '#8B4513'),
('Erwin Manalese',  '#E91E63'),
('Jun Munoz',       '#009688'),
('Dexter',          '#007AFF'),
('Bosspin',         '#AF52DE'),
('Wearkap',         '#34C759'),
('Francis Yutuc',   '#FF9500'),
('Nikko Gonzales',  '#FF3B30'),
('Rolly Salazar',   '#5AC8FA'),
('MCSS',            '#1B7F3C'),
('Precision Print', '#8B4513'),
('Arunafeltz',      '#E91E63'),
('Ivan Lor',        '#009688'),
('Christopher',     '#007AFF'),
('Artforce',        '#AF52DE'),
('Cellwego',        '#34C759'),
('Lon Pamintuan',   '#FF9500');

INSERT INTO orders (client_id, order_date, qty, rate, status) VALUES
((SELECT id FROM clients WHERE name='Camille Due'),    '2026-01-02', 7.5,  170, 'paid'),
((SELECT id FROM clients WHERE name='Camille Due'),    '2026-01-03', 9,    170, 'paid'),
((SELECT id FROM clients WHERE name='Robert Calma'),   '2026-01-05', 0.5,  170, 'paid'),
((SELECT id FROM clients WHERE name='Jhayrah'),        '2026-01-05', 0.3,  170, 'paid'),
((SELECT id FROM clients WHERE name='Grides'),         '2026-01-05', 1.25, 170, 'paid'),
((SELECT id FROM clients WHERE name='Josan Pajermo'),  '2026-01-05', 1,    170, 'paid'),
((SELECT id FROM clients WHERE name='Rico Jay'),       '2026-01-05', 8,    170, 'paid'),
((SELECT id FROM clients WHERE name='Jenrey'),         '2026-01-05', 3,    170, 'paid'),
((SELECT id FROM clients WHERE name='Alvin Mercado'),  '2026-01-05', 1,    170, 'paid'),
((SELECT id FROM clients WHERE name='Erwin Manalese'), '2026-01-05', 1,    170, 'paid'),
((SELECT id FROM clients WHERE name='Jun Munoz'),      '2026-01-05', 6,    170, 'unpaid'),
((SELECT id FROM clients WHERE name='Dexter'),         '2026-01-05', 0.5,  170, 'unpaid'),
((SELECT id FROM clients WHERE name='Bosspin'),        '2026-01-05', 0.3,  170, 'paid'),
((SELECT id FROM clients WHERE name='Wearkap'),        '2026-01-06', 19,   170, 'paid'),
((SELECT id FROM clients WHERE name='Francis Yutuc'),  '2026-01-06', 4.5,  170, 'paid'),
((SELECT id FROM clients WHERE name='Nikko Gonzales'), '2026-01-07', 3,    170, 'paid'),
((SELECT id FROM clients WHERE name='Camille Due'),    '2026-01-07', 7.5,  170, 'paid'),
((SELECT id FROM clients WHERE name='Rolly Salazar'),  '2026-01-07', 9,    170, 'paid'),
((SELECT id FROM clients WHERE name='MCSS'),           '2026-01-07', 5.5,  170, 'paid'),
((SELECT id FROM clients WHERE name='Josan Pajermo'),  '2026-01-07', 2,    170, 'paid'),
((SELECT id FROM clients WHERE name='Precision Print'),'2026-01-07', 3.56, 170, 'paid'),
((SELECT id FROM clients WHERE name='Wearkap'),        '2026-01-07', 2,    170, 'paid'),
((SELECT id FROM clients WHERE name='Arunafeltz'),     '2026-01-08', 33,   160, 'paid'),
((SELECT id FROM clients WHERE name='Ivan Lor'),       '2026-01-08', 24,   280, 'paid'),
((SELECT id FROM clients WHERE name='Bosspin'),        '2026-01-08', 5,    170, 'paid'),
((SELECT id FROM clients WHERE name='Christopher'),    '2026-01-10', 29,   160, 'paid'),
((SELECT id FROM clients WHERE name='Artforce'),       '2026-01-10', 8.82, 170, 'paid'),
((SELECT id FROM clients WHERE name='Dexter'),         '2026-01-10', 0.5,  170, 'unpaid'),
((SELECT id FROM clients WHERE name='Wearkap'),        '2026-01-12', 6,    170, 'paid'),
((SELECT id FROM clients WHERE name='Jun Munoz'),      '2026-01-12', 0.56, 170, 'unpaid'),
((SELECT id FROM clients WHERE name='Cellwego'),       '2026-01-13', 12,   350, 'paid'),
((SELECT id FROM clients WHERE name='Dexter'),         '2026-01-13', 1.5,  170, 'unpaid'),
((SELECT id FROM clients WHERE name='Jun Munoz'),      '2026-01-16', 5.5,  170, 'unpaid'),
((SELECT id FROM clients WHERE name='Dexter'),         '2026-01-17', 7.3,  170, 'unpaid'),
((SELECT id FROM clients WHERE name='Lon Pamintuan'),  '2026-01-19', 2.3,  170, 'paid');
